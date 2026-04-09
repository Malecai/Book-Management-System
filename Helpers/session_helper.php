<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);

function start_secure_session() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function set_session_root($key, $value) {
    $_SESSION[$key] = $value;
}

function get_session_root($key) {
    return $_SESSION[$key] ?? null;
}

function unset_session_root($key) {
    if (isset($_SESSION[$key])) {
        unset($_SESSION[$key]);
    }
}

function regenerate_session() {
    session_regenerate_id(true);
}

start_secure_session();
?>
