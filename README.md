# SwinoTech

SwinoTech is a PHP/MySQL piggery management system for tracking pigs, sows, sales, farm monitoring, reports, and IoT sensor data.

 Setup:
 
1. Start Apache and MySQL/MariaDB.
2. Create a database named `swinotech`.
3. Import swinotech.sql to phpMyAdmin.
4. Update database settings if needed in `includes/db.php`.
5. Open:

Notifications are stored per user and are created for pig and sow changes; sale notifications are visible to administrators only. Existing databases create the notifications table automatically on first use.

Monitoring readings, history charts, and tables can be refreshed without reloading the page. They update automatically every 30 seconds while the tab is visible, and the Refresh readings button updates them on demand.

Admin reports have independent monthly/yearly controls for the revenue trend, barn-environment trend, and sales detail. Monthly views use separate month and year dropdowns; yearly views show monthly aggregates. Changing a control refreshes only that report section. Reports can be downloaded as CSV, and sales-detail dates link to a single sale's receipt or expand to individual receipts when a period contains multiple sales.


#Admin Credentials
   user: admin67
   pass: admin123

#Staff Credentials
   user: staff67
   pass: staff123

   
qwe
