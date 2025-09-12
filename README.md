## Description

This project is an API for innoscripta to provide personalized news feed.

## Prerequisites

- Docker
- Docker Compose

## Get started

```shell
# 1. Copy the env file
cp .env.example .env

# 2. Run docker compose
docker compose up --build

# 3. Generate application key for encryption
docker compose exec app php artisan key:generate

# 4. Run migrations to create the database tables
docker compose exec app php artisan migrate

# 5. Seed the database
docker compose exec app php artisan db:seed

# 6. Run horizon to execute queues
docker compose exec app php artisan horizon
```

> Note: The Docker setup will also automatically copy `.env.example` to `.env` if `.env` does not exist.

## Stopping the application

```shell
docker compose down
```

## Running services

| Service       | Port(s)     | Description                                      |
|---------------|------------|--------------------------------------------------|
| Webserver     | 12000      | Nginx web server serving the Laravel app        |
| MySQL         | 12001      | MariaDB database                                 |
| phpMyAdmin    | 12002      | Web interface to manage MySQL/MariaDB           |
| Redis         | 12003      | Redis cache server                               |

## News fetch

```shell
# Execute the following command to queue new fetch
docker compose exec app php artisan news:fetch
```

## Helpful commands
```shell
# To execute a command inside the Laravel app
docker compose exec app php artisan COMMAND_NAME

# Check horizon status
docker compose exec app php artisan horizon:status

# To clear the redis database
docker exec -it innoscripta-api-redis redis-cli flushall
```
