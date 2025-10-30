# Startup Hub - Database Connection Troubleshooting

## Error: Access denied for user 'pavan'@'localhost'

This error occurs when the database configuration is trying to use the wrong username. Here's how to fix it:

### Solution 1: Reset Database Configuration

1. **Check Current Configuration**
   - Open `config/database.php`
   - Make sure it shows:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'startup_hub');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

2. **If Configuration is Wrong, Update It:**
   ```php
   <?php
   // Database configuration
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'startup_hub');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

### Solution 2: XAMPP MySQL Configuration

1. **Check XAMPP MySQL Settings:**
   - Open XAMPP Control Panel
   - Click "Config" next to MySQL
   - Select "my.ini"
   - Look for the `[mysqld]` section
   - Make sure there's no custom user configuration

2. **Reset MySQL Password (if needed):**
   - Stop MySQL in XAMPP
   - Delete the `mysql` folder in XAMPP directory
   - Restart XAMPP
   - This will reset MySQL to default settings

### Solution 3: Create MySQL User (Alternative)

If you want to use a specific username:

1. **Access MySQL:**
   - Open Command Prompt
   - Navigate to XAMPP MySQL bin folder:
   ```bash
   cd C:\xampp\mysql\bin
   mysql -u root -p
   ```
   - Press Enter (no password for XAMPP default)

2. **Create User:**
   ```sql
   CREATE USER 'pavan'@'localhost' IDENTIFIED BY 'your_password';
   GRANT ALL PRIVILEGES ON startup_hub.* TO 'pavan'@'localhost';
   FLUSH PRIVILEGES;
   ```

3. **Update Configuration:**
   ```php
   define('DB_USER', 'pavan');
   define('DB_PASS', 'your_password');
   ```

### Solution 4: Use Installation Script (Recommended)

The easiest way is to use the installation script:

1. **Delete existing configuration:**
   - Delete `config/installed.txt` if it exists
   - This will allow reinstallation

2. **Run Installation:**
   - Go to: `http://localhost/startup-hub/install.php`
   - Use these settings:
     - Host: localhost
     - Database: startup_hub
     - Username: root
     - Password: (leave empty)
   - Create your admin account
   - Click "Install Startup Hub"

### Solution 5: Manual Database Setup

1. **Create Database in phpMyAdmin:**
   - Go to `http://localhost/phpmyadmin`
   - Click "New" → Create database `startup_hub`
   - Collation: `utf8mb4_unicode_ci`

2. **Import SQL File:**
   - Select `startup_hub` database
   - Go to "Import" tab
   - Choose `database/schema_fixed.sql`
   - Click "Go"

3. **Test Connection:**
   - Go to: `http://localhost/startup-hub/`
   - Should work now

### Common XAMPP Issues

#### Issue 1: MySQL Won't Start
**Solution:**
- Check if port 3306 is in use
- Change MySQL port in XAMPP config
- Restart XAMPP

#### Issue 2: "Table doesn't exist" Error
**Solution:**
- Make sure database `startup_hub` exists
- Import the SQL schema file
- Check table names are correct

#### Issue 3: Permission Denied
**Solution:**
- Run XAMPP as Administrator
- Check file permissions
- Make sure MySQL service is running

### Quick Fix Commands

If you have command line access:

```bash
# Stop MySQL
net stop mysql

# Start MySQL
net start mysql

# Or restart XAMPP services
```

### Verification Steps

After fixing, verify by:

1. **Check phpMyAdmin:**
   - Go to `http://localhost/phpmyadmin`
   - Should see `startup_hub` database
   - Should have 12 tables

2. **Test Website:**
   - Go to `http://localhost/startup-hub/`
   - Should load without database errors

3. **Check Error Logs:**
   - XAMPP Control Panel → MySQL → Logs
   - Look for any error messages

### Still Having Issues?

If none of the above work:

1. **Complete XAMPP Reset:**
   - Uninstall XAMPP
   - Delete XAMPP folder
   - Reinstall XAMPP
   - Start fresh

2. **Alternative: Use WAMP or MAMP:**
   - Download WAMP Server
   - Install and configure
   - Use same database settings

3. **Check PHP Error Logs:**
   - Look in XAMPP logs folder
   - Check for PHP errors
   - Common issues: missing extensions, wrong paths

### Default XAMPP Settings

XAMPP default MySQL settings:
- Host: localhost
- Port: 3306
- Username: root
- Password: (empty)
- Database: (you create this)

Make sure your configuration matches these defaults!
