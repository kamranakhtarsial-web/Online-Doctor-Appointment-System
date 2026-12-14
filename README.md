# Online Doctor Appointment System (MedCare Clinic)

> **Live Deployment (Railway):** [`online-doctor-appointment-system-production.up.railway.app`](https://online-doctor-appointment-system-production.up.railway.app/) · **Portal Login:** [`/login.php`](https://online-doctor-appointment-system-production.up.railway.app/login.php) · **Admin Console:** [`/admin/index.php`](https://online-doctor-appointment-system-production.up.railway.app/admin/index.php)

A full-stack **PHP 8 + MySQL/MariaDB** web application designed for **XAMPP / WAMP**. It connects patients, physicians, and clinic administrators through dedicated portals for online doctor discovery, appointment booking, schedule management, and clinical operations.

---

## Key Features

### 1. Public Website (`Online-Doctor-Appointment-System/`)
- **Modern Responsive Healthcare UI:** Sticky glassmorphism header, mobile slide-out navigation drawer, hero quick-search, department showcase, specialist directory, and health blog (`375px` mobile, `768px` tablet, `1440px` desktop).
- **Doctor Search & Filter (`Doctors.php`):** Filter active specialists by physician name, department/specialization, hospital, and city with instant client-side refinement and prepared SQL queries.
- **Smart Appointment Booking Modal (`header.php`, `footer.php`, `js/app-ui.js`):** Choosing a department dynamically filters the doctor list; clicking **Book with Doctor** on any doctor card pre-selects that physician and department.
- **Dynamic Health Blog (`blog.php`, `single-blog.php`):** Keyword search, category filtering with live post counts, and recent articles pulled from MySQL.
- **Contact & Feedback (`contact.php`):** CSRF-protected contact form persisting messages into the `feedback` table with toast confirmation.

### 2. Patient Portal (`Online-Doctor-Appointment-System/patient/`)
- **Registration & Unified Login (`patient/register.php`, `login.php`):** Bcrypt-secured patient signup and tabbed login screen supporting both **Patient** and **Doctor** roles.
- **Patient Dashboard (`patient/dashboard.php`):** Appointment summary KPIs, upcoming/past appointment history, new booking form with dependent department-doctor dropdowns, pending appointment cancellation, and profile updates.

### 3. Doctor Portal (`Online-Doctor-Appointment-System/doctor/`)
- **Doctor Dashboard (`doctor/index.php`):** Total, Today's, Confirmed, and Pending appointment KPI cards, recent appointments table, and Chart.js schedule breakdown doughnut chart.
- **Doctor-Scoped Appointments (`appointment.php`, `addappointment.php`, `updateappoint.php`, `delappoint.php`):** View all or today's schedule (`?today=1`), add, edit, and delete appointments strictly scoped to the logged-in doctor's `doctorid`.

### 4. Admin Panel (`Online-Doctor-Appointment-System/admin/`)
- **Admin Dashboard (`admin/dashboard.php`):** Live KPI cards (Doctors, Patients, Today/Total Appointments, Hospitals/Departments), recent appointments table, and Chart.js Appointments by Department bar chart.
- **Complete CRUD Modules:** Doctors (with printable profile view `detail.php`), Patients, Appointments, Departments/Specializations, Doctor Specialties (`doctorspecialize.php`), Hospitals, Cities, Health Blog & Categories, Staff Users, Patient Feedback, and Site Settings.

---

## Project Structure

```text
Online-Doctor-Appointment-System-main/
├── README.md
└── Online-Doctor-Appointment-System/
    ├── config/
    │   ├── db.php                 # Shared mysqli (utf8mb4) & prepared-statement helpers
    │   └── auth.php               # Secure sessions, role guards, CSRF, XSS escaping, safe uploads
    ├── css/
    │   ├── modern-theme.css       # Public site & auth design system
    │   └── portal-theme.css       # Admin, Doctor & Patient portal styling
    ├── js/
    │   └── app-ui.js              # Drawer, booking modal, dependent dropdowns & toasts
    ├── admin/
    │   ├── Database/doctor.sql    # InnoDB utf8mb4 schema & bcrypt-hashed seed data (13 tables)
    │   ├── uploads/               # Local images (doctor/, specialization/, hospital/, thumbnail/, setting/)
    │   ├── includes/              # Shared admin layout partials
    │   └── *.php                  # Admin login, dashboard & CRUD modules
    ├── doctor/
    │   ├── includes/              # Shared doctor layout partials
    │   └── *.php                  # Doctor dashboard & scoped appointment management
    ├── patient/
    │   ├── register.php           # Patient registration
    │   ├── dashboard.php          # Patient dashboard, booking & profile management
    │   └── logout.php
    ├── index.php                  # Home page
    ├── Department.php             # Departments directory
    ├── Doctors.php                # Searchable doctor directory
    ├── blog.php / single-blog.php # Health blog & article view
    ├── about.php / contact.php    # About & contact/feedback
    └── login.php                  # Unified Patient & Doctor login
```

---

## Security & Engineering Standards

- **100% Prepared Statements:** Every SQL query uses `mysqli` prepared statements (`prepare` / `bind_param` / `execute`).
- **Password Security:** All passwords use PHP `password_hash()` (`PASSWORD_BCRYPT`) and `password_verify()`, with `session_regenerate_id(true)` on login.
- **Session & CSRF Protection:** `HttpOnly` + `SameSite=Lax` cookies, role guards (`require_admin()`, `require_doctor()`, `require_patient()`), and CSRF tokens on all POST/delete actions.
- **XSS & Upload Safety:** All HTML output uses `e()` (`htmlspecialchars`), and file uploads verify MIME type, `getimagesize()`, and a 3 MB size limit while preserving existing filenames on edits if no new file is chosen.
- **100% Local Assets:** All doctor portraits, department photos, blog thumbnails, hospital images, and clinic logos are stored locally under `admin/uploads/`.

---

## Local Setup & Run Commands (XAMPP / WAMP)

### Step 1: Import the Database
1. Start **MySQL** in the XAMPP Control Panel.
2. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) and import:
   ```text
   Online-Doctor-Appointment-System/admin/Database/doctor.sql
   ```
   *(Or run via CLI: `C:\xampp\mysql\bin\mysql.exe -u root < Online-Doctor-Appointment-System\admin\Database\doctor.sql`)*

