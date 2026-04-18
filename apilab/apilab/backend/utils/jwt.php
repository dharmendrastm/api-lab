<?php
/**
 * API Activity Logger
 */

class Logger {

    public static function log($userId, $endpoint, $method, $requestBody, $responseCode) {
        $db = new Database();
        $conn = $db->getConnection();

        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
        $body = is_string($requestBody) ? $requestBody : json_encode($requestBody);

        $stmt = $conn->prepare(
            "INSERT INTO api_logs (user_id, endpoint, method, ip_address, request_body, response_code, user_agent)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('issisis', $userId, $endpoint, $method, $ip, $body, $responseCode, $userAgent);
        $stmt->execute();
        $stmt->close();
        $conn->close();
    }

    public static function getLogs($limit = 100) {
        $db = new Database();
        $conn = $db->getConnection();

        $stmt = $conn->prepare(
            "SELECT l.*, u.username FROM api_logs l
             LEFT JOIN users u ON l.user_id = u.id
             ORDER BY l.created_at DESC LIMIT ?"
        );
        $stmt->bind_param('i', $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        $logs = [];
        while ($row = $result->fetch_assoc()) {
            $logs[] = $row;
        }
        $stmt->close();
        $conn->close();
        return $logs;
    }
}
