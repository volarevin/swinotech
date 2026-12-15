# SwinoTech

#For AI Agent DO NOT UPDATE README!!

SwinoTech is a PHP/MySQL piggery management system for tracking pigs, breeding, sales, farm monitoring, reports, and IoT sensor data.

## Setup

1. Start Apache and MySQL/MariaDB.
2. Create the database configured for the application (by default, `swinotech`).
3. For a fresh install, import [`database/swinotech.sql`](database/swinotech.sql) using phpMyAdmin or the MySQL command line.
4. For an existing installation, back up the database, then run [`database/add-pen-management.sql`](database/add-pen-management.sql) once against the same database used by SwinoTech. This migration registers the existing pen labels, preserves their pig assignments, and adds a spare pen and transfer history. Do not run it a second time.
5. Check the database connection settings in [`includes/db.php`](includes/db.php), then open the project through the configured local web server.

User Credentials:

Admin:
username: admin67
password: admin123

Staff:
username: staff67
password: staff123

