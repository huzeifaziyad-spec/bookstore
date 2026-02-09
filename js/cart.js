// Cart JavaScript for YD's Book Nook

document.addEventListener('DOMContentLoaded', function () {
    const cartItemsContainer = document.getElementById('cart-items');
    const cartSummary = document.getElementById('cart-summary');
    const subtotalElement = document.getElementById('subtotal');
    const totalElement = document.getElementById('total');
    const cartBadge = document.querySelector('.cart-badge');
    const checkoutBtn = document.getElementById('checkout-btn');

    // Detect whether we're on the cart page (has cart containers)
    const isCartPage = !!cartItemsContainer && !!subtotalElement && !!totalElement && !!cartSummary;

    // Load cart from API
    async function loadCart() {
        try {
            const response = await fetch('api/get_cart.php');
            return await response.json();
        } catch (error) {
            console.error('Failed to load cart:', error);
            return [];
        }
    }

    // Update cart badge
    async function updateCartBadge() {
        const cart = await loadCart();
        const totalItems = Array.isArray(cart)
            ? cart.reduce((sum, item) => sum + parseInt(item.quantity || 0, 10), 0)
            : 0;
        if (cartBadge) cartBadge.textContent = totalItems;
    }

    // Update quantity
    async function updateQuantity(bookId, newQuantity) {
        if (newQuantity < 1) return;

        try {
            const response = await fetch('api/update_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ book_id: bookId, quantity: newQuantity }),
            });
            const result = await response.json();
            if (result.success) {
                renderCart();
            } else {
                alert('Failed to update quantity: ' + result.error);
            }
        } catch (error) {
            console.error('Failed to update quantity:', error);
            alert('Failed to update quantity');
        }
    }

    // Remove item
    async function removeItem(bookId) {
        try {
            const response = await fetch('api/remove_from_cart.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ book_id: bookId }),
            });
            const result = await response.json();
            if (result.success) {
                renderCart();
            } else {
                alert('Failed to remove item: ' + result.error);
            }
        } catch (error) {
            console.error('Failed to remove item:', error);
            alert('Failed to remove item');
        }
    }

    // Redirect to checkout page
    function checkout() {
        window.location.href = 'checkout.html';
    }

    // Render cart items
    async function renderCart() {
        const cart = await loadCart();

        if (cart.length === 0) {
            cartItemsContainer.innerHTML = `
                <div class="empty-cart">
                    <ion-icon name="cart-outline"></ion-icon>
                    <h2>Your cart is empty</h2>
                    <p>Looks like you haven't added any books to your cart yet.</p>
                    <a href="shop.html" class="shop-now-btn">Start Shopping</a>
                </div>
            `;
            cartSummary.style.display = 'none';
            updateCartBadge();
            return;
        }

        cartSummary.style.display = 'block';

        const cartItemsHTML = cart.map((item) => `
            <div class="cart-item" data-book-id="${item.id}">
                <img src="${item.image}" alt="${item.title}" class="cart-item-image">
                <div class="cart-item-details">
                    <h3 class="cart-item-title">${item.title}</h3>
                    <p class="cart-item-author">by ${item.author}</p>
                    <p class="cart-item-price">${parseFloat(item.price).toFixed(2)} birr</p>
                    <div class="quantity-controls">
                        <button class="quantity-btn decrease-btn" data-book-id="${item.id}">
                            <ion-icon name="remove-outline"></ion-icon>
                        </button>
                        <input type="number" class="quantity-input" value="${item.quantity}" min="1" data-book-id="${item.id}">
                        <button class="quantity-btn increase-btn" data-book-id="${item.id}">
                            <ion-icon name="add-outline"></ion-icon>
                        </button>
                    </div>
                </div>
                <button class="remove-btn" data-book-id="${item.id}">
                    <ion-icon name="trash-outline"></ion-icon>
                    Remove
                </button>
            </div>
        `).join('');

        cartItemsContainer.innerHTML = cartItemsHTML;

        updateTotals(cart);

        // Add event listeners
        document.querySelectorAll('.decrease-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const bookId = e.target.closest('.quantity-btn').dataset.bookId;
                const input = e.target.closest('.quantity-controls').querySelector('.quantity-input');
                const newQty = parseInt(input.value) - 1;
                updateQuantity(bookId, newQty);
            });
        });

        document.querySelectorAll('.increase-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const bookId = e.target.closest('.quantity-btn').dataset.bookId;
                const input = e.target.closest('.quantity-controls').querySelector('.quantity-input');
                const newQty = parseInt(input.value) + 1;
                updateQuantity(bookId, newQty);
            });
        });

        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('change', (e) => {
                const bookId = e.target.dataset.bookId;
                const newQty = parseInt(e.target.value);
                updateQuantity(bookId, newQty);
            });
        });

        document.querySelectorAll('.remove-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const bookId = e.target.closest('.remove-btn').dataset.bookId;
                removeItem(bookId);
            });
        });
    }

    // Update totals
    function updateTotals(cart) {
        const subtotal = cart.reduce((sum, item) => sum + (parseFloat(item.price) * parseInt(item.quantity)), 0);
        const shipping = subtotal > 35 ? 0 : 5.99;
        const total = subtotal + shipping;

        if (subtotalElement) subtotalElement.textContent = `${subtotal.toFixed(2)} birr`;
        const shippingEl = document.getElementById('shipping');
        if (shippingEl) shippingEl.textContent = shipping === 0 ? 'Free' : `${shipping.toFixed(2)} birr`;
        if (totalElement) totalElement.textContent = `${total.toFixed(2)} birr`;
    }

    // Event listeners
    if (checkoutBtn) checkoutBtn.addEventListener('click', checkout);

    // Initialize cart: if on cart page render the cart, otherwise just update badge
    if (isCartPage) {
        renderCart();
    } else {
        updateCartBadge().catch(() => { });
    }
});