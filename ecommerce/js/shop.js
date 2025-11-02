// Shop page JavaScript

let currentProducts = products;
let activeFilters = {
    categories: [],
    priceRanges: [],
    sizes: []
};

document.addEventListener('DOMContentLoaded', function() {
    // Get URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const category = urlParams.get('category');
    const searchQuery = urlParams.get('search');
    const sale = urlParams.get('sale');

    // Load products based on URL parameters
    if (searchQuery) {
        currentProducts = searchProducts(searchQuery);
    } else if (sale) {
        currentProducts = products.filter(p => p.sale);
    } else if (category) {
        currentProducts = getProductsByCategory(category);
        // Pre-check the category filter
        const categoryCheckbox = document.querySelector(`.category-filter[value="${category}"]`);
        if (categoryCheckbox) {
            categoryCheckbox.checked = true;
            activeFilters.categories.push(category);
        }
    }

    renderProducts();
    setupFilters();
    setupSort();
});

// Render products
function renderProducts() {
    const productsGrid = document.getElementById('productsGrid');
    const productCount = document.getElementById('productCount');
    const noResults = document.getElementById('noResults');

    if (!productsGrid) return;

    if (currentProducts.length === 0) {
        productsGrid.classList.add('hidden');
        noResults.classList.remove('hidden');
        productCount.textContent = 'No products found';
        return;
    }

    productsGrid.classList.remove('hidden');
    noResults.classList.add('hidden');

    productsGrid.innerHTML = currentProducts.map(product => createProductCard(product)).join('');
    productCount.textContent = `Showing ${currentProducts.length} product${currentProducts.length !== 1 ? 's' : ''}`;
}

// Setup filters
function setupFilters() {
    // Category filters
    const categoryFilters = document.querySelectorAll('.category-filter');
    categoryFilters.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.value === 'all') {
                // Uncheck all other categories when "All Products" is selected
                categoryFilters.forEach(cb => {
                    if (cb.value !== 'all') cb.checked = false;
                });
                activeFilters.categories = [];
            } else {
                // Uncheck "All Products" when any specific category is selected
                const allCheckbox = document.querySelector('.category-filter[value="all"]');
                if (allCheckbox) allCheckbox.checked = false;

                if (this.checked) {
                    activeFilters.categories.push(this.value);
                } else {
                    activeFilters.categories = activeFilters.categories.filter(c => c !== this.value);
                }
            }
            applyFilters();
        });
    });

    // Price filters
    const priceFilters = document.querySelectorAll('.price-filter');
    priceFilters.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (this.checked) {
                activeFilters.priceRanges.push(this.value);
            } else {
                activeFilters.priceRanges = activeFilters.priceRanges.filter(p => p !== this.value);
            }
            applyFilters();
        });
    });

    // Size filters
    const sizeFilters = document.querySelectorAll('.size-filter');
    sizeFilters.forEach(button => {
        button.addEventListener('click', function() {
            const size = this.dataset.size;
            this.classList.toggle('bg-indigo-600');
            this.classList.toggle('text-white');

            if (this.classList.contains('bg-indigo-600')) {
                activeFilters.sizes.push(size);
            } else {
                activeFilters.sizes = activeFilters.sizes.filter(s => s !== size);
            }
            applyFilters();
        });
    });

    // Clear filters
    const clearFiltersBtn = document.getElementById('clearFilters');
    if (clearFiltersBtn) {
        clearFiltersBtn.addEventListener('click', function() {
            // Reset all checkboxes
            document.querySelectorAll('.category-filter, .price-filter').forEach(cb => cb.checked = false);

            // Check "All Products"
            const allCheckbox = document.querySelector('.category-filter[value="all"]');
            if (allCheckbox) allCheckbox.checked = true;

            // Reset size buttons
            document.querySelectorAll('.size-filter').forEach(btn => {
                btn.classList.remove('bg-indigo-600', 'text-white');
            });

            // Reset filters
            activeFilters = {
                categories: [],
                priceRanges: [],
                sizes: []
            };

            currentProducts = products;
            renderProducts();
        });
    }
}

// Apply filters
function applyFilters() {
    let filtered = [...products];

    // Apply category filter
    if (activeFilters.categories.length > 0) {
        filtered = filtered.filter(product =>
            activeFilters.categories.includes(product.category)
        );
    }

    // Apply price range filter
    if (activeFilters.priceRanges.length > 0) {
        filtered = filtered.filter(product => {
            return activeFilters.priceRanges.some(range => {
                const [min, max] = range.split('-').map(Number);
                return product.price >= min && product.price <= max;
            });
        });
    }

    // Apply size filter
    if (activeFilters.sizes.length > 0) {
        filtered = filtered.filter(product => {
            return activeFilters.sizes.some(size => product.sizes.includes(size));
        });
    }

    currentProducts = filtered;
    renderProducts();
}

// Setup sort
function setupSort() {
    const sortSelect = document.getElementById('sortSelect');
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            currentProducts = sortProducts(currentProducts, this.value);
            renderProducts();
        });
    }
}
