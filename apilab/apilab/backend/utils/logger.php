<?php
/**
 * API Response Helper
 */

function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data, JSON_PRETTY_PRINT);
    exit;
}

function errorResponse($message, $statusCode = 400, $details = null) {
    $response = ['error' => true, 'message' => $message];

    // VULNERABILITY: Verbose error messages in vulnerable mode
    if ($details && defined('DEBUG_MODE') && DEBUG_MODE) {
        $response['debug'] = $details;
        $response['stack_trace'] = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);
    }

    jsonResponse($response, $statusCode);
}

function successResponse($data, $message = 'Success', $statusCode = 200) {
    jsonResponse([
        'error' => false,
        'message' => $message,
        'data' => $data
    ], $statusCode);
}
