CREATE DATABASE IF NOT EXISTS ecommerce;
USE ecommerce;

DROP TABLE IF EXISTS products;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) NOT NULL
);

-- Phones List
INSERT INTO products (name, price, image) VALUES
('iPhone 14 Pro', 1200.00, 'images/iphone14pro.jpg'),
('iPhone 13', 950.00, 'images/iphone13.jpg'),
('iPhone SE (2022)', 600.00, 'images/iphone_se.jpg'),
('Samsung Galaxy S23', 1100.00, 'images/samsung_s23.jpg'),
('Samsung Galaxy A54', 480.00, 'images/samsung_a54.jpg'),
('Samsung Galaxy Z Fold 4', 1700.00, 'images/samsung_zfold4.jpg'),
('Huawei P50 Pro', 880.00, 'images/huawei_p50.jpg'),
('Huawei Mate 40 Pro', 1050.00, 'images/huawei_mate40.jpg'),
('Xiaomi Mi 13', 720.00, 'images/xiaomi13.jpg'),
('Xiaomi Redmi Note 12', 350.00, 'images/redmi_note12.jpg'),
('Google Pixel 7 Pro', 899.00, 'images/pixel7pro.jpg'),
('Google Pixel 6a', 450.00, 'images/pixel6a.jpg'),
('OnePlus 11', 799.00, 'images/oneplus11.jpg'),
('OnePlus Nord 2T', 399.00, 'images/oneplus_nord2t.jpg');
