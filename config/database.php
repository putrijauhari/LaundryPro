<?php

function getConnection(): mysqli
{
    $host = '127.0.0.1';
    $user = 'root';
    $password = '';
    $database = 'laundry_db';

    $connection = new mysqli($host, $user, $password, $database);

    if ($connection->connect_error) {
        throw new RuntimeException('Koneksi database gagal: ' . $connection->connect_error);
    }

    $connection->set_charset('utf8mb4');

    return $connection;
}

function createDatabaseIfNotExists(): void
{
    $connection = new mysqli('127.0.0.1', 'root', '');

    if ($connection->connect_error) {
        throw new RuntimeException('Koneksi server MySQL gagal: ' . $connection->connect_error);
    }

    $connection->query("CREATE DATABASE IF NOT EXISTS laundry_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $connection->close();
}

function initSchema(): void
{
    createDatabaseIfNotExists();

    $connection = getConnection();

    $sql = "
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            phone VARCHAR(30) DEFAULT NULL,
            password VARCHAR(255) NOT NULL,
            role ENUM('admin','user') NOT NULL DEFAULT 'user',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE IF NOT EXISTS packages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            price_per_kg DECIMAL(10,2) NOT NULL DEFAULT 0,
            description TEXT DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE IF NOT EXISTS orders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            package_id INT NOT NULL,
            weight DECIMAL(8,2) NOT NULL DEFAULT 0,
            total_price DECIMAL(12,2) NOT NULL DEFAULT 0,
            status VARCHAR(30) NOT NULL DEFAULT 'menunggu',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id),
            FOREIGN KEY (package_id) REFERENCES packages(id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE IF NOT EXISTS payments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_id INT NOT NULL UNIQUE,
            transaction_id VARCHAR(100) DEFAULT NULL,
            payment_method VARCHAR(50) DEFAULT NULL,
            amount DECIMAL(12,2) NOT NULL DEFAULT 0,
            payment_status VARCHAR(30) NOT NULL DEFAULT 'pending',
            payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (order_id) REFERENCES orders(id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

        CREATE TABLE IF NOT EXISTS settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            app_name VARCHAR(150) NOT NULL,
            address VARCHAR(255) DEFAULT NULL,
            phone VARCHAR(30) DEFAULT NULL,
            logo VARCHAR(255) DEFAULT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";

    if (!$connection->multi_query($sql)) {
        throw new RuntimeException('Gagal membuat skema: ' . $connection->error);
    }

    do {
        if ($result = $connection->store_result()) {
            $result->free();
        }
    } while ($connection->more_results() && $connection->next_result());

    $connection->close();
}
