<?php
require_once 'config.php';
session_start();

$db = pdo();

// Default user creation - sirf tab jab 'admin' user exist nahi karta
try {
    $stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE username = ?");
    $stmt->execute(['admin']);
    if ($stmt->fetchColumn() == 0) {
        $default_pass = 'admin123';
        $hash = password_hash($default_pass, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
        $stmt->execute(['admin', $hash]);
        // Optional: debug message
        // echo "Default user 'admin' created with password 'admin123'.<br>";
    }
} catch (PDOException $e) {
    echo "Error while creating default user: " . $e->getMessage();
    exit;
}

// Login handling
if (isset($_POST['login'])) {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$u]);
    $user = $stmt->fetch();
    if ($user && password_verify($p, $user['password_hash'])) {
        $_SESSION['uid'] = $user['user_id'];
        $_SESSION['uname'] = $user['username'];
        header('Location: companies_list.php');
        exit;
    } else {
        // Login failed - redirect back to login page
        header('Location: index.php');
        exit;
    }
}

// Logout handling
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}
