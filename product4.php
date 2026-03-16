<?php
    // Page-specific variables
    $pageTitle = 'Hot Beverages - Brew & Go. Coffee';
    $pageDescription = 'Hot Beverages Menu at Brew & Go. Coffee';
    $loadingText = 'Start Strong, Sip Stronger.';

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
            $bannerImage = "images/product4_home.jpg";
            $bannerTitle = "Hot Beverages";
            $bannerDescription = "Warm Up with Our Selection of Hot Drinks";
            $bannerAlt = "Hot Beverages Banner";
            
            // Include the banner
            include 'includes/banner.inc';
        ?>

        <!-- == Menu Page Layout == -->
        <div class="menu-page">
            <!-- = Menu Navigation Sidebar = -->
            <nav class="menu-nav">
                <ul>
                    <li><a href="product1.php">Basic Brew</a></li>
                    <li><a href="product2.php">Artisan Brew</a></li>
                    <li><a href="product3.php">Non-Coffee</a></li>
                    <li><a href="product4.php" class="active">Hot Beverages</a></li>
                </ul>
            </nav>
            <!-- = End Menu Navigation Sidebar = -->
        </div>

        <!-- = Main Menu Content Area = -->
        <section class="menu-content">
            <h2 class="menu-title">Hot Beverages</h2>
            
            <!-- Menu Items Grid -->
            <div class="menu-items">
                <!-- Hot Americano -->
                <div class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-americano-hot">
                            <figure>
                                <img src="images/Americano_Hot.jpeg" alt="Hot Americano">
                                <figcaption>Hot Americano</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Americano</h2>
                        <p class="description">Classic hot espresso diluted with hot water, which gives a smooth and mellow flavor</p>
                        <div class="price">
                            <span class="member-price">MP: RM7.90</span>
                            <span class="normal-price">NP: RM9.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="hot_americano">
                            <input type="hidden" name="product_name" value="Hot Americano">
                            <input type="hidden" name="product_price" value="9.90">
                            <input type="hidden" name="product_image" value="images/Americano_Hot.jpeg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-hot-americano">Quantity:</label>
                                <input type="number" id="quantity-hot-americano" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-hot-americano">Milk Option:</label>
                                <select id="milk-hot-americano" name="milk_option">
                                    <option value="Regular">Regular</option>
                                    <option value="Oat Milk">Oat Milk (+RM2)</option>
                                    <option value="Soy Milk">Soy Milk (+RM2)</option>
                                    <option value="Almond Milk">Almond Milk (+RM2)</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                        </form>
                    </div>
                </div>
                <!-- End Hot Americano -->

                <!-- Hot Latte -->
                <div class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-latte-hot">
                            <figure>
                                <img src="images/Latte_Hot.jpeg" alt="Hot Latte">
                                <figcaption>Hot Latte</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Latte</h2>
                        <p class="description">Hot espresso with steamed milk and light foam</p>
                        <div class="price">
                            <span class="member-price">MP: RM9.90</span>
                            <span class="normal-price">NP: RM11.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="hot_latte">
                            <input type="hidden" name="product_name" value="Hot Latte">
                            <input type="hidden" name="product_price" value="11.90">
                            <input type="hidden" name="product_image" value="images/Latte_Hot.jpeg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-hot-latte">Quantity:</label>
                                <input type="number" id="quantity-hot-latte" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-hot-latte">Milk Option:</label>
                                <select id="milk-hot-latte" name="milk_option">
                                    <option value="Regular">Regular</option>
                                    <option value="Oat Milk">Oat Milk (+RM2)</option>
                                    <option value="Soy Milk">Soy Milk (+RM2)</option>
                                    <option value="Almond Milk">Almond Milk (+RM2)</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                        </form>
                    </div>
                </div>
                <!-- End Hot Latte -->

                <!-- Hot Butterscotch Latte -->
                <div class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-butterscotch-latte-hot">
                            <figure>
                                <img src="images/Butterscotch_Latte_Hot.jpeg" alt="Hot Butterscotch Latte">
                                <figcaption>Hot Butterscotch Latte</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Butterscotch Latte</h2>
                        <p class="description">Hot butterscotch-flavored espresso with steamed milk</p>
                        <div class="price">
                            <span class="member-price">MP: RM10.90</span>
                            <span class="normal-price">NP: RM12.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="hot_butterscotch_latte">
                            <input type="hidden" name="product_name" value="Hot Butterscotch Latte">
                            <input type="hidden" name="product_price" value="12.90">
                            <input type="hidden" name="product_image" value="images/Butterscotch_Latte_Hot.jpeg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-hot-butterscotch-latte">Quantity:</label>
                                <input type="number" id="quantity-hot-butterscotch-latte" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-hot-butterscotch-latte">Milk Option:</label>
                                <select id="milk-hot-butterscotch-latte" name="milk_option">
                                    <option value="Regular">Regular</option>
                                    <option value="Oat Milk">Oat Milk (+RM2)</option>
                                    <option value="Soy Milk">Soy Milk (+RM2)</option>
                                    <option value="Almond Milk">Almond Milk (+RM2)</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                        </form>
                    </div>
                </div>
                <!-- End Hot Butterscotch Latte -->

                <!-- Hot Cappuccino -->
                <div class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-cappuccino-hot">
                            <figure>
                                <img src="images/Cappuccino_Hot.jpeg" alt="Hot Cappuccino">
                                <figcaption>Hot Cappuccino</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Cappuccino</h2>
                        <p class="description">Hot espresso topped with steamed milk and thick foam</p>
                        <div class="price">
                            <span class="member-price">MP: RM10.90</span>
                            <span class="normal-price">NP: RM12.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="hot_cappuccino">
                            <input type="hidden" name="product_name" value="Hot Cappuccino">
                            <input type="hidden" name="product_price" value="12.90">
                            <input type="hidden" name="product_image" value="images/Cappuccino_Hot.jpeg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-hot-cappuccino">Quantity:</label>
                                <input type="number" id="quantity-hot-cappuccino" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-hot-cappuccino">Milk Option:</label>
                                <select id="milk-hot-cappuccino" name="milk_option">
                                    <option value="Regular">Regular</option>
                                    <option value="Oat Milk">Oat Milk (+RM2)</option>
                                    <option value="Soy Milk">Soy Milk (+RM2)</option>
                                    <option value="Almond Milk">Almond Milk (+RM2)</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                        </form>
                    </div>
                </div>
                <!-- End Hot Cappuccino -->

                <!-- Hot Chocolate -->
                <div class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-chocolate-hot">
                            <figure>
                                <img src="images/Chocolate_Hot.jpeg" alt="Hot Chocolate">
                                <figcaption>Hot Chocolate</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Chocolate</h2>
                        <p class="description">Rich and creamy hot chocolate with velvety cocoa</p>
                        <div class="price">
                            <span class="member-price">MP: RM12.90</span>
                            <span class="normal-price">NP: RM14.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="hot_chocolate">
                            <input type="hidden" name="product_name" value="Hot Chocolate">
                            <input type="hidden" name="product_price" value="14.90">
                            <input type="hidden" name="product_image" value="images/Chocolate_Hot.jpeg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-hot-chocolate">Quantity:</label>
                                <input type="number" id="quantity-hot-chocolate" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-hot-chocolate">Milk Option:</label>
                                <select id="milk-hot-chocolate" name="milk_option">
                                    <option value="Regular">Regular</option>
                                    <option value="Oat Milk">Oat Milk (+RM2)</option>
                                    <option value="Soy Milk">Soy Milk (+RM2)</option>
                                    <option value="Almond Milk">Almond Milk (+RM2)</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                        </form>
                    </div>
                </div>
                <!-- End Hot Chocolate -->

                <!-- Yuri Matcha Hot -->
                <div class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-yuri-matcha-hot">
                            <figure>
                                <img src="images/Yuri_Matcha_Hot.jpeg" alt="Hot Yuri Matcha">
                                <figcaption>Hot Yuri Matcha</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Yuri Matcha</h2>
                        <p class="description">Hot premium matcha green tea with lily essence</p>
                        <div class="price">
                            <span class="member-price">MP: RM12.90</span>
                            <span class="normal-price">NP: RM14.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="hot_yuri_matcha">
                            <input type="hidden" name="product_name" value="Hot Yuri Matcha">
                            <input type="hidden" name="product_price" value="14.90">
                            <input type="hidden" name="product_image" value="images/Yuri_Matcha_Hot.jpeg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-hot-yuri-matcha">Quantity:</label>
                                <input type="number" id="quantity-hot-yuri-matcha" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-hot-yuri-matcha">Milk Option:</label>
                                <select id="milk-hot-yuri-matcha" name="milk_option">
                                    <option value="Regular">Regular</option>
                                    <option value="Oat Milk">Oat Milk (+RM2)</option>
                                    <option value="Soy Milk">Soy Milk (+RM2)</option>
                                    <option value="Almond Milk">Almond Milk (+RM2)</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                        </form>
                    </div>
                </div>
                <!-- End Hot Matcha -->

                <!-- Houjicha Hot -->
                <div class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-houjicha-hot">
                            <figure>
                                <img src="images/Houjicha_Hot.jpeg" alt="Hot Houjicha">
                                <figcaption>Hot Houjicha</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Houjicha</h2>
                        <p class="description">Hot roasted Japanese green tea with rich flavor</p>
                        <div class="price">
                            <span class="member-price">MP: RM12.90</span>
                            <span class="normal-price">NP: RM14.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="hot_houjicha">
                            <input type="hidden" name="product_name" value="Hot Houjicha">
                            <input type="hidden" name="product_price" value="14.90">
                            <input type="hidden" name="product_image" value="images/Houjicha_Hot.jpeg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-hot-houjicha">Quantity:</label>
                                <input type="number" id="quantity-hot-houjicha" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-hot-houjicha">Milk Option:</label>
                                <select id="milk-hot-houjicha" name="milk_option">
                                    <option value="Regular">Regular</option>
                                    <option value="Oat Milk">Oat Milk (+RM2)</option>
                                    <option value="Soy Milk">Soy Milk (+RM2)</option>
                                    <option value="Almond Milk">Almond Milk (+RM2)</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                        </form>
                    </div>
                </div>
                <!-- End Hot Houjicha -->

                <!-- Coming Soon -->
                <div class="menu-item">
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
                        <p class="description">Coming soon: A delicious experience worth waiting for.</p>
                        <div class="price">
                            <span class="member-price">MP: ?</span>
                            <span class="normal-price">NP: ?</span>
                        </div>
                    </div>
                </div>
                <!-- End Coming Soon -->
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
                                        <li>Regular Fresh Milk (Default)</li>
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
    <!-- == End Menu Page Layout == -->
