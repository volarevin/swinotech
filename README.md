# SwinoTech

SwinoTech is a PHP/MySQL piggery management system for tracking pigs, sows, sales, farm monitoring, reports, and IoT sensor data.

 Setup:
 
1. Start Apache and MySQL/MariaDB.
2. Create a database named `swinotech`.
3. Import swinotech.sql to phpMyAdmin.
4. Update database settings if needed in `includes/db.php`.
5. Open:

   `http://localhost/SwinoTech/login.php`

## Existing database upgrade

For an existing installation, run `database/add-piglet-category.sql` against the `swinotech` database before using piglet inventory or farrowing records, and run `database/add-monitoring-settings.sql` to add the saved Monitoring page refresh interval. Fresh installations should import the updated `swinotech.sql` dump. Historical farrowing counts remain in breeding records; individual inventory records are created for future farrowings, since older records do not contain piglet weights.

The Monitoring page refresh interval controls how often the browser fetches the latest saved sensor reading; the shared status banner reuses that request on the Monitoring page instead of polling separately. This does not change the ESP32's own sampling or transmission frequency. Administrators can set 5 seconds to 60 minutes. Admins can view daily average temperature and humidity for a selected month or seven-day blocks within that month, including a final partial week when needed. Trend charts update as the period controls change, and days without saved readings remain blank. The last-50 charts show the timestamps of stored sensor reports, and their newest-saved timestamp makes stale or missing device data clear rather than presenting it as current. Device pairing and unpairing are managed in Admin Settings. Paired-device presence is inferred from its latest sensor report: the UI shows Online only when the paired device has reported within the last 60 seconds. This is a freshness check, not a direct network ping. A shared scrolling banner on authenticated pages reports pairing/offline status or the number of high readings among the latest 50 sensor reports; it is green when the device is online and no high readings are present. The banner pauses while hovered, keyboard-focused, or pressed, and starts static for users who prefer reduced motion.

#Admin Credentials
   user: admin67
   pass: admin123

#Staff Credentials
   user: staff67
   pass: staff123

   

