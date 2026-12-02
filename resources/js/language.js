const LANGUAGE_KEY = 'cybercheck-language';

export function getLanguage() {
    try {
        const savedLanguage = localStorage.getItem(LANGUAGE_KEY);

        return savedLanguage === 'en' ? 'en' : 'it';
    } catch {
        return 'it';
    }
}

export function setLanguage(language) {
    const selectedLanguage = language === 'en' ? 'en' : 'it';

    document.documentElement.lang = selectedLanguage;

    document.querySelectorAll('[data-it][data-en]').forEach(element => {
        element.textContent = element.dataset[selectedLanguage];
    });

    const languageToggle = document.getElementById('languageToggle');

    if (languageToggle) {
        languageToggle.textContent =
            selectedLanguage === 'it' ? 'EN' : 'IT';

        languageToggle.setAttribute(
            'aria-label',
            selectedLanguage === 'it'
                ? 'Switch to English'
                : 'Passa all’italiano'
        );
    }

    try {
        localStorage.setItem(LANGUAGE_KEY, selectedLanguage);
    } catch {
        // La lingua resta utilizzabile anche se localStorage non è disponibile.
    }

    document.dispatchEvent(
        new CustomEvent('cybercheck:language-change', {
            detail: { language: selectedLanguage }
        })
    );
}

export function initializeLanguage() {
    const languageToggle = document.getElementById('languageToggle');

    setLanguage(getLanguage());

    if (languageToggle) {
        languageToggle.addEventListener('click', () => {
            const nextLanguage =
                document.documentElement.lang === 'it' ? 'en' : 'it';

            setLanguage(nextLanguage);
        });
    }
}
