<?php
header('Content-Type: application/json');
require_once '../config/database.php';

// Get JSON input
$data = json_decode(file_get_contents('php://input'), true);

// Validate required fields
$requiredFields = ['name', 'email', 'password', 'confirm_password', 'role'];
foreach ($requiredFields as $field) {
    if (empty($data[$field])) {
        http_response_code(400);
        echo json_encode(['error' => "$field is required"]);
        exit;
    }
}

// Validate email format
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid email format']);
    exit;
}

// Validate password match
if ($data['password'] !== $data['confirm_password']) {
    http_response_code(400);
    echo json_encode(['error' => 'Passwords do not match']);
    exit;
}

// Validate password strength
if (strlen($data['password']) < 8) {
    http_response_code(400);
    echo json_encode(['error' => 'Password must be at least 8 characters']);
    exit;
}

// Validate role
$allowedRoles = ['admin', 'editor'];
if (!in_array($data['role'], $allowedRoles)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid role specified']);
    exit;
}

try {
    $pdo->beginTransaction();

    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$data['email']]);
    
    if ($stmt->rowCount() > 0) {
        http_response_code(409);
        echo json_encode(['error' => 'Email already registered']);
        exit;
    }
    
    // Hash password
    $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
    
    // Insert user
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([
        htmlspecialchars($data['name']), // Sanitize name
        $data['email'],
        $hashedPassword,
        $data['role']
    ]);
    
    $userId = $pdo->lastInsertId();
    $pdo->commit();
    
    http_response_code(201);
    echo json_encode([
        'message' => 'Registration successful',
        'user' => [
            'id' => $userId,
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role']
        ]
    ]);
    
} catch (PDOException $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>