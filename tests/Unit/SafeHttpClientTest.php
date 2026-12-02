<?php

namespace Tests\Unit;

use App\Services\PublicIpValidator;
use App\Services\SafeHttpClient;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use RuntimeException;

class SafeHttpClientTest extends TestCase
{
    private function client(): SafeHttpClient
    {
        return new SafeHttpClient(new PublicIpValidator());
    }

    public function test_public_and_non_public_ip_addresses(): void
    {
        $client = $this->client();
        $method = new ReflectionMethod(SafeHttpClient::class, 'isPublicIp');

        $cases = [
            '8.8.8.8' => true,
            '1.1.1.1' => true,
            '192.168.1.1' => false,
            '127.0.0.1' => false,
            '169.254.169.254' => false,
            '100.64.0.1' => false,
            '224.0.0.1' => false,
            '2001:4860:4860::8888' => true,
            'fc00::1' => false,
            'fe80::1' => false,
            '::1' => false,
        ];

        foreach ($cases as $ip => $expected) {
            $this->assertSame($expected, $method->invoke($client, $ip), $ip);
        }
    }

    public function test_http_url_validation(): void
    {
        $client = $this->client();
        $method = new ReflectionMethod(SafeHttpClient::class, 'isValidHttpUrl');

        $cases = [
            'https://example.com' => true,
            'http://example.com' => true,
            'https://example.com:443' => true,
            'http://example.com:80' => true,
            'ftp://example.com' => false,
            'https://example.com:8080' => false,
            'http://example.com:443' => false,
            'https://user:password@example.com' => false,
            'not-a-valid-url' => false,
        ];

        foreach ($cases as $url => $expected) {
            $this->assertSame($expected, $method->invoke($client, $url), $url);
        }
    }

    public function test_local_hostnames_are_rejected(): void
    {
        $client = $this->client();
        $method = new ReflectionMethod(SafeHttpClient::class, 'resolvePublicIps');

        foreach ([
            'localhost',
            'localhost.localdomain',
            'metadata.google.internal',
            'server.local',
            'server.test',
            'example.invalid',
            'example.example',
        ] as $host) {
            try {
                $method->invoke($client, $host);
                $this->fail("Host {$host} avrebbe dovuto essere rifiutato.");
            } catch (\ReflectionException $exception) {
                throw $exception;
            } catch (RuntimeException $exception) {
                $this->assertNotEmpty($exception->getMessage());
            }
        }
    }

    public function test_curl_resolve_entry_generation(): void
    {
        $client = $this->client();
        $method = new ReflectionMethod(SafeHttpClient::class, 'buildCurlResolveEntry');

        $this->assertSame(
            'example.com:443:8.8.8.8',
            $method->invoke($client, 'example.com', 443, '8.8.8.8')
        );

        $this->assertSame(
            'example.com:443:[2001:4860:4860::8888]',
            $method->invoke($client, 'example.com', 443, '2001:4860:4860::8888')
        );

        $this->expectException(RuntimeException::class);
        $method->invoke($client, 'example.com', 443, '192.168.1.1');
    }

    public function test_curl_resolve_entry_supports_multiple_ips(): void
    {
        $client = $this->client();
        $method = new ReflectionMethod(SafeHttpClient::class, 'buildCurlResolveEntry');

        $this->assertSame(
            'example.com:443:8.8.8.8,1.1.1.1,[2001:4860:4860::8888]',
            $method->invoke($client, 'example.com', 443, [
                '8.8.8.8',
                '1.1.1.1',
                '2001:4860:4860::8888',
            ])
        );
    }

    public function test_curl_options_are_secure_and_pin_dns_when_requested(): void
    {
        $client = $this->client();
        $method = new ReflectionMethod(SafeHttpClient::class, 'buildCurlOptions');

        $options = $method->invoke($client, 'https://example.com', [
            'example.com:443:8.8.8.8',
        ]);

        $this->assertSame('https://example.com', $options[CURLOPT_URL]);
        $this->assertSame(['example.com:443:8.8.8.8'], $options[CURLOPT_RESOLVE]);
        $this->assertTrue($options[CURLOPT_SSL_VERIFYPEER]);
        $this->assertSame(2, $options[CURLOPT_SSL_VERIFYHOST]);
        $this->assertFalse($options[CURLOPT_FOLLOWLOCATION]);
        $this->assertSame(0, $options[CURLOPT_MAXREDIRS]);
        $this->assertSame('', $options[CURLOPT_PROXY]);
        $this->assertSame('*', $options[CURLOPT_NOPROXY]);
        $this->assertSame(CURL_NETRC_IGNORED, $options[CURLOPT_NETRC]);
        $this->assertSame(CURLAUTH_NONE, $options[CURLOPT_HTTPAUTH]);
        $this->assertSame(CURLPROTO_HTTP | CURLPROTO_HTTPS, $options[CURLOPT_PROTOCOLS]);

        $ipOptions = $method->invoke($client, 'https://8.8.8.8');
        $this->assertArrayNotHasKey(CURLOPT_RESOLVE, $ipOptions);
    }