*(Default DB settings in `Online-Doctor-Appointment-System/config/db.php`: host `localhost`, user `root`, password `""`, database `doctor`.)*

### Step 2: Run the App

#### Option A — Quick Start with PHP Built-in Server (No Copying Needed)
```powershell
C:\xampp\php\php.exe -S localhost:8000 -t "E:\Online-Doctor-Appointment-System-main\Online-Doctor-Appointment-System"
```
- **Public Site:** `http://localhost:8000/index.php`
- **Patient / Doctor Login:** `http://localhost:8000/login.php`
- **Patient Registration:** `http://localhost:8000/patient/register.php`
- **Admin Dashboard:** `http://localhost:8000/admin/index.php`

#### Option B — Run via XAMPP Apache (`htdocs`)
Create a directory junction (or copy the folder) into `C:\xampp\htdocs\`, then start **Apache** and **MySQL** in XAMPP:
```powershell
cmd /c mklink /J "C:\xampp\htdocs\Online-Doctor-Appointment-System" "E:\Online-Doctor-Appointment-System-main\Online-Doctor-Appointment-System"
```
- **Public Site:** `http://localhost/Online-Doctor-Appointment-System/index.php`
- **Patient / Doctor Login:** `http://localhost/Online-Doctor-Appointment-System/login.php`
- **Admin Dashboard:** `http://localhost/Online-Doctor-Appointment-System/admin/index.php`

---

## Demo Login Credentials

| Role | Portal URL | Email / Username | Password |
|---|---|---|---|
| **Administrator** | `admin/index.php` | `admin@medcare.local` | `Admin@123` |
| **Doctor (Cardiology)** | `login.php?tab=doctor` | `sarah.mitchell@medcare.local` | `Doctor@123` |
| **Doctor (Neurology)** | `login.php?tab=doctor` | `imran.qureshi@medcare.local` | `Doctor@123` |
| **Doctor (Pediatrics)** | `login.php?tab=doctor` | `elena.rostova@medcare.local` | `Doctor@123` |
| **Patient** | `login.php?tab=patient` | `ali.raza@medcare.local` | `Patient@123` |
| **Patient** | `login.php?tab=patient` | `sana.tariq@medcare.local` | `Patient@123` |
