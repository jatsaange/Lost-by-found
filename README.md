# Find Lost Items — PHP/MySQL starter platform

A responsive lost-and-found platform with:

- PHP + MySQL/PDO backend
- Responsive phone/computer UI
- Leaflet + OpenStreetMap GPS maps
- Current-position GPS and route planning with Leaflet Routing Machine/OSRM
- Click-to-select location when GPS is unavailable
- Secure user accounts and password hashing
- CSRF protection
- Image MIME validation and 4 MB upload limit
- Moderation workflow: pending → published/rejected
- Public found-item pages with limited information
- Private verification detail stored separately from public description
- Connection history
- Language and font-size settings
- Security panel
- Notifications
- Popular categories page
- Platform sharing and QR code sharing
- Scam/safety reporting
- Generated project logo included at `assets/img/logo.png`

## Setup

1. Put the `find_lost_items` folder in XAMPP `htdocs` (or your PHP web root).
2. Start Apache and MySQL.
3. Open phpMyAdmin and import `database.sql`.
4. Edit `includes/config.php` if your MySQL username/password or folder path differs.
5. Open `http://localhost/find_lost_items/`.
6. Create a normal user account. For moderation, change a user's role in MySQL to `admin` or `moderator`, then visit `/admin.php`.

The seeded administrator uses `admin@example.com`. **Change/remove that seeded account before production.**

## Production security recommendations

Use HTTPS, secure cookie flags, rate limiting, email verification, password reset, server-side authorization checks, malware scanning, image re-encoding, EXIF stripping, audit logs, backups, CSP/security headers, database least-privilege credentials, and a real moderation/claim workflow.

## Map/privacy note

The map uses OpenStreetMap tiles and public routing services. For a real production platform, use a properly licensed/self-hosted map/routing provider and add a privacy notice explaining location processing.
