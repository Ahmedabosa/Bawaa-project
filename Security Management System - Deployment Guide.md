# Security Management System - Deployment Guide

**Version:** 1.0.0  
**Date:** August 18, 2025  
**Target Audience:** System Administrators, DevOps Engineers  

## Overview

This deployment guide provides step-by-step instructions for deploying the Security Management System in production environments. The system consists of three main components: Laravel PHP backend API, React web dashboard, and Flutter mobile application.

## Prerequisites

### Server Requirements

**Backend Server (Laravel API):**
- Operating System: Ubuntu 20.04 LTS or newer
- PHP: 8.1 or higher with extensions: mbstring, xml, bcmath, curl, gd, mysql/pgsql
- Web Server: Apache 2.4+ or Nginx 1.18+
- Database: MySQL 8.0+ or PostgreSQL 13+
- Memory: Minimum 2GB RAM (4GB recommended)
- Storage: Minimum 20GB (50GB recommended for production)
- SSL Certificate for HTTPS

**Web Dashboard Server:**
- Web Server: Apache, Nginx, or CDN
- SSL Certificate for HTTPS
- Node.js 18+ (for building)

**Mobile Application:**
- Android: API Level 23+ (Android 6.0+)
- iOS: iOS 12.0+
- Development tools: Flutter SDK, Android Studio, Xcode (for iOS)

### Domain and SSL Setup

1. Register domain names for your services:
   - API: `api.yourdomain.com`
   - Dashboard: `dashboard.yourdomain.com`
   - Mobile API endpoint: Same as API domain

