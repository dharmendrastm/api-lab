<?php
/**
 * Search API
 *
 * VULNERABILITY: SQL Injection via search query
 * VULNERABILITY: UNION-based data extraction possible
 * SECURE FIX: Prepared statements with parameterized LIKE
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../middleware/cors.php';

applyCORS(!isVulnerable('cors_misconfig'));

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    errorResponse('Method not allowed', 405);
}

$query = $_GET['q'] ?? '';
$category = $_GET['category'] ?? 'products';

if (empty($query)) {
    errorResponse('Search query is required');
}

$db = new Database();
$conn = $db->getConnection();

if (isVulnerable('sql_injection')) {
    // ================================================
    // VULNERABLE: SQL Injection via search parameter
    // Attack 1: q=' UNION SELECT 1,username,password,4,5,6,7,8,9 FROM users--
    // Attack 2: q=' OR 1=1--
    // Attack 3: q=' UNION SELECT 1,table_name,3,4,5,6,7,8,9 FROM information_schema.tables--
    // ================================================

    $sql = "SELECT * FROM products WHERE name LIKE '%$query%' OR description LIKE '%$query%'";

    $result = $conn->query($sql);

    if (!$result) {
        errorResponse('Search failed', 500, [
            'query' => $sql,           // VULNERABLE: Exposes SQL query
            'error' => $conn->error,
            'suggestion' => 'Check your search syntax'
        ]);
    }

    $results = [];
    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }

    Logger::log(null, '/api/search/search.php', 'GET', "q=$query", 200);
    successResponse($results, count($results) . ' results found');

} else {
    // SECURE: Prepared statement with parameterized LIKE
    $stmt = $conn->prepare(
        "SELECT id, name, description, price, stock FROM products WHERE name LIKE ? OR description LIKE ?"
    );
    $searchTerm = "%$query%";
    $stmt->bind_param('ss', $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();

    $results = [];
    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }
    $stmt->close();

    successResponse($results, count($results) . ' results found');
}

$conn->close();
