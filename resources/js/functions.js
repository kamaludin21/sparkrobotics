(() => {
    "use strict";

    /**
     * Hero carousel.
     * Markup contract:
     *   [data-carousel]            root element (tabindex="0" so arrow keys work)
     *   [data-slide="n"]           every element that belongs to slide n (images, captions)
     *   [data-dot="n"]             pagination buttons
     *   [data-carousel-prev/next]  arrow buttons
     * The active slide gets `data-active`; the active dot gets aria-current="true".
     * All visuals (fade, scale, dot width) are Tailwind variants in the Blade file.
     */
    function initCarousel(root) {
        const slides = Array.from(root.querySelectorAll("[data-slide]"));
        const dots = Array.from(root.querySelectorAll("[data-dot]"));
        const count = dots.length;
        if (count === 0) return;

        let current = 0;

        function show(index) {
            current = (index + count) % count;

            slides.forEach((el) => {
                const active = Number(el.dataset.slide) === current;
                el.toggleAttribute("data-active", active);
                el.setAttribute("aria-hidden", String(!active));
            });

            dots.forEach((dot) => {
                dot.setAttribute(
                    "aria-current",
                    String(Number(dot.dataset.dot) === current),
                );
            });
        }

        root.addEventListener("click", (event) => {
            const button = event.target.closest("button");
            if (!button || !root.contains(button)) return;

            if (button.hasAttribute("data-carousel-prev")) show(current - 1);
            else if (button.hasAttribute("data-carousel-next"))
                show(current + 1);
            else if (button.hasAttribute("data-dot"))
                show(Number(button.dataset.dot));
        });

        root.addEventListener("keydown", (event) => {
            if (event.key === "ArrowLeft") {
                event.preventDefault();
                show(current - 1);
            } else if (event.key === "ArrowRight") {
                event.preventDefault();
                show(current + 1);
            }
        });

        show(0);
    }

    /**
     * Solution cards (cover <-> detail).
     * Markup contract:
     *   [data-reveal-card]    card element
     *   [data-reveal-toggle]  the +/- button; its aria-expanded is the single source of truth
     * Devices with a real mouse: open on hover. Touch devices: open on tap.
     */
    function initRevealCard(card) {
        const toggle = card.querySelector("[data-reveal-toggle]");
        if (!toggle) return;

        const canHover = window.matchMedia(
            "(hover: hover) and (pointer: fine)",
        );
        const isOpen = () => toggle.getAttribute("aria-expanded") === "true";
        const setOpen = (open) =>
            toggle.setAttribute("aria-expanded", String(open));

        card.addEventListener("mouseenter", () => {
            if (canHover.matches) setOpen(true);
        });

        card.addEventListener("mouseleave", () => {
            if (canHover.matches) setOpen(false);
        });

        card.addEventListener("click", (event) => {
            if (canHover.matches) return;
            if (event.target.closest("a")) return; // let links inside the card work normally
            setOpen(!isOpen());
        });

        toggle.addEventListener("click", (event) => {
            event.stopPropagation();
            setOpen(!isOpen());
        });
    }

    function init() {
        document.querySelectorAll("[data-carousel]").forEach(initCarousel);
        document.querySelectorAll("[data-reveal-card]").forEach(initRevealCard);
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init);
    } else {
        init();
    }
})();
