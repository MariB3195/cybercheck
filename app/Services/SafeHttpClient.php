<?php

namespace App\Services;

use CurlHandle;
use RuntimeException;

class SafeHttpClient
{
    private PublicIpValidator $ipValidator;
    private array $responseHeaders = [];
    private string $responseBody = '';
    private int $downloadedBytes = 0;
    private bool $responseTooLarge = false;
    private bool $headersTooLarge = false;

    private const CONNECT_TIMEOUT = 5;
    private const TOTAL_TIMEOUT = 10;
    private const MAX_RESPONSE_SIZE = 1_000_000;
    private const MAX_HEADER_SIZE = 32_768;
    private const MAX_REDIRECTS = 3;

    private const ALLOWED_PORTS = [80, 443];
    private const REDIRECT_STATUSES = [301, 302, 303, 307, 308];

    public function __construct(PublicIpValidator $ipValidator)
    {
        $this->ipValidator = $ipValidator;
    }

    private function isAllowedPort(int $port): bool
    {
        return in_array($port, self::ALLOWED_PORTS, true);
    }

    private function isValidHttpUrl(string $url): bool
    {
        if (filter_var($url, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        $parts = parse_url($url);

        if ($parts === false || !isset($parts['scheme'], $parts['host'])) {
            return false;
        }

        $scheme = strtolower($parts['scheme']);

        if (!in_array($scheme, ['http', 'https'], true)) {
            return false;
        }

        if (isset($parts['user']) || isset($parts['pass'])) {
            return false;
        }

        $port = $parts['port'] ?? ($scheme === 'https' ? 443 : 80);

        return $this->isAllowedPort($port)
            && !(($scheme === 'http' && $port !== 80)
                || ($scheme === 'https' && $port !== 443));
    }

    /**
     * Risolve A e AAAA. Se anche un solo indirizzo non è pubblico,
     * rifiuta l'intero hostname.
     */
    private function resolvePublicIps(string $host): array
    {
        $host = strtolower(rtrim($host, '.'));

        $blockedHosts = [
            'localhost',
            'localhost.localdomain',
            'metadata.google.internal',
        ];

        if (
            $host === ''
            || in_array($host, $blockedHosts, true)
            || preg_match('/\.(localhost|local|internal|test|invalid|example)$/', $host)
        ) {
            throw new RuntimeException('Nome host locale o non consentito.');
        }

        $records = dns_get_record($host, DNS_A | DNS_AAAA);

        if ($records === false || $records === []) {
            throw new RuntimeException('Impossibile risolvere il dominio.');
        }

        $ips = [];

        foreach ($records as $record) {
            $type = $record['type'] ?? null;

            if ($type === 'A') {
                $ip = $record['ip'] ?? null;
            } elseif ($type === 'AAAA') {
                $ip = $record['ipv6'] ?? null;
            } else {
                continue;
            }

            if (!is_string($ip) || filter_var($ip, FILTER_VALIDATE_IP) === false) {
                throw new RuntimeException('Record DNS non valido.');
            }

            if (!$this->isPublicIp($ip)) {
                throw new RuntimeException('Il dominio risolve verso un IP non pubblico.');
            }

            $ips[] = $ip;
        }

        $ips = array_values(array_unique($ips));

        if ($ips === []) {
            throw new RuntimeException('Nessun indirizzo IP valido trovato.');
        }

        return $ips;
    }

    private function buildCurlResolveEntry(string $host, int $port, string|array $ips): string
    {
        if (!$this->isAllowedPort($port)) {
            throw new RuntimeException('Porta non consentita.');
        }

        $ips = is_array($ips) ? $ips : [$ips];

        if ($ips === []) {
            throw new RuntimeException('Nessun IP fornito.');
        }

        $formattedIps = [];

        foreach ($ips as $ip) {
            if (!is_string($ip) || !$this->isPublicIp($ip)) {
                throw new RuntimeException('Indirizzo IP non pubblico.');
            }

            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
                $ip = '[' . $ip . ']';
            }

            $formattedIps[] = $ip;
        }

        return $host . ':' . $port . ':' . implode(',', array_unique($formattedIps));
    }

    private function buildCurlOptions(string $url, array $resolveEntries = []): array
    {
        $this->responseHeaders = [];
        $this->responseBody = '';
        $this->downloadedBytes = 0;
        $this->responseTooLarge = false;
        $this->headersTooLarge = false;

        $headerBytes = 0;

        $options = [
            CURLOPT_URL => $url,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_CONNECTTIMEOUT => self::CONNECT_TIMEOUT,
            CURLOPT_TIMEOUT => self::TOTAL_TIMEOUT,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_MAXREDIRS => 0,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_PROXY => '',
            CURLOPT_NOPROXY => '*',
            CURLOPT_NETRC => CURL_NETRC_IGNORED,
            CURLOPT_HTTPAUTH => CURLAUTH_NONE,
            CURLOPT_HTTPGET => true,
            CURLOPT_RETURNTRANSFER => false,
            CURLOPT_HEADERFUNCTION => function (CurlHandle $handle, string $header) use (&$headerBytes): int {
                $length = strlen($header);
                $headerBytes += $length;

                if ($headerBytes > self::MAX_HEADER_SIZE) {
                    $this->headersTooLarge = true;
                    return 0;
                }

                $line = trim($header);

                if ($line === '') {
                    return $length;
                }

                if (str_starts_with($line, 'HTTP/')) {
                    $this->responseHeaders = [];
                    return $length;
                }

                $separator = strpos($line, ':');

                if ($separator !== false) {
                    $name = strtolower(trim(substr($line, 0, $separator)));
                    $value = trim(substr($line, $separator + 1));

                    if ($name !== '') {
                        $this->responseHeaders[$name][] = $value;
                    }
                }

                return $length;
            },
            CURLOPT_WRITEFUNCTION => function (CurlHandle $handle, string $chunk): int {
                return $this->handleResponseChunk($handle, $chunk, $this->downloadedBytes);
            },
            CURLOPT_UNRESTRICTED_AUTH => false,
        ];

        if ($resolveEntries !== []) {
            $options[CURLOPT_RESOLVE] = $resolveEntries;
        }

        return $options;
    }

    private function handleResponseChunk(CurlHandle $handle, string $chunk, int &$downloadedBytes): int
    {
        $length = strlen($chunk);

        if ($downloadedBytes + $length > self::MAX_RESPONSE_SIZE) {
            $this->responseTooLarge = true;
            return 0;
        }

        $downloadedBytes += $length;
        $this->responseBody .= $chunk;

        return $length;
    }

    private function resolveRedirectLocation(string $currentUrl, string $location): string
    {
        $location = trim($location);

        if (
            $location === ''
            || preg_match('/[\x00-\x20\x7f\\\\]/', $location)
        ) {
            throw new RuntimeException('Indirizzo di redirect non valido.');
        }

        if (!$this->isValidHttpUrl($currentUrl)) {
            throw new RuntimeException('URL di partenza non valido.');
        }

        if (preg_match('/^[a-z][a-z0-9+.-]*:/i', $location)) {
            if (!$this->isValidHttpUrl($location)) {
                throw new RuntimeException('Protocollo o URL non consentito.');
            }

            return $location;
        }

        $base = parse_url($currentUrl);

        if ($base === false || !isset($base['scheme'], $base['host'])) {
            throw new RuntimeException('URL di partenza non valido.');
        }

        if (str_starts_with($location, '//')) {
            $absolute = $base['scheme'] . ':' . $location;

            if (!$this->isValidHttpUrl($absolute)) {
                throw new RuntimeException('Destinazione non consentita.');
            }

            return $absolute;
        }

        $reference = parse_url($location);

        if ($reference === false || isset($reference['host'])) {
            throw new RuntimeException('Redirect non valido.');
        }

        $authority = $base['host'];

        if (str_contains($authority, ':') && !str_starts_with($authority, '[')) {
            $authority = '[' . $authority . ']';
        }

        if (isset($base['port'])) {
            $authority .= ':' . $base['port'];
        }

        $basePath = $base['path'] ?? '/';
        $referencePath = $reference['path'] ?? '';

        if ($referencePath === '') {
            $path = $basePath;
            $query = $reference['query'] ?? ($base['query'] ?? null);
        } else {
            if (str_starts_with($referencePath, '/')) {
                $path = $referencePath;
            } else {
                $lastSlash = strrpos($basePath, '/');
                $directory = $lastSlash === false ? '/' : substr($basePath, 0, $lastSlash + 1);
                $path = $directory . $referencePath;
            }

            $query = $reference['query'] ?? null;
        }

        $segments = explode('/', $path);
        $normalized = [];

        foreach ($segments as $segment) {
            $decoded = strtolower($segment);

            if ($segment === '.' || $decoded === '%2e') {
                continue;
            }

            if (in_array($decoded, ['..', '.%2e', '%2e.', '%2e%2e'], true)) {
                array_pop($normalized);
                continue;
            }

            $normalized[] = $segment;
        }

        $path = implode('/', $normalized);

        if (!str_starts_with($path, '/')) {
            $path = '/' . $path;
        }

        $absolute = $base['scheme'] . '://' . $authority . $path;

        if ($query !== null) {
            $absolute .= '?' . $query;
        }

        if (!$this->isValidHttpUrl($absolute)) {
            throw new RuntimeException('Destinazione di redirect non consentita.');
        }

        return $absolute;
    }

    private function validateRedirectUrl(string $url): array
    {
        if (!$this->isValidHttpUrl($url)) {
            throw new RuntimeException('URL di redirect non valido o non consentito.');
        }

        $parts = parse_url($url);

        if ($parts === false || !isset($parts['host'])) {
            throw new RuntimeException('Impossibile leggere il dominio del redirect.');
        }

        $host = trim($parts['host'], '[]');

        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            if (!$this->isPublicIp($host)) {
                throw new RuntimeException('Il redirect punta a un IP non pubblico.');
            }

            return [$host];
        }

        return $this->resolvePublicIps($host);
    }

