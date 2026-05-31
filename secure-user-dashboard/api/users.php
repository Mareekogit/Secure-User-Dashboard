<?php
require __DIR__ . '/../inc/db.php';
require __DIR__ . '/../inc/auth.php';
require __DIR__ . '/../inc/csrf.php';

require_admin();
header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

function read_json_body() {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);

    if (is_array($data)) {
        return $data;
    } else {
        return [];
    }
}

if ($method === 'GET') {
    $q = '';
    if (isset($_GET['q'])) {
        $q = trim($_GET['q']);
    } else {
        $q = '';
    }

    if ($q !== '') {
        $like = '%' . $q . '%';
        $stmt = $pdo->prepare(
            "SELECT * FROM users
             WHERE alias LIKE ? OR first_name LIKE ? OR last_name LIKE ? OR email LIKE ?
             ORDER BY created_at DESC"
        );
        $stmt->execute([$like, $like, $like, $like]);
        echo json_encode($stmt->fetchAll());
        exit;
    } else {
        $stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
        echo json_encode($stmt->fetchAll());
        exit;
    }
}

if ($method === 'POST') {

    require_csrf_header();

    $data = read_json_body();

    $action = '';
    if (isset($data['action'])) {
        $action = $data['action'];
    } else {
        $action = '';
    }

    if ($action === 'create') {
        $alias = isset($data['alias']) ? trim($data['alias']) : '';
        $first = isset($data['first_name']) ? trim($data['first_name']) : '';
        $last = isset($data['last_name']) ? trim($data['last_name']) : '';
        $email = isset($data['email']) ? trim($data['email']) : '';
        $password = isset($data['password']) ? trim($data['password']) : '';

    if (strlen($password) < 8) {
        http_response_code(400);
        echo json_encode(['error' => 'Password must be at least 8 characters.']);
        exit;
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $phone = isset($data['phone']) ? trim($data['phone']) : '';

        $a1 = isset($data['address_line1']) ? trim($data['address_line1']) : '';
        $a2 = isset($data['address_line2']) ? trim($data['address_line2']) : '';
        $city = isset($data['city']) ? trim($data['city']) : '';
        $pc = isset($data['postal_code']) ? trim($data['postal_code']) : '';
        $country = isset($data['country']) ? trim($data['country']) : '';

        $notes = isset($data['notes']) ? trim($data['notes']) : '';
        $status = 'active';
        if (isset($data['status']) && $data['status'] === 'disabled') {
            $status = 'disabled';
        } else {
            $status = 'active';
        }
$role = 'user';
if (isset($data['role']) && $data['role'] === 'admin') {
    $role = 'admin';
}

       $stmt = $pdo->prepare(
    "INSERT INTO users
    (alias, first_name, last_name, email, password_hash, role, phone, address_line1, address_line2, city, postal_code, country, notes, status)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)"
);

$stmt->execute([
    $alias,
    $first,
    $last,
    $email,
    $password_hash,
    $role,
    $phone,
    $a1,
    $a2,
    $city,
    $pc,
    $country,
    $notes,
    $status
]); 

        echo json_encode(['ok' => true, 'id' => (int)$pdo->lastInsertId()]);
        exit;
    }

    if ($action === 'update') {
        $id = 0;
        if (isset($data['id'])) {
            $id = (int)$data['id'];
        } else {
            $id = 0;
        }

        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Bad id']);
            exit;
        }

        $alias = isset($data['alias']) ? trim($data['alias']) : '';
        $first = isset($data['first_name']) ? trim($data['first_name']) : '';
        $last = isset($data['last_name']) ? trim($data['last_name']) : '';
        $email = isset($data['email']) ? trim($data['email']) : '';
        $phone = isset($data['phone']) ? trim($data['phone']) : '';

        $a1 = isset($data['address_line1']) ? trim($data['address_line1']) : '';
        $a2 = isset($data['address_line2']) ? trim($data['address_line2']) : '';
        $city = isset($data['city']) ? trim($data['city']) : '';
        $pc = isset($data['postal_code']) ? trim($data['postal_code']) : '';
        $country = isset($data['country']) ? trim($data['country']) : '';

        $notes = isset($data['notes']) ? trim($data['notes']) : '';

        $status = 'active';
        if (isset($data['status']) && $data['status'] === 'disabled') {
            $status = 'disabled';
        } else {
            $status = 'active';
        }

        $stmt = $pdo->prepare(
            "UPDATE users SET
              alias=?,
              first_name=?,
              last_name=?,
              email=?,
              phone=?,
              address_line1=?,
              address_line2=?,
              city=?,
              postal_code=?,
              country=?,
              notes=?,
              status=?
             WHERE id=?"
        );

        $stmt->execute([$alias, $first, $last, $email, $phone, $a1, $a2, $city, $pc, $country, $notes, $status, $id]);

        echo json_encode(['ok' => true]);
        exit;
    }

    if ($action === 'delete') {
        $id = 0;
        if (isset($data['id'])) {
            $id = (int)$data['id'];
        } else {
            $id = 0;
        }

        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Bad id']);
            exit;
        }

        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);

        echo json_encode(['ok' => true]);
        exit;
    }

    http_response_code(400);
    echo json_encode(['error' => 'Unknown action']);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
exit;
