# 🚀 دليل التشغيل السريع - Insurance Project

## 📋 جدول المحتويات
1. [المتطلبات](#المتطلبات)
2. [التثبيت المحلي](#التثبيت-المحلي)
3. [النشر للإنتاج](#النشر-للإنتاج)
4. [تشغيل الخدمات](#تشغيل-الخدمات)
5. [استكشاف الأخطاء](#استكشاف-الأخطاء)

---

## 🔧 المتطلبات

### متطلبات النظام
```
✅ PHP >= 8.2
✅ Composer >= 2.0
✅ Node.js >= 18.x
✅ MySQL >= 8.0
✅ Redis >= 6.0
✅ Nginx/Apache
```

### ملحقات PHP المطلوبة
```
php-cli
php-fpm
php-mysql
php-redis
php-mbstring
php-xml
php-curl
php-zip
php-gd
```

---

## 💻 التثبيت المحلي

### الخطوة 1: استنساخ المشروع
```bash
git clone https://github.com/yourusername/insurance_project.git
cd insurance_project
```

### الخطوة 2: تشغيل سكريبت الإعداد
```bash
chmod +x setup-production.sh
./setup-production.sh
```

**أو يدوياً:**

```bash
# 1. تثبيت Dependencies
composer install
npm install

# 2. إعداد البيئة
cp .env.example .env
php artisan key:generate

# 3. تعديل .env
# افتح .env وعدّل:
# DB_DATABASE=insurance
# DB_USERNAME=root
# DB_PASSWORD=your_password

# 4. تنفيذ Migrations
php artisan migrate

# 5. بناء Assets
npm run build

# 6. إنشاء مستخدم Filament
php artisan make:filament-user
```

### الخطوة 3: تشغيل التطبيق محلياً
```bash
# Terminal 1: Laravel
php artisan serve

# Terminal 2: Reverb WebSocket
php artisan reverb:start

# Terminal 3: Queue Worker
php artisan queue:work redis

# Terminal 4: Vite (للتطوير فقط)
npm run dev
```

**الآن افتح المتصفح:**
- الموقع: http://localhost:8000
- لوحة التحكم: http://localhost:8000/super_admin/login
- Filament Panel: http://localhost:8000/admin

---

## 🌐 النشر للإنتاج

### الخطوة 1: تحضير السيرفر

```bash
# تحديث النظام
sudo apt update && sudo apt upgrade -y

# تثبيت PHP 8.2
sudo add-apt-repository ppa:ondrej/php
sudo apt install php8.2 php8.2-fpm php8.2-mysql php8.2-redis \
  php8.2-mbstring php8.2-xml php8.2-curl php8.2-zip php8.2-gd -y

# تثبيت MySQL
sudo apt install mysql-server -y

# تثبيت Redis
sudo apt install redis-server -y

# تثبيت Nginx
sudo apt install nginx -y

# تثبيت Supervisor
sudo apt install supervisor -y

# تثبيت Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# تثبيت Node.js
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install nodejs -y
```

### الخطوة 2: رفع الملفات

```bash
# على جهازك المحلي
rsync -avz --exclude='.git' --exclude='node_modules' \
  ./ user@server:/var/www/insurance_project/
```

### الخطوة 3: إعداد قاعدة البيانات

```bash
# على السيرفر
mysql -u root -p

CREATE DATABASE insurance_production;
CREATE USER 'insurance_user'@'localhost' IDENTIFIED BY 'strong_password';
GRANT ALL PRIVILEGES ON insurance_production.* TO 'insurance_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### الخطوة 4: إعداد .env

```bash
cd /var/www/insurance_project
cp .env.production.example .env
nano .env

# عدّل القيم:
# - APP_URL
# - DB_* (database credentials)
# - REVERB_HOST
# - MAIL_* (إذا كنت تستخدم البريد)
```

### الخطوة 5: تثبيت Dependencies

```bash
cd /var/www/insurance_project

# Composer
composer install --no-dev --optimize-autoloader

# NPM
npm ci
npm run build

# Migrations
php artisan migrate --force

# Cache
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

### الخطوة 6: إعداد الصلاحيات

```bash
sudo chown -R www-data:www-data /var/www/insurance_project
sudo chmod -R 775 /var/www/insurance_project/storage
sudo chmod -R 775 /var/www/insurance_project/bootstrap/cache
```

### الخطوة 7: إعداد Nginx

```bash
sudo cp deploy/nginx/insurance-project-updated.conf \
  /etc/nginx/sites-available/insurance

sudo ln -s /etc/nginx/sites-available/insurance \
  /etc/nginx/sites-enabled/

# اختبار الإعداد
sudo nginx -t

# إعادة التشغيل
sudo systemctl restart nginx
```

### الخطوة 8: إعداد SSL (Let's Encrypt)

```bash
sudo apt install certbot python3-certbot-nginx -y

sudo certbot --nginx -d insurance.example.com -d www.insurance.example.com

# التجديد التلقائي
sudo certbot renew --dry-run
```

### الخطوة 9: إعداد Supervisor

```bash
# نسخ ملفات Supervisor
sudo cp deploy/supervisor/insurance-reverb.conf \
  /etc/supervisor/conf.d/

sudo cp deploy/supervisor/insurance-queue-worker.conf \
  /etc/supervisor/conf.d/

# تحديث وتشغيل
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start insurance-reverb
sudo supervisorctl start insurance-queue-worker:*

# التحقق من الحالة
sudo supervisorctl status
```

---

## 🔄 تشغيل الخدمات

### تشغيل Reverb WebSocket

**محلياً:**
```bash
php artisan reverb:start
```

**الإنتاج (Supervisor):**
```bash
sudo supervisorctl start insurance-reverb
sudo supervisorctl status insurance-reverb
```

### تشغيل Queue Workers

**محلياً:**
```bash
php artisan queue:work redis
```

**الإنتاج (Supervisor):**
```bash
sudo supervisorctl start insurance-queue-worker:*
sudo supervisorctl status insurance-queue-worker:*
```

### إعادة تشغيل جميع الخدمات

```bash
# إعادة تشغيل Nginx
sudo systemctl restart nginx

# إعادة تشغيل PHP-FPM
sudo systemctl restart php8.2-fpm

# إعادة تشغيل Supervisor
sudo supervisorctl restart all

# إعادة تشغيل Redis
sudo systemctl restart redis
```

---

## 🛠️ الصيانة الدورية

### تنظيف الكاش

```bash
chmod +x maintenance.sh
./maintenance.sh
```

### نسخ احتياطي لقاعدة البيانات

```bash
# نسخ احتياطي
php artisan backup:run

# أو يدوياً
mysqldump -u insurance_user -p insurance_production > backup_$(date +%F).sql
```

### تحديث التطبيق

```bash
git pull origin main
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan optimize
sudo supervisorctl restart all
```

---

## 🐛 استكشاف الأخطاء

### مشكلة: قاعدة البيانات لا تعمل

```bash
# فحص حالة MySQL
sudo systemctl status mysql

# إعادة تشغيل
sudo systemctl restart mysql

# فحص الـ logs
sudo tail -f /var/log/mysql/error.log
```

### مشكلة: WebSocket لا يعمل

```bash
# فحص Reverb
sudo supervisorctl status insurance-reverb

# فحص الـ logs
tail -f storage/logs/reverb.log

# إعادة التشغيل
sudo supervisorctl restart insurance-reverb
```

### مشكلة: Queue لا يعمل

```bash
# فحص Workers
sudo supervisorctl status insurance-queue-worker:*

# فحص الـ logs
tail -f storage/logs/worker.log

# إعادة التشغيل
sudo supervisorctl restart insurance-queue-worker:*
```

### مشكلة: خطأ 500

```bash
# فحص Laravel logs
tail -f storage/logs/laravel.log

# فحص Nginx logs
sudo tail -f /var/log/nginx/error.log

# مسح الكاش
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### مشكلة: الصلاحيات

```bash
sudo chown -R www-data:www-data /var/www/insurance_project
sudo chmod -R 775 storage bootstrap/cache
```

---

## 📊 المراقبة

### فحص حالة الخدمات

```bash
# جميع الخدمات
sudo supervisorctl status

# استهلاك الموارد
htop

# مساحة القرص
df -h

# استخدام الذاكرة
free -h
```

### Logs المهمة

```bash
# Laravel
tail -f storage/logs/laravel.log

# Reverb
tail -f storage/logs/reverb.log

# Queue Workers
tail -f storage/logs/worker.log

# Nginx
sudo tail -f /var/log/nginx/error.log

# PHP-FPM
sudo tail -f /var/log/php8.2-fpm.log
```

---

## 🔐 الأمان

### Checklist أمني

- [ ] APP_DEBUG=false في الإنتاج
- [ ] استخدام HTTPS/WSS فقط
- [ ] كلمات مرور قوية للـ database
- [ ] تفعيل Firewall (ufw)
- [ ] Rate limiting نشط
- [ ] تحديثات أمنية دورية
- [ ] نسخ احتياطية دورية
- [ ] مراقبة الـ logs

### إعداد Firewall

```bash
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable
```

---

## 📞 الدعم

للمساعدة أو الإبلاغ عن مشاكل:
- 📧 Email: support@insurance.example.com
- 📚 Documentation: /docs
- 🐛 Issues: GitHub Issues

---

**آخر تحديث:** نوفمبر 2025
