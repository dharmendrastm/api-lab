<?php
/**
 * API Activity Logs Endpoint
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../middleware/cors.php';
require_once __DIR__ . '/../../middleware/auth.php';

applyCORS(!isVulnerable('cors_misconfig'));

$user = authenticate();

$limit = intval($_GET['limit'] ?? 100);
$logs = Logger::getLogs($limit);

Logger::log($user['user_id'], '/api/admin/logs.php', 'GET', "limit=$limit", 200);
successResponse($logs, 'Logs retrieved');
