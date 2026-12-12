CREATE DATABASE IF NOT EXISTS tp_php CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE tp_php;
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- Créez vos comptes via register.php (le mot de passe est haché avec password_hash)
