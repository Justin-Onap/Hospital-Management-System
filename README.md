# CarePoint Hospital Management System

A beginner-friendly PHP and MySQL hospital management website for academic demonstration.

## Features
- Staff/admin login and logout
- Dashboard with patient, doctor and today's appointment totals
- Register and view patient records
- Add and view doctors and specialties
- Book appointments and cancel appointments
- Prevents booking the same doctor at the same date and time
- PDO prepared statements and password hashing
- Responsive CSS layout
- MySQL database export included

## Requirements
- Windows, macOS or Linux
- XAMPP (Apache and MySQL)
- PHP 8.0+ recommended
- A modern web browser

## Installation with XAMPP
1. Extract this folder into `C:\\xampp\\htdocs\\Hospital-Management-System`.
2. Open XAMPP Control Panel and start **Apache** and **MySQL**.
3. Visit `http://localhost/phpmyadmin`.
4. Choose **Import**, select `database/hospital_management.sql`, then click **Import**.
   - The SQL file creates the `hospital_management` database and tables.
5. Check `config/database.php`. Default XAMPP settings are host `localhost`, user `root`, blank password.
6. Open `http://localhost/Hospital-Management-System/` in your browser.
7. Sign in with the demo account below.

## Demo login
- Email: `admin@carepoint.test`
- Password: `password`

Change the demo password and database credentials before any real deployment.

## Upload to GitHub
Upload the contents of this folder to the root of your GitHub repository. Include the `database` folder and this README. Do not upload real patient records, secrets, or production credentials.

## Important limitations
This is an academic starter/demo system, not a certified clinical or production hospital information system. It does not include billing, pharmacy, laboratory, medical records, insurance, role administration, audit logging, backups, or regulatory compliance controls. Use only fictional test data. GitHub stores source code; it does not run PHP/MySQL. To make the site publicly accessible, deploy it to a PHP/MySQL-capable host and configure its database securely.
