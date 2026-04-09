<?php
require_once __DIR__ . '/session_helper.php';

function check_login() {
    if (!get_session_root('user_id')) {
        header("Location: ../Pages/login.php");
        exit();
    }
}

function get_current_user_data() {
    return [
        'id' => get_session_root('user_id'),
        'username' => get_session_root('username'),
        'role' => get_session_root('role'),
        'full_name' => get_session_root('full_name')
    ];
}

function logout_user() {
    $_SESSION = array();
    regenerate_session();
    session_destroy();
    header("Location: ../Pages/login.php?message=Logged out successfully");
    exit();
}
?>
