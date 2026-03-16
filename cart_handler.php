<?php
session_start();

// Initialize the cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    switch ($action) {
        case 'add':
            // Get product details
            $product_id = $_POST['product_id'] ?? '';
            $product_name = $_POST['product_name'] ?? '';
            $product_price = $_POST['product_price'] ?? 0;
            $product_image = $_POST['product_image'] ?? '';
            $quantity = intval($_POST['quantity'] ?? 1);
            $milk_option = $_POST['milk_option'] ?? 'Regular';

            // Calculate price with milk option
            $additional_cost = 0;
            if ($milk_option === 'Oat Milk' || $milk_option === 'Soy Milk' || $milk_option === 'Almond Milk') {
                $additional_cost = 2;
            }
            
            $total_price = $product_price + $additional_cost;

            // Create a unique key for the cart item (product_id + milk_option)
            $cart_item_key = $product_id . '_' . $milk_option;

            // Check if the item already exists in the cart
            if (isset($_SESSION['cart'][$cart_item_key])) {
                // Update quantity if it exists
                $_SESSION['cart'][$cart_item_key]['quantity'] += $quantity;
            } else {
                // Add new item to the cart
                $_SESSION['cart'][$cart_item_key] = [
                    'product_id' => $product_id,
                    'name' => $product_name,
                    'price' => $total_price,
                    'image' => $product_image,
                    'quantity' => $quantity,
                    'milk_option' => $milk_option
                ];
            }
            break;

        case 'update':
            $cart_item_key = $_POST['cart_item_key'] ?? '';
            $quantity = intval($_POST['quantity'] ?? 1);
            $quantity_action = $_POST['quantity_action'] ?? '';

            if (isset($_SESSION['cart'][$cart_item_key])) {
                if ($quantity_action === 'increase') {
                    if ($_SESSION['cart'][$cart_item_key]['quantity'] < 10) {
                        $_SESSION['cart'][$cart_item_key]['quantity']++;
                    }
                } else if ($quantity_action === 'decrease') {
                    if ($_SESSION['cart'][$cart_item_key]['quantity'] > 1) {
                        $_SESSION['cart'][$cart_item_key]['quantity']--;
                    }
                } else {
                    // Direct quantity update (if needed)
                    if ($quantity > 0) {
                        $_SESSION['cart'][$cart_item_key]['quantity'] = $quantity;
                    } else {
                        unset($_SESSION['cart'][$cart_item_key]);
                    }
                }
            }
            break;

        case 'remove':
            $cart_item_key = $_POST['cart_item_key'] ?? '';
            if (isset($_SESSION['cart'][$cart_item_key])) {
                unset($_SESSION['cart'][$cart_item_key]);
            }
            break;

        case 'clear':
            $_SESSION['cart'] = [];
            break;
    }
}

// Redirect back to the referring page
$redirect_url = $_SERVER['HTTP_REFERER'] ?? 'cart.php';
header("Location: $redirect_url");
exit; 