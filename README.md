# MediCare HMS — Hospital Management System

Advanced Hospital Management System built with core PHP, MySQL & PDO — 6 role-based portals (Admin, Doctor, Receptionist, Nurse, Staff, Patient), custom MVC architecture, doctor fee-split billing, ward/bed management, live queue system & secure RBAC.

---

## ✨ Features

| Module | Description |
|---|---|
| **Authentication** | Session-based login for **6 roles** — Admin, Doctor, Receptionist, Nurse, Support Staff, Patient. Patients can self-register. Passwords hashed with `password_hash()`/`password_verify()`. CSRF protection on every form. |
| **Admin Dashboard** | Live stats, 7-day appointment & revenue trend charts, recent activity log. |
| **Doctors** | Full CRUD by admin — specialization, qualification, fee, fee-split percentage, schedule, room. |
| **Receptionists** | Full CRUD by admin. |
| **Nurses & Support Staff** | Full CRUD by admin — designation & department fields. Each gets its own portal with read access to patients, appointments, wards, and lab reports. |
| **Patients** | Registration & full medical profile (blood group, BP, allergies, guardian) — managed by staff, with a searchable directory. |
| **Appointments** | Booking, status workflow (pending → confirmed → completed/cancelled), conflict checking, doctor & patient views. |
| **Prescriptions** | Doctors write multi-medicine prescriptions tied to an appointment; printable view; visible in the patient portal. |
| **Pharmacy** | Medicine inventory, stock-in, low-stock & expiry alerts, and stock is automatically deducted when a medicine is added to a bill. |
| **Wards & Beds** | Ward creation with auto-generated beds, patient admission/discharge, live occupancy. |
| **Lab** | Test catalogue, ordering, result entry, patient-facing report viewing. |
| **Billing** | Structured multi-item invoices (consultation / medicine / lab test / room charge / other), automatic doctor-vs-hospital fee split on consultation items, discounts, partial/full payments, printable invoice. |
| **Doctor Earnings Report** | Per-doctor breakdown of consultations billed, doctor's share vs. hospital's share, pending balance owed, and a payout recording system. |
| **Patient Bill Payment** | Patients can view their own invoices and pay outstanding bills themselves from the patient portal. Admin/receptionist can also record counter payments (cash/card/online). |
| **Reports** | Revenue & appointment analytics, all-bills ledger. |
| **Patient Portal** | Book appointments, view visit history, prescriptions, lab reports, pay bills, check live queue status, manage profile. |
| **Nurse vs. Staff** | Two distinct roles — Nurse handles clinical care (vitals, MAR, ward patients); Staff covers lab techs, ward boys, and other support workers. |
| **Ward-wise In-Patient List** | Nurses/staff see admitted patients grouped by ward, with quick links to vitals and full records. |
| **Patient Vitals Tracking** | Nurses log blood pressure, temperature, pulse, and oxygen level per patient, with a full history timeline. |
| **Medication Administration Record (MAR)** | Time-based medication checklist per day — nurses mark each dose given/missed, with full audit (who, when). |
| **Doctor's Notes & Orders** | Doctors leave instructions (general/test/procedure/medication/diet) for nursing staff, tied to a patient. |
| **Shift Handover Notes** | Nurses/staff leave notes for the next shift, optionally tagged to a ward and shift. |
| **Admit/Discharge Requests** | Doctors request an admission or discharge instead of doing it directly; admin/receptionist/nurse approve or reject — approved discharges automatically free up the bed. |
| **Live Queue / Token System** | Every appointment gets an auto-assigned daily token per doctor. Staff can "Call Next" to advance the queue; patients see their token number and how many people are ahead of them. |
| **Attendance & Shifts** | Nurses/staff check in/check out daily; admin sees who's checked in per date and who hasn't. |
| **Salary / Payroll** | Admin tracks each nurse/staff member's monthly salary and records payments, with full payout history. |

### 🏦 How doctor payouts work
The **Doctor Earnings** page tracks, per doctor: total earned (from consultation fee-splits), total already paid out, and the **pending balance**. Admin clicks "Record Payout" on any doctor with a pending balance, enters the amount/method/date, and it's logged to a full payout history.