    private function canFollowRedirect(int $redirectCount): bool
    {
        return $redirectCount < self::MAX_REDIRECTS;
    }

    private function isPublicIp(string $ip): bool
    {
        return $this->ipValidator->isPublicIp($ip);
    }

    public function validateUrl(string $url): bool
    {
        if (!$this->isValidHttpUrl($url)) {
            return false;
        }

        $parts = parse_url($url);

        if ($parts === false || !isset($parts['host'])) {
            return false;
        }

        $host = trim($parts['host'], '[]');

        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            return $this->isPublicIp($host);
        }

        $this->resolvePublicIps($host);

        return true;
    }

    /**
     * Esegue una singola richiesta GET. È protected per consentire test
     * senza traffico di rete reale.
     */
    protected function performRequest(string $url, array $resolveEntries): array
    {
        $handle = curl_init();

        if ($handle === false) {
            throw new RuntimeException('Impossibile inizializzare cURL.');
        }

        try {
            $options = $this->buildCurlOptions($url, $resolveEntries);

            if (!curl_setopt_array($handle, $options)) {
                throw new RuntimeException('Impossibile configurare la richiesta cURL.');
            }

            $result = curl_exec($handle);

            if ($result === false) {
                if ($this->responseTooLarge) {
                    throw new RuntimeException('La risposta supera il limite di 1 MB.');
                }

                if ($this->headersTooLarge) {
                    throw new RuntimeException('Gli header della risposta superano il limite consentito.');
                }

                throw new RuntimeException('Errore durante la richiesta HTTP: ' . curl_error($handle));
            }

            return [
                'status' => (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE),
                'headers' => $this->responseHeaders,
                'body' => $this->responseBody,
            ];
        } finally {
            curl_close($handle);
        }
    }

    /**
     * Richiede una risorsa pubblica, seguendo manualmente al massimo 3 redirect.
     * Non invia cookie, credenziali o dati forniti dall'utente.
     */
    public function fetch(string $url): array
    {
        if (!$this->isValidHttpUrl($url)) {
            throw new RuntimeException('URL HTTP/HTTPS non valido o porta non consentita.');
        }

        $currentUrl = $url;
        $visited = [];
        $redirectCount = 0;
        $validatedRedirectIps = null;

        while (true) {
            if (isset($visited[$currentUrl])) {
                throw new RuntimeException('Rilevato un ciclo di redirect.');
            }

            $visited[$currentUrl] = true;

            $parts = parse_url($currentUrl);

            if ($parts === false || !isset($parts['host'], $parts['scheme'])) {
                throw new RuntimeException('URL non valido.');
            }

            $host = trim($parts['host'], '[]');
            $port = $parts['port'] ?? (strtolower($parts['scheme']) === 'https' ? 443 : 80);

            if ($validatedRedirectIps !== null) {
                // Riutilizziamo esattamente gli IP verificati per il redirect,
                // evitando una seconda risoluzione DNS prima della connessione.
                $ips = $validatedRedirectIps;
                $validatedRedirectIps = null;
            } else {
                $ips = filter_var($host, FILTER_VALIDATE_IP) !== false
                    ? [$host]
                    : $this->resolvePublicIps($host);
            }

            foreach ($ips as $ip) {
                if (!$this->isPublicIp($ip)) {
                    throw new RuntimeException('Destinazione non pubblica.');
                }
            }

            // Gli IP letterali non richiedono CURLOPT_RESOLVE.
            $resolveEntries = filter_var($host, FILTER_VALIDATE_IP) !== false
                ? []
                : [$this->buildCurlResolveEntry($host, $port, $ips)];

            $response = $this->performRequest($currentUrl, $resolveEntries);
            $status = $response['status'];
            $headers = $response['headers'];

            if (!in_array($status, self::REDIRECT_STATUSES, true)) {
                return [
                    'status' => $status,
                    'headers' => $headers,
                    'body' => $response['body'],
                    'final_url' => $currentUrl,
                    'redirects' => $redirectCount,
                ];
            }

            $locations = $headers['location'] ?? [];

            if ($locations === []) {
                return [
                    'status' => $status,
                    'headers' => $headers,
                    'body' => $response['body'],
                    'final_url' => $currentUrl,
                    'redirects' => $redirectCount,
                ];
            }

            if (count($locations) !== 1) {
                throw new RuntimeException('La risposta contiene più header Location.');
            }

            if (!$this->canFollowRedirect($redirectCount)) {
                throw new RuntimeException('Numero massimo di redirect superato.');
            }

            $nextUrl = $this->resolveRedirectLocation($currentUrl, $locations[0]);

            $currentScheme = strtolower(parse_url($currentUrl, PHP_URL_SCHEME) ?? '');
            $nextScheme = strtolower(parse_url($nextUrl, PHP_URL_SCHEME) ?? '');

            if ($currentScheme === 'https' && $nextScheme === 'http') {
                throw new RuntimeException('Redirect HTTPS verso HTTP non consentito.');
            }

            // Conserva gli IP appena verificati: saranno quelli usati dal pinning
            // nella richiesta successiva, senza una nuova risoluzione DNS.
            $validatedRedirectIps = $this->validateRedirectUrl($nextUrl);

            $currentUrl = $nextUrl;
            $redirectCount++;
        }
    }

    public function getResponseHeaders(): array
    {
        return $this->responseHeaders;
    }
}