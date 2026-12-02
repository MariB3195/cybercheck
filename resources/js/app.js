import {
    initializeLanguage,
    getLanguage
} from './language.js';

import { analyzePassword } from './tools/password-checker.js';
import { generateHash } from './tools/hash-generator.js';
import { decodeJWT } from './tools/jwt-decoder.js';

import {
    generateSecurityReport,
    downloadSecurityReport
} from './tools/security-report.js';

// ======================================
// LANGUAGE SWITCHER
// ======================================

initializeLanguage();

// ======================================
// PASSWORD STRENGTH CHECKER
// ======================================

const passwordInput = document.getElementById('password-input');
const togglePassword = document.getElementById('toggle-password');

const passwordTranslations = {
    it: {
        empty: '—',
        weak: 'Debole',
        medium: 'Media',
        strong: 'Forte',
        veryStrong: 'Molto forte',
        show: 'Mostra',
        hide: 'Nascondi',
        showAria: 'Mostra password',
        hideAria: 'Nascondi password',
        checks: {
            length: 'Almeno 12 caratteri',
            lowercase: 'Lettere minuscole',
            uppercase: 'Lettere maiuscole',
            number: 'Almeno un numero',
            symbol: 'Almeno un simbolo'
        }
    },
    en: {
        empty: '—',
        weak: 'Weak',
        medium: 'Medium',
        strong: 'Strong',
        veryStrong: 'Very strong',
        show: 'Show',
        hide: 'Hide',
        showAria: 'Show password',
        hideAria: 'Hide password',
        checks: {
            length: 'At least 12 characters',
            lowercase: 'Lowercase letters',
            uppercase: 'Uppercase letters',
            number: 'At least one number',
            symbol: 'At least one symbol'
        }
    }
};

const getPasswordTranslations = () => passwordTranslations[getLanguage()];

if (passwordInput) {
    const strengthLabel = document.getElementById('strength-label');
    const strengthBar = document.getElementById('strength-bar');

    const checkElements = {
        length: document.getElementById('check-length'),
        lowercase: document.getElementById('check-lowercase'),
        uppercase: document.getElementById('check-uppercase'),
        number: document.getElementById('check-number'),
        symbol: document.getElementById('check-symbol')
    };

    const percentages = {
        weak: 25,
        medium: 50,
        strong: 75,
        'very-strong': 100
    };

    const colors = {
        empty: '#334155',
        weak: '#ef4444',
        medium: '#f59e0b',
        strong: '#84cc16',
        'very-strong': '#22c55e'
    };

    function updatePasswordAnalysis() {
        const translations = getPasswordTranslations();
        const password = passwordInput.value;

        if (!strengthLabel || !strengthBar) {
            return;
        }

        if (!password) {
            strengthLabel.textContent = translations.empty;
            strengthBar.style.width = '0%';
            strengthBar.style.backgroundColor = colors.empty;

            Object.entries(checkElements).forEach(([key, element]) => {
                if (!element) return;

                element.textContent = `○ ${translations.checks[key]}`;
                element.style.color = '#94a3b8';
            });

            return;
        }

        const result = analyzePassword(password);

        const labels = {
            weak: translations.weak,
            medium: translations.medium,
            strong: translations.strong,
            'very-strong': translations.veryStrong
        };

        strengthLabel.textContent = labels[result.strength];
        strengthBar.style.width = `${percentages[result.strength] ?? 0}%`;
        strengthBar.style.backgroundColor =
            colors[result.strength] ?? colors.empty;

        Object.entries(result.checks).forEach(([key, passed]) => {
            const element = checkElements[key];

            if (!element) return;

            element.textContent =
                `${passed ? '✓' : '✕'} ${translations.checks[key]}`;

            element.style.color = passed ? '#22c55e' : '#94a3b8';
        });
    }

    passwordInput.addEventListener('input', updatePasswordAnalysis);

    if (togglePassword) {
        togglePassword.addEventListener('click', () => {
            const translations = getPasswordTranslations();
            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';

            togglePassword.textContent = isHidden
                ? translations.hide
                : translations.show;

            togglePassword.setAttribute(
                'aria-label',
                isHidden ? translations.hideAria : translations.showAria
            );

            togglePassword.setAttribute('aria-pressed', String(isHidden));
        });
    }

    document.addEventListener('cybercheck:language-change', () => {
        updatePasswordAnalysis();

        if (togglePassword) {
            const translations = getPasswordTranslations();
            const isVisible = passwordInput.type === 'text';

            togglePassword.textContent = isVisible
                ? translations.hide
                : translations.show;

            togglePassword.setAttribute(
                'aria-label',
                isVisible ? translations.hideAria : translations.showAria
            );
        }
    });

    updatePasswordAnalysis();
}

