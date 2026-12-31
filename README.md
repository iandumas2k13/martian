# Martian

Martian is a PHP training project for managing a fictional Mars settlement.
Create bases, assign Martians to them, and match visitors from Earth with
their hosts. The home page charts each base's population.

## Run locally

Use PHP 8 with `mysqli` and `mysqlnd`, and a running MySQL or MariaDB server.
The browser loads jQuery and Chart.js from CDNs. Keep this demo on localhost
and use fictional data. The app has no sign-in screen.

### 1. Create an empty database

From PowerShell 7.1 or newer, clone the project and start the MySQL client with an account
that can create databases and users. If you use XAMPP, the client and PHP
are in `C:\xampp\mysql\bin` and `C:\xampp\php`.

```powershell
git clone https://github.com/iandumas2k13/martian.git
Set-Location martian
mysql -u root -p
```

In the MySQL client, replace the password placeholder with a unique local
password. Run these commands once. If you already have a database named
`martian`, choose a new name and use it throughout the setup.

```sql
CREATE DATABASE martian CHARACTER SET utf8mb4;
USE martian;
SOURCE database/schema.sql
CREATE USER 'martian_app'@'localhost' IDENTIFIED BY 'replace-with-your-local-password';
GRANT SELECT, INSERT, UPDATE, DELETE ON martian.* TO 'martian_app'@'localhost';
EXIT
```

The [starter schema](database/schema.sql) creates three empty tables.
Each Martian belongs to a base. A visitor can have one host at a time.
Deleting a host keeps the visitor record and clears the assignment.

### 2. Start PHP

In the same PowerShell session, enter the application user's password when
prompted. PHP reads the settings from the process environment.

```powershell
$env:DB_HOST = '127.0.0.1'
$env:DB_NAME = 'martian'
$env:DB_USER = 'martian_app'
$env:DB_PASSWORD = Read-Host 'Local database password' -MaskInput
php -S 127.0.0.1:8000
```

Open [Martian](http://127.0.0.1:8000/). To stop the server, press Ctrl+C,
then close the PowerShell session to clear its environment variables.

### 3. Check the first visit

1. In **Bases**, click **+**, name the base Olympus, and enter its founding date.
2. On the Olympus card, choose **Martian**, then **New Martian**. Save a name.
3. In **Visitors**, choose **New Visitors** and add a visitor. Use the airplane
   button to select Olympus and the host you just created.
4. Check that the visitor row shows the host and base. On **Home**, the
   population chart should show one Martian at Olympus.

If the page says **Database configuration is missing**, set all four variables
in the shell running PHP and restart the server. For **Database connection
failed**, check the server, database name, and login. For a custom port,
set `DB_HOST` to a value such as `127.0.0.1:3307`.

## Credits

Ronald Maghilum, Ian Dumas, and Mico Beldad built Martian for the
Training of Trainer on Web Development for Web Developers course, case study 2.
