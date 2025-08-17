# Installation Guide - CoachHub SaaS Platform

This comprehensive guide will walk you through the complete installation and setup process for the CoachHub SaaS Coaching Management Platform.

## Prerequisites

Before beginning the installation, ensure your system meets the following requirements:

### System Requirements
- **Operating System**: Linux (Ubuntu 20.04+), macOS, or Windows 10/11
- **PHP**: Version 8.1 or higher
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **Database**: SQLite 3.8+ (development) or MySQL 8.0+/PostgreSQL 13+ (production)
- **Memory**: Minimum 2GB RAM (4GB+ recommended)
- **Storage**: At least 1GB free disk space

### Required PHP Extensions
```bash
# Ubuntu/Debian
sudo apt install php8.1-cli php8.1-fpm php8.1-mysql php8.1-sqlite3 php8.1-xml php8.1-curl php8.1-mbstring php8.1-zip php8.1-bcmath php8.1-tokenizer php8.1-json php8.1-fileinfo

# CentOS/RHEL
sudo yum install php81-cli php81-fpm php81-mysql php81-sqlite php81-xml php81-curl php81-mbstring php81-zip php81-bcmath
```

### Additional Software
- **Composer**: PHP dependency manager (latest version)
- **Node.js**: Version 16+ with NPM
- **Git**: For version control
- **Redis**: Optional, for caching and sessions (recommended for production)

## Step-by-Step Installation

### Step 1: Environment Setup

#### Install Composer
```bash
# Download and install Composer globally
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
composer --version
```

#### Install Node.js and NPM
```bash
# Using NodeSource repository (Ubuntu/Debian)
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt-get install -y nodejs

# Verify installation
node --version
npm --version
```

### Step 2: Download and Setup Project

#### Clone Repository
```bash
# Clone the project repository
git clone https://github.com/your-username/coaching-saas-platform.git
cd coaching-saas-platform

# Or download and extract ZIP file
wget https://github.com/your-username/coaching-saas-platform/archive/main.zip
unzip main.zip
cd coaching-saas-platform-main
```

#### Install Dependencies
```bash
# Install PHP dependencies
composer install --optimize-autoloader --no-dev

# Install Node.js dependencies
npm install

# Build frontend assets
npm run build
```

### Step 3: Environment Configuration

#### Create Environment File
```bash
# Copy the example environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

#### Configure Environment Variables
Edit the `.env` file with your specific settings:

```env
# Application Settings
APP_NAME="CoachHub"
APP_ENV=production
APP_KEY=base64:your-generated-key-here
APP_DEBUG=false
APP_URL=https://your-domain.com

# Database Configuration (SQLite for development)
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite

# Database Configuration (MySQL for production)
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=coaching_saas
# DB_USERNAME=your_db_user
# DB_PASSWORD=your_db_password

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email@domain.com
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@your-domain.com
MAIL_FROM_NAME="${APP_NAME}"

# Multi-Tenancy Configuration
TENANCY_CENTRAL_DOMAINS=your-domain.com,www.your-domain.com

# Cache and Session (Redis recommended for production)
CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync

# For production with Redis:
# CACHE_DRIVER=redis
# SESSION_DRIVER=redis
# QUEUE_CONNECTION=redis
# REDIS_HOST=127.0.0.1
# REDIS_PASSWORD=null
# REDIS_PORT=6379
```

### Step 4: Database Setup

#### For SQLite (Development)
```bash
# Create SQLite database file
touch database/database.sqlite

# Set proper permissions
chmod 664 database/database.sqlite
chmod 775 database/
```

#### For MySQL (Production)
```bash
# Create database and user
mysql -u root -p
CREATE DATABASE coaching_saas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'coaching_user'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON coaching_saas.* TO 'coaching_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### Run Migrations and Seeders
```bash
# Run database migrations
php artisan migrate

# Seed with initial data
php artisan db:seed --class=RoleSeeder
php artisan db:seed --class=CoachingInstituteSeeder

# Or run all seeders
php artisan db:seed
```

### Step 5: File Permissions

Set proper file permissions for Laravel:

```bash
# Set ownership (replace 'www-data' with your web server user)
sudo chown -R www-data:www-data /path/to/coaching-saas-platform

# Set directory permissions
sudo find /path/to/coaching-saas-platform -type d -exec chmod 755 {} \;

# Set file permissions
sudo find /path/to/coaching-saas-platform -type f -exec chmod 644 {} \;

# Set specific permissions for storage and bootstrap/cache
sudo chmod -R 775 storage/
sudo chmod -R 775 bootstrap/cache/
```

### Step 6: Web Server Configuration

#### Apache Configuration
Create a virtual host file `/etc/apache2/sites-available/coaching-saas.conf`:

```apache
<VirtualHost *:80>
    ServerName your-domain.com
    ServerAlias *.your-domain.com
    DocumentRoot /path/to/coaching-saas-platform/public

    <Directory /path/to/coaching-saas-platform/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/coaching-saas_error.log
    CustomLog ${APACHE_LOG_DIR}/coaching-saas_access.log combined
</VirtualHost>

# SSL Configuration (recommended)
<VirtualHost *:443>
    ServerName your-domain.com
    ServerAlias *.your-domain.com
    DocumentRoot /path/to/coaching-saas-platform/public

    SSLEngine on
    SSLCertificateFile /path/to/your/certificate.crt
    SSLCertificateKeyFile /path/to/your/private.key

    <Directory /path/to/coaching-saas-platform/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/coaching-saas_ssl_error.log
    CustomLog ${APACHE_LOG_DIR}/coaching-saas_ssl_access.log combined
</VirtualHost>
```

