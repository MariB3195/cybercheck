/**
 * CyberCheck - Hash Generator
 * Generazione locale di hash SHA-256 e SHA-512.
 * I dati non vengono inviati ad alcun server.
 */

export async function generateHash(text, algorithm = 'SHA-256') {
    const supportedAlgorithms = ['SHA-256', 'SHA-512'];

    if (!supportedAlgorithms.includes(algorithm)) {
        throw new Error('Algoritmo non supportato.');
    }

    if (!window.crypto || !window.crypto.subtle) {
        throw new Error(
            'Web Crypto API non disponibile. Utilizza HTTPS o localhost.'
        );
    }

    const encoder = new TextEncoder();
    const data = encoder.encode(text);

    const hashBuffer = await window.crypto.subtle.digest(
        algorithm,
        data
    );

    const hashArray = Array.from(new Uint8Array(hashBuffer));

    const hashHex = hashArray
        .map(byte => byte.toString(16).padStart(2, '0'))
        .join('');

    return hashHex;
}
