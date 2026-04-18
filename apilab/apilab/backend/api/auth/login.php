<?php
/**
 * Payment Processing API
 *
 * VULNERABILITY: Client-side amount manipulation (logic flaw)
 * VULNERABILITY: No server-side price verification
 * VULNERABILITY: Negative amount allows credit injection
 * SECURE FIX: Verify price server-side, reject negative amounts
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../middleware/cors.php';
require_once __DIR__ . '/../../middleware/auth.php';

applyCORS(!isVulnerable('cors_misconfig'));

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    errorResponse('Method not allowed', 405);
}

$user = authenticate();
$input = json_decode(file_get_contents('php://input'), true);

$productId = $input['product_id'] ?? null;
$amount = $input['amount'] ?? null; // Client-provided amount
$quantity = $input['quantity'] ?? 1;

if (!$productId) {
    errorResponse('Product ID is required');
}

$db = new Database();
$conn = $db->getConnection();

if (isVulnerable('vulnerable_mode')) {
    // ================================================
    // VULNERABLE: Trusts client-provided amount
    // Attack 1: Set amount to 0 or 0.01 for free products
    // Attack 2: Set amount to negative value to GAIN money
    // Attack 3: Integer overflow with extreme quantity
    // ================================================

    // Get product (but don't enforce its price)
    $result = $conn->query("SELECT * FROM products WHERE id = $productId");
    $product = $result->fetch_assoc();

    if (!$product) {
        errorResponse('Product not found', 404);
    }

    // VULNERABLE: Uses client-provided amount instead of server-side price
    $totalAmount = $amount ?? $product['price'];

    // VULNERABLE: No negative amount check
    $userId = $user['user_id'];
    $transactionRef = 'TXN_' . bin2hex(random_bytes(8));

    // Deduct from balance (negative amounts ADD to balance!)
    $conn->query("UPDATE users SET balance = balance - $totalAmount WHERE id = $userId");

    // Record payment
    $conn->query("INSERT INTO payments (user_id, product_id, amount, status, transaction_ref)
                  VALUES ($userId, $productId, $totalAmount, 'completed', '$transactionRef')");

    // Get updated balance
    $balResult = $conn->query("SELECT balance FROM users WHERE id = $userId");
    $newBalance = $balResult->fetch_assoc()['balance'];

    Logger::log($userId, '/api/payment/process.php', 'POST', json_encode($input), 200);

    successResponse([
        'transaction_ref' => $transactionRef,
        'amount_charged' => $totalAmount,
        'product' => $product['name'],
        'new_balance' => $newBalance,
        'status' => 'completed'
    ], 'Payment processed');

} else {
    // SECURE: Server-side price verification
    $stmt = $conn->prepare("SELECT id, name, price, stock FROM products WHERE id = ?");
    $stmt->bind_param('i', $productId);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$product) {
        errorResponse('Product not found', 404);
    }

    if ($product['stock'] < $quantity) {
        errorResponse('Insufficient stock');
    }

    $quantity = max(1, intval($quantity));
    $totalAmount = $product['price'] * $quantity; // Server-side calculation

    // Check balance
    $stmt = $conn->prepare("SELECT balance FROM users WHERE id = ?");
    $userId = $user['user_id'];
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $userBalance = $stmt->get_result()->fetch_assoc()['balance'];
    $stmt->close();

    if ($userBalance < $totalAmount) {
        errorResponse('Insufficient balance');
    }

    $transactionRef = 'TXN_' . bin2hex(random_bytes(16));

    // Atomic transaction
    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare("UPDATE users SET balance = balance - ? WHERE id = ?");
        $stmt->bind_param('di', $totalAmount, $userId);
        $stmt->execute();

        $stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
        $stmt->bind_param('ii', $quantity, $productId);
        $stmt->execute();

        $stmt = $conn->prepare("INSERT INTO payments (user_id, product_id, amount, status, transaction_ref) VALUES (?, ?, ?, 'completed', ?)");
        $stmt->bind_param('iids', $userId, $productId, $totalAmount, $transactionRef);
        $stmt->execute();

        $conn->commit();

        successResponse([
            'transaction_ref' => $transactionRef,
            'amount_charged' => $totalAmount,
            'product' => $product['name'],
            'status' => 'completed'
        ], 'Payment processed');
    } catch (Exception $e) {
        $conn->rollback();
        errorResponse('Payment failed', 500);
    }
}

$conn->close();
