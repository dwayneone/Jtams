-- Demo data. Logins: admin/Admin@123, dispatcher/Dispatch@123, hr/Hr@123456, company/Company@123
INSERT INTO departments (id, name, description) VALUES
 (1,'Administration','Management and back-office'),
 (2,'Dispatch','Dispatch and logistics control'),
 (3,'Drivers','Truck drivers'),
 (4,'Human Resources','Employee administration'),
 (5,'Maintenance','Fleet maintenance');

INSERT INTO leave_types (id, name, days_allowed) VALUES
 (1,'Vacation',15),(2,'Sick',10),(3,'Casual',5);

INSERT INTO employees (id, employee_no, first_name, last_name, email, phone, address, department_id, job_title, hire_date, status) VALUES
 (1,'EMP-0001','Marcia','Campbell','marcia.campbell@jtams.example','876-555-0101','12 Hope Rd, Kingston',1,'Operations Manager','2019-03-04','Active'),
 (2,'EMP-0002','Andre','Reid','andre.reid@jtams.example','876-555-0102','5 Mannings Hill Rd, St. Andrew',2,'Senior Dispatcher','2020-06-15','Active'),
 (3,'EMP-0003','Keisha','Morgan','keisha.morgan@jtams.example','876-555-0103','88 Spanish Town Rd, Kingston',4,'HR Officer','2021-01-11','Active'),
 (4,'EMP-0004','Tyrone','Francis','tyrone.francis@jtams.example','876-555-0104','3 Old Harbour Rd, St. Catherine',3,'Truck Driver','2018-09-03','Active'),
 (5,'EMP-0005','Shanice','Brown','shanice.brown@jtams.example','876-555-0105','27 Portmore Pines, St. Catherine',3,'Truck Driver','2022-02-21','Active'),
 (6,'EMP-0006','Omar','Wright','omar.wright@jtams.example','876-555-0106','9 May Pen Rd, Clarendon',3,'Truck Driver','2023-05-08','Active'),
 (7,'EMP-0007','Nadine','Thompson','nadine.thompson@jtams.example','876-555-0107','41 Constant Spring Rd, St. Andrew',5,'Fleet Mechanic','2020-11-30','Active'),
 (8,'EMP-0008','Devon','Clarke','devon.clarke@jtams.example','876-555-0108','6 Bog Walk Rd, St. Catherine',3,'Truck Driver','2024-01-15','Active');

INSERT INTO employee_history (employee_id, event_date, event, notes) VALUES
 (1,'2019-03-04','Hired','Joined as Operations Manager'),
 (2,'2020-06-15','Hired','Joined as Dispatcher'),
 (2,'2022-04-01','Promoted','Senior Dispatcher'),
 (3,'2021-01-11','Hired','Joined as HR Officer'),
 (4,'2018-09-03','Hired','Joined as Truck Driver'),
 (5,'2022-02-21','Hired','Joined as Truck Driver'),
 (6,'2023-05-08','Hired','Joined as Truck Driver'),
 (7,'2020-11-30','Hired','Joined as Fleet Mechanic'),
 (8,'2024-01-15','Hired','Joined as Truck Driver');

INSERT INTO companies (id, name, contact_person, email, phone, address) VALUES
 (1,'Caribbean Cement Distributors','Paul Henry','orders@ccd.example','876-555-0201','Rock Pen, Kingston'),
 (2,'Island Fresh Produce Ltd','Lorna Gayle','dispatch@islandfresh.example','876-555-0202','Spanish Town, St. Catherine');

INSERT INTO users (id, username, password_hash, full_name, email, role, employee_id, company_id, active) VALUES
 (1,'admin','$2y$10$MY1.USuvNLwzyTOyCyAC3.4OYdHpYR0ReKoe.KXxFxIblWHbeLUfi','System Administrator','admin@jtams.example','admin',1,NULL,1),
 (2,'dispatcher','$2y$10$WhU3VGzUCnpBN9ednFS1ouoHOs.Xrsc7nf9oLhY6yLuaC9s8FZA9G','Andre Reid','andre.reid@jtams.example','dispatcher',2,NULL,1),
 (3,'hr','$2y$10$BbX5A9680l3xV4cGijOuJePKywnkTwb4SVy5S48sqagT1p0nn5Amm','Keisha Morgan','keisha.morgan@jtams.example','hr',3,NULL,1),
 (4,'company','$2y$10$N6JOvS6QmbxqJvf60HfOK.ur1/uD9Eg7qvhxiWUBCCNNCw5lxyFki','Paul Henry','orders@ccd.example','company',NULL,1,1);

