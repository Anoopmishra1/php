# PHP API Project

## Setup Instructions

1. **Install XAMPP/WAMP**
   - Download from https://www.apachefriends.org/
   - Install and start Apache + MySQL

2. **Setup Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Import `database/init.sql` or run the SQL commands

3. **Configure Database**
   - Edit `config/database.php` if needed
   - Default: host=localhost, user=root, password=empty

4. **Run Project**
   - Place project in htdocs folder (XAMPP) or www folder (WAMP)
   - Visit: http://localhost/php/public/index.html

## API Endpoints

- GET `/api/` - Get all users
- POST `/api/` - Create user (JSON: {name, email})
- DELETE `/api/` - Delete user (JSON: {id})

## Project Structure

```
php/
├── config/database.php    # Database connection
├── api/index.php         # API endpoints
├── includes/User.php     # User model
├── public/              # Frontend files
├── database/init.sql    # Database setup
└── .htaccess           # URL rewriting
```