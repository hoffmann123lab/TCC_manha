-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 04/12/2026 às 12:21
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
-- Banco de dados: `sigep_epi`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `cargo`
--

CREATE TABLE `cargo` (
  `id_cargo` int(11) NOT NULL,
  `nome_cargo` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `cargo`
--

INSERT INTO `cargo` (`id_cargo`, `nome_cargo`) VALUES
(1, 'Operador'),
(2, 'Supervisor');

-- --------------------------------------------------------

--
-- Estrutura para tabela `funcionario`
--

CREATE TABLE `funcionario` (
  `id_fun` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `nome_fun` varchar(150) NOT NULL,
  `data_nascimento` date NOT NULL,
  `senha` varchar(255) NOT NULL,
  `tipo` enum('Operador','Supervisor') NOT NULL,
  `idCargo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `funcionario`
--

INSERT INTO `funcionario` (`id_fun`, `email`, `nome_fun`, `data_nascimento`, `senha`, `tipo`, `idCargo`) VALUES
(1, 'admin@sigep.com', 'Administrador', '1996-01-01', '$2y$10$YGzopamkwbtqHuJjZvOjWeZcVMDD0gyhZdwUusr9/V3CggRPTvIRS', 'Supervisor', 2),
(2, 'rafael@sigep.com', 'Rafael', '2006-03-10', '$2y$10$FuOFIlIPW2SRFul1KUg5hefaLN20gq5sySfT8s/qOaSboeg3zpZje', 'Operador', 1),
(3, 'gabriel@sigep.com', 'Gabriel', '2005-04-13', '$2y$10$m97F2o4WXiw07atH84JoUeRM1sNZxjyTVFQZ0SWX3XjvVXDSKWJeO', 'Operador', 1),
(4, 'wilson@sigep.com', 'Wilson', '2008-02-19', '$2y$10$9IrghtEXGaukhpwiBupIJ.41R.ZR41EH3viny0m1ep./U0XdJ5ODu', 'Operador', 1),
(5, 'leticia@sigep.com', 'Leticia', '2007-10-17', '$2y$10$hbh5gnlSFLE2BKfb9n9q4O1glTIRR8xiAIqGy3MK3kDZLFGhKE2s6', 'Operador', 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `planilhas`
--

CREATE TABLE `planilhas` (
  `id_plan` int(11) NOT NULL,
  `idFuncionario` int(11) NOT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  `tipo` varchar(100) DEFAULT NULL,
  `uni_med` varchar(50) DEFAULT NULL,
  `colaborador` varchar(150) DEFAULT NULL,
  `setor` varchar(100) DEFAULT NULL,
  `nome_plan` varchar(150) NOT NULL,
  `produto` varchar(150) DEFAULT NULL,
  `cor` varchar(50) DEFAULT NULL,
  `tamanho` varchar(50) DEFAULT NULL,
  `quantidade` int(11) DEFAULT NULL,
  `entrada` datetime DEFAULT NULL,
  `saida` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `planilhas`
--

INSERT INTO `planilhas` (`id_plan`, `idFuncionario`, `descricao`, `tipo`, `uni_med`, `colaborador`, `setor`, `nome_plan`, `produto`, `cor`, `tamanho`, `quantidade`, `entrada`, `saida`) VALUES
(1, 2, 'Proteção dos olhos e face', 'Facial', 'un', 'André Martins', 'Soldagem', 'Planilha_EPIs_Soldagem.xlsx', 'Máscara de solda', 'Preto', 'Único', 8, '2026-12-04 08:09:26', NULL),
(2, 2, 'Proteção contra calor e abrasão', 'Luva', 'par', 'Sofia Castro', 'Soldagem', 'Planilha_EPIs_Soldagem.xlsx', 'Luva de raspa', 'Marrom', 'G', 14, '2026-12-04 08:09:26', NULL),
(3, 2, 'Proteção do tronco', 'Vestimenta', 'un', 'André Martins', 'Soldagem', 'Planilha_EPIs_Soldagem.xlsx', 'Avental de raspa', 'Marrom', 'G', 5, '2026-12-04 08:09:26', NULL),
(4, 2, 'Proteção das pernas', 'Vestimenta', 'par', 'Tiago Lopes', 'Soldagem', 'Planilha_EPIs_Soldagem.xlsx', 'Perneira de raspa', 'Marrom', 'Único', 7, '2026-12-04 08:09:26', NULL),
(5, 2, 'Proteção dos braços', 'Vestimenta', 'par', 'Sofia Castro', 'Soldagem', 'Planilha_EPIs_Soldagem.xlsx', 'Mangote de raspa', 'Marrom', 'Único', 9, '2026-12-04 08:09:26', NULL),
(6, 2, 'Proteção respiratória', 'Respiratório', 'un', 'Tiago Lopes', 'Soldagem', 'Planilha_EPIs_Soldagem.xlsx', 'Respirador', 'Cinza', 'Único', 4, '2026-12-04 08:09:26', NULL),
(7, 2, 'Proteção dos pés', 'Calçado', 'par', 'André Martins', 'Soldagem', 'Planilha_EPIs_Soldagem.xlsx', 'Botina de segurança', 'Preto', '43', 10, '2026-12-04 08:09:26', NULL),
(8, 2, 'Redução de ruído', 'Auditivo', 'un', 'Sofia Castro', 'Soldagem', 'Planilha_EPIs_Soldagem.xlsx', 'Protetor auricular', 'Amarelo', 'Único', 2, '2026-12-04 08:09:26', NULL),
(9, 2, 'Aumenta a visibilidade', 'Vestimenta', 'un', 'Diego Santos', 'Logística', 'Planilha_EPIs_Logistica.xlsx', 'Colete refletivo', 'Laranja', 'G', 20, '2026-12-04 08:09:40', NULL),
(10, 2, 'Proteção contra abrasão', 'Luva', 'par', 'Aline Barros', 'Logística', 'Planilha_EPIs_Logistica.xlsx', 'Luva de proteção', 'Cinza', 'M', 15, '2026-12-04 08:09:40', NULL),
(11, 2, 'Proteção dos pés', 'Calçado', 'par', 'Diego Santos', 'Logística', 'Planilha_EPIs_Logistica.xlsx', 'Calçado de segurança', 'Preto', '41', 9, '2026-12-04 08:09:40', NULL),
(12, 2, 'Apoio em atividades de movimentação', 'Ergonômico', 'un', 'Bruno Carvalho', 'Logística', 'Planilha_EPIs_Logistica.xlsx', 'Cinta ergonômica', 'Preto', 'G', 4, '2026-12-04 08:09:40', NULL),
(13, 2, 'Proteção da cabeça', 'Capacete', 'un', 'Aline Barros', 'Logística', 'Planilha_EPIs_Logistica.xlsx', 'Capacete de segurança', 'Azul', 'Único', 11, '2026-12-04 08:09:40', NULL),
(14, 2, 'Redução de ruído', 'Auditivo', 'un', 'Bruno Carvalho', 'Logística', 'Planilha_EPIs_Logistica.xlsx', 'Protetor auricular', 'Amarelo', 'Único', 28, '2026-12-04 08:09:40', NULL),
(15, 2, 'Proteção dos olhos', 'Óculos', 'un', 'Diego Santos', 'Logística', 'Planilha_EPIs_Logistica.xlsx', 'Óculos de proteção', 'Incolor', 'Único', 13, '2026-12-04 08:09:40', NULL),
(16, 2, 'Proteção contra cortes', 'Luva', 'par', 'Aline Barros', 'Logística', 'Planilha_EPIs_Logistica.xlsx', 'Luva anticorte', 'Preto', 'G', 6, '2026-12-04 08:09:40', NULL),
(17, 4, 'Proteção das mãos', 'Luva', 'par', 'Patrícia Gomes', 'Limpeza', 'Planilha_EPIs_Limpeza.xlsx', 'Luva de PVC', 'Verde', 'G', 16, '2026-12-04 08:10:17', NULL),
(18, 4, 'Proteção dos pés', 'Calçado', 'par', 'Eduardo Silva', 'Limpeza', 'Planilha_EPIs_Limpeza.xlsx', 'Bota impermeável', 'Preto', '38', 7, '2026-12-04 08:10:17', NULL),
(19, 4, 'Proteção contra respingos', 'Óculos', 'un', 'Patrícia Gomes', 'Limpeza', 'Planilha_EPIs_Limpeza.xlsx', 'Óculos de proteção', 'Incolor', 'Único', 12, '2026-12-04 08:10:17', NULL),
(20, 4, 'Proteção do corpo', 'Vestimenta', 'un', 'Renata Oliveira', 'Limpeza', 'Planilha_EPIs_Limpeza.xlsx', 'Avental impermeável', 'Azul', 'M', 10, '2026-12-04 08:10:17', NULL),
(21, 4, 'Proteção respiratória', 'Respiratório', 'un', 'Eduardo Silva', 'Limpeza', 'Planilha_EPIs_Limpeza.xlsx', 'Máscara PFF2', 'Branco', 'Único', 3, '2026-12-04 08:10:17', NULL),
(22, 4, 'Proteção da face', 'Facial', 'un', 'Renata Oliveira', 'Limpeza', 'Planilha_EPIs_Limpeza.xlsx', 'Protetor facial', 'Transparente', 'Único', 6, '2026-12-04 08:10:17', NULL),
(23, 4, 'Proteção das mãos', 'Luva', 'par', 'Patrícia Gomes', 'Limpeza', 'Planilha_EPIs_Limpeza.xlsx', 'Luva nitrílica', 'Azul', 'M', 20, '2026-12-04 08:10:17', NULL),
(24, 4, 'Proteção dos pés', 'Calçado', 'par', 'Eduardo Silva', 'Limpeza', 'Planilha_EPIs_Limpeza.xlsx', 'Calçado antiderrapante', 'Preto', '40', 5, '2026-12-04 08:10:17', NULL),
(25, 4, 'Proteção do tronco', 'Vestimenta', 'un', 'Camila Rocha', 'Laboratório', 'Planilha_EPIs_Laboratorio.xlsx', 'Jaleco', 'Branco', 'M', 14, '2026-12-04 08:10:30', NULL),
(26, 4, 'Proteção dos olhos', 'Óculos', 'un', 'Felipe Nunes', 'Laboratório', 'Planilha_EPIs_Laboratorio.xlsx', 'Óculos ampla visão', 'Incolor', 'Único', 9, '2026-12-04 08:10:30', NULL),
(27, 4, 'Proteção contra agentes químicos', 'Luva', 'caixa', 'Camila Rocha', 'Laboratório', 'Planilha_EPIs_Laboratorio.xlsx', 'Luva nitrílica', 'Azul', 'M', 6, '2026-12-04 08:10:30', NULL),
(28, 4, 'Proteção respiratória', 'Respiratório', 'un', 'Isabela Mendes', 'Laboratório', 'Planilha_EPIs_Laboratorio.xlsx', 'Máscara PFF2', 'Branco', 'Único', 22, '2026-12-04 08:10:30', NULL),
(29, 4, 'Proteção da face', 'Facial', 'un', 'Rafael Alves', 'Laboratório', 'Planilha_EPIs_Laboratorio.xlsx', 'Protetor facial', 'Transparente', 'Único', 5, '2026-12-04 08:10:30', NULL),
(30, 4, 'Proteção contra respingos', 'Vestimenta', 'un', 'Felipe Nunes', 'Laboratório', 'Planilha_EPIs_Laboratorio.xlsx', 'Avental impermeável', 'Azul', 'G', 11, '2026-12-04 08:10:30', NULL),
(31, 4, 'Proteção dos pés', 'Calçado', 'par', 'Isabela Mendes', 'Laboratório', 'Planilha_EPIs_Laboratorio.xlsx', 'Calçado fechado', 'Branco', '39', 13, '2026-12-04 08:10:30', NULL),
(32, 4, 'Proteção contra calor', 'Luva', 'par', 'Rafael Alves', 'Laboratório', 'Planilha_EPIs_Laboratorio.xlsx', 'Luva térmica', 'Cinza', 'M', 4, '2026-12-04 08:10:30', NULL),
(33, 3, 'Proteção da cabeça', 'Capacete', 'un', 'Marcos Almeida', 'Construção', 'Planilha_EPIs_Construcao.xlsx', 'Capacete de segurança', 'Amarelo', 'Único', 18, '2026-12-04 08:11:03', NULL),
(34, 3, 'Proteção contra partículas', 'Óculos', 'un', 'Ana Ribeiro', 'Construção', 'Planilha_EPIs_Construcao.xlsx', 'Óculos de proteção', 'Incolor', 'Único', 24, '2026-12-04 08:11:03', NULL),
(35, 3, 'Proteção das mãos', 'Luva', 'par', 'João Martins', 'Construção', 'Planilha_EPIs_Construcao.xlsx', 'Luva de raspa', 'Cinza', 'G', 12, '2026-12-04 08:11:03', NULL),
(36, 3, 'Calçado com biqueira', 'Calçado', 'par', 'Carlos Souza', 'Construção', 'Planilha_EPIs_Construcao.xlsx', 'Botina de segurança', 'Preto', '42', 8, '2026-12-04 08:11:03', NULL),
(37, 3, 'Redução de ruído', 'Auditivo', 'un', 'Beatriz Lima', 'Construção', 'Planilha_EPIs_Construcao.xlsx', 'Protetor auricular', 'Amarelo', 'Único', 35, '2026-12-04 08:11:03', NULL),
(38, 3, 'Proteção contra quedas', 'Altura', 'un', 'Pedro Costa', 'Construção', 'Planilha_EPIs_Construcao.xlsx', 'Cinto paraquedista', 'Laranja', 'M', 6, '2026-12-04 08:11:03', NULL),
(39, 3, 'Conexão para sistema de altura', 'Altura', 'un', 'Lucas Ferreira', 'Construção', 'Planilha_EPIs_Construcao.xlsx', 'Talabarte duplo', 'Preto', 'Único', 7, '2026-12-04 08:11:03', NULL),
(40, 3, 'Proteção respiratória', 'Respiratório', 'un', 'Marcos Almeida', 'Construção', 'Planilha_EPIs_Construcao.xlsx', 'Máscara PFF2', 'Branco', 'Único', 40, '2026-12-04 08:11:03', NULL),
(41, 3, 'Colete de alta visibilidade', 'Proteção do tronco', 'unidade', 'Eduardo Costa', 'Expedição', 'Planilha_EPIs_Expedicao.xlsx', 'Colete refletivo', 'Amarelo', 'M', 22, '2026-12-04 08:11:15', NULL),
(42, 3, 'Luva para movimentação de materiais', 'Proteção das mãos', 'par', 'Amanda Silva', 'Expedição', 'Planilha_EPIs_Expedicao.xlsx', 'Luva de proteção', 'Cinza', 'G', 30, '2026-12-04 08:11:15', NULL),
(43, 3, 'Calçado de segurança', 'Proteção dos pés', 'par', 'Thiago Oliveira', 'Expedição', 'Planilha_EPIs_Expedicao.xlsx', 'Calçado de segurança', 'Preta', '41', 4, '2026-12-04 08:11:15', NULL),
(44, 3, 'Óculos incolor', 'Proteção dos olhos', 'unidade', 'Leticia Ramos', 'Expedição', 'Planilha_EPIs_Expedicao.xlsx', 'Óculos de proteção', 'Incolor', 'Único', 13, '2026-12-04 08:11:15', NULL),
(45, 3, 'Capacete para proteção da cabeça', 'Proteção da cabeça', 'unidade', 'Mateus Ribeiro', 'Expedição', 'Planilha_EPIs_Expedicao.xlsx', 'Capacete de segurança', 'Branco', 'Único', 9, '2026-12-04 08:11:15', NULL),
(46, 3, 'Protetor auricular tipo concha', 'Proteção auditiva', 'unidade', 'Nicolas Pereira', 'Expedição', 'Planilha_EPIs_Expedicao.xlsx', 'Protetor auricular', 'Azul', 'Único', 6, '2026-12-04 08:11:15', NULL),
(47, 3, 'Acessório de suporte conforme orientação ocupacional', 'Proteção do tronco', 'unidade', 'Helena Souza', 'Expedição', 'Planilha_EPIs_Expedicao.xlsx', 'Cinta ergonômica', 'Preta', 'G', 5, '2026-12-04 08:11:15', NULL),
(48, 3, 'Luva para proteção contra cortes', 'Proteção das mãos', 'par', 'Arthur Mendes', 'Expedição', 'Planilha_EPIs_Expedicao.xlsx', 'Luva anticorte', 'Verde', 'M', 17, '2026-12-04 08:11:15', NULL),
(49, 5, 'Luva para atividades elétricas conforme procedimento', 'Proteção das mãos', 'par', 'Rafael Nunes', 'Manutenção', 'Planilha_EPIs_Manutencao.xlsx', 'Luva isolante', 'Preta', 'M', 7, '2026-12-04 08:11:53', NULL),
(50, 5, 'Óculos de proteção com vedação', 'Proteção dos olhos', 'unidade', 'Camila Dias', 'Manutenção', 'Planilha_EPIs_Manutencao.xlsx', 'Óculos ampla visão', 'Incolor', 'Único', 11, '2026-12-04 08:11:53', NULL),
(51, 5, 'Capacete para proteção da cabeça', 'Proteção da cabeça', 'unidade', 'Bruno Alves', 'Manutenção', 'Planilha_EPIs_Manutencao.xlsx', 'Capacete de segurança', 'Azul', 'Único', 3, '2026-12-04 08:11:53', NULL),
(52, 5, 'Protetor facial para atividades compatíveis', 'Proteção do rosto', 'unidade', 'Larissa Melo', 'Manutenção', 'Planilha_EPIs_Manutencao.xlsx', 'Protetor facial', 'Transparente', 'Único', 5, '2026-12-04 08:11:53', NULL),
(53, 5, 'Calçado de segurança', 'Proteção dos pés', 'par', 'Felipe Souza', 'Manutenção', 'Planilha_EPIs_Manutencao.xlsx', 'Botina de segurança', 'Preta', '42', 10, '2026-12-04 08:11:53', NULL),
(54, 5, 'Respirador reutilizável', 'Proteção respiratória', 'unidade', 'Isabela Rocha', 'Manutenção', 'Planilha_EPIs_Manutencao.xlsx', 'Respirador semifacial', 'Cinza', 'M', 2, '2026-12-04 08:11:53', NULL),
(55, 5, 'Luva de proteção para manuseio', 'Proteção das mãos', 'par', 'Gabriel Lima', 'Manutenção', 'Planilha_EPIs_Manutencao.xlsx', 'Luva de vaqueta', 'Natural', 'G', 14, '2026-12-04 08:11:53', NULL),
(56, 5, 'Colete de alta visibilidade', 'Proteção do tronco', 'unidade', 'Sofia Martins', 'Manutenção', 'Planilha_EPIs_Manutencao.xlsx', 'Colete refletivo', 'Laranja', 'G', 16, '2026-12-04 08:11:53', NULL),
(57, 5, 'Luva de proteção para atividades gerais', 'Proteção das mãos', 'par', 'Ana Souza', 'Produção', 'Planilha_EPIs_Producao.xlsx', 'Luva nitrílica', 'Azul', 'M', 35, '2026-12-04 08:12:03', NULL),
(58, 5, 'Óculos incolor contra partículas', 'Proteção dos olhos', 'unidade', 'Carlos Lima', 'Produção', 'Planilha_EPIs_Producao.xlsx', 'Óculos de proteção', 'Incolor', 'Único', 18, '2026-12-04 08:12:03', NULL),
(59, 5, 'Protetor auricular tipo plug', 'Proteção auditiva', 'unidade', 'Mariana Alves', 'Produção', 'Planilha_EPIs_Producao.xlsx', 'Protetor auricular', 'Laranja', 'Único', 4, '2026-12-04 08:12:03', NULL),
(60, 5, 'Calçado de segurança com biqueira', 'Proteção dos pés', 'par', 'João Mendes', 'Produção', 'Planilha_EPIs_Producao.xlsx', 'Botina de segurança', 'Preta', '40', 12, '2026-12-04 08:12:03', NULL),
(61, 5, 'Máscara para proteção contra poeiras', 'Proteção respiratória', 'unidade', 'Beatriz Rocha', 'Produção', 'Planilha_EPIs_Producao.xlsx', 'Máscara descartável', 'Branca', 'Único', 50, '2026-12-04 08:12:03', NULL),
(62, 5, 'Capacete para proteção da cabeça', 'Proteção da cabeça', 'unidade', 'Pedro Costa', 'Produção', 'Planilha_EPIs_Producao.xlsx', 'Capacete de segurança', 'Amarelo', 'Único', 8, '2026-12-04 08:12:03', NULL),
(63, 5, 'Luva para atividades com abrasão', 'Proteção das mãos', 'par', 'Lucas Martins', 'Produção', 'Planilha_EPIs_Producao.xlsx', 'Luva de raspa', 'Cinza', 'G', 6, '2026-12-04 08:12:03', NULL),
(64, 5, 'Avental impermeável', 'Proteção do tronco', 'unidade', 'Julia Ferreira', 'Produção', 'Planilha_EPIs_Producao.xlsx', 'Avental de PVC', 'Branco', 'G', 9, '2026-12-04 08:12:03', NULL);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `cargo`
--
ALTER TABLE `cargo`
  ADD PRIMARY KEY (`id_cargo`);

--
-- Índices de tabela `funcionario`
--
ALTER TABLE `funcionario`
  ADD PRIMARY KEY (`id_fun`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idCargo` (`idCargo`);

--
-- Índices de tabela `planilhas`
--
ALTER TABLE `planilhas`
  ADD PRIMARY KEY (`id_plan`),
  ADD KEY `idFuncionario` (`idFuncionario`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `cargo`
--
ALTER TABLE `cargo`
  MODIFY `id_cargo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `funcionario`
--
ALTER TABLE `funcionario`
  MODIFY `id_fun` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `planilhas`
--
ALTER TABLE `planilhas`
  MODIFY `id_plan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `funcionario`
--
ALTER TABLE `funcionario`
  ADD CONSTRAINT `funcionario_ibfk_1` FOREIGN KEY (`idCargo`) REFERENCES `cargo` (`id_cargo`);

--
-- Restrições para tabelas `planilhas`
--
ALTER TABLE `planilhas`
  ADD CONSTRAINT `planilhas_ibfk_1` FOREIGN KEY (`idFuncionario`) REFERENCES `funcionario` (`id_fun`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
