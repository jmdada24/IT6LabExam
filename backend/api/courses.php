<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../validate.php';

$pdo = get_pdo();
$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'GET') {
        // GET /courses.php or /courses.php?id=#
        if (isset($_GET['id'])) {
            $stmt = $pdo->prepare('SELECT * FROM courses WHERE id = ?');
            $stmt->execute([$_GET['id']]);
            $row = $stmt->fetch();
            if (!$row) json_error('Course not found', 404);
            json_ok($row);
        } else {
            $stmt = $pdo->query('SELECT * FROM courses ORDER BY created_at DESC');
            json_ok($stmt->fetchAll());
        }
    }

    if ($method === 'POST') {
        $data = $_POST ?: read_json_body();
        $errs = require_fields($data, ['code','name']);
        if ($errs) json_error('Validation failed', 422, $errs);

        $stmt = $pdo->prepare('INSERT INTO courses (code, name, description) VALUES (?,?,?)');
        $stmt->execute([$data['code'], $data['name'], $data['description'] ?? null]);
        $id = (int)$pdo->lastInsertId();
        json_ok(['id' => $id], 201);
    }

    if ($method === 'PUT') {
        if (!isset($_GET['id'])) json_error('Missing id', 400);
        $id = (int)$_GET['id'];
        $data = read_json_body();

        $stmt = $pdo->prepare('SELECT * FROM courses WHERE id = ?');
        $stmt->execute([$id]);
        if (!$stmt->fetch()) json_error('Course not found', 404);

        $stmt = $pdo->prepare('UPDATE courses SET code = ?, name = ?, description = ? WHERE id = ?');
        $stmt->execute([
            $data['code'] ?? '',
            $data['name'] ?? '',
            $data['description'] ?? null,
            $id
        ]);
        json_ok(['updated' => true]);
    }

    if ($method === 'DELETE') {
        if (!isset($_GET['id'])) json_error('Missing id', 400);
        $id = (int)$_GET['id'];

        $stmt = $pdo->prepare('DELETE FROM courses WHERE id = ?');
        $stmt->execute([$id]);
        json_ok(['deleted' => $stmt->rowCount() > 0]);
    }

    // If method not handled
    json_error('Method not allowed', 405);
} catch (PDOException $e) {
    json_error('Database error', 500, $e->getMessage());
}