// ======================================
// HASH GENERATOR
// ======================================

const hashInput = document.getElementById('hash-input');
const hashAlgorithm = document.getElementById('hash-algorithm');
const generateHashButton = document.getElementById('generate-hash');
const copyHashButton = document.getElementById('copy-hash');
const hashOutput = document.getElementById('hash-output');

const hashTranslations = {
    it: {
        empty: 'Modifica il testo e genera un nuovo hash.',
        insert: 'Inserisci prima un testo.',
        generating: 'Generazione in corso...',
        generate: 'Genera hash →',
        copy: 'Copia',
        copied: 'Copiato!',
        copyError: 'Impossibile copiare il risultato.'
    },
    en: {
        empty: 'Edit the text and generate a new hash.',
        insert: 'Enter some text first.',
        generating: 'Generating...',
        generate: 'Generate hash →',
        copy: 'Copy',
        copied: 'Copied!',
        copyError: 'Unable to copy the result.'
    }
};

const getHashTranslations = () => hashTranslations[getLanguage()];

if (
    hashInput &&
    hashAlgorithm &&
    generateHashButton &&
    copyHashButton &&
    hashOutput
) {
    let currentHash = '';
    let hashCopied = false;
    let hashGenerating = false;

    function resetHashResult() {
        currentHash = '';
        hashCopied = false;

        hashOutput.textContent = getHashTranslations().empty;
        copyHashButton.disabled = true;
        copyHashButton.textContent = getHashTranslations().copy;
    }

    hashInput.addEventListener('input', resetHashResult);
    hashAlgorithm.addEventListener('change', resetHashResult);

    generateHashButton.addEventListener('click', async () => {
        const text = hashInput.value;
        const algorithm = hashAlgorithm.value;
        const translations = getHashTranslations();

        if (!text) {
            currentHash = '';
            hashCopied = false;
            hashOutput.textContent = translations.insert;
            copyHashButton.disabled = true;
            return;
        }

        hashGenerating = true;
        hashCopied = false;
        currentHash = '';

        generateHashButton.disabled = true;
        generateHashButton.textContent = translations.generating;

        copyHashButton.disabled = true;
        copyHashButton.textContent = translations.copy;

        hashOutput.textContent = translations.generating;

        try {
            const result = await generateHash(text, algorithm);

            // Evita di mostrare un risultato relativo a dati modificati.
            if (
                hashInput.value !== text ||
                hashAlgorithm.value !== algorithm
            ) {
                return;
            }

            currentHash = result;
            hashOutput.textContent = currentHash;
            copyHashButton.disabled = false;
        } catch (error) {
            if (
                hashInput.value === text &&
                hashAlgorithm.value === algorithm
            ) {
                currentHash = '';
                hashOutput.textContent = error.message;
                copyHashButton.disabled = true;
            }
        } finally {
            hashGenerating = false;
            generateHashButton.disabled = false;
            generateHashButton.textContent = getHashTranslations().generate;
        }
    });

    copyHashButton.addEventListener('click', async () => {
        if (!currentHash) return;

        try {
            await navigator.clipboard.writeText(currentHash);
            hashCopied = true;
            copyHashButton.textContent = getHashTranslations().copied;
        } catch {
            hashOutput.textContent = getHashTranslations().copyError;
        }
    });

    document.addEventListener('cybercheck:language-change', () => {
        const translations = getHashTranslations();

        if (!currentHash) {
            hashOutput.textContent = translations.empty;
        }

        copyHashButton.textContent = hashCopied
            ? translations.copied
            : translations.copy;

        if (!hashGenerating) {
            generateHashButton.textContent = translations.generate;
        } else {
            generateHashButton.textContent = translations.generating;
            hashOutput.textContent = translations.generating;
        }
    });
}

// ======================================
// JWT DECODER
// ======================================

