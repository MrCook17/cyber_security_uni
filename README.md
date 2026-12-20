# Cyber Security Uni

A small PHP and MySQL login project with two-factor authentication. Users can create an account, sign in, and set up 2FA by scanning a QR code with an authenticator app.

## Quick start on Windows with XAMPP

The easiest way to run the project on Windows is with XAMPP, as it includes both PHP and MySQL.

### What you need

- [Git](https://git-scm.com/downloads)
- [XAMPP](https://www.apachefriends.org/) with PHP 8 and MySQL/MariaDB
- An authenticator app such as Google Authenticator, Microsoft Authenticator, or 2FAS

### 1. Download the project

Open PowerShell and run:

```powershell
git clone https://github.com/MrCook17/cyber_security_uni.git
cd cyber_security_uni
```

### 2. Start the database

Open the **XAMPP Control Panel** and start **MySQL**. Apache is not required when you use the PHP development server in step 4.

### 3. Create the database

From the project directory, run:

```powershell
Get-Content .\database\cyber_security_uni.sql | & "C:\xampp\mysql\bin\mysql.exe" -u root
```

This creates the `cyber_security_uni` database and the `users` table. There are no users added by the SQL file, so you will create your own account after starting the website.

XAMPP normally uses the MySQL user `root` with no password. If you have set a root password, add `-p` and enter it when asked:

```powershell
Get-Content .\database\cyber_security_uni.sql | & "C:\xampp\mysql\bin\mysql.exe" -u root -p
```

You will also need to put the password in [`configuration/config.php`](configuration/config.php):

```php
$db_host = "127.0.0.1";
$db_username = "root";
$db_password = "your-password";
$db_name = "cyber_security_uni";
```

### 4. Start the application

Run this from the project directory and leave the terminal open:

```powershell
& "C:\xampp\php\php.exe" -S 127.0.0.1:8000 -t .
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000) in your browser.

### 5. Create an account and configure 2FA

1. Select **Create new user**.
2. Choose a username and password.
3. Sign in with the account you created.
4. Scan the displayed QR code with your authenticator app. You can enter the manual setup key instead if scanning is unavailable.
5. Enter the six-digit code shown in the app to finish the setup.

The next time you sign in, use the current code from the same authenticator entry.

## Setup with an existing PHP and MySQL installation

You do not need XAMPP if you already have:

- PHP 8.x with the `PDO`, `pdo_mysql`, `session`, and `openssl` extensions enabled
- MySQL or MariaDB
- The `mysql` command-line client

Clone the repository, import the database, and start PHP from the project folder:

```bash
git clone https://github.com/MrCook17/cyber_security_uni.git
cd cyber_security_uni
mysql -u root -p < database/cyber_security_uni.sql
php -S 127.0.0.1:8000 -t .
```

If your database username, password, host, or database name differs, edit [`configuration/config.php`](configuration/config.php) before opening [http://127.0.0.1:8000](http://127.0.0.1:8000).

### A note about the project folder

The project folder needs to be the web server's document root. The code uses paths that begin with `/`, so opening it from a subfolder such as `http://localhost/cyber_security_uni/` will cause missing files and broken links. The PHP command above handles this for you.

## Project structure

```text
configuration/config.php                 Database and session configuration
database/cyber_security_uni.sql          Database setup script
includes/php/functions/loginuser.php     Password-login handler
includes/php/libraries/GoogleAuthenticator.php
                                         TOTP generation and verification
index.php                                Sign-in page
signup.php                               Account creation
two_factor.php                           2FA enrolment and verification
home.php                                 Authenticated page
```

## Troubleshooting

- **`Connection refused` or another database error:** Make sure MySQL is running in the XAMPP Control Panel.
- **`Access denied for user`:** Check the username and password in `configuration/config.php`. Use `-p` when importing the database if your MySQL account has a password.
- **`could not find driver`:** Enable PHP's `pdo_mysql` extension. It is enabled by default in XAMPP.
- **Styles are missing or pages return 404 errors:** Start the server from the repository root with `-t .`, and open `http://127.0.0.1:8000` without adding a project subdirectory.
- **The 2FA code is always rejected:** Turn on automatic date and time on both the computer and phone. The clocks need to match for 2FA codes to work.
- **Port 8000 is already in use:** Replace `8000` in the start command and browser URL with another port, such as `8080`.

