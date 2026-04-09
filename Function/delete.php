<?php
    require_once __DIR__ . '/../Config/db.php';
    require_once __DIR__ . '/../Config/auth_helper.php';
    check_login();

    if (get_session_root('role') !== 'admin') {
    header("Location: ../Pages/index.php?error=Access denied. Only admins can delete records.");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $connection->prepare("DELETE FROM books WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
header("Location: ../Pages/index.php");
exit();
?>