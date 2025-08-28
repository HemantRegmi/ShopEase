<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

// Check if user is logged in for all cart operations
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to manage your cart']);
    exit();
}

$action = $_POST['action'] ?? '';
$response = ['success' => false, 'message' => 'Invalid action'];

switch ($action) {
    case 'add':
        $product_id = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);
        
        if ($product_id > 0 && $quantity > 0) {
            // Check if product exists and is in stock
            $product = getProductById($conn, $product_id);
            
            if ($product && $product['stock_quantity'] >= $quantity) {
                addToCart($product_id, $quantity);
                $cart_items = getCartItems($conn);
                $cart_total = getCartTotal($conn);
                
                $response = [
                    'success' => true,
                    'message' => 'Product added to cart successfully!',
                    'cart_count' => count($cart_items),
                    'cart_total' => $cart_total
                ];
            } else {
                $response = [
                    'success' => false,
                    'message' => 'Product not available or insufficient stock'
                ];
            }
        } else {
            $response = [
                'success' => false,
                'message' => 'Invalid product or quantity'
            ];
        }
        break;
        
    case 'update':
        $product_id = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 0);
        
        if ($product_id > 0) {
            updateCartQuantity($product_id, $quantity);
            $cart_items = getCartItems($conn);
            $cart_total = getCartTotal($conn);
            
            $response = [
                'success' => true,
                'message' => 'Cart updated successfully!',
                'cart_count' => count($cart_items),
                'cart_total' => $cart_total
            ];
        } else {
            $response = [
                'success' => false,
                'message' => 'Invalid product ID'
            ];
        }
        break;
        
    case 'remove':
        $product_id = (int)($_POST['product_id'] ?? 0);
        
        if ($product_id > 0) {
            removeFromCart($product_id);
            $cart_items = getCartItems($conn);
            $cart_total = getCartTotal($conn);
            
            $response = [
                'success' => true,
                'message' => 'Product removed from cart successfully!',
                'cart_count' => count($cart_items),
                'cart_total' => $cart_total
            ];
        } else {
            $response = [
                'success' => false,
                'message' => 'Invalid product ID'
            ];
        }
        break;
        
    case 'clear':
        unset($_SESSION['cart']);
        
        $response = [
            'success' => true,
            'message' => 'Cart cleared successfully!',
            'cart_count' => 0,
            'cart_total' => 0
        ];
        break;
        
    case 'get':
        $cart_items = getCartItems($conn);
        $cart_total = getCartTotal($conn);
        
        $response = [
            'success' => true,
            'cart_items' => $cart_items,
            'cart_count' => count($cart_items),
            'cart_total' => $cart_total
        ];
        break;
        
    default:
        $response = [
            'success' => false,
            'message' => 'Invalid action'
        ];
        break;
}

echo json_encode($response);
?>
