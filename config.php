<?php
// ---- UPDATE THESE ----
const DB_HOST = '127.0.0.1';
const DB_USER = 'root';
const DB_PASS = '';
const PMS_DB  = 'pms';   // central master

// single PDO factory; when $dbname omitted => PMS DB
function pdo(string $dbname = PMS_DB): PDO {
    $dsn = "mysql:host=".DB_HOST.";dbname={$dbname};charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::MYSQL_ATTR_MULTI_STATEMENTS => true, // we will run multi-queries for schema
    ]);
    return $pdo;
}

function pdo_root(): PDO {
    // connect without db (for CREATE DATABASE)
    $dsn = "mysql:host=".DB_HOST.";charset=utf8mb4";
    return new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::MYSQL_ATTR_MULTI_STATEMENTS => true,
    ]);
}

session_start();

function require_login() {
    if (empty($_SESSION['uid'])) {
        header('Location: index.php'); exit;
    }
}
