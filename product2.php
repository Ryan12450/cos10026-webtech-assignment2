<?php
    // Page-specific variables
    $pageTitle = 'Artisan Brew - Brew & Go. Coffee';
    $pageDescription = 'Artisan Brew Coffee Menu at Brew & Go. Coffee';
    $loadingText = 'Espresso Yourself Daily!';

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
            $bannerImage = "images/product2_home.jpg";
            $bannerTitle = "Artisan Brew";
            $bannerDescription = "Discover Our Premium Artisanal Coffee Selection";
            $bannerAlt = "Coffee Enquiry Banner";
            
            // Include the banner
            include 'includes/banner.inc';
        ?>

        <!-- == Menu Page Layout == -->
        <div class="menu-page">
            <!-- = Menu Navigation Sidebar = -->
            <nav class="menu-nav">
                <ul>
                    <li><a href="product1.php">Basic Brew</a></li>
                    <li><a href="product2.php" class="active">Artisan Brew</a></li>
                    <li><a href="product3.php">Non-Coffee</a></li>
                    <li><a href="product4.php">Hot Beverages</a></li>
                </ul>
            </nav>
            <!-- = End Menu Navigation Sidebar = -->
        </div>

        <!-- = Main Menu Content Area = -->
        <section class="menu-content">
            <h2 class="menu-title">Artisan Brew</h2>
            
            <!-- Menu Items Grid -->
            <div class="menu-items">
                <!-- Butterscotch Latte -->
                <div class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-butterscotch-latte">
                            <figure>
                                <img src="images/Butterscotch_Latte.jpeg" alt="Butterscotch Latte">
                                <figcaption>Butterscotch Latte</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Butterscotch Latte</h2>
                        <p class="description">Rich espresso with butterscotch syrup and steamed milk</p>
                        <div class="price">
                            <span class="member-price">MP: RM11.90</span>
                            <span class="normal-price">NP: RM13.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="butterscotch_latte">
                            <input type="hidden" name="product_name" value="Butterscotch Latte">
                            <input type="hidden" name="product_price" value="13.90">
                            <input type="hidden" name="product_image" value="images/Butterscotch_Latte.jpeg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-butterscotch-latte">Quantity:</label>
                                <input type="number" id="quantity-butterscotch-latte" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-butterscotch-latte">Milk Option:</label>
                                <select id="milk-butterscotch-latte" name="milk_option">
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
                <!-- End Butterscotch Latte -->

                <!-- Butterscotch Creme -->
                <div class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-butterscotch-creme">
                            <figure>
                                <img src="images/Butterscotch_Creme.jpeg" alt="Butterscotch Creme">
                                <figcaption>Butterscotch Creme</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Butterscotch Creme</h2>
                        <p class="description">Creamy butterscotch blend topped with whipped cream</p>
                        <div class="price">
                            <span class="member-price">MP: RM14.90</span>
                            <span class="normal-price">NP: RM16.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="butterscotch_creme">
                            <input type="hidden" name="product_name" value="Butterscotch Creme">
                            <input type="hidden" name="product_price" value="16.90">
                            <input type="hidden" name="product_image" value="images/Butterscotch_Creme.jpeg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-butterscotch-creme">Quantity:</label>
                                <input type="number" id="quantity-butterscotch-creme" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-butterscotch-creme">Milk Option:</label>
                                <select id="milk-butterscotch-creme" name="milk_option">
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
                <!-- End Butterscotch Creme -->

                <!-- Mint Latte -->
                <div class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-mint-latte">
                            <figure>
                                <img src="images/Mint_Latte.jpg" alt="Mint Latte">
                                <figcaption>Mint Latte</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Mint Latte</h2>
                        <p class="description">Refreshing mint-infused espresso with steamed milk</p>
                        <div class="price">
                            <span class="member-price">MP: RM12.90</span>
                            <span class="normal-price">NP: RM14.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="mint_latte">
                            <input type="hidden" name="product_name" value="Mint Latte">
                            <input type="hidden" name="product_price" value="14.90">
                            <input type="hidden" name="product_image" value="images/Mint_Latte.jpg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-mint-latte">Quantity:</label>
                                <input type="number" id="quantity-mint-latte" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-mint-latte">Milk Option:</label>
                                <select id="milk-mint-latte" name="milk_option">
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
                <!-- End Mint Latte -->

                <!-- Vienna Latte -->
                <div class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-vienna-latte">
                            <figure>
                                <img src="images/Vienna_Latte.jpeg" alt="Vienna Latte">
                                <figcaption>Vienna Latte</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Vienna Latte</h2>
                        <p class="description">Classic Viennese style latte with whipped cream</p>
                        <div class="price">
                            <span class="member-price">MP: RM14.90</span>
                            <span class="normal-price">NP: RM16.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="vienna_latte">
                            <input type="hidden" name="product_name" value="Vienna Latte">
                            <input type="hidden" name="product_price" value="16.90">
                            <input type="hidden" name="product_image" value="images/Vienna_Latte.jpeg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-vienna-latte">Quantity:</label>
                                <input type="number" id="quantity-vienna-latte" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-vienna-latte">Milk Option:</label>
                                <select id="milk-vienna-latte" name="milk_option">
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
                <!-- End Vienna Latte -->

                <!-- Pistachio Latte -->
                <div class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-pistachio-latte">
                            <figure>
                                <img src="images/Pistachio_Latte.jpeg" alt="Pistachio Latte">
                                <figcaption>Pistachio Latte</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Pistachio Latte</h2>
                        <p class="description">Nutty pistachio-flavored espresso with steamed milk</p>
                        <div class="price">
                            <span class="member-price">MP: RM15.90</span>
                            <span class="normal-price">NP: RM17.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="pistachio_latte">
                            <input type="hidden" name="product_name" value="Pistachio Latte">
                            <input type="hidden" name="product_price" value="17.90">
                            <input type="hidden" name="product_image" value="images/Pistachio_Latte.jpeg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-pistachio-latte">Quantity:</label>
                                <input type="number" id="quantity-pistachio-latte" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-pistachio-latte">Milk Option:</label>
                                <select id="milk-pistachio-latte" name="milk_option">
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
                <!-- End Pistachio Latte -->

                <!-- Strawberry Latte -->
                <div class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-strawberry-latte">
                            <figure>
                                <img src="images/Strawberry_Latte.jpeg" alt="Strawberry Latte">
                                <figcaption>Strawberry Latte</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Strawberry Latte</h2>
                        <p class="description">Sweet strawberry-infused espresso with steamed milk</p>
                        <div class="price">
                            <span class="member-price">MP: RM13.90</span>
                            <span class="normal-price">NP: RM15.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="strawberry_latte">
                            <input type="hidden" name="product_name" value="Strawberry Latte">
                            <input type="hidden" name="product_price" value="15.90">
                            <input type="hidden" name="product_image" value="images/Strawberry_Latte.jpeg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-strawberry-latte">Quantity:</label>
                                <input type="number" id="quantity-strawberry-latte" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-strawberry-latte">Milk Option:</label>
                                <select id="milk-strawberry-latte" name="milk_option">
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
                <!-- End Strawberry Latte -->

                <!-- Mocha -->
                <div class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-mocha">
                            <figure>
                                <img src="images/Mocha.jpeg" alt="Mocha">
                                <figcaption>Mocha</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Mocha</h2>
                        <p class="description">Mocha with chocolate syrup</p>
                        <div class="price">
                            <span class="member-price">MP: RM11.90</span>
                            <span class="normal-price">NP: RM13.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="mocha">
                            <input type="hidden" name="product_name" value="Mocha">
                            <input type="hidden" name="product_price" value="13.90">
                            <input type="hidden" name="product_image" value="images/Mocha.jpeg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-mocha">Quantity:</label>
                                <input type="number" id="quantity-mocha" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-mocha">Milk Option:</label>
                                <select id="milk-mocha" name="milk_option">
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
                <!-- End Mocha -->

                <!-- Mint Mocha -->
                <div class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-mint-mocha">
                            <figure>
                                <img src="images/Mint_Mocha.jpeg" alt="Mint Mocha">
                                <figcaption>Mint Mocha</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Mint Mocha</h2>
                        <p class="description">Refreshing mint chocolate mocha with espresso</p>
                        <div class="price">
                            <span class="member-price">MP: RM14.90</span>
                            <span class="normal-price">NP: RM16.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="mint_mocha">
                            <input type="hidden" name="product_name" value="Mint Mocha">
                            <input type="hidden" name="product_price" value="16.90">
                            <input type="hidden" name="product_image" value="images/Mint_Mocha.jpeg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-mint-mocha">Quantity:</label>
                                <input type="number" id="quantity-mint-mocha" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-mint-mocha">Milk Option:</label>
                                <select id="milk-mint-mocha" name="milk_option">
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
                <!-- End Mint Mocha -->

                <!-- Orange Mocha -->
                <div class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-orange-mocha">
                            <figure>
                                <img src="images/Orange_Mocha.jpeg" alt="Orange Mocha">
                                <figcaption>Orange Mocha</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Orange Mocha</h2>
                        <p class="description">Citrus-infused chocolate mocha with espresso</p>
                        <div class="price">
                            <span class="member-price">MP: RM14.90</span>
                            <span class="normal-price">NP: RM16.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="orange_mocha">
                            <input type="hidden" name="product_name" value="Orange Mocha">
                            <input type="hidden" name="product_price" value="16.90">
                            <input type="hidden" name="product_image" value="images/Orange_Mocha.jpeg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-orange-mocha">Quantity:</label>
                                <input type="number" id="quantity-orange-mocha" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-orange-mocha">Milk Option:</label>
                                <select id="milk-orange-mocha" name="milk_option">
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
                <!-- End Orange Mocha -->

                <!-- Yuzu Americano -->
                <div class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-yuzu-americano">
                            <figure>
                                <img src="images/Yuzu_Americano.jpeg" alt="Yuzu Americano">
                                <figcaption>Yuzu Americano</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Yuzu Americano</h2>
                        <p class="description">Refreshing yuzu-infused Americano</p>
                        <div class="price">
                            <span class="member-price">MP: RM12.90</span>
                            <span class="normal-price">NP: RM14.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="yuzu_americano">
                            <input type="hidden" name="product_name" value="Yuzu Americano">
                            <input type="hidden" name="product_price" value="14.90">
                            <input type="hidden" name="product_image" value="images/Yuzu_Americano.jpeg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-yuzu-americano">Quantity:</label>
                                <input type="number" id="quantity-yuzu-americano" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-yuzu-americano">Milk Option:</label>
                                <select id="milk-yuzu-americano" name="milk_option">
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
                <!-- End Yuzu Americano -->

                <!-- Cheese Americano -->
                <div class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-cheese-americano">
                            <figure>
                                <img src="images/Cheese_Americano.jpeg" alt="Cheese Americano">
                                <figcaption>Cheese Americano</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Cheese Americano</h2>
                        <p class="description">Unique cheese-topped Americano blend</p>
                        <div class="price">
                            <span class="member-price">MP: RM13.90</span>
                            <span class="normal-price">NP: RM15.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="cheese_americano">
                            <input type="hidden" name="product_name" value="Cheese Americano">
                            <input type="hidden" name="product_price" value="15.90">
                            <input type="hidden" name="product_image" value="images/Cheese_Americano.jpeg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-cheese-americano">Quantity:</label>
                                <input type="number" id="quantity-cheese-americano" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-cheese-americano">Milk Option:</label>
                                <select id="milk-cheese-americano" name="milk_option">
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
                <!-- End Cheese Americano -->

                <!-- Orange Americano -->
                <div class="menu-item">
                    <div class="item-image">
                        <a href="#lightbox-orange-americano">
                            <figure>
                                <img src="images/Orange_Americano.jpeg" alt="Orange Americano">
                                <figcaption>Orange Americano</figcaption>
                            </figure>
                        </a>
                    </div>
                    <div class="item-details">
                        <h2>Orange Americano</h2>
                        <p class="description">Americano with orange essence</p>
                        <div class="price">
                            <span class="member-price">MP: RM12.90</span>
                            <span class="normal-price">NP: RM14.90</span>
                        </div>
                        <form action="cart_handler.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="orange_americano">
                            <input type="hidden" name="product_name" value="Orange Americano">
                            <input type="hidden" name="product_price" value="14.90">
                            <input type="hidden" name="product_image" value="images/Orange_Americano.jpeg">
                            
                            <div class="quantity-selector">
                                <label for="quantity-orange-americano">Quantity:</label>
                                <input type="number" id="quantity-orange-americano" name="quantity" value="1" min="1" max="10">
                            </div>
                            
                            <div class="quantity-selector">
                                <label for="milk-orange-americano">Milk Option:</label>
                                <select id="milk-orange-americano" name="milk_option">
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
                <!-- End Orange Americano -->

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
// Butterscotch Latte Lightbox
$lightbox_id = "lightbox-butterscotch-latte";
$image_src = "images/Butterscotch_Latte.jpeg";
$alt_text = "Butterscotch Latte";
include 'includes/lightbox.inc';

