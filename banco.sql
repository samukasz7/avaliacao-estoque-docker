CREATE DATABASE IF NOT EXISTS db_estoque_ti;
USE db_estoque_ti;

CREATE TABLE IF NOT EXISTS equipamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patrimonio VARCHAR(30) NOT NULL,
    descricao VARCHAR(100) NOT NULL,
    laboratorio VARCHAR(50) NOT NULL,
    quantidade INT NOT NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO equipamentos (patrimonio, descricao, laboratorio, quantidade) VALUES
('PAT-1001', 'Switch Gerenciável 24 Portas', 'Lab Redes 01', 2),
('PAT-1002', 'Kit Arduino Uno R3 + Sensores', 'Sala Maker', 15),
('PAT-1003', 'Monitor LED 24 Polegadas', 'Lab Informática 02', 20);
