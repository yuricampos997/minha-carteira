# 💳 Minha Carteira

Este projeto foi desenvolvido como parte de um **teste técnico**, com o objetivo de implementar uma **carteira financeira** em Laravel, onde usuários podem realizar depósitos, transferências e reverter operações.  

---

## 🚀 Tecnologias utilizadas

- **PHP 8.3**
- **Laravel 12**
- **MySQL 8**
- **Vue 3 + Inertia.js + Vite**
- **TailwindCSS**
- **Docker** (para orquestração dos serviços em containers)

---

## 📌 Objetivo do desafio

O objetivo consistia em criar uma interface funcional equivalente a uma carteira financeira em que os usuários pudessem realizar:

- [x] **Cadastro** de usuários  
- [x] **Autenticação** (login/logout)  
- [x] **Depósito** de valores  
- [x] **Transferência** de saldo entre usuários  
- [x] **Validação de saldo** antes de transferir  
- [x] **Tratamento de saldo negativo** (depósito deve regularizar)  
- [x] **Reversão de operações** (depósitos e transferências)  

---

**Diferenciais implementados:**
- ✅ Uso de **Docker**  
- ✅ Documentação clara  
- ✅ Estrutura preparada para testes  

---

## 🗄️ Modelagem de dados

As principais tabelas envolvidas:

- **users** → cadastro e autenticação  
- **transactions** → armazena depósitos, transferências e estornos  

Cada transação contém:
- `id`  
- `user_id` (origem)  
- `to_user_id` (destino em caso de transferência)  
- `type` (`DEPOSIT`, `TRANSFER`, `REVERSAL`)  
- `direction` (`IN`, `OUT`)  
- `amount_cents` (valor em centavos)  
- `status` (`COMPLETED`, `PENDING`, `FAILED`, `REVERSED`)  

---

## ⚙️ Como rodar o projeto

### 🔹 Com Docker (recomendado)
Pré-requisitos:
- [Docker](https://docs.docker.com/get-docker/)
- [Docker Compose](https://docs.docker.com/compose/)

1. Clone o repositório:
   ```bash
   git clone https://github.com/yuricampos997/minha-carteira.git
   cd minha-carteira
   ```

2. Suba os containers:
   ```bash
   docker compose up -d --build
   ```

3. Instale dependências, gere chave e rode migrations:
   ```bash
   docker compose exec app composer install
   docker compose exec app php artisan migrate --seed
   ```

4. Acesse no navegador:
   - **App**: [http://localhost](http://localhost)  
   - **Vite (assets)**: [http://localhost:5173](http://localhost:5173)  
   - **MySQL (se precisar acessar via host)**: `localhost:3307`  

Usuário de teste criado pelo seeder:
```
Email: demo@email.com
Senha: password
```

---

### 🔹 Sem Docker (Laragon, XAMPP etc.)

1. Clone o repositório:
   ```bash
   git clone https://github.com/yuricampos997/minha-carteira.git
   cd minha-carteira
   ```

2. Copie o arquivo `.env.example` para `.env` e configure seu banco local.

3. Instale dependências e rode migrations:
   ```bash
   composer install
   php artisan migrate --seed
   ```

4. Acesse pelo navegador em `http://localhost`.

Usuário de teste criado pelo seeder:
```
Email: demo@email.com
Senha: password
```
---

## 🖥️ Funcionalidades implementadas

- **Autenticação segura** (Laravel Breeze + Inertia)
- **Dashboard de carteira** com saldo atual
- **Depósito** com validação e máscara monetária (R$)
- **Transferência** com verificação de saldo
- **Mensagens de erro/sucesso** (toasts)
- **Histórico de transações** (até 20 últimas)
- **Reversão de operações**
- **Perfil do usuário** (editar dados e alterar senha)

---

## 🔍 Observabilidade

- Todas as operações são registradas em `transactions`.
- Feedback imediato via **toasts**.
- Validações front-end e back-end para evitar inconsistências.

---

## 📸 Screenshots

### Tela Inicial
![Inicio](docs/screens/Inicio.png)

### Tela de Login
![Login](docs/screens/Login.png)

### Tela de Registro
![Registrar](docs/screens/Registrar.png)

### Tela da Carteira
![Wallet](docs/screens/Inicio.png)

### Tela de Perfil
![Perfil](docs/screens/Perfil.png)

---

## 👨‍💻 Autor

**Yuri Campos**  
[LinkedIn](https://www.linkedin.com/in/yuricampos97) | [GitHub](https://github.com/yuricampos997)  

---

> Projeto desenvolvido como parte de um **teste técnico**, com foco em clareza, organização e boas práticas.
