<?php
    $connection = new mysqli('localhost', 'root', '', 'book_db', 3307);

    if($connection->connect_error) {
        die('connection failed: ' . $connection->connect_error);
    }

    $connection->set_charset('utf8mb4');
?>