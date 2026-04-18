<?php
/**
 * Delete Product API
 *
 * VULNERABILITY: No ownership check - any user can delete any product
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../middleware/cors.php';
require_once __DIR__ . '/../../middleware/auth.php';

applyCORS(!isVulnerable('cors_misconfig'));

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    errorResponse('Method not allowed', 405);
}

$user = authenticate();
$id = $_GET['id'] ?? null;

if (!$id) {
    errorResponse('Product ID required');
}

$db = new Database();
$conn = $db->getConnection();

if (isVulnerable('idor')) {
    // VULNERABLE: No ownership/role check
    $conn->query("DELETE FROM products WHERE id = $id");
    successResponse(['deleted' => true], 'Product deleted');
} else {
    $user_data = authenticate(true); // Require admin
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    successResponse(['deleted' => true], 'Product deleted');
}

$conn->close();
