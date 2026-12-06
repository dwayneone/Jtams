# JTAMS – Requirements and Rubric Checklist

Tick each item after you have demonstrated it in the running app. Fill in the member column from your task record.

## Group information

| | |
|---|---|
| Project title | Jamaica Trucking Administrative Management System (JTAMS) |
| Organization / user group | Jamaican trucking operators and their client companies |
| Group members | _Member 1, Member 2, Member 3, Member 4_ |
| Selected enhancement 1 | Search and filtering |
| Selected enhancement 2 | CSV export (reports) |
| Bonus enhancement | Dashboard statistics |
| Lecturer approval date | _____ |

## Project completion checklist

| Deliverable | Done | Evidence (file / page) | Primary member |
|---|---|---|---|
| Problem, users and workflows defined | ☐ | README §1 | |
| Responsive Bootstrap interface completed | ☐ | `app/views/layouts/layout.php` (offcanvas sidebar under 992px), `public/assets/app.css` | |
| PHP fundamentals and reusable views demonstrated | ☐ | `app/views/helpers.php` (`f_input`, `badge`, `delete_btn`), `app/models/LeaveRequest.php::balances()`, `Payment::calculate()` | |
| Server-side validation and feedback completed | ☐ | `validate()` in `ServiceRequest`, `LeaveRequest`, `Dispatch`; `failValidation()` re-renders forms with submitted values | |
| ERD and SQL initialization file completed | ☐ | `docs/ERD.md`, `docs/ERD.png`, `db/01_schema.sql`, `db/02_seed.sql` | |
| PDO prepared statements and CRUD completed | ☐ | `app/core/Model.php`, `app/models/*` | |
| Registration, login and logout completed | ☐ | `AuthController`, `app/core/Auth.php` | |
| User ownership and administrator access enforced | ☐ | `CompaniesController`, `LocationsController`, `RequestsController`, `JobsController`, route roles in `public/index.php` | |
| CSRF, output escaping and secure state changes | ☐ | `public/index.php` (CSRF), `e()`, POST-only delete/logout | |
| Safe file or image upload completed | ☐ | `app/core/Upload.php`; New Service Request form | |
| Registration email demonstrated | ☐ | Register a company → Mailpit inbox | |
| Application-event email demonstrated | ☐ | Approve/reject a request → Mailpit inbox | |
| Enhancement 1 completed and approved | ☐ | Employees / Requests / Jobs / Dispatch filters | |
| Enhancement 2 completed and approved | ☐ | Reports → CSV | |
| GitHub repository and contribution record submitted | ☐ | `docs/CONTRIBUTIONS.md` | |
| README, .env, attribution and AI declaration submitted | ☐ | `README.md`, `.env.example`, `docs/AI_DECLARATION.md` | |
| Live HTTPS deployment available | ☐ | `docs/DEPLOYMENT.md` | |
| Video and presentation completed | ☐ | | |

## Presentation demo script (suggested order, 3–5 min)

1. **Problem and users:** dashboard as admin; point out the four roles.
2. **Registration and welcome email:** register a new company, then show the email in Mailpit (http://localhost:8026).
3. **Login / logout / roles:** log in as the new company. Show its limited menu. Sign out (a POST form).
4. **CRUD and validation:** as the company, submit a request with the same pickup and destination. The specific error appears and your typed values stay in the form. Fix it, attach a PDF, and submit.
5. **Upload validation:** try a `.exe` renamed to `.png`; it is rejected by the MIME check.
6. **Ownership:** as company `acme`, open `index.php?page=locations&edit=4` (owned by another company). The result is **403**. Opening another company's job returns **404**.
7. **Admin / dispatcher and application email:** approve the request, then show the decision email in Mailpit.
8. **Dispatch:** assign a truck and driver, then Start → Complete; the trip appears in payroll.
9. **Enhancements:** employee search and filter; Reports → run → CSV download.
10. **Error state:** submit any form after the session expires, or tamper with the CSRF value. The result is a 400 page with no technical details.
11. **Database:** show the ERD and explain one prepared query, e.g. `Job::find()` in `app/models/Job.php`.

## Screenshots to capture (submission item 8)

Desktop and mobile (DevTools ≈ 375px wide) for: sign-in, registration with validation errors, dashboard (admin and company), new service request, requests list with attachment, dispatch board, job tracking progress, employees with filter, reports with CSV button, pay slip, Mailpit showing both emails, 403 page.
