/**
 * CyberCheck - JWT Decoder
 * Decodifica locale di JWT.
 * Non verifica la firma del token.
 * Il token non viene inviato ad alcun server.
 */

function decodeBase64Url(value) {
    if (
        typeof value !== 'string' ||
        !/^[A-Za-z0-9_-]+$/.test(value) ||
        value.length % 4 === 1
    ) {
        throw new Error('Segmento Base64URL non valido.');
    }

    const base64 = value
        .replace(/-/g, '+')
        .replace(/_/g, '/');

    const padded = base64.padEnd(
        Math.ceil(base64.length / 4) * 4,
        '='
    );

    const binary = atob(padded);

    const bytes = Uint8Array.from(
        binary,
        character => character.charCodeAt(0)
    );

    return new TextDecoder('utf-8', { fatal: true }).decode(bytes);
}

export function decodeJWT(token) {
    if (typeof token !== 'string' || !token.trim()) {
        throw new Error('Inserisci un token JWT.');
    }

    if (token.length > 100000) {
        throw new Error('Il token JWT è troppo lungo.');
    }

    const parts = token.trim().split('.');

    if (
        parts.length !== 3 ||
        parts.some(part =>
            !part ||
            !/^[A-Za-z0-9_-]+$/.test(part) ||
            part.length % 4 === 1
        )
    ) {
        throw new Error('Formato JWT non valido.');
    }

    try {
        const header = JSON.parse(decodeBase64Url(parts[0]));
        const payload = JSON.parse(decodeBase64Url(parts[1]));

        return {
            header,
            payload,
            signature: parts[2]
        };
    } catch (error) {
        throw new Error('Token JWT non valido o contenuto malformato.');
    }
}
