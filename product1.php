<?php
    // Page-specific variables
    $pageTitle = 'Basic Brew - Brew & Go. Coffee';
    $pageDescription = 'Basic Brew Coffee Menu at Brew & Go. Coffee';
    $loadingText = 'Wake Up and Smell the Greatness.';
    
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
            $bannerTitle = "Basic Brew";
            $bannerDescription = "Enjoy Our Signature Perfectly Crafted Coffees";
            $bannerAlt = "Coffee Enquiry Banner";
            
            // Include the banner
            include 'includes/banner.inc';
        ?>
        <!-- == Menu Page Layout == -->
        <div class="menu-page">
            <!-- = Menu Navigation Sidebar = -->
            <nav class="menu-nav">
                <ul>
                    <li><a href="product1.php" class="active">Basic Brew</a></li>
                    <li><a href="product2.php">Artisan Brew</a></li>
                    <li><a href="product3.php">Non-Coffee</a></li>
                    <li><a href="product4.php">Hot Beverages</a></li>
                </ul>
            </nav>
            <!-- = End Menu Navigation Sidebar = -->
        </div>

        <!-- = Main Menu Content Area = -->
        <section class="menu-content">
            <h2 class="menu-title">Basic Brew</h2>
            
            <!-- Menu Items Grid -->
            <div class="menu-items">
                <!-- Americano -->
                <article class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-americano">
                            <figure>
                                <img src="images/Americano.jpeg" alt="Americano Coffee">
                                <figcaption>Americano Coffee</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Americano</h2>
                        <p class="description">A classic espresso shot diluted with hot water</p>
                        <div class="price">
                            <span class="member-price">MP: RM8.90</span>
                            <span class="normal-price">NP: RM10.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="americano">
                            <input type="hidden" name="product_name" value="Americano">
                            <input type="hidden" name="product_price" value="10.90">
                            <input type="hidden" name="product_image" value="images/Americano.jpeg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-americano">Quantity:</label>
                                <input type="number" id="quantity-americano" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-americano">Milk Option:</label>
                                <select id="milk-americano" name="milk_option">
                                    <option value="Regular">Regular</option>
                                    <option value="Oat Milk">Oat Milk (+RM2)</option>
                                    <option value="Soy Milk">Soy Milk (+RM2)</option>
                                    <option value="Almond Milk">Almond Milk (+RM2)</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                        </form>
                    </div>
                </article>
                <!-- End Americano -->

                <!-- Latte -->
                <article class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-latte">
                            <figure>
                                <img src="images/Latte.jpeg" alt="Latte Coffee">
                                <figcaption>Latte Coffee</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Latte</h2>
                        <p class="description">High quality Espresso with steamed milk and light foam</p>
                        <div class="price">
                            <span class="member-price">MP: RM10.90</span>
                            <span class="normal-price">NP: RM12.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="latte">
                            <input type="hidden" name="product_name" value="Latte">
                            <input type="hidden" name="product_price" value="12.90">
                            <input type="hidden" name="product_image" value="images/Latte.jpeg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-latte">Quantity:</label>
                                <input type="number" id="quantity-latte" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-latte">Milk Option:</label>
                                <select id="milk-latte" name="milk_option">
                                    <option value="Regular">Regular</option>
                                    <option value="Oat Milk">Oat Milk (+RM2)</option>
                                    <option value="Soy Milk">Soy Milk (+RM2)</option>
                                    <option value="Almond Milk">Almond Milk (+RM2)</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                        </form>
                    </div>
                </article>
                <!-- End Latte -->

                <!-- Cappuccino -->
                <article class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-cappuccino">
                            <figure>
                                <img src="images/Cappuccino-ColdFoam.jpeg" alt="Cappuccino Coffee">
                                <figcaption>Cappuccino Coffee</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Cappuccino</h2>
                        <p class="description">Equal parts espresso, steamed milk, and milk foam</p>
                        <div class="price">
                            <span class="member-price">MP: RM11.90</span>
                            <span class="normal-price">NP: RM13.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="cappuccino">
                            <input type="hidden" name="product_name" value="Cappuccino">
                            <input type="hidden" name="product_price" value="13.90">
                            <input type="hidden" name="product_image" value="images/Cappuccino-ColdFoam.jpeg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-cappuccino">Quantity:</label>
                                <input type="number" id="quantity-cappuccino" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-cappuccino">Milk Option:</label>
                                <select id="milk-cappuccino" name="milk_option">
                                    <option value="Regular">Regular</option>
                                    <option value="Oat Milk">Oat Milk (+RM2)</option>
                                    <option value="Soy Milk">Soy Milk (+RM2)</option>
                                    <option value="Almond Milk">Almond Milk (+RM2)</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                        </form>
                    </div>
                </article>
                <!-- End Cappuccino -->

                <!-- Aerocano -->
                <article class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-aerocano">
                            <figure>
                                <img src="images/Aerocano.jpeg" alt="Aerocano Coffee">
                                <figcaption>Aerocano Coffee</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Aerocano</h2>
                        <p class="description">Aeropress brewed perfectly with espresso and hot water</p>
                        <div class="price">
                            <span class="member-price">MP: RM10.90</span>
                            <span class="normal-price">NP: RM12.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="aerocano">
                            <input type="hidden" name="product_name" value="Aerocano">
                            <input type="hidden" name="product_price" value="12.90">
                            <input type="hidden" name="product_image" value="images/Aerocano.jpeg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-aerocano">Quantity:</label>
                                <input type="number" id="quantity-aerocano" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-aerocano">Milk Option:</label>
                                <select id="milk-aerocano" name="milk_option">
                                    <option value="Regular">Regular</option>
                                    <option value="Oat Milk">Oat Milk (+RM2)</option>
                                    <option value="Soy Milk">Soy Milk (+RM2)</option>
                                    <option value="Almond Milk">Almond Milk (+RM2)</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                        </form>
                    </div>
                </article>
                <!-- End Aerocano -->

                <!-- Aero-latte -->
                <article class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-aerolatte">
                            <figure>
                                <img src="images/Aero-latte.jpg" alt="Aero-latte Coffee">
                                <figcaption>Aero-latte Coffee</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Aero-latte</h2>
                        <p class="description">Aeropress brewed espresso with steamed milk</p>
                        <div class="price">
                            <span class="member-price">MP: RM12.90</span>
                            <span class="normal-price">NP: RM14.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="aerolatte">
                            <input type="hidden" name="product_name" value="Aero-latte">
                            <input type="hidden" name="product_price" value="14.90">
                            <input type="hidden" name="product_image" value="images/Aero-latte.jpg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-aerolatte">Quantity:</label>
                                <input type="number" id="quantity-aerolatte" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-aerolatte">Milk Option:</label>
                                <select id="milk-aerolatte" name="milk_option">
                                    <option value="Regular">Regular</option>
                                    <option value="Oat Milk">Oat Milk (+RM2)</option>
                                    <option value="Soy Milk">Soy Milk (+RM2)</option>
                                    <option value="Almond Milk">Almond Milk (+RM2)</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                        </form>
                    </div>
                </article>
                <!-- End Aero-latte -->

                <!-- Coming soon 1 -->
                <article class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-comingsoon">
                            <figure>
                                <img src="images/coming-soon.jpeg" alt="Coming Soon">
                                <figcaption>Coming Soon</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Coming Soon</h2>
                        <p class="description">Coming soon: A new way to savor your favorite flavors.</p>
                        <div class="price">
                            <span class="member-price">MP: ?</span>
                            <span class="normal-price">NP: ?</span>
                        </div>
                    </div>
                </article>
                <!-- End Coming soon 1 -->

                <!-- Coming soon 2 -->
                <article class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-comingsoon">
                            <figure>
                                <img src="images/coming-soon.jpeg" alt="Coming Soon">
                                <figcaption>Coming Soon</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Coming Soon</h2>
                        <p class="description">Coming soon: Something refreshing and delightful to enjoy.</p>
                        <div class="price">
                            <span class="member-price">MP: ?</span>
                            <span class="normal-price">NP: ?</span>
                        </div>
                    </div>
                </article>
                <!-- End Coming soon 2 -->

                <!-- Coming soon 3 -->
                <article class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-comingsoon">
                            <figure>
                                <img src="images/coming-soon.jpeg" alt="Coming Soon">
                                <figcaption>Coming Soon</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Coming Soon</h2>
                        <p class="description">Coming soon: A perfect blend of taste and enjoyment.</p>
                        <div class="price">
                            <span class="member-price">MP: ?</span>
                            <span class="normal-price">NP: ?</span>
                        </div>
                    </div>
                </article>
                <!-- End Coming soon 3 -->
            </div>
            <!-- End Menu Items Grid -->

            <!-- == Additional Information Section (Tabs) == -->
            <!-- Hidden radio buttons for tab control -->
            <input type="radio" name="info-tab" id="milk-options-tab" class="tab-control" checked>
            <input type="radio" name="info-tab" id="extra-shot-tab" class="tab-control">
            <input type="radio" name="info-tab" id="price-legend-tab" class="tab-control">
            <input type="radio" name="info-tab" id="currency-tab" class="tab-control">
            
            <!-- Container for Info Tabs and Quick Access -->
            <div class="info-layout-container">
                <!-- Left side: Tabbed Content -->
                <aside class="menu-aside menu-aside-grid">
                    <h3>Additional Information</h3>
                    
                    <div class="info-container">
                        <!-- Content grid -->
                        <div class="info-content">
                            <!-- Milk Options panel -->
                            <div class="info-panel milk-options-panel">
                                <h4>Milk Options</h4>
                                <div class="panel-content">
                                    <ol class="options-list">
                                        <li>Oat Milk (+RM2)</li>
                                        <li>Soy Milk (+RM2)</li>
                                        <li>Almond Milk (+RM2)</li>
                                    </ol>
                                </div>
                            </div>
                            
                            <!-- Extra Shot panel -->
                            <div class="info-panel extra-shot-panel">
                                <h4>Extra Shot</h4>
                                <div class="panel-content">
                                    <table class="price-table">
                                        <tr>
                                            <th>Addition</th>
                                            <th>Price</th>
                                        </tr>
                                        <tr>
                                            <td>Extra Espresso Shot</td>
                                            <td>RM2.00</td>
                                        </tr>
                                        <tr>
                                            <td>Extra Flavor Shot</td>
                                            <td>RM1.50</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            <!-- Price Legend panel -->
                            <div class="info-panel price-legend-panel">
                                <h4>Price Legend</h4>
                                <div class="panel-content">
                                    <table class="price-table">
                                        <tr>
                                            <th>Type</th>
                                            <th>Description</th>
                                        </tr>
                                        <tr>
                                            <td>MP</td>
                                            <td>Member Price</td>
                                        </tr>
                                        <tr>
                                            <td>NP</td>
                                            <td>Normal Price</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            <!-- Currency panel -->
                            <div class="info-panel currency-panel">
                                <h4>Currency</h4>
                                <div class="panel-content">
                                    <p>All prices are in Ringgit Malaysia (RM)</p>
                                    <dl id="ringgit-malaysia" class="currency-def-list">
                                        <dt>Currency Name</dt>
                                        <dd>Malaysian Ringgit - The official currency of Malaysia since 1967</dd>
                                        
                                        <dt>Exchange Policy</dt>
                                        <dd>All prices are fixed in Malaysian Ringgit. No foreign currency accepted.</dd>
                                        
                                        <dt>Payment Methods</dt>
                                        <dd>Cash, credit/debit cards, and e-wallets accepted at all our locations.</dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>
                <!-- End Left side: Tabbed Content -->
                
                <!-- Right side: Quick Access Navigation -->
                <?php include 'includes/quick_access_aside.inc'; ?>
                <!-- End Right side: Quick Access Navigation -->
            </div>
            <!-- == End Additional Information Section == -->
        </section>
        <!-- = End Main Menu Content Area = -->
        
        </div>
        
        <?php include 'includes/scroll_top.inc'; ?>
    </main>
    <!-- ==== End Main Content ==== -->

