# Deploying JTAMS over HTTPS

The rubric requires a live **HTTPS** URL. Any host that runs Docker or PHP 8 + MySQL works. Two common options:

## Option A: VPS with Docker (e.g. DigitalOcean, Linode, AWS Lightsail)

1. Install Docker and the Compose plugin. Point a domain (or free subdomain) at the server's IP.
2. `git clone <repo> && cd jtams && cp .env.example .env`, then set:
   - strong `DB_PASS` and `DB_ROOT_PASS`
   - `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://your-domain`
   - your real SMTP provider in `MAIL_*` (e.g. Brevo, Mailgun, SendGrid, or Gmail with an app password: `MAIL_HOST=smtp.gmail.com`, `MAIL_PORT=587`, `MAIL_ENCRYPTION=tls`)
3. In `docker-compose.yml`, remove the `phpmyadmin` and `mailpit` services (or don't expose their ports), and change the web port mapping to `"127.0.0.1:8080:80"`.
4. Put an HTTPS reverse proxy in front. With [Caddy](https://caddyserver.com), certificates are automatic:
   ```
   your-domain {
       reverse_proxy 127.0.0.1:8080
   }
   ```
   Caddy sends `X-Forwarded-Proto: https`, so JTAMS marks its session cookie `Secure`.
5. `docker compose up -d --build`. The schema and demo data load on first start.

## Option B: Shared PHP hosting with HTTPS

1. Create a MySQL database and import `db/01_schema.sql`, then `db/02_seed.sql`.
2. Run `composer install --no-dev` locally and upload the project **with** `vendor/`.
3. Set the domain's document root to the `public/` folder. `app/`, `storage/` and `vendor/` must not be web-accessible.
4. Create `.env` in the project root (next to `composer.json`) from `.env.example` with the host's DB and SMTP details.
5. Make `storage/` writable by PHP. Enable the host's free SSL (Let's Encrypt) and force HTTPS.

## After deploying, check that:

- `https://your-domain/index.php?page=login` loads with the padlock
- registering a company delivers the welcome email
- a wrong URL such as `?page=xyz` shows the friendly 404 page, with no PHP errors
- `https://your-domain/../.env` and `https://your-domain/storage/` are **not** reachable
