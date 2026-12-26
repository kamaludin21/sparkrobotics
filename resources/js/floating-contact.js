document.addEventListener('DOMContentLoaded', () => {
    const floatingBtn = document.getElementById('floating-wa');
    if (!floatingBtn) return;

    const heroSection = document.querySelector('section[aria-labelledby="hero-heading"]');

    const topClasses = ['bottom-4', 'right-4', 'md:bottom-8', 'md:right-8'];
    const bottomClasses = ['bottom-40', 'right-6', 'md:bottom-24', 'md:right-6', 'xl:right-24'];

    const hiddenClasses = ['opacity-0', 'translate-y-4', 'pointer-events-none'];
    const visibleClasses = ['opacity-100', 'translate-y-0', 'pointer-events-auto'];

    const updateButtonPosition = () => {
        if (heroSection) {
            const heroRect = heroSection.getBoundingClientRect();
            const isPastHero = heroRect.bottom <= 40;

            if (isPastHero) {
                floatingBtn.classList.remove(...hiddenClasses);
                floatingBtn.classList.add(...visibleClasses);
            } else {
                floatingBtn.classList.remove(...visibleClasses);
                floatingBtn.classList.add(...hiddenClasses);
            }
        } else {
            floatingBtn.classList.remove(...hiddenClasses);
            floatingBtn.classList.add(...visibleClasses);
        }

        const isAtBottom =
            window.innerHeight + Math.ceil(window.scrollY) >=
            document.documentElement.scrollHeight - 60;

        if (isAtBottom) {
            floatingBtn.classList.remove(...topClasses);
            floatingBtn.classList.add(...bottomClasses);
        } else {
            floatingBtn.classList.remove(...bottomClasses);
            floatingBtn.classList.add(...topClasses);
        }
    };

    window.addEventListener('scroll', updateButtonPosition, { passive: true });
    window.addEventListener('resize', updateButtonPosition);
    updateButtonPosition();
});