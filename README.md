# Concessionária API

## Como rodar o projeto

```bash
# Clone o repositório
git clone https://github.com/jotapezx/teste-backend-motoca.git
cd teste-backend-motoca

# Copie o arquivo de ambiente
cp .env.example .env

# Suba os containers
docker-compose up -d

# Instale as dependências
docker-compose exec app composer install

# Gere a chave da aplicação
docker-compose exec app php artisan key:generate


*### Como subir os containers*

docker-compose up -d


*#### Como rodar as migrations*

docker-compose exec app php artisan migrate --seed


*##### Credenciais*

Email: admin@concessionaria.com

Senha: password123

