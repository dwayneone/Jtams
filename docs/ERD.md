# JTAMS – Entity Relationship Diagram

18 tables. PK = primary key, FK = foreign key, UK = unique. Image versions: [ERD.png](ERD.png), [ERD.svg](ERD.svg). Source of truth: `db/01_schema.sql`.

```mermaid
erDiagram
    departments {
        int id PK
        string name UK
        string description
    }
    leave_types {
        int id PK
        string name UK
        int days_allowed
    }
    employees {
        int id PK
        string employee_no UK
        string first_name
        string last_name
        string email UK
        string phone
        string address
        int department_id FK
        string job_title
        date hire_date
        string status
        datetime created_at
    }
    employee_history {
        int id PK
        int employee_id FK
        date event_date
        string event
        string notes
    }
    companies {
        int id PK
        string name UK
        string contact_person
        string email
        string phone
        string address
        datetime created_at
    }
    users {
        int id PK
        string username UK
        string password_hash
        string full_name
        string email
        string role
        int employee_id FK
        int company_id FK
        bool active
        datetime created_at
    }
    leave_requests {
        int id PK
        int employee_id FK
        int leave_type_id FK
        date start_date
        date end_date
        int days
        string reason
        string status
        int reviewed_by FK
        string review_note
        datetime reviewed_at
        datetime created_at
    }
    trucks {
        int id PK
        string plate_no UK
        string make_model
        decimal capacity_tons
        string status
        datetime created_at
    }
    drivers {
        int id PK
        int employee_id FK
        string name
        string license_no UK
        date license_expiry
        string phone
        string status
        datetime created_at
    }
    locations {
        int id PK
        int company_id FK
        string name
        string parish
        string address
    }
    service_requests {
        int id PK
        int company_id FK
        int pickup_location_id FK
        int dest_location_id FK
        string cargo_description
        decimal weight_tons
        decimal distance_km
        date requested_date
        string status
        string review_note
        int reviewed_by FK
        string attachment_file
        string attachment_name
        string attachment_mime
        datetime created_at
    }
    delivery_jobs {
        int id PK
        int request_id FK
        string status
        datetime created_at
        datetime updated_at
    }
    dispatch_assignments {
        int id PK
        int job_id FK
        int truck_id FK
        int driver_id FK
        date dispatch_date
        string status
        int created_by FK
        datetime created_at
    }
    rosters {
        int id PK
        date roster_date
        int driver_id FK
        int truck_id FK
        int assignment_id FK
        string shift
        string notes
    }
    payment_rates {
        int id PK
        string name
        string rate_type
        decimal rate
        bool active
        datetime created_at
    }
    payments {
        int id PK
        int driver_id FK
        date period_start
        date period_end
        int trip_count
        decimal total_weight
        decimal total_distance
        decimal trip_amount
        decimal weight_amount
        decimal distance_amount
        decimal total
        string status
        datetime paid_at
        int created_by FK
        datetime created_at
    }
    trips {
        int id PK
        int assignment_id FK
        int driver_id FK
        int truck_id FK
        date trip_date
        decimal weight_tons
        decimal distance_km
        int payment_id FK
    }
    reports {
        int id PK
        string title
        string report_type
        date date_from
        date date_to
        int row_count
        int generated_by FK
        datetime created_at
    }
    departments o|--o{ employees : "department_id"
    employees ||--o{ employee_history : "employee_id"
    employees o|--o{ users : "employee_id"
    companies o|--o{ users : "company_id"
    employees ||--o{ leave_requests : "employee_id"
    leave_types ||--o{ leave_requests : "leave_type_id"
    users o|--o{ leave_requests : "reviewed_by"
    employees o|--o{ drivers : "employee_id"
    companies o|--o{ locations : "company_id"
    companies ||--o{ service_requests : "company_id"
    locations ||--o{ service_requests : "pickup_location_id"
    locations ||--o{ service_requests : "dest_location_id"
    users o|--o{ service_requests : "reviewed_by"
    service_requests ||--o| delivery_jobs : "request_id"
    delivery_jobs ||--o{ dispatch_assignments : "job_id"
    trucks ||--o{ dispatch_assignments : "truck_id"
    drivers ||--o{ dispatch_assignments : "driver_id"
    users o|--o{ dispatch_assignments : "created_by"
    drivers ||--o{ rosters : "driver_id"
    trucks o|--o{ rosters : "truck_id"
    dispatch_assignments o|--o{ rosters : "assignment_id"
    drivers ||--o{ payments : "driver_id"
    users o|--o{ payments : "created_by"
    dispatch_assignments ||--o| trips : "assignment_id"
    drivers ||--o{ trips : "driver_id"
    trucks ||--o{ trips : "truck_id"
    payments o|--o{ trips : "payment_id"
    users o|--o{ reports : "generated_by"
```

## Main relationships

| Relationship | Meaning |
|---|---|
| companies 1 — * service_requests | A company submits many requests (ownership for company users) |
| companies 1 — * users (role=company) | Company user accounts belong to one company |
| companies 0..1 — * locations | NULL company = shared location; otherwise owned by that company |
| service_requests 1 — 0..1 delivery_jobs | Approving a request creates exactly one job |
| delivery_jobs 1 — * dispatch_assignments | A job may be re-assigned after a cancellation |
| trucks / drivers 1 — * dispatch_assignments | Double-booking is blocked per date in `Dispatch::validateAssignment()` |
| dispatch_assignments 1 — 0..1 trips | Completing a dispatch records one trip for payroll |
| payments 0..1 — * trips | A payment covers the unpaid trips in its period |
| employees 1 — * leave_requests, employee_history | HR records |
| users 0..1 — 0..1 employees | Staff accounts can be linked to their employee record (own leave) |
