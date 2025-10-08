<?php

function require_fields(array $data, array $fields): array {
    $errors = [];
    foreach ($fields as $f) {
        if (!isset($data[$f]) || trim((string)$data[$f]) === '') {
            $errors[$f] = 'This field is required.';
        }
    }
    return $errors;
}

function valid_email(?string $email): bool {
    return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
}

function json_ok($payload, int $code = 200) {
    http_response_code($code);
    echo json_encode(['ok' => true, 'data' => $payload], JSON_UNESCAPED_UNICODE);
    exit;
}

function json_error($message, int $code = 400, $details = null) {
    http_response_code($code);
    echo json_encode(['ok' => false, 'error' => $message, 'details' => $details], JSON_UNESCAPED_UNICODE);
    exit;
}
