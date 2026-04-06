<?php
require_once __DIR__ . '/db.php';

// ── SESSION ──
function startSecureSession() {
    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.cookie_httponly', 1);
        ini_set('session.use_only_cookies', 1);
        ini_set('session.cookie_samesite', 'Strict');
        session_start();
    }
}

function requireLogin() {
    startSecureSession();
    if (!isset($_SESSION['username']) || empty($_SESSION['username'])) {
        header("Location: login.php");
        exit();
    }
}

// ── SANITIZE ──
function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

// ── PASSWORD ──
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// ── MYSQL USER FUNCTIONS ──
function findUser($username) {
    $conn = getDB();
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $user; // null jika tak jumpa
}

function registerUser($username, $password) {
    $conn = getDB();

    // Cek username dah wujud ke tak
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->close();
        $conn->close();
        return false; // Username dah ada
    }
    $stmt->close();

    // Insert user baru dengan hashed password
    $hash = hashPassword($password);
    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hash);
    $result = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $result;
}

// ── CSRF ──
function generateCSRF() {
    startSecureSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCSRF($token) {
    startSecureSession();
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>
