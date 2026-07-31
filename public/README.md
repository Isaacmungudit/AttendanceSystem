# Attendance Management System (PHP / MySQL)

GPS-based check-in/out, geofencing, role-based access, supervisor force-logout,
gated employee self-registration, and a visitor log for WAMP/XAMPP.

## 1. Setup

1. Copy the whole `AttendanceSystem` folder into your WAMP/XAMPP web root:
   - WAMP: `C:\wamp64\www\AttendanceSystem`
   - XAMPP: `C:\xampp\htdocs\AttendanceSystem`
2. Start Apache and MySQL from your WAMP/XAMPP control panel.
3. Open **phpMyAdmin**, go to the **Import** tab, and import `sql/schema.sql`.
   This creates the database, all tables, and seed data.
4. Check `config/db.php` and update the host, port, username, password, or
   database name if your MySQL setup differs.
5. Visit **http://localhost/AttendanceSystem/** in your browser.

## 2. Seeded Logins

| Role       | Email                  | Password    |
|------------|------------------------|-------------|
| Admin      | admin@company.com      | password123 |
| Supervisor | supervisor@company.com | password123 |

There is also one unclaimed staff ID (`EMP-0001`) preloaded so you can test
employee self-registration immediately at `/AttendanceSystem/register.php`.

## 3. Roles

- **Admin** - manages users, issues staff IDs, manages work sites, oversees
  attendance with GPS/geofence visibility, and registers visitors.
- **Supervisor** - views live attendance with GPS/geofence flags and can
  force-logout anyone confirmed off site despite showing as checked in.
- **Employee** - registers using a staff ID issued by admin, then checks in
  and out from the employee dashboard. Employees never see GPS data.
- **Visitor** - not a system account. Visitors are registered from
  `/AttendanceSystem/views/admin/visitors.php`.

## 4. Self-Registration

1. Admin issues a unique staff ID at `/AttendanceSystem/views/admin/identifiers.php`.
2. The employee goes to `/AttendanceSystem/register.php` and enters that ID.
3. The system verifies the ID exists and has not already been claimed.
4. The employee completes their account, and the ID is marked claimed so it
   cannot be reused.

## 5. Database Design

The schema is normalized, with each concern in its own table:

- `roles`, `departments` - lookup tables
- `employee_identifiers` - pre-issued IDs that gate registration
- `users` - core identity/login
- `work_sites` - registered premises and geofence radius
- `attendance` - one row per work session
- `attendance_events` - GPS-stamped check-in/check-out moments
- `forced_logouts` - audit record of supervisor overrides
- `visitors` - visitor identities reused across repeat visits
- `visitor_visits` - one row per individual visit

## 6. Notes

- Passwords are hashed with bcrypt (`password_hash`/`password_verify`).
- Browser GPS is captured through `public/assets/js/app.js`.
- Geofence checks use `includes/functions.php::check_geofence`.
- The interface uses AdminLTE with Bootstrap, Font Awesome, and SweetAlert2.
