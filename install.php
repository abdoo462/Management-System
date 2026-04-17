<?php
require_once 'config.php';

$sql = "
CREATE TABLE IF NOT EXISTS customers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    notes TEXT,
    join_date DATE DEFAULT CURRENT_DATE,
    orders_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    num_garments INT DEFAULT 0,
    height_measure DECIMAL(5,2) DEFAULT 0,
    shoulder_measure DECIMAL(5,2) DEFAULT 0,
    sleeve_length DECIMAL(5,2) DEFAULT 0,
    chest_width DECIMAL(5,2) DEFAULT 0,
    neck_measure DECIMAL(5,2) DEFAULT 0,
    hand_width DECIMAL(5,2) DEFAULT 0,
    hem_width DECIMAL(5,2) DEFAULT 0,
    cuff_length DECIMAL(5,2) DEFAULT 0,
    joint_measure DECIMAL(5,2) DEFAULT 0
);

CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_code VARCHAR(50) UNIQUE NOT NULL,
    customer_code VARCHAR(20) NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    order_date DATE DEFAULT CURRENT_DATE,
    delivery_date DATE,
    work_status ENUM('pending', 'started', 'completed') DEFAULT 'pending',
    notes TEXT,
    paid DECIMAL(10,2) DEFAULT 0,
    total_amount DECIMAL(10,2) DEFAULT 0,
    remaining DECIMAL(10,2) DEFAULT 0,
    num_garments INT DEFAULT 0,
    height_measure DECIMAL(5,2) DEFAULT 0,
    shoulder_measure DECIMAL(5,2) DEFAULT 0,
    sleeve_length DECIMAL(5,2) DEFAULT 0,
    chest_width DECIMAL(5,2) DEFAULT 0,
    neck_measure DECIMAL(5,2) DEFAULT 0,
    hand_width DECIMAL(5,2) DEFAULT 0,
    hem_width DECIMAL(5,2) DEFAULT 0,
    cuff_length DECIMAL(5,2) DEFAULT 0,
    joint_measure DECIMAL(5,2) DEFAULT 0,
    closure_type VARCHAR(20) DEFAULT 'suspend',
    neck_type VARCHAR(20) DEFAULT 'fitness',
    under_neck VARCHAR(20) DEFAULT 'round',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_code) REFERENCES customers(code) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS storage (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_code VARCHAR(50) UNIQUE NOT NULL,
    order_id INT,
    order_code VARCHAR(50),
    customer_code VARCHAR(20),
    customer_name VARCHAR(100),
    date_completed DATE DEFAULT CURRENT_DATE,
    note TEXT NOT NULL,
    measurements TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL
);
";

if ($conn->multi_query($sql)) {
    echo "تم إنشاء الجداول بنجاح!";
} else {
    echo "خطأ: " . $conn->error;
}
?>