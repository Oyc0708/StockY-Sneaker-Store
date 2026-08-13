<?php
declare(strict_types=1);
header('Content-Type: application/json');

require_once __DIR__ . '/../inc/connection.php';

$mysqli = db_connect();

// Read params
$offset = isset($_GET['offset']) ? max(0, (int)$_GET['offset']) : 0;
$limit  = isset($_GET['limit']) ? max(1, (int)$_GET['limit']) : 6;
$q      = isset($_GET['q']) ? trim($_GET['q']) : '';

try {
    if ($q !== '') {
        // Case-insensitive search by brand or name
        $stmt = $mysqli->prepare(
            "SELECT id, name, brand, slug, image, lowest_price, highest_price
             FROM products
             WHERE LOWER(name) LIKE CONCAT('%', LOWER(?), '%') 
                OR LOWER(brand) LIKE CONCAT('%', LOWER(?), '%')
             ORDER BY created_at DESC
             LIMIT ?, ?"
        );
        $stmt->bind_param("ssii", $q, $q, $offset, $limit);
    } else {
        // No search, just fetch normally
        $stmt = $mysqli->prepare(
            "SELECT id, name, brand, slug, image, lowest_price, highest_price
             FROM products
             ORDER BY created_at DESC
             LIMIT ?, ?"
        );
        $stmt->bind_param("ii", $offset, $limit);
    }

    $stmt->execute();
    $res = $stmt->get_result();

    $products = [];
    while ($row = $res->fetch_assoc()) {
        $products[] = $row;
    }

    $stmt->close();
    echo json_encode($products, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

} catch (Throwable $e) {
    error_log("API error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Server error, please try again later.']);
}

$mysqli->close();
