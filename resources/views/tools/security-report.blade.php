<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CyberCheck - Security Report</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <main>
        <section class="security-report-section">

            <div class="security-report-card">

                <h1>Security Report</h1>

<p
    data-it="Genera un report JSON con il riepilogo degli strumenti CyberCheck, del loro stato e delle funzionalità disponibili."
    data-en="Generate a JSON report with an overview of CyberCheck tools, their status and available features."
>
    Genera un report JSON con il riepilogo degli strumenti
    CyberCheck, del loro stato e delle funzionalità disponibili.
</p>
                <div
    id="report-summary"
    aria-live="polite"
    aria-atomic="false"
>
    <p>
        Nessun report generato. Premi il pulsante qui sotto
        per creare un report dimostrativo.
    </p>
</div>

                <button
    id="generate-report-button"
    type="button"
    data-it="Genera report"
    data-en="Generate report"
>
    Genera report
</button>

<button
    id="download-report-button"
    type="button"
    disabled
    data-it="Scarica report JSON"
    data-en="Download JSON report"
>
    Scarica report JSON
</button>

                <p
    id="report-message"
    role="status"
    aria-live="polite"
    aria-atomic="true"
    hidden
></p>

            </div>

        </section>
    </main>

</body>
</html>