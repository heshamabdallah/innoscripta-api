
# Innoscripta API

This project is the back-end API for Innoscripta, providing a personalized news feed. It is built with **Laravel**, **MySQL (MariaDB)**, **Redis**, and uses **Laravel Horizon** for queue management.

---

## Prerequisites

- Docker  
- Docker Compose  

---

## Description

The API handles user preferences, news fetching, and queue processing. It exposes endpoints consumed by the Innoscripta UI front-end.

---

## Get Started

### 1. Copy `.env` file

```shell
cp .env.example .env
````

> Note: The Docker setup will automatically copy `.env.example` to `.env` if `.env` does not exist.

### 2. Start Docker containers

```shell
docker compose up --build
```

This will:

* Install dependencies
* Start Laravel PHP-FPM app, Nginx, MariaDB, Redis
* Make the API available on **port 12000**

### 3. Generate Laravel application key

```shell
docker compose exec app php artisan key:generate
```

### 4. Run database migrations

```shell
docker compose exec app php artisan migrate
```

### 5. Seed the database

```shell
docker compose exec app php artisan db:seed
```

### 6. Start Horizon to process queues

```shell
docker compose exec app php artisan horizon
```

---

## Running Services

| Service    | Port(s) | Description                              |
| ---------- | ------- | ---------------------------------------- |
| Webserver  | 12000   | Nginx web server serving the Laravel app |
| MySQL      | 12001   | MariaDB database                         |
| phpMyAdmin | 12002   | Web interface to manage MySQL/MariaDB    |
| Redis      | 12003   | Redis cache server                       |

> ⚠️ The Innoscripta UI front-end depends on this API running at [http://localhost:12000](http://localhost:12000).

---

## News Fetch

To queue a news fetch job:

```shell
docker compose exec app php artisan news:fetch
```

---

## Helpful Commands

```shell
# Run any Artisan command inside the container
docker compose exec app php artisan COMMAND_NAME

# Check Horizon status
docker compose exec app php artisan horizon:status

# Clear Redis database
docker exec -it innoscripta-api-redis redis-cli flushall

# Stop all containers
docker compose down

# Check API health
curl http://localhost:12000/up
```
