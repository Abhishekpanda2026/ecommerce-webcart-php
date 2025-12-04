# ShopEasy - PHP E-commerce Website

A beautiful, fully-functional e-commerce website built with PHP and MySQL. This project includes all essential e-commerce features with a responsive design.

## Features

- User authentication (registration and login)
- Product catalog with categories
- Product search functionality
- Shopping cart system
- Checkout process with order placement
- User profile management
- Order history tracking
- Responsive design for all devices

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache web server (XAMPP recommended for Windows)
- Composer (optional, for future enhancements)

## Installation

1. Clone or download this repository to your web server's document root (e.g., `htdocs` folder in XAMPP)

2. Create a MySQL database named `ecommerce`:
   ```sql
   CREATE DATABASE ecommerce;
   ```

3. Import the database schema:
   - Find the `database/schema.sql` file in this project
   - Execute the SQL commands in your MySQL client or phpMyAdmin

4. Configure the database connection:
   - Open `config/database.php`
   - Update the database credentials if needed:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'ecommerce');
     ```

5. Start your web server (Apache) and MySQL service

6. Access the website through your browser:
   ```
   http://localhost/ecommerce
   ```

## Folder Structure

```
ecommerce/
├── assets/
│   ├── css/
│   │   └── style.css
│   └── images/
│       └── products/
├── config/
│   └── database.php
├── database/
│   └── schema.sql
├── includes/
│   └── functions.php
├── index.php
├── category.php
├── product.php
├── cart.php
├── checkout.php
├── order_confirmation.php
├── login.php
├── register.php
├── logout.php
├── profile.php
├── orders.php
├── order_details.php
├── search.php
└── products.php
```

## Key Pages

- `index.php` - Homepage with featured categories
- `category.php` - Products filtered by category
- `product.php` - Detailed product view
- `cart.php` - Shopping cart management
- `checkout.php` - Order placement process
- `order_confirmation.php` - Order confirmation page
- `login.php` - User login
- `register.php` - User registration
- `logout.php` - User logout
- `profile.php` - User profile management
- `orders.php` - User order history
- `order_details.php` - Detailed order view
- `search.php` - Product search results
- `products.php` - All products listing

## Default User Accounts

After importing the schema, you can register a new account or modify the database to add users.

## Customization

- Modify `assets/css/style.css` to change the appearance
- Update the database schema in `database/schema.sql` to add more features
- Extend functionality in `includes/functions.php`

## Security Notes

- Passwords are securely hashed using PHP's `password_hash()` function
- Prepared statements are used to prevent SQL injection
- User inputs are sanitized before processing

## Future Enhancements

- Admin panel for product/category management
- Payment gateway integration
- Email notifications
- Product reviews and ratings
- Wishlist functionality
- Discount codes and promotions

## License

This project is open-source and available under the MIT License.