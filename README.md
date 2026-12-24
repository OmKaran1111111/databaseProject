# JiffyPay

JiffyPay is a digital wallet built with PHP and MariaDB as a database project. It runs on desktop and phone.

- **Customers** sign up (with a $500 demo bonus), top up, send money, create virtual cards and dispute payments.
- **Compliance** resolves disputes held in escrow and reviews large transfers.
- **Admins** see transaction volume, tenants, customers, complaints and staff.

It is a demo: no real money or card network is involved.

## Demo

[![Watch the 25-second JiffyPay demo](docs/screenshots/dashboard.png)](jiffypay.mp4)

[Watch the 25-second demo](jiffypay.mp4)
## Screenshots

![Customer dashboard](docs/screenshots/dashboard.png)

| Disputes | Fraud alerts |
|---|---|
| ![Compliance reviewing a dispute](docs/screenshots/compliance.png) | ![A held transfer](docs/screenshots/fraud.png) |

![Admin dashboard](docs/screenshots/admin.png)

### On a phone

| Wallet | Statement | Compliance |
|---|---|---|
| ![Wallet](docs/screenshots/phone-wallet.png) | ![Statement](docs/screenshots/phone-ledger.png) | ![Compliance](docs/screenshots/phone-compliance.png) |

## Run it on Linux

You need PHP, its MySQL driver and MariaDB. An internet connection is needed for Bootstrap and the font.

**1. Install**

Fedora:

```bash
sudo dnf install -y git php-cli php-mysqlnd mariadb-server
```

Ubuntu or Debian:

```bash
sudo apt update
sudo apt install -y git php-cli php-mysql mariadb-server
```

**2. Get the code and start the database**

```bash
git clone https://github.com/OmKaran1111111/databaseProject.git
cd databaseProject
sudo systemctl enable --now mariadb
```

**3. Create the database**

The app connects as `root` with an empty password. The first command below removes the root password requirement, so use it only on a local development machine. The last command erases existing JiffyPay tables.

```bash
sudo mariadb -e "ALTER USER root@localhost IDENTIFIED VIA mysql_native_password USING '';"
sudo mariadb -e "CREATE DATABASE IF NOT EXISTS jiffypay_db;"
sudo mariadb jiffypay_db < database.sql
```

**4. Start the app**

```bash
php -S 127.0.0.1:8080
```

Open <http://127.0.0.1:8080>. Press Ctrl+C to stop.

## Demo accounts

All use the password `password123`.

| Role | Email |
|---|---|
| Customer | `john@example.com` (wallet `W-1000000001`) |
| Customer | `om@example.com` (wallet `W-1000000002`) |
| Compliance | `compliance@jiffypay.com` |
| Admin | `admin@jiffypay.com` |

## Open it on your phone

Start the server with `php -S 0.0.0.0:8080`, connect the phone to the same Wi-Fi, and open `http://<computer-ip>:8080` (find the address with `hostname -I`). Anyone on that network can reach the app, so use only a network you trust.

## Business rules

- Transfers of $10,000 or more are flagged for review.
- Transfers of $50,000 or more are held until compliance releases or returns them.
- A disputed payment is held in escrow until compliance refunds or rejects it.

## Project layout

| Path | Contents |
|---|---|
| `*.php` | Login, registration and the three dashboards |
| `database.sql` | Tables, views, stored procedures and demo data |
| `assets/` | Styles and the phone table script |
| `frontend/`, `backend/` | An older, separate workspace with its own `project` database |

To try the older workspace, open `/backend/setup_tables.php` once, then `/frontend/index.html`.
