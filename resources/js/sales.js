document.addEventListener('DOMContentLoaded', () => {

    const rows = document.querySelectorAll('.product-row');
    const totalAmountInput = document.getElementById('totalAmount');
    const itemsContainer = document.getElementById('itemsContainer');
    const form = document.querySelector('form');

    function recalculate() {
        let grandTotal = 0;
        let index = 0;

        itemsContainer.innerHTML = '';

        rows.forEach(row => {
            const qtyInput = row.querySelector('.quantity-input');
            const qty = parseInt(qtyInput.value) || 0;
            const itemTotalEl = row.querySelector('.item-total');

            if (qty > 0) {
                const price = parseFloat(row.dataset.price);
                const productId = row.dataset.productId;
                const itemTotal = qty * price;

                itemTotalEl.innerText = itemTotal;
                grandTotal += itemTotal;

                itemsContainer.insertAdjacentHTML('beforeend', `
                    <input type="hidden" name="items[${index}][product_id]" value="${productId}">
                    <input type="hidden" name="items[${index}][quantity]" value="${qty}">
                    <input type="hidden" name="items[${index}][price]" value="${price}">
                `);

                index++;
            } else {
                itemTotalEl.innerText = '0';
            }
        });

        totalAmountInput.value = grandTotal;
    }

    rows.forEach(row => {
        row.querySelector('.quantity-input')
            .addEventListener('input', recalculate);
    });

    // 🔒 ABSOLUTE MUST
    form.addEventListener('submit', () => {
        recalculate();
    });

});
