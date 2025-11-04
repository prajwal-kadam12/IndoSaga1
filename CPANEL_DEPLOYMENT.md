# 🚀 IndoSaga Furniture - cPanel Deployment Guide

Complete step-by-step guide to deploy IndoSaga Furniture project on cPanel hosting.

---

## 📋 Prerequisites

- cPanel hosting account with:
  - PHP 7.4+ support
  - MySQL database access
  - SSH access (optional but recommended)
  - SSL certificate (Let's Encrypt free via cPanel)
- Node.js installed locally (for building frontend)
- FTP/SFTP client (FileZilla recommended)
- Database management access (phpMyAdmin)

---

## 🗄️ Step 1: Database Setup

### 1.1 Create MySQL Database

1. Login to cPanel
2. Go to **MySQL® Databases**
3. Create new database:
   - Database Name: `username_indosaga`
4. Create database user:
   - Username: `username_indosaga_user`
   - Password: Generate strong password
5. Add user to database with **ALL PRIVILEGES**

### 1.2 Import Database Schema

1. Open **phpMyAdmin** from cPanel
2. Select your newly created database
3. Click **Import** tab
4. Upload `scripts/mysql-schema.sql` file
5. Click **Go** to execute
6. Verify tables are created (should see: categories, products, orders, etc.)

### 1.3 Seed Initial Data (Optional)

```sql
-- Run in phpMyAdmin SQL tab to add sample data
-- Or use the seed file if available
```

**Save your database credentials** - you'll need them for .env file:
- DB_HOST: `localhost`
- DB_NAME: `username_indosaga`
- DB_USER: `username_indosaga_user`
- DB_PASSWORD: Your generated password

---

## 🔨 Step 2: Build Frontend Locally

Before uploading, build the React frontend on your local machine:

```bash
# Install dependencies (if not already installed)
npm install

# Build production version
npm run build
```

This creates a `dist/` folder with optimized files.

---

## 📤 Step 3: Upload Files to cPanel

### 3.1 File Structure

Upload these files/folders to your `public_html` directory:

```
public_html/
├── api/                    ← PHP backend (entire folder)
├── dist/                   ← Built React app (from npm run build)
├── public/                 ← Static assets (images, logos)
├── .env                    ← Environment configuration
├── .htaccess              ← URL rewriting rules
├── index.php              ← Main entry point
└── composer.json          ← PHP dependencies (if using Composer)
```

### 3.2 Using FileZilla (Recommended)

1. Connect to your cPanel FTP:
   - Host: `ftp.yourdomain.com`
   - Username: Your cPanel username
   - Password: Your cPanel password
   - Port: 21

2. Navigate to `public_html/`

3. Upload folders:
   - Upload entire `api/` folder
   - Upload entire `dist/` folder
   - Upload entire `public/` folder
   - Upload `index.php`
   - Upload `.htaccess`

### 3.3 Using cPanel File Manager

1. Login to cPanel
2. Open **File Manager**
3. Navigate to `public_html/`
4. Click **Upload** and select files
5. Or use **Extract** for zip files

---

## ⚙️ Step 4: Configure Environment Variables

### 4.1 Create .env File

1. In `public_html/`, create new file: `.env`
2. Copy content from `.env.cpanel.example`
3. Update with your actual values:

```env
# Database (from Step 1)
DB_HOST=localhost
DB_NAME=username_indosaga
DB_USER=username_indosaga_user
DB_PASSWORD=your_actual_password

# Domain
APP_URL=https://yourdomain.com
BASE_URL=https://yourdomain.com

# Auth0 (from your Auth0 dashboard)
AUTH0_CLIENT_ID=your_client_id
AUTH0_CLIENT_SECRET=your_client_secret
AUTH0_DOMAIN=your-domain.auth0.com

# Razorpay (from Razorpay dashboard)
RAZORPAY_KEY_ID=rzp_live_xxxxx
RAZORPAY_KEY_SECRET=your_secret_key

# Email (Gmail SMTP)
SMTP_USERNAME=your-email@gmail.com
SMTP_PASSWORD=your-app-password
ADMIN_EMAIL=admin@yourdomain.com
```

### 4.2 Secure .env File

Make sure `.htaccess` blocks access to `.env`:

```apache
<Files ".env">
    Order allow,deny
    Deny from all
</Files>
```

---

## 🔐 Step 5: Set File Permissions

### Using cPanel File Manager:

1. Select `api/` folder → Right click → **Permissions**
   - Folders: `755`
   - Files: `644`

2. **Important:** Set write permissions for uploads:
   ```
   api/storage/uploads/     → 777
   api/storage/logs/        → 777
   api/storage/data/        → 777
   public/uploads/          → 777
   ```

### Using SSH:

```bash
cd public_html
chmod -R 755 api/
chmod 644 api/**/*.php
chmod -R 777 api/storage/
chmod -R 777 public/uploads/
```

---

## 🌐 Step 6: Configure Auth0

1. Login to **Auth0 Dashboard**
2. Select your Application
3. Update **Allowed Callback URLs**:
   ```
   https://yourdomain.com/callback
   ```
4. Update **Allowed Logout URLs**:
   ```
   https://yourdomain.com
   ```
5. Update **Allowed Web Origins**:
   ```
   https://yourdomain.com
   ```
6. **Save Changes**

---

## 💳 Step 7: Configure Razorpay

1. Login to **Razorpay Dashboard**
2. Go to **Settings** → **API Keys**
3. Copy **Key ID** and **Key Secret**
4. Update in `.env` file
5. Add your website URL in Razorpay **Webhooks** (optional)

---

## 🔧 Step 8: Configure PHP Settings

### Via cPanel PHP Selector:

1. Go to **Select PHP Version** in cPanel
2. Select **PHP 7.4** or higher
3. Enable extensions:
   - [x] pdo_mysql
   - [x] curl
   - [x] mbstring
   - [x] json
   - [x] openssl

### Via .htaccess (already configured):

```apache
php_value upload_max_filesize 10M
php_value post_max_size 10M
php_value max_execution_time 60
php_value memory_limit 256M
```

---

## 🔍 Step 9: Test Deployment

### 9.1 Test Homepage

Visit: `https://yourdomain.com`

**Expected:** Should load IndoSaga homepage

### 9.2 Test API Endpoints

Visit these URLs directly:

1. **Categories:** `https://yourdomain.com/api/categories`
   - Should return JSON with categories

2. **Products:** `https://yourdomain.com/api/products`
   - Should return JSON with products

3. **Featured Products:** `https://yourdomain.com/api/products/featured`
   - Should return JSON with featured products

### 9.3 Test Frontend Data Loading

1. Open homepage
2. Check browser console (F12) for errors
3. Verify:
   - [x] Categories load
   - [x] Products display
   - [x] Images show correctly
   - [x] Navigation works

### 9.4 Test Authentication

1. Click **Login** button
2. Should redirect to Auth0
3. After login, should return to site
4. Check if user is logged in

### 9.5 Test Cart & Checkout

1. Add product to cart
2. View cart
3. Proceed to checkout
4. Complete payment (use test mode)

---

## 🐛 Common Issues & Solutions

### Issue: "Database connection failed"

**Solution:**
```bash
# Check .env file has correct credentials
# Verify database user has privileges
# In phpMyAdmin, run: SHOW GRANTS FOR 'username_indosaga_user'@'localhost';
```

### Issue: "500 Internal Server Error"

**Solutions:**
1. Check `.htaccess` syntax
2. Enable error reporting temporarily:
   ```php
   // Add to top of index.php
   ini_set('display_errors', 1);
   error_reporting(E_ALL);
   ```
3. Check error logs in cPanel → **Errors**

### Issue: "API returns 404"

**Solution:**
```apache
# Verify .htaccess RewriteEngine is On
RewriteEngine On

# Test if mod_rewrite works
# Create test.php:
<?php
phpinfo();
?>
# Check for mod_rewrite module
```

### Issue: "Images not loading"

**Solution:**
```bash
# Check paths in database match file locations
# Verify permissions: chmod 755 public/images/
# Ensure image URLs are correct (not localhost)
```

### Issue: "Data not fetching from database"

**Solution:**
```bash
# 1. Test database connection
# Create test-db.php:
<?php
require_once 'api/database/mysql_connection.php';
try {
    $db = MySQLConnection::getInstance();
    echo "✅ Database connected!";
    $products = $db->fetchAll("SELECT * FROM products LIMIT 5");
    echo "<pre>" . print_r($products, true) . "</pre>";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>

# 2. Visit https://yourdomain.com/test-db.php
# 3. Delete test-db.php after testing
```

### Issue: "CORS errors in browser console"

**Solution:**
```apache
# Add to .htaccess
Header always set Access-Control-Allow-Origin "*"
Header always set Access-Control-Allow-Methods "GET, POST, PUT, DELETE, OPTIONS"
Header always set Access-Control-Allow-Headers "Content-Type, Authorization"
```

---

## 📊 Step 10: Monitoring & Maintenance

### Enable Error Logging

```php
// In api/bootstrap.php
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/storage/logs/php_errors.log');
```

### Monitor Logs

```bash
# Via SSH
tail -f api/storage/logs/php_errors.log

# Or check in cPanel → Errors
```

### Regular Backups

1. **Database Backup:**
   - cPanel → **Backup Wizard** → Download MySQL Database

2. **File Backup:**
   - Download `public_html/` folder regularly

### Update Checklist

- [ ] Backup database before updates
- [ ] Test in staging environment first
- [ ] Update frontend: `npm run build` → upload new `dist/`
- [ ] Update backend: Upload modified PHP files
- [ ] Clear browser cache after updates

---

## ✅ Deployment Checklist

Before going live:

- [ ] Database created and schema imported
- [ ] All files uploaded to public_html
- [ ] .env file configured with production values
- [ ] File permissions set correctly (755/644/777)
- [ ] SSL certificate installed and working
- [ ] Auth0 callback URLs updated
- [ ] Razorpay credentials configured
- [ ] Email SMTP working
- [ ] All API endpoints returning data
- [ ] Homepage loads correctly
- [ ] Authentication working
- [ ] Products displaying
- [ ] Cart functionality working
- [ ] Payment gateway tested
- [ ] Images loading correctly
- [ ] Error logs reviewed
- [ ] Backup system in place

---

## 📞 Support

If you encounter issues:

1. Check error logs: `api/storage/logs/`
2. Review this guide step-by-step
3. Test API endpoints individually
4. Check browser console for errors
5. Verify database connection and data

---

## 🎉 Success!

Your IndoSaga Furniture website should now be live on cPanel!

**Next Steps:**
- Add more products via admin panel
- Monitor user registrations
- Track orders and payments
- Optimize for SEO
- Set up Google Analytics

---

**Last Updated:** November 2025
**Version:** 1.0
