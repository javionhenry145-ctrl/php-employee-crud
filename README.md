# Employee Directory — PHP & MySQL CRUD Application

[![PHP CI](https://github.com/javionhenry145-ctrl/php-employee-crud/actions/workflows/ci.yml/badge.svg)](https://github.com/javionhenry145-ctrl/php-employee-crud/actions/workflows/ci.yml)
[![Deploy to Render](https://render.com/images/deploy-to-render-button.svg)](https://render.com/deploy?repo=https://github.com/javionhenry145-ctrl/php-employee-crud)

A complete employee management application built with **PHP 8**, **MySQL (PDO)** and **Bootstrap 5**. It demonstrates the full create, read, update and delete lifecycle with server-side validation, prepared statements, CSRF protection and a responsive user interface.

> **Live application:** <https://php-employee-crud.onrender.com>
>
> **Repository:** <https://github.com/javionhenry145-ctrl/php-employee-crud>

---

## Features

- **Create** employee records with validated form input.
- **Read** a searchable employee list and a detailed record view.
- **Update** existing records with pre-filled forms.
- **Delete** records behind an explicit confirmation screen.
- **Dashboard statistics** for headcount, average salary and total payroll.
- **Search** by employee name or address.
- **Security**
  - PDO prepared statements (no string-concatenated SQL).
  - CSRF tokens on every state-changing request.
  - Output escaping with `htmlspecialchars()`.
  - HttpOnly, SameSite session cookies.
  - Server-side validation for names, addresses and salaries.
  - Security headers via Apache `.htaccess`.
- **Configuration through environment variables** with `.env` support for local development.
- **Docker** image and Compose stack for one-command local setup.
- **Production ready** for Render, Sliplane, AWS or any Docker/PHP host.
- **Database export** included in [`sql/employee_crud.sql`](sql/employee_crud.sql).

---

## Tech stack

| Layer | Technology |
| --- | --- |
| Language | PHP 8.3 |
| Database | MySQL 8 / MariaDB 10.11 |
| Data access | PDO with prepared statements |
| Frontend | Bootstrap 5.3, Bootstrap Icons, custom CSS |
| Web server | Apache (Docker) or XAMPP |
| Deployment | Docker, Render, Aiven MySQL |

---

## Project structure

```text
php-employee-crud/
├── public/                    # Web root (document root)
│   ├── index.php              # Read: employee list + search
│   ├── create.php             # Create: add employee
│   ├── show.php               # Read: single record
│   ├── edit.php               # Update: edit record
│   ├── delete.php             # Delete: confirmation + action
│   ├── error.php              # 404 page
│   ├── .htaccess              # Security/caching headers
│   └── assets/
│       ├── css/style.css
│       └── favicon.svg
├── src/
│   ├── bootstrap.php          # Environment, session and autoload setup
│   ├── helpers.php            # Env, escaping, CSRF, validation helpers
│   ├── Database.php           # PDO connection factory
│   └── EmployeeRepository.php # Data-access layer
├── views/
│   ├── partials/              # Header, footer, flash messages
│   └── employees/form.php     # Shared create/edit form
├── sql/
│   ├── schema.sql             # Database + table definition
│   ├── seed.sql               # Sample data
│   └── employee_crud.sql      # Full database export (schema + data)
├── docs/
│   └── DEPLOYMENT.md          # Step-by-step cloud deployment guide
├── tests/
│   └── validation_test.php    # Dependency-free validation tests
├── Dockerfile
├── docker-compose.yml
├── render.yaml
├── .env.example
└── README.md
```

---

## Quick start with XAMPP

### 1. Clone the repository

```bash
git clone https://github.com/javionhenry145-ctrl/php-employee-crud.git
cd php-employee-crud
```

### 2. Create the environment file

```bash
cp .env.example .env
```

Edit `.env` for your database:

```dotenv
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=employee_crud
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Import the database

Using phpMyAdmin, or the MySQL command line:

```bash
mysql -u root < sql/schema.sql
mysql -u root < sql/seed.sql
```

### 4. Run the application

**Option A — XAMPP/Apache:** point a virtual host at the `public/` directory, or place the project in `htdocs` and browse to `http://localhost/php-employee-crud/public/`.

**Option B — PHP built-in server:**

```bash
php -S 127.0.0.1:8000 -t public
```

Open <http://localhost:8000>.

### 5. Run the tests

```bash
php tests/validation_test.php
```

---

## Run with Docker

The Compose stack starts MySQL, imports the schema and seed data automatically, and serves the app on port 8080.

```bash
docker compose up --build
```

Open <http://localhost:8080>. Stop with `Ctrl+C`; remove data with `docker compose down -v`.

---

## Configuration

| Variable | Description | Local default |
| --- | --- | --- |
| `APP_ENV` | `local` or `production` | `local` |
| `APP_DEBUG` | Show detailed errors locally | `true` |
| `APP_URL` | Public URL; enables secure cookies on HTTPS | `http://localhost:8000` |
| `APP_TIMEZONE` | PHP timezone | `America/Grenada` |
| `DB_HOST` | MySQL hostname | `127.0.0.1` |
| `DB_PORT` | MySQL port | `3306` |
| `DB_DATABASE` | Database name | `employee_crud` |
| `DB_USERNAME` | Database user | `root` |
| `DB_PASSWORD` | Database password | empty |
| `DB_SSL_CA` | Path to a CA certificate for managed MySQL | empty |
| `DB_SSL_VERIFY` | Verify the database TLS certificate | `true` |

> `.env` is git-ignored. Never commit real credentials. On a hosting platform, set these values as environment variables in the dashboard.

---

## Database

The `employees` table stores the employee name, address and salary:

```sql
CREATE TABLE employees (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    salary INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_employees_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

- **`sql/schema.sql`** — creates the database and table.
- **`sql/seed.sql`** — inserts five sample employees.
- **`sql/employee_crud.sql`** — complete export of the deployed database (schema + rows).

Import the export into any MySQL database:

```bash
mysql -h <host> -P <port> -u <user> -p <database> < sql/employee_crud.sql
```

---

## Deployment

The application is deployed as a Docker web service on **Render**, connected to a managed **Aiven MySQL** database.

- **Application:** Render Docker web service (see [`render.yaml`](render.yaml)).
- **Database:** Aiven MySQL, database `employee_crud`.
- **Full walkthrough:** [`docs/DEPLOYMENT.md`](docs/DEPLOYMENT.md).

Environment variables to set on the host:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://php-employee-crud.onrender.com
APP_TIMEZONE=America/Grenada
DB_HOST=your-aiven-host.aivencloud.com
DB_PORT=your-aiven-port
DB_DATABASE=employee_crud
DB_USERNAME=avnadmin
DB_PASSWORD=your-aiven-password
DB_SSL_CA=
DB_SSL_VERIFY=true
```

---

## Security notes

- Every POST request requires a valid session CSRF token.
- SQL is executed exclusively through prepared statements.
- User output is escaped before rendering.
- Session cookies are `HttpOnly` and `SameSite=Lax`, and become `Secure` when `APP_URL` uses HTTPS.
- Errors are hidden in production and logged by the server.
- The web root is `public/`; application code and `.env` are outside it.

---

## Git workflow

The project was developed with feature branches and pull requests:

| Branch | Purpose | Pull request |
| --- | --- | --- |
| `main` | Stable, deployable code | — |
| `feature/project-setup` | Base project structure and configuration | [#1](https://github.com/javionhenry145-ctrl/php-employee-crud/pull/1) |
| `feature/crud-refactor` | CRUD refactor with security and validation | [#2](https://github.com/javionhenry145-ctrl/php-employee-crud/pull/2) |
| `feature/database-export` | Schema, seed data and SQL export | [#3](https://github.com/javionhenry145-ctrl/php-employee-crud/pull/3) |
| `feature/deployment` | Docker, Render blueprint and deployment docs | [#4](https://github.com/javionhenry145-ctrl/php-employee-crud/pull/4) |
| `ci/github-actions` | PHP lint and validation workflow | [#5](https://github.com/javionhenry145-ctrl/php-employee-crud/pull/5) |
| `docs/repository-links` | CI badge, repository links and PR index | [#6](https://github.com/javionhenry145-ctrl/php-employee-crud/pull/6) |
| `docs/live-url` | Record the live Render URL in the README | [#7](https://github.com/javionhenry145-ctrl/php-employee-crud/pull/7) |
| `docs/deployment-notes` | Clarify the Render deploy method and manual deploys | [#8](https://github.com/javionhenry145-ctrl/php-employee-crud/pull/8) |

Each feature branch was merged into `main` through a reviewed pull request.

---

## Author

**Javion Henry**

- GitHub: [@javionhenry145-ctrl](https://github.com/javionhenry145-ctrl)

## License

Released under the [MIT License](LICENSE).
