# Cart Tracking Integration Guide

## Overview
The cart tracking system has been set up to track abandoned carts for analytics. To fully enable this feature, you need to integrate cart tracking into your customer-facing cart system.

## Integration Steps

### 1. Include Cart Tracking Helper
Add this to your customer-facing files (product.php, cart.php, etc.):

```php
require_once('seller/inc/cart-tracking.php');
```

### 2. Track Cart Items When Added
In `product.php`, after adding item to cart (around line 242), add:

```php
// Track cart item for analytics
if (isset($_SESSION['cart_p_id'][$new_key])) {
    // Get seller_id for this product
    $statement = $pdo->prepare("SELECT seller_id FROM tbl_product WHERE p_id = ?");
    $statement->execute(array($_REQUEST['id']));
    $product_data = $statement->fetch(PDO::FETCH_ASSOC);
    $seller_id = $product_data['seller_id'] ? $product_data['seller_id'] : 0;
    
    $customer_id = isset($_SESSION['customer']['cust_id']) ? $_SESSION['customer']['cust_id'] : null;
    trackCartItem($pdo, $_REQUEST['id'], $seller_id, $customer_id, $_POST['p_qty'], $_POST['p_current_price'], session_id());
}
```

### 3. Recover Cart When Order Completed
In your payment success page (after order completion), add:

```php
require_once('seller/inc/cart-tracking.php');
$customer_id = isset($_SESSION['customer']['cust_id']) ? $_SESSION['customer']['cust_id'] : null;
recoverCart($pdo, session_id(), $customer_id);
```

### 4. Set Up Cron Job
Add this cron job to run hourly:

```
0 * * * * php /path/to/seller/cart-abandoned-track.php
```

This will automatically mark carts as abandoned after 24 hours.

## Files Created
- `seller/inc/cart-tracking.php` - Cart tracking helper functions
- `seller/cart-abandoned-track.php` - Cron script to mark abandoned carts
- `seller/dashboard-analytics-setup.sql` - Database schema (includes tbl_abandoned_cart table)

## Database Table
The `tbl_abandoned_cart` table stores:
- cart_id
- customer_id (if logged in)
- seller_id
- product_id
- quantity
- price
- session_id
- created_at
- abandoned_at
- recovered_at

## Analytics Integration
Abandoned cart data is automatically used in:
- Abandoned Cart Rate calculation
- Conversion Funnel visualization
- AI Insights (high abandoned cart rate alerts)

