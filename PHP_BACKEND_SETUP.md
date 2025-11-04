# 🔄 Switch to PHP Backend - Complete Guide

यह guide आपको Node.js backend से PHP backend में migrate करने में help करेगी।

---

## 📊 Current Status

आपके project में **दोनों backends** हैं:

✅ **PHP Backend** (Recommended for cPanel)
- Location: `api/` folder
- Entry Point: `api/index.php`
- Database: MySQL (PDO)
- Perfect for cPanel hosting

❌ **Node.js Backend** (Currently Running)
- Location: `server/` folder  
- Entry Point: `server/index.ts`
- Currently active in Replit

---

## 🎯 Why PHP Backend for cPanel?

1. ✅ cPanel natively supports PHP
2. ✅ No Node.js installation needed
3. ✅ Easier deployment process
4. ✅ Better performance on shared hosting
5. ✅ All features already implemented

---

## 🚀 Step-by-Step Migration

### Step 1: Build Frontend

```bash
# Run this in your local machine or Replit
npm run build
```

यह `dist/` folder create करेगा with compiled React app.

### Step 2: Download Required Files for cPanel

cPanel पर upload करने के लिए ये files/folders चाहिए:

```
Files to Upload:
├── api/                    (पूरा folder)
├── dist/                   (npm run build से generated)
├── public/                 (images और uploads)
├── .htaccess              (already configured)
├── index.php              (main entry point)
└── .env                    (configuration - create from .env.cpanel.example)
```

### Step 3: cPanel Setup

1. **Database Create करें:**
   - cPanel → MySQL Databases
   - Create database: `username_indosaga`
   - Create user और assign privileges

2. **Files Upload करें:**
   - FileZilla या cPanel File Manager use करें
   - सभी files `public_html/` में upload करें

3. **.env File Configure करें:**
   - `.env.cpanel.example` को copy करके `.env` बनाएं
   - Database credentials fill करें
   - Domain URL update करें

4. **Database Schema Import करें:**
   - phpMyAdmin खोलें
   - `scripts/mysql-schema.sql` import करें
   - Tables verify करें

### Step 4: Test Deployment

1. **Connection Test:**
   ```
   https://yourdomain.com/test-connection.php
   ```
   यह सभी configurations check करेगा।

2. **API Test:**
   ```
   https://yourdomain.com/api/categories
   https://yourdomain.com/api/products
   ```

3. **Homepage Test:**
   ```
   https://yourdomain.com
   ```

---

## 🔧 Configuration Files

### 1. .env File (Required)

```env
# Database
DB_HOST=localhost
DB_NAME=username_indosaga
DB_USER=username_dbuser
DB_PASSWORD=your_password

# Domain
APP_URL=https://yourdomain.com

# Auth0
AUTH0_CLIENT_ID=your_client_id
AUTH0_DOMAIN=your-domain.auth0.com

# Razorpay
RAZORPAY_KEY_ID=rzp_live_xxxxx
RAZORPAY_KEY_SECRET=your_secret

# Email
SMTP_USERNAME=your-email@gmail.com
SMTP_PASSWORD=app_password
```

### 2. .htaccess (Already Configured)

File `.htaccess` पहले से configured है:
- API requests → `api/index.php`
- Static files → `dist/`
- SPA routing → `index.php`

### 3. index.php (Entry Point)

यह file:
- `/api/*` requests को `api/index.php` पर route करती है
- बाकी सब requests को React app (dist/) serve करती है

---

## 📁 File Structure on cPanel

```
public_html/
├── api/
│   ├── auth/              (Authentication endpoints)
│   ├── products/          (Product endpoints)
│   ├── cart/              (Cart endpoints)
│   ├── orders/            (Order endpoints)
│   ├── payment/           (Payment endpoints)
│   ├── database/          (MySQL connection)
│   ├── storage/           (Data, logs, uploads)
│   ├── bootstrap.php      (Configuration)
│   └── index.php          (API router)
│
├── dist/                  (Built React app)
│   ├── index.html
│   ├── assets/
│   │   ├── index-xxx.js
│   │   └── index-xxx.css
│   └── ...
│
├── public/                (Static files)
│   ├── images/
│   └── uploads/
│
├── .env                   (Configuration)
├── .htaccess             (Routing rules)
└── index.php             (Main entry point)
```

---

## ✅ What's Already Working in PHP Backend

सभी features PHP backend में already implemented हैं:

### ✅ Authentication
- Auth0 integration
- Session management
- User sync

