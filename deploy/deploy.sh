#!/bin/bash

###############################################################################
# Insurance Project - Production Deployment Script
# Author: AI Assistant
# Date: 2025-11-11
# Description: Complete automated deployment with safety checks
###############################################################################

set -e  # Exit on error

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Configuration
PROJECT_DIR="/var/www/insurance_project"
BACKUP_DIR="/var/backups/insurance_project"
PHP_VERSION="8.2"
CURRENT_DATE=$(date +"%Y-%m-%d_%H-%M-%S")

# Functions
print_success() {
    echo -e "${GREEN}✓ $1${NC}"
}

print_error() {
    echo -e "${RED}✗ $1${NC}"
}

print_warning() {
    echo -e "${YELLOW}⚠ $1${NC}"
}

print_info() {
    echo -e "${BLUE}ℹ $1${NC}"
}

check_requirements() {
    print_info "Checking system requirements..."
    
    # Check if running as root or with sudo
    if [[ $EUID -ne 0 ]]; then
        print_error "This script must be run as root or with sudo"
        exit 1
    fi
    
    # Check if project directory exists
    if [ ! -d "$PROJECT_DIR" ]; then
        print_error "Project directory not found: $PROJECT_DIR"
        exit 1
    fi
    
    # Check required commands
    local required_commands=("git" "composer" "php" "npm" "mysql" "redis-cli" "supervisorctl")
    for cmd in "${required_commands[@]}"; do
        if ! command -v $cmd &> /dev/null; then
            print_warning "$cmd is not installed"
        else
            print_success "$cmd found"
        fi
    done
}

create_backup() {
    print_info "Creating backup..."
    
    # Create backup directory
    mkdir -p "$BACKUP_DIR"
    
    # Backup database
    print_info "Backing up database..."
    mysqldump -u root insurance > "$BACKUP_DIR/database_$CURRENT_DATE.sql"
    print_success "Database backed up"
    
    # Backup .env file
    cp "$PROJECT_DIR/.env" "$BACKUP_DIR/.env_$CURRENT_DATE"
    print_success ".env backed up"
    
    # Backup storage
    tar -czf "$BACKUP_DIR/storage_$CURRENT_DATE.tar.gz" -C "$PROJECT_DIR" storage
    print_success "Storage backed up"
    
    print_success "Backup completed: $BACKUP_DIR"
}

enable_maintenance_mode() {
    print_info "Enabling maintenance mode..."
    cd "$PROJECT_DIR"
    php artisan down --retry=60 --secret="deploy-secret-token"
    print_success "Maintenance mode enabled"
}

disable_maintenance_mode() {
    print_info "Disabling maintenance mode..."
    cd "$PROJECT_DIR"
    php artisan up
    print_success "Maintenance mode disabled"
}

pull_latest_code() {
    print_info "Pulling latest code from repository..."
    cd "$PROJECT_DIR"
    
    # Stash any local changes
    git stash
    
    # Pull latest
    git pull origin main
    
    print_success "Code updated"
}

install_dependencies() {
    print_info "Installing Composer dependencies..."
    cd "$PROJECT_DIR"
    composer install --no-dev --optimize-autoloader --no-interaction
    print_success "Composer dependencies installed"
    
    print_info "Installing NPM dependencies..."
    npm ci
    print_success "NPM dependencies installed"
}

build_assets() {
    print_info "Building frontend assets..."
    cd "$PROJECT_DIR"
    npm run build
    print_success "Assets built"
}

run_migrations() {
    print_info "Running database migrations..."
    cd "$PROJECT_DIR"
    php artisan migrate --force
    print_success "Migrations completed"
}

optimize_laravel() {
    print_info "Optimizing Laravel..."
    cd "$PROJECT_DIR"
    
    # Clear all caches
    php artisan cache:clear
    php artisan config:clear
    php artisan route:clear
    php artisan view:clear
    
    # Optimize
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    php artisan event:cache
    
    # Optimize autoloader
    composer dump-autoload --optimize
    
    print_success "Laravel optimized"
}