### 💰 How the doctor fee-split works
Each doctor has a **`doctor_share_percent`** (default 70%) set on their profile. When a receptionist/admin adds a **Consultation** line item to a bill and picks that doctor, the system automatically computes:
- `doctor_share = amount × doctor_share_percent / 100`
- `hospital_share = amount − doctor_share`

These are stored per line item and rolled up per invoice, and summarized hospital-wide in **Admin → Doctor Earnings**. Medicine, lab, and room-charge items count entirely toward the hospital's share.

---

## 🏗 Architecture

```
config/       Database (PDO singleton) + global constants
core/         App (router/front controller), Model, Controller, Auth (RBAC)
controllers/  One controller per feature/role
models/       One model per DB table, extending the base Model
views/        Plain PHP templates, grouped by feature/role
helpers/      Global helper functions (escaping, formatting, CSRF, etc.)
public/       Web root — index.php (front controller), .htaccess, assets
database/     schema.sql — full schema + seed data
```

**Routing** is a lightweight custom router (`core/App.php`): `/controller/method/param1/param2`, e.g. `/admin/doctorsEdit/7` → `AdminController->doctorsEdit(7)`. `public/.htaccess` rewrites all requests through `index.php`.

**Security**
- Every SQL query goes through PDO prepared statements (`core/Model.php`) — no raw string concatenation.
- CSRF tokens on every state-changing form (`csrf_field()` / `verify_csrf()`).
- Role-based access control on every controller (`Auth::requireRole([...])`), plus ownership checks so patients can only see their own bills/prescriptions.
- All output escaped via `e()` (htmlspecialchars) to prevent XSS.

---

## 🎨 Design

A custom design system (not default Bootstrap blue) — see `public/assets/css/style.css`:
- **Palette**: deep clinical teal, muted gold, and rose accents.
- **Type**: "Outfit" for headings/data, "Inter" for body copy, "IBM Plex Mono" for stat figures & IDs.
- **Signature motif**: an animated ECG "pulse line" on dashboard stat cards and the login screen.

---

## 🚀 Setup

1. **Requirements**: PHP 8.0+, MySQL 5.7+/MariaDB 10+, `pdo_mysql` extension, Apache with `mod_rewrite` (or Nginx equivalent).

2. **Import the database**
   ```bash
   mysql -u root -p < database/schema.sql
   ```
   This creates the `hms_db` database, all tables, and seed data (demo accounts + sample wards/medicines/lab tests).

3. **Configure** — edit `config/config.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'hms_db');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('APP_URL', 'http://localhost/hms/public'); // set to wherever /public is served from
   ```

4. **Point your web server's document root at the `public/` folder**, or place the whole project under your web root (e.g. XAMPP's `htdocs/hms`) and browse to `http://localhost/hms/public`.

5. **Log in** with one of the demo accounts below.

### Demo credentials

| Role | Email | Password |
|---|---|---|
| Admin | admin@hms.com | Admin@123 |
| Doctor | doctor@hms.com | Doctor@123 |
| Receptionist | reception@hms.com | Reception@123 |
| Nurse | nurse@hms.com | Nurse@123 |
| Support Staff (Lab Tech) | staff@hms.com | Staff@123 |
| Patient | *(self-register from the landing page)* | — |

> Visit the site root (`/`) to see the role-picker landing page — click any role's card to open its login popup.

> ⚠️ Change these passwords (or delete/replace the seed accounts) before using this in any real environment.

---

## 🧪 Verified

Every route was smoke-tested end-to-end against a live MySQL/MariaDB instance during development: login for all roles, patient self-registration, doctor/receptionist creation, patient registration, appointment booking + status updates, prescription writing, bill generation + payments, pharmacy stock-in, ward admission/discharge, and lab test ordering — all confirmed working with zero PHP errors across all role-specific pages.

---

## 📂 Extending it further

- Add file uploads for lab report attachments (an `UPLOAD_PATH` constant is already reserved in `config/config.php`).
- Add email/SMS notifications on appointment confirmation.
- Add a proper `DELETE ... CASCADE` audit trail if you need to retain deleted-record history instead of allowing hard deletes.
- Swap the hand-rolled router for a framework (Laravel, Slim) — the Model/Controller separation was written to make that migration straightforward later if you outgrow this.

---

## 🛠 Tech Stack

`PHP 8+` · `MySQL / MariaDB` · `PDO` · `Bootstrap 5` · `Chart.js` · `Vanilla JavaScript`
