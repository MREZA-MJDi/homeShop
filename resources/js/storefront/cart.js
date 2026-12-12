const persianDigits = (value) => String(value).replace(/[0-9]/g, (digit) => '۰۱۲۳۴۵۶۷۸۹'[Number(digit)]);
const toman = (value) => `${persianDigits(Math.round(value).toLocaleString('en-US'))} تومان`;

function refreshCartTotals() {
    const lines = [...document.querySelectorAll('[data-cart-line]')];
    if (!lines.length) return;

    const subtotal = lines.reduce((sum, line) => {
        const quantity = Number(line.querySelector('[data-quantity-input]')?.value || 1);
        const unitPrice = Number(line.dataset.unitPrice || 0);
        const lineTotal = quantity * unitPrice;
        const lineLabel = line.querySelector('[data-line-total]');
        if (lineLabel) lineLabel.textContent = persianDigits(Math.round(lineTotal).toLocaleString('en-US'));
        return sum + lineTotal;
    }, 0);

    const discountLabel = document.querySelector('[data-cart-discount]');
    const discountMatch = discountLabel?.textContent.replace(/[^0-9۰-۹]/g, '') || '0';
    const discount = Number(discountMatch.replace(/[۰-۹]/g, (digit) => '۰۱۲۳۴۵۶۷۸۹'.indexOf(digit)) || 0);
    const subtotalLabel = document.querySelector('[data-cart-subtotal]');
    const totalLabel = document.querySelector('[data-cart-total]');
    if (subtotalLabel) subtotalLabel.textContent = toman(subtotal);
    if (totalLabel) totalLabel.innerHTML = `${persianDigits(Math.max(0, Math.round(subtotal - discount)).toLocaleString('en-US'))} <small>تومان</small>`;
}

document.addEventListener('change', (event) => {
    if (!event.target.matches('[data-quantity-input]')) return;
    refreshCartTotals();
    const updateForm = event.target.closest('[data-cart-update-form]');
    if (updateForm) window.setTimeout(() => updateForm.requestSubmit(), 180);
});
refreshCartTotals();
