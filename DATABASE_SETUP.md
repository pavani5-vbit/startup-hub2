# Database Setup Guide for Startup Hub

## Step-by-Step Instructions for XAMPP + phpMyAdmin

### Method 1: Using phpMyAdmin (Recommended)

1. **Start XAMPP Services**
   - Open XAMPP Control Panel
   - Start **Apache** and **MySQL** services
   - Make sure both are running (green status)

2. **Access phpMyAdmin**
   - Open your web browser
   - Go to: `http://localhost/phpmyadmin`

3. **Create Database**
   - Click on "New" in the left sidebar
   - Enter database name: `startup_hub`
   - Select collation: `utf8mb4_unicode_ci`
   - Click "Create"

4. **Import SQL File**
   - Select the `startup_hub` database from the left sidebar
   - Click on "Import" tab at the top
   - Click "Choose File" and select `database/schema_fixed.sql`
   - Click "Go" to import

### Method 2: Manual Table Creation (If Import Fails)

If the import fails, create tables manually:

1. **Create Users Table First**
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    phone VARCHAR(20),
    location VARCHAR(100),
    background TEXT,
    user_type ENUM('entrepreneur', 'mentor', 'investor', 'admin') DEFAULT 'entrepreneur',
    profile_image VARCHAR(255),
    is_verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

2. **Create Other Tables One by One**
   - Copy each CREATE TABLE statement from `schema_fixed.sql`
   - Paste into phpMyAdmin SQL tab
   - Execute one by one

### Method 3: Using Installation Script (Easiest)

1. **Place Project Files**
   - Copy the entire project folder to `C:\xampp\htdocs\startup-hub\`

2. **Run Installation**
   - Open browser and go to: `http://localhost/startup-hub/install.php`
   - Follow the installation wizard
   - This will automatically create the database and tables

### Common Issues and Solutions

#### Issue 1: "Table already exists" error
**Solution:** Drop existing tables first:
```sql
DROP TABLE IF EXISTS event_registrations;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS service_bookings;
DROP TABLE IF EXISTS consulting_services;
DROP TABLE IF EXISTS startup_profiles;
DROP TABLE IF EXISTS forum_replies;
DROP TABLE IF EXISTS forum_topics;
DROP TABLE IF EXISTS forum_categories;
DROP TABLE IF EXISTS mentorship_sessions;
DROP TABLE IF EXISTS resources;
DROP TABLE IF EXISTS mentors;
DROP TABLE IF EXISTS users;
```

#### Issue 2: Foreign key constraint errors
**Solution:** Import tables in this order:
1. users
2. mentors
3. forum_categories
4. resources
5. forum_topics
6. forum_replies
7. startup_profiles
8. consulting_services
9. service_bookings
10. events
11. event_registrations
12. mentorship_sessions

#### Issue 3: Character encoding issues
**Solution:** 
- Make sure database collation is `utf8mb4_unicode_ci`
- Check that MySQL charset is UTF8

#### Issue 4: "Access denied" error
**Solution:**
- Make sure MySQL is running in XAMPP
- Check XAMPP MySQL port (usually 3306)
- Restart XAMPP services

### Verification Steps

After successful import, verify by:

1. **Check Tables**
   - In phpMyAdmin, you should see 12 tables
   - All tables should have proper structure

2. **Test Connection**
   - Go to: `http://localhost/startup-hub/`
   - You should see the Startup Hub homepage

3. **Check Default Data**
   - Go to `forum_categories` table
   - Should have 6 default categories

### File Permissions (If Needed)

If you get permission errors:
1. Right-click on project folder
2. Properties → Security
3. Give "Full Control" to your user account
4. Apply to all subfolders

### Alternative: Use Installation Script

The easiest way is to use the built-in installation script:

1. **Start XAMPP** (Apache + MySQL)
2. **Go to:** `http://localhost/startup-hub/install.php`
3. **Fill in database details:**
   - Host: localhost
   - Database: startup_hub
   - Username: root
   - Password: (leave empty for XAMPP default)
4. **Create admin account**
5. **Click "Install Startup Hub"**

This method automatically:
- Creates the database
- Creates all tables
- Inserts default data
- Sets up file permissions
- Creates admin user

### Troubleshooting

If you still have issues:

1. **Check XAMPP Logs**
   - Go to XAMPP Control Panel
   - Click "Logs" next to MySQL
   - Look for error messages

2. **Reset XAMPP**
   - Stop all services
   - Restart XAMPP
   - Try again

3. **Check PHP Version**
   - Make sure you have PHP 7.4+ (XAMPP usually includes this)

4. **Contact Support**
   - If issues persist, check the error messages
   - Common errors are usually related to foreign keys or character encoding
