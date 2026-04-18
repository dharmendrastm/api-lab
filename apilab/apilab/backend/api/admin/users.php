<?php
/**
 * Debug Endpoint
 *
 * VULNERABILITY: Command injection via diagnostic parameter
 * VULNERABILITY: Exposed to non-admin users
 * VULNERABILITY: Leaks system information
 * SECURE FIX: Remove in production, strict auth, no shell_exec
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../middleware/cors.php';
require_once __DIR__ . '/../../middleware/auth.php';

applyCORS(!isVulnerable('cors_misconfig'));

if (isVulnerable('debug_endpoints')) {
    // ================================================
    // VULNERABLE: Debug endpoint exposed, weak auth check
    // ================================================

    $action = $_GET['action'] ?? 'info';

    switch ($action) {
        case 'info':
            // VULNERABILITY: Leaks server information
            successResponse([
                'php_version' => phpversion(),
                'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'unknown',
                'document_root' => $_SERVER['DOCUMENT_ROOT'],
                'server_name' => $_SERVER['SERVER_NAME'] ?? 'localhost',
                'database' => [
                    'host' => getenv('DB_HOST') ?: 'localhost',
                    'name' => getenv('DB_NAME') ?: 'apilab',
                    'user' => getenv('DB_USER') ?: 'root'
                ],
                'jwt_secret' => JWT_SECRET,  // VULNERABILITY: Leaks JWT secret!
                'loaded_extensions' => get_loaded_extensions(),
                'environment' => $_ENV,
                'debug_mode' => true
            ], 'System debug info');
            break;

        case 'phpinfo':
            // VULNERABILITY: Full phpinfo() exposed
            phpinfo();
            exit;

        case 'diag':
            // ================================================
            // VULNERABLE: Command Injection
            // The 'target' parameter is passed directly to shell_exec
            // Attack: GET /api/admin/debug.php?action=diag&target=127.0.0.1;cat /etc/passwd
            // Attack: GET /api/admin/debug.php?action=diag&target=|whoami
            // Attack: GET /api/admin/debug.php?action=diag&target=;ls -la /
            // ================================================
            $target = $_GET['target'] ?? '127.0.0.1';

            // VULNERABLE: Direct shell command execution with user input
            $output = shell_exec("ping -c 2 $target 2>&1");

            successResponse([
                'command' => "ping -c 2 $target",  // VULNERABLE: Shows executed command
                'output' => $output,
                'target' => $target
            ], 'Diagnostic results');
            break;

        case 'logs':
            $logs = Logger::getLogs(50);
            successResponse($logs, 'Recent API logs');
            break;

        case 'env':
            // VULNERABILITY: Dumps all environment variables
            successResponse([
                'env' => getenv(),
                'server' => $_SERVER,
                'config' => [
                    'JWT_SECRET' => JWT_SECRET,
                    'DB_HOST' => getenv('DB_HOST') ?: 'localhost',
                    'DB_USER' => getenv('DB_USER') ?: 'root',
                    'DB_PASS' => getenv('DB_PASS') ?: '',
                    'UPLOAD_DIR' => UPLOAD_DIR
                ]
            ], 'Environment dump');
            break;

        default:
            errorResponse('Unknown debug action. Available: info, phpinfo, diag, logs, env');
    }

} else {
    // SECURE: Debug endpoint disabled or requires admin auth
    $user = authenticate(true);

    errorResponse('Debug endpoint disabled in secure mode', 403, [
        'note' => 'Enable vulnerable mode to access debug features'
    ]);
}
