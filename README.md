# ☁️ NuvemCash

Sistema de gestão financeira pessoal desenvolvido com **Laravel 12**, **PHP 8.2**, **MySQL** e **Tailwind CSS**, criado para ajudar usuários a organizarem suas finanças de forma simples, segura e eficiente.

---

## 📖 Sobre o Projeto

O **NuvemCash** é uma plataforma web desenvolvida para facilitar o controle financeiro pessoal através do gerenciamento de receitas, despesas e categorias financeiras. O sistema oferece uma interface moderna e responsiva, além de recursos de autenticação segura, recuperação de senha por e-mail e organização automática de categorias.

O projeto foi construído seguindo o padrão arquitetural **MVC (Model-View-Controller)** do Laravel, garantindo maior organização, escalabilidade e manutenção do código.

---

## ✨ Funcionalidades

### 🔐 Autenticação e Segurança

- Cadastro de novos usuários
- Login seguro com gerenciamento de sessões
- Criptografia de senhas utilizando Bcrypt
- Recuperação de senha por e-mail
- Geração de tokens seguros para redefinição de senha
- Proteção de rotas através de Middlewares

### 📁 Categorias Automáticas

Ao criar uma conta, o sistema gera automaticamente categorias iniciais para facilitar o uso da plataforma, permitindo o cadastro de movimentações financeiras sem configurações prévias.

### 💰 Controle Financeiro

- Cadastro de receitas
- Cadastro de despesas
- Edição de lançamentos
- Exclusão de lançamentos
- Organização por categorias
- Histórico financeiro individual por usuário

### 📊 Dashboard

- Visão geral das movimentações financeiras
- Interface padronizada
- Navegação intuitiva
- Layout responsivo para diferentes dispositivos

### 🛡️ Separação de Ambientes

O sistema possui layouts distintos para:

- Usuários visitantes
- Usuários autenticados

Garantindo maior segurança e organização da aplicação.

---

## 🏗️ Tecnologias Utilizadas

### Back-end

- PHP 8.2
- Laravel 12
- Eloquent ORM

### Front-end

- Blade Templates
- Tailwind CSS
- Vite

### Banco de Dados

- MySQL

### Serviços

- Laravel Mail
- Password Broker

---

## 📂 Estrutura do Projeto

```text
NuvemCash/
├── app/
│   ├── Http/
│   ├── Models/
│   └── Providers/
│
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
│
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│
├── routes/
│   └── web.php
│
├── storage/
├── tests/
└── vendor/
```

---

## 🗄️ Banco de Dados

O sistema utiliza um banco de dados relacional MySQL contendo as principais tabelas:

```text
users
sessions
password_reset_tokens
categories
transactions
```

### Relacionamentos

- Um usuário possui várias categorias.
- Um usuário possui várias movimentações financeiras.
- Cada movimentação pertence a uma categoria.
- Cada categoria pertence a um usuário.

---

## 🚀 Instalação

### Pré-requisitos

Antes de iniciar, certifique-se de possuir:

- PHP 8.2 ou superior
- Composer
- MySQL
- Node.js
- NPM

Extensões PHP necessárias:

```text
pdo_mysql
mbstring
openssl
curl
```

---

## 1️⃣ Clonar o Repositório

```bash
git clone https://github.com/yara2019-hash/Nuvemcash.git
cd Nuvemcash
```

---

## 2️⃣ Instalar Dependências do Laravel

```bash
composer install
```

---

## 3️⃣ Instalar Dependências Front-end

```bash
npm install
npm run build
```

---

## 4️⃣ Configurar Variáveis de Ambiente

Crie o arquivo `.env`:

```bash
cp .env.example .env
```

Configure as seguintes informações:

```env
APP_NAME=NuvemCash
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nuvemcash
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=seu-email@gmail.com
MAIL_PASSWORD=sua_senha_de_app
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=seu-email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

---

## 5️⃣ Gerar a Chave da Aplicação

```bash
php artisan key:generate
```

---

## 6️⃣ Criar o Banco de Dados

No MySQL:

```sql
CREATE DATABASE nuvemcash;
```

---

## 7️⃣ Executar as Migrations

```bash
php artisan migrate
```

---

## 8️⃣ Limpar o Cache

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

---

## 9️⃣ Iniciar o Sistema

```bash
php artisan serve
```

---

## 🌐 Acessar a Aplicação

Após iniciar o servidor, acesse:

```text
http://127.0.0.1:8000
```

Crie uma conta e comece a gerenciar suas finanças.

---

## 📸 Imagens do Projeto

### Tela de Login

Insira aqui uma captura de tela da página de login.

### Dashboard

Insira aqui uma captura de tela do dashboard principal.

### Receitas e Despesas

Insira aqui capturas de tela das funcionalidades de movimentações financeiras.

---

## 🔒 Segurança

O sistema implementa diversas boas práticas de segurança:

- Senhas criptografadas com Bcrypt
- Proteção CSRF nativa do Laravel
- Sessões armazenadas no banco de dados
- Recuperação de senha por token temporário
- Controle de acesso através de Middlewares
- Validação de formulários no servidor

---

## 📚 Arquitetura

O projeto utiliza a arquitetura MVC:

### Model

Responsável pela comunicação com o banco de dados através do Eloquent ORM.

### View

Responsável pela interface do usuário utilizando Blade e Tailwind CSS.

### Controller

Responsável por processar as regras de negócio e intermediar as requisições da aplicação.

---

## 👩‍💻 Desenvolvido por

**Yara Freitas**

GitHub: https://github.com/yara2019-hash

---

## 📄 Licença

Este projeto foi desenvolvido para fins acadêmicos e de aprendizado.

Sinta-se livre para estudar, adaptar e contribuir com melhorias para o projeto.
