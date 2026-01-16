# Seller Panel for ECommerceCore2

## Overview
This is a comprehensive seller panel for the ECommerceCore2 e-commerce platform. It allows sellers to manage their products, orders, and interact with customers.

## Features

### 1. Dashboard
- **Total Products**: View count of all products added by the seller
- **Pending Orders**: View count of orders waiting for processing
- **Completed Orders**: View count of successfully completed orders
- **Completed Shipping**: View count of orders that have been shipped
- **Pending Shippings**: View count of orders awaiting shipment

### 2. Product Management
- **Add Products**: Create new products with:
  - Product name, prices (old/current), quantity
  - Category selection (top/mid/end level)
  - Featured photo and multiple other photos
  - Sizes and colors selection
  - Rich text descriptions, features, conditions, return policy
  - Featured and active status toggles
  
- **View Products**: Display all products in a data table with:
  - Product photo, name, prices, quantity
  - Category information
  - Featured and active status
  - Edit and delete actions

- **Edit Products**: Modify existing product information
- **Delete Products**: Remove products from the system

### 3. Order Management
- **View Orders**: Display orders for seller's products with:
  - Customer information
  - Product details
  - Payment information (PayPal, Stripe, Bank Deposit)
  - Payment status (Pending/Completed/Cancelled)
  - Shipping status (Pending/Completed)

- **Send Messages to Customers**: Communicate with customers via email
- **Update Order Status**: Mark orders as Completed or Cancelled
- **Update Shipping Status**: Mark shipping as Completed
- **Delete Orders**: Remove orders from the system

### 4. Profile Management
- Update seller name, email, phone
- Change profile photo
- Change password

## Installation Instructions

### Step 1: Database Setup
1. Open phpMyAdmin or your MySQL client
2. Select your database (ecommerceweb)
3. Run the SQL script from `database_setup.sql`
4. This will create the `tbl_seller` table and add a `seller_id` column to `tbl_product`

### Step 2: Create Demo Seller Account
The SQL script automatically creates a demo seller account:
- **Email**: seller@example.com
- **Password**: seller123

You can change these credentials after logging in.

### Step 3: Access Seller Panel
1. Navigate to: `http://localhost/ecomcore2/seller/`
2. Login with the demo credentials
3. Start managing products and orders!

## File Structure

```
seller/
├── inc/
│   ├── config.php                 # Database configuration
│   ├── functions.php              # Helper functions
│   └── CSRF_Protect.php           # CSRF protection class
├── header.php                     # Header template with navigation
├── footer.php                     # Footer template with scripts
├── login.php                      # Seller login page
├── logout.php                     # Logout handler
├── index.php                      # Dashboard
├── product.php                    # View all products
├── product-add.php                # Add new product
├── product-edit.php               # Edit product
├── product-delete.php             # Delete product
├── product-other-photo-delete.php # Delete product photo
├── order.php                      # View all orders
├── order-change-status.php        # Update order status
├── shipping-change-status.php     # Update shipping status
├── order-delete.php               # Delete order
├── profile-edit.php               # Edit seller profile
├── database_setup.sql             # Database setup script
└── README.md                      # This file
```

## Security Features

1. **Session-based Authentication**: All pages check for valid seller login
2. **Seller Verification**: All operations verify that the seller owns the product/order
3. **CSRF Protection**: Included in the system
4. **Password Hashing**: Uses PHP's password_hash() for secure password storage
5. **File Upload Validation**: Only allows specific image formats

## Database Schema

### tbl_seller
- `seller_id` (Primary Key)
- `seller_name`
- `seller_email` (Unique)
- `seller_password` (Hashed)
- `seller_phone`
- `seller_photo`
- `seller_status` (1=Active, 0=Inactive)
- `created_at`

### tbl_product (Modified)
- Added `seller_id` column to link products to sellers

## Creating New Seller Accounts

To create a new seller account, insert into the database:

```sql
INSERT INTO tbl_seller (seller_name, seller_email, seller_password, seller_phone, seller_status) 
VALUES ('Seller Name', 'email@example.com', '$2y$10$...', '1234567890', 1);
```

To generate a password hash in PHP:
```php
<?php
echo password_hash('your_password', PASSWORD_DEFAULT);
?>
```

## Configuration

### Changing Database Connection
Edit `seller/inc/config.php`:
```php
$dbhost = 'localhost';
$dbname = 'ecommerceweb';
$dbuser = 'root';
$dbpass = '';
```

### Changing Base URL
Edit `seller/inc/config.php`:
```php
define("BASE_URL", "http://localhost/ecomcore2/");
```

## Dependencies

The seller panel uses the existing admin panel's CSS and JavaScript libraries:
- Bootstrap 3
- jQuery
- DataTables
- Select2
- CKEditor (for rich text editing)
- Font Awesome (icons)
- Ionicons (dashboard icons)

## Troubleshooting

### Can't Login
1. Verify the seller account exists in `tbl_seller`
2. Check that `seller_status` is 1 (Active)
3. Ensure password is correctly hashed

### Products Not Showing
1. Verify products have `seller_id` set correctly
2. Check that you're logged in as the correct seller

### Orders Not Showing
1. Ensure products have been purchased
2. Verify the products belong to the logged-in seller

### Images Not Displaying
1. Check file permissions on `assets/uploads/` directory
2. Verify images were uploaded successfully
3. Check file paths in database

## Support

For issues or questions, contact the system administrator.

## Version
Version 1.0 - Initial Release

## License
Proprietary - Part of ECommerceCore2 system
