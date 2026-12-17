# VetCare Pro 🐾

Sistema web para gerenciamento de clínicas veterinárias, desenvolvido com PHP e Laravel.

## Objetivo
Facilitar a organização de clínicas veterinárias, centralizando informações de tutores, animais, veterinários, doenças e consultas.

## Funcionalidades
- Cadastro, edição e exclusão de tutores.
- Gerenciamento de animais.
- Cadastro de veterinários.
- Cadastro de doenças.
- Agendamento e gerenciamento de consultas.
- Registro de diagnósticos e valores.
- Interface personalizada VetCare Pro.

## Tecnologias
- PHP 8
- Laravel 9
- MySQL / SQLite
- Blade
- Tailwind CSS
- PHPUnit

## Integrantes
- David Soares
- [NOME DO SEGUNDO INTEGRANTE]

## Instalação

Requisitos: PHP 8, Composer, Node.js e banco de dados.

Clone o repositório:

    git clone https://github.com/DavidSoaresCyber/vetcare-pro.git
    cd vetcare-pro

Instale as dependências:

    composer install
    npm install

Configure o ambiente:

    cp .env.example .env
    php artisan key:generate

Configure o banco de dados no arquivo .env.

Execute as migrações:

    php artisan migrate

Compile os arquivos:

    npm run build

Inicie o servidor:

    php artisan serve

Acesse http://127.0.0.1:8000
