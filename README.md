# YD's Book Nook - Backend Setup

This project now includes a PHP backend with MySQL database for user authentication, book management, and shopping cart functionality.

## Setup Instructions

### 1. Database Setup
1. Install MySQL or use XAMPP/WAMP for local development
2. Create a database named `bookstore`
3. Run the SQL script to create tables and insert sample data:
   ```sql
   mysql -u root -p bookstore < sql/setup.sql
   ```
   Or import `sql/setup.sql` through phpMyAdmin

### 2. PHP Configuration
1. Ensure PHP 7.4+ is installed with PDO MySQL extension
2. Update `config/db.php` with your database credentials if different from default

### 3. Web Server
1. Place the project in your web server's document root (e.g., htdocs for XAMPP)
2. Access via `http://localhost/book-mark-store/`

### 4. Features Added
- User registration and login
- Session-based cart persistence
- Dynamic book loading from database
- Order processing (basic implementation)

### 5. API Endpoints
- `api/get_books.php` - Get all books
- `api/login.php` - User login
- `api/register.php` - User registration
- `api/add_to_cart.php` - Add item to cart
- `api/get_cart.php` - Get cart items
- `api/update_cart.php` - Update cart quantity
- `api/remove_from_cart.php` - Remove item from cart
- `api/checkout.php` - Process order

### 6. Notes
- Cart works for both logged-in users and guests (using session ID)
- No payment integration - checkout just creates an order record
- All API calls use JSON and support CORS for frontend integration
- Passwords are hashed using PHP's password_hash()

### 7. Testing
1. Register a new user
2. Login
3. Add books to cart from shop page
4. View cart and modify quantities
5. Checkout (creates order in database)

The frontend has been updated to use these APIs instead of localStorage.