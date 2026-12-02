<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="CyberCheck: free online cybersecurity tools for everyone.">

    <title>CyberCheck | Online Cybersecurity Toolkit</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<header class="navbar">
    <a href="/" class="brand">
        <span class="brand-icon">⌘</span>
        Cyber<span>Check</span>
    </a>

    <nav class="nav-links">
        <a href="#tools" data-it="Strumenti" data-en="Tools">Strumenti</a>
        <a href="#about" data-it="Chi siamo" data-en="About">Chi siamo</a>
        <a href="https://github.com/" target="_blank"
           rel="noopener noreferrer">GitHub ↗</a>
    </nav>

    <button class="language-btn" id="languageToggle"
            type="button" aria-label="Change language">
        IT / EN
    </button>
</header>

<main>
    <section class="hero">
        <div class="hero-label">
            <span class="status-dot"></span>
            <span data-it="STRUMENTI DI CYBERSECURITY GRATUITI"
                  data-en="FREE CYBERSECURITY TOOLS">
                STRUMENTI DI CYBERSECURITY GRATUITI
            </span>
        </div>

        <h1>
            <span data-it="La tua sicurezza,"
                  data-en="Your security,">La tua sicurezza,</span>
            <span class="gradient-text"
                  data-it="sotto controllo."
                  data-en="under control.">sotto controllo.</span>
        </h1>

        <p class="hero-description"
           data-it="Una raccolta di strumenti gratuiti per analizzare, verificare e migliorare la sicurezza digitale. Semplici da utilizzare, progettati per tutti."
           data-en="A collection of free tools to analyze, check and improve digital security. Easy to use, designed for everyone.">
            Una raccolta di strumenti gratuiti per analizzare,
            verificare e migliorare la sicurezza digitale.
            Semplici da utilizzare, progettati per tutti.
        </p>

        <a href="#tools" class="primary-btn">
            <span data-it="Esplora gli strumenti"
                  data-en="Explore the tools">Esplora gli strumenti</span>
            <span aria-hidden="true">→</span>
        </a>

        <div class="hero-note">
            <span>🔒</span>
            <span data-it="Privacy al primo posto · Gratuito · Open Source"
                  data-en="Privacy first · Free · Open Source">
                Privacy al primo posto · Gratuito · Open Source
            </span>
        </div>
    </section>

    <section class="tools-section" id="tools">
        <div class="section-heading">
            <div>
                <span class="eyebrow"
                      data-it="IL TUO KIT DI SICUREZZA"
                      data-en="YOUR SECURITY TOOLKIT">
                    IL TUO KIT DI SICUREZZA
                </span>

                <h2 data-it="Esplora gli strumenti"
                    data-en="Explore the tools">
                    Esplora gli strumenti
                </h2>
            </div>

            <span class="tools-count">05 TOOLS</span>
        </div>

        <div class="tools-grid">

            <a href="{{ route('website-security.index') }}"
   class="tool-card featured">

    <div class="tool-top">
        <span class="tool-icon">🌐</span>
        <span class="tool-number">01</span>
    </div>

    <h3>Website Security Checker</h3>

    <p data-it="Verifica la validità di un URL e controlla che non punti a indirizzi locali o privati."
   data-en="Validate a URL and check that it does not point to local or private addresses.">
    Verifica la validità di un URL e controlla che non punti a indirizzi locali o privati.
</p>

<span class="tool-status"
      data-it="Validazione URL disponibile"
      data-en="URL validation available">
    Validazione URL disponibile
</span>

</a>

            
<a href="#password-checker" class="tool-card password-tool">
    <div class="tool-top">
        <span class="tool-icon">🔑</span>
        <span class="tool-number">02</span>
    </div>

    <h3>Password Strength Checker</h3>

    <p data-it="Valuta la robustezza delle password direttamente nel browser."
       data-en="Check password strength directly in your browser.">
        Valuta la robustezza delle password direttamente nel browser.
    </p>

    <span class="tool-status"
          data-it="Prova lo strumento ↓"
          data-en="Try the tool ↓">
        Prova lo strumento ↓
    </span>
</a>


            
<a href="#jwt-decoder" class="tool-card">
    <div class="tool-top">
        <span class="tool-icon">🎫</span>
        <span class="tool-number">03</span>
    </div>

    <h3>JWT Decoder</h3>

    <p data-it="Decodifica e visualizza header e payload dei JSON Web Token."
       data-en="Decode and inspect JSON Web Token headers and payloads.">
        Decodifica e visualizza header e payload dei JSON Web Token.
    </p>

    <span class="tool-status"
          data-it="Prova lo strumento ↓"
          data-en="Try the tool ↓">
        Prova lo strumento ↓
    </span>
</a>


