<?php
/**
 * Vulnerability Toggle API
 * Enable/disable specific vulnerabilities or switch between modes
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../middleware/cors.php';
require_once __DIR__ . '/../../middleware/auth.php';

applyCORS(!isVulnerable('cors_misconfig'));

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Get all settings
    $db = new Database();
    $conn = $db->getConnection();
    $result = $conn->query("SELECT * FROM lab_settings ORDER BY id");
    $settings = [];
    while ($row = $result->fetch_assoc()) {
        $settings[] = $row;
    }
    $conn->close();
    successResponse($settings, 'Lab settings');
}

if ($method === 'PUT' || $method === 'POST') {
    $user = authenticate(false); // Auth required but admin check depends on mode

    $input = json_decode(file_get_contents('php://input'), true);
    $key = $input['key'] ?? '';
    $value = $input['value'] ?? '';

    if (empty($key)) {
        errorResponse('Setting key is required');
    }

    $db = new Database();
    $conn = $db->getConnection();

    // Toggle all if key is 'vulnerable_mode'
    if ($key === 'vulnerable_mode') {
        $stmt = $conn->prepare("UPDATE lab_settings SET setting_value = ? WHERE setting_key != 'rate_limiting'");
        $stmt->bind_param('s', $value);
        $stmt->execute();

        // Rate limiting is inverted (false = vulnerable)
        $rateValue = $value === 'true' ? 'false' : 'true';
        $stmt2 = $conn->prepare("UPDATE lab_settings SET setting_value = ? WHERE setting_key = 'rate_limiting'");
        $stmt2->bind_param('s', $rateValue);
        $stmt2->execute();
        $stmt->close();
        $stmt2->close();
    } else {
        $stmt = $conn->prepare("UPDATE lab_settings SET setting_value = ? WHERE setting_key = ?");
        $stmt->bind_param('ss', $value, $key);
        $stmt->execute();
        $stmt->close();
    }

    $conn->close();

    Logger::log($user['user_id'], '/api/admin/toggle.php', $method, json_encode($input), 200);
    successResponse(['key' => $key, 'value' => $value], 'Setting updated');
}
