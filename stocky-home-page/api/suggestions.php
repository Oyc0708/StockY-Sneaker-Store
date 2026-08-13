<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/connection.php';

header('Content-Type: application/json; charset=utf-8');

$q = $_GET['q'] ?? '';
$q = trim($q);

$results = [];

if ($q !== '') {
    $mysqli = db_connect();

    try {
        // Case-insensitive search by brand or name
        $stmt = $mysqli->prepare("
            SELECT id, name, brand, lowest_price
            FROM products
            WHERE LOWER(name) LIKE CONCAT('%', LOWER(?), '%')
               OR LOWER(brand) LIKE CONCAT('%', LOWER(?), '%')
            ORDER BY created_at DESC
            LIMIT 10
        ");
        $stmt->bind_param("ss", $q, $q);
        $stmt->execute();
        $res = $stmt->get_result();

        while ($row = $res->fetch_assoc()) {
            $results[] = [
                "id" => (int)$row["id"],
                "name" => $row["name"],
                "brand" => $row["brand"],
                "lowest_price" => (float)$row["lowest_price"]
            ];
        }

        $stmt->close();
    } catch (Exception $e) {
        error_log("Suggestions error: " . $e->getMessage());
    }

    $mysqli->close();
}

echo json_encode($results);
