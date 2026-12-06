# Jamaica Trucking Administrative Management System (JTAMS)

CS334 Applied Web Programming – group project (VTDI, School of Applied Technology).
A database-driven web application built with **HTML5, CSS, Bootstrap 5, JavaScript, PHP 8 and MySQL (PDO)**.

## 1. Problem, users and workflows

**Problem.** Small and medium trucking operators in Jamaica manage client requests, truck and driver scheduling, staff leave and driver pay with phone calls, paper rosters and spreadsheets. Jobs get double-booked, drivers with expired licences get dispatched, and clients can't see where their delivery is.

**Users (roles).**

| Role | Who | What they can do |
|---|---|---|
| Company User (regular user) | Client businesses that hire trucks | Register, manage **their own** company profile and locations, submit / cancel / track **their own** service requests and deliveries, attach a supporting document |
| Dispatcher | Operations staff | Approve/reject requests, assign trucks and drivers, run the dispatch board and rosters |
| HR | Human-resources staff | Employees, leave requests and approvals, departments and leave types |
| Administrator | Management | Everything, plus users and roles, payment rates and driver payroll |

**Main records.** Companies, locations, service requests, delivery jobs, dispatch assignments, trucks, drivers, rosters, trips, payments, employees, leave requests, users.

**Core workflow.**
1. A company registers (welcome email sent) and submits a service request (optional PDF/JPG/PNG attachment).
2. A dispatcher approves or rejects it (the company is emailed the decision). Approval creates a delivery job.
3. The dispatcher assigns a free truck and driver for a date (capacity, licence-expiry, maintenance and double-booking checks); a roster entry is created.
4. Start → Complete the dispatch; the job becomes *Delivered* and a trip is recorded.
5. The administrator calculates driver pay for a period, generates the payment, prints the pay slip and marks it paid.

## 2. System requirements

- Docker Desktop (or Docker Engine) with Docker Compose v2. This is all you need for local development.
- Or a server with: PHP 8.1+ (extensions `pdo_mysql`, `fileinfo`, `mbstring`), Composer 2, MySQL 8 or MariaDB 10.6+, Apache or Nginx with the document root set to `public/`, and HTTPS.
- A modern browser. Bootstrap, Bootstrap Icons and Chart.js load from the jsDelivr CDN.

## 3. Setup (local, Docker)

```bash
cp .env.example .env          # then edit the change_me values
docker compose up --build
```

| Service | URL |
|---|---|
| JTAMS app | http://localhost:8080 |
| Mailpit (dev email inbox) | http://localhost:8025 |
| phpMyAdmin | http://localhost:8081 (log in with `DB_USER` / `DB_PASS` from `.env`) |

On first start MySQL creates the database and loads `db/01_schema.sql` (structure) and `db/02_seed.sql` (demo data).
To reset to a clean database: `docker compose down -v && docker compose up --build`.

The Docker build runs `composer install`, which installs **PHPMailer**. Without Docker, run `composer install` yourself.

### Demo accounts

| Role | Username | Password |
|---|---|---|
| Administrator | admin | Admin@123 |
| Dispatcher | dispatcher | Dispatch@123 |
| HR | hr | Hr@123456 |
| Company User (Caribbean Cement Distributors) | company | Company@123 |

New companies can self-register from the sign-in page. Change the demo passwords (Account page) before real use.

## 4. Configuration and secrets

All credentials live in `.env`, which is **excluded from Git** (`.gitignore`). Only `.env.example`, containing placeholders, is committed. `docker-compose.yml` reads the same file, so there are no passwords in the repository.

| Setting | Purpose |
|---|---|
| `APP_ENV`, `APP_DEBUG` | `production` / `false` on the live server: technical errors are logged, never shown |
| `APP_URL` | Public HTTPS address, used in email links |
| `DB_*` | MySQL connection (PDO) |
| `MAIL_*` | Authenticated SMTP for PHPMailer. Locally, Mailpit accepts any username/password |

## 5. Email notifications (PHPMailer, authenticated SMTP)

| # | Trigger | Recipient | Code |
|---|---|---|---|
| 1 | Company registration | New company user (welcome / confirmation) | `AuthController::register()` → `app/views/emails/welcome.php` |
| 2 | Service request approved or rejected | The company's contact email and its company users | `RequestsController::decide()` → `app/views/emails/request_decision.php` |

`app/core/Mailer.php` sends via SMTP with `SMTPAuth = true`. If sending fails (wrong credentials, server down, library missing), the error is written to the server log and the user sees a friendly warning. The action itself still succeeds, and no credentials are shown.
**Demo:** register a company or approve a request, then open the Mailpit inbox at http://localhost:8025.

## 6. Selected enhancements

