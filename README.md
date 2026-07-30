# Attendance Management System (PHP / MySQL)

GPS-based check-in/out, geofencing, role-based access, supervisor force-logout,
gated employee self-registration, and a visitor log — built for WAMP/XAMPP.

## 1. Setup

1. Copy the whole `AttendanceSystem` folder into your WAMP/XAMPP web root:
   - WAMP: `C:\wamp64\www\AttendanceSystem`
   - XAMPP: `C:\xampp\htdocs\AttendanceSystem`
2. Start Apache and MySQL from your WAMP/XAMPP control panel.
3. Open **phpMyAdmin**, go to the **Import** tab, and import `sql/schema.sql`.
   This creates the database, all tables, and seed data.
4. Check `config/db.php` — default XAMPP/WAMP credentials (`root` / no password)
   are already set. Change `DB_PASS` if yours differs.
5. Visit **http://localhost/AttendanceSystem/** in your browser.

## 2. Seeded logins

| Role       | Email                     | Password     |
|------------|---------------------------|--------------|
| Admin      | admin@company.com         | password123  |
| Supervisor | supervisor@company.com    | password123  |

There's also one unclaimed staff ID (`EMP-0001`) preloaded so you can test
employee self-registration immediately at `register.php`.

## 3. How the roles work

- **Admin** — manages users, issues staff IDs, manages work sites, oversees
  all attendance with GPS/geofence visibility, and registers visitors.
- **Supervisor** — views live attendance with GPS/geofence flags for their
  monitored staff and can force-logout anyone confirmed off-site despite
  showing as checked in (reason is required and logged).
- **Employee** — registers using a staff ID issued by admin, then checks
  in/out from their dashboard; browser GPS is captured automatically.
  Employees never see GPS data — only admins/supervisors do.
- **Visitor** — not a system account. Registered directly by an admin at
  `admin/visitors.php`, replacing the paper visitor book.

## 4. How self-registration is gated

1. Admin issues a unique staff ID at `admin/identifiers.php` (e.g. `EMP-0045`).
2. The employee goes to `register.php`, enters that ID — the system checks
   it exists in `employee_identifiers` and hasn't already been claimed.
3. Only after that verification can they set their name/email/password.
4. The ID is marked "claimed" so it can never be reused by someone else,
   which is what stops outsiders from creating an account.

## 5. Database design

The schema is normalized — each concern is its own table, related by
foreign key, rather than one wide table:

- `roles`, `departments` — lookup tables, not free-text/enum columns
- `employee_identifiers` — the pre-issued IDs that gate registration
- `users` — core identity/login only
- `work_sites` — registered premises + geofence radius
- `attendance` — one row per work session (status only)
- `attendance_events` — the actual GPS-stamped check-in/check-out moments
- `forced_logouts` — audit record of supervisor overrides (who/why/when)
- `visitors` — a visitor's identity (reused across repeat visits)
- `visitor_visits` — one row per individual visit

See the comments in `sql/schema.sql` for the full reasoning behind each split.

## 6. Notes

- Passwords are hashed with bcrypt (`password_hash`/`password_verify`).
- All queries use prepared statements.
- GPS is captured client-side via the browser's Geolocation API
  (`assets/js/app.js`) — the browser will prompt for location permission.
- Geofence check uses the Haversine formula against the nearest registered
  work site (`includes/functions.php::check_geofence`).
