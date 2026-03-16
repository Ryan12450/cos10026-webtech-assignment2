<?php
    // Page-specific variables
    $pageTitle = 'Non-Coffee Beverages - Brew & Go. Coffee';
    $pageDescription = 'Non-Coffee Beverages Menu at Brew & Go. Coffee';
    $loadingText = 'Coffee First. Everything Else Later.';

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
                $bannerImage = "images/product3_home.jpg";
                $bannerTitle = "Non-Coffee Beverages";
                $bannerDescription = "Refreshing Alternatives for Non-Coffee Drinkers";
                $bannerAlt = "Non-Coffee Banner";
                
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
                        <li><a href="product3.php" class="active">Non-Coffee</a></li>
                        <li><a href="product4.php">Hot Beverages</a></li>
                    </ul>
                </nav>
                <!-- = End Menu Navigation Sidebar = -->
            </div>

            <!-- = Main Menu Content Area = -->
            <section class="menu-content">
                <h2 class="menu-title">Non-Coffee</h2>
                
                <!-- Menu Items Grid -->
                <div class="menu-items">
                    <!-- Chocolate -->
                    <div class="menu-item">
                        <div class="item-image">
                            <a href="#lightbox-chocolate">
                                <figure>
                                    <img src="images/Chocolate.jpeg" alt="Chocolate Drink">
                                    <figcaption>Chocolate Drink</figcaption>
                                </figure>
                            </a>
                        </div>
                        <div class="item-details">
                            <h2>Chocolate</h2>
                            <p class="description">Rich and creamy chocolate drink</p>
                            <div class="price">
                                <span class="member-price">MP: RM13.90</span>
                                <span class="normal-price">NP: RM15.90</span>
                            </div>
                            <form action="cart_handler.php" method="post">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="chocolate">
                                <input type="hidden" name="product_name" value="Chocolate">
                                <input type="hidden" name="product_price" value="15.90">
                                <input type="hidden" name="product_image" value="images/Chocolate.jpeg">
                                
                                <div class="quantity-selector">
                                    <label for="quantity-chocolate">Quantity:</label>
                                    <input type="number" id="quantity-chocolate" name="quantity" value="1" min="1" max="10">
                                </div>
                                
                                <div class="quantity-selector">
                                    <label for="milk-chocolate">Milk Option:</label>
                                    <select id="milk-chocolate" name="milk_option">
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
                    <!-- End Chocolate -->

                    <!-- Mint Chocolate -->
                    <div class="menu-item">
                        <div class="item-image">
                            <a href="#lightbox-mint-chocolate">
                                <figure>
                                    <img src="images/Mint_Chocolate.jpeg" alt="Mint Chocolate">
                                    <figcaption>Mint Chocolate</figcaption>
                                </figure>
                            </a>
                        </div>
                        <div class="item-details">
                            <h2>Mint Chocolate</h2>
                            <p class="description">Refreshing mint-infused chocolate drink</p>
                            <div class="price">
                                <span class="member-price">MP: RM13.90</span>
                                <span class="normal-price">NP: RM15.90</span>
                            </div>
                            <form action="cart_handler.php" method="post">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="mint_chocolate">
                                <input type="hidden" name="product_name" value="Mint Chocolate">
                                <input type="hidden" name="product_price" value="15.90">
                                <input type="hidden" name="product_image" value="images/Mint_Chocolate.jpeg">
                                
                                <div class="quantity-selector">
                                    <label for="quantity-mint-chocolate">Quantity:</label>
                                    <input type="number" id="quantity-mint-chocolate" name="quantity" value="1" min="1" max="10">
                                </div>
                                
                                <div class="quantity-selector">
                                    <label for="milk-mint-chocolate">Milk Option:</label>
                                    <select id="milk-mint-chocolate" name="milk_option">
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
                    <!-- End Mint Chocolate -->

                    <!-- Orange Chocolate -->
                    <div class="menu-item">
                        <div class="item-image">
                            <a href="#lightbox-orange-chocolate">
                                <figure>
                                    <img src="images/Orange_Chocolate.jpeg" alt="Orange Chocolate">
                                    <figcaption>Orange Chocolate</figcaption>
                                </figure>
                            </a>
                        </div>
                        <div class="item-details">
                            <h2>Orange Chocolate</h2>
                            <p class="description">Citrusy orange-flavored chocolate drink</p>
                            <div class="price">
                                <span class="member-price">MP: RM13.90</span>
                                <span class="normal-price">NP: RM15.90</span>
                            </div>
                            <form action="cart_handler.php" method="post">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="orange_chocolate">
                                <input type="hidden" name="product_name" value="Orange Chocolate">
                                <input type="hidden" name="product_price" value="15.90">
                                <input type="hidden" name="product_image" value="images/Orange_Chocolate.jpeg">
                                
                                <div class="quantity-selector">
                                    <label for="quantity-orange-chocolate">Quantity:</label>
                                    <input type="number" id="quantity-orange-chocolate" name="quantity" value="1" min="1" max="10">
                                </div>
                                
                                <div class="quantity-selector">
                                    <label for="milk-orange-chocolate">Milk Option:</label>
                                    <select id="milk-orange-chocolate" name="milk_option">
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
                    <!-- End Orange Chocolate -->

                    <!-- Yuzu Soda -->
                    <div class="menu-item">
                        <div class="item-image">
                            <a href="#lightbox-yuzu-soda">
                                <figure>
                                    <img src="images/Yuzu_Soda.jpeg" alt="Yuzu Soda">
                                    <figcaption>Yuzu Soda</figcaption>
                                </figure>
                            </a>
                        </div>
                        <div class="item-details">
                            <h2>Yuzu Soda</h2>
                            <p class="description">Sparkling yuzu citrus refreshment</p>
                            <div class="price">
                                <span class="member-price">MP: RM13.90</span>
                                <span class="normal-price">NP: RM15.90</span>
                            </div>
                            <form action="cart_handler.php" method="post">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="yuzu_soda">
                                <input type="hidden" name="product_name" value="Yuzu Soda">
                                <input type="hidden" name="product_price" value="15.90">
                                <input type="hidden" name="product_image" value="images/Yuzu_Soda.jpeg">
                                
                                <div class="quantity-selector">
                                    <label for="quantity-yuzu-soda">Quantity:</label>
                                    <input type="number" id="quantity-yuzu-soda" name="quantity" value="1" min="1" max="10">
                                </div>
                                
                                <div class="quantity-selector">
                                    <label for="milk-yuzu-soda">Milk Option:</label>
                                    <select id="milk-yuzu-soda" name="milk_option">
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
                    <!-- End Yuzu Soda -->

                    <!-- Strawberry Soda -->
                    <div class="menu-item">
                        <div class="item-image">
                            <a href="#lightbox-strawberry-soda">
                                <figure>
                                    <img src="images/Strawberry_Soda.jpeg" alt="Strawberry Soda">
                                    <figcaption>Strawberry Soda</figcaption>
                                </figure>
                            </a>
                        </div>
                        <div class="item-details">
                            <h2>Strawberry Soda</h2>
                            <p class="description">Sweet and bubbly soda with fresh strawberry flavor</p>
                            <div class="price">
                                <span class="member-price">MP: RM13.90</span>
                                <span class="normal-price">NP: RM15.90</span>
                            </div>
                            <form action="cart_handler.php" method="post">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="strawberry_soda">
                                <input type="hidden" name="product_name" value="Strawberry Soda">
                                <input type="hidden" name="product_price" value="15.90">
                                <input type="hidden" name="product_image" value="images/Strawberry_Soda.jpeg">
                                
                                <div class="quantity-selector">
                                    <label for="quantity-strawberry-soda">Quantity:</label>
                                    <input type="number" id="quantity-strawberry-soda" name="quantity" value="1" min="1" max="10">
                                </div>
                                
                                <div class="quantity-selector">
                                    <label for="milk-strawberry-soda">Milk Option:</label>
                                    <select id="milk-strawberry-soda" name="milk_option">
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
                    <!-- End Strawberry Soda -->

                    <!-- Yuzu Cheese -->
                    <div class="menu-item">
                        <div class="item-image">
                            <a href="#lightbox-yuzu-cheese">
                                <figure>
                                    <img src="images/Yuzu_Cheese.jpeg" alt="Yuzu Cheese">
                                    <figcaption>Yuzu Cheese</figcaption>
                                </figure>
                            </a>
                        </div>
                        <div class="item-details">
                            <h2>Yuzu Cheese</h2>
                            <p class="description">Refreshing yuzu topped with creamy cheese foam</p>
                            <div class="price">
                                <span class="member-price">MP: RM14.90</span>
                                <span class="normal-price">NP: RM16.90</span>
                            </div>
                            <form action="cart_handler.php" method="post">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="yuzu_cheese">
                                <input type="hidden" name="product_name" value="Yuzu Cheese">
                                <input type="hidden" name="product_price" value="16.90">
                                <input type="hidden" name="product_image" value="images/Yuzu_Cheese.jpeg">
                                
                                <div class="quantity-selector">
                                    <label for="quantity-yuzu-cheese">Quantity:</label>
                                    <input type="number" id="quantity-yuzu-cheese" name="quantity" value="1" min="1" max="10">
                                </div>
                                
                                <div class="quantity-selector">
                                    <label for="milk-yuzu-cheese">Milk Option:</label>
                                    <select id="milk-yuzu-cheese" name="milk_option">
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
                    <!-- End Yuzu Cheese -->

                    <!-- Green Tea Cheese -->
                    <div class="menu-item">
                        <div class="item-image">
                            <a href="#lightbox-green-tea-cheese">
                                <figure>
                                    <img src="images/Green_Tea_Cheese.jpeg" alt="Green Tea Cheese">
                                    <figcaption>Green Tea Cheese</figcaption>
                                </figure>
                            </a>
                        </div>
                        <div class="item-details">
                            <h2>Green Tea Cheese</h2>
                            <p class="description">Classic green tea topped with farm fresh cheese foam</p>
                            <div class="price">
                                <span class="member-price">MP: RM14.90</span>
                                <span class="normal-price">NP: RM16.90</span>
                            </div>
                            <form action="cart_handler.php" method="post">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="green_tea_cheese">
                                <input type="hidden" name="product_name" value="Green Tea Cheese">
                                <input type="hidden" name="product_price" value="16.90">
                                <input type="hidden" name="product_image" value="images/Green_Tea_Cheese.jpeg">
                                
                                <div class="quantity-selector">
                                    <label for="quantity-green-tea-cheese">Quantity:</label>
                                    <input type="number" id="quantity-green-tea-cheese" name="quantity" value="1" min="1" max="10">
                                </div>
                                
                                <div class="quantity-selector">
                                    <label for="milk-green-tea-cheese">Milk Option:</label>
                                    <select id="milk-green-tea-cheese" name="milk_option">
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
                    <!-- End Green Tea Cheese -->

                    <!-- Yuri Matcha -->
                    <div class="menu-item">
                        <div class="item-image">
                            <a href="#lightbox-yuri-matcha">
                                <figure>
                                    <img src="images/Yuri_Matcha.jpeg" alt="Yuri Matcha">
                                    <figcaption>Yuri Matcha</figcaption>
                                </figure>
                            </a>
                        </div>
                        <div class="item-details">
                            <h2>Yuri Matcha</h2>
                            <p class="description">Premium matcha green tea with lily essence, tinged with flowery scent</p>
                            <div class="price">
                                <span class="member-price">MP: RM13.90</span>
                                <span class="normal-price">NP: RM15.90</span>
                            </div>
                            <form action="cart_handler.php" method="post">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="yuri_matcha">
                                <input type="hidden" name="product_name" value="Yuri Matcha">
                                <input type="hidden" name="product_price" value="15.90">
                                <input type="hidden" name="product_image" value="images/Yuri_Matcha.jpeg">
                                
                                <div class="quantity-selector">
                                    <label for="quantity-yuri-matcha">Quantity:</label>
                                    <input type="number" id="quantity-yuri-matcha" name="quantity" value="1" min="1" max="10">
                                </div>
                                
                                <div class="quantity-selector">
                                    <label for="milk-yuri-matcha">Milk Option:</label>
                                    <select id="milk-yuri-matcha" name="milk_option">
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
                    <!-- End Yuri Matcha -->

                    <!-- Strawberry Matcha -->
                    <div class="menu-item">
                        <div class="item-image">
                            <a href="#lightbox-strawberry-matcha">
                                <figure>
                                    <img src="images/Strawberry_Matcha.jpeg" alt="Strawberry Matcha">
                                    <figcaption>Strawberry Matcha</figcaption>
                                </figure>
                            </a>
                        </div>
                        <div class="item-details">
                            <h2>Strawberry Matcha</h2>
                            <p class="description">Sweet strawberry-infused matcha green tea</p>
                            <div class="price">
                                <span class="member-price">MP: RM13.90</span>
                                <span class="normal-price">NP: RM15.90</span>
                            </div>
                            <form action="cart_handler.php" method="post">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="strawberry_matcha">
                                <input type="hidden" name="product_name" value="Strawberry Matcha">
                                <input type="hidden" name="product_price" value="15.90">
                                <input type="hidden" name="product_image" value="images/Strawberry_Matcha.jpeg">
                                
                                <div class="quantity-selector">
                                    <label for="quantity-strawberry-matcha">Quantity:</label>
                                    <input type="number" id="quantity-strawberry-matcha" name="quantity" value="1" min="1" max="10">
                                </div>
                                
                                <div class="quantity-selector">
                                    <label for="milk-strawberry-matcha">Milk Option:</label>
                                    <select id="milk-strawberry-matcha" name="milk_option">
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
                    <!-- End Strawberry Matcha -->

                    <!-- Yuzu Matcha -->
                    <div class="menu-item">
                        <div class="item-image">
                            <a href="#lightbox-yuzu-matcha">
                                <figure>
                                    <img src="images/Yuzu_Matcha.jpeg" alt="Yuzu Matcha">
                                    <figcaption>Yuzu Matcha</figcaption>
                                </figure>
                            </a>
                        </div>
                        <div class="item-details">
                            <h2>Yuzu Matcha</h2>
                            <p class="description">Citrusy yuzu-infused matcha green tea blend</p>
                            <div class="price">
                                <span class="member-price">MP: RM13.90</span>
                                <span class="normal-price">NP: RM15.90</span>
                            </div>
                            <form action="cart_handler.php" method="post">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="yuzu_matcha">
                                <input type="hidden" name="product_name" value="Yuzu Matcha">
                                <input type="hidden" name="product_price" value="15.90">
                                <input type="hidden" name="product_image" value="images/Yuzu_Matcha.jpeg">
                                
                                <div class="quantity-selector">
                                    <label for="quantity-yuzu-matcha">Quantity:</label>
                                    <input type="number" id="quantity-yuzu-matcha" name="quantity" value="1" min="1" max="10">
                                </div>
                                
                                <div class="quantity-selector">
                                    <label for="milk-yuzu-matcha">Milk Option:</label>
                                    <select id="milk-yuzu-matcha" name="milk_option">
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
                    <!-- End Yuzu Matcha -->

                    <!-- Houjicha -->
                    <div class="menu-item">
                        <div class="item-image">
                            <a href="#lightbox-houjicha">
                                <figure>
                                    <img src="images/Houjicha.jpg" alt="Houjicha">
                                    <figcaption>Houjicha</figcaption>
                                </figure>
                            </a>
                        </div>
                        <div class="item-details">
                            <h2>Houjicha</h2>
                            <p class="description">Roasted Japanese green tea with rich flavor</p>
                            <div class="price">
                                <span class="member-price">MP: RM13.90</span>
                                <span class="normal-price">NP: RM15.90</span>
                            </div>
                            <form action="cart_handler.php" method="post">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="houjicha">
                                <input type="hidden" name="product_name" value="Houjicha">
                                <input type="hidden" name="product_price" value="15.90">
                                <input type="hidden" name="product_image" value="images/Houjicha.jpg">
                                
                                <div class="quantity-selector">
                                    <label for="quantity-houjicha">Quantity:</label>
                                    <input type="number" id="quantity-houjicha" name="quantity" value="1" min="1" max="10">
                                </div>
                                
                                <div class="quantity-selector">
                                    <label for="milk-houjicha">Milk Option:</label>
                                    <select id="milk-houjicha" name="milk_option">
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
                    <!-- End Houjicha -->

                    <!-- Coming soon -->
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
                            <p class="description">Coming soon: Upcoming exciting treat!</p>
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
    // Chocolate Lightbox
    $lightbox_id = "lightbox-chocolate";
    $image_src = "images/Chocolate.jpeg";
    $alt_text = "Chocolate Drink";
    include 'includes/lightbox.inc';
    
    // Mint Chocolate Lightbox
    $lightbox_id = "lightbox-mint-chocolate";
    $image_src = "images/Mint_Chocolate.jpeg";
    $alt_text = "Mint Chocolate";
    include 'includes/lightbox.inc';
    
    // Orange Chocolate Lightbox
    $lightbox_id = "lightbox-orange-chocolate";
    $image_src = "images/Orange_Chocolate.jpeg";
    $alt_text = "Orange Chocolate";
    include 'includes/lightbox.inc';
    
    // Yuzu Soda Lightbox
    $lightbox_id = "lightbox-yuzu-soda";
    $image_src = "images/Yuzu_Soda.jpeg";
    $alt_text = "Yuzu Soda";
    include 'includes/lightbox.inc';
    
    // Strawberry Soda Lightbox
    $lightbox_id = "lightbox-strawberry-soda";
    $image_src = "images/Strawberry_Soda.jpeg";
    $alt_text = "Strawberry Soda";
    include 'includes/lightbox.inc';
    
    // Yuzu Cheese Lightbox
    $lightbox_id = "lightbox-yuzu-cheese";
    $image_src = "images/Yuzu_Cheese.jpeg";
    $alt_text = "Yuzu Cheese";
    include 'includes/lightbox.inc';
    
    // Green Tea Cheese Lightbox
    $lightbox_id = "lightbox-green-tea-cheese";
    $image_src = "images/Green_Tea_Cheese.jpeg";
    $alt_text = "Green Tea Cheese";
    include 'includes/lightbox.inc';
    
    // Yuri Matcha Lightbox
    $lightbox_id = "lightbox-yuri-matcha";
    $image_src = "images/Yuri_Matcha.jpeg";
    $alt_text = "Yuri Matcha";
    include 'includes/lightbox.inc';
    
    // Strawberry Matcha Lightbox
    $lightbox_id = "lightbox-strawberry-matcha";
    $image_src = "images/Strawberry_Matcha.jpeg";
    $alt_text = "Strawberry Matcha";
    include 'includes/lightbox.inc';
    
    // Yuzu Matcha Lightbox
    $lightbox_id = "lightbox-yuzu-matcha";
    $image_src = "images/Yuzu_Matcha.jpeg";
    $alt_text = "Yuzu Matcha";
    include 'includes/lightbox.inc';
    
    // Houjicha Lightbox
    $lightbox_id = "lightbox-houjicha";
    $image_src = "images/Houjicha.jpg";
    $alt_text = "Houjicha";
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