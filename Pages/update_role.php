<?php
require_once __DIR__ . '/../Config/db.php';
require_once __DIR__ . '/../Helpers/authentication.php';

check_login();

$currentUser = get_current_user_data();
if ($currentUser['role'] !== 'admin') {
    header("Location: /index.php?error=Unauthorized access");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $target_user_id = (int)$_POST['user_id'];
    $new_role = trim($_POST['new_role']);

    if ($target_user_id === (int)$currentUser['id']) {
        header("Location: /users.php?error=You cannot change your own role");
        exit();
    }

    if ($new_role !== 'admin' && $new_role !== 'staff') {
        header("Location: /users.php?error=Invalid role selected");
        exit();
    }

    $sql = "UPDATE users SET role = ? WHERE id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("si", $new_role, $target_user_id);

    if ($stmt->execute()) {
        header("Location: /users.php?message=Role updated successfully");
        exit();
    } else {
        header("Location: /users.php?error=Database error: " . $connection->error);
        exit();
    }
} else {
    header("Location: /users.php");
    exit();
}
?>
