# API Security Testing Lab - Setup Guide

## Quick Start (Docker - Recommended)

```bash
cd /home/hacker/Desktop/apilab
docker-compose up -d
```

**Access:**
- Dashboard: http://localhost:8080/frontend/
- API Base: http://localhost:8080/backend/api/
- Swagger Docs: http://localhost:8080/backend/swagger/
- phpMyAdmin: http://localhost:8081

**Default Credentials:**
| Username | Password | Role |
|----------|----------|------|
| admin | admin123 | admin |
| john | password123 | user |
| jane | password | user |
| testuser | test | user |

## Manual Setup (XAMPP/WAMP/LAMP)

### 1. Prerequisites
- PHP 8.0+ with extensions: mysqli, pdo, pdo_mysql, fileinfo
- MySQL 8.0+
- Apache with mod_rewrite

### 2. Database Setup
```bash
mysql -u root -p < database.sql
```

### 3. Configure Database Connection
Edit `backend/config/database.php` and update credentials:
```php
$this->host = 'localhost';
$this->db_name = 'apilab';
$this->username = 'root';
$this->password = '';  // your MySQL password
```

### 4. Apache Configuration
Ensure the project is in your web root (e.g., `htdocs/apilab/`).

Enable mod_rewrite:
```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

### 5. File Permissions
```bash
chmod 777 backend/uploads/
```

### 6. Access
- http://localhost/apilab/frontend/

## Stopping
```bash
docker-compose down        # Keep data
docker-compose down -v     # Reset database
```
