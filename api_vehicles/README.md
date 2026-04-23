# API de Veículos

## Ferramentas utilizadas
- PHP 8+
- Laravel + seeders, factory
- PostgreSQL
- Docker
- Docker Compose
- Nginx
- Git
- PHPUnit
- JWT

## Como rodar o projeto

### 1. Clonar o repositório
```bash
git clone [seu-repositorio]
cd api_vehicles
```

### 2.Configurar ambiente
```bash 
cp .env.example .env
```

### 3.docker-compose up -d --build
```bash 
docker-compose up -d --build
```

### 4. Instalar dependências
```bash
docker exec -it app_backend composer install
```

### 5. Rodar migrations e seeders
```bash
docker exec -it app_backend php artisan migrate
docker exec -it app_backend php artisan db:seed
```

### 6. Gerar chave JWT
```bash
docker exec -it app_backend php artisan jwt:secret
```

### 7.7. Acessar a API
* Base URL: http://localhost:8000/api

#

## Autenticação

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| POST | /api/register | Cadastrar usuário |
| POST | /api/login | Fazer login |
| POST | /api/logout | Sair |

## Veículos

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| GET | /api/vehicles | Listar veículos |
| POST | /api/vehicles | Criar veículo |
| GET | /api/vehicles/{id} | Buscar veículo |
| PUT | /api/vehicles/{id} | Atualizar veículo |
| DELETE | /api/vehicles/{id} | Deletar veículo |

## Leads

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| GET | /api/leads | Listar leads |
| POST | /api/leads | Criar lead |
| GET | /api/leads/{id} | Buscar lead |
| PUT | /api/leads/{id} | Atualizar lead |
| DELETE | /api/leads/{id} | Deletar lead |

## Documentação

- [📥 Collection Auth](./docs/auth.postman_collection)
- [📥 Collection Vehicles](./docs/vehicle.postman_collection)
- [📥 Collection Leads](./docs/leads.postman_collection)