2. Obtain SSL certificates (Let's Encrypt recommended for free certificates)

3. Configure DNS records pointing to your servers

## Backend Deployment (Laravel API)

### Step 1: Server Preparation

```bash
# Update system packages
sudo apt update && sudo apt upgrade -y

# Install PHP and required extensions
sudo apt install php8.1 php8.1-fpm php8.1-mysql php8.1-xml php8.1-mbstring php8.1-curl php8.1-gd php8.1-bcmath php8.1-zip -y

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install web server (Nginx example)
sudo apt install nginx -y

# Install MySQL
sudo apt install mysql-server -y
sudo mysql_secure_installation
```

### Step 2: Application Setup

```bash
# Clone repository
git clone https://github.com/yourorg/security-management-backend.git
cd security-management-backend

# Install dependencies
composer install --optimize-autoloader --no-dev

# Set permissions
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

# Copy environment file
cp .env.example .env
```

### Step 3: Environment Configuration

Edit `.env` file with production settings:

```env
APP_NAME="Security Management System"
APP_ENV=production
APP_KEY=base64:YOUR_GENERATED_KEY_HERE
APP_DEBUG=false
APP_URL=https://api.yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=security_management
DB_USERNAME=your_db_user
DB_PASSWORD=your_secure_password

CACHE_DRIVER=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email@domain.com
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="Security Management System"

# OCR Service Configuration (if using external service)
OCR_SERVICE_URL=https://your-ocr-service.com/api
OCR_SERVICE_KEY=your-ocr-api-key
```

### Step 4: Database Setup

```bash
# Create database
mysql -u root -p
CREATE DATABASE security_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'security_user'@'localhost' IDENTIFIED BY 'your_secure_password';
GRANT ALL PRIVILEGES ON security_management.* TO 'security_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate

# Create storage link
php artisan storage:link

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Step 5: Web Server Configuration

**Nginx Configuration (`/etc/nginx/sites-available/security-api`):**

```nginx
server {
    listen 80;
    server_name api.yourdomain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name api.yourdomain.com;
    root /var/www/security-management-backend/public;

    ssl_certificate /path/to/your/certificate.crt;
    ssl_certificate_key /path/to/your/private.key;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers ECDHE-RSA-AES256-GCM-SHA512:DHE-RSA-AES256-GCM-SHA512:ECDHE-RSA-AES256-GCM-SHA384:DHE-RSA-AES256-GCM-SHA384;
    ssl_prefer_server_ciphers off;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-XSS-Protection "1; mode=block";
    add_header X-Content-Type-Options "nosniff";

    index index.html index.htm index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    client_max_body_size 20M;
}
```

Enable the site:
```bash
sudo ln -s /etc/nginx/sites-available/security-api /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### Step 6: Process Management

Create systemd service for queue workers (`/etc/systemd/system/security-worker.service`):

```ini
[Unit]
Description=Security Management Queue Worker
After=network.target

[Service]
Type=simple
User=www-data
Group=www-data
Restart=always
ExecStart=/usr/bin/php /var/www/security-management-backend/artisan queue:work --sleep=3 --tries=3 --max-time=3600

[Install]
WantedBy=multi-user.target
```

Enable and start the service:
```bash
sudo systemctl enable security-worker
sudo systemctl start security-worker
```

## Frontend Deployment (React Dashboard)

### Step 1: Build Preparation

On your development machine or CI/CD server:

```bash
# Clone repository
git clone https://github.com/yourorg/security-dashboard.git
cd security-dashboard

# Install dependencies
npm install

# Configure environment
cp .env.example .env.production
```

Edit `.env.production`:
```env
VITE_API_URL=https://api.yourdomain.com/api
VITE_APP_NAME=Security Management Dashboard
VITE_APP_VERSION=1.0.0
```

### Step 2: Build and Deploy

```bash
# Build for production
npm run build

# The build files will be in the 'dist' directory
# Upload these files to your web server
```

### Step 3: Web Server Configuration

**Nginx Configuration (`/etc/nginx/sites-available/security-dashboard`):**

```nginx
server {
    listen 80;
    server_name dashboard.yourdomain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name dashboard.yourdomain.com;
    root /var/www/security-dashboard/dist;

    ssl_certificate /path/to/your/certificate.crt;
    ssl_certificate_key /path/to/your/private.key;
    ssl_protocols TLSv1.2 TLSv1.3;

    index index.html;

    # Gzip compression
    gzip on;
    gzip_vary on;
    gzip_min_length 1024;
    gzip_types text/plain text/css text/xml text/javascript application/javascript application/xml+rss application/json;

    # Cache static assets
    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }

    # Handle client-side routing
    location / {
        try_files $uri $uri/ /index.html;
    }

    # Security headers
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-XSS-Protection "1; mode=block";
    add_header X-Content-Type-Options "nosniff";
    add_header Referrer-Policy "strict-origin-when-cross-origin";
}
```

## Mobile Application Deployment

### Android Deployment

1. **Configure build settings** in `android/app/build.gradle`:
```gradle
android {
    compileSdkVersion 33
    
    defaultConfig {
        applicationId "com.yourcompany.security_management"
        minSdkVersion 23
        targetSdkVersion 33
        versionCode 1
        versionName "1.0.0"
    }
    
    signingConfigs {
        release {
            keyAlias keystoreProperties['keyAlias']
            keyPassword keystoreProperties['keyPassword']
            storeFile keystoreProperties['storeFile'] ? file(keystoreProperties['storeFile']) : null
            storePassword keystoreProperties['storePassword']
        }
    }
    
    buildTypes {
        release {
            signingConfig signingConfigs.release
            minifyEnabled true
            proguardFiles getDefaultProguardFile('proguard-android.txt'), 'proguard-rules.pro'
        }
    }
}
```

2. **Configure API endpoint** in `lib/core/utils/app_constants.dart`:
```dart
class AppConstants {
  static const String baseUrl = 'https://api.yourdomain.com/api';
  static const String appName = 'Security Management';
  static const String appVersion = '1.0.0';
}
```

3. **Build release APK**:
```bash
flutter build apk --release
# or for App Bundle (recommended for Play Store)
flutter build appbundle --release
```

### iOS Deployment

1. **Configure build settings** in `ios/Runner/Info.plist`
2. **Set up signing certificates** in Xcode
3. **Build for release**:
```bash
flutter build ios --release
```

## Security Configuration

### SSL/TLS Setup

1. **Obtain certificates** (Let's Encrypt example):
```bash
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d api.yourdomain.com -d dashboard.yourdomain.com
```

2. **Configure automatic renewal**:
```bash
sudo crontab -e
# Add line:
0 12 * * * /usr/bin/certbot renew --quiet
```

### Firewall Configuration

```bash
# Configure UFW firewall
sudo ufw enable
sudo ufw allow ssh
sudo ufw allow 'Nginx Full'
sudo ufw allow 3306  # MySQL (restrict to application server only)
```

### Database Security

1. **Secure MySQL installation**:
```bash
sudo mysql_secure_installation
```

2. **Create dedicated database user** with minimal privileges
3. **Enable SSL connections** for database
4. **Regular security updates**:
```bash
sudo apt update && sudo apt upgrade
```

## Monitoring and Logging

### Application Monitoring

1. **Configure Laravel logging** in `.env`:
```env
LOG_CHANNEL=daily
LOG_LEVEL=info
```

2. **Set up log rotation**:
```bash
sudo nano /etc/logrotate.d/laravel
```

Add:
```
/var/www/security-management-backend/storage/logs/*.log {
    daily
    missingok
    rotate 52
    compress
    notifempty
    create 644 www-data www-data
}
```

### System Monitoring

1. **Install monitoring tools**:
```bash
sudo apt install htop iotop nethogs
```

2. **Configure system monitoring** (optional - Prometheus/Grafana)

### Backup Strategy

1. **Database backups**:
```bash
#!/bin/bash
# /usr/local/bin/backup-db.sh
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u backup_user -p'backup_password' security_management > /backups/db_backup_$DATE.sql
gzip /backups/db_backup_$DATE.sql
find /backups -name "db_backup_*.sql.gz" -mtime +30 -delete
```

2. **File backups**:
```bash
#!/bin/bash
# /usr/local/bin/backup-files.sh
DATE=$(date +%Y%m%d_%H%M%S)
tar -czf /backups/files_backup_$DATE.tar.gz /var/www/security-management-backend/storage/app/public
find /backups -name "files_backup_*.tar.gz" -mtime +30 -delete
```

3. **Schedule backups**:
```bash
sudo crontab -e
# Add lines:
0 2 * * * /usr/local/bin/backup-db.sh
0 3 * * * /usr/local/bin/backup-files.sh
```

## Performance Optimization

### PHP-FPM Optimization

Edit `/etc/php/8.1/fpm/pool.d/www.conf`:
```ini
pm = dynamic
pm.max_children = 50
pm.start_servers = 5
pm.min_spare_servers = 5
pm.max_spare_servers = 35
pm.max_requests = 500
```

### Database Optimization

1. **Configure MySQL** (`/etc/mysql/mysql.conf.d/mysqld.cnf`):
```ini
[mysqld]
innodb_buffer_pool_size = 1G
innodb_log_file_size = 256M
query_cache_type = 1
query_cache_size = 64M
```

2. **Regular maintenance**:
```bash
# Add to crontab
0 4 * * 0 mysqlcheck -u root -p --auto-repair --optimize --all-databases
```

### Redis Configuration

Install and configure Redis for caching:
```bash
sudo apt install redis-server
sudo systemctl enable redis-server
```

Configure in `/etc/redis/redis.conf`:
```
maxmemory 256mb
maxmemory-policy allkeys-lru
```

## Troubleshooting

### Common Issues

1. **Permission errors**:
```bash
sudo chown -R www-data:www-data /var/www/security-management-backend
sudo chmod -R 755 /var/www/security-management-backend
sudo chmod -R 775 /var/www/security-management-backend/storage
sudo chmod -R 775 /var/www/security-management-backend/bootstrap/cache
```

2. **Database connection issues**:
   - Verify database credentials in `.env`
   - Check MySQL service status: `sudo systemctl status mysql`
   - Test connection: `mysql -u username -p -h localhost database_name`

3. **SSL certificate issues**:
   - Verify certificate files exist and have correct permissions
   - Test SSL configuration: `sudo nginx -t`
   - Check certificate expiration: `openssl x509 -in certificate.crt -text -noout`

### Log Locations

- **Nginx logs**: `/var/log/nginx/`
- **PHP-FPM logs**: `/var/log/php8.1-fpm.log`
- **Laravel logs**: `/var/www/security-management-backend/storage/logs/`
- **MySQL logs**: `/var/log/mysql/`
- **System logs**: `/var/log/syslog`

## Maintenance

### Regular Tasks

1. **Weekly**:
   - Review application logs for errors
   - Check system resource usage
   - Verify backup integrity

2. **Monthly**:
   - Update system packages
   - Review security logs
   - Performance optimization review

3. **Quarterly**:
   - Security audit
   - Disaster recovery testing
   - Documentation updates

### Update Procedures

1. **Application updates**:
```bash
# Backup current version
cp -r /var/www/security-management-backend /var/www/security-management-backend.backup

# Pull updates
git pull origin main
composer install --optimize-autoloader --no-dev
php artisan migrate
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Restart services
sudo systemctl restart php8.1-fpm
sudo systemctl reload nginx
```

2. **System updates**:
```bash
sudo apt update
sudo apt upgrade
sudo reboot  # if kernel updates
```

## Support and Documentation

### Getting Help

- **Technical Issues**: Check logs first, then consult troubleshooting section
- **Security Concerns**: Follow incident response procedures
- **Performance Issues**: Review monitoring data and optimization guides

### Documentation Updates

This deployment guide should be updated whenever:
- System requirements change
- New deployment options are added
- Security procedures are modified
- Performance optimizations are discovered

---

**Document Version:** 1.0.0  
**Last Updated:** August 18, 2025  
**Next Review:** November 18, 2025

