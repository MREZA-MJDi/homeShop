const filterToggle = document.querySelector('[data-filter-toggle]');
const filterPanel = document.querySelector('#shopFilters');
filterToggle?.addEventListener('click', () => {
    const expanded = filterPanel?.classList.toggle('is-open') ?? false;
    filterToggle.setAttribute('aria-expanded', String(expanded));
});

document.querySelectorAll('[data-auto-submit]').forEach((control) => {
    control.addEventListener('change', () => control.form?.requestSubmit());
});

const productGrid = document.querySelector('#shopProductGrid');
document.querySelectorAll('[data-grid-view]').forEach((button) => {
    button.addEventListener('click', () => {
        if (!productGrid) return;
        const mode = button.dataset.gridView;
        productGrid.classList.toggle('av-product-grid--list', mode === 'list');
        document.querySelectorAll('[data-grid-view]').forEach((item) => item.classList.toggle('is-active', item === button));
    });
});
