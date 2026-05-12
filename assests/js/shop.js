/**
 * shop.js
 * Location: assets/js/shop.js
 * API:       ../../api/search.php  (two levels up from assets/js/)
 */

document.addEventListener('DOMContentLoaded', () => {

    // -------------------------------------------------------------------------
    // Element references
    // -------------------------------------------------------------------------
    const searchInput    = document.getElementById('medicineSearch');
    const categoryFilter = document.getElementById('categoryFilter');
    const vendorFilter   = document.getElementById('vendorFilter');
    const segmentFilter  = document.getElementById('segmentFilter');
    const container      = document.getElementById('medicineList');
    const resultCount    = document.getElementById('resultCount');
    const btnSearch      = document.getElementById('btnSearchFilters');

    // -------------------------------------------------------------------------
    // Build one medicine card
    // Returns fields from DB:
    //   m.id, m.name, m.vendor_name, m.price, m.availability, m.description
    //   c.name AS category_name, c.category_type AS segment
    // -------------------------------------------------------------------------
    const buildCard = (med) => {
        const name        = med.name         || 'Unnamed Product';
        const vendorName  = med.vendor_name  || 'Unknown Vendor';
        const price       = parseFloat(med.price || 0).toFixed(2);
        const isAvailable = parseInt(med.availability) > 0;
        const description = med.description  || 'No description available.';
        const category    = med.category_name || '';
        const segment     = med.segment       ? ` &middot; ${med.segment}` : '';

        return `
        <div class="medicine-card">
            <div>
                <p class="vendor">${vendorName}</p>
                <h3>${name}</h3>
                ${category ? `<span class="category-badge">${category}${segment}</span>` : ''}
                <p class="description">${description}</p>
            </div>
            <div class="card-footer">
                <span class="price">&#2547;${price}</span>
                <button class="btn-add-cart"
                    ${!isAvailable ? 'disabled' : ''}
                    onclick="handleAddToCart(this, '${name.replace(/'/g, "\\'")}')">
                    ${isAvailable ? 'Add to Cart' : 'Out of Stock'}
                </button>
            </div>
        </div>`;
    };

    // -------------------------------------------------------------------------
    // Main AJAX fetch
    // -------------------------------------------------------------------------
    const fetchMedicines = () => {
        const q       = searchInput    ? searchInput.value.trim() : '';
        const genre   = categoryFilter ? categoryFilter.value     : '';
        const vendor  = vendorFilter   ? vendorFilter.value       : '';
        const segment = segmentFilter  ? segmentFilter.value      : '';

        // Loading state
        if (container) {
            container.style.opacity = '0.5';
            container.innerHTML = `<div class="state-box"><p>Searching medicines...</p></div>`;
        }

        // Path: assets/js/ → ../../ → project root → api/search.php
        const apiUrl = `../../api/search.php?q=${encodeURIComponent(q)}&genre=${encodeURIComponent(genre)}&vendor=${encodeURIComponent(vendor)}&segment=${encodeURIComponent(segment)}&_t=${Date.now()}`;

        fetch(apiUrl)
            .then(res => {
                if (!res.ok) throw new Error(`Server returned HTTP ${res.status}`);
                return res.json();
            })
            .then(data => {
                if (container) container.style.opacity = '1';

                // API returned an error object
                if (data.error) throw new Error(data.error);

                // Update result count
                if (resultCount) {
                    resultCount.innerText = `Showing ${data.length} item${data.length !== 1 ? 's' : ''}`;
                }

                if (!data || data.length === 0) {
                    if (container) {
                        container.innerHTML = `
                            <div class="state-box">
                                <p>No medicines found matching your criteria.</p>
                                <button onclick="clearFilters()">Clear Filters &amp; Show All</button>
                            </div>`;
                    }
                    return;
                }

                if (container) {
                    container.innerHTML = data.map(buildCard).join('');
                }
            })
            .catch(err => {
                console.error('Fetch Error:', err);
                if (container) {
                    container.style.opacity = '1';
                    container.innerHTML = `
                        <div class="state-box" style="color:#e74c3c;">
                            <p><strong>Could not load medicines.</strong></p>
                            <p style="font-size:0.85rem;">${err.message}</p>
                            <button onclick="fetchMedicines()">Retry</button>
                        </div>`;
                }
            });
    };

    // Expose globally so inline onclick and retry button work
    window.fetchMedicines = fetchMedicines;

    // -------------------------------------------------------------------------
    // Clear all filters and reload full list
    // -------------------------------------------------------------------------
    window.clearFilters = () => {
        if (searchInput)    searchInput.value    = '';
        if (categoryFilter) categoryFilter.value = '';
        if (vendorFilter)   vendorFilter.value   = '';
        if (segmentFilter)  segmentFilter.value  = '';
        fetchMedicines();
    };

    // -------------------------------------------------------------------------
    // Add to Cart button feedback (visual only — extend for real cart)
    // -------------------------------------------------------------------------
    window.handleAddToCart = (btn, name) => {
        btn.textContent = '&#10003; Added!';
        btn.style.background = '#145c38';
        setTimeout(() => {
            btn.textContent = 'Add to Cart';
            btn.style.background = '';
        }, 1500);
    };

    // -------------------------------------------------------------------------
    // Event listeners
    // -------------------------------------------------------------------------

    // Search button click
    if (btnSearch) {
        btnSearch.addEventListener('click', (e) => {
            e.preventDefault();
            fetchMedicines();
        });
    }

    // Enter key in search box
    if (searchInput) {
        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                fetchMedicines();
            }
        });
    }

    // -------------------------------------------------------------------------
    // Initial load — show all medicines on page load
    // -------------------------------------------------------------------------
    fetchMedicines();
});