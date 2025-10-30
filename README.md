
Projeto Final POT — Sistema de Reservas “Hotel Sharan”

Aplicação web para gestão de reservas e quartos de hotel, com envio de confirmação por e-mail via PHPMailer, validação de formulários e interface responsiva.

Funcionalidades
- Cadastro e gestão de reservas
- Cadastro e gestão de quartos
- Validação de dados (JavaScript/PHP)
- Envio de e-mail de confirmação de reserva (PHPMailer/SMTP)


Arquitetura e Estrutura
Projeto em PHP estruturado por camadas (Controllers/Models/Views).

Tecnologias
- PHP 8+
- MySQL/MariaDB
- PHPMailer (via Composer)
- HTML/CSS/JS

Requisitos
- Windows + XAMPP (Apache + MySQL) 
- PHP 8+ 
- Composer
- Navegador moderno

Instalação
1) Copie o projeto para:
   C:\xampp\htdocs\projeto-final-pot

2) Instale dependências:
   Abra o terminal (PowerShell) e execute:
   cd C:\xampp\htdocs\projeto-final-pot
   composer install

3) Crie o banco de dados no MySQL Workbench.
DUMP-> http://localhost/projeto-final-pot/dump-db

Estrutura tabela quartos:

CREATE TABLE `quartos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `numero` varchar(10) DEFAULT NULL,
  `tipo` varchar(10) DEFAULT NULL,
  `preco` decimal(10,2) DEFAULT NULL,
  `descricao` text,
  `ativo` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
)

Estrutura tabela reservas:

CREATE TABLE `reservas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `quarto_id` int DEFAULT NULL,
  `nome_cliente` varchar(100) DEFAULT NULL,
  `cpf` char(11) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `data_checkin` date DEFAULT NULL,
  `data_checkout` date DEFAULT NULL,
  `status` enum('confirmada','cancelada') DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
)



Configuração

- Banco: ajuste host, dbname, usuário e senha no arquivo config/conexao.php 

- E-mail (PHPMailer): edite com suas credenciais SMTP no arquivo models/Email.php (Host, Username, Password, Porta, From).



Como executar
- Inicie Apache e MySQL no XAMPP.
- Acesse no navegador:

  - Página inicial / Criar reserva: http://localhost/projeto-final-pot/views/reservas/index.php

  - Cadastrar quarto:  http://localhost/projeto-final-pot/views/quartos/quarto.php

  - Gerenciar quartos: http://localhost/projeto-final-pot/views/quartos/quartos.php

  - Gerenciar reservas: http://localhost/projeto-final-pot/views/reservas/reservas.php


Autor
- Vinícius Garcia Cadalso.

