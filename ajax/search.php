<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

$query = $_GET['q'] ?? '';
$response = ['suggestions' => []];

if (strlen($query) >= 2) {
    // Search for products
    $stmt = $conn->prepare("SELECT id, name, category_id FROM products 
                           WHERE (name LIKE ? OR description LIKE ?) 
                           AND status = 'active' 
                           ORDER BY name 
                           LIMIT 10");
    $search_term = "%$query%";
    $stmt->execute([$search_term, $search_term]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Search for categories
    $stmt = $conn->prepare("SELECT id, name FROM categories 
                           WHERE name LIKE ? 
                           ORDER BY name 
                           LIMIT 5");
    $stmt->execute([$search_term]);
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Combine and format suggestions
    $suggestions = [];
    
    // Add product suggestions
    foreach ($products as $product) {
        $suggestions[] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'type' => 'product',
            'url' => 'product.php?id=' . $product['id']
        ];
    }
    
    // Add category suggestions
    foreach ($categories as $category) {
        $suggestions[] = [
            'id' => $category['id'],
            'name' => $category['name'] . ' (Category)',
            'type' => 'category',
            'url' => 'products.php?category=' . $category['id']
        ];
    }
    
    // Limit total suggestions
    $suggestions = array_slice($suggestions, 0, 10);
    
    $response['suggestions'] = $suggestions;
}

echo json_encode($response);
?>