### ✅ Products
- Product listing
- Product details
- Featured products
- Deal products
- Search & filter
- Reviews
- Q&A

### ✅ Shopping
- Cart management
- Wishlist
- Checkout process

### ✅ Payments
- Razorpay integration
- Order creation
- Payment verification

### ✅ Communication
- Contact forms
- Support tickets
- Email notifications (SMTP)
- SMS notifications (Fast2SMS)

### ✅ Additional Features
- Appointment booking
- Video call sessions
- File uploads
- Order tracking

---

## 🔍 Common Issues & Solutions

### Issue: "Database connection failed"

**Fix:**
```php
// Check .env file
DB_HOST=localhost        (Not IP address on cPanel)
DB_NAME=correct_name
DB_USER=correct_user
DB_PASSWORD=correct_password
```

### Issue: "500 Internal Server Error"

**Fix:**
1. Check .htaccess syntax
2. Verify PHP version (7.4+)
3. Check error logs: `api/storage/logs/php_errors.log`
4. Enable errors temporarily:
   ```php
   ini_set('display_errors', 1);
   error_reporting(E_ALL);
   ```

### Issue: "API returns empty/null"

**Fix:**
1. Run: `https://yourdomain.com/test-connection.php`
2. Check if database tables exist
3. Verify table names match code
4. Check API endpoint: `/api/products` should return JSON

### Issue: "Images not loading"

**Fix:**
1. Verify images exist in `public/images/`
2. Check file permissions: `chmod 755 public/images/`
3. Check image paths in database
4. Clear browser cache

### Issue: "CORS errors"

**Fix:**
.htaccess already has CORS headers:
```apache
Header always set Access-Control-Allow-Origin "*"
Header always set Access-Control-Allow-Methods "GET, POST, PUT, DELETE, OPTIONS"
```

---

## 🎯 Testing Checklist

Upload करने के बाद test करें:

- [ ] Homepage loads
- [ ] Products display
- [ ] Categories show
- [ ] Search works
- [ ] Cart functions
- [ ] Login works (Auth0)
- [ ] Checkout process
- [ ] Payment gateway
- [ ] Images load
- [ ] API endpoints return data
- [ ] No console errors
- [ ] Mobile responsive

---

## 📊 Performance Tips

### 1. Enable Gzip Compression
Already configured in `.htaccess`:
```apache
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/css application/javascript
</IfModule>
```

### 2. Browser Caching
Already configured in `.htaccess`:
```apache
<IfModule mod_expires.c>
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
</IfModule>
```

### 3. Database Optimization
```sql
-- Add indexes for better performance
CREATE INDEX idx_products_category ON products(categoryId);
CREATE INDEX idx_products_featured ON products(featured);
```

### 4. Image Optimization
- Use WebP format where possible
- Compress images before upload
- Use proper image sizes (not oversized)

---

## 🔒 Security Checklist

- [ ] .env file blocked by .htaccess
- [ ] SSL certificate installed
- [ ] Database user has limited privileges
- [ ] File permissions correct (755/644)
- [ ] Display_errors Off in production
- [ ] Regular backups enabled
- [ ] Strong database password
- [ ] Auth0 callback URLs updated
- [ ] API rate limiting (if needed)

---

## 📚 Additional Resources

### Files Created for You:
1. `.env.cpanel.example` - Environment template
2. `CPANEL_DEPLOYMENT.md` - Complete deployment guide
3. `test-connection.php` - Connection testing tool
4. `.htaccess` - Apache configuration
5. `scripts/mysql-schema.sql` - Database schema

### Testing URLs:
- Connection Test: `/test-connection.php`
- API Categories: `/api/categories`
- API Products: `/api/products`
- Homepage: `/`

---

## 🎉 You're Ready!

PHP backend पूरी तरह से ready है cPanel deployment के लिए। सभी features working हैं:

✅ Complete e-commerce functionality
✅ Authentication & authorization
✅ Payment gateway integration
✅ Email & SMS notifications
✅ File upload support
✅ Mobile responsive

**Next Steps:**
1. Build frontend: `npm run build`
2. Upload files to cPanel
3. Configure `.env`
4. Import database
5. Test using `test-connection.php`
6. Go live! 🚀

---

**Need Help?**
- Check logs: `api/storage/logs/php_errors.log`
- Test connection: `test-connection.php`
- Review API: `/api/products`
- Contact support if issues persist

**Remember:** Delete `test-connection.php` after testing for security!
