// Shop All Books JavaScript

// Cart functions now managed in header.js

// Global configuration and state
const SELECTORS = {
    filterBtn: '#filter-toggle-btn',
    sidebar: '.sidebar',
    applyFiltersBtn: '#apply-filters',
    filterSearch: '#filter-search',
    categoryButtons: '.category-btn',
    ratingButtons: '.rating-btn',
    priceMinInput: '.price-inputs input:first-child',
    priceMaxInput: '.price-inputs input:last-child',
    sortSelect: '.sort-select',
    booksGrid: '.book-grid',
    pageHeaderP: '.page-header p.subtitle'
};

const ELEMENTS = {};
Object.keys(SELECTORS).forEach(key => {
    ELEMENTS[key] = document.querySelector(SELECTORS[key]);
});

let bookCards = [];
let allBooksData = [];
let favoriteIds = [];
let selectedCategory = 'All Categories';
let selectedRating = 0;

/**
 * Parses URL query parameters to apply filters on page load.
 */
function handleQueryParams() {
    const params = new URLSearchParams(window.location.search);
    const category = params.get('category');
    if (category) {
        selectedCategory = category;
        const buttons = document.querySelectorAll(SELECTORS.categoryButtons);
        buttons.forEach(btn => {
            if (btn.textContent.trim() === category) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });
        applyFilters();
    }
}

/**
 * Normalizes book data from backend to ensure all fields exist.
 */
function normalizeBook(book) {
    return {
        id: book.id || null,
        title: book.title || 'Untitled Book',
        author: book.author || 'Unknown Author',
        price: parseFloat(book.price) || 0,
        image: book.image || 'assets/milk-and-honey.jpg',
        category: book.category || 'Uncategorized',
        rating: parseFloat(book.rating) || 0,
        is_featured: !!book.is_featured,
        is_newarrival: !!book.is_newarrival,
        is_bestseller: !!book.is_bestseller
    };
}

/**
 * Renders the book grid based on fetched data.
 */
async function loadBooks() {
    if (!ELEMENTS.booksGrid) return;

    ELEMENTS.booksGrid.innerHTML = '<p style="grid-column: 1/-1; text-align: center; color: #666;">Loading books...</p>';

    try {
        const response = await fetch('api/get_books.php');
        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

        let books = await response.json();

        // Normalize wrapper if exists
        if (!Array.isArray(books)) {
            if (books && Array.isArray(books.value)) books = books.value;
            else if (books && Array.isArray(books.data)) books = books.data;
            else books = [];
        }

        allBooksData = books.map(normalizeBook);

        // Fetch favorites for the current user
        try {
            const favRes = await fetch('api/get_favorites.php');
            if (favRes.ok) {
                const favData = await favRes.json();
                favoriteIds = Array.isArray(favData) ? favData : [];
            }
        } catch (err) {
            favoriteIds = [];
        }

        renderGrid(allBooksData);
        handleQueryParams();

        // After rendering, apply initial filters (to sync with UI state)
        applyFilters(false);

    } catch (error) {
        console.error('Failed to load books:', error);
        ELEMENTS.booksGrid.innerHTML = `
            <div style="grid-column: 1/-1; text-align: center; color: #e74c3c; padding: 2rem;">
                <strong>Error loading books.</strong><br>
                <small>${error.message}</small><br>
                <button onclick="loadBooks()" style="margin-top: 1rem; cursor: pointer;">Retry</button>
            </div>
        `;
    }
}

/**
 * Creates and appends book cards to the grid.
 */