const jwtInput = document.getElementById('jwt-input');
const decodeJwtButton = document.getElementById('decode-jwt');
const jwtError = document.getElementById('jwt-error');
const jwtResults = document.getElementById('jwt-results');

const jwtHeader = document.getElementById('jwt-header');
const jwtPayload = document.getElementById('jwt-payload');
const jwtSignature = document.getElementById('jwt-signature');

const jwtTranslations = {
    it: {
        loading: 'Decodifica in corso...',
        decode: 'Decodifica JWT →'
    },
    en: {
        loading: 'Decoding...',
        decode: 'Decode JWT →'
    }
};

const getJwtTranslations = () => jwtTranslations[getLanguage()];

if (
    jwtInput &&
    decodeJwtButton &&
    jwtError &&
    jwtResults &&
    jwtHeader &&
    jwtPayload &&
    jwtSignature
) {
    let jwtDecoding = false;

    function resetJWTResults() {
        jwtResults.hidden = true;
        jwtError.textContent = '';
        jwtHeader.textContent = '';
        jwtPayload.textContent = '';
        jwtSignature.textContent = '';
    }

    jwtInput.addEventListener('input', resetJWTResults);

    decodeJwtButton.addEventListener('click', () => {
        resetJWTResults();

        jwtDecoding = true;
        decodeJwtButton.disabled = true;
        decodeJwtButton.textContent = getJwtTranslations().loading;

        try {
            const result = decodeJWT(jwtInput.value);

            jwtHeader.textContent = JSON.stringify(result.header, null, 2);
            jwtPayload.textContent = JSON.stringify(result.payload, null, 2);
            jwtSignature.textContent = result.signature;

            jwtResults.hidden = false;
        } catch (error) {
            jwtError.textContent = error.message;
        } finally {
            jwtDecoding = false;
            decodeJwtButton.disabled = false;
            decodeJwtButton.textContent = getJwtTranslations().decode;
        }
    });

    document.addEventListener('cybercheck:language-change', () => {
        decodeJwtButton.textContent = jwtDecoding
            ? getJwtTranslations().loading
            : getJwtTranslations().decode;
    });
}

// ======================================
// SECURITY REPORT
// ======================================

const generateReportButton = document.getElementById('generate-report-button');
const downloadReportButton = document.getElementById('download-report-button');
const reportSummary = document.getElementById('report-summary');
const reportMessage = document.getElementById('report-message');

