# Community App

Community App is a Laravel-based community platform for connecting people, sharing updates, and building discussions in one place.

## Docker setup

1. Make sure Docker and Docker Compose are installed.
2. Copy your environment file if needed:
   ```bash
   cp .env.example .env
   ```
3. Start the containers:
   ```bash
   docker compose up -d --build
   ```
4. Run the application setup commands inside the container, if applicable:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate
   ```

## Installation

1. Clone the repository.
2. Install PHP dependencies with Composer.
3. Install frontend dependencies with npm or Yarn.
4. Configure your `.env` file.
5. Run migrations and start the application.
