<?php
/**
 * Products List/Detail API
 *
 * VULNERABILITY: Exposes internal fields (cost, internal_notes)
 * VULNERABILITY: SQL Injection in sort/filter parameters
 * SECURE FIX: Select only public fields, parameterized queries
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../middleware/cors.php';

applyCORS(!isVulnerable('cors_misconfig'));

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    errorResponse('Method not allowed', 405);
}

$db = new Database();
$conn = $db->getConnection();

$id = $_GET['id'] ?? null;
$sort = $_GET['sort'] ?? 'id';
$order = $_GET['order'] ?? 'ASC';

if (isVulnerable('data_exposure')) {
    // ================================================
    // VULNERABLE: Returns ALL fields including cost and internal_notes
    // VULNERABLE: SQL Injection via sort parameter
    // Attack: GET /api/products/list.php?sort=price;DROP TABLE products--
    // ================================================

    if ($id) {
        $query = "SELECT * FROM products WHERE id = $id"; // SQLi via id
    } else {
        $query = "SELECT * FROM products ORDER BY $sort $order"; // SQLi via sort/order
    }

    $result = $conn->query($query);

    if (!$result) {
        errorResponse('Query failed', 500, [
            'query' => $query,
            'error' => $conn->error
        ]);
    }

    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row; // VULNERABLE: Includes cost, internal_notes
    }

    Logger::log(null, '/api/products/list.php', 'GET', json_encode($_GET), 200);
    successResponse($products, 'Products retrieved');

} else {
    // SECURE: Only public fields, prepared statements
    $allowedSort = ['id', 'name', 'price', 'stock'];
    $allowedOrder = ['ASC', 'DESC'];

    $sort = in_array($sort, $allowedSort) ? $sort : 'id';
    $order = in_array(strtoupper($order), $allowedOrder) ? strtoupper($order) : 'ASC';

    if ($id) {
        $stmt = $conn->prepare("SELECT id, name, description, price, stock FROM products WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        $stmt->close();
    } else {
        $query = "SELECT id, name, description, price, stock FROM products ORDER BY $sort $order";
        $result = $conn->query($query);
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
    }

    successResponse($products, 'Products retrieved');
}

$conn->close();
