-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 07/05/2025 às 02:47
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `apae`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `administrador`
--

CREATE TABLE `administrador` (
  `cpf` int(14) NOT NULL,
  `nome` varchar(200) NOT NULL,
  `sobrenome` varchar(200) NOT NULL,
  `dtnasc` date NOT NULL,
  `endereco` varchar(200) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `email` varchar(200) NOT NULL,
  `senha` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `administrador`
--

INSERT INTO `administrador` (`cpf`, `nome`, `sobrenome`, `dtnasc`, `endereco`, `telefone`, `email`, `senha`) VALUES
(0, 'Patricia', 'Rodrigues', '1987-10-30', 'Rua Pássaros, 70', '11900000000', 'patricia.rodrigues@gmail.com', 'senha123'),
(111111, 'Lucas', 'Pereira', '1990-05-20', 'Rua das Acácias, 123', '11999990000', 'lucas.pereira@gmail.com', 'senha123'),
(222222, 'Mariana', 'Silva', '1985-07-14', 'Av. Paulista, 500', '11988880000', 'mariana.silva@gmail.com', 'senha123'),
(333333, 'Bruno', 'Oliveira', '1992-11-22', 'Rua Verde, 85', '11977770000', 'bruno.oliveira@gmail.com', 'senha123'),
(444444, 'Fernanda', 'Costa', '1996-09-05', 'Av. Brasil, 1020', '11966660000', 'fernanda.costa@gmail.com', 'senha123'),
(555555, 'Ricardo', 'Souza', '1988-03-10', 'Rua Azul, 300', '11955550000', 'ricardo.souza@gmail.com', 'senha123'),
(666666, 'Aline', 'Almeida', '1991-12-18', 'Rua Central, 400', '11944440000', 'aline.almeida@gmail.com', 'senha123'),
(777777, 'Daniel', 'Martins', '1995-06-02', 'Rua Nova, 50', '11933330000', 'daniel.martins@gmail.com', 'senha123'),
(888888, 'Juliana', 'Lima', '1994-08-09', 'Av. Principal, 890', '11922220000', 'juliana.lima@gmail.com', 'senha123'),
(999999, 'Felipe', 'Ferreira', '1993-01-25', 'Rua Bela, 150', '11911110000', 'felipe.ferreira@gmail.com', 'senha123');

-- --------------------------------------------------------

--
-- Estrutura para tabela `area`
--

CREATE TABLE `area` (
  `codigo` int(11) NOT NULL,
  `area` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `area`
--

INSERT INTO `area` (`codigo`, `area`) VALUES
(1, 'Frios'),
(2, 'Açougue'),
(3, 'Verduras'),
(4, 'Higiene Pessoal'),
(5, 'Limpeza'),
(6, 'Descartaveis'),
(7, 'Frutas'),
(8, 'Outro');

-- --------------------------------------------------------

--
-- Estrutura para tabela `cardapiomanha`
--

CREATE TABLE `cardapiomanha` (
  `codigo` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `produto` int(11) NOT NULL,
  `unidade` int(11) NOT NULL,
  `quantidade` float NOT NULL,
  `qtdeprato` float NOT NULL,
  `valorunidade` decimal(10,2) DEFAULT NULL,
  `valorprato` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `cardapiomanha`
--

INSERT INTO `cardapiomanha` (`codigo`, `nome`, `produto`, `unidade`, `quantidade`, `qtdeprato`, `valorunidade`, `valorprato`) VALUES
(9, 'Bife', 2, 1, 5, 0.3, 29.90, 0.00),
(10, 'Milanesa', 2, 2, 25, 1, 20.00, 0.80),
(11, 'Parmegiana', 2, 2, 20, 0.2, 59.90, 0.60);

-- --------------------------------------------------------

--
-- Estrutura para tabela `cardapiotarde`
--

CREATE TABLE `cardapiotarde` (
  `codigo` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `produto` int(11) NOT NULL,
  `quantidade` float NOT NULL,
  `unidade` int(11) NOT NULL,
  `qtdeprato` float NOT NULL,
  `valorunidade` decimal(10,2) DEFAULT NULL,
  `valorprato` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `cardapiotarde`
--

INSERT INTO `cardapiotarde` (`codigo`, `nome`, `produto`, `quantidade`, `unidade`, `qtdeprato`, `valorunidade`, `valorprato`) VALUES
(2, 'Milanesa', 2, 25, 2, 1, 20.00, 0.80),
(3, 'Milanesa', 2, 25, 2, 1, 20.00, 0.80),
(4, 'Parmegiana', 2, 20, 2, 0.2, 59.90, 0.60);

-- --------------------------------------------------------

--
-- Estrutura para tabela `contador`
--

CREATE TABLE `contador` (
  `cpf` varchar(14) NOT NULL,
  `nome` varchar(200) NOT NULL,
  `sobrenome` varchar(200) NOT NULL,
  `dtnasc` date NOT NULL,
  `endereco` varchar(200) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `email` varchar(200) NOT NULL,
  `senha` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `contador`
--

INSERT INTO `contador` (`cpf`, `nome`, `sobrenome`, `dtnasc`, `endereco`, `telefone`, `email`, `senha`) VALUES
('012.345.678', 'Tatiane', 'Batista', '1991-11-03', 'Rua das Pedras, 250', '11999989999', 'tatiane.batista@gmail.com', 'senha123'),
('012.345.678-99', 'Tatiane', 'Batista', '1991-11-03', 'Rua das Pedras, 250', '11999989999', 'tatiane.batista@gmail.com', 'senha123'),
('123.456.789', 'Carlos', 'Mendes', '1980-05-15', 'Rua das Palmeiras, 12', '11999998888', 'carlos.mendes@gmail.com', 'senha123'),
('123.456.789-00', 'Carlos', 'Mendes', '1980-05-15', 'Rua das Palmeiras, 12', '11999998888', 'carlos.mendes@gmail.com', 'senha123'),
('234.567.890', 'Roberta', 'Azevedo', '1985-07-20', 'Av. das Flores, 300', '11999997777', 'roberta.azevedo@gmail.com', 'senha123'),
('234.567.890-11', 'Roberta', 'Azevedo', '1985-07-20', 'Av. das Flores, 300', '11999997777', 'roberta.azevedo@gmail.com', 'senha123'),
('345.678.901', 'Eduardo', 'Cavalcante', '1979-09-30', 'Rua Cristalina, 89', '11999996666', 'eduardo.cavalcante@gmail.com', 'senha123'),
('345.678.901-22', 'Eduardo', 'Cavalcante', '1979-09-30', 'Rua Cristalina, 89', '11999996666', 'eduardo.cavalcante@gmail.com', 'senha123'),
('456.789.012', 'Isabela', 'Andrade', '1990-01-11', 'Rua União, 456', '11999995555', 'isabela.andrade@gmail.com', 'senha123'),
('456.789.012-33', 'Isabela', 'Andrade', '1990-01-11', 'Rua União, 456', '11999995555', 'isabela.andrade@gmail.com', 'senha123'),
('567.890.123', 'Marcos', 'Ferraz', '1988-04-25', 'Rua Vitória, 900', '11999994444', 'marcos.ferraz@gmail.com', 'senha123'),
('567.890.123-44', 'Marcos', 'Ferraz', '1988-04-25', 'Rua Vitória, 900', '11999994444', 'marcos.ferraz@gmail.com', 'senha123'),
('678.901.234', 'Lívia', 'Moraes', '1992-12-10', 'Av. Central, 1320', '11999993333', 'livia.moraes@gmail.com', 'senha123'),
('678.901.234-55', 'Lívia', 'Moraes', '1992-12-10', 'Av. Central, 1320', '11999993333', 'livia.moraes@gmail.com', 'senha123'),
('789.012.345', 'Paulo', 'Gomes', '1987-06-05', 'Rua Bom Jesus, 321', '11999992222', 'paulo.gomes@gmail.com', 'senha123'),
('789.012.345-66', 'Paulo', 'Gomes', '1987-06-05', 'Rua Bom Jesus, 321', '11999992222', 'paulo.gomes@gmail.com', 'senha123'),
('890.123.456', 'Renata', 'Farias', '1994-02-19', 'Av. Aurora, 720', '11999991111', 'renata.farias@gmail.com', 'senha123'),
('890.123.456-77', 'Renata', 'Farias', '1994-02-19', 'Av. Aurora, 720', '11999991111', 'renata.farias@gmail.com', 'senha123'),
('901.234.567', 'Vitor', 'Cardoso', '1983-03-27', 'Rua Esperança, 400', '11999990000', 'vitor.cardoso@gmail.com', 'senha123'),
('901.234.567-88', 'Vitor', 'Cardoso', '1983-03-27', 'Rua Esperança, 400', '11999990000', 'vitor.cardoso@gmail.com', 'senha123');

-- --------------------------------------------------------

--
-- Estrutura para tabela `cotacao`
--

CREATE TABLE `cotacao` (
  `codigo` int(11) NOT NULL,
  `codigo_semana` int(11) DEFAULT NULL,
  `produto_codigo` int(11) DEFAULT NULL,
  `quantidade` float NOT NULL,
  `unidade_codigo` int(11) NOT NULL,
  `fornecedor_codigo` int(11) DEFAULT NULL,
  `valor` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `cotacao`
--

INSERT INTO `cotacao` (`codigo`, `codigo_semana`, `produto_codigo`, `quantidade`, `unidade_codigo`, `fornecedor_codigo`, `valor`) VALUES
(1, 4, 2, 0, 1, 4, 20.9),
(2, 4, 2, 0, 1, 4, 10.9),
(4, 13, 2, 1, 2, 4, 29),
(5, 14, 4, 10, 1, 4, 23.9),
(7, 4, 2, 10, 1, 1, 20);

-- --------------------------------------------------------

--
-- Estrutura para tabela `fornecedor`
--

CREATE TABLE `fornecedor` (
  `codigo` int(11) NOT NULL,
  `nome` varchar(200) NOT NULL,
  `endereco` varchar(200) NOT NULL,
  `area` varchar(200) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `whatsapp` varchar(20) NOT NULL,
  `email` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `fornecedor`
--

INSERT INTO `fornecedor` (`codigo`, `nome`, `endereco`, `area`, `telefone`, `whatsapp`, `email`) VALUES
(1, 'brunão', 'casa dele', 'Frios', '12131231', '2123123112', 'bruno@gmail.com'),
(4, 'Mercado Estrela', 'Rua', 'Alimenticios', '1237213', '12321321', 'mercado@gmail.com'),
(5, 'Casa da Carne', 'casa', 'Açougue', '12321321', '123213213', 'casa@gmail.com'),
(6, 'Distribuidora Alimentícia São Paulo', 'Av. Paulista, 1000, São Paulo - SP', 'Alimentícios', '1122334455', '11987654321', 'contato@distribuidorasp.com.br'),
(7, 'Frigorífico Boi Gordo', 'Rodovia BR-101, km 205, Rio Grande - RS', 'Açougue', '5333445566', '53988776655', 'vendas@boigordo.com.br'),
(8, 'Hortifruti Natural', 'Rua das Flores, 250, Curitiba - PR', 'Verduras', '4133221100', '41999887766', 'natural@hortifruti.com'),
(9, 'Limpex Produtos de Limpeza', 'Av. Industrial, 500, Belo Horizonte - MG', 'Limpeza', '3133445566', '31977665544', 'vendas@limpex.com.br'),
(10, 'Laticínios Serra Verde', 'Estrada da Serra, 75, Campos do Jordão - SP', 'Frios', '1233556677', '12988776655', 'contato@laticiniossv.com'),
(11, 'Distribuidora de Frutas Tropical', 'Rua dos Coqueiros, 120, Salvador - BA', 'Frutas', '7133445566', '71988776655', 'tropical@frutas.com.br'),
(12, 'Higiene Total', 'Av. Higienópolis, 300, São Paulo - SP', 'Higiene Pessoal', '1122445566', '11988776655', 'sac@higienetotal.com'),
(13, 'Descartáveis Express', 'Rua Comercial, 450, Porto Alegre - RS', 'Descartaveis', '5133221100', '51999887766', 'vendas@descartaveisexpress.com'),
(14, 'Mercado do Bairro', 'Rua Principal, 200, Florianópolis - SC', 'Outro', '4833445566', '48988776655', 'contato@mercadobairro.com'),
(15, 'Atacadão dos Alimentos', 'Av. dos Comerciantes, 1000, Goiânia - GO', 'Alimentícios', '6233445566', '62988776655', 'vendas@atacadaoalimentos.com.br');

-- --------------------------------------------------------

--
-- Estrutura para tabela `nutricionista`
--

CREATE TABLE `nutricionista` (
  `cpf` varchar(14) NOT NULL,
  `crn` varchar(5) NOT NULL,
  `nome` varchar(200) NOT NULL,
  `sobrenome` varchar(200) NOT NULL,
  `dtnasc` date NOT NULL,
  `endereco` varchar(200) NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `email` varchar(200) NOT NULL,
  `senha` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `nutricionista`
--

INSERT INTO `nutricionista` (`cpf`, `crn`, `nome`, `sobrenome`, `dtnasc`, `endereco`, `telefone`, `email`, `senha`) VALUES
('000000', '10010', 'Patricia', 'Rodrigues', '1987-10-30', 'Rua Pássaros, 70', '11900000000', 'patricia.rodrigues@gmail.com', 'senha123'),
('111111', '10001', 'Carla', 'Souza', '1990-05-20', 'Rua das Acácias, 123', '11999990000', 'carla.souza@gmail.com', 'senha123'),
('222222', '10002', 'Mariana', 'Silva', '1985-07-14', 'Av. Paulista, 500', '11988880000', 'mariana.silva@gmail.com', 'senha123'),
('333333', '10003', 'Bruno', 'Oliveira', '1992-11-22', 'Rua Verde, 85', '11977770000', 'bruno.oliveira@gmail.com', 'senha123'),
('444444', '10004', 'Fernanda', 'Costa', '1996-09-05', 'Av. Brasil, 1020', '11966660000', 'fernanda.costa@gmail.com', 'senha123'),
('555555', '10005', 'Ricardo', 'Souza', '1988-03-10', 'Rua Azul, 300', '11955550000', 'ricardo.souza@gmail.com', 'senha123'),
('666666', '10006', 'Aline', 'Almeida', '1991-12-18', 'Rua Central, 400', '11944440000', 'aline.almeida@gmail.com', 'senha123'),
('777777', '10007', 'Daniel', 'Martins', '1995-06-02', 'Rua Nova, 50', '11933330000', 'daniel.martins@gmail.com', 'senha123'),
('888888', '10008', 'Juliana', 'Lima', '1994-08-09', 'Av. Principal, 890', '11922220000', 'juliana.lima@gmail.com', 'senha123'),
('999999', '10009', 'Felipe', 'Ferreira', '1993-01-25', 'Rua Bela, 150', '11911110000', 'felipe.ferreira@gmail.com', 'senha123');

-- --------------------------------------------------------

--
-- Estrutura para tabela `produto`
--

CREATE TABLE `produto` (
  `codigo` int(11) NOT NULL,
  `nome` varchar(200) NOT NULL,
  `area_codigo` int(11) NOT NULL,
  `unidade_codigo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `produto`
--

INSERT INTO `produto` (`codigo`, `nome`, `area_codigo`, `unidade_codigo`) VALUES
(1, 'Presunto', 2, 2),
(2, 'Carne', 2, 2),
(4, 'Ameixa', 1, 1),
(1001, 'Presunto Fatiado', 1, 5),
(1002, 'Picanha Bovina', 2, 2),
(1003, 'Alface Crespa', 3, 3),
(1004, 'Sabonete Neutro', 4, 3),
(1005, 'Detergente Líquido', 5, 1),
(1006, 'Copo Descartável 200ml', 6, 1),
(1007, 'Maçã Fuji', 7, 2),
(1008, 'Saco de Lixo 50L', 5, 6),
(1009, 'Guardanapo de Papel', 6, 4),
(1010, 'Frango Inteiro Congelado', 2, 2);

-- --------------------------------------------------------

--
-- Estrutura para tabela `semanacotacao`
--

CREATE TABLE `semanacotacao` (
  `codigo` int(11) NOT NULL,
  `semanaInicio` date NOT NULL,
  `semanaFim` date NOT NULL,
  `data` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `semanacotacao`
--

INSERT INTO `semanacotacao` (`codigo`, `semanaInicio`, `semanaFim`, `data`) VALUES
(2, '2024-10-01', '2024-10-05', '2024-10-02'),
(3, '2024-10-04', '2024-10-11', '2024-10-05'),
(4, '2024-11-07', '2024-11-22', '2024-11-08'),
(8, '2024-10-23', '2024-10-30', '2024-10-30'),
(9, '2024-10-30', '2024-11-13', '2024-11-06'),
(10, '2024-11-08', '2024-11-15', '2024-11-08'),
(11, '2024-11-08', '2024-11-15', '2024-11-08'),
(12, '2024-11-08', '2024-11-15', '2024-11-08'),
(13, '2024-11-27', '2024-12-05', '2024-11-27'),
(14, '2025-05-06', '2025-05-13', '2025-05-06');

-- --------------------------------------------------------

--
-- Estrutura para tabela `unidade`
--

CREATE TABLE `unidade` (
  `codigo` int(11) NOT NULL,
  `unidade` varchar(50) NOT NULL,
  `sigla` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `unidade`
--

INSERT INTO `unidade` (`codigo`, `unidade`, `sigla`) VALUES
(1, 'Caixa', 'CX'),
(2, 'Quilos', 'KG'),
(3, 'Unidade', 'UN'),
(4, 'Maço', 'MC'),
(5, 'Bandeja', 'BDJ'),
(6, 'Saco', 'SC');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `administrador`
--
ALTER TABLE `administrador`
  ADD PRIMARY KEY (`cpf`);

--
-- Índices de tabela `area`
--
ALTER TABLE `area`
  ADD PRIMARY KEY (`codigo`);

--
-- Índices de tabela `cardapiomanha`
--
ALTER TABLE `cardapiomanha`
  ADD PRIMARY KEY (`codigo`),
  ADD KEY `fk_cardapiomanha_produto` (`produto`),
  ADD KEY `fk_cardapiomanha_unidade` (`unidade`);

--
-- Índices de tabela `cardapiotarde`
--
ALTER TABLE `cardapiotarde`
  ADD PRIMARY KEY (`codigo`),
  ADD KEY `fk_cardapiotarde_produto` (`produto`),
  ADD KEY `fk_cardapiotarde_unidade` (`unidade`);

--
-- Índices de tabela `contador`
--
ALTER TABLE `contador`
  ADD PRIMARY KEY (`cpf`);

--
-- Índices de tabela `cotacao`
--
ALTER TABLE `cotacao`
  ADD PRIMARY KEY (`codigo`),
  ADD KEY `codigo_semana` (`codigo_semana`),
  ADD KEY `produto_codigo` (`produto_codigo`),
  ADD KEY `fornecedor_codigo` (`fornecedor_codigo`),
  ADD KEY `fk_cotacao_unidade_codigo` (`unidade_codigo`);

--
-- Índices de tabela `fornecedor`
--
ALTER TABLE `fornecedor`
  ADD PRIMARY KEY (`codigo`);

--
-- Índices de tabela `nutricionista`
--
ALTER TABLE `nutricionista`
  ADD PRIMARY KEY (`cpf`);

--
-- Índices de tabela `produto`
--
ALTER TABLE `produto`
  ADD PRIMARY KEY (`codigo`),
  ADD KEY `fk_unidade_codigo` (`unidade_codigo`),
  ADD KEY `fk_area_codigo` (`area_codigo`);

--
-- Índices de tabela `semanacotacao`
--
ALTER TABLE `semanacotacao`
  ADD PRIMARY KEY (`codigo`);

--
-- Índices de tabela `unidade`
--
ALTER TABLE `unidade`
  ADD PRIMARY KEY (`codigo`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `area`
--
ALTER TABLE `area`
  MODIFY `codigo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `cardapiomanha`
--
ALTER TABLE `cardapiomanha`
  MODIFY `codigo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de tabela `cardapiotarde`
--
ALTER TABLE `cardapiotarde`
  MODIFY `codigo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `cotacao`
--
ALTER TABLE `cotacao`
  MODIFY `codigo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `fornecedor`
--
ALTER TABLE `fornecedor`
  MODIFY `codigo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de tabela `produto`
--
ALTER TABLE `produto`
  MODIFY `codigo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1011;

--
-- AUTO_INCREMENT de tabela `semanacotacao`
--
ALTER TABLE `semanacotacao`
  MODIFY `codigo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de tabela `unidade`
--
ALTER TABLE `unidade`
  MODIFY `codigo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `cardapiomanha`
--
ALTER TABLE `cardapiomanha`
  ADD CONSTRAINT `fk_cardapiomanha_produto` FOREIGN KEY (`produto`) REFERENCES `produto` (`codigo`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cardapiomanha_unidade` FOREIGN KEY (`unidade`) REFERENCES `unidade` (`codigo`);

--
-- Restrições para tabelas `cardapiotarde`
--
ALTER TABLE `cardapiotarde`
  ADD CONSTRAINT `fk_cardapiotarde_produto` FOREIGN KEY (`produto`) REFERENCES `produto` (`codigo`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cardapiotarde_unidade` FOREIGN KEY (`unidade`) REFERENCES `unidade` (`codigo`);

--
-- Restrições para tabelas `cotacao`
--
ALTER TABLE `cotacao`
  ADD CONSTRAINT `cotacao_ibfk_1` FOREIGN KEY (`codigo_semana`) REFERENCES `semanacotacao` (`codigo`),
  ADD CONSTRAINT `cotacao_ibfk_2` FOREIGN KEY (`produto_codigo`) REFERENCES `produto` (`codigo`),
  ADD CONSTRAINT `cotacao_ibfk_3` FOREIGN KEY (`fornecedor_codigo`) REFERENCES `fornecedor` (`codigo`),
  ADD CONSTRAINT `fk_cotacao_unidade_codigo` FOREIGN KEY (`unidade_codigo`) REFERENCES `unidade` (`codigo`);

--
-- Restrições para tabelas `produto`
--
ALTER TABLE `produto`
  ADD CONSTRAINT `fk_area_codigo` FOREIGN KEY (`area_codigo`) REFERENCES `area` (`codigo`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_unidade_codigo` FOREIGN KEY (`unidade_codigo`) REFERENCES `unidade` (`codigo`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
