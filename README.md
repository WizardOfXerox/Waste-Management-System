# Smart Waste Management System (SWMS) — Web CMS & ESP32 Telemetry

PHP + MySQL Content Management System for the ESP32-based Smart Waste Management System.

## Features (All 9 Required CMS Modules)
1. **Login & User Management** (`index.php`, `user.php`, `logout.php`, `users.php`) — Session auth with bcrypt `password_verify()` and role support (`admin`, `collector`, `viewer`).
2. **Dashboard & Analytics** (`landing.php`) — Live 5s AJAX KPI cards, bin progress bars, Chart.js live fill comparison & 7-day trend, recent activities, and toast alerts.
3. **Bin Management** (`bins.php`) — Register and configure waste bins (`BIN_01`, `BIN_02`, max weight, location, active status).
4. **Waste Level Monitoring** (`monitoring.php`) — Live 5s telemetry cards and auto-refreshing raw packet history.
5. **Waste Collection Records** (`records.php`) — Pickup logging and manual/automated waste deposit records.
6. **Collection Schedule Management** (`schedules.php`) — Schedule pickups, complete to collection logs, or cancel schedules.
7. **Sensor & Device Monitoring** (`devices.php`) — Live hardware health (`ONLINE`/`OFFLINE` heartbeat, IP, RSSI, HC-SR04 #1/#2, HX711, IR, RGB LED, Buzzer, Touchless Lid).
8. **Notifications & Alerts** (`notifications.php`) — Live unread alert badges, filterable alert feed, and manual notifications.
9. **Daily / Weekly / Monthly Reports** (`reports.php`) — Period analytics, Chart.js comparison, CSV export, and print layout.

## Setup on XAMPP (Windows)
1. Copy this folder into `C:\Users\XIA\Documents\xampp\htdocs\smart_waste`.
2. Start **Apache** and **MySQL** in XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin` and import `smart_waste.sql` (creates `smart_waste` with all 8 tables + default logins).
4. Visit `http://localhost/smart_waste/` and log in with:
   - Email: `BSIT3D@gmail.com` / Password: `BSIT3D`
   - Or Email: `admin@swms.local` / Password: `admin1234`

## ESP32 Firmware (`swms.cpp`)
- Set `WIFI_SSID`, `WIFI_PASSWORD`, and `READINGS_URL` (`http://<PC-LAN-IP>/smart_waste/readings.php`).
- Set `#define ENABLE_TOUCHLESS_LID true` for Dual Servo + 2× HC-SR04 builds, or `false` for Manual-Lid builds.
- Arduino IDE Settings: **ESP32 Dev Module**, **Flash Mode: `DIO`**, **Flash Frequency: `40MHz`**, **Baud: `115200`**.
