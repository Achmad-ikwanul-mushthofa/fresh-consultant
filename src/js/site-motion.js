const textSelectors = [
    ".hero-content > h1",
    ".hero-content > p",
    ".training-catalog-heading > h2",
    ".training-catalog-group-heading > h3",
    ".training-company-inner h2",
    ".training-company-inner p",
    ".training-detail-hero h1",
    ".training-detail-intro",
    ".training-detail-panel > h2",
    ".training-detail-related h2",
    ".company-page-intro h1",
    ".company-profile-copy > h2",
    ".company-profile-copy > p",
    ".company-contact-panel > h2",
    ".company-section-title",
    ".registration-heading > h1",
    ".registration-heading > p",
    ".site-content-title",
].join(", ");

const panelSelectors = ".training-card, .company-article, .training-detail-image, .company-profile > img, .registration-aside";

function setupScrollMotion() {
    if (!("IntersectionObserver" in window)) return;

    const texts = Array.from(document.querySelectorAll(textSelectors))
        .filter(target => target.childElementCount === 0);
    const panels = Array.from(document.querySelectorAll(panelSelectors));
    const targets = [...texts, ...panels];
    if (targets.length === 0) return;

    const preference = window.matchMedia("(prefers-reduced-motion: reduce), (max-height: 270px)");
    const positions = new Map();

    for (const target of texts) {
        // Animate the text inside the box observed by IntersectionObserver.
        const layer = document.createElement("span");
        layer.className = "site-scroll-text";
        layer.append(...target.childNodes);
        target.append(layer);
    }

    for (const panel of panels) {
        panel.classList.add("site-scroll-panel");
    }

    const observer = new IntersectionObserver(entries => {
        if (preference.matches) return;

        for (const entry of entries) {
            const { target, isIntersecting, boundingClientRect, rootBounds } = entry;
            const { top, bottom } = boundingClientRect;
            const previous = positions.get(target);
            const position = isIntersecting ? "inside" : bottom <= (rootBounds?.top ?? 96) ? "above" : "below";
            positions.set(target, position);

            const alreadyVisible = previous === undefined && bottom > 0 && top < window.innerHeight;
            if (previous !== position && !alreadyVisible) {
                target.dataset.siteMotion = position;
                if (position !== "inside") target.removeAttribute("data-site-motion-intro");
            }
        }
    }, {
        rootMargin: "-96px 0px -38px 0px",
    });

    function resetMotion() {
        observer.disconnect();
        observer.takeRecords();
        positions.clear();
        for (const target of targets) {
            target.removeAttribute("data-site-motion");
            target.removeAttribute("data-site-motion-intro");
            if (!preference.matches) observer.observe(target);
        }
    }

    let viewportWidth = window.innerWidth;
    window.addEventListener("resize", () => {
        if (viewportWidth === window.innerWidth) return;
        viewportWidth = window.innerWidth;
        resetMotion();
    });
    window.addEventListener("hashchange", resetMotion);
    window.addEventListener("pageshow", event => {
        if (event.persisted) resetMotion();
    });
    preference.addEventListener?.("change", resetMotion);
    resetMotion();

    if (!preference.matches && window.scrollY < 2 && !window.location.hash) {
        for (const target of texts.filter(text => text.closest(".hero-content"))) {
            target.setAttribute("data-site-motion-intro", "");
            target.firstElementChild.addEventListener("animationend", () => {
                target.removeAttribute("data-site-motion-intro");
            }, { once: true });
        }
    }
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", setupScrollMotion, { once: true });
} else {
    setupScrollMotion();
}
