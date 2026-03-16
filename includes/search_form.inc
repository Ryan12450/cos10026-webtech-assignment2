<!-- Product Search Form -->
<div class="search-container">
  <form action="search_results.php" method="get" class="search-form">
    <div class="search-input-container">
      <input
        type="text"
        name="keyword"
        placeholder="Search products..."
        class="search-input"
        value=""
      />
    </div>

    <div class="search-filters">
      <div class="filter-group">
        <label for="category">Category:</label>
        <select name="category" id="category" class="filter-select">
          <option value="">All Categories</option>
          <option value="Basic Brew">Basic Brew</option>
          <option value="Artisan Brew">Artisan Brew</option>
          <option value="Non-Coffee">Non-Coffee</option>
          <option value="Hot Beverages">Hot Beverages</option>
        </select>
      </div>

      <div class="filter-group">
        <label for="price_range">Price Range:</label>
        <select name="price_range" id="price_range" class="filter-select">
          <option value="">Any Price</option>
          <option value="0-10">Under RM10</option>
          <option value="10-15">RM10 - RM15</option>
          <option value="15-20">RM15 - RM20</option>
          <option value="20-100">Over RM20</option>
        </select>
      </div>
    </div>

    <button type="submit" class="search-button">Search</button>
  </form>
</div>
<!-- End Product Search Form -->
