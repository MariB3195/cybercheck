/**
 * CyberCheck - Password Strength Checker
 * Tutte le verifiche vengono eseguite localmente nel browser.
 */

export function analyzePassword(password) {
    const checks = {
        length: password.length >= 12,
        lowercase: /[a-z]/.test(password),
        uppercase: /[A-Z]/.test(password),
        number: /[0-9]/.test(password),
        symbol: /[^A-Za-z0-9]/.test(password),
    };

    const score = Object.values(checks).filter(Boolean).length;

    let strength;

    if (password.length === 0) {
        strength = 'empty';
    } else if (score <= 2) {
        strength = 'weak';
    } else if (score <= 3) {
        strength = 'medium';
    } else if (score === 4) {
        strength = 'strong';
    } else {
        strength = 'very-strong';
    }

    const suggestions = [];

    if (!checks.length) {
        suggestions.push('Usa almeno 12 caratteri.');
    }

    if (!checks.lowercase) {
        suggestions.push('Aggiungi lettere minuscole.');
    }

    if (!checks.uppercase) {
        suggestions.push('Aggiungi lettere maiuscole.');
    }

    if (!checks.number) {
        suggestions.push('Aggiungi almeno un numero.');
    }

    if (!checks.symbol) {
        suggestions.push('Aggiungi almeno un simbolo.');
    }

    return {
        score,
        strength,
        checks,
        suggestions,
    };
}