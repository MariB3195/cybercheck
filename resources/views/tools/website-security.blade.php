<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title
    data-it="CyberCheck - Website Security Checker"
    data-en="CyberCheck - Website Security Checker"
>
    CyberCheck - Website Security Checker
</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
        'resources/js/tools/website-security.js'
    ])
</head>

<body>
    <main>

    <button
    type="button"
    id="languageToggle"
    aria-label="Switch to English"
>
    EN
</button>

        <section class="website-security-section">
            <div class="section-heading">
                <h1
                    data-it="Website Security Checker"
                    data-en="Website Security Checker"
                >
                    Website Security Checker
                </h1>

                <p
                    data-it="Analizza alcune configurazioni di sicurezza pubblicamente visibili di un sito web."
                    data-en="Analyze publicly visible security configurations of a website."
                >
                    Analizza alcune configurazioni di sicurezza pubblicamente visibili di un sito web.
                </p>
            </div>

            <div class="website-security-card">
                <form id="website-security-form">
                    @csrf

                    <label
                        for="website-url"
                        data-it="Indirizzo del sito web"
                        data-en="Website URL"
                    >
                        Indirizzo del sito web
                    </label>

                    <input
    type="url"
    id="website-url"
    name="url"
    placeholder="https://example.com"
    autocomplete="url"
    maxlength="2048"
    aria-describedby="website-security-input-help"
    required
>

<p
    id="website-security-input-help"
    data-it="Inserisci l'indirizzo completo del sito, incluso https://."
    data-en="Enter the complete website address, including https://."
>
    Inserisci l'indirizzo completo del sito, incluso https://.
</p>

                    <button
                        type="submit"
                        id="website-security-button"
                        data-it="Analizza sito"
                        data-en="Analyze website"
                    >
                        Analizza sito
                    </button>
                </form>

                <div
                    id="website-security-error"
                    class="website-security-error"
                    role="alert"
                    aria-atomic="true"
                        aria-live="assertive"
                    hidden
                ></div>

                <section
    id="website-security-results"
    class="website-security-results"
    aria-live="polite"
    aria-atomic="false"
    aria-busy="false"
    role="region"
    aria-labelledby="website-security-results-heading"
    hidden
>

                    <h2
                    id="website-security-results-heading"
                        data-it="Risultati dell'analisi"
                        data-en="Analysis results"
                    >
                        Risultati dell'analisi
                    </h2>

                    <div class="website-security-summary">
                        <p>
                            <strong
                                data-it="Sito analizzato:"
                                data-en="Website analyzed:"
                            >Sito analizzato:</strong>
                            <span id="website-security-url"></span>
                        </p>

                        <p>
                            <strong
                                data-it="Stato HTTP:"
                                data-en="HTTP status:"
                            >Stato HTTP:</strong>
                            <span id="website-security-status"></span>
                        </p>

                        <p>
                            <strong
                                data-it="Redirect:"
                                data-en="Redirects:"
                            >Redirect:</strong>
                            <span id="website-security-redirects"></span>
                        </p>
                    </div>

                    <h3
                        data-it="Controlli di sicurezza"
                        data-en="Security checks"
                    >
                        Controlli di sicurezza
                    </h3>

                    <ul
                        id="website-security-checks"
                        class="website-security-checks"
                    ></ul>
                </section>

                <div class="website-security-notice">
                    <p
                        data-it="Questo strumento esegue controlli passivi sugli header HTTP e sui cookie visibili. Non effettua exploit o scansioni aggressive e non garantisce una valutazione completa della sicurezza del sito."
                        data-en="This tool performs passive checks on visible HTTP headers and cookies. It does not perform exploits or aggressive scans and does not guarantee a complete security assessment."
                    >
                        Questo strumento esegue controlli passivi sugli header HTTP e sui cookie visibili. Non effettua exploit o scansioni aggressive e non garantisce una valutazione completa della sicurezza del sito.
                    </p>
                </div>
            </div>
        </section>
    </main>
</body>

</html>