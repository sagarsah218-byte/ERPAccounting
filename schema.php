<?php
function schema(): string {
    return <<<SQL
CREATE TABLE IF NOT EXISTS ledger (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ledger_name VARCHAR(200) NOT NULL,
    ledger_group VARCHAR(100) DEFAULT 'Sundry Debtors',
    opening_balance DECIMAL(18,2) DEFAULT 0.00,
    dr_cr ENUM('DR','CR') DEFAULT 'DR',
    created_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_ledger_name (ledger_name)
);

CREATE TABLE IF NOT EXISTS vouchers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    voucher_no VARCHAR(50) NOT NULL,
    voucher_type ENUM('CONTRA','PAYMENT','RECEIPT','JOURNAL','SALES','PURCHASE') DEFAULT 'JOURNAL',
    voucher_date DATE NOT NULL,
    narration VARCHAR(500),
    total_amount DECIMAL(18,2) NOT NULL DEFAULT 0.00,
    UNIQUE KEY uq_voucher_no (voucher_no)
);

CREATE TABLE IF NOT EXISTS voucher_lines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    voucher_id INT NOT NULL,
    ledger_id INT NOT NULL,
    dr_amount DECIMAL(18,2) DEFAULT 0.00,
    cr_amount DECIMAL(18,2) DEFAULT 0.00,
    FOREIGN KEY (voucher_id) REFERENCES vouchers(id) ON DELETE CASCADE,
    FOREIGN KEY (ledger_id) REFERENCES ledger(id) ON DELETE RESTRICT
);

INSERT IGNORE INTO ledger(ledger_name,ledger_group,opening_balance,dr_cr) VALUES
('Cash', 'Cash-in-Hand', 0, 'DR'),
('Bank', 'Bank Accounts', 0, 'DR'),
('Sales', 'Sales Accounts', 0, 'CR'),
('Purchase', 'Purchase Accounts', 0, 'DR');

CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS account_groups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    group_name VARCHAR(100) NOT NULL,
    primary_group VARCHAR(100) DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS account_subgroups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subgroup_name VARCHAR(100) NOT NULL,
    group_id INT NOT NULL,
    FOREIGN KEY (group_id) REFERENCES account_groups(id)
);

SQL;
}