| | Enhancement | Where |
|---|---|---|
| 1 | **Search and filtering** | Employees (keyword + department + status), Service Requests, Job Tracking, Leave (status), Dispatch board (date range + status) |
| 2 | **CSV export** | Reports → choose a report → *CSV*. Role-restricted, validated date range, CSV-formula-injection guard (`ReportsController::csv()`) |
| Bonus | **Dashboard statistics** | Role-specific counts and Chart.js charts (`Stats` model, `DashboardController`) |

## 7. Project structure (simple MVC)

```
public/                 web root – the ONLY folder served by Apache
  index.php             front controller: route → login/role check → CSRF check → controller
  assets/app.css|app.js custom styles, client-side validation
app/
  bootstrap.php         config, error handling, autoloader, secure session
  config/config.php     settings read from the environment (.env)
  config/routes.php     page → controller + allowed roles; sidebar items
  core/                 Database (PDO), Model base class, Controller base class,
                        Auth, Mailer (PHPMailer), Upload, helpers
  controllers/          request handling, validation, authorization, redirects (one per page)
  models/               ALL SQL – PDO prepared statements only
  views/                layouts, forms and escaped HTML output (no SQL)
storage/                uploads and logs – outside the web root
db/01_schema.sql        database structure     db/02_seed.sql   demo data
docs/                   ERD, requirements checklist, contributions, AI declaration, deployment
tests/                  end-to-end smoke test (124 checks)
```

## 8. Security controls (where to find them)

| Control | Location |
|---|---|
| PDO prepared statements for every query | `app/core/Model.php` (`q()`), all `app/models/*` |
| Output escaping (`htmlspecialchars`) | `e()` in `app/core/helpers.php`, used in every view |
| CSRF token on every POST | `csrf_field()` in forms; checked centrally in `public/index.php` |
| Create/update/delete only via POST; logout is POST | `delete_btn()`, all forms; `AuthController::logout()` |
| Password hashing | `password_hash` / `password_verify` in `Auth`, `User`, `AuthController` |
| Session fixation / logout | `session_regenerate_id(true)` in `Auth::attempt()`; `Auth::logout()` destroys session + cookie; HttpOnly, SameSite, Secure-on-HTTPS cookies |
| Role + ownership checks on the server | Route roles in `public/index.php`; ownership in `CompaniesController`, `LocationsController` (`Location::canEdit`), `RequestsController`, `JobsController`, `LeaveController` |
| Safe uploads | `app/core/Upload.php`: size limit, MIME type detected with `finfo`, random server filename, stored outside `public/`, download only for owner/staff |
| Safe errors in production | `app/bootstrap.php` (display_errors off, exception handler → `views/errors/500.php`), PDO errors caught in `public/index.php` |
| Credentials outside the repo | `.env` (git-ignored), `.env.example` placeholders |

## 9. Tests

`tests/smoke.py` is an end-to-end test of every role and workflow: CRUD, validation, ownership and direct-request manipulation, uploads, both emails, CSRF, logout and CSV. It runs without MySQL by using SQLite:

```bash
python3 tests/make_sqlite.py /tmp/jtams.db
DB_DRIVER=sqlite DB_FILE=/tmp/jtams.db MAIL_DRIVER=log php -S 127.0.0.1:8099 -t public &
python3 tests/smoke.py http://127.0.0.1:8099
```

## 10. Deployment

See [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md) for the live HTTPS setup.
**Live URL:** _add your HTTPS URL here_ **Repository:** _add your GitHub URL here_

## 11. Known limitations

- Driver pay uses the rates active at the time the payment is generated; there is no rate history per trip.
- Distances are entered or confirmed manually. There is no map or routing integration.
- Rosters cover day/night/standby shifts only. There is no hour-level scheduling.
- Emails are sent during the web request (not queued). A slow SMTP server delays the page by up to 10 seconds.
- Bootstrap, Bootstrap Icons and Chart.js are loaded from a CDN, so the interface needs internet access to style correctly.
- Uploaded files on the Docker setup live in a named volume (`uploads`); back it up together with the database.

## 12. Further documents

- [docs/ERD.md](docs/ERD.md): entity relationship diagram
- [docs/CHECKLIST.md](docs/CHECKLIST.md): requirements / rubric checklist with evidence
- [docs/CONTRIBUTIONS.md](docs/CONTRIBUTIONS.md): task and contribution record
- [docs/AI_DECLARATION.md](docs/AI_DECLARATION.md): AI-use declaration and third-party attribution

VOCATIONAL TRAINING DEVELOPMENT INSTITUTE

Applied Web Programming

Group/Team Members: 
Barrington Johnson: 2201013325
Romario Mclymont: 2301010275
Dwayne Edwards: 2101011095
Delvian Brown: 2301011767
Yonique Christian: 130080700

Lecturer: Mr. Doron Williams

Date of Completion: December 5, 2026