<!-- ==== Lightboxes for Product Images ==== -->
<?php
// Americano Lightbox
$lightbox_id = "lightbox-americano";
$image_src = "images/Americano.jpeg";
$alt_text = "Americano Coffee - Detailed view";
include 'includes/lightbox.inc';

// Latte Lightbox
$lightbox_id = "lightbox-latte";
$image_src = "images/Latte.jpeg";
$alt_text = "Latte Coffee - Detailed view";
include 'includes/lightbox.inc';

// Cappuccino Lightbox
$lightbox_id = "lightbox-cappuccino";
$image_src = "images/Cappuccino-ColdFoam.jpeg";
$alt_text = "Cappuccino Coffee - Detailed view";
include 'includes/lightbox.inc';

// Aerocano Lightbox
$lightbox_id = "lightbox-aerocano";
$image_src = "images/Aerocano.jpeg";
$alt_text = "Aerocano Coffee - Detailed view";
include 'includes/lightbox.inc';

// Aerolatte Lightbox
$lightbox_id = "lightbox-aerolatte";
$image_src = "images/Aero-latte.jpg";
$alt_text = "Aero-latte Coffee - Detailed view";
include 'includes/lightbox.inc';

// Coming Soon Lightbox
$lightbox_id = "lightbox-comingsoon";
$image_src = "images/coming-soon.jpeg";
$alt_text = "Coming Soon - Detailed view";
include 'includes/lightbox.inc';
?>
<!-- ==== End Lightboxes ==== -->

<?php
    // Include the footer
    include 'includes/footer.inc';
?>
