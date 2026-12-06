# 🚀 Deployment Guide for server2.bondata.cc

## Server Details
- **Server IP:** `63.250.42.210`
- **Hostname:** `server2.bondata.cc`
- **OS:** Ubuntu 24.04 Blank (64-bit)
- **Domain:** `https://taminkom.insure`

## 1. Initial Server Setup (One-time)
Connect via SSH to the server:
```bash
ssh root@63.250.42.210
```

Clone the repository to `/var/www/insurance_project`:
```bash
mkdir -p /var/www
git clone https://github.com/y8g8dmhfvb-spec/tameni_last.git /var/www/insurance_project
cd /var/www/insurance_project
bash deploy/setup_ubuntu_24_04.sh
```

## 2. Environment Configuration
Copy the production environment template:
```bash
cp deploy/.env.production.example .env
php artisan key:generate
```
Edit `.env` and set your MySQL database password.

## 3. Database & Cache
```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS insurance_production CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -e "CREATE USER IF NOT EXISTS 'insurance_user'@'127.0.0.1' IDENTIFIED BY 'YOUR_DB_PASSWORD';"
mysql -u root -e "GRANT ALL PRIVILEGES ON insurance_production.* TO 'insurance_user'@'127.0.0.1'; FLUSH PRIVILEGES;"
php artisan migrate --force
```

## 4. Build & Permissions
```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
php artisan optimize
```

## 5. SSL & Nginx (Cloudflare)
Ensure an **A Record** exists in Cloudflare pointing `taminkom.insure` to `63.250.42.210`.
Then obtain the SSL certificate:
```bash
certbot --nginx -d taminkom.insure -d www.taminkom.insure
systemctl restart nginx
```
