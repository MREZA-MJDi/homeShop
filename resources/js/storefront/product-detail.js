const galleryMain = document.querySelector('[data-product-gallery-main]');
document.querySelectorAll('[data-gallery-image]').forEach((button) => {
    button.addEventListener('click', () => {
        const image = galleryMain?.querySelector('img');
        if (!image || !button.dataset.galleryImage) return;
        image.src = button.dataset.galleryImage;
        document.querySelectorAll('[data-gallery-image]').forEach((item) => item.classList.toggle('is-active', item === button));
    });
});

document.querySelectorAll('[data-tabs]').forEach((tabRoot) => {
    const buttons = [...tabRoot.querySelectorAll('[data-tab-target]')];
    const panels = [...tabRoot.querySelectorAll('[data-tab-panel]')];
    buttons.forEach((button) => button.addEventListener('click', () => {
        const target = button.dataset.tabTarget;
        buttons.forEach((item) => {
            const active = item === button;
            item.classList.toggle('is-active', active);
            item.setAttribute('aria-selected', String(active));
        });
        panels.forEach((panel) => { panel.hidden = panel.dataset.tabPanel !== target; });
    }));
});

document.querySelectorAll('[data-testimonial-slider]').forEach((slider) => {
    const slides = [...slider.querySelectorAll('[data-testimonial-slide]')];
    let activeIndex = Math.max(0, slides.findIndex((slide) => slide.classList.contains('is-active')));
    const render = () => slides.forEach((slide, index) => {
        slide.hidden = index !== activeIndex;
        slide.classList.toggle('is-active', index === activeIndex);
    });
    slider.querySelector('[data-testimonial-prev]')?.addEventListener('click', () => {
        activeIndex = (activeIndex - 1 + slides.length) % slides.length;
        render();
    });
    slider.querySelector('[data-testimonial-next]')?.addEventListener('click', () => {
        activeIndex = (activeIndex + 1) % slides.length;
        render();
    });
    render();
});
