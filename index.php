<?php
require 'config/db.php';

$uri = $_SERVER['REQUEST_URI'];
$uri = strtok($uri, '?');
$uri = rtrim($uri, '/');

// Главная страница
if ($uri === '' || $uri === '/') {
    $page_title = 'LOVER FLOWER - Цветочный магазин в Красноярске';
    include 'templates/header.php';
    include 'templates/index.php';
    include 'templates/footer.php';
    exit;
}

// Категория: /category/rozy
if (preg_match('#^/category/([^/]+)$#', $uri, $matches)) {
    $slug = $matches[1];
    
    $stmt = $conn->prepare("SELECT * FROM categories WHERE slug = ? AND is_active = 1");
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $category = $stmt->get_result()->fetch_assoc();
    
    if (!$category) {
        echo "404 - Категория не найдена";
        exit;
    }
    
    $page_title = $category['name'];
    include 'templates/header.php';
    include 'templates/category.php';
    include 'templates/footer.php';
    exit;
}

// Товар: /product/buket-iz-101-rozy
if (preg_match('#^/product/([^/]+)$#', $uri, $matches)) {
    $slug = $matches[1];
    
    $stmt = $conn->prepare("SELECT p.*, c.name as category_name, c.slug as category_slug 
                            FROM products p 
                            LEFT JOIN categories c ON p.category_id = c.id 
                            WHERE p.slug = ?");
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    
    if (!$product) {
        echo "404 - Товар не найден";
        exit;
    }
    
    $page_title = $product['name'];
    include 'templates/header.php';
    include 'templates/product.php';
    include 'templates/footer.php';
    exit;
}

// Страница: /page/o-nas
if (preg_match('#^/page/([^/]+)$#', $uri, $matches)) {
    $slug = $matches[1];
    
    $stmt = $conn->prepare("SELECT * FROM pages WHERE slug = ?");
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $page = $stmt->get_result()->fetch_assoc();
    
    if (!$page) {
        echo "404 - Страница не найдена";
        exit;
    }
    
    $page_title = $page['title'];
// Для категории - переменная $category
include 'templates/category.php';

// Для товара - переменная $product  
include 'templates/product.php';

// Для страницы - переменная $page
include 'templates/page.php';
    exit;
}

echo "404 - Страница не найдена";
?>