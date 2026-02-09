// Header JavaScript for The Book Nook

// Function to update cart badge
async function updateCartBadge() {
    const cartBadge = document.querySelector('.cart-badge');
    if (!cartBadge) return;

    try {
        const response = await fetch('api/get_cart.php');
        if (!response.ok) throw new Error('API error');
        const cart = await response.json();

        // Ensure arithmetic sum and handle potential null/undefined quantities
        const totalItems = Array.isArray(cart)
            ? cart.reduce((sum, item) => sum + parseInt(item.quantity || 0, 10), 0)
            : 0;

        cartBadge.textContent = totalItems;
    } catch (error) {
        console.error('Failed to update cart badge:', error);
        cartBadge.textContent = '0';
    }
}

// Function to add item to cart
async function addToCart(bookId, quantity = 1) {
    if (!bookId) return { success: false, error: 'missing_id' };
    try {
        const response = await fetch('api/add_to_cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ book_id: bookId, quantity: quantity }),
        });
        const result = await response.json();
        updateCartBadge();
        return result;
    } catch (error) {
        console.error('Failed to add to cart:', error);
        return { success: false, error: 'network' };
    }
}

// Make them globally accessible
window.updateCartBadge = updateCartBadge;
window.addToCart = addToCart;

document.addEventListener('DOMContentLoaded', function () {
    // Initialize cart badge
    updateCartBadge();

    // Hamburger menu functionality
    const hamburgerMenu = document.querySelector('.hamburger-menu');
    const mobileMenu = document.querySelector('.mobile-menu');

    if (hamburgerMenu && mobileMenu) {
        hamburgerMenu.addEventListener('click', function () {
            // Toggle mobile menu visibility
            mobileMenu.classList.toggle('active');

            // Change hamburger icon to X when active
            const hamburgerIcon = hamburgerMenu.querySelector('ion-icon');
            if (mobileMenu.classList.contains('active')) {
                hamburgerIcon.setAttribute('name', 'close-outline');
                document.body.style.overflow = 'hidden';
            } else {
                hamburgerIcon.setAttribute('name', 'menu-outline');
                document.body.style.overflow = '';
            }
        });

        // Close mobile menu when clicking on a link
        const mobileMenuItems = mobileMenu.querySelectorAll('a');
        mobileMenuItems.forEach(link => {
            link.addEventListener('click', function () {
                mobileMenu.classList.remove('active');
                const hamburgerIcon = hamburgerMenu.querySelector('ion-icon');
                hamburgerIcon.setAttribute('name', 'menu-outline');
                document.body.style.overflow = '';
            });
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function (event) {
            if (!hamburgerMenu.contains(event.target) && !mobileMenu.contains(event.target)) {
                mobileMenu.classList.remove('active');
                const hamburgerIcon = hamburgerMenu.querySelector('ion-icon');
                hamburgerIcon.setAttribute('name', 'menu-outline');
                document.body.style.overflow = '';
            }
        });
    }

    // Dark mode toggle (placeholder functionality)
    const darkModeIcon = document.querySelector('.dark-mode-icon');
    if (darkModeIcon) {
        darkModeIcon.addEventListener('click', function () {
            // Toggle dark mode class on body
            document.body.classList.toggle('dark-mode');
            // You can implement actual dark mode styling here
            console.log('Dark mode toggled');
        });
    }

    // Cart icon click - handled by link wrapper

    // Search functionality
    const searchInputs = document.querySelectorAll('.header-center .search input, .mobile-search input');

    searchInputs.forEach(input => {
        input.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                const query = this.value.trim();
                if (query) {
                    window.location.href = `shop.html?search=${encodeURIComponent(query)}`;
                }
            }
        });
    });

    // Wishlist icon click (placeholder)
    const wishlistIcon = document.querySelector('.wishlist-icon');
    if (wishlistIcon) {
        wishlistIcon.addEventListener('click', function () {
            // Implement wishlist functionality here
            console.log('Wishlist clicked');
        });
    }
});