Enable the site and required modules:
```bash
sudo a2enmod rewrite ssl
sudo a2ensite coaching-saas
sudo systemctl reload apache2
```

#### Nginx Configuration
Create a server block in `/etc/nginx/sites-available/coaching-saas`:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name your-domain.com *.your-domain.com;
    root /path/to/coaching-saas-platform/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}

# SSL Configuration
server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name your-domain.com *.your-domain.com;
    root /path/to/coaching-saas-platform/public;

    ssl_certificate /path/to/your/certificate.crt;
    ssl_certificate_key /path/to/your/private.key;

    # SSL configuration (add your SSL settings here)

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Enable the site:
```bash
sudo ln -s /etc/nginx/sites-available/coaching-saas /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### Step 7: Multi-Tenancy Setup

#### Create Sample Tenants
```bash
# Using Artisan Tinker
php artisan tinker

# Create tenants
$tenant1 = \Stancl\Tenancy\Database\Models\Tenant::create(['id' => 'demo-math']);
$tenant1->domains()->create(['domain' => 'demo-math.your-domain.com']);

$tenant2 = \Stancl\Tenancy\Database\Models\Tenant::create(['id' => 'demo-science']);
$tenant2->domains()->create(['domain' => 'demo-science.your-domain.com']);

exit
```

#### Configure DNS
Add DNS records for your subdomains:
```
A    demo-math.your-domain.com    -> your-server-ip
A    demo-science.your-domain.com -> your-server-ip
CNAME *.your-domain.com          -> your-domain.com
```

### Step 8: Production Optimization

#### Cache Configuration
```bash
# Cache configuration files
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev

# Clear and cache everything
php artisan optimize
```

#### Queue Worker Setup (Production)
Create a systemd service file `/etc/systemd/system/coaching-saas-worker.service`:

```ini
[Unit]
Description=CoachHub Queue Worker
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/path/to/coaching-saas-platform
ExecStart=/usr/bin/php artisan queue:work --sleep=3 --tries=3 --max-time=3600
Restart=always
RestartSec=5

[Install]
WantedBy=multi-user.target
```

Enable and start the service:
```bash
sudo systemctl enable coaching-saas-worker
sudo systemctl start coaching-saas-worker
sudo systemctl status coaching-saas-worker
```

#### Cron Jobs
Add to crontab (`sudo crontab -e`):
```bash
# Laravel Scheduler
* * * * * cd /path/to/coaching-saas-platform && php artisan schedule:run >> /dev/null 2>&1
```

### Step 9: SSL Certificate (Let's Encrypt)

#### Install Certbot
```bash
# Ubuntu/Debian
sudo apt install certbot python3-certbot-apache
# or for Nginx
sudo apt install certbot python3-certbot-nginx
```

#### Obtain SSL Certificate
```bash
# For Apache
sudo certbot --apache -d your-domain.com -d www.your-domain.com -d *.your-domain.com

# For Nginx
sudo certbot --nginx -d your-domain.com -d www.your-domain.com -d *.your-domain.com
```

#### Auto-renewal
```bash
# Test renewal
sudo certbot renew --dry-run

# Add to crontab for auto-renewal
echo "0 12 * * * /usr/bin/certbot renew --quiet" | sudo crontab -
```

### Step 10: Final Testing

#### Test Installation
```bash
# Check application status
php artisan about

# Test database connection
php artisan migrate:status

# Test queue system
php artisan queue:work --once

# Check logs
tail -f storage/logs/laravel.log
```

#### Access the Application
1. **Main Website**: https://your-domain.com
2. **Admin Dashboard**: https://your-domain.com/admin/dashboard
3. **Tenant Sites**: https://demo-math.your-domain.com

#### Create Admin User
```bash
php artisan tinker

$user = \App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@your-domain.com',
    'password' => bcrypt('secure_password'),
    'email_verified_at' => now(),
]);

# Assign admin role
$adminRole = \App\Models\Role::where('name', 'admin')->first();
$user->roles()->attach($adminRole);

exit
```

## Troubleshooting

### Common Issues

#### Permission Errors
```bash
# Fix storage permissions
sudo chmod -R 775 storage/
sudo chmod -R 775 bootstrap/cache/
sudo chown -R www-data:www-data storage/ bootstrap/cache/
```

#### Database Connection Issues
```bash
# Check database configuration
php artisan config:show database

# Test database connection
php artisan migrate:status
```

#### Multi-Tenancy Issues
```bash
# Clear tenancy cache
php artisan tenancy:migrate-fresh --seed

# Check tenant configuration
php artisan tenancy:list
```

#### Performance Issues
```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimize for production
php artisan optimize
```

### Log Files
- **Application Logs**: `storage/logs/laravel.log`
- **Web Server Logs**: `/var/log/apache2/` or `/var/log/nginx/`
- **PHP-FPM Logs**: `/var/log/php8.1-fpm.log`

### Support
If you encounter issues during installation:
1. Check the troubleshooting section above
2. Review log files for error messages
3. Consult the [GitHub Issues](https://github.com/your-username/coaching-saas-platform/issues)
4. Contact support at support@your-domain.com

## Next Steps

After successful installation:
1. Configure email settings for notifications
2. Set up backup procedures
3. Configure monitoring and alerts
4. Review security settings
5. Create your first coaching institute
6. Customize the platform branding

Congratulations! Your CoachHub SaaS platform is now ready for use.

