<div class="home-container">

    <!-- Hero + Search -->
    <header class="home-hero">
        <div class="container">
            <h1>Healthcare at Your Fingertips</h1>
            <p>Search through our curated list of medicines and healthcare products.</p>

            <div class="search-section">
                <div class="search-controls">

                    <input type="text"
                           id="medicineSearch"
                           placeholder="Search by medicine name..."
                           class="main-search"
                           autocomplete="off">

                    <div class="filter-group">

                        <!-- Category IDs match schema: 1=Aspirin, 2=Paracetamol, 3=Cough syrup -->
                        <select id="categoryFilter" class="filter-input">
                            <option value="">All Categories</option>
                            <option value="1">Aspirin Genre</option>
                            <option value="2">Paracetamol Genre</option>
                            <option value="3">Cough Syrup Genre</option>
                        </select>

                        <!-- segment filters by categories.category_type (liquid/solid) -->
                        <select id="segmentFilter" class="filter-input">
                            <option value="">All Forms</option>
                            <option value="liquid">Liquid (Syrup / Drops)</option>
                            <option value="solid">Solid (Tablets / Capsules)</option>
                        </select>

                        <!-- Vendor names must exactly match vendor_name column values -->
                        <select id="vendorFilter" class="filter-input">
                            <option value="">All Vendors</option>
                            <option value="Beximco Pharma">Beximco Pharma</option>
                            <option value="Bayer">Bayer</option>
                            <option value="Square Pharma">Square Pharma</option>
                        </select>

                        <button type="button" id="btnSearchFilters">Search</button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Medicine Grid -->
    <main class="container">
        <div class="section-header">
            <h2>Available Medicines</h2>
            <span id="resultCount">Loading...</span>
        </div>

        <div id="medicineList" class="medicine-grid">
            <div class="state-box"><p>Loading medicines...</p></div>
        </div>
    </main>

</div>