# Symfony Web Application

A university web application developed using **Symfony, PHP, MySQL, and Docker**. The project contains multiple application pages and demonstrates database integration, simulated authentication, administrative functionality, and sorting algorithm implementations.

## Features

* Multi-page web application built with Symfony
* Simulated user authentication
* User profile management
* Administrative pages for profile editing and content publishing
* MySQL database integration using Doctrine ORM
* Database migrations
* Implementation and demonstration of multiple sorting algorithms
* Docker-based development environment with PHP, Nginx, and MySQL

## Technologies

* **PHP**
* **Symfony**
* **Doctrine ORM**
* **Twig**
* **MySQL**
* **Docker**
* **Nginx**
* **HTML / CSS / JavaScript**

## Requirements

Before running the application, make sure you have:

* [Docker](https://www.docker.com/) installed
* [Git](https://git-scm.com/) installed

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/MariaCristina5/symfony-web-application.git
cd symfony-web-application
```

### 2. Start the Docker containers

```bash
docker compose up -d --build
```

This starts the application services, including PHP, Nginx, and MySQL.

### 3. Install PHP dependencies

Run Composer inside the PHP container:

```bash
docker exec -it php composer install
```

### 4. Create the database

```bash
docker exec -it php php bin/console doctrine:database:create
```

### 5. Run database migrations

```bash
docker exec -it php php bin/console doctrine:migrations:migrate
```

### 6. Access the application

Once the containers are running, open:

```text
http://localhost
```

## Project Structure

```text
├── assets/             # Frontend assets
├── config/             # Symfony configuration
├── docker/             # Docker configuration
├── migrations/         # Doctrine database migrations
├── public/             # Public application files
├── src/                # Application source code
├── templates/          # Twig templates
├── .gitignore
├── compose.yaml        # Docker Compose configuration
├── composer.json       # PHP dependencies
└── composer.lock
```

## Database

The application uses **MySQL 8** as its database and **Doctrine ORM** for database interaction.

Database schema changes are managed using Symfony/Doctrine migrations.

## Docker Environment

The application runs in a Docker-based environment consisting of:

* **Nginx** — web server
* **PHP** — application runtime and Symfony environment
* **MySQL** — relational database

The MySQL data directory is excluded from version control to prevent generated database files from being committed to the repository.

## Project Status

This project was developed as part of university coursework.
