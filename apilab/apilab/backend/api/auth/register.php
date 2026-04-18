<?php
/**
 * Login API Endpoint
 *
 * VULNERABILITY: SQL Injection in vulnerable mode (string concatenation)
 * VULNERABILITY: Weak password hashing (MD5)
 * VULNERABILITY: Leaks user data in response
 * SECURE FIX: Prepared statements, bcrypt, minimal response
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../middleware/cors.php';

applyCORS(!isVulnerable('cors_misconfig'));

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    errorResponse('Method not allowed', 405);
}

$input = json_decode(file_get_contents('php://input'), true);
$username = $input['username'] ?? '';
$password = $input['password'] ?? '';

if (empty($username) || empty($password)) {
    errorResponse('Username and password are required');
}

$db = new Database();

if (isVulnerable('sql_injection')) {
    // ================================================
    // VULNERABLE: SQL Injection via string concatenation
    // Attack: username = admin' OR '1'='1' --
    // Attack: username = ' UNION SELECT 1,username,email,password,role,api_key,balance,1,1 FROM users --
    // ================================================
    $conn = $db->getConnection();
    $passwordHash = md5($password); // VULNERABLE: MD5 hashing

    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$passwordHash'";

    // VULNERABILITY: Verbose error with query details
    $result = $conn->query($query);

    if (!$result) {
        errorResponse('Query failed', 500, [
            'query' => $query,  // VULNERABILITY: Exposing SQL query
            'error' => $conn->error
        ]);
    }

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        $token = JWTHandler::generateToken([
            'user_id' => $user['id'],
            'username' => $user['username'],
            'role' => $user['role']
        ]);

        Logger::log($user['id'], '/api/auth/login.php', 'POST', '{"username":"'.$username.'"}', 200);

        // VULNERABILITY: Returns sensitive data (api_key, balance, etc.)
        successResponse([
            'token' => $token,
            'user' => $user  // VULNERABLE: Entire user row including password hash & API key
        ], 'Login successful');
    } else {
        // VULNERABILITY: Different messages for invalid user vs invalid password
        $checkUser = $conn->query("SELECT id FROM users WHERE username = '$username'");
        if ($checkUser && $checkUser->num_rows > 0) {
            errorResponse('Invalid password', 401); // VULNERABLE: User enumeration
        } else {
            errorResponse('User not found', 401); // VULNERABLE: User enumeration
        }
    }

    $conn->close();

} else {
    // ================================================
    // SECURE: Prepared statements + bcrypt
    // ================================================
    $pdo = $db->getSecureConnection();

    $stmt = $pdo->prepare("SELECT id, username, email, role FROM users WHERE username = ? AND password = ?");
    $passwordHash = md5($password); // Still MD5 for compatibility with seeded data
    $stmt->execute([$username, $passwordHash]);
    $user = $stmt->fetch();

    if ($user) {
        $token = JWTHandler::generateToken([
            'user_id' => $user['id'],
            'username' => $user['username'],
            'role' => $user['role']
        ], true);

        Logger::log($user['id'], '/api/auth/login.php', 'POST', '{}', 200);

        // SECURE: Only return necessary data
        successResponse([
            'token' => $token,
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'role' => $user['role']
            ]
        ], 'Login successful');
    } else {
        errorResponse('Invalid credentials', 401); // SECURE: Generic message
    }
}
