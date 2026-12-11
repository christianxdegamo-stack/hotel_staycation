# Azure Staycation – Hotel / Staycation Booking Website (PHP OOP + MySQL)
## Run on XAMPP
1. Start **Apache** and **MySQL** in XAMPP.
2. Copy this folder to `C:\xampp\htdocs\hotel_staycation`.
3. Open http://localhost/phpmyadmin → **Import** → choose `database/hotel_staycation_db.sql` → Go.
4. Check `config/config.php` (defaults: user `root`, empty password).
5. Visit http://localhost/hotel_staycation/
## Logins
Admin: admin@hotel.com / Admin@123  ·  Guest: juan@example.com / Guest@123
## Folders
config/ settings · database/ SQL · classes/ OOP (models, repositories, service) · includes/ shared layout + helpers · assets/ css+js · admin/ admin pages · api/ AJAX endpoint
## Deploy (cPanel)
Upload files to public_html, create a DB + user, import the SQL, edit config/config.php (DB creds, BASE_URL=''), use PHP 8.0+, enable HTTPS.
