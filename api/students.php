<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json');

function respond($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'GET') {
        // Single student (for edit form)
        if (isset($_GET['id'])) {
            $stmt = $pdo->prepare('SELECT * FROM students WHERE id = ?');
            $stmt->execute([$_GET['id']]);
            respond(['success' => true, 'data' => $stmt->fetch() ?: null]);
        }

        // List with AJAX search + pagination
        $search   = trim($_GET['search'] ?? '');
        $page     = max(1, (int) ($_GET['page'] ?? 1));
        $perPage  = 5;
        $offset   = ($page - 1) * $perPage;

        $where  = '';
        $params = [];
        if ($search !== '') {
            $where = 'WHERE name LIKE ? OR email LIKE ? OR course LIKE ?';
            $like  = "%{$search}%";
            $params = [$like, $like, $like];
        }

        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM students $where");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql = "SELECT * FROM students $where ORDER BY id DESC LIMIT $perPage OFFSET $offset";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        respond([
            'success'    => true,
            'data'       => $stmt->fetchAll(),
            'total'      => $total,
            'page'       => $page,
            'totalPages' => (int) ceil($total / $perPage),
        ]);
    }

    if ($method === 'POST') {
        $action = $_POST['action'] ?? '';

        if ($action === 'create' || $action === 'update') {
            $id     = $_POST['id'] ?? 0;
            $name   = trim($_POST['name'] ?? '');
            $email  = trim($_POST['email'] ?? '');
            $course = trim($_POST['course'] ?? '');

            if ($name === '' || $email === '') {
                respond(['success' => false, 'message' => 'Name and email are required.'], 422);
            }

            // Handle image upload
            $photoPath = null;
            if (!empty($_FILES['photo']['name'])) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

                if (!in_array($ext, $allowed)) {
                    respond(['success' => false, 'message' => 'Only image files are allowed.'], 422);
                }
                if ($_FILES['photo']['size'] > 2 * 1024 * 1024) {
                    respond(['success' => false, 'message' => 'Image must be under 2MB.'], 422);
                }

                $filename = uniqid('student_') . '.' . $ext;
                $destDir  = __DIR__ . '/../uploads/';
                if (!is_dir($destDir)) mkdir($destDir, 0755, true);

                if (!move_uploaded_file($_FILES['photo']['tmp_name'], $destDir . $filename)) {
                    respond(['success' => false, 'message' => 'Failed to upload image.'], 500);
                }
                $photoPath = 'uploads/' . $filename;
            }

            if ($action === 'create') {
                $stmt = $pdo->prepare(
                    'INSERT INTO students (name, email, course, photo) VALUES (?, ?, ?, ?)'
                );
                $stmt->execute([$name, $email, $course, $photoPath ?? '']);
                respond(['success' => true, 'message' => 'Student added.', 'id' => $pdo->lastInsertId()]);
            }

            // update
            if (!$id) {
                respond(['success' => false, 'message' => 'ID is required for update.'], 422);
            }

            if ($photoPath !== null) {
                $stmt = $pdo->prepare(
                    'UPDATE students SET name = ?, email = ?, course = ?, photo = ? WHERE id = ?'
                );
                $stmt->execute([$name, $email, $course, $photoPath, $id]);
            } else {
                $stmt = $pdo->prepare(
                    'UPDATE students SET name = ?, email = ?, course = ? WHERE id = ?'
                );
                $stmt->execute([$name, $email, $course, $id]);
            }
            respond(['success' => true, 'message' => 'Student updated.']);
        }

        if ($action === 'delete') {
            $id = $_POST['id'] ?? 0;
            if (!$id) {
                respond(['success' => false, 'message' => 'ID is required.'], 422);
            }
            $stmt = $pdo->prepare('DELETE FROM students WHERE id = ?');
            $stmt->execute([$id]);
            respond(['success' => true, 'message' => 'Student deleted.']);
        }

        respond(['success' => false, 'message' => 'Unknown action.'], 400);
    }

    respond(['success' => false, 'message' => 'Method not allowed.'], 405);

} catch (PDOException $e) {
    respond(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
}
