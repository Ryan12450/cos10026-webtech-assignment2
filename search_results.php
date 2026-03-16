<?php
    // Page-specific variables
    $pageTitle = 'Product Search Results - Brew & Go. Coffee';
    $pageDescription = 'Search results for products at Brew & Go. Coffee';
    $loadingText = 'Finding Your Perfect Coffee...';
    
    // Include the header
    include 'includes/header.inc';
    
    // Include the navigation
    include 'includes/nav.inc';

    // Include the loading screen
    include 'includes/loading_screen.inc';
?>

    <!-- ==== Main Content ==== -->
    <main>
        <div>
        <?php
            // Banner variables
            $bannerImage = "images/product1_home.jpg";
            $bannerTitle = "Search Results";
            $bannerDescription = "Find Your Perfect Brew";
            $bannerAlt = "Search Results Banner";
            
            // Include the banner
            include 'includes/banner.inc';
        ?>
        
        <!-- == Search Results Page Layout == -->
        <div class="search-page">
            <!-- Include search form at the top of results -->
            <?php include 'includes/search_form.inc'; ?>
            
            <section class="search-results">
                <?php
                // Database connection
                require_once 'db_conn.php';
                
                // Initialize variables
                $keyword = isset($_GET['keyword']) ? sanitize_input($_GET['keyword']) : '';
                $category = isset($_GET['category']) ? sanitize_input($_GET['category']) : '';
                $price_range = isset($_GET['price_range']) ? sanitize_input($_GET['price_range']) : '';
                
                // Predefined product data - this is more reliable than parsing HTML
                $allProducts = array(
                    // Basic Brew Products (product1.php)
                    array(
                        'id' => 'americano',
                        'name' => 'Americano',
                        'description' => 'A classic espresso shot diluted with hot water',
                        'price' => 10.90,
                        'member_price' => 8.90,
                        'image' => 'images/Americano.jpeg',
                        'category' => 'Basic Brew',
                        'page' => 'product1.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'latte',
                        'name' => 'Latte',
                        'description' => 'High quality Espresso with steamed milk and light foam',
                        'price' => 12.90,
                        'member_price' => 10.90,
                        'image' => 'images/Latte.jpeg',
                        'category' => 'Basic Brew',
                        'page' => 'product1.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'cappuccino',
                        'name' => 'Cappuccino',
                        'description' => 'Equal parts espresso, steamed milk, and milk foam',
                        'price' => 13.90,
                        'member_price' => 11.90,
                        'image' => 'images/Cappuccino-ColdFoam.jpeg',
                        'category' => 'Basic Brew',
                        'page' => 'product1.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'aerocano',
                        'name' => 'Aerocano',
                        'description' => 'Aeropress brewed perfectly with espresso and hot water',
                        'price' => 12.90,
                        'member_price' => 10.90,
                        'image' => 'images/Aerocano.jpeg',
                        'category' => 'Basic Brew',
                        'page' => 'product1.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'aerolatte',
                        'name' => 'Aero-latte',
                        'description' => 'Aeropress brewed espresso with steamed milk',
                        'price' => 14.90,
                        'member_price' => 12.90,
                        'image' => 'images/Aero-latte.jpg',
                        'category' => 'Basic Brew',
                        'page' => 'product1.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    
                    // Artisan Brew Products (product2.php)
                    array(
                        'id' => 'butterscotch_latte',
                        'name' => 'Butterscotch Latte',
                        'description' => 'Rich espresso with butterscotch syrup and steamed milk',
                        'price' => 13.90,
                        'member_price' => 11.90,
                        'image' => 'images/Butterscotch_Latte.jpeg',
                        'category' => 'Artisan Brew',
                        'page' => 'product2.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'butterscotch_creme',
                        'name' => 'Butterscotch Creme',
                        'description' => 'Creamy butterscotch blend topped with whipped cream',
                        'price' => 16.90,
                        'member_price' => 14.90,
                        'image' => 'images/Butterscotch_Creme.jpeg',
                        'category' => 'Artisan Brew',
                        'page' => 'product2.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'mint_latte',
                        'name' => 'Mint Latte',
                        'description' => 'Refreshing mint-infused espresso with steamed milk',
                        'price' => 14.90,
                        'member_price' => 12.90,
                        'image' => 'images/Mint_Latte.jpg',
                        'category' => 'Artisan Brew',
                        'page' => 'product2.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'vienna_latte',
                        'name' => 'Vienna Latte',
                        'description' => 'Classic Viennese style latte with whipped cream',
                        'price' => 16.90,
                        'member_price' => 14.90,
                        'image' => 'images/Vienna_Latte.jpeg',
                        'category' => 'Artisan Brew',
                        'page' => 'product2.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'pistachio_latte',
                        'name' => 'Pistachio Latte',
                        'description' => 'Nutty pistachio-flavored espresso with steamed milk',
                        'price' => 17.90,
                        'member_price' => 15.90,
                        'image' => 'images/Pistachio_Latte.jpeg',
                        'category' => 'Artisan Brew',
                        'page' => 'product2.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'strawberry_latte',
                        'name' => 'Strawberry Latte',
                        'description' => 'Sweet strawberry-infused espresso with steamed milk',
                        'price' => 15.90,
                        'member_price' => 13.90,
                        'image' => 'images/Strawberry_Latte.jpeg',
                        'category' => 'Artisan Brew',
                        'page' => 'product2.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'mocha',
                        'name' => 'Mocha',
                        'description' => 'Mocha with chocolate syrup',
                        'price' => 13.90,
                        'member_price' => 11.90,
                        'image' => 'images/Mocha.jpeg',
                        'category' => 'Artisan Brew',
                        'page' => 'product2.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'mint_mocha',
                        'name' => 'Mint Mocha',
                        'description' => 'Refreshing mint chocolate mocha with espresso',
                        'price' => 16.90,
                        'member_price' => 14.90,
                        'image' => 'images/Mint_Mocha.jpeg',
                        'category' => 'Artisan Brew',
                        'page' => 'product2.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'orange_mocha',
                        'name' => 'Orange Mocha',
                        'description' => 'Citrus-infused chocolate mocha with espresso',
                        'price' => 16.90,
                        'member_price' => 14.90,
                        'image' => 'images/Orange_Mocha.jpeg',
                        'category' => 'Artisan Brew',
                        'page' => 'product2.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'yuzu_americano',
                        'name' => 'Yuzu Americano',
                        'description' => 'Refreshing yuzu-infused Americano',
                        'price' => 14.90,
                        'member_price' => 12.90,
                        'image' => 'images/Yuzu_Americano.jpeg',
                        'category' => 'Artisan Brew',
                        'page' => 'product2.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'cheese_americano',
                        'name' => 'Cheese Americano',
                        'description' => 'Unique cheese-topped Americano blend',
                        'price' => 15.90,
                        'member_price' => 13.90,
                        'image' => 'images/Cheese_Americano.jpeg',
                        'category' => 'Artisan Brew',
                        'page' => 'product2.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'orange_americano',
                        'name' => 'Orange Americano',
                        'description' => 'Americano with orange essence',
                        'price' => 14.90,
                        'member_price' => 12.90,
                        'image' => 'images/Orange_Americano.jpeg',
                        'category' => 'Artisan Brew',
                        'page' => 'product2.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    
                    // Non-Coffee Products (product3.php)
                    array(
                        'id' => 'chocolate',
                        'name' => 'Chocolate',
                        'description' => 'Rich and creamy chocolate drink',
                        'price' => 15.90,
                        'member_price' => 13.90,
                        'image' => 'images/Chocolate.jpeg',
                        'category' => 'Non-Coffee',
                        'page' => 'product3.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'mint_chocolate',
                        'name' => 'Mint Chocolate',
                        'description' => 'Refreshing mint-infused chocolate drink',
                        'price' => 15.90,
                        'member_price' => 13.90,
                        'image' => 'images/Mint_Chocolate.jpeg',
                        'category' => 'Non-Coffee',
                        'page' => 'product3.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'orange_chocolate',
                        'name' => 'Orange Chocolate',
                        'description' => 'Citrusy orange-flavored chocolate drink',
                        'price' => 15.90,
                        'member_price' => 13.90,
                        'image' => 'images/Orange_Chocolate.jpeg',
                        'category' => 'Non-Coffee',
                        'page' => 'product3.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'yuzu_soda',
                        'name' => 'Yuzu Soda',
                        'description' => 'Sparkling yuzu citrus refreshment',
                        'price' => 15.90,
                        'member_price' => 13.90,
                        'image' => 'images/Yuzu_Soda.jpeg',
                        'category' => 'Non-Coffee',
                        'page' => 'product3.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'strawberry_soda',
                        'name' => 'Strawberry Soda',
                        'description' => 'Sweet and bubbly soda with fresh strawberry flavor',
                        'price' => 15.90,
                        'member_price' => 13.90,
                        'image' => 'images/Strawberry_Soda.jpeg',
                        'category' => 'Non-Coffee',
                        'page' => 'product3.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'yuzu_cheese',
                        'name' => 'Yuzu Cheese',
                        'description' => 'Refreshing yuzu topped with creamy cheese foam',
                        'price' => 16.90,
                        'member_price' => 14.90,
                        'image' => 'images/Yuzu_Cheese.jpeg',
                        'category' => 'Non-Coffee',
                        'page' => 'product3.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'green_tea_cheese',
                        'name' => 'Green Tea Cheese',
                        'description' => 'Classic green tea topped with farm fresh cheese foam',
                        'price' => 16.90,
                        'member_price' => 14.90,
                        'image' => 'images/Green_Tea_Cheese.jpeg',
                        'category' => 'Non-Coffee',
                        'page' => 'product3.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'yuri_matcha',
                        'name' => 'Yuri Matcha',
                        'description' => 'Premium matcha green tea with lily essence, tinged with flowery scent',
                        'price' => 15.90,
                        'member_price' => 13.90,
                        'image' => 'images/Yuri_Matcha.jpeg',
                        'category' => 'Non-Coffee',
                        'page' => 'product3.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'strawberry_matcha',
                        'name' => 'Strawberry Matcha',
                        'description' => 'Sweet strawberry-infused matcha green tea',
                        'price' => 15.90,
                        'member_price' => 13.90,
                        'image' => 'images/Strawberry_Matcha.jpeg',
                        'category' => 'Non-Coffee',
                        'page' => 'product3.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'yuzu_matcha',
                        'name' => 'Yuzu Matcha',
                        'description' => 'Citrusy yuzu-infused matcha green tea blend',
                        'price' => 15.90,
                        'member_price' => 13.90,
                        'image' => 'images/Yuzu_Matcha.jpeg',
                        'category' => 'Non-Coffee',
                        'page' => 'product3.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'houjicha',
                        'name' => 'Houjicha',
                        'description' => 'Roasted Japanese green tea with rich flavor',
                        'price' => 15.90,
                        'member_price' => 13.90,
                        'image' => 'images/Houjicha.jpg',
                        'category' => 'Non-Coffee',
                        'page' => 'product3.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    
                    // Hot Beverages Products (product4.php)
                    array(
                        'id' => 'hot_americano',
                        'name' => 'Hot Americano',
                        'description' => 'Classic hot espresso diluted with hot water, which gives a smooth and mellow flavor',
                        'price' => 9.90,
                        'member_price' => 7.90,
                        'image' => 'images/Americano_Hot.jpeg',
                        'category' => 'Hot Beverages',
                        'page' => 'product4.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'hot_latte',
                        'name' => 'Hot Latte',
                        'description' => 'Hot espresso with steamed milk and light foam',
                        'price' => 11.90,
                        'member_price' => 9.90,
                        'image' => 'images/Latte_Hot.jpeg',
                        'category' => 'Hot Beverages',
                        'page' => 'product4.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'hot_butterscotch_latte',
                        'name' => 'Hot Butterscotch Latte',
                        'description' => 'Hot butterscotch-flavored espresso with steamed milk',
                        'price' => 12.90,
                        'member_price' => 10.90,
                        'image' => 'images/Butterscotch_Latte_Hot.jpeg',
                        'category' => 'Hot Beverages',
                        'page' => 'product4.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'hot_cappuccino',
                        'name' => 'Hot Cappuccino',
                        'description' => 'Hot espresso topped with steamed milk and thick foam',
                        'price' => 12.90,
                        'member_price' => 10.90,
                        'image' => 'images/Cappuccino_Hot.jpeg',
                        'category' => 'Hot Beverages',
                        'page' => 'product4.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'hot_chocolate',
                        'name' => 'Hot Chocolate',
                        'description' => 'Rich and creamy hot chocolate with velvety cocoa',
                        'price' => 14.90,
                        'member_price' => 12.90,
                        'image' => 'images/Chocolate_Hot.jpeg',
                        'category' => 'Hot Beverages',
                        'page' => 'product4.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'hot_yuri_matcha',
                        'name' => 'Hot Yuri Matcha',
                        'description' => 'Hot premium matcha green tea with lily essence',
                        'price' => 14.90,
                        'member_price' => 12.90,
                        'image' => 'images/Yuri_Matcha_Hot.jpeg',
                        'category' => 'Hot Beverages',
                        'page' => 'product4.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    ),
                    array(
                        'id' => 'hot_houjicha',
                        'name' => 'Hot Houjicha',
                        'description' => 'Hot roasted Japanese green tea with rich flavor',
                        'price' => 14.90,
                        'member_price' => 12.90,
                        'image' => 'images/Houjicha_Hot.jpeg',
                        'category' => 'Hot Beverages',
                        'page' => 'product4.php',
                        'milk_options' => ['Regular', 'Oat Milk', 'Soy Milk', 'Almond Milk']
                    )
                );
                
                // Filter products based on search criteria
                $filteredProducts = [];
                
                foreach ($allProducts as $product) {
                    // Case-insensitive keyword matching for name and description
                    $matchesKeyword = empty($keyword) || 
                        stripos($product['name'], $keyword) !== false || 
                        stripos($product['description'], $keyword) !== false;
                        
                    // Category filtering
                    $matchesCategory = empty($category) || $product['category'] == $category;
                    
                    // Price range filtering
                    $matchesPrice = true;
                    if (!empty($price_range)) {
                        list($min, $max) = explode('-', $price_range);
                        $matchesPrice = $product['price'] >= $min && $product['price'] <= $max;
                    }
                    
                    // Add to filtered results if all criteria match
                    if ($matchesKeyword && $matchesCategory && $matchesPrice) {
                        $filteredProducts[] = $product;
                    }
                }
                
                // Show search results count and criteria
                $resultCount = count($filteredProducts);
                ?>
                
                <div class="search-summary">
                    <h2>Search Results</h2>
                    <p>Found <?php echo $resultCount; ?> product(s) matching your criteria</p>
                    <?php if (!empty($keyword)) { ?>
                        <p class="search-term">Search term: "<?php echo htmlspecialchars($keyword); ?>"</p>
                    <?php } ?>
                    <?php if (!empty($category)) { ?>
                        <p class="search-filter">Category: <?php echo htmlspecialchars($category); ?></p>
                    <?php } ?>
                    <?php if (!empty($price_range)) { ?>
                        <p class="search-filter">Price Range: RM<?php echo str_replace('-', ' - RM', htmlspecialchars($price_range)); ?></p>
                    <?php } ?>
                </div>
                
                <!-- Display search results -->
                <div class="menu-items">
                    <?php 
                    if ($resultCount > 0) {
                        foreach ($filteredProducts as $product) {
                    ?>
                    <article class="menu-item">
                        <div class="item-image">
                            <a href="#lightbox-<?php echo $product['id']; ?>">
                                <figure>
                                    <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    <figcaption><?php echo htmlspecialchars($product['name']); ?></figcaption>
                                </figure>
                            </a>
                        </div>
                        <div class="item-details">
                            <h2><?php echo htmlspecialchars($product['name']); ?></h2>
                            <p class="description"><?php echo htmlspecialchars($product['description']); ?></p>
                            <p class="category-tag"><?php echo htmlspecialchars($product['category']); ?></p>
                            <div class="price">
                                <span class="member-price">MP: RM<?php echo number_format($product['member_price'], 2); ?></span>
                                <span class="normal-price">NP: RM<?php echo number_format($product['price'], 2); ?></span>
                            </div>
                            <form action="cart_handler.php" method="post">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product['id']); ?>">
                                <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product['name']); ?>">
                                <input type="hidden" name="product_price" value="<?php echo $product['price']; ?>">
                                <input type="hidden" name="product_image" value="<?php echo htmlspecialchars($product['image']); ?>">
                                
                                <div class="quantity-selector">
                                    <label for="quantity-<?php echo $product['id']; ?>">Quantity:</label>
                                    <input type="number" id="quantity-<?php echo $product['id']; ?>" name="quantity" value="1" min="1" max="10">
                                </div>
                                
                                <div class="quantity-selector">
                                    <label for="milk-<?php echo $product['id']; ?>">Milk Option:</label>
                                    <select id="milk-<?php echo $product['id']; ?>" name="milk_option">
                                        <?php foreach ($product['milk_options'] as $milk) { ?>
                                            <option value="<?php echo htmlspecialchars($milk); ?>"><?php echo htmlspecialchars($milk); ?><?php echo ($milk != 'Regular') ? ' (+RM2)' : ''; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                
                                <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                            </form>
                            
                            <!-- View on original page link -->
                            <a href="<?php echo $product['page']; ?>" class="view-original">View on Menu</a>
                        </div>
                    </article>
                    <?php
                        }
                    } else {
                    ?>
                    <div class="no-results">
                        <h3>No products found</h3>
                        <p>No products found matching your search criteria. Please try:</p>
                        <ul class="suggestions">
                            <li>Using different keywords</li>
                            <li>Checking your spelling</li>
                            <li>Using more general terms (e.g., "coffee", "tea", "chocolate")</li>
                            <li>Removing some filters</li>
                        </ul>
                        <a href="product1.php" class="browse-all-link">Browse All Products</a>
                    </div>
                    <?php } ?>
                </div>
                
                <!-- Lightboxes for Product Images -->
                <?php foreach ($filteredProducts as $product) { ?>
                <div id="lightbox-<?php echo $product['id']; ?>" class="lightbox">
                    <div class="lightbox-content">
                        <a href="#" class="lightbox-close">&times;</a>
                        <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?> - Detailed view">
                    </div>
                </div>
                <?php } ?>
                <!-- End Lightboxes -->
            </section>
        </div>
        
        <?php include 'includes/scroll_top.inc'; ?>
        </div>
    </main>

<?php
    // Include the footer
    include 'includes/footer.inc';
?> 