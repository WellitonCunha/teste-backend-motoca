# 🚗 Concessionária API

API REST para gerenciamento de veículos e leads de uma concessionária.

---

## 🛠 Tecnologias

- PHP 8.3
- Laravel 13
- PostgreSQL 15
- Docker & Docker Compose
- Nginx
- Laravel Sanctum

---

## ⚙️ Requisitos

- Docker
- Docker Compose

---

## 🚀 Como rodar o projeto

### 1. Clone o repositório

```bash
git clone https://github.com/pedro31415/teste-backend-motoca.git
cd teste-backend-motoca
```

### 2. Configure o ambiente

```bash
cp .env.example .env
```

### 3. Suba os containers

```bash
docker compose up -d --build
```

### 4. Rode as migrations

```bash
docker compose exec app php artisan migrate
```

### 5. (Opcional) Rode os seeders

```bash
docker compose exec app php artisan db:seed
```

Isso vai popular o banco com:
- 1 usuário admin
- 5 veículos
- 5 leads

**Credenciais do usuário admin:**
email: admin@teste.com
senha: 123456

A aplicação estará disponível em:
http://localhost:8000

---

## 🐳 Containers

| Container | Descrição | Porta |
|-----------|-----------|-------|
| app | PHP 8.3 + Laravel | 9000 |
| nginx | Servidor web | 8000 |
| postgres | Banco de dados | 5432 |

---

## 🔐 Autenticação

A API usa Laravel Sanctum. Para acessar rotas protegidas:

**1. Faça login:**
POST /api/login
{
"email": "admin@teste.com",
"password": "123456"
}

**2. Use o token retornado no header:**
Authorization: Bearer {token}

---

## 📦 Endpoints

### Auth
| Método | Rota | Autenticação |
|--------|------|--------------|
| POST | /api/login | Pública |
| POST | /api/logout | Obrigatória |

### Vehicles
| Método | Rota | Autenticação |
|--------|------|--------------|
| GET | /api/vehicles | Pública |
| GET | /api/vehicles/{id} | Pública |
| POST | /api/vehicles | Obrigatória |
| PUT | /api/vehicles/{id} | Obrigatória |
| DELETE | /api/vehicles/{id} | Obrigatória |

### Leads
| Método | Rota | Autenticação |
|--------|------|--------------|
| POST | /api/leads | Pública |
| GET | /api/leads | Obrigatória |
| GET | /api/vehicles/{id}/leads | Obrigatória |

### Dashboard
| Método | Rota | Autenticação |
|--------|------|--------------|
| GET | /api/dashboard | Obrigatória |

---

## 🔍 Filtros
GET /api/vehicles?type=car
GET /api/vehicles?type=motorcycle
GET /api/vehicles?max_price=80000

---

## 🧪 Testes

```bash
docker compose exec app php artisan test
```

---

## 🔄 Resetar o banco

```bash
docker compose exec app php artisan migrate:fresh --seed
```
