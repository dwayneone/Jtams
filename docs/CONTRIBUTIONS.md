# Task and Contribution Record

Fill in names and dates. The rows here must agree with the GitHub commit history and with what each member demonstrates.

| Member | Module / area | Main files | Features demonstrated | Key commits (hash / date) |
|---|---|---|---|---|
| Member 1: _name_ | Employee & Leave Management | `EmployeesController`, `LeaveController`, `LeaveApprovalsController`, `HrSetupController`; models `Employee`, `LeaveRequest`, `LeaveType`, `Department`; `views/employees`, `views/leave*`, `views/hr_setup` | Employee CRUD + search/filter (Enhancement 1), leave balance and overlap validation, approvals | |
| Member 2: _name_ | Trucking Dispatch & Rostering | `TrucksController`, `DriversController`, `DispatchController`, `RostersController`; models `Truck`, `Driver`, `Dispatch`, `Roster` | Assignment validation (capacity / licence / double booking), dispatch life cycle, roster generator | |
| Member 3: _name_ | Company Requests & Operations | `AuthController` (register), `CompaniesController`, `LocationsController`, `RequestsController`, `JobsController`; models `Company`, `Location`, `ServiceRequest`, `Job`; `core/Upload.php`, `core/Mailer.php`, `views/emails` | Registration + welcome email, ownership rules, file upload, decision email | |
| Member 4: _name_ | Payments, Reports & Administration | `public/index.php`, `app/bootstrap.php`, `core/Auth.php`, `UsersController`, `PaymentsController`, `RatesController`, `ReportsController`, `DashboardController`; models `User`, `Payment`, `PaymentRate`, `Report`, `Stats` | Login/logout/roles, CSRF, payroll, CSV export (Enhancement 2), dashboard statistics | |

## Shared work

| Item | Members |
|---|---|
| ERD and SQL files (`db/`, `docs/ERD.md`) | |
| README, deployment, video | |
| Testing (`tests/smoke.py`) | |
