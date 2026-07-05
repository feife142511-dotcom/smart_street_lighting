# Smart Street Lighting System — XAMPP Stack

**Tech**: PHP 8+, MySQL/MariaDB (XAMPP), HTML, CSS (Bootstrap 5), JS (Axios, Leaflet, DataTables, Font Awesome).  
**Realtime**: AJAX polling (WebSockets/MQTT-ready).  
**Date**: 2025-10-13

## Quick Setup (XAMPP on Windows/macOS)
1. Open **phpMyAdmin** → create database:
   ```sql
   CREATE DATABASE smart_street_lighting CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Import `schema.sql` into this database (it seeds an admin user and demo lamps).
3. Copy the entire folder **smart_street_lighting** into your XAMPP `htdocs`.
4. Visit: `http://localhost/smart_street_lighting/login.php`
   - Sign in with **admin@example.com / P@ssw0rd**
5. Explore the map, grid, and **Simulator** to generate events.

## File Map
- `login.php`, `logout.php` — Authentication.
- `index.php` — Dashboard (map, grid, events, simulator).
- `api.php` — JSON endpoints (list lamps, events, control, simulate).
- `inc/config.php` — DB connection, session, CSRF helper.
- `schema.sql` — DB schema + seed.

## Notes
- Switch to **WebSockets** later via Ratchet (PHP) or a Node sidecar; MQTT is also easy to add for real devices.
- This project uses CDNs (Bootstrap, Leaflet, DataTables, Axios, Font Awesome). Use local copies if you must run fully offline.
- Security: sessions + CSRF for POST calls; use HTTPS in production and set proper cookie flags.

## Default Automation
- **Motion ⇒ Bright** (ON/100) then relax to **Dim** later.
- **Ambient Light**: lux below threshold pushes to **ON**, otherwise **DIM**.