// Butterscotch Creme Lightbox
$lightbox_id = "lightbox-butterscotch-creme";
$image_src = "images/Butterscotch_Creme.jpeg";
$alt_text = "Butterscotch Creme";
include 'includes/lightbox.inc';

// Mint Latte Lightbox
$lightbox_id = "lightbox-mint-latte";
$image_src = "images/Mint_Latte.jpg";
$alt_text = "Mint Latte";
include 'includes/lightbox.inc';

// Vienna Latte Lightbox
$lightbox_id = "lightbox-vienna-latte";
$image_src = "images/Vienna_Latte.jpeg";
$alt_text = "Vienna Latte";
include 'includes/lightbox.inc';

// Pistachio Latte Lightbox
$lightbox_id = "lightbox-pistachio-latte";
$image_src = "images/Pistachio_Latte.jpeg";
$alt_text = "Pistachio Latte";
include 'includes/lightbox.inc';

// Strawberry Latte Lightbox
$lightbox_id = "lightbox-strawberry-latte";
$image_src = "images/Strawberry_Latte.jpeg";
$alt_text = "Strawberry Latte";
include 'includes/lightbox.inc';

// Mocha Lightbox
$lightbox_id = "lightbox-mocha";
$image_src = "images/Mocha.jpeg";
$alt_text = "Mocha";
include 'includes/lightbox.inc';

