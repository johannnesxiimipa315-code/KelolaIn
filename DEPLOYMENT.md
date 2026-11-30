# KelolaIn Production Deployment Guide

## Prerequisites
- PHP 8.2+ with extensions: bcmath, ctype, curl, dom, fileinfo, gd, iconv, mbstring, openssl, pdo, pdo_mysql, tokenizer, xml, zip
- Composer 2.x
- Node.js 18+ & npm
- MySQL/MariaDB (port 3309)
- Web server: Nginx or Apache
- SSL certificate (Let's Encrypt recommended)

## Server Setup

### 1. Database
```sql
CREATE DATABASE kelolain CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'kelolain_user'@'%' IDENTIFIED BY 'your_strong_password_here';
GRANT ALL PRIVILEGES ON kelolain.* TO 'kelolain_user'@'%';
FLUSH PRIVILEGES;
```

### 2. Clone & Configure
```bash
git clone https://github.com/johannnesxiimipa315-code/KelolaUang.git /var/www/kelolain
cd /var/www/kelolain
cp .env.production .env
# Edit .env with your values
php artisan key:generate
```

### 3. Install Dependencies
```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
```

### 4. Database Migration & Seeding
```bash
php artisan migrate --force
php artisan db:seed --force
```

### 5. Storage & Permissions
```bash
php artisan storage:link
chown -R www-data:www-data /var/www/kelolain
chmod -R 755 /var/www/kelolain
chmod -R 775 /var/www/kelolain/storage /var/www/kelolain/bootstrap/cache
```

### 6. Optimize
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

### 7. Queue Worker (systemd)
Create `/etc/systemd/system/kelolain-queue.service`:
```ini
[Unit]
Description=KelolaIn Queue Worker
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/kelolain
ExecStart=/usr/bin/php artisan queue:work --sleep=3 --tries=3 --max-time=3600
Restart=always
RestartSec=5

[Install]
WantedBy=multi-user.target
```
```bash
systemctl enable --now kelolain-queue
```

### 8. Scheduler (cron)
```bash
* * * * * www-data cd /var/www/kelolain && php artisan schedule:run >> /dev/null 2>&1
```

### 9. Nginx Config
```nginx
server {
    listen 80;
    listen [::]:80;
    server_name your-domain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name your-domain.com;
    root /var/www/kelolain/public;

    ssl_certificate /etc/letsencrypt/live/your-domain.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/your-domain.com/privkey.pem;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    add_header Referrer-Policy "strict-origin-when-cross-origin";

    index index.php;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 10. SSL (Let's Encrypt)
```bash
certbot --nginx -d your-domain.com
```

## Post-Deploy Verification
- [ ] HTTPS works, redirects HTTP → HTTPS
- [ ] Login/Register functional
- [ ] Dashboard loads with charts
- [ ] Transactions CRUD works
- [ ] Categories CRUD works
- [ ] Analytics page loads
- [ ] Profile page works
- [ ] Mobile responsive
- [ ] Queue worker running (`systemctl status kelolain-queue`)
- [ ] Logs: `tail -f storage/logs/laravel.log`

## Updates
```bash
cd /var/www/kelolain
git pull
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
systemctl reload kelolain-queue
```

## Environment Variables Checklist
- [ ] APP_KEY generated
- [ ] APP_ENV=production
- [ ] APP_DEBUG=false
- [ ] APP_URL=https://your-domain.com
- [ ] DB credentials correct
- [ ] SESSION_DOMAIN=your-domain.com
- [ ] SESSION_SECURE_COOKIE=true
- [ ] MAIL_* configured
- [ ] CACHE_STORE=database