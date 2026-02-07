<?php

// install.php - Run this once to set up the database

require_once 'config.php';

// Create tables

$tables = [

    "CREATE TABLE IF NOT EXISTS users (

        id INT AUTO_INCREMENT PRIMARY KEY,

        name VARCHAR(100) NOT NULL,

        email VARCHAR(100) UNIQUE NOT NULL,

        password VARCHAR(255) NOT NULL,

        role ENUM('user', 'publisher', 'admin') DEFAULT 'user',

        status TINYINT DEFAULT 1,

        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

    )",

    

    "CREATE TABLE IF NOT EXISTS apps (

        id INT AUTO_INCREMENT PRIMARY KEY,

        title VARCHAR(255) NOT NULL,

        icon VARCHAR(255),

        screenshots TEXT,

        category INT,

        version VARCHAR(20),

        size VARCHAR(20),

        description TEXT,

        publisher_id INT,

        drive_link VARCHAR(500),

        status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',

        downloads INT DEFAULT 0,

        is_featured TINYINT DEFAULT 0,

        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

        FOREIGN KEY (publisher_id) REFERENCES users(id)

    )",

    

    "CREATE TABLE IF NOT EXISTS categories (

        id INT AUTO_INCREMENT PRIMARY KEY,

        name VARCHAR(100) UNIQUE NOT NULL

    )",

    

    "CREATE TABLE IF NOT EXISTS reviews (

        id INT AUTO_INCREMENT PRIMARY KEY,

        user_id INT,

        app_id INT,

        rating INT CHECK (rating >= 1 AND rating <= 5),

        comment TEXT,

        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

        FOREIGN KEY (user_id) REFERENCES users(id),

        FOREIGN KEY (app_id) REFERENCES apps(id)

    )",

    

    "CREATE TABLE IF NOT EXISTS settings (

        id INT AUTO_INCREMENT PRIMARY KEY,

        site_name VARCHAR(100) DEFAULT 'BWM App Store',

        logo VARCHAR(255),

        banner_image VARCHAR(255),

        featured_app_id INT,

        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

    )"

];

// Execute table creation

foreach ($tables as $table) {

    if ($conn->query($table) === TRUE) {

        echo "Table created successfully<br>";

    } else {

        echo "Error creating table: " . $conn->error . "<br>";

    }

}

// Insert default categories

$categories = ['Games', 'Productivity', 'Education', 'Entertainment', 'Social', 'Utilities'];

foreach ($categories as $category) {

    $sql = "INSERT IGNORE INTO categories (name) VALUES (?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $category);

    $stmt->execute();

}

// Insert default admin user

$admin_password = password_hash('admin123', PASSWORD_DEFAULT);

$sql = "INSERT IGNORE INTO users (name, email, password, role) VALUES ('Admin', 'admin@bwm.com', ?, 'admin')";

$stmt = $conn->prepare($sql);

$stmt->bind_param("s", $admin_password);

$stmt->execute();

// Insert default settings

$sql = "INSERT IGNORE INTO settings (site_name) VALUES ('BWM App Store')";

$conn->query($sql);

echo "Installation completed successfully! <a href='index.php'>Go to App Store</a>";

?>
