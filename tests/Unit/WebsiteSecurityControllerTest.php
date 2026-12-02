<?php

namespace Tests\Unit;

use App\Services\PublicIpValidator;
use App\Services\SafeHttpClient;
use Tests\TestCase;
use Mockery;

class WebsiteSecurityControllerTest extends TestCase
{
    public function test_safe_http_client_rejects_non_public_ip_addresses(): void
    {
        $validator = new PublicIpValidator();
        $httpClient = new SafeHttpClient($validator);

        $testCases = [
            'https://8.8.8.8' => true,
            'https://192.168.1.1' => false,
            'https://127.0.0.1' => false,
            'https://100.64.0.1' => false,
            'https://169.254.169.254' => false,
            'https://224.0.0.1' => false,
        ];

        foreach ($testCases as $url => $expected) {
            $this->assertSame(
                $expected,
                $httpClient->validateUrl($url),
                "Risultato inatteso per: {$url}"
            );
        }
    }

    public function test_empty_security_header_is_not_reported_as_present(): void
    {
        $checks = $this->scanWithHeaders([
            'content-security-policy' => ['', '  '],
            'x-frame-options' => ['DENY'],
        ]);

        $statuses = array_column($checks, 'status', 'name');

        $this->assertSame('warning', $statuses['Content-Security-Policy']);
        $this->assertSame('good', $statuses['X-Frame-Options']);
    }


public function test_valid_samesite_values_are_accepted(): void
{
    foreach (['Lax', 'Strict', 'None'] as $value) {
        $checks = $this->scanWithHeaders([
            'set-cookie' => [
                "session=abc; Secure; HttpOnly; SameSite={$value}",
            ],
        ]);

        $statuses = array_column($checks, 'status', 'name');

        $this->assertSame(
            'good',
            $statuses['Cookie SameSite'],
            "SameSite={$value} dovrebbe essere valido."
        );
    }
}


    public function test_invalid_samesite_value_is_rejected(): void
    {
        $checks = $this->scanWithHeaders([
            'set-cookie' => [
                'session=abc; Secure; HttpOnly; SameSite=InvalidValue',
            ],
        ]);

        $statuses = array_column($checks, 'status', 'name');

        $this->assertSame('warning', $statuses['Cookie SameSite']);
    }

    public function test_cookie_without_samesite_is_reported_as_warning(): void
    {
        $checks = $this->scanWithHeaders([
            'set-cookie' => [
                'session=abc; Secure; HttpOnly',
            ],
        ]);

        $statuses = array_column($checks, 'status', 'name');

        $this->assertSame('warning', $statuses['Cookie SameSite']);
    }

    private function scanWithHeaders(array $headers): array
    {
        $httpClient = Mockery::mock(SafeHttpClient::class);

       $httpClient->shouldReceive('fetch')
    ->with('https://example.com')
    ->andReturnUsing(function () use ($headers) {
        return [
            'headers' => $headers,
            'final_url' => 'https://example.com',
            'status' => 200,
            'redirects' => 0,
        ];
    });

        $this->app->instance(SafeHttpClient::class, $httpClient);

        $response = $this->postJson(
            route('website-security.scan'),
            ['url' => 'https://example.com']
        );

        $response->assertOk()
            ->assertJsonPath('success', true);

        return $response->json('checks');
    }
}
