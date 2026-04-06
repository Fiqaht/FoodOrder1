<?php
// Database configuration for MySQL (XAMPP/WAMP)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'food_ordering_db');

function getDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("<div style='font-family:sans-serif;padding:2rem;color:#991b1b;background:#fee2e2;border-radius:1rem;margin:2rem;'>
            <strong>Database Connection Failed:</strong> " . $conn->connect_error . "
            <br><small>Pastikan XAMPP MySQL running dan database <b>food_ordering_db</b> dah create.</small>
        </div>");
    }
    $conn->set_charset("utf8mb4");
    return $conn;
}
?>
