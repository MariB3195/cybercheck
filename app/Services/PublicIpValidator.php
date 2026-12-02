<?php

namespace App\Services;

class PublicIpValidator
{
    /**
     * Verifica se un indirizzo IP è pubblico.
     */

public function isPublicIp(string $ip): bool
{
    if (filter_var($ip, FILTER_VALIDATE_IP) === false) {
        return false;
    }

    $isIpv4 = filter_var(
        $ip,
        FILTER_VALIDATE_IP,
        FILTER_FLAG_IPV4
    ) !== false;

    // Eccezioni specifiche globalmente raggiungibili secondo IANA.
    $publicSpecialRanges = $isIpv4
        ? [
            '192.0.0.9/32',
            '192.0.0.10/32',
            '192.31.196.0/24',
            '192.52.193.0/24',
            '192.175.48.0/24',
        ]
        : [
            '2001:1::1/128',
            '2001:1::2/128',
            '2001:1::3/128',
            '2001:3::/32',
            '2001:4:112::/48',
            '2001:20::/28',
            '2001:30::/28',
            '2620:4f:8000::/48',
        ];

    foreach ($publicSpecialRanges as $range) {
        if ($this->isIpInCidr($ip, $range)) {
            return true;
        }
    }

    $ipv4BlockedRanges = [
        '0.0.0.0/8',
        '10.0.0.0/8',
        '100.64.0.0/10',
        '127.0.0.0/8',
        '169.254.0.0/16',
        '172.16.0.0/12',
        '192.0.0.0/24',
        '192.0.2.0/24',
        '192.88.99.0/24',
        '192.168.0.0/16',
        '198.18.0.0/15',
        '198.51.100.0/24',
        '203.0.113.0/24',
        '224.0.0.0/4',
        '240.0.0.0/4',
        '255.255.255.255/32',
    ];

    $ipv6BlockedRanges = [
        '::/128',
        '::1/128',
        '::ffff:0:0/96',
        '64:ff9b::/96',
        '64:ff9b:1::/48',
        '100::/64',
        '100:0:0:1::/64',
        '2001::/23',
        '2001:db8::/32',
        '2002::/16',
        '3fff::/20',
        '5f00::/16',
        'fc00::/7',
        'fe80::/10',
        'ff00::/8',
    ];

    // Gli IPv6 devono appartenere allo spazio Global Unicast.
    if (!$isIpv4 && !$this->isIpInCidr($ip, '2000::/3')) {
        return false;
    }

    $blockedRanges = $isIpv4
        ? $ipv4BlockedRanges
        : $ipv6BlockedRanges;

    foreach ($blockedRanges as $range) {
        if ($this->isIpInCidr($ip, $range)) {
            return false;
        }
    }

    return filter_var(
        $ip,
        FILTER_VALIDATE_IP,
        FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
    ) !== false;
}

    /**
     * Verifica se un IP appartiene a un intervallo CIDR.
     */
    private function isIpInCidr(string $ip, string $cidr): bool
    {
        [$network, $prefix] = explode('/', $cidr);

        $ipBinary = inet_pton($ip);
        $networkBinary = inet_pton($network);

        if (
            $ipBinary === false ||
            $networkBinary === false ||
            strlen($ipBinary) !== strlen($networkBinary)
        ) {
            return false;
        }

        $prefix = (int) $prefix;

        if ($prefix < 0 || $prefix > strlen($ipBinary) * 8) {
            return false;
        }

        $fullBytes = intdiv($prefix, 8);
        $remainingBits = $prefix % 8;

        if (
            substr($ipBinary, 0, $fullBytes) !==
            substr($networkBinary, 0, $fullBytes)
        ) {
            return false;
        }

        if ($remainingBits === 0) {
            return true;
        }

        $mask = (0xFF << (8 - $remainingBits)) & 0xFF;

        return (ord($ipBinary[$fullBytes]) & $mask) ===
            (ord($networkBinary[$fullBytes]) & $mask);
    }
}