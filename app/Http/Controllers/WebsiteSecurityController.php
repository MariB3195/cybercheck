<?php

namespace App\Http\Controllers;

use App\Services\SafeHttpClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class WebsiteSecurityController extends Controller
{
    private SafeHttpClient $httpClient;

    public function __construct(SafeHttpClient $httpClient)
    {
        $this->httpClient = $httpClient;
    }

    public function index()
    {
        return view('tools.website-security');
    }

    public function scan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'url' => ['required', 'string', 'max:2048', 'url'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Inserisci un URL valido.',
            ], 422);
        }

        $url = $validator->validated()['url'];

        try {
            $response = $this->httpClient->fetch($url);
        } catch (RuntimeException $exception) {
            return response()->json([
                'success' => false,
                'message' => 'Impossibile completare il controllo. Verifica l’URL e riprova.',
            ], 422);
        }

        $responseHeaders = $response['headers'] ?? [];

        $headers = is_array($responseHeaders)
            ? array_change_key_case($responseHeaders, CASE_LOWER)
            : [];

        $finalUrl = $response['final_url'] ?? $url;

        $isHttps = strtolower(
            (string) parse_url($finalUrl, PHP_URL_SCHEME)
        ) === 'https';

        $checks = [];

        $checks[] = [
            'name' => 'HTTPS',
            'status' => $isHttps ? 'good' : 'warning',
            'message' => $isHttps
                ? 'La connessione finale utilizza HTTPS.'
                : 'La connessione finale non utilizza HTTPS.',
        ];

        $securityHeaders = [
            'strict-transport-security' => 'HSTS',
            'content-security-policy' => 'Content-Security-Policy',
            'x-frame-options' => 'X-Frame-Options',
            'x-content-type-options' => 'X-Content-Type-Options',
            'referrer-policy' => 'Referrer-Policy',
            'permissions-policy' => 'Permissions-Policy',
        ];

        foreach ($securityHeaders as $header => $label) {
            if ($header === 'strict-transport-security' && !$isHttps) {
                $checks[] = [
                    'name' => $label,
                    'status' => 'warning',
                    'message' => 'Non verificabile: il sito non utilizza HTTPS.',
                ];

                continue;
            }

            $present = $this->hasHeaderValue($headers, $header);

            $checks[] = [
                'name' => $label,
                'status' => $present ? 'good' : 'warning',
                'message' => $present
                    ? 'Header presente.'
                    : 'Header non rilevato.',
            ];
        }

        $setCookieHeaders = $headers['set-cookie'] ?? [];

        if (!is_array($setCookieHeaders)) {
            $setCookieHeaders = [$setCookieHeaders];
        }

        $setCookieHeaders = array_values(array_filter(
            $setCookieHeaders,
            fn ($cookie) => is_string($cookie) && trim($cookie) !== ''
        ));

        if (count($setCookieHeaders) === 0) {
            $checks[] = [
                'name' => 'Cookie',
                'status' => 'info',
                'message' => 'La risposta non contiene header Set-Cookie.',
            ];
        } else {
            $allSecure = true;
            $allHttpOnly = true;
            $allSameSite = true;

            foreach ($setCookieHeaders as $cookie) {
                $allSecure = $allSecure && (bool) preg_match(
                    '/(?:^|;)\s*secure\s*(?:;|$)/i',
                    $cookie
                );

                $allHttpOnly = $allHttpOnly && (bool) preg_match(
                    '/(?:^|;)\s*httponly\s*(?:;|$)/i',
                    $cookie
                );

                $allSameSite = $allSameSite && (bool) preg_match(
                    '/(?:^|;)\s*samesite\s*=\s*(lax|strict|none)\s*(?:;|$)/i',
                    $cookie
                );
            }

            $checks[] = [
                'name' => 'Cookie Secure',
                'status' => $allSecure ? 'good' : 'warning',
                'message' => $allSecure
                    ? 'Tutti i cookie rilevati hanno il flag Secure.'
                    : 'Uno o più cookie non hanno il flag Secure.',
            ];

            $checks[] = [
                'name' => 'Cookie HttpOnly',
                'status' => $allHttpOnly ? 'good' : 'warning',
                'message' => $allHttpOnly
                    ? 'Tutti i cookie rilevati hanno il flag HttpOnly.'
                    : 'Uno o più cookie non hanno il flag HttpOnly.',
            ];

            $checks[] = [
                'name' => 'Cookie SameSite',
                'status' => $allSameSite ? 'good' : 'warning',
                'message' => $allSameSite
                    ? 'Tutti i cookie specificano un valore SameSite valido.'
                    : 'Uno o più cookie non specificano un valore SameSite valido.',
            ];
        }

        return response()->json([
            'success' => true,
            'message' => 'Controllo completato.',
            'url' => $finalUrl,
            'http_status' => $response['status'] ?? null,
            'redirects' => $response['redirects'] ?? 0,
            'checks' => $checks,
        ]);
    }

    private function hasHeaderValue(array $headers, string $header): bool
    {
        $values = $headers[$header] ?? [];

        if (!is_array($values)) {
            $values = [$values];
        }

        foreach ($values as $value) {
            if (is_string($value) && trim($value) !== '') {
                return true;
            }
        }

        return false;
    }
}