if (
    generateReportButton &&
    downloadReportButton &&
    reportSummary &&
    reportMessage
) {
    let currentReport = null;

    function getToolResults(language) {
        const translations = {
            it: [
                {
                    tool: 'Password Strength Checker',
                    status: 'Available',
                    type: 'Strumento lato client',
                    description: 'Analizza localmente nel browser la robustezza di una password.',
                    limitations: 'Non verifica se una password è comparsa in violazioni di dati.'
                },
                {
                    tool: 'Hash Generator',
                    status: 'Available',
                    type: 'Strumento lato client',
                    description: 'Genera hash SHA-256 e SHA-512 localmente tramite Web Crypto.',
                    limitations: 'Non verifica le firme digitali.'
                },
                {
                    tool: 'JWT Decoder',
                    status: 'Available',
                    type: 'Strumento lato client',
                    description: 'Decodifica header, payload e firma di un JWT.',
                    limitations: 'Non verifica la firma JWT né l’autenticità del token.'
                },
                {
                    tool: 'Website Security Checker',
                    status: 'Available',
                    type: 'Strumento passivo con supporto server',
                    description: 'Controlla HTTPS, header di sicurezza e attributi dei cookie visibili.',
                    limitations: "Non esegue penetration test, exploit o un'analisi TLS completa."
                }
            ],
            en: [
                {
                    tool: 'Password Strength Checker',
                    status: 'Available',
                    type: 'Client-side tool',
                    description: 'Analyzes password strength locally in the browser.',
                    limitations: 'Does not verify whether a password has appeared in data breaches.'
                },
                {
                    tool: 'Hash Generator',
                    status: 'Available',
                    type: 'Client-side tool',
                    description: 'Generates SHA-256 and SHA-512 hashes locally using Web Crypto.',
                    limitations: 'Does not verify digital signatures.'
                },
                {
                    tool: 'JWT Decoder',
                    status: 'Available',
                    type: 'Client-side tool',
                    description: 'Decodes JWT header, payload and signature.',
                    limitations: 'Does not verify the JWT signature or token authenticity.'
                },
                {
                    tool: 'Website Security Checker',
                    status: 'Available',
                    type: 'Server-assisted passive checker',
                    description: 'Checks HTTPS, security headers and visible cookie attributes.',
                    limitations: 'Does not perform penetration testing, vulnerability exploitation or comprehensive TLS analysis.'
                }
            ]
        };

        return translations[language];
    }

    function createReportElement(tag, text, className = '') {
        const element = document.createElement(tag);
        element.textContent = text;

        if (className) {
            element.className = className;
        }

        return element;
    }

    function generateReport() {
        const language = getLanguage();
        const toolResults = getToolResults(language);

        currentReport = generateSecurityReport(toolResults);
        reportSummary.replaceChildren();

        const heading = createReportElement(
            'h2',
            language === 'it'
                ? 'Report generato correttamente'
                : 'Report generated successfully'
        );

        const overview = document.createElement('div');
        overview.className = 'report-overview';

        const availableTools = toolResults.filter(
            tool => tool.status === 'Available'
        ).length;

        const metrics = [
            {
                value: toolResults.length,
                label: language === 'it' ? 'Totale strumenti' : 'Total tools'
            },
            {
                value: availableTools,
                label: language === 'it' ? 'Disponibili' : 'Available'
            },
            {
                value: toolResults.length - availableTools,
                label: language === 'it' ? 'Limitati' : 'Limited'
            }
        ];

        metrics.forEach(metric => {
            const item = document.createElement('div');

            item.append(
                createReportElement('strong', String(metric.value)),
                createReportElement('span', metric.label)
            );

            overview.appendChild(item);
        });

        const reportDate = createReportElement(
            'p',
            `${language === 'it' ? 'Generato il:' : 'Generated on:'} ${
                new Date(currentReport.reportDate).toLocaleString(
                    language === 'it' ? 'it-IT' : 'en-GB'
                )
            }`
        );

        const notice = createReportElement(
            'p',
            language === 'it'
                ? 'Questo report descrive le funzionalità disponibili in CyberCheck. Non rappresenta una scansione completa né i risultati di un controllo su un sito specifico.'
                : 'This report describes the features available in CyberCheck. It is not a comprehensive scan or the results of a check on a specific website.',
            'report-notice'
        );

        reportSummary.append(heading, overview, reportDate, notice);

        currentReport.results.forEach(result => {
            const item = document.createElement('div');
            item.className = 'report-tool-item';

            const isAvailable = result.status === 'Available';

            const title = createReportElement('h3', result.tool);

            const status = createReportElement(
                'p',
                language === 'it'
                    ? `Stato: ${isAvailable ? 'Disponibile' : 'Limitato'}`
                    : `Status: ${isAvailable ? 'Available' : 'Limited'}`,
                isAvailable ? 'status-available' : 'status-limited'
            );

            const type = createReportElement(
                'p',
                `${language === 'it' ? 'Tipo:' : 'Type:'} ${result.type}`
            );

            const description = createReportElement(
                'p',
                `${language === 'it' ? 'Descrizione:' : 'Description:'} ${result.description}`
            );

            const limitations = createReportElement(
                'p',
                `${language === 'it' ? 'Limiti:' : 'Limitations:'} ${result.limitations}`
            );

            item.append(title, status, type, description, limitations);
            reportSummary.appendChild(item);
        });

        downloadReportButton.disabled = false;

        reportMessage.textContent = language === 'it'
            ? 'Report generato localmente e pronto per il download.'
            : 'Report generated locally and ready for download.';

        reportMessage.hidden = false;
    }

    generateReportButton.addEventListener('click', generateReport);

    downloadReportButton.addEventListener('click', () => {
        if (!currentReport) return;

        downloadSecurityReport(currentReport);

        reportMessage.textContent = getLanguage() === 'it'
            ? 'Download del report avviato.'
            : 'Report download started.';

        reportMessage.hidden = false;
    });

    document.addEventListener('cybercheck:language-change', () => {
        if (currentReport) {
            generateReport();
        }
    });
}
