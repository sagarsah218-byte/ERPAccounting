<?php
require_once 'config.php';

try {
    // create PMS DB if not exists
    $root = pdo_root();
    $root->exec("CREATE DATABASE IF NOT EXISTS `".PMS_DB."` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");

    $db = pdo(); // PMS

    // USERS
    $db->exec("
        CREATE TABLE IF NOT EXISTS users (
            user_id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            role VARCHAR(20) NOT NULL DEFAULT 'admin',
            created_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
    ");

    // COMPANIES
    $db->exec("
        CREATE TABLE IF NOT EXISTS companies (
            company_id INT AUTO_INCREMENT PRIMARY KEY,
            initial VARCHAR(10) NOT NULL,
            name VARCHAR(120) NOT NULL,
            physical_year VARCHAR(20) NOT NULL,
            start_date DATE NOT NULL,
            end_date DATE NOT NULL,
            db_name VARCHAR(100) NOT NULL UNIQUE,
            logo_path VARCHAR(255) NULL,
            created_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
    ");

    // USER-COMPANY RIGHTS
    $db->exec("
        CREATE TABLE IF NOT EXISTS user_company_rights (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            company_id INT NOT NULL,
            can_access TINYINT(1) DEFAULT 1,
            FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
            FOREIGN KEY (company_id) REFERENCES companies(company_id) ON DELETE CASCADE
        );
    ");

    // seed admin if not exists (user: admin / pass: admin123)
    $stmt = $db->prepare("SELECT COUNT(*) c FROM users WHERE username='admin'");
    $stmt->execute();
    if ($stmt->fetch()['c'] == 0) {
        $hash = password_hash('admin123', PASSWORD_BCRYPT);
        $ins = $db->prepare("INSERT INTO users(username,password_hash,role) VALUES('admin', ?, 'admin')");
        $ins->execute([$hash]);
    }

    echo "✅ PMS ready. Login: admin / admin123<br><a href='index.php'>Go to login</a>";
} catch (Throwable $e) {
    http_response_code(500);
    echo "Error: ".$e->getMessage();
}
