<?php

namespace Tests\Unit;

use App\Services\PublicIpValidator;
use PHPUnit\Framework\TestCase;

class PublicIpValidationTest extends TestCase
{
    public function test_public_and_non_public_ip_addresses(): void
    {
        $validator = new PublicIpValidator();

        $testCases = [
            // IPv4 pubblici
            '8.8.8.8' => true,
            '1.1.1.1' => true,
            '192.31.196.1' => true,
            '192.52.193.1' => true,
            '192.175.48.1' => true,
            '192.0.0.9' => true,
            '192.0.0.10' => true,

            // IPv4 privati, riservati o speciali
            '192.168.1.1' => false,
            '127.0.0.1' => false,
            '169.254.169.254' => false,
            '100.64.0.1' => false,
            '224.0.0.1' => false,
            '192.0.0.8' => false,
            '192.0.2.1' => false,
            '198.18.0.1' => false,
            '203.0.113.1' => false,

            // IPv6 pubblici
            '2001:4860:4860::8888' => true,
            '2001:1::1' => true,
            '2001:3::1' => true,
            '2001:4:112::1' => true,
            '2001:20::1' => true,
            '2001:30::1' => true,
            '2620:4f:8000::1' => true,

            // IPv6 privati, riservati o speciali
            'fc00::1' => false,
            'fe80::1' => false,
            '::1' => false,
            '::' => false,
            '2001:2::1' => false,
            '2001:db8::1' => false,
            '2002::1' => false,
            '3fff::1' => false,
            '5f00::1' => false,
            '64:ff9b::1' => false,

            // Verifica i confini delle eccezioni IPv4.
            '192.0.0.11' => false,
            '192.31.197.1' => true,
            '192.52.194.1' => true,

            // Verifica i confini delle eccezioni IPv6.
            '2001:1::4' => false,
            '2001:4:113::1' => false,
            '2620:4f:8001::1' => true,
            '2001:5::1' => false,

            // IPv4 speciali aggiuntivi
'192.0.0.170' => false,
'192.0.0.171' => false,
'192.88.99.1' => false,
'192.88.99.2' => false,
'255.255.255.255' => false,

// IPv6 speciali aggiuntivi
'2001:1::2' => true,
'2001:1::3' => true,
'2001:2::1' => false,
'2001:4860:4860::8844' => true,

// IPv4 mappato in IPv6
'::ffff:127.0.0.1' => false,
'::ffff:8.8.8.8' => false,

// Indirizzo non valido
'999.999.999.999' => false,
'not-an-ip' => false,

        ];

        foreach ($testCases as $ip => $expected) {
            $actual = $validator->isPublicIp($ip);

            $this->assertSame(
                $expected,
                $actual,
                "Risultato inatteso per l'indirizzo IP: {$ip}"
            );
        }
    }
}
