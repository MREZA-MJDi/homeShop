function normalizeQuantity(input) {
    const min = Number(input.min || 1);
    const max = input.max ? Number(input.max) : Number.POSITIVE_INFINITY;
    let value = Number.parseInt(input.value, 10);
    if (!Number.isFinite(value)) value = min;
    value = Math.min(max, Math.max(min, value));
    input.value = String(value);
    return value;
}

document.querySelectorAll('[data-quantity-control]').forEach((control) => {
    const input = control.querySelector('[data-quantity-input]');
    const decrease = control.querySelector('[data-quantity-decrease]');
    const increase = control.querySelector('[data-quantity-increase]');
    if (!input) return;

    decrease?.addEventListener('click', () => {
        input.value = String(Math.max(Number(input.min || 1), normalizeQuantity(input) - 1));
        input.dispatchEvent(new Event('change', { bubbles: true }));
    });
    increase?.addEventListener('click', () => {
        const max = input.max ? Number(input.max) : Number.POSITIVE_INFINITY;
        input.value = String(Math.min(max, normalizeQuantity(input) + 1));
        input.dispatchEvent(new Event('change', { bubbles: true }));
    });
    input.addEventListener('change', () => normalizeQuantity(input));
});