function renderGrid(books) {
    if (!ELEMENTS.booksGrid) return;
    ELEMENTS.booksGrid.innerHTML = '';
    bookCards = [];

    if (books.length === 0) {
        ELEMENTS.booksGrid.innerHTML = '<p style="grid-column: 1/-1; text-align: center;">No books found.</p>';
        return;
    }

    books.forEach(book => {
        const card = document.createElement('div');
        card.className = 'book-card';
        card.dataset.id = book.id;
        card.dataset.category = book.category;
        card.dataset.price = book.price;
        card.dataset.rating = book.rating;

        // Badge logic (New Arrivals, Bestsellers, etc.)
        let badgeHtml = '';
        if (book.is_newarrival) badgeHtml += '<span class="tag tag-new">New</span>';
        else if (book.is_bestseller) badgeHtml += '<span class="tag tag-bestseller">Bestseller</span>';
        else if (book.is_featured) badgeHtml += '<span class="tag tag-sale">Featured</span>';

        // Star rating logic (using character stars to match index.html exactly)
        const fullStarsCount = Math.round(book.rating);
        let starsText = '';
        for (let i = 0; i < 5; i++) {
            starsText += i < fullStarsCount ? '★' : '☆';
        }

        const isFav = favoriteIds.map(f => String(f)).includes(String(book.id));

        card.innerHTML = `
            <div class="image-container">
                <img src="${book.image}" alt="${book.title}" onerror="this.src='assets/milk-and-honey.jpg'">
                <div class="badges">${badgeHtml}</div>
                <div class="book-buttons">
                    <button class="view-btn" title="View Details"><ion-icon name="eye-outline"></ion-icon></button>
                    <button class="like-btn" title="Add to Wishlist" style="color: ${isFav ? '#e74c3c' : ''}">
                        <ion-icon name="${isFav ? 'heart' : 'heart-outline'}"></ion-icon>
                    </button>
                    <button class="cart-btn" data-book-id="${book.id}" title="Add to Cart"><ion-icon name="cart-outline"></ion-icon></button>
                </div>
            </div>
            <div class="book-info">
                <h3>${book.title}</h3>
                <p class="author">by ${book.author}</p>
                <div class="rating">
                    <div class="stars">${starsText}</div>
                    <span class="rating-text">${book.rating > 0 ? book.rating.toFixed(1) : 'No rating'}</span>
                </div>
                <div class="price">
                    <span class="current-price">${book.price.toFixed(2)} birr</span>
                </div>
            </div>
        `;
        ELEMENTS.booksGrid.appendChild(card);
        bookCards.push(card);
    });
}

/**
 * Filter and search logic.
 */
function applyFilters(shouldCloseSidebar = false) {
    const searchTerm = (ELEMENTS.filterSearch?.value || '').toLowerCase();
    const minPrice = parseFloat(ELEMENTS.priceMinInput?.value) || 0;
    const maxPrice = parseFloat(ELEMENTS.priceMaxInput?.value) || Infinity;

    let visibleCount = 0;

    bookCards.forEach(card => {
        const title = (card.querySelector('h3')?.textContent || '').toLowerCase();
        const author = (card.querySelector('.author')?.textContent || '').toLowerCase();
        const category = card.dataset.category;
        const price = parseFloat(card.dataset.price) || 0;
        const rating = parseFloat(card.dataset.rating) || 0;

        const matchesSearch = title.includes(searchTerm) || author.includes(searchTerm);
        const matchesCategory = selectedCategory === 'All Categories' || category === selectedCategory;
        const matchesPrice = price >= minPrice && price <= maxPrice;
        const matchesRating = rating >= selectedRating;

        if (matchesSearch && matchesCategory && matchesPrice && matchesRating) {
            card.style.display = 'block';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    if (ELEMENTS.pageHeaderP) ELEMENTS.pageHeaderP.textContent = `${visibleCount} books found`;

    // Close sidebar on mobile after clicking Apply or Category/Rating
    if (shouldCloseSidebar && ELEMENTS.sidebar && window.innerWidth <= 1024) {
        ELEMENTS.sidebar.classList.remove('show');
    }
}

/**
 * Sorting logic.
 */
function sortBooks() {
    const sortValue = ELEMENTS.sortSelect?.value;
    if (!sortValue) return;

    bookCards.sort((a, b) => {
        const priceA = parseFloat(a.dataset.price) || 0;
        const priceB = parseFloat(b.dataset.price) || 0;
        const titleA = (a.querySelector('h3')?.textContent || '').toLowerCase();
        const titleB = (b.querySelector('h3')?.textContent || '').toLowerCase();

        switch (sortValue) {
            case 'Price: Low to High': return priceA - priceB;
            case 'Price: High to Low': return priceB - priceA;
            case 'A-Z': return titleA.localeCompare(titleB);
            default: return 0; // "Most Popular" or "Newest" would need backend support or special data
        }
    });

    bookCards.forEach(card => ELEMENTS.booksGrid.appendChild(card));
}

/**
 * Dynamically load categories from backend.
 */
async function loadCategories() {
    const categoryGroup = document.getElementById('category-group');
    if (!categoryGroup) return;

    try {
        const response = await fetch('api/get_categories.php');
        if (!response.ok) throw new Error('Failed to fetch categories');
        const categories = await response.json();

        // Clear and rebuild category section
        categoryGroup.innerHTML = '<label>Category</label>';

        const allBtn = document.createElement('button');
        allBtn.className = 'category-btn active';
        allBtn.textContent = 'All Categories';
        categoryGroup.appendChild(allBtn);

        categories.forEach(cat => {
            const btn = document.createElement('button');
            btn.className = 'category-btn';
            btn.textContent = cat.name;
            categoryGroup.appendChild(btn);
        });

        // Re-attach listeners to dynamic buttons
        const categoryBtns = categoryGroup.querySelectorAll('.category-btn');
        categoryBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                categoryBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                selectedCategory = btn.textContent.trim();
                applyFilters(true);
            });
        });

    } catch (error) {
        console.error('Failed to load categories:', error);
    }
}

