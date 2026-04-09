<?php
require_once __DIR__ . '/../Config/db.php';
require_once __DIR__ . '/authentication.php';

$action = $_GET['action'] ?? '';

if ($action == 'register' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if (empty($full_name) || empty($username) || strlen($password) < 8 || $password !== $confirm) {
        header("Location: ../Pages/register.php?error=Invalid input or passwords do not match");
        exit();
    }

    $hashed_pw = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $connection->prepare("INSERT INTO users (username, password, full_name, role) VALUES (?, ?, ?, 'staff')");
    $stmt->bind_param("sss", $username, $hashed_pw, $full_name);

    if ($stmt->execute()) {
        set_session_root('user_id', $stmt->insert_id);
        set_session_root('username', $username);
        set_session_root('role', 'staff');
        header("Location: ../Pages/index.php?message=Welcome!");
    } else {
        header("Location: ../Pages/register.php?error=Username already taken");
    }
}

if ($action == 'login' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $connection->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        regenerate_session();
        set_session_root('user_id', $user['id']);
        set_session_root('username', $user['username']);
        set_session_root('role', $user['role']);
        header("Location: ../Pages/index.php");
    } else {
        header("Location: ../Pages/login.php?error=Invalid credentials");
    }
}

if ($action == 'logout') {
    logout_user();
}
?>