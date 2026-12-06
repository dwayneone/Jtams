# AI-Use Declaration and Third-Party Attribution

## AI use

_Edit this section so that it is accurate for your group before you submit._

| Tool | What it was used for | How the output was checked |
|---|---|---|
| Claude (Anthropic) | Restructuring the existing application into the controllers / models / views layout; adding the PHPMailer notifications, the safe file upload, environment-based configuration and production error handling; extending the smoke tests; drafting the README and documentation | Every member reviewed the code for their module, ran the application and the smoke test suite, and can explain the code attributed to them |
| _other tools, if any_ | | |

Every member is responsible for understanding and explaining the submitted code, as required by the project brief.

## Third-party packages and assets

| Package / asset | Version | Licence | Use |
|---|---|---|---|
| [Bootstrap](https://getbootstrap.com) | 5.3.3 (CDN) | MIT | Layout, components, form validation styles |
| [Bootstrap Icons](https://icons.getbootstrap.com) | 1.11.3 (CDN) | MIT | Icons |
| [Chart.js](https://www.chartjs.org) | 4.4.3 (CDN) | MIT | Dashboard charts |
| [PHPMailer](https://github.com/PHPMailer/PHPMailer) | ^7.4 (Composer) | LGPL-2.1 | Authenticated SMTP email |
| [Mailpit](https://github.com/axllent/mailpit) | Docker image | MIT | Development email sandbox (not deployed) |
| [phpMyAdmin](https://www.phpmyadmin.net) | 5 (Docker image) | GPL-2.0 | Development database browser (not deployed) |
| PHP 8.3 / Apache, MySQL 8.0 | Docker images | PHP / Apache / GPL | Runtime |

No templates or images from other sources were used. Demo data in `db/02_seed.sql` is fictitious.
