# 🔐 API Security Testing Lab

> A self-contained, intentionally vulnerable API environment designed for hands-on security research, penetration testing practice, and OWASP API Top 10 exploration.

![Docker](https://img.shields.io/badge/Docker-Ready-2496ED?style=flat-square&logo=docker&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Apache](https://img.shields.io/badge/Apache-2.4+-D22128?style=flat-square&logo=apache&logoColor=white)
![Platform](https://img.shields.io/badge/Platform-Linux%20%7C%20Windows%20%7C%20macOS-lightgrey?style=flat-square)
![License](https://img.shields.io/badge/License-MIT-blue?style=flat-square)
![Status](https://img.shields.io/badge/Status-Active-brightgreen?style=flat-square)
![Vulnerabilities](https://img.shields.io/badge/Vulnerabilities-Intentional-red?style=flat-square)

---

```
██╗      █████╗ ██████╗     ███████╗███████╗ ██████╗
██║     ██╔══██╗██╔══██╗    ██╔════╝██╔════╝██╔════╝
██║     ███████║██████╔╝    ███████╗█████╗  ██║
██║     ██╔══██║██╔══██╗    ╚════██║██╔══╝  ██║
███████╗██║  ██║██████╔╝    ███████║███████╗╚██████╗
╚══════╝╚═╝  ╚═╝╚═════╝     ╚══════╝╚══════╝ ╚═════╝

  API Security Testing Lab — For Educational Purposes Only
```

---

> 🚨 **LEGAL DISCLAIMER**
>
> This lab is **intentionally vulnerable**. Run it **only on your local machine or a private network.**
> **DO NOT deploy it on the public internet.**
> Using this lab against any unauthorized system is **illegal.**
> It is strictly intended for **security learning and practice only.**

---

## 📋 Table of Contents

- [Overview](#-overview)
- [Architecture](#-architecture)
- [Vulnerability Coverage](#-vulnerability-coverage-owasp-api-top-10)
- [Quick Start — Docker](#-quick-start--docker-recommended)
- [Manual Setup — XAMPP/WAMP/LAMP](#-manual-setup-xamppwamplamp)
- [Access Points](#-access-points)
- [Default Credentials](#-default-credentials)
- [API Endpoints Reference](#-api-endpoints-reference)
- [Testing with Common Tools](#-testing-with-common-tools)
- [Project Structure](#-project-structure)
- [Troubleshooting](#-troubleshooting)
- [Stopping & Resetting](#-stopping--resetting-the-lab)
- [Contributing](#-contributing)
- [Resources](#-resources)

---

## 🧪 Overview

**API Security Testing Lab** is a self-contained, intentionally vulnerable web application that provides a hands-on environment to practice real-world REST API vulnerabilities.

This lab is designed for people who want to:
- 🎓 Learn API penetration testing from scratch
- 🛡️ Understand the OWASP API Top 10 through practical exercises
- 🔍 Practice API fuzzing with Burp Suite, OWASP ZAP, Postman, or curl
- 🧑‍💻 Study insecure code patterns to write more secure applications

**Tech Stack:**

| Component | Technology |
|---|---|
| Backend API | PHP 8.0+ (REST) |
| Database | MySQL 8.0+ |
| Frontend | HTML/JS Dashboard |
| API Docs | Swagger UI |
| DB Admin | phpMyAdmin |
| Container | Docker + Docker Compose |

---

## 🏗️ Architecture

```
┌─────────────────────────────────────────────────────┐
│                    Browser / Client                  │
│         (Burp Suite / ZAP / Postman / curl)          │
└────────────────────────┬────────────────────────────┘
                         │ HTTP
         ┌───────────────▼───────────────┐
         │         Port 8080             │
         │    Apache Web Server          │
         │  ┌────────────┐ ┌──────────┐  │
         │  │  Frontend  │ │ Backend  │  │
         │  │ /frontend/ │ │  /api/   │  │
         │  └────────────┘ └────┬─────┘  │
         └───────────────────── │ ───────┘
                                │ MySQL
         ┌──────────────────────▼───────┐
         │        MySQL 8.0+            │
         │       Database: apilab       │
         └──────────────────────────────┘
         ┌──────────────────────────────┐
         │    phpMyAdmin — Port 8081    │
         └──────────────────────────────┘
```

---

## 🎯 Vulnerability Coverage (OWASP API Top 10)

This lab intentionally includes the following vulnerabilities:

| # | Vulnerability | Status |
|---|---|---|
| API1 | Broken Object Level Authorization (BOLA/IDOR) | ✅ Present |
| API2 | Broken Authentication | ✅ Present |
| API3 | Broken Object Property Level Authorization | ✅ Present |
| API4 | Unrestricted Resource Consumption | ✅ Present |
| API5 | Broken Function Level Authorization | ✅ Present |
| API6 | Unrestricted Access to Sensitive Business Flows | ✅ Present |
| API7 | Server Side Request Forgery (SSRF) | ✅ Present |
| API8 | Security Misconfiguration | ✅ Present |
| API9 | Improper Inventory Management | ✅ Present |
| API10 | Unsafe Consumption of APIs | ✅ Present |

**Bonus Vulnerabilities:**
- SQL Injection in query parameters
- Weak / No rate limiting
- Sensitive data exposure in API responses
- JWT token manipulation
- Mass assignment
- Insecure file upload

---

## 🐳 Quick Start — Docker (Recommended)

The fastest method to get the lab running. Requires [Docker](https://docs.docker.com/get-docker/) and [Docker Compose](https://docs.docker.com/compose/install/).

### Step 1 — Install Docker (if not already installed)

**Linux (Ubuntu / Debian / Kali):**
```bash
sudo apt update
sudo apt install -y docker.io docker-compose
sudo systemctl start docker
sudo systemctl enable docker
sudo usermod -aG docker $USER   # log out and back in for this to take effect
```

**macOS:**
```bash
# Download Docker Desktop from:
# https://docs.docker.com/desktop/mac/install/
```

**Windows:**
```
Download Docker Desktop from: https://docs.docker.com/desktop/windows/install/
Enabling the WSL2 backend is recommended.
```

### Step 2 — Start the Lab

```bash
cd /home/hacker/Desktop/apilab
docker-compose up -d
```

> The first run may take a few minutes — Docker will pull images and initialize the database.

### Step 3 — Verify All Services Are Running

```bash
docker-compose ps
```

Expected output:
```
NAME                COMMAND                  SERVICE    STATUS     PORTS
apilab-web-1        "docker-php-entrypoi…"   web        running    0.0.0.0:8080->80/tcp
apilab-db-1         "docker-entrypoint.s…"   db         running    3306/tcp
apilab-phpmyadmin-1 "/docker-entrypoint.…"   phpmyadmin running    0.0.0.0:8081->80/tcp
```

If all services show `running` — you are ready to go! ✅

### Step 4 — View Live Logs (optional)

```bash
docker-compose logs -f
```

---

## 🛠️ Manual Setup (XAMPP/WAMP/LAMP)

Prefer running without Docker? Follow the steps below.

### 1. Prerequisites

**Linux (Ubuntu / Debian / Kali):**

```bash
# PHP 8.0+ and required extensions
sudo apt update
sudo apt install -y php8.0 php8.0-mysqli php8.0-pdo php8.0-pdo-mysql php8.0-fileinfo

# MySQL 8.0
sudo apt install -y mysql-server

# Apache
sudo apt install -y apache2
sudo a2enmod rewrite
sudo systemctl restart apache2
```

**Verify versions:**
```bash
php -v          # Should be PHP 8.0+
mysql --version # Should be MySQL 8.0+
apache2 -v      # Should be Apache 2.4+
```

**XAMPP (Windows / macOS / Linux):**
```
1. Download XAMPP from: https://www.apachefriends.org/
2. Install and open the XAMPP Control Panel
3. Start Apache and MySQL
4. Use XAMPP 8.x for PHP 8.0+ support
```

### 2. Clone / Download Project

```bash
# Clone via Git
git clone https://github.com/yourusername/apilab.git /home/hacker/Desktop/apilab

# Or navigate to the existing directory
cd /home/hacker/Desktop/apilab

# XAMPP users — copy the project to htdocs:
cp -r /home/hacker/Desktop/apilab /opt/lampp/htdocs/apilab
# Windows XAMPP path: C:\xampp\htdocs\apilab\
```

### 3. Database Setup

**Linux (MySQL CLI):**
```bash
# Run secure installation on first setup
sudo mysql_secure_installation

# Import the database schema
sudo mysql -u root -p < database.sql
```

**Manually create the database:**
```sql
CREATE DATABASE apilab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE apilab;
SOURCE /path/to/database.sql;
```

**Import via phpMyAdmin:**
```
1. Open http://localhost/phpmyadmin/
2. Create a new database named "apilab"
3. Go to the Import tab → select database.sql → click Go
```

**Verify that tables were created:**
```bash
mysql -u root -p -e "USE apilab; SHOW TABLES;"
```

Expected tables:
```
+------------------+
| Tables_in_apilab |
+------------------+
| users            |
| products         |
| orders           |
| tokens           |
| logs             |
+------------------+
```

### 4. Configure Database Connection

Edit `backend/config/database.php` and update the credentials to match your local MySQL setup:

```php
$this->host     = 'localhost';
$this->db_name  = 'apilab';
$this->username = 'root';
$this->password = '';  // your MySQL password
```

### 5. Apache Configuration

Ensure the project is placed in your web root (e.g., `htdocs/apilab/`) and enable `mod_rewrite`:

```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

Make sure `AllowOverride All` is set for the project directory in your Apache config or VirtualHost block.

### 6. File Permissions

Grant write access to the uploads directory:

```bash
chmod 777 backend/uploads/
```

### 7. Final Verification Checklist

```
[ ] PHP 8.0+ installed with mysqli, pdo_mysql, fileinfo extensions
[ ] MySQL 8.0+ running and accessible
[ ] database.sql imported successfully — all tables visible
[ ] backend/config/database.php updated with correct credentials
[ ] Apache mod_rewrite enabled
[ ] backend/uploads/ has write permissions (chmod 777)
[ ] http://localhost/apilab/frontend/ loads without errors
```

---

## 🔗 Access Points

Once the lab is running, the following endpoints are available:

| Service | URL |
|---|---|
| 🖥️ Dashboard (Frontend) | http://localhost:8080/frontend/ |
| 🔌 API Base | http://localhost:8080/backend/api/ |
| 📄 Swagger Docs | http://localhost:8080/backend/swagger/ |
| 🗄️ phpMyAdmin | http://localhost:8081 |

> For manual setup (XAMPP): replace `http://localhost:8080` with `http://localhost/apilab`

---

## 👤 Default Credentials

> These credentials are intentionally weak for testing purposes.

| Username | Password | Role | Notes |
|---|---|---|---|
| `admin` | `admin123` | Admin | Full access, admin panel |
| `john` | `password123` | User | Regular user account |
| `jane` | `password` | User | Regular user account |
| `testuser` | `testuser` | User | Basic test account |

**phpMyAdmin Login:**

| Field | Value |
|---|---|
| Server | localhost |
| Username | root |
| Password | *(blank — Docker default)* |

---

## 📡 API Endpoints Reference

Base URL: `http://localhost:8080/backend/api/`

### Authentication

| Method | Endpoint | Description |
|---|---|---|
| `POST` | `/auth/login` | Login and receive a JWT token |
| `POST` | `/auth/register` | Register a new user |
| `POST` | `/auth/logout` | Invalidate the current token |

### Users

| Method | Endpoint | Description |
|---|---|---|
| `GET` | `/users` | List all users (admin only) |
| `GET` | `/users/{id}` | Get a specific user's details |
| `PUT` | `/users/{id}` | Update user information |
| `DELETE` | `/users/{id}` | Delete a user |

### Products

| Method | Endpoint | Description |
|---|---|---|
| `GET` | `/products` | List all products |
| `GET` | `/products/{id}` | Get product details |
| `POST` | `/products` | Create a product |
| `PUT` | `/products/{id}` | Update a product |

### Orders

| Method | Endpoint | Description |
|---|---|---|
| `GET` | `/orders` | List all orders |
| `GET` | `/orders/{id}` | Get order details |
| `POST` | `/orders` | Create a new order |

**Example — Login Request:**
```bash
curl -X POST http://localhost:8080/backend/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"admin123"}'
```

**Example — Authenticated Request:**
```bash
curl -X GET http://localhost:8080/backend/api/users \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

---

## 🔧 Testing with Common Tools

### Burp Suite
```
1. Open Burp Suite
2. Go to Proxy → Intercept → Configure your browser proxy (127.0.0.1:8080)
3. Browse to http://localhost/apilab/frontend/
4. Intercept requests → forward to Repeater or Intruder
```

### OWASP ZAP
```bash
# Run an automated baseline scan
zap-baseline.py -t http://localhost:8080/backend/api/
```

### Postman
```
1. Create a new Collection: "APILab Tests"
2. Set a base URL variable: {{base_url}} = http://localhost:8080/backend/api
3. Save the token from the login response → store as an Environment variable
4. Use {{token}} in the Authorization header for subsequent requests
```

### curl — Quick Test Examples
```bash
# IDOR test — attempt to access another user's data
curl -H "Authorization: Bearer JOHN_TOKEN" \
  http://localhost:8080/backend/api/users/1

# Mass assignment test — attempt to escalate privileges
curl -X PUT http://localhost:8080/backend/api/users/2 \
  -H "Authorization: Bearer USER_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"username":"hacked","role":"admin"}'

# SQL Injection test
curl "http://localhost:8080/backend/api/products?id=1%27%20OR%20%271%27%3D%271"
```

---

## 📁 Project Structure

```
apilab/
│
├── 📂 frontend/                  # Web Dashboard (HTML/CSS/JS)
│   ├── index.html                # Login page
│   ├── dashboard.html            # Main dashboard
│   ├── assets/
│   │   ├── css/
│   │   └── js/
│   └── .htaccess
│
├── 📂 backend/                   # PHP REST API
│   ├── 📂 api/                   # API Endpoints
│   │   ├── index.php             # Router / Entry point
│   │   ├── auth/
│   │   │   ├── login.php
│   │   │   ├── register.php
│   │   │   └── logout.php
│   │   ├── users/
│   │   │   └── index.php         # IDOR vulnerable
│   │   ├── products/
│   │   │   └── index.php         # SQLi vulnerable
│   │   └── orders/
│   │       └── index.php
│   │
│   ├── 📂 config/
│   │   └── database.php          # DB connection config (edit this file)
│   │
│   ├── 📂 swagger/               # Swagger UI (API Docs)
│   │   └── index.html
│   │
│   ├── 📂 uploads/               # File upload directory (must be writable)
│   │   └── .gitkeep
│   │
│   ├── 📂 middleware/
│   │   └── auth.php              # JWT — intentionally weak validation
│   │
│   └── .htaccess                 # URL rewriting rules
│
├── 📄 database.sql               # DB schema + seed data
├── 📄 docker-compose.yml         # Docker services config
├── 📄 Dockerfile                 # PHP + Apache image
└── 📄 README.md
```

---

## 🔍 Troubleshooting

### ❌ "Connection refused" on Port 8080

```bash
# Check if another service is already using the port
sudo lsof -i :8080
sudo lsof -i :8081

# Are Docker containers running?
docker ps

# Restart the containers
docker-compose restart
```

### ❌ Database connection error

```bash
# Is MySQL running?
sudo systemctl status mysql

# Test credentials manually
mysql -u root -p -e "SELECT 1;"

# Check Docker DB logs
docker-compose logs db
```

### ❌ 403 Forbidden / .htaccess not working

```bash
# Is mod_rewrite enabled?
apache2ctl -M | grep rewrite

# Enable it
sudo a2enmod rewrite
sudo systemctl restart apache2

# Check AllowOverride setting in Apache config
sudo nano /etc/apache2/apache2.conf
# Change "AllowOverride None" → "AllowOverride All"
```

### ❌ Uploads directory — permission denied

```bash
chmod 777 backend/uploads/
# or
sudo chown www-data:www-data backend/uploads/
```

### ❌ Missing PHP extensions

```bash
# Check which required extensions are loaded
php -m | grep -E "mysqli|pdo_mysql|fileinfo"

# Install any that are missing
sudo apt install php8.0-mysql php8.0-fileinfo
sudo systemctl restart apache2
```

### ❌ Docker image build failure

```bash
# Clear cache and rebuild from scratch
docker-compose down
docker system prune -f
docker-compose up --build -d
```

---

## 🛑 Stopping & Resetting the Lab

```bash
# Stop the lab — data is preserved
docker-compose down

# Stop the lab AND reset the database (fresh start)
docker-compose down -v

# Restart a single container
docker-compose restart web
docker-compose restart db

# Check running containers
docker-compose ps

# Full system prune — removes all images too (use with caution)
docker system prune -a
```

---

## 🤝 Contributing

Contributions are welcome! For new vulnerabilities, challenges, or documentation improvements:

1. Fork the repository
2. Create a feature branch: `git checkout -b feature/new-vulnerability`
3. Commit your changes: `git commit -m 'Add: SSRF challenge in /api/fetch'`
4. Push the branch: `git push origin feature/new-vulnerability`
5. Open a Pull Request

**Contribution Ideas:**
- Add new vulnerable API endpoints
- Build CTF-style challenges
- Write solution guides or walkthrough writeups
- Improve the Docker Compose configuration

---

## 📚 Resources

| Resource | Link |
|---|---|
| OWASP API Security Top 10 | https://owasp.org/www-project-api-security/ |
| PortSwigger Web Academy | https://portswigger.net/web-security |
| HackTricks API Testing | https://book.hacktricks.xyz |
| Burp Suite Community Edition | https://portswigger.net/burp/communitydownload |
| OWASP ZAP | https://www.zaproxy.org/ |

---

## 📜 License

```
MIT License — Educational Use Only

This software is provided for educational and research purposes only.
The authors are not responsible for any misuse of this software.
Always obtain proper authorization before testing any system.
```

---

<div align="center">

**Made with ❤️ for the Security Community**

⭐ Star this repo if you found it helpful &nbsp;|&nbsp; 🐛 Report issues &nbsp;|&nbsp; 🔀 PRs welcome

</div>
