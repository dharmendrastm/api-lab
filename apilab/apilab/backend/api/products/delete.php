<?php
/**
 * Create Product API
 *
 * VULNERABILITY: No auth required in vulnerable mode
 * VULNERABILITY: Mass assignment allows setting hidden fields
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../middleware/cors.php';
require_once __DIR__ . '/../../middleware/auth.php';

applyCORS(!isVulnerable('cors_misconfig'));

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    errorResponse('Method not allowed', 405);
}

$input = json_decode(file_get_contents('php://input'), true);

if (isVulnerable('broken_auth')) {
    // VULNERABLE: Optional auth - anyone can create products
    $user = optionalAuth();
    $userId = $user['user_id'] ?? 0;
} else {
    $user = authenticate(true); // Require admin
    $userId = $user['user_id'];
}

$db = new Database();
$conn = $db->getConnection();

if (isVulnerable('mass_assignment')) {
    // VULNERABLE: Accepts all fields including internal ones
    $name = $conn->real_escape_string($input['name'] ?? '');
    $description = $conn->real_escape_string($input['description'] ?? '');
    $price = floatval($input['price'] ?? 0);
    $cost = floatval($input['cost'] ?? 0);
    $internal_notes = $conn->real_escape_string($input['internal_notes'] ?? '');
    $stock = intval($input['stock'] ?? 100);

    $query = "INSERT INTO products (name, description, price, cost, internal_notes, stock, created_by)
              VALUES ('$name', '$description', $price, $cost, '$internal_notes', $stock, $userId)";

    if ($conn->query($query)) {
        successResponse(['id' => $conn->insert_id], 'Product created', 201);
    } else {
        errorResponse('Failed to create product', 500, ['error' => $conn->error]);
    }
} else {
    // SECURE: Only accept public fields
    $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock, created_by) VALUES (?, ?, ?, ?, ?)");
    $name = $input['name'] ?? '';
    $description = $input['description'] ?? '';
    $price = floatval($input['price'] ?? 0);
    $stock = intval($input['stock'] ?? 100);

    if (empty($name) || $price <= 0) {
        errorResponse('Name and valid price are required');
    }

    $stmt->bind_param('ssdii', $name, $description, $price, $stock, $userId);
    if ($stmt->execute()) {
        successResponse(['id' => $conn->insert_id], 'Product created', 201);
    } else {
        errorResponse('Failed to create product', 500);
    }
    $stmt->close();
}

$conn->close();
