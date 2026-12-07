(() => {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const finePointer = window.matchMedia('(any-hover: hover) and (any-pointer: fine)');
    const work = document.querySelector('.hero__work');
    const sections = document.querySelectorAll([
        '.work-section .section-heading',
        '.portfolio-case',
        '.archive-project',
        '.about-section__layout',
        '.apps-section .section-heading',
        '.apps-list li',
        '.contact-section__layout',
    ].join(', '));

    const revealObserver = 'IntersectionObserver' in window
        ? new IntersectionObserver(revealSections, { rootMargin: '0px 0px -32px' })
        : null;

    let pointerX = 0;
    let pointerY = 0;
    let pointerFrame = null;

    function revealSections(entries, observer) {
        if (reducedMotion.matches) {
            return;
        }

        for (const entry of entries) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-revealed');
                observer.unobserve(entry.target);
            }
        }
    }

    function syncMotionPreference() {
        if (reducedMotion.matches) {
            revealObserver?.disconnect();
            resetWork();
            return;
        }

        for (const section of sections) {
            if (!section.classList.contains('is-revealed')) {
                revealObserver?.observe(section);
            }
        }
    }

    function trackWork(event) {
        if (reducedMotion.matches || !finePointer.matches || event.pointerType !== 'mouse') {
            return;
        }

        pointerX = event.clientX;
        pointerY = event.clientY;
        if (pointerFrame === null) {
            pointerFrame = window.requestAnimationFrame(updateWork);
        }
    }

    function updateWork() {
        pointerFrame = null;
        const { left, top, width, height } = work.getBoundingClientRect();
        if (!width || !height) {
            return;
        }

        const horizontal = Math.max(-1, Math.min(1, 2 * (pointerX - left) / width - 1));
        const vertical = Math.max(-1, Math.min(1, 2 * (pointerY - top) / height - 1));
        work.style.setProperty('--work-rx', `${(-vertical * 6).toFixed(2)}deg`);
        work.style.setProperty('--work-ry', `${(horizontal * 6).toFixed(2)}deg`);
        work.style.setProperty('--work-x', `${(horizontal * 14).toFixed(2)}px`);
        work.style.setProperty('--work-y', `${(vertical * 14).toFixed(2)}px`);
        work.classList.add('is-tracking');
    }

    function resetWork() {
        if (pointerFrame !== null) {
            window.cancelAnimationFrame(pointerFrame);
            pointerFrame = null;
        }

        if (work) {
            work.classList.remove('is-tracking');
            work.style.removeProperty('--work-rx');
            work.style.removeProperty('--work-ry');
            work.style.removeProperty('--work-x');
            work.style.removeProperty('--work-y');
        }
    }

    if (work) {
        work.addEventListener('pointermove', trackWork, { passive: true });
        work.addEventListener('pointerleave', resetWork);
        work.addEventListener('pointercancel', resetWork);
        window.addEventListener('blur', resetWork);
        finePointer.addEventListener('change', resetWork);
    }

    reducedMotion.addEventListener('change', syncMotionPreference);
    syncMotionPreference();
})();
