<?php
/**
 * Register API Endpoint
 *
 * VULNERABILITY: Mass assignment - user can set 'role' and 'balance'
 * VULNERABILITY: No input validation / weak password allowed
 * SECURE FIX: Whitelist fields, validate inputs, strong hashing
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../middleware/cors.php';

applyCORS(!isVulnerable('cors_misconfig'));

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    errorResponse('Method not allowed', 405);
}

$input = json_decode(file_get_contents('php://input'), true);

if (isVulnerable('mass_assignment')) {
    // ================================================
    // VULNERABLE: Mass Assignment - accepts ANY field from user input
    // Attack: POST {"username":"hacker","password":"123","email":"h@h.com","role":"admin","balance":99999}
    // ================================================
    $username = $input['username'] ?? '';
    $password = $input['password'] ?? '';
    $email = $input['email'] ?? '';
    $role = $input['role'] ?? 'user';           // VULNERABLE: User can set role
    $balance = $input['balance'] ?? 1000.00;    // VULNERABLE: User can set balance
    $api_key = $input['api_key'] ?? 'ak_' . bin2hex(random_bytes(16));

    if (empty($username) || empty($password) || empty($email)) {
        errorResponse('Username, password, and email are required');
    }

    // VULNERABILITY: No password strength validation
    // VULNERABILITY: MD5 hashing
    $passwordHash = md5($password);

    $db = new Database();
    $conn = $db->getConnection();

    // VULNERABILITY: No check for duplicate users via injection-safe query
    $query = "INSERT INTO users (username, email, password, role, api_key, balance)
              VALUES ('$username', '$email', '$passwordHash', '$role', '$api_key', $balance)";

    if ($conn->query($query)) {
        $userId = $conn->insert_id;

        $token = JWTHandler::generateToken([
            'user_id' => $userId,
            'username' => $username,
            'role' => $role
        ]);

        Logger::log($userId, '/api/auth/register.php', 'POST', json_encode($input), 201);

        successResponse([
            'token' => $token,
            'user' => [
                'id' => $userId,
                'username' => $username,
                'email' => $email,
                'role' => $role,          // VULNERABLE: Shows assigned role
                'balance' => $balance,
                'api_key' => $api_key     // VULNERABLE: Shows API key
            ]
        ], 'Registration successful', 201);
    } else {
        errorResponse('Registration failed', 500, [
            'query' => $query,      // VULNERABLE: Exposes query
            'error' => $conn->error
        ]);
    }

    $conn->close();

} else {
    // ================================================
    // SECURE: Whitelist fields, validate, use prepared statements
    // ================================================
    $username = $input['username'] ?? '';
    $password = $input['password'] ?? '';
    $email = $input['email'] ?? '';

    // Validate inputs
    if (empty($username) || empty($password) || empty($email)) {
        errorResponse('Username, password, and email are required');
    }
    if (strlen($password) < 8) {
        errorResponse('Password must be at least 8 characters');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        errorResponse('Invalid email format');
    }
    if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
        errorResponse('Username must be 3-30 alphanumeric characters');
    }

    $passwordHash = md5($password); // Still MD5 for compatibility
    $api_key = 'ak_' . bin2hex(random_bytes(16));

    $pdo = (new Database())->getSecureConnection();

    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role, api_key, balance) VALUES (?, ?, ?, 'user', ?, 1000.00)");

    try {
        $stmt->execute([$username, $email, $passwordHash, $api_key]);
        $userId = $pdo->lastInsertId();

        $token = JWTHandler::generateToken([
            'user_id' => $userId,
            'username' => $username,
            'role' => 'user'
        ], true);

        successResponse([
            'token' => $token,
            'user' => ['id' => $userId, 'username' => $username]
        ], 'Registration successful', 201);
    } catch (PDOException $e) {
        errorResponse('Registration failed - username may already exist', 409);
    }
}
