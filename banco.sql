CREATE DATABASE IF NOT EXISTS sistema_entregas CHARACTER SET utf8mb4;
USE sistema_entregas;
CREATE TABLE IF NOT EXISTS sistema_entregas.usuarios (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(200) NOT NULL,
 email VARCHAR(200) NOT NULL UNIQUE,
 senha VARCHAR(64) NOT NULL,
 tipo ENUM('consumidor','entregador','gerente') NOT NULL
);
CREATE TABLE IF NOT EXISTS sistema_entregas.entregas (
 id INT AUTO_INCREMENT PRIMARY KEY,
 id_consumidor INT NOT NULL,
 id_entregador INT DEFAULT NULL,
 largura DECIMAL(10,2) NOT NULL,
 altura DECIMAL(10,2) NOT NULL,
 profundidade DECIMAL(10,2) NOT NULL,
 peso DECIMAL(10,2) NOT NULL,
 sensivel TINYINT NOT NULL,
 status ENUM('disponivel','em_rota','entregue','cancelado') NOT NULL DEFAULT 'disponivel',
 FOREIGN KEY (id_consumidor) REFERENCES sistema_entregas.usuarios(id),
 FOREIGN KEY (id_entregador) REFERENCES sistema_entregas.usuarios(id)
);