// Event Listeners for Sidebar and Controls
if (ELEMENTS.filterBtn && ELEMENTS.sidebar) {
    ELEMENTS.filterBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        ELEMENTS.sidebar.classList.toggle('show');
    });

    document.addEventListener('click', (e) => {
        if (window.innerWidth <= 1024 && ELEMENTS.sidebar.classList.contains('show')) {
            if (!ELEMENTS.sidebar.contains(e.target) && !ELEMENTS.filterBtn.contains(e.target)) {
                ELEMENTS.sidebar.classList.remove('show');
            }
        }
    });
}

const ratingBtns = document.querySelectorAll(SELECTORS.ratingButtons);
ratingBtns.forEach((btn, index) => {
    btn.addEventListener('click', () => {
        ratingBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        selectedRating = index; // 0: All, 1: 1 star & up, etc.
        applyFilters(true);
    });
});

// Live filtering on inputs
[ELEMENTS.filterSearch, ELEMENTS.priceMinInput, ELEMENTS.priceMaxInput].forEach(el => {
    el?.addEventListener('input', () => applyFilters(false));
});

ELEMENTS.applyFiltersBtn?.addEventListener('click', () => applyFilters(true));
ELEMENTS.sortSelect?.addEventListener('change', sortBooks);

// Delegation for book card buttons
document.addEventListener('click', async (e) => {
    const viewBtn = e.target.closest('.view-btn');
    const likeBtn = e.target.closest('.like-btn');
    const cartBtn = e.target.closest('.cart-btn');

    if (viewBtn) {
        const id = viewBtn.closest('.book-card')?.dataset.id;
        if (id) window.location.href = `book.html?id=${id}`;
    }

    if (likeBtn) {
        const card = likeBtn.closest('.book-card');
        const bookId = card?.dataset.id;
        const icon = likeBtn.querySelector('ion-icon');
        if (!bookId) return;

        try {
            const res = await fetch('api/add_to_favorites.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ book_id: bookId })
            });
            const json = await res.json();
            if (json.success) {
                const removed = !!json.removed;
                icon.setAttribute('name', removed ? 'heart-outline' : 'heart');
                likeBtn.style.color = removed ? '' : '#e74c3c';
                if (removed) favoriteIds = favoriteIds.filter(f => String(f) !== String(bookId));
                else favoriteIds.push(parseInt(bookId));
            } else if (json.error === 'not_logged_in') {
                window.location.href = 'login.html';
            }
        } catch (err) {
            console.error('Favorite toggle failed', err);
        }
    }

    if (cartBtn) {
        const bookId = cartBtn.dataset.bookId || cartBtn.closest('.book-card')?.dataset.id;
        if (!bookId) return;
        const res = await addToCart(bookId);
        if (res.success) window.location.href = 'cart.html';
        else alert(res.error || 'Failed to add to cart');
    }
});

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    // If we're on a page with a book grid, load the books.
    if (ELEMENTS.booksGrid) {
        loadBooks().then(() => {
            // Check for search query in URL
            const urlParams = new URLSearchParams(window.location.search);
            const searchQuery = urlParams.get('search');
            if (searchQuery && ELEMENTS.filterSearch) {
                ELEMENTS.filterSearch.value = searchQuery;
                applyFilters(false);
            }
        });
        loadCategories();
    }
    updateCartBadge();
});