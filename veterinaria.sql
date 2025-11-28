-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 28/11/2025 às 08:52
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
-- Banco de dados: `phpmyadmin`
--

-- Banco de dados: `sistema_diagnostico`
--
CREATE DATABASE IF NOT EXISTS `sistema_diagnostico` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `sistema_diagnostico`;

-- --------------------------------------------------------

--
-- Estrutura para tabela `historico`
--

CREATE TABLE `historico` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `doenca` varchar(255) NOT NULL,
  `sintomas` text NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `pesquisas`
--

CREATE TABLE `pesquisas` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `doenca` varchar(255) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `crm` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `crm`, `email`, `senha`, `criado_em`) VALUES
(1, 'Dr. Teste', 'CRM12345', 'teste@medico.com', '$2y$10$CwTycUXWue0Thq9StjUM0uJ8nK5QX6Q5XyHbZ1u6C8Q4xZGbM4mG6', '2025-09-28 20:11:11'),
(4, 'Evellyn Furtado', '11111', 'evellyn@gmail.com', '$2y$10$srWtRceNTzw8BC/tYRrG9uTOWZUyvlucifFuAtDkEN1pMR4tDXXhm', '2025-09-29 01:10:02');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `historico`
--
ALTER TABLE `historico`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `pesquisas`
--
ALTER TABLE `pesquisas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `crm` (`crm`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `historico`
--
ALTER TABLE `historico`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `pesquisas`
--
ALTER TABLE `pesquisas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `historico`
--
ALTER TABLE `historico`
  ADD CONSTRAINT `historico_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `pesquisas`
--
ALTER TABLE `pesquisas`
  ADD CONSTRAINT `pesquisas_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
--
-- Banco de dados: `test`
--
CREATE DATABASE IF NOT EXISTS `test` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `test`;
--
-- Banco de dados: `veterinaria`
--
CREATE DATABASE IF NOT EXISTS `veterinaria` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `veterinaria`;

-- --------------------------------------------------------

--
-- Estrutura para tabela `animal`
--

