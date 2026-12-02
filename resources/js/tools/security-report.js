/**
 * CyberCheck - Security Report
 * Generazione ed esportazione locale di report JSON.
 */

export function generateSecurityReport(results = []) {
    return {
        project: 'CyberCheck',
        reportDate: new Date().toISOString(),
        totalChecks: results.length,
        results: results
    };
}

export function downloadSecurityReport(report) {
    const json = JSON.stringify(report, null, 2);

    const blob = new Blob([json], {
        type: 'application/json'
    });

    const url = URL.createObjectURL(blob);

    const link = document.createElement('a');

    link.href = url;
    link.download = 'cybercheck-security-report.json';

    document.body.appendChild(link);
    link.click();

    link.remove();
    URL.revokeObjectURL(url);
}