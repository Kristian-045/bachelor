# ReserveMe

Reservation system for sport fields.

## Environment Configuration

The project uses a `.env` file for configuration. Three templates are available:
- `.env.local.example`: For local execution without Docker (uses SQLite).
- `.env.dev.example`: For development and testing in Docker (uses MySQL and Redis).
- `.env.prod.example`: Production configuration in Docker.

## Deployment using Docker

1. Prepare the configuration:
   ```bash
   cp .env.dev.example .env
   ```
2. Generate the application key (uses a shell script that doesn't require local PHP):
   ```bash
   ./keygen.sh
   ```
3. Build and start the containers:
   ```bash
   docker compose build
   docker compose up -d
   ```

## Local Deployment (without Docker)

Requirements: PHP 8.2+ (< 8.5), Composer, Node.js & npm.

1. Installation and configuration:
   ```bash
   cp .env.local.example .env
   php artisan key:generate
   composer install
   npm install
   php artisan migrate:fresh --seed
   ```
2. Running processes (each in a separate terminal):
   ```bash
   php artisan serve          # Development web server
   npm run dev                # Asset compilation and hot-reloading
   php artisan queue:work     # Processing asynchronous tasks (emails)
   php artisan schedule:work  # Running scheduled tasks
   ```

## Testing

The project uses Pest PHP. We recommend using parallelization for faster execution. If you want to speed up the process even more (e.g., during development), you can skip slower browser tests using the `--exclude-group browser` parameter.

**In Docker:**
```bash
docker compose exec app ./vendor/bin/pest --parallel
```

**Locally:**
```bash
./vendor/bin/pest --parallel
```

## Useful Commands

All `php artisan` commands can be called in Docker via `docker compose exec app php artisan ...`.

- `php artisan migrate` – Run new migrations.
- `php artisan migrate:fresh --seed` – Complete database reset and run seeders.
- `php artisan route:list` – List all registered routes.
- `php artisan list` – Display all available Artisan commands.
- `php artisan scribe:generate` – Generate API documentation (available at `/docs`).