CREATE TABLE `animal` (
  `Raca` varchar(50) DEFAULT NULL,
  `Nome` varchar(50) DEFAULT NULL,
  `ID_Animal` int(11) NOT NULL,
  `Idade` int(11) DEFAULT NULL,
  `Sexo` varchar(10) DEFAULT NULL,
  `Especie` varchar(50) DEFAULT NULL,
  `Peso` decimal(5,2) DEFAULT NULL,
  `Observacao` varchar(255) DEFAULT NULL,
  `idDono_animal` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `animal`
--

INSERT INTO `animal` (`Raca`, `Nome`, `ID_Animal`, `Idade`, `Sexo`, `Especie`, `Peso`, `Observacao`, `idDono_animal`) VALUES
('Persa', 'Betty', 2, 5, 'Fêmea', 'Gato', 5.60, 'Alergia leve', 2),
('Persa', 'Jasmin', 4, 5, 'Fêmea', 'Gato', 13.00, 'Ela é pequena', 1),
('Pastor Alemão', 'Elizabeth', 5, 2, 'Fêmea', 'Cachorro', 22.00, 'Ela é grande', 2),
('Persa', 'Taylor', 6, 11, 'Macho', 'Gato', 12.00, 'Ele é agitado.', 1),
('Labrador', 'Justin', 10, 5, 'Macho', 'Cachorro', 50.00, 'come muito', 1),
('Beija-flor', 'Shawn', 17, 11, 'Fêmea', 'Gato', 11.00, 'Ela é pequena', 2),
('Beija-flor', 'Taylor', 20, 5, 'Macho', 'Cachorro', 13.00, 'ela é violenta.', 5),
('Labrador', 'Justin', 21, 2, 'Macho', 'Cachorro', 50.00, 'Ela é pequena', 6),
('golden', 'rex', 22, 2, 'Macho', 'Cachorro', 15.00, '', 1),
('Pinsher', 'Olivia', 23, 2, 'Fêmea', 'Cachorro', 5.00, 'Fofa', 8),
('Siamês', 'Lucas', 24, 5, 'Macho', 'Gato', 3.00, 'Bravo', 8),
('Sem Raça', 'Ana', 25, 5, 'Fêmea', 'Pássaro', 2.00, 'NA', 10),
('NA', 'Jose', 26, 2, 'Macho', 'Hamster', 3.00, 'Fofo', 10);

-- --------------------------------------------------------

--
-- Estrutura para tabela `consulta`
--

CREATE TABLE `consulta` (
  `ID_consulta` int(11) NOT NULL,
  `Data_consulta` date DEFAULT NULL,
  `Procedimento` varchar(100) DEFAULT NULL,
  `Horario` varchar(30) DEFAULT NULL,
  `Observacao` varchar(255) DEFAULT NULL,
  `ID_Animal` int(11) DEFAULT NULL,
  `ID_veterinario` int(11) DEFAULT NULL,
  `Status` enum('Pendente','Aceita','Recusada') DEFAULT 'Pendente',
  `motivo_cancelamento` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `consulta`
--

INSERT INTO `consulta` (`ID_consulta`, `Data_consulta`, `Procedimento`, `Horario`, `Observacao`, `ID_Animal`, `ID_veterinario`, `Status`, `motivo_cancelamento`) VALUES
(2, '2025-11-28', 'Check-up', '14:00', 'Consulta de rotina', 2, 2, '', 'sss'),
(3, '2025-11-30', 'Vacinação', '16', '', 4, NULL, 'Recusada', 'sadsada'),
(4, '2025-11-24', 'Vacinação', '11:00', '', 22, NULL, 'Aceita', 'sdfsdf'),
(5, '2025-11-12', 'Banho e tosa', '16:00', '', 6, NULL, 'Aceita', 'dfsfsf'),
(6, '2025-11-28', 'Vacinação', '15:00', '', 4, NULL, 'Aceita', NULL),
(7, '2025-12-10', 'Retorno', '16:00', '', 10, NULL, '', 'fxdgfsdgd'),
(8, '2025-11-30', 'Vacinação', '16:00', 'brabo', 22, NULL, '', 'aa'),
(9, '2025-11-28', 'Vacinação', '18:00', 'Urgente', 6, NULL, '', 'aaa'),
(10, '2025-11-27', 'Vacinação', '16:00', 'brava', 23, NULL, 'Aceita', NULL),
(11, '2025-11-28', 'Tosse ou resfriado', '16:00', '', 24, NULL, 'Aceita', NULL),
(12, '2025-11-28', 'Exame', '09:00', 'Urgente', 25, NULL, 'Aceita', NULL),
(13, '2025-11-28', 'Retorno', '10:00', '', 26, NULL, 'Aceita', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `dono_animal`
--

CREATE TABLE `dono_animal` (
  `Telefone` varchar(20) DEFAULT NULL,
  `Nome` varchar(80) DEFAULT NULL,
  `ID_Dono_animal` int(11) NOT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `CPF` varchar(14) DEFAULT NULL,
  `Endereco` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `dono_animal`
--

INSERT INTO `dono_animal` (`Telefone`, `Nome`, `ID_Dono_animal`, `Email`, `CPF`, `Endereco`) VALUES
('(11) 9999-8888', 'João', 1, 'joao@email.com', '123.456.789-00', 'Rua das Flores, 100'),
('(11) 7777-6666', 'Maria', 2, 'maria@email.com', '987.654.321-00', 'Av. Central, 200');

-- --------------------------------------------------------

--
-- Estrutura para tabela `funcionario`
--

CREATE TABLE `funcionario` (
  `ID_veterinario` int(11) NOT NULL,
  `CRMV` varchar(20) DEFAULT NULL,
  `Nome` varchar(80) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `Telefone` varchar(20) DEFAULT NULL,
  `Especialidade` varchar(50) DEFAULT NULL,
  `Horario` varchar(30) DEFAULT NULL,
  `Sexo` varchar(10) DEFAULT NULL,
  `Data_Nascimento` date DEFAULT NULL,
  `CPF` varchar(14) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `funcionario`
--

INSERT INTO `funcionario` (`ID_veterinario`, `CRMV`, `Nome`, `Email`, `Telefone`, `Especialidade`, `Horario`, `Sexo`, `Data_Nascimento`, `CPF`) VALUES
(2, '67890-SP', 'Ana Lucia da Silva', 'ana@vet.com', '(11) 97777-6665', 'Cirurgia', '09:00-18:00', NULL, '1990-08-15', '555.666.777-88'),
(6, '67890-SP', 'Carlos Alberto Nunes', 'carlos@vet.com', '(11) 98888-7777', 'Clínico Geral', NULL, 'Masculino', '2025-11-12', '555.666.777-88'),
(7, '', 'João Pedro Martins', 'joaop@vet.com', '12121212', 'Banho e Tosa', NULL, 'Masculino', '1999-05-08', '123.456.789-10'),
(8, '77123-SP', 'Beatriz Moura Santos', 'beatriz@vet.com', '119926415', 'Vacinação', NULL, 'Feminino', '1992-04-14', '666.999.777-75'),
(9, '', 'Ricardo Teixeira Prado', 'ricardo@vet.com', '11997772244', 'Banho e Tosa', NULL, 'Masculino', '1983-10-04', ' 258.369.147-9'),
(10, '88412-SP', 'Juliana Costa Ribeiro', 'juliana.cr@vet.com', '(11) 96444-1122', 'Clínico Geral', NULL, 'Feminino', '1996-05-18', '741.852.963-40');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuario`
--

CREATE TABLE `usuario` (
  `ID_usuario` int(11) NOT NULL,
  `idDono_animal` int(11) DEFAULT NULL,
  `Telefone` varchar(20) DEFAULT NULL,
  `Tipo` varchar(20) DEFAULT NULL,
  `CPF` varchar(14) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `Senha` varchar(255) DEFAULT NULL,
  `Nome` varchar(80) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuario`
--

INSERT INTO `usuario` (`ID_usuario`, `idDono_animal`, `Telefone`, `Tipo`, `CPF`, `Email`, `Senha`, `Nome`) VALUES
(1, NULL, '1111111111', NULL, '1111111111', 'gabi@gmail.com', '$2y$10$Q0VoBwD4xlLA4KyO9MRYduhPl0cuO/qY6qrSIzbI60b09ss36Z8kK', 'Gabriela Romano'),
(2, NULL, '13131313', NULL, '1111111112', 'a@gmail.com', '$2y$10$HeXc0SbvVty8.2c1.9VPSeKtC2uksnRVz4CfFFzux4yF8fxly/5xi', 'Taylor Swift'),
(3, NULL, '12', NULL, '12', 'sofi@gmail.com', '$2y$10$V6UvCH6m.ZBtGpu29KjaUOP6th3eNoHF3bouNL/veaRr0kZBrKG1u', 'Sofia'),
(4, NULL, '13131313', NULL, '1111111112', 'sofia@gmail.com', '$2y$10$py.gB0VTdJqDujXCVGDcmOruBCY7gCfJ7sONV.bl3.ztds96DhUZe', 'Sofia'),
(5, NULL, '13131313', NULL, '1111111111', 'c@gmail.com', '$2y$10$oa6KNb1w6Ja7IufUDvz3P.ur.v4L2ylURG3ux9tYpXzpJyyw0erpq', 'Clara'),
(6, NULL, '13131313', NULL, '1111111111', 'isa@gmail.com', '$2y$10$Iyq2J78cOueOM1B7130BZup3NshnXFD9dXx4rR4v9hGeEuBHmlvfG', 'Isabela'),
(7, NULL, '11999999999', NULL, '00000000000', 'admin@vet.com', '$2y$10$Q0VoBwD4xlLA4KyO9MRYduhPl0cuO/qY6qrSIzbI60b09ss36Z8kK', 'Administrador'),
(8, NULL, '(11) 96585-6499', NULL, '514.428.778-63', 'evellyn@gmail.com', '$2y$10$yFKLBB7WFDmJssuLHgi3veCBGXxwrx2o579IhkDUv2kJDJv1SrLta', 'Evellyn Furtado'),
(9, NULL, '(11) 96585-6499', NULL, '514.428.778-63', 'gabi@email.com', '$2y$10$3trgAVOEylmDzUy11w85luh1LMSImlK2mxuBY1XLOj3DlNj6yVKCi', 'Evellyn Furtado'),
(10, NULL, '(11) 11111-1111', NULL, '555.555.555-55', 'gaelzao@gmail.com', '$2y$10$c7iF7FZ0WDqmFwnHJzCBG.IKUyjuca22N06OTQfBu9toBlJnC6mzy', 'Gael de Oliveira');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `animal`
--
ALTER TABLE `animal`
  ADD PRIMARY KEY (`ID_Animal`),
  ADD KEY `fk_animal_usuario` (`idDono_animal`);

--
-- Índices de tabela `consulta`
--
ALTER TABLE `consulta`
  ADD PRIMARY KEY (`ID_consulta`),
  ADD KEY `fk_consulta_animal` (`ID_Animal`),
  ADD KEY `fk_consulta_funcionario` (`ID_veterinario`);

--
-- Índices de tabela `dono_animal`
--
ALTER TABLE `dono_animal`
  ADD PRIMARY KEY (`ID_Dono_animal`);

--
-- Índices de tabela `funcionario`
--
ALTER TABLE `funcionario`
  ADD PRIMARY KEY (`ID_veterinario`);

--
-- Índices de tabela `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`ID_usuario`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `animal`
--
ALTER TABLE `animal`
  MODIFY `ID_Animal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de tabela `consulta`
--
ALTER TABLE `consulta`
  MODIFY `ID_consulta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `dono_animal`
--
ALTER TABLE `dono_animal`
  MODIFY `ID_Dono_animal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `funcionario`
--
ALTER TABLE `funcionario`
  MODIFY `ID_veterinario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `usuario`
--
ALTER TABLE `usuario`
  MODIFY `ID_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `animal`
--
ALTER TABLE `animal`
  ADD CONSTRAINT `fk_animal_usuario` FOREIGN KEY (`idDono_animal`) REFERENCES `usuario` (`ID_usuario`) ON DELETE CASCADE;

--
-- Restrições para tabelas `consulta`
--
ALTER TABLE `consulta`
  ADD CONSTRAINT `fk_consulta_animal` FOREIGN KEY (`ID_Animal`) REFERENCES `animal` (`ID_Animal`),
  ADD CONSTRAINT `fk_consulta_funcionario` FOREIGN KEY (`ID_veterinario`) REFERENCES `funcionario` (`ID_veterinario`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
