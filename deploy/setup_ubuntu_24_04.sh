#!/usr/bin/env bash
###############################################################################
# Automated Initial Setup Script for Ubuntu 24.04 Blank (64-bit)
# Hostname: server2.bondata.cc
# IP: 63.250.42.210
# Domain: https://taminkom.insure
###############################################################################
set -euo pipefail

DOMAIN="taminkom.insure"
HOSTNAME="server2.bondata.cc"
SERVER_IP="63.250.42.210"
PROJECT_DIR="/var/www/insurance_project"

echo "👉 1. Setting Hostname to ${HOSTNAME}..."
hostnamectl set-hostname "${HOSTNAME}"
if ! grep -q "${HOSTNAME}" /etc/hosts; then
    echo "127.0.0.1 ${HOSTNAME}" >> /etc/hosts
fi

echo "👉 2. Updating System Packages..."
export DEBIAN_FRONTEND=noninteractive NEEDRESTART_MODE=a
while fuser /var/lib/dpkg/lock-frontend >/dev/null 2>&1; do echo "Waiting for apt lock..."; sleep 15; done
apt-get update && apt-get upgrade -y
apt-get install -y curl wget git unzip zip software-properties-common ufw supervisor redis-server nginx mysql-server certbot python3-certbot-nginx

echo "👉 3. Installing PHP 8.3 (official Ubuntu 24.04 packages) & Required Extensions..."
# Ubuntu 24.04 ships PHP 8.3 natively; the ondrej/php PPA is frozen and not needed.
apt-get install -y \
    php8.3-fpm php8.3-cli php8.3-mysql php8.3-xml php8.3-mbstring \
    php8.3-curl php8.3-zip php8.3-bcmath php8.3-intl php8.3-gd php8.3-sqlite3 \
    php-redis

echo "👉 4. Installing Composer..."
if ! command -v composer &> /dev/null; then
    cd /tmp && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
fi

echo "👉 5. Installing Node.js 20 LTS..."
if ! command -v node &> /dev/null; then
    curl -fsSL https://deb.nodesource.com/setup_20.x | bash -
    apt-get install -y nodejs
fi

echo "👉 6. Configuring Firewall..."
ufw allow OpenSSH
ufw allow 'Nginx Full'
ufw --force enable

echo "👉 7. Preparing Project Directory..."
mkdir -p "${PROJECT_DIR}"
chown -R www-data:www-data "${PROJECT_DIR}"
chmod -R 775 "${PROJECT_DIR}"

echo "👉 8. Configuring Nginx for ${DOMAIN}..."
cp "${PROJECT_DIR}/deploy/nginx/insurance-project.conf" "/etc/nginx/sites-available/${DOMAIN}.conf" 2>/dev/null || true
if [ -f "/etc/nginx/sites-available/${DOMAIN}.conf" ]; then
    ln -sf "/etc/nginx/sites-available/${DOMAIN}.conf" "/etc/nginx/sites-enabled/"
    rm -f /etc/nginx/sites-enabled/default
    nginx -t && systemctl reload nginx
fi

echo "👉 9. Configuring Supervisor Workers..."
cp "${PROJECT_DIR}/deploy/supervisor/"*.conf /etc/supervisor/conf.d/ 2>/dev/null || true
supervisorctl reread || true
supervisorctl update || true

echo "✅ Server setup completed for ${HOSTNAME} (${SERVER_IP})!"
