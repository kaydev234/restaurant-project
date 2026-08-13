<?php
// header('Content-Type: application/json');

if (isset($_GET['query'])) {
    $searchTerm = $_GET['query'];
    
    // Database connection
    $pdo = new PDO("mysql:host=localhost;dbname=restaurant", "username", "password");
    
    // Search query
    $stmt = $pdo->prepare("
        SELECT * FROM menu_items 
        WHERE name LIKE :query 
        OR description LIKE :query 
        OR category LIKE :query
        OR tags LIKE :query
        ORDER BY category, name
    ");
    
    $stmt->execute(['query' => '%' . $searchTerm . '%']);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($results);
}
?>