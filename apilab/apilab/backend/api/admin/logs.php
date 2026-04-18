<?php
/**
 * Challenges API
 * List challenges and submit flags
 */

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../middleware/cors.php';
require_once __DIR__ . '/../../middleware/auth.php';

applyCORS(!isVulnerable('cors_misconfig'));

$method = $_SERVER['REQUEST_METHOD'];
$db = new Database();
$conn = $db->getConnection();

switch ($method) {
    case 'GET':
        // List all challenges (hide flags)
        $user = optionalAuth();
        $userId = $user['user_id'] ?? 0;

        $result = $conn->query("
            SELECT c.id, c.name, c.description, c.category, c.difficulty, c.hint, c.endpoint, c.is_active,
                   CASE WHEN cc.id IS NOT NULL THEN 1 ELSE 0 END as completed
            FROM challenges c
            LEFT JOIN challenge_completions cc ON c.id = cc.challenge_id AND cc.user_id = $userId
            ORDER BY c.difficulty, c.id
        ");

        $challenges = [];
        while ($row = $result->fetch_assoc()) {
            $challenges[] = $row;
        }

        successResponse($challenges, 'Challenges retrieved');
        break;

    case 'POST':
        // Submit a flag
        $user = authenticate();
        $input = json_decode(file_get_contents('php://input'), true);

        $challengeId = intval($input['challenge_id'] ?? 0);
        $flag = $input['flag'] ?? '';

        if (!$challengeId || empty($flag)) {
            errorResponse('Challenge ID and flag are required');
        }

        $stmt = $conn->prepare("SELECT id, flag, name FROM challenges WHERE id = ?");
        $stmt->bind_param('i', $challengeId);
        $stmt->execute();
        $challenge = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$challenge) {
            errorResponse('Challenge not found', 404);
        }

        if ($flag === $challenge['flag']) {
            // Record completion
            $userId = $user['user_id'];
            $stmt = $conn->prepare("INSERT IGNORE INTO challenge_completions (user_id, challenge_id) VALUES (?, ?)");
            $stmt->bind_param('ii', $userId, $challengeId);
            $stmt->execute();
            $stmt->close();

            successResponse([
                'correct' => true,
                'challenge' => $challenge['name']
            ], 'Correct! Challenge completed!');
        } else {
            errorResponse('Incorrect flag. Keep trying!', 400);
        }
        break;

    default:
        errorResponse('Method not allowed', 405);
}

$conn->close();
