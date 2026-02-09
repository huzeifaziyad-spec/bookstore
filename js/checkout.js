// Checkout JavaScript for The Book Nook

document.addEventListener('DOMContentLoaded', async function () {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');
    const subtotalEl = document.getElementById('summary-subtotal');
    const vatEl = document.getElementById('summary-vat');
    const totalEl = document.getElementById('summary-total');
    const cartBadge = document.querySelector('.cart-badge');

    // Tab Switching Logic
    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.tab;

            // Update Buttons
            tabBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            // Update Panes
            tabPanes.forEach(pane => {
                pane.classList.remove('active');
                if (pane.id === target) {
                    pane.classList.add('active');
                }
            });
        });
    });

    // Load Cart and Update Summary
    async function updateSummary() {
        try {
            const response = await fetch('api/get_cart.php');
            const cart = await response.json();

            if (!Array.isArray(cart) || cart.length === 0) {
                window.location.href = 'cart.html'; // Redirect back if cart is empty
                return;
            }

            // Update Badge
            const totalItems = cart.reduce((sum, item) => sum + parseInt(item.quantity || 0, 10), 0);
            if (cartBadge) cartBadge.textContent = totalItems;

            // Calculate Totals
            const subtotal = cart.reduce((sum, item) => sum + (parseFloat(item.price) * parseInt(item.quantity)), 0);
            const vat = subtotal * 0.10; // 10% VAT
            const total = subtotal + vat;

            // Update UI
            if (subtotalEl) subtotalEl.textContent = `${subtotal.toFixed(2)} birr`;
            if (vatEl) vatEl.textContent = `${vat.toFixed(2)} birr`;
            if (totalEl) totalEl.textContent = `${total.toFixed(2)} birr`;

        } catch (error) {
            console.error('Failed to load summary:', error);
        }
    }

    // Handle Form Submissions
    const forms = document.querySelectorAll('.checkout-form');
    forms.forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            // In a real app, we'd send this to the backend
            // For now, we simulation success
            const submitBtn = form.querySelector('.pay-btn');
            const originalText = submitBtn.textContent;

            submitBtn.disabled = true;
            submitBtn.textContent = 'Processing...';

            try {
                // Call the existing checkout API (which clears the cart)
                const response = await fetch('api/checkout.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' }
                });
                const result = await response.json();

                if (result.success) {
                    // Hide checkout and summary
                    document.getElementById('checkout-btn')?.parentElement?.parentElement?.remove(); // Cleanup if needed
                    document.querySelector('.checkout-content').style.display = 'none';

                    // Show receipt
                    const receiptView = document.getElementById('receipt-view');
                    receiptView.style.display = 'block';

                    // Update Stepper
                    document.getElementById('step-2').classList.remove('active');
                    document.getElementById('step-3').classList.add('active');

                    // Populate Receipt
                    const customerName = document.getElementById('shipping-name')?.value || document.getElementById('card-name')?.value || 'Customer';
                    const totalPaid = document.getElementById('summary-total').textContent;
                    const method = document.querySelector('.tab-btn.active').textContent;
                    const now = new Date();
                    const dateStr = now.toLocaleDateString('en-GB', { day: 'numeric', month: 'long', year: 'numeric' }) + ' at ' + now.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' });

                    document.getElementById('receipt-customer-name').textContent = customerName;
                    document.getElementById('res-name').textContent = customerName;
                    document.getElementById('res-total').textContent = totalPaid;
                    document.getElementById('res-method').textContent = method;
                    document.getElementById('res-date').textContent = dateStr;
                    document.getElementById('res-ref').textContent = 'BN-' + Math.floor(100000 + Math.random() * 900000);

                    // Scroll to top
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                } else {
                    alert('Checkout failed: ' + result.error);
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
            } catch (error) {
                console.error('Checkout error:', error);
                alert('An error occurred during checkout.');
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        });
    });

    // Initialize
    await updateSummary();
});
