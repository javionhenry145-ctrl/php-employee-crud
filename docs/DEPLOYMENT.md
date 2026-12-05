# Deployment guide

This document describes how the application and its database were deployed online.

- **Database:** Aiven for MySQL
- **Application:** Render (Docker web service)
- **Source:** public GitHub repository added to Render (deploys are triggered from the dashboard)

---

## 1. Deploy the MySQL database (Aiven)

1. Sign in to <https://console.aiven.io> and create a **MySQL** service.
2. Choose the free plan (or the smallest plan available), a region close to the application and a service name such as `employee-directory-db`.
3. Wait for the service state to become **Running**.
4. From the service **Overview**, copy:
   - Host
   - Port
   - User (`avnadmin`)
   - Password
   - CA certificate (optional but recommended)
5. Open the **Databases** tab and create a database named `employee_crud`.
6. Import the schema and seed data from this repository:

   ```bash
   mysql -h <HOST> -P <PORT> -u avnadmin -p employee_crud < sql/employee_crud.sql
   ```

   Alternatively, use the Aiven web console's query editor and paste the contents of `sql/schema.sql` and `sql/seed.sql`.

7. Confirm the table and rows exist:

   ```sql
   SELECT * FROM employee_crud.employees;
   ```

> **Note:** The deployment used for this assignment points at an existing Aiven MySQL service with the database `employee_crud`. To reproduce it from scratch, follow the steps above and replace the credentials in the Render dashboard.

### TLS / CA certificate

Aiven provides a CA certificate at **Service overview → Connection information → CA certificate** (also published at <https://ca.aiven.io/ca.pem>). If your PHP image needs explicit certificate verification:

1. Save the certificate in the repository, for example `certs/aiven-ca.pem`.
2. Set `DB_SSL_CA=/var/www/html/certs/aiven-ca.pem` in the hosting environment.
3. Keep `DB_SSL_VERIFY=true`.

If the platform already trusts the certificate chain, leave `DB_SSL_CA` empty.

---

## 2. Deploy the PHP application (Render)

1. Push the repository to GitHub (the `main` branch must contain the Dockerfile).
2. Sign in to <https://dashboard.render.com>.
3. Choose **New → Web Service**, then select the **Public Git Repository** tab and enter `https://github.com/javionhenry145-ctrl/php-employee-crud` (or connect the repository through the GitHub provider if you have it installed).
4. Configure the service:

   | Setting | Value |
   | --- | --- |
   | Name | `employee-directory` |
   | Runtime | **Docker** |
   | Region | Closest to the database |
   | Branch | `main` |
   | Plan | Free |
   | Health check path | `/` |

   Render automatically detects the `Dockerfile`. The `render.yaml` blueprint in the repository can also create the service with **New → Blueprint**.

5. Add the environment variables:

   ```dotenv
   APP_ENV=production
   APP_DEBUG=false
   APP_TIMEZONE=America/Grenada
   APP_URL=https://<your-service>.onrender.com
   DB_HOST=<aiven-host>
   DB_PORT=<aiven-port>
   DB_DATABASE=employee_crud
   DB_USERNAME=avnadmin
   DB_PASSWORD=<aiven-password>
   DB_SSL_CA=
   DB_SSL_VERIFY=true
   ```

6. Click **Create Web Service**. Render builds the Docker image and deploys it.
7. When the deploy finishes, open the service URL and verify:
   - The employee list loads.
   - A new record can be created.
   - A record can be edited and deleted.
   - Search returns matching rows.

> Services created from the **Public Git Repository** tab do not support automatic deploys. After pushing to `main`, open the service and choose **Manual Deploy → Deploy latest commit** to publish the change. Connecting the repo through a Git provider enables auto-deploy instead.

> Free Render web services sleep after a period of inactivity, so the first request after a pause can take a minute to wake.

### Updating the live URL

After the first deploy, set `APP_URL` to the exact public HTTPS URL and redeploy. This enables secure session cookies.

---

## 3. Alternative hosts

### Docker anywhere (Sliplane, AWS ECS, Fly.io, Railway)

The included `Dockerfile` exposes port 80 and serves the `public/` directory.

```bash
docker build -t employee-directory .
docker run --rm -p 8080:80 \
  -e APP_ENV=production \
  -e APP_DEBUG=false \
  -e APP_URL=http://localhost:8080 \
  -e DB_HOST=<host> \
  -e DB_PORT=<port> \
  -e DB_DATABASE=employee_crud \
  -e DB_USERNAME=<user> \
  -e DB_PASSWORD=<password> \
  employee-directory
```

Push the image to a registry (Docker Hub, GHCR, ECR) and create a web service on the chosen platform.

### Traditional PHP hosting

1. Upload the repository to the host.
2. Set the document root to `public/`.
3. Create `.env` (or platform environment variables) with the production database settings.
4. Ensure PHP 8.1+ with `pdo_mysql` and `mbstring` is enabled.
5. Import `sql/employee_crud.sql` into the hosted database.

---

## 4. Local production-style check

Before deploying, the same Docker image can be exercised locally:

```bash
docker compose up --build
```

Open <http://localhost:8080>.

---

## 5. Troubleshooting

| Symptom | Likely cause | Fix |
| --- | --- | --- |
| `We could not connect to the database` | Wrong host/port/user/password | Check the provider dashboard; confirm the database exists |
| `Connection refused` on Aiven | IP allow-list or service paused | Allow the host's egress IP or resume the service |
| TLS/certificate error | Missing CA or hostname mismatch | Set `DB_SSL_CA` to the Aiven CA file; keep `DB_SSL_VERIFY=true` |
| 500 error after deploy | `.env` not present and env vars missing | Set all `DB_*` variables in the host dashboard |
| Blank page | PHP fatal error hidden by production mode | Temporarily set `APP_DEBUG=true` and check server logs |
| CSS missing | Document root not set to `public/` | Point the host's web root at `public/` |
| Session expired / 419 | CSRF token lost after redeploy | Refresh the page and resubmit |