</main>
<!-- ==== End Main Content ==== -->

<!-- ==== Lightboxes for Product Images ==== -->
<?php
// Americano Hot Lightbox
$lightbox_id = "lightbox-americano-hot";
$image_src = "images/Americano_Hot.jpeg";
$alt_text = "Hot Americano";
include 'includes/lightbox.inc';

// Latte Hot Lightbox
$lightbox_id = "lightbox-latte-hot";
$image_src = "images/Latte_Hot.jpeg";
$alt_text = "Hot Latte";
include 'includes/lightbox.inc';

// Butterscotch Latte Hot Lightbox
$lightbox_id = "lightbox-butterscotch-latte-hot";
$image_src = "images/Butterscotch_Latte_Hot.jpeg";
$alt_text = "Hot Butterscotch Latte";
include 'includes/lightbox.inc';

// Cappuccino Hot Lightbox
$lightbox_id = "lightbox-cappuccino-hot";
$image_src = "images/Cappuccino_Hot.jpeg";
$alt_text = "Hot Cappuccino";
include 'includes/lightbox.inc';

// Chocolate Hot Lightbox
$lightbox_id = "lightbox-chocolate-hot";
$image_src = "images/Chocolate_Hot.jpeg";
$alt_text = "Hot Chocolate";
include 'includes/lightbox.inc';

// Yuri Matcha Hot Lightbox
$lightbox_id = "lightbox-yuri-matcha-hot";
$image_src = "images/Yuri_Matcha_Hot.jpeg";
$alt_text = "Hot Yuri Matcha";
include 'includes/lightbox.inc';

// Houjicha Hot Lightbox
$lightbox_id = "lightbox-houjicha-hot";
$image_src = "images/Houjicha_Hot.jpeg";
$alt_text = "Hot Houjicha";
include 'includes/lightbox.inc';

// Coming Soon Lightbox
$lightbox_id = "lightbox-comingsoon";
$image_src = "images/coming-soon.jpeg";
$alt_text = "Coming Soon";
include 'includes/lightbox.inc';
?>
<!-- ==== End Lightboxes ==== -->

<?php
    // Include the scroll to top button
    include 'includes/scroll_top.inc';
    
    // Include the footer
    include 'includes/footer.inc';
?>