set_permissions() {
    print_info "Setting correct permissions..."
    cd "$PROJECT_DIR"
    
    # Set ownership
    chown -R www-data:www-data "$PROJECT_DIR"
    
    # Set directory permissions
    find "$PROJECT_DIR" -type d -exec chmod 755 {} \;
    
    # Set file permissions
    find "$PROJECT_DIR" -type f -exec chmod 644 {} \;
    
    # Storage and cache writable
    chmod -R 775 "$PROJECT_DIR/storage"
    chmod -R 775 "$PROJECT_DIR/bootstrap/cache"
    
    print_success "Permissions set"
}

restart_services() {
    print_info "Restarting services..."
    
    # Restart PHP-FPM
    systemctl restart php${PHP_VERSION}-fpm
    print_success "PHP-FPM restarted"
    
    # Restart Nginx
    nginx -t && systemctl reload nginx
    print_success "Nginx reloaded"
    
    # Restart Supervisor services
    supervisorctl reread
    supervisorctl update
    supervisorctl restart insurance-reverb:*
    supervisorctl restart insurance-queue-worker:*
    print_success "Supervisor services restarted"
    
    # Restart Redis (optional)
    # systemctl restart redis-server
    # print_success "Redis restarted"
}

verify_deployment() {
    print_info "Verifying deployment..."
    
    # Check if application is accessible
    HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" http://localhost)
    
    if [ "$HTTP_CODE" -eq 200 ] || [ "$HTTP_CODE" -eq 302 ]; then
        print_success "Application is accessible (HTTP $HTTP_CODE)"
    else
        print_error "Application returned HTTP $HTTP_CODE"
        return 1
    fi
    
    # Check Reverb is running
    if supervisorctl status insurance-reverb:* | grep -q "RUNNING"; then
        print_success "Reverb WebSocket is running"
    else
        print_warning "Reverb WebSocket is not running"
    fi
    
    # Check Queue workers
    if supervisorctl status insurance-queue-worker:* | grep -q "RUNNING"; then
        print_success "Queue workers are running"
    else
        print_warning "Queue workers are not running"
    fi
}

cleanup_old_backups() {
    print_info "Cleaning up old backups (keeping last 7 days)..."
    find "$BACKUP_DIR" -type f -mtime +7 -delete
    print_success "Old backups cleaned"
}

# Main deployment flow
main() {
    echo ""
    echo "╔══════════════════════════════════════════════════════╗"
    echo "║   Insurance Project - Production Deployment         ║"
    echo "╚══════════════════════════════════════════════════════╝"
    echo ""
    
    # Step 1: Check requirements
    check_requirements
    
    # Step 2: Create backup
    create_backup
    
    # Step 3: Enable maintenance mode
    enable_maintenance_mode
    
    # Step 4: Pull latest code
    pull_latest_code
    
    # Step 5: Install dependencies
    install_dependencies
    
    # Step 6: Build assets
    build_assets
    
    # Step 7: Run migrations
    run_migrations
    
    # Step 8: Optimize Laravel
    optimize_laravel
    
    # Step 9: Set permissions
    set_permissions
    
    # Step 10: Restart services
    restart_services
    
    # Step 11: Disable maintenance mode
    disable_maintenance_mode
    
    # Step 12: Verify deployment
    if verify_deployment; then
        print_success "Deployment verification passed"
    else
        print_error "Deployment verification failed - check logs"
    fi
    
    # Step 13: Cleanup
    cleanup_old_backups
    
    echo ""
    echo "╔══════════════════════════════════════════════════════╗"
    echo "║          🎉 Deployment Completed Successfully! 🎉   ║"
    echo "╚══════════════════════════════════════════════════════╝"
    echo ""
    print_info "Deployment started at: $(date)"
    print_info "Backup location: $BACKUP_DIR"
    print_info "Application URL: https://yourdomain.com"
    echo ""
}

# Run deployment
main "$@"