// Mint Mocha Lightbox
$lightbox_id = "lightbox-mint-mocha";
$image_src = "images/Mint_Mocha.jpeg";
$alt_text = "Mint Mocha";
include 'includes/lightbox.inc';

// Orange Mocha Lightbox
$lightbox_id = "lightbox-orange-mocha";
$image_src = "images/Orange_Mocha.jpeg";
$alt_text = "Orange Mocha";
include 'includes/lightbox.inc';

// Yuzu Americano Lightbox
$lightbox_id = "lightbox-yuzu-americano";
$image_src = "images/Yuzu_Americano.jpeg";
$alt_text = "Yuzu Americano";
include 'includes/lightbox.inc';

// Cheese Americano Lightbox
$lightbox_id = "lightbox-cheese-americano";
$image_src = "images/Cheese_Americano.jpeg";
$alt_text = "Cheese Americano";
include 'includes/lightbox.inc';

// Orange Americano Lightbox
$lightbox_id = "lightbox-orange-americano";
$image_src = "images/Orange_Americano.jpeg";
$alt_text = "Orange Americano";
include 'includes/lightbox.inc';
?>
<!-- ==== End Lightboxes ==== -->

<?php
    // Include the scroll to top button
    include 'includes/scroll_top.inc';
    
    // Include the footer
    include 'includes/footer.inc';
?>