<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to manage your wishlist']);
    exit();
}

$action = $_POST['action'] ?? '';
$response = ['success' => false, 'message' => 'Invalid action'];

switch ($action) {
    case 'add':
        $product_id = (int)($_POST['product_id'] ?? 0);
        
        if ($product_id > 0) {
            // Check if product exists
            $product = getProductById($conn, $product_id);
            
            if ($product) {
                if (addToWishlist($conn, $_SESSION['user_id'], $product_id)) {
                    $wishlist_items = getWishlistItems($conn, $_SESSION['user_id']);
                    
                    $response = [
                        'success' => true,
                        'message' => 'Product added to wishlist successfully!',
                        'wishlist_count' => count($wishlist_items),
                        'in_wishlist' => true
                    ];
                } else {
                    $response = [
                        'success' => false,
                        'message' => 'Product is already in your wishlist'
                    ];
                }
            } else {
                $response = [
                    'success' => false,
                    'message' => 'Product not found'
                ];
            }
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
            if (removeFromWishlist($conn, $_SESSION['user_id'], $product_id)) {
                $wishlist_items = getWishlistItems($conn, $_SESSION['user_id']);
                
                $response = [
                    'success' => true,
                    'message' => 'Product removed from wishlist successfully!',
                    'wishlist_count' => count($wishlist_items),
                    'in_wishlist' => false
                ];
            } else {
                $response = [
                    'success' => false,
                    'message' => 'Product not found in wishlist'
                ];
            }
        } else {
            $response = [
                'success' => false,
                'message' => 'Invalid product ID'
            ];
        }
        break;
        
    case 'toggle':
        $product_id = (int)($_POST['product_id'] ?? 0);
        
        if ($product_id > 0) {
            // Check if product is already in wishlist
            $in_wishlist = isInWishlist($conn, $_SESSION['user_id'], $product_id);
            
            if ($in_wishlist) {
                // Remove from wishlist
                if (removeFromWishlist($conn, $_SESSION['user_id'], $product_id)) {
                    $wishlist_items = getWishlistItems($conn, $_SESSION['user_id']);
                    
                    $response = [
                        'success' => true,
                        'message' => 'Product removed from wishlist successfully!',
                        'wishlist_count' => count($wishlist_items),
                        'in_wishlist' => false
                    ];
                } else {
                    $response = [
                        'success' => false,
                        'message' => 'Error removing product from wishlist'
                    ];
                }
            } else {
                // Add to wishlist
                if (addToWishlist($conn, $_SESSION['user_id'], $product_id)) {
                    $wishlist_items = getWishlistItems($conn, $_SESSION['user_id']);
                    
                    $response = [
                        'success' => true,
                        'message' => 'Product added to wishlist successfully!',
                        'wishlist_count' => count($wishlist_items),
                        'in_wishlist' => true
                    ];
                } else {
                    $response = [
                        'success' => false,
                        'message' => 'Error adding product to wishlist'
                    ];
                }
            }
        } else {
            $response = [
                'success' => false,
                'message' => 'Invalid product ID'
            ];
        }
        break;
        
    case 'get':
        $wishlist_items = getWishlistItems($conn, $_SESSION['user_id']);
        
        $response = [
            'success' => true,
            'wishlist_items' => $wishlist_items,
            'wishlist_count' => count($wishlist_items)
        ];
        break;
        
    case 'check':
        $product_id = (int)($_POST['product_id'] ?? 0);
        
        if ($product_id > 0) {
            $in_wishlist = isInWishlist($conn, $_SESSION['user_id'], $product_id);
            
            $response = [
                'success' => true,
                'in_wishlist' => $in_wishlist
            ];
        } else {
            $response = [
                'success' => false,
                'message' => 'Invalid product ID'
            ];
        }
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
