<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../validate.php';

$pdo = get_pdo();
$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'GET') {
        // GET /students.php or /students.php?id=#
        if (isset($_GET['id'])) {
            $stmt = $pdo->prepare('
                SELECT s.*, c.name AS course_name, c.code AS course_code
                FROM students s
                LEFT JOIN courses c ON c.id = s.course_id
                WHERE s.id = ?
            ');
            $stmt->execute([$_GET['id']]);
            $row = $stmt->fetch();
            if (!$row) json_error('Student not found', 404);
            json_ok($row);
        } else {
            $stmt = $pdo->query('
                SELECT s.*, c.name AS course_name, c.code AS course_code
                FROM students s
                LEFT JOIN courses c ON c.id = s.course_id
                ORDER BY s.created_at DESC
            ');
            json_ok($stmt->fetchAll());
        }
    }

    if ($method === 'POST') {
        $data = $_POST ?: read_json_body();
        $errs = require_fields($data, ['first_name','last_name','email']);
        if ($errs) json_error('Validation failed', 422, $errs);
        if (!valid_email($data['email'])) {
            json_error('Validation failed', 422, ['email' => 'Invalid email format.']);
        }

        // course_id is optional; ensure it exists if provided
        $courseId = isset($data['course_id']) && $data['course_id'] !== '' ? (int)$data['course_id'] : null;
        if ($courseId !== null) {
            $c = $pdo->prepare('SELECT id FROM courses WHERE id = ?');
            $c->execute([$courseId]);
            if (!$c->fetch()) json_error('Course does not exist.', 422, ['course_id' => 'Invalid course id.']);
        }

        $stmt = $pdo->prepare('
            INSERT INTO students (first_name, last_name, email, course_id)
            VALUES (?,?,?,?)
        ');
        $stmt->execute([$data['first_name'], $data['last_name'], $data['email'], $courseId]);
        $id = (int)$pdo->lastInsertId();
        json_ok(['id' => $id], 201);
    }

    if ($method === 'PUT') {
        if (!isset($_GET['id'])) json_error('Missing id', 400);
        $id = (int)$_GET['id'];
        $data = read_json_body();

        $stmt = $pdo->prepare('SELECT * FROM students WHERE id = ?');
        $stmt->execute([$id]);
        if (!$stmt->fetch()) json_error('Student not found', 404);

        if (isset($data['email']) && !valid_email($data['email'])) {
            json_error('Validation failed', 422, ['email' => 'Invalid email format.']);
        }

        $courseId = array_key_exists('course_id', $data)
            ? ($data['course_id'] !== '' ? (int)$data['course_id'] : null)
            : null;

        if (array_key_exists('course_id', $data) && $courseId !== null) {
            $c = $pdo->prepare('SELECT id FROM courses WHERE id = ?');
            $c->execute([$courseId]);
            if (!$c->fetch()) json_error('Course does not exist.', 422, ['course_id' => 'Invalid course id.']);
        }

        $stmt = $pdo->prepare('
            UPDATE students
            SET first_name = ?, last_name = ?, email = ?, course_id = ?
            WHERE id = ?
        ');
        $stmt->execute([
            $data['first_name'] ?? '',
            $data['last_name'] ?? '',
            $data['email'] ?? '',
            $courseId,
            $id
        ]);
        json_ok(['updated' => true]);
    }

    if ($method === 'DELETE') {
        if (!isset($_GET['id'])) json_error('Missing id', 400);
        $id = (int)$_GET['id'];

        $stmt = $pdo->prepare('DELETE FROM students WHERE id = ?');
        $stmt->execute([$id]);
        json_ok(['deleted' => $stmt->rowCount() > 0]);
    }

    json_error('Method not allowed', 405);
} catch (PDOException $e) {
    json_error('Database error', 500, $e->getMessage());
}
