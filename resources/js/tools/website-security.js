/**
 * CyberCheck - Website Security Checker
 * Invio della richiesta e visualizzazione dei risultati.
 */

const translations = {
    it: {
        loading: 'Analisi in corso...',
        analyze: 'Analizza sito',
        error: 'Errore durante la richiesta.',
        invalidResponse: 'Il server ha restituito una risposta non valida.',
        good: 'OK',
        warning: 'Attenzione',
        info: 'Info',
        unknown: 'Non disponibile'
    },
    en: {
        loading: 'Analyzing...',
        analyze: 'Analyze website',
        error: 'An error occurred during the request.',
        invalidResponse: 'The server returned an invalid response.',
        good: 'OK',
        warning: 'Warning',
        info: 'Info',
        unknown: 'Not available'
    }
};

function getLanguage() {
    return document.documentElement.lang.toLowerCase().startsWith('en')
        ? 'en'
        : 'it';
}

function getText(key) {
    return translations[getLanguage()][key];
}

// Conserva gli ultimi risultati per poterli visualizzare
// nuovamente quando cambia la lingua.
let lastScanResults = null;

/**
 * Invia l'URL al backend Laravel.
 */
export async function scanWebsite(url) {
    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    const response = await fetch('/website-security/scan', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken || ''
        },
        body: JSON.stringify({ url })
    });

    let data;

    try {
        data = await response.json();
    } catch {
        throw new Error(getText('invalidResponse'));
    }

    if (
        !data ||
        typeof data !== 'object' ||
        Array.isArray(data) ||
        !response.ok ||
        data.success !== true
    ) {
        throw new Error(
            typeof data?.message === 'string'
                ? data.message
                : getText('error')
        );
    }

    if (
        !Array.isArray(data.checks) ||
        !data.checks.every(check =>
            check &&
            typeof check === 'object' &&
            !Array.isArray(check) &&
            typeof check.name === 'string' &&
            typeof check.message === 'string' &&
            typeof check.status === 'string'
        )
    ) {
        throw new Error(getText('invalidResponse'));
    }

    return data;
}

/**
 * Crea elementi HTML usando esclusivamente textContent.
 */
function createTextElement(tag, className, text) {
    const element = document.createElement(tag);

    if (className) {
        element.className = className;
    }

    element.textContent = text ?? '';

    return element;
}

/**
 * Visualizza i risultati ricevuti dal backend.
 */
function displayResults(data) {
    const results = document.getElementById(
        'website-security-results'
    );

    const urlOutput = document.getElementById(
        'website-security-url'
    );

    const statusOutput = document.getElementById(
        'website-security-status'
    );

    const redirectsOutput = document.getElementById(
        'website-security-redirects'
    );

    const checksOutput = document.getElementById(
        'website-security-checks'
    );

    if (
        !results ||
        !urlOutput ||
        !statusOutput ||
        !redirectsOutput ||
        !checksOutput
    ) {
        throw new Error(getText('invalidResponse'));
    }

    urlOutput.textContent = data.url || getText('unknown');

    statusOutput.textContent =
        data.http_status ?? getText('unknown');

    redirectsOutput.textContent =
        data.redirects ?? getText('unknown');

    checksOutput.replaceChildren();

    data.checks.forEach(check => {
        const item = document.createElement('li');
        item.className = 'website-security-result-item';

        const status = ['good', 'warning', 'info'].includes(check.status)
            ? check.status
            : 'info';

        item.classList.add(`status-${status}`);

        const label = createTextElement(
            'strong',
            'website-security-result-name',
            check.name
        );

        const badge = createTextElement(
            'span',
            `website-security-result-status status-${status}`,
            getText(status)
        );

        const message = createTextElement(
            'p',
            'website-security-result-message',
            check.message
        );

        item.append(label, badge, message);
        checksOutput.appendChild(item);
    });

    results.hidden = false;
    results.setAttribute('aria-busy', 'false');
}

/**
 * Inizializza il form.
 */
function initializeWebsiteSecurity() {
    const form = document.getElementById('website-security-form');

    if (!form) {
        return;
    }

    const urlInput = document.getElementById('website-url');
    const button = document.getElementById('website-security-button');
    const errorBox = document.getElementById('website-security-error');
    const results = document.getElementById('website-security-results');

    if (!urlInput || !button || !errorBox || !results) {
        return;
    }

    form.addEventListener('submit', async event => {
        event.preventDefault();

        lastScanResults = null;

        errorBox.textContent = '';
        errorBox.hidden = true;

        results.hidden = true;
        results.setAttribute('aria-busy', 'true');

        button.disabled = true;
        button.textContent = getText('loading');

        try {
            const data = await scanWebsite(urlInput.value.trim());

            lastScanResults = data;
            displayResults(data);
        } catch (error) {
            lastScanResults = null;

            errorBox.textContent = error.message || getText('error');
            errorBox.hidden = false;

            results.hidden = true;
            results.setAttribute('aria-busy', 'false');
        } finally {
            button.disabled = false;
            button.textContent = getText('analyze');
        }
    });
}

/**
 * Aggiorna i testi quando cambia la lingua.
 */
document.addEventListener('cybercheck:language-change', () => {
    const button = document.getElementById('website-security-button');

    if (button && !button.disabled) {
        button.textContent = getText('analyze');
    }

    if (lastScanResults) {
        displayResults(lastScanResults);
    }
});

initializeWebsiteSecurity();