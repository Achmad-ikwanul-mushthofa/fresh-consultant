import "./training-registration.js";
import "./training-catalog.js";
import "./site-theme.js";
import "./site-motion.js";

const header = document.querySelector(".site-header");
const menuButton = header?.querySelector(".site-menu-toggle");
const primaryNav = header?.querySelector(".site-primary-nav");
const searchLink = header?.querySelector("[data-site-training-search]");
const trainingMenu = primaryNav?.querySelector(".site-training-menu");

if (menuButton && primaryNav) {
    const desktop = window.matchMedia("(min-width: 64rem)");

    function setMenuOpen(open) {
        const mobileOpen = !desktop.matches && open;
        primaryNav.hidden = !desktop.matches && !mobileOpen;
        if (primaryNav.hidden && trainingMenu) trainingMenu.open = false;
        menuButton.setAttribute("aria-expanded", String(mobileOpen));
        menuButton.setAttribute(
            "aria-label",
            mobileOpen ? "Tutup menu navigasi" : "Buka menu navigasi"
        );
    }

    const isMenuOpen = () => menuButton.getAttribute("aria-expanded") === "true";
    header.classList.add("is-enhanced");
    menuButton.hidden = false;
    setMenuOpen(false);

    desktop.addEventListener("change", () => {
        setMenuOpen(isMenuOpen() || primaryNav.contains(document.activeElement));
    });

    menuButton.addEventListener("click", () => setMenuOpen(!isMenuOpen()));

    document.addEventListener("click", (event) => {
        const target = event.target;
        if (!(target instanceof Element)) return;

        const navLink = target.closest("#site-primary-navigation a");
        if (trainingMenu?.open && (!trainingMenu.contains(target) || navLink)) {
            trainingMenu.open = false;
        }

        if (isMenuOpen() && (!header.contains(target) || navLink)) {
            setMenuOpen(false);
        }
    });

    document.addEventListener("keydown", (event) => {
        if (event.key !== "Escape") return;

        if (trainingMenu?.open) {
            trainingMenu.open = false;
            trainingMenu.querySelector("summary").focus();
        } else if (isMenuOpen()) {
            setMenuOpen(false);
            menuButton.focus();
        }
    });

    searchLink?.addEventListener("click", (event) => {
        const search = document.getElementById("training-search");
        if (!search || event.ctrlKey || event.metaKey || event.altKey || event.shiftKey) return;

        event.preventDefault();
        setMenuOpen(false);
        search.focus({ preventScroll: true });
        search.closest("#pelatihan")?.scrollIntoView({ block: "start" });
    });
}

if (header?.matches(".site-header--on-hero.is-enhanced")) {
    const hero = document.querySelector("#main-content > .hero-section");

    if (hero) {
        let updatePending = false;
        let headerHeight;

        function updateHeader() {
            updatePending = false;
            const headerPosition = header.getBoundingClientRect();

            if (headerHeight !== headerPosition.height) {
                headerHeight = headerPosition.height;
                document.documentElement.style.setProperty("--site-header-height", headerHeight + "px");
            }

            const heroTop = hero.getBoundingClientRect().top;
            const scrollDistance = headerPosition.top - heroTop;
            header.toggleAttribute("data-over-hero", scrollDistance <= headerPosition.height / 3);
        }

        function scheduleUpdate() {
            if (updatePending) return;
            updatePending = true;
            requestAnimationFrame(updateHeader);
        }

        updateHeader();
        window.addEventListener("scroll", scheduleUpdate, { passive: true });
        window.addEventListener("resize", scheduleUpdate);
        window.addEventListener("pageshow", scheduleUpdate);
        if ("ResizeObserver" in window) {
            const observer = new ResizeObserver(scheduleUpdate);
            observer.observe(header);
            observer.observe(hero);
        }
    }
}

const copyEmail = document.querySelector("[data-company-copy]");
const copyStatus = document.querySelector("[data-company-copy-status]");

if (copyEmail && copyStatus) {
    copyEmail.hidden = false;
    copyEmail.addEventListener("click", async () => {
        const address = copyEmail.dataset.companyCopy;
        let copied = false;

        try {
            if (navigator.clipboard?.writeText) {
                await navigator.clipboard.writeText(address);
                copied = true;
            } else {
                const selection = window.getSelection();
                const range = document.createRange();
                range.selectNodeContents(copyEmail.previousElementSibling);
                selection.removeAllRanges();
                selection.addRange(range);
                copied = document.execCommand("copy");
                if (copied) selection.removeAllRanges();
                copyEmail.focus();
            }
        } catch {
            // The email link remains selectable when the browser cannot copy.
        }

        copyStatus.dataset.tone = copied ? "success" : "error";
        copyStatus.hidden = false;
        copyStatus.textContent = copied
            ? "Alamat email disalin."
            : "Pilih alamat email, lalu salin dari menu perangkat.";
    });
}
