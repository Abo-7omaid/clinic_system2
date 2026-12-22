# Clinic Management System

Multi-role **PHP & MySQL** web application designed to manage clinic operations across **Admin**, **Doctor**, **Reception**, and **Patient** portals—backed by a normalized **26-table relational schema**.

---

## Portals & Modules

- **Admin Portal (`admin/`):**
  - Dashboard overview, reporting (`reports.php`), and accounting (`accounting.php`)
  - User management & CRUD APIs (`users.php`, `add_user_api.php`, `update_users_api.php`, `delete_user_api.php`, `refresh_user_api.php`)
  - Role management (`roles.php`, `roles_api.php`)
  - Doctors, patients, appointments, and schedules management
  - Shared navigation sidebar (`sidebar.php`)
- **Doctor Portal (`doctor/`):**
  - Daily dashboard (`dashboard.php`) and visit workflow (`visit.php`)
  - Patient files (`patient_file.php`) and clinical history (`history.php`)
  - Doctor schedule management (`schedule.php`, `schedules_api.php`)
- **Reception Portal (`reception/`):**
  - Unified reception desk dashboard (`dashboard-unified.php`)
  - Patient lookup & registration (`check_patient.php`, `add-patient.php`, `patients.php`)
  - Walk-in / reception booking (`reception_booking.php`, `add_booking_recep_api.php`)
  - Check-in and live queue screens (`checkin.php`, `queue.php`)
- **Patient Portal (`patient/`):**
  - Patient dashboard, self-service booking (`book.php`), appointments list (`appointments.php`), and profile management (`profile.php`)
- **Auth Entry Points:** Login (`index.php`) and password recovery (`forgot-password.php`).

---

## Database Schema

Defined in `new_database.sql` (**26 tables**) grouped by domain:

- **Identity & Access:** `roles`, `users`, `persons`, `password_resets`, `activity_log`
- **Clinical & People:** `doctors`, `patients`, `patient_files`, `clinical_records`, `visits`
- **Scheduling & Queue:** `service_catalog`, `doctor_schedules`, `doctor_exceptions`, `clinic_holidays`, `appointments`, `bookings`, `seats`, `orders`
- **Billing & Accounting:** `payment_methods`, `invoices`, `invoice_items`, `payments`, `expenses`, `refunds`, `cash_ledger`
- **Communication:** `notifications`

---

## Tech Stack

- **Backend:** PHP (`mysqli`)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3 (`medical-theme.css`, `styles.css`), Vanilla JavaScript (`assets/js/app.js`)

---

## Project Structure

```text
clinic_system2/
├── admin/              # Admin portal views & JSON APIs
├── doctor/             # Doctor portal views & schedule API
├── patient/            # Patient self-service portal
├── reception/          # Reception desk, check-in & queue views
├── reception_old_v/    # Earlier reception UI prototypes (kept for reference)
├── assets/             # Stylesheets and JavaScript
├── config.php          # Database connection settings
├── functions.php       # Shared input sanitization helper
├── index.php           # Entry / login page
├── forgot-password.php # Password reset entry
├── new_database.sql    # Full 26-table database schema
└── task.txt            # Team task breakdown notes
```

---

## Local Setup

1. **Requirements:** PHP 8.x (with `mysqli` extension) and MySQL / MariaDB (e.g., XAMPP / Laragon).
2. **Clone the repository:**
   ```bash
   git clone https://github.com/Abo-7omaid/clinic_system2.git
   ```
3. **Import the database:**
   - Create a database (e.g., `clinic_db`) and import `new_database.sql`.
4. **Update `config.php`:**
   - Replace the local host, username, password, and database name with your own environment settings. *(Do not commit real passwords to public repositories.)*
5. **Run locally:** Serve the project root via Apache/Nginx or `php -S localhost:8000`.

---

## Notes & Security Hygiene

- This repository represents an academic/team development snapshot; `reception_old_v/` contains earlier UI iterations.
- For any production deployment, migrate credentials out of `config.php` into environment variables, enforce CSRF protection and rate limiting across forms, and use parameterized prepared statements for all database queries.

## Author

**Ahmed Alrubaiee** — [github.com/Abo-7omaid](https://github.com/Abo-7omaid)