INSERT INTO trucks (id, plate_no, make_model, capacity_tons, status) VALUES
 (1,'JT-1001','Isuzu FVR',10.00,'Available'),
 (2,'JT-1002','Hino 500',12.50,'Available'),
 (3,'JT-1003','Mack Granite',25.00,'Available'),
 (4,'JT-1004','Freightliner M2',15.00,'Maintenance');

INSERT INTO drivers (id, employee_id, name, license_no, license_expiry, phone, status) VALUES
 (1,4,'Tyrone Francis','DL-884512','2028-08-30','876-555-0104','Active'),
 (2,5,'Shanice Brown','DL-771204','2027-05-12','876-555-0105','Active'),
 (3,6,'Omar Wright','DL-990871','2029-01-19','876-555-0106','Active'),
 (4,8,'Devon Clarke','DL-663390','2026-10-01','876-555-0108','Active');

INSERT INTO locations (id, company_id, name, parish, address) VALUES
 (1,NULL,'Kingston Wharves','Kingston','Port Royal St, Kingston'),
 (2,NULL,'Montego Bay Freeport','St. James','Montego Bay'),
 (3,NULL,'Spanish Town Depot','St. Catherine','Spanish Town'),
 (4,1,'CCD Rock Pen Plant','Kingston','Rock Pen'),
 (5,1,'Mandeville Hardware Site','Manchester','Mandeville'),
 (6,2,'Island Fresh Packing House','St. Catherine','Old Harbour');

INSERT INTO payment_rates (id, name, rate_type, rate, active) VALUES
 (1,'Base rate per trip','trip',5000.00,1),
 (2,'Rate per ton hauled','weight',450.00,1),
 (3,'Rate per kilometre','distance',60.00,1);

INSERT INTO service_requests (id, company_id, pickup_location_id, dest_location_id, cargo_description, weight_tons, distance_km, requested_date, status, review_note, reviewed_by, created_at) VALUES
 (1,1,4,5,'Bagged cement (400 bags)',18.00,110.00,'2026-11-10','Approved','Approved',2,'2026-11-05 09:00:00'),
 (2,1,4,2,'Steel rods',12.00,180.00,'2026-11-18','Approved','Approved',2,'2026-11-12 10:30:00'),
 (3,2,6,1,'Packaged produce',8.00,45.00,'2026-12-02','Approved','Approved',2,'2026-11-26 14:15:00'),
 (4,1,4,3,'Cement blocks',14.00,30.00,'2026-12-04','Pending',NULL,NULL,'2026-11-29 08:20:00'),
 (5,2,6,3,'Fresh vegetables',6.00,25.00,'2026-12-03','Pending',NULL,NULL,'2026-11-30 16:45:00');

INSERT INTO delivery_jobs (id, request_id, status, created_at) VALUES
 (1,1,'Delivered','2026-11-05 11:00:00'),
 (2,2,'Delivered','2026-11-12 12:00:00'),
 (3,3,'Dispatched','2026-11-26 15:00:00');

INSERT INTO dispatch_assignments (id, job_id, truck_id, driver_id, dispatch_date, status, created_by) VALUES
 (1,1,3,1,'2026-11-10','Completed',2),
 (2,2,2,2,'2026-11-18','Completed',2),
 (3,3,1,3,'2026-12-02','Scheduled',2);

INSERT INTO trips (id, assignment_id, driver_id, truck_id, trip_date, weight_tons, distance_km) VALUES
 (1,1,1,3,'2026-11-10',18.00,110.00),
 (2,2,2,2,'2026-11-18',12.00,180.00);

INSERT INTO rosters (roster_date, driver_id, truck_id, assignment_id, shift, notes) VALUES
 ('2026-12-02',3,1,3,'Day','Job #3');

INSERT INTO leave_requests (employee_id, leave_type_id, start_date, end_date, days, reason, status, reviewed_by, review_note) VALUES
 (4,1,'2026-08-10','2026-08-14',5,'Family vacation','Approved',3,'Enjoy'),
 (5,2,'2026-11-23','2026-11-24',2,'Flu','Approved',3,'Get well'),
 (6,3,'2026-12-07','2026-12-08',2,'Personal errand','Pending',NULL,NULL);