<a href="#hash-generator" class="tool-card hash-tool">
    <div class="tool-top">
        <span class="tool-icon">#️⃣</span>
        <span class="tool-number">04</span>
    </div>

    <h3>Hash Generator</h3>

    <p data-it="Genera hash SHA-256 e SHA-512 direttamente sul tuo dispositivo."
       data-en="Generate SHA-256 and SHA-512 hashes directly on your device.">
        Genera hash SHA-256 e SHA-512 direttamente sul tuo dispositivo.
    </p>

    <span class="tool-status"
          data-it="Prova lo strumento ↓"
          data-en="Try the tool ↓">
        Prova lo strumento ↓
    </span>
</a>

            
           <a href="{{ route('security-report.index') }}"
   class="tool-card security-report-tool">

    <div class="tool-top">
        <span class="tool-icon">📊</span>
        <span class="tool-number">05</span>
    </div>

    <h3>Security Report</h3>

    <p data-it="Genera e scarica un report JSON dimostrativo con le informazioni sugli strumenti CyberCheck."
   data-en="Generate and download a sample JSON report with information about CyberCheck tools.">
    Genera e scarica un report JSON dimostrativo con le informazioni sugli strumenti CyberCheck.
</p>

<span class="tool-status"
      data-it="Report dimostrativo disponibile"
      data-en="Sample report available">
    Report dimostrativo disponibile
</span>

</a>

        </div>
    </section>


<section class="password-section" id="password-checker">

    <div class="section-heading">
        <div>
            <span class="eyebrow"
                  data-it="PASSWORD SECURITY"
                  data-en="PASSWORD SECURITY">
                PASSWORD SECURITY
            </span>

            <h2 data-it="Quanto è sicura la tua password?"
                data-en="How secure is your password?">
                Quanto è sicura la tua password?
            </h2>

            <p data-it="Analizza la robustezza della tua password in tempo reale."
               data-en="Analyze your password strength in real time.">
                Analizza la robustezza della tua password in tempo reale.
            </p>
        </div>
    </div>

    <div class="password-card">

        <label for="password-input"
               data-it="Inserisci una password"
               data-en="Enter a password">
            Inserisci una password
        </label>

        <div class="password-input-wrapper">
            <input
                type="password"
                id="password-input"
                placeholder="••••••••••••"
                autocomplete="new-password"
                spellcheck="false"
            >

            <button
    type="button"
    id="toggle-password"
    aria-label="Mostra password"
    aria-pressed="false"
>
    Mostra
</button>

        </div>

        <div class="password-strength">
            <div class="strength-info">
                <span data-it="Robustezza"
                      data-en="Strength">Robustezza</span>

                <strong id="strength-label">—</strong>
            </div>

            <div class="strength-track">
                <div id="strength-bar"></div>
            </div>
        </div>

        <div class="password-checks">
            <h3 data-it="Requisiti di sicurezza"
                data-en="Security requirements">
                Requisiti di sicurezza
            </h3>

            <ul>
                <li id="check-length">✕ Almeno 12 caratteri</li>
                <li id="check-lowercase">✕ Lettere minuscole</li>
                <li id="check-uppercase">✕ Lettere maiuscole</li>
                <li id="check-number">✕ Almeno un numero</li>
                <li id="check-symbol">✕ Almeno un simbolo</li>
            </ul>
        </div>

        <p class="password-privacy"
           data-it="🔒 La password viene analizzata esclusivamente nel tuo browser e non viene inviata ai nostri server."
           data-en="🔒 Your password is analyzed only in your browser and is never sent to our servers.">
            🔒 La password viene analizzata esclusivamente nel tuo browser e non viene inviata ai nostri server.
        </p>

    </div>

</section>

<section class="hash-section" id="hash-generator">
    <div class="section-heading">
        <div>
            <span class="eyebrow"
                  data-it="CRYPTOGRAPHIC TOOLS"
                  data-en="CRYPTOGRAPHIC TOOLS">
                CRYPTOGRAPHIC TOOLS
            </span>

            <h2 data-it="Genera il tuo hash."
                data-en="Generate your hash.">
                Genera il tuo hash.
            </h2>

            <p data-it="Trasforma qualsiasi testo in un'impronta digitale crittografica."
               data-en="Transform any text into a cryptographic fingerprint.">
                Trasforma qualsiasi testo in un'impronta digitale crittografica.
            </p>
        </div>
    </div>

    <div class="hash-card">
        <label for="hash-input"
               data-it="Testo da convertire"
               data-en="Text to hash">
            Testo da convertire
        </label>

        <textarea
            id="hash-input"
            placeholder="Inserisci qui il testo..."
            data-placeholder-it="Inserisci qui il testo..."
            data-placeholder-en="Enter your text here..."
            rows="5"
            spellcheck="false"
        ></textarea>

        <div class="hash-controls">
            <div class="hash-algorithm">
                <label for="hash-algorithm"
                       data-it="Algoritmo"
                       data-en="Algorithm">
                    Algoritmo
                </label>

                <select id="hash-algorithm">
                    <option value="SHA-256">SHA-256</option>
                    <option value="SHA-512">SHA-512</option>
                </select>
            </div>

            <button type="button" id="generate-hash">
                <span data-it="Genera hash →"
                      data-en="Generate hash →">
                    Genera hash →
                </span>
            </button>
        </div>

        <div class="hash-result">
            <div class="hash-result-heading">
                <strong data-it="Risultato"
                        data-en="Result">
                    Risultato
                </strong>

                <button type="button" id="copy-hash" disabled>
                    <span data-it="Copia"
                          data-en="Copy">
                        Copia
                    </span>
                </button>
            </div>

            <div
    id="hash-output"
    role="status"
    aria-live="polite"
    aria-atomic="true"
