# Solar E-Commerce Website

A complete e-commerce website for solar products built with HTML, CSS, JavaScript, PHP, and MySQL. Features a modern responsive design with green/yellow solar theme, shopping cart functionality, and admin panel for product and order management.

## Features

### Frontend
- **Home Page**: Attractive design with featured solar products
- **Shopping Cart**: Add/remove products, update quantities, view totals
- **Checkout**: Customer information form with order processing
- **Responsive Design**: Works on desktop, tablet, and mobile devices
- **Modern UI**: Clean cards, buttons, and animations with solar theme

### Backend (Admin Panel)
- **Admin Authentication**: Secure login system
- **Dashboard**: Statistics overview and recent orders
- **Product Management**: Add, edit, delete products with image icons
- **Order Management**: View all orders and detailed order information
- **Clean Interface**: Easy-to-use admin panel

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Icons**: Font Awesome 6.0
- **Design**: Responsive CSS Grid/Flexbox

## Installation & Setup

### Prerequisites
- Web server (Apache/Nginx) with PHP support
- MySQL database server
- PHP 7.4 or higher with PDO extension

### Step 1: Database Setup
1. Create a MySQL database named `solar_ecommerce`
2. Import the database structure and sample data:
   ```sql
   mysql -u your_username -p solar_ecommerce < db/setup.sql
   ```

### Step 2: Configure Database Connection
1. Open `admin/config.php`
2. Update database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'solar_ecommerce');
   ```

### Step 3: Deploy Files
1. Upload all files to your web server's document root
2. Ensure proper file permissions for PHP files
3. Make sure the `admin/` directory is accessible

### Step 4: Access the Website
- **Frontend**: `http://your-domain.com/`
- **Admin Panel**: `http://your-domain.com/admin/login.php`

## Default Admin Credentials
- **Username**: `admin`
- **Password**: `admin123`

*Change these credentials in production!*

## File Structure

```
solar-ecommerce/
├── index.html              # Home page
├── cart.html               # Shopping cart page
├── order.html              # Checkout page
├── assets/
│   ├── css/
│   │   └── style.css       # Main stylesheet
│   └── js/
│       ├── main.js         # Core JavaScript functions
│       ├── cart.js         # Cart functionality
│       └── order.js        # Order processing
├── admin/
│   ├── config.php          # Database configuration
│   ├── login.php           # Admin login
│   ├── dashboard.php       # Admin dashboard
│   ├── products.php        # Product management
│   ├── orders.php          # Order management
│   ├── order_details.php   # Order details view
│   ├── process_order.php   # Order processing API
│   ├── logout.php          # Admin logout
│   └── admin-style.css     # Admin panel styles
├── db/
│   └── setup.sql           # Database structure & sample data
└── README.md               # This file
```

## Database Schema

### Tables
- **users**: Admin user accounts
- **products**: Product catalog with name, price, description, image
- **orders**: Customer orders with contact information
- **order_items**: Individual items within each order

## Customization

### Adding New Products
1. Login to admin panel
2. Go to Products → Add New Product
3. Fill in product details and select appropriate icon
4. Products appear immediately on the frontend

### Styling Changes
- Edit `assets/css/style.css` for frontend styling
- Edit `admin/admin-style.css` for admin panel styling
- Color scheme uses CSS variables for easy customization

### Adding Product Images
The system uses Font Awesome icons for products. To add real images:
1. Create an `assets/images/` directory
2. Update the `createProductCard()` function in `main.js`
3. Modify the database to store image filenames instead of icon types

## Sample Products Included

1. Premium Solar Panel 400W - $299.99
2. Solar Battery 100Ah LiFePO4 - $599.99
3. Pure Sine Wave Inverter 2000W - $399.99
4. Solar Charge Controller MPPT 60A - $149.99
5. Flexible Solar Panel 100W - $199.99
6. Solar Monitoring System - $89.99
7. Portable Solar Generator 500W - $799.99
8. Solar Water Heater Controller - $129.99
9. Bifacial Solar Panel 450W - $349.99
10. Solar LED Street Light 100W - $249.99

## Security Notes

### For Production Use:
1. Change default admin credentials
2. Use proper password hashing (bcrypt)
3. Implement CSRF protection
4. Add input validation and sanitization
5. Use HTTPS for all transactions
6. Implement rate limiting
7. Add proper error handling and logging

## Browser Compatibility

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+
- Mobile browsers (iOS Safari, Chrome Mobile)

## License

This project is created for educational purposes. Feel free to modify and use for learning or commercial projects.

## Support

For questions or issues:
1. Check the code comments for implementation details
2. Verify database connection and credentials
3. Ensure all files are uploaded correctly
4. Check PHP error logs for debugging

## Future Enhancements

Potential improvements for advanced users:
- User registration and login
- Product categories and search
- Payment gateway integration
- Email notifications
- Inventory management
- Product reviews and ratings
- Wishlist functionality
- Multi-language support