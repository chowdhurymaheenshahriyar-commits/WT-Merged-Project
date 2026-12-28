CREATE DATABASE IF NOT EXISTS eventhub_db;
USE eventhub_db;

CREATE TABLE IF NOT EXISTS users (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(50) NOT NULL,
email VARCHAR(100) NOT NULL UNIQUE,
mobile VARCHAR(11) NOT NULL,
password VARCHAR(255) NOT NULL,
role VARCHAR(20) NOT NULL,
bio VARCHAR(100) NULL,
picture VARCHAR(100) NULL,
status VARCHAR(10) NOT NULL DEFAULT 'active'
);

-- One ready-made admin account. Login: admin@eventhub.com / Admin@1234
INSERT INTO users (name, email, mobile, password, role)
VALUES ('Admin', 'admin@eventhub.com', '01700000000', '$2y$10$nlOMMTxK4j.GYUt8sFxKeezUn.DLGpIfTT55MtciPtMbWvvSBF3u.', 'Admin');