    public function test_response_body_limit_and_storage(): void
    {
        $client = $this->client();
        $method = new ReflectionMethod(SafeHttpClient::class, 'handleResponseChunk');
        $handle = curl_init();
        $downloadedBytes = 0;

        try {
            $first = str_repeat('A', 512 * 1024);
            $this->assertSame(
                strlen($first),
                $method->invokeArgs($client, [$handle, $first, &$downloadedBytes])
            );

            $this->assertSame(512 * 1024, $downloadedBytes);

            $second = str_repeat('B', 600 * 1024);
            $this->assertSame(
                0,
                $method->invokeArgs($client, [$handle, $second, &$downloadedBytes])
            );

            $this->assertSame(512 * 1024, $downloadedBytes);
        } finally {
            curl_close($handle);
        }
    }

    public function test_response_header_size_limit(): void
    {
        $client = $this->client();
        $method = new ReflectionMethod(SafeHttpClient::class, 'buildCurlOptions');
        $options = $method->invoke($client, 'https://example.com', [
            'example.com:443:8.8.8.8',
        ]);

        $callback = $options[CURLOPT_HEADERFUNCTION];
        $handle = curl_init();

        try {
            $this->assertSame(16 * 1024, $callback($handle, str_repeat('A', 16 * 1024)));
            $this->assertSame(0, $callback($handle, str_repeat('B', 17 * 1024)));
        } finally {
            curl_close($handle);
        }
    }

    public function test_relative_redirect_resolution(): void
    {
        $client = $this->client();
        $method = new ReflectionMethod(SafeHttpClient::class, 'resolveRedirectLocation');
        $base = 'https://example.com/a/b';

        $this->assertSame('https://example.com/pagina', $method->invoke($client, $base, '/pagina'));
        $this->assertSame('https://example.com/pagina', $method->invoke($client, $base, '../pagina'));
        $this->assertSame('https://example.com/pagina', $method->invoke($client, $base, 'https://example.com/pagina'));
        $this->assertSame('https://example.com/pagina', $method->invoke($client, $base, '//example.com/pagina'));

        $this->expectException(RuntimeException::class);
        $method->invoke($client, $base, 'javascript:alert(1)');
    }

    public function test_fetch_returns_final_response_without_real_network(): void
    {
        $client = new class(new PublicIpValidator()) extends SafeHttpClient {
            protected function performRequest(string $url, array $resolveEntries): array
            {
                return [
                    'status' => 200,
                    'headers' => ['content-type' => ['text/plain']],
                    'body' => 'Risposta simulata',
                ];
            }
        };

        $response = $client->fetch('https://8.8.8.8/');

        $this->assertSame(200, $response['status']);
        $this->assertSame('Risposta simulata', $response['body']);
        $this->assertSame('https://8.8.8.8/', $response['final_url']);
        $this->assertSame(0, $response['redirects']);
    }

    public function test_fetch_rejects_https_to_http_downgrade(): void
    {
        $client = new class(new PublicIpValidator()) extends SafeHttpClient {
            private int $calls = 0;

            protected function performRequest(string $url, array $resolveEntries): array
            {
                $this->calls++;

                return [
                    'status' => 302,
                    'headers' => ['location' => ['http://1.1.1.1/']],
                    'body' => '',
                ];
            }
        };

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('HTTPS verso HTTP');
        $client->fetch('https://8.8.8.8/');
    }

    public function test_fetch_follows_a_public_redirect_manually(): void
    {
        $client = new class(new PublicIpValidator()) extends SafeHttpClient {
            private int $calls = 0;

            protected function performRequest(string $url, array $resolveEntries): array
            {
                $this->calls++;

                if ($this->calls === 1) {
                    return [
                        'status' => 302,
                        'headers' => ['location' => ['https://1.1.1.1/final']],
                        'body' => '',
                    ];
                }

                return [
                    'status' => 200,
                    'headers' => ['content-type' => ['text/plain']],
                    'body' => 'ok',
                ];
            }
        };

        $response = $client->fetch('https://8.8.8.8/start');

        $this->assertSame(200, $response['status']);
        $this->assertSame('https://1.1.1.1/final', $response['final_url']);
        $this->assertSame(1, $response['redirects']);
        $this->assertSame('ok', $response['body']);
    }

    public function test_fetch_rejects_redirect_to_private_ip_before_second_request(): void
    {
        $client = new class(new PublicIpValidator()) extends SafeHttpClient {
            protected function performRequest(string $url, array $resolveEntries): array
            {
                return [
                    'status' => 302,
                    'headers' => ['location' => ['http://127.0.0.1/admin']],
                    'body' => '',
                ];
            }
        };

        $this->expectException(RuntimeException::class);
        $client->fetch('https://8.8.8.8/');
    }

    public function test_fetch_rejects_multiple_location_headers(): void
    {
        $client = new class(new PublicIpValidator()) extends SafeHttpClient {
            protected function performRequest(string $url, array $resolveEntries): array
            {
                return [
                    'status' => 302,
                    'headers' => [
                        'location' => [
                            'https://1.1.1.1/',
                            'https://8.8.8.8/',
                        ],
                    ],
                    'body' => '',
                ];
            }
        };

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('più header Location');
        $client->fetch('https://8.8.8.8/');
    }

    public function test_response_headers_are_retrievable(): void
    {
        $this->assertSame([], $this->client()->getResponseHeaders());
    }
}