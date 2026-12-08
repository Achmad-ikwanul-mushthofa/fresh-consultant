const themeButton = document.querySelector("[data-site-theme-toggle]");

if (themeButton) {
    const storageKey = "fresh-consultant-theme";
    const systemTheme = window.matchMedia("(prefers-color-scheme: dark)");
    const root = document.documentElement;

    function readPreference() {
        try {
            const storedTheme = localStorage.getItem(storageKey);
            return storedTheme === "light" || storedTheme === "dark" ? storedTheme : null;
        } catch {
            return null;
        }
    }

    let preference = readPreference();

    function applyTheme() {
        const theme = preference ?? (systemTheme.matches ? "dark" : "light");
        root.dataset.theme = theme;
        themeButton.setAttribute("aria-label", theme === "dark" ? "Pakai mode terang" : "Pakai mode gelap");
    }

    applyTheme();
    themeButton.hidden = false;

    themeButton.addEventListener("click", () => {
        themeButton.setAttribute("data-theme-animated", "");
        preference = root.dataset.theme === "dark" ? "light" : "dark";
        try {
            localStorage.setItem(storageKey, preference);
        } catch {
            // The selection remains active for this page when storage is unavailable.
        }
        applyTheme();
    });

    systemTheme.addEventListener("change", applyTheme);
    window.addEventListener("storage", event => {
        if (event.key !== storageKey && event.key !== null) return;
        preference = readPreference();
        applyTheme();
    });
}
