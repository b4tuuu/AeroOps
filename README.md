# AeroOps

Open-source ground handling operations platform for local ground service providers and airport stations.

**Status:** MVP scaffold / early development  
**License:** MIT  
**Requirements:** PHP 8.1+, MySQL 8.0+ or MariaDB 10.5+, PDO MySQL, session support. No Composer required.

## MVP scope

- Station-aware operations workspace
- Flight movement board (arrival/departure, scheduled and actual times)
- Ground handling task tracking
- Staff and vehicle registry foundations
- Operational dashboard
- Audit-friendly structure for future event history and integrations

## Quick start

1. Create a MySQL database, for example `aeroops`.
2. Import `database/schema.sql`.
3. Copy `config/database.example.php` to `config/database.php` and set credentials.
4. Point your web server document root to `public/`.
5. Ensure `storage/logs/` is writable by PHP.
6. Open the site. The first version includes a read-only demo dashboard; authentication and write workflows are the next implementation milestone.

For PHP's built-in server from the project root:

```bash
php -S 127.0.0.1:8000 -t public
```

Then open <http://127.0.0.1:8000>.

## Project structure

```text
app/                 Core services, controllers, models and views
config/              Application and database configuration
database/            SQL schema and seed data
docs/                Architecture, roadmap and security notes
public/              Web root and static assets
storage/logs/        Runtime logs (never commit log contents)
```

## Development principles

- Keep the web root limited to `public/`.
- Use PDO prepared statements for all database access.
- Escape output with `htmlspecialchars`.
- Store timestamps in UTC; display in the station's configured timezone.
- Treat each station as a tenant boundary in application queries.
- Never commit secrets, real passenger data, credentials, or operationally sensitive data.

## Roadmap

See [`docs/ROADMAP.md`](docs/ROADMAP.md) and [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md).

## Contributing

See [`CONTRIBUTING.md`](CONTRIBUTING.md). Please use synthetic/demo data in issues and pull requests.
