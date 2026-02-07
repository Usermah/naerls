NAERLS Membership Registration System

SETUP GUIDE

1. Install XAMPP
2. Copy the folder "NAERLS" into htdocs
3. Start Apache and MySQL in XAMPP

DATABASE SETUP
4. Go to http://localhost/phpmyadmin
5. Create a new database named: naerls_db
6. Click Import
7. Select the file "database.sql"
8. Click Go

RUN PROJECT
9. Open browser and visit:
   http://localhost/naerls/register.html
PAYMENT
Test Paystack public key is used. Payments are in test mode.

NOTE
Uploads folder must be writable.


TRUNCATE TABLE members;

INSERT INTO admins (username, password)
VALUES ('admin', '$2y$10$PASTE_HASH_HERE');
