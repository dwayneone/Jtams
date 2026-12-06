-- JTAMS schema (MySQL 8 / MariaDB)
-- Loaded automatically by the MySQL container on first start, followed by 02_seed.sql.
-- To load manually: mysql -u <user> -p <database> < db/01_schema.sql && mysql -u <user> -p <database> < db/02_seed.sql
CREATE TABLE departments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  description VARCHAR(255) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE leave_types (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL UNIQUE,
  days_allowed INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE employees (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employee_no VARCHAR(30) NOT NULL UNIQUE,
  first_name VARCHAR(80) NOT NULL,
  last_name VARCHAR(80) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  phone VARCHAR(30) NULL,
  address VARCHAR(255) NULL,
  department_id INT NULL,
  job_title VARCHAR(100) NULL,
  hire_date DATE NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'Active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE employee_history (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employee_id INT NOT NULL,
  event_date DATE NOT NULL,
  event VARCHAR(100) NOT NULL,
  notes VARCHAR(255) NULL,
  FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE companies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL UNIQUE,
  contact_person VARCHAR(100) NULL,
  email VARCHAR(150) NULL,
  phone VARCHAR(30) NULL,
  address VARCHAR(255) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NULL,
  role VARCHAR(20) NOT NULL,           -- admin | dispatcher | hr | company
  employee_id INT NULL,
  company_id INT NULL,
  active TINYINT NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE SET NULL,
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE leave_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employee_id INT NOT NULL,
  leave_type_id INT NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  days INT NOT NULL,
  reason VARCHAR(255) NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'Pending',  -- Pending | Approved | Rejected | Cancelled
  reviewed_by INT NULL,
  review_note VARCHAR(255) NULL,
  reviewed_at TIMESTAMP NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
  FOREIGN KEY (leave_type_id) REFERENCES leave_types(id),
  FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE trucks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  plate_no VARCHAR(20) NOT NULL UNIQUE,
  make_model VARCHAR(100) NULL,
  capacity_tons DECIMAL(8,2) NOT NULL DEFAULT 0,
  status VARCHAR(20) NOT NULL DEFAULT 'Available',  -- Available | On Dispatch | Maintenance
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE drivers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employee_id INT NULL,
  name VARCHAR(120) NOT NULL,
  license_no VARCHAR(40) NOT NULL UNIQUE,
  license_expiry DATE NOT NULL,
  phone VARCHAR(30) NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'Active',  -- Active | Inactive
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE locations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  company_id INT NULL,                 -- NULL = shared location
  name VARCHAR(120) NOT NULL,
  parish VARCHAR(60) NULL,
  address VARCHAR(255) NULL,
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE service_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  company_id INT NOT NULL,
  pickup_location_id INT NOT NULL,
  dest_location_id INT NOT NULL,
  cargo_description VARCHAR(255) NOT NULL,
  weight_tons DECIMAL(8,2) NOT NULL,
  distance_km DECIMAL(8,2) NOT NULL DEFAULT 0,
  requested_date DATE NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'Pending',  -- Pending | Approved | Rejected | Cancelled
  review_note VARCHAR(255) NULL,
  reviewed_by INT NULL,
  attachment_file VARCHAR(64) NULL,      -- random server-generated name in storage/uploads/requests
  attachment_name VARCHAR(255) NULL,     -- original file name (display only)
  attachment_mime VARCHAR(50) NULL,      -- detected with finfo: application/pdf | image/jpeg | image/png
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
  FOREIGN KEY (pickup_location_id) REFERENCES locations(id),
  FOREIGN KEY (dest_location_id) REFERENCES locations(id),
  FOREIGN KEY (reviewed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE delivery_jobs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  request_id INT NOT NULL UNIQUE,
  status VARCHAR(20) NOT NULL DEFAULT 'Pending Dispatch', -- Pending Dispatch | Dispatched | In Transit | Delivered | Cancelled
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (request_id) REFERENCES service_requests(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE dispatch_assignments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  job_id INT NOT NULL,
  truck_id INT NOT NULL,
  driver_id INT NOT NULL,
  dispatch_date DATE NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'Scheduled', -- Scheduled | In Transit | Completed | Cancelled
  created_by INT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (job_id) REFERENCES delivery_jobs(id) ON DELETE CASCADE,
  FOREIGN KEY (truck_id) REFERENCES trucks(id),
  FOREIGN KEY (driver_id) REFERENCES drivers(id),
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE rosters (
  id INT AUTO_INCREMENT PRIMARY KEY,
  roster_date DATE NOT NULL,
  driver_id INT NOT NULL,
  truck_id INT NULL,
  assignment_id INT NULL,
  shift VARCHAR(20) NOT NULL DEFAULT 'Day',
  notes VARCHAR(255) NULL,
  FOREIGN KEY (driver_id) REFERENCES drivers(id) ON DELETE CASCADE,
  FOREIGN KEY (truck_id) REFERENCES trucks(id) ON DELETE SET NULL,
  FOREIGN KEY (assignment_id) REFERENCES dispatch_assignments(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE payment_rates (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  rate_type VARCHAR(20) NOT NULL,      -- trip | weight | distance
  rate DECIMAL(10,2) NOT NULL,
  active TINYINT NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  driver_id INT NOT NULL,
  period_start DATE NOT NULL,
  period_end DATE NOT NULL,
  trip_count INT NOT NULL,
  total_weight DECIMAL(10,2) NOT NULL,
  total_distance DECIMAL(10,2) NOT NULL,
  trip_amount DECIMAL(12,2) NOT NULL,
  weight_amount DECIMAL(12,2) NOT NULL,
  distance_amount DECIMAL(12,2) NOT NULL,
  total DECIMAL(12,2) NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'Pending',  -- Pending | Paid
  paid_at TIMESTAMP NULL,
  created_by INT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (driver_id) REFERENCES drivers(id),
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE trips (
  id INT AUTO_INCREMENT PRIMARY KEY,
  assignment_id INT NOT NULL UNIQUE,
  driver_id INT NOT NULL,
  truck_id INT NOT NULL,
  trip_date DATE NOT NULL,
  weight_tons DECIMAL(8,2) NOT NULL,
  distance_km DECIMAL(8,2) NOT NULL,
  payment_id INT NULL,
  FOREIGN KEY (assignment_id) REFERENCES dispatch_assignments(id) ON DELETE CASCADE,
  FOREIGN KEY (driver_id) REFERENCES drivers(id),
  FOREIGN KEY (truck_id) REFERENCES trucks(id),
  FOREIGN KEY (payment_id) REFERENCES payments(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  report_type VARCHAR(40) NOT NULL,
  date_from DATE NULL,
  date_to DATE NULL,
  row_count INT NOT NULL DEFAULT 0,
  generated_by INT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (generated_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;