>
                <span data-it="Il risultato apparirà qui."
                      data-en="Your result will appear here.">
                    Il risultato apparirà qui.
                </span>
            </div>
        </div>

        <p class="hash-privacy"
           data-it="🔒 Elaborazione locale: il testo non viene inviato ai server di CyberCheck."
           data-en="🔒 Local processing: your text is never sent to CyberCheck servers.">
            🔒 Elaborazione locale: il testo non viene inviato ai server di CyberCheck.
        </p>
    </div>
</section>


<section class="jwt-section" id="jwt-decoder">
    <div class="section-heading">
        <div>
            <span class="eyebrow"
                  data-it="TOKEN ANALYSIS"
                  data-en="TOKEN ANALYSIS">
                TOKEN ANALYSIS
            </span>

            <h2 data-it="Decodifica il tuo JWT."
                data-en="Decode your JWT.">
                Decodifica il tuo JWT.
            </h2>

            <p data-it="Analizza header, payload e signature di un JSON Web Token."
               data-en="Inspect the header, payload and signature of a JSON Web Token.">
                Analizza header, payload e signature di un JSON Web Token.
            </p>
        </div>
    </div>

    <div class="jwt-card">
        <label for="jwt-input"
               data-it="Incolla il tuo JWT"
               data-en="Paste your JWT">
            Incolla il tuo JWT
        </label>

        <textarea
            id="jwt-input"
            rows="5"
            spellcheck="false"
            placeholder="Incolla qui il token..."
            data-placeholder-it="Incolla qui il token..."
            data-placeholder-en="Paste your token here..."
        ></textarea>

        <button type="button" id="decode-jwt">
            <span data-it="Decodifica JWT →"
                  data-en="Decode JWT →">
                Decodifica JWT →
            </span>
        </button>

        <p
    id="jwt-error"
    class="jwt-error"
    role="alert"
    aria-atomic="true"
></p>

        <div class="jwt-results" id="jwt-results" hidden>
            <div class="jwt-result-block">
                <h3>Header</h3>
                <pre id="jwt-header"></pre>
            </div>

            <div class="jwt-result-block">
                <h3>Payload</h3>
                <pre id="jwt-payload"></pre>
            </div>

            <div class="jwt-result-block">
                <h3>Signature</h3>
                <pre id="jwt-signature"></pre>
            </div>
        </div>

        <p class="jwt-privacy"
           data-it="🔒 Elaborazione locale: il token non viene inviato ai server di CyberCheck."
           data-en="🔒 Local processing: your token is never sent to CyberCheck servers.">
            🔒 Elaborazione locale: il token non viene inviato ai server di CyberCheck.
        </p>

        <p class="jwt-warning"
           data-it="⚠️ La decodifica non verifica la firma né garantisce l'autenticità del token."
           data-en="⚠️ Decoding does not verify the signature or guarantee token authenticity.">
            ⚠️ La decodifica non verifica la firma né garantisce l'autenticità del token.
        </p>
    </div>
</section>

    <section class="privacy-section" id="about">
        <div class="privacy-icon">🛡️</div>
        <div>
            <span class="eyebrow"
                  data-it="PROGETTATO CON ATTENZIONE"
                  data-en="BUILT WITH CARE">
                PROGETTATO CON ATTENZIONE
            </span>
            <h2 data-it="La privacy non è un'opzione."
                data-en="Privacy is not optional.">
                La privacy non è un'opzione.
            </h2>
            <p data-it="CyberCheck nasce con un approccio Privacy by Design. Gli strumenti che elaborano dati sensibili direttamente nel browser non inviano tali dati ai nostri server."
               data-en="CyberCheck follows a Privacy by Design approach. Tools processing sensitive data locally do not send that data to our servers.">
                CyberCheck nasce con un approccio Privacy by Design.
                Gli strumenti che elaborano dati sensibili direttamente
                nel browser non inviano tali dati ai nostri server.
            </p>
        </div>
    </section>
</main>

<footer>
    <a href="/" class="brand">
        <span class="brand-icon">⌘</span>
        Cyber<span>Check</span>
    </a>

    <p>© 2026 CyberCheck · Open Source Project</p>

    <span data-it="Creato per promuovere la sicurezza digitale."
          data-en="Built to promote digital security.">
        Creato per promuovere la sicurezza digitale.
    </span>
</footer>

</body>
</html>