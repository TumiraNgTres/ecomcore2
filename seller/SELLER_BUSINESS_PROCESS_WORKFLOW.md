# Seller Business Process Workflow & System Architecture

## Overview

This document provides a comprehensive explanation of the seller business process workflow in the ECommerceCore2 platform, covering all stages from registration to order fulfillment, including AI-powered features and security mechanisms.

---

## 1. Login & Registration Workflow

### 1.1 Registration Process (`register.php`)

#### Business Flow:
1. **Seller Initiates Registration**
   - Seller visits `seller/register.php`
   - Fills out registration form with required information
   
2. **Data Validation**
   - **CAPTCHA Verification**: Uses `CaptchaVerify` class to prevent bots
   - **CSRF Protection**: Token validation via `CSRF_Protect` class
   - **Email Validation**: 
     - Checks email format
     - Verifies email uniqueness in database
   - **Password Requirements**: Minimum 6 characters
   - **Phone Number**: Required and validated

3. **Account Creation**
   - Password is hashed using `password_hash()` with `PASSWORD_DEFAULT`
   - Generates unique verification token: `md5(time() + email + random)`
   - Initial status set to `0` (pending email verification)
   - Data inserted into `tbl_seller` table

4. **Email Verification**
   - Verification email sent via PHPMailer with:
     - Verification link: `seller/verify.php?email={email}&token={token}`
     - Styled HTML template with gradient design
   - Admin notification sent about new seller registration via `NotificationManager`

5. **Terms & Conditions**
   - Displays from `tbl_seller_terms` (published version)
   - Seller must agree to terms before registration
   - Fallback content if no published terms exist

#### Security Features:
- ✅ CAPTCHA verification (Google reCAPTCHA or hCaptcha)
- ✅ CSRF token protection
- ✅ Email uniqueness check
- ✅ Password hashing (bcrypt)
- ✅ XSS prevention via `strip_tags()` and `htmlspecialchars()`
- ✅ Prepared statements (SQL injection prevention)

---

### 1.2 Email Verification (`verify.php`)

#### Process:
1. Seller clicks verification link from email
2. System validates:
   - Email parameter exists
   - Token matches database record
3. On successful verification:
   - Clears `seller_token` field (marks as verified)
   - Status remains `0` (awaiting admin approval)
4. Redirect to login with success message

---

### 1.3 Login Process (`login.php`)

#### Authentication Flow:
```mermaid
graph TD
    A[Login Page] --> B[Enter Email & Password]
    B --> C{CAPTCHA Valid?}
    C -->|No| D[Show Error]
    C -->|Yes| E{Email Exists?}
    E -->|No| D
    E -->|Yes| F{Email Verified?}
    F -->|No| G[Show: Verify Email First]
    F -->|Yes| H{Account Approved?}
    H -->|No| I[Show: Pending Approval]
    H -->|Yes| J{Password Correct?}
    J -->|No| D
    J -->|Yes| K{2FA Enabled?}
    K -->|Yes| L[Generate OTP]
    L --> M[Send OTP Email]
    M --> N[Redirect to OTP Verify]
    K -->|No| O[Create Session]
    O --> P{Business Info Complete?}
    P -->|No| Q[Redirect to Business Info]
    P -->|Yes| R[Redirect to Dashboard]
```

#### Two-Factor Authentication (2FA):
- System checks if 2FA is enabled globally via `TwoFactorAuth::isEnabled()`
- If enabled:
  1. Generates 6-digit OTP code
  2. Stores OTP with user data temporarily
  3. Sends OTP via email using configured SMTP
  4. Redirects to `otp-verify.php`
- OTP verification page validates code before granting access

#### Session Management:
- Uses `session_regenerate_id(true)` to prevent session fixation
- Stores complete seller record in `$_SESSION['seller']`
- Checks `business_info_complete` flag for onboarding redirect

---

## 2. Business Information Management

### 2.1 Business Information Completion (`business-information.php`)

#### Purpose:
Required step before sellers can add products. Collects comprehensive business details for compliance and verification.

#### Business Flow:

**Required Information by Entity Type:**

**A. Sole Proprietorship:**
- Individual's first name, last name, suffix, middle name
- Business/trade name
- General location (Metro Manila, Mindanao, Visayas, Luzon)
- Registered address and ZIP code
- Business email and phone

**B. Corporation/Partnership/Cooperative:**
- Business name/trade name
- General location
- Registered address and ZIP code
- Business email and phone

**C. One Person Corporation:**
- Same as Corporation/Partnership

#### Required Documents:
1. **BIR Certificate of Registration (CoR)**
   - Validates taxpayer legitimacy
   - Must match registered name
   - Accepted formats: PDF, JPG, PNG (Max 5MB)

2. **Government ID (Front & Back)**
   - Types: National ID, Driver's License, Passport, SSS ID, UMID
   - Both sides required for verification

3. **Primary Business Document**
   - Options: TIN Certificate, DTI Registration, SEC Registration, Mayor's Permit
   - Proves business legitimacy

#### Tax Information:
- **TIN**: Format ###-###-###-### (validated via regex)
- **VAT Status**: VAT Registered, Non-VAT Registered, or VAT Required
- **Sworn Declaration**: Yes/No selection

#### Document Upload Process:
```javascript
// AJAX upload to upload-business-document.php
1. User selects file
2. JavaScript validates file type and size
3. AJAX POST to upload handler
4. Server validates and moves file
5. Returns file path for form submission
6. Path stored in hidden input field
```

#### Form Submission Options:
1. **Submit Now**: Completes business info, enables product management
2. **Submit Later**: Skips for now, sets session flag `business_info_skipped`

#### Data Storage:
```sql
UPDATE tbl_seller SET
  seller_type = ?,
  individual_registered_name = ?,  -- Auto-generated from name fields
  first_name = ?, last_name = ?, suffix = ?, middle_name = ?,
  business_name_trade_name = ?,
  general_location = ?, registered_address = ?, zip_code = ?,
  primary_business_document_type = ?,
  primary_business_document = ?,  -- File path
  government_id_type = ?,
  government_id_front = ?, government_id_back = ?,
  business_email = ?, business_phone = ?,
  taxpayer_identification_number = ?,
  value_added_tax_status = ?,
  bir_certificate_registration = ?,
  submit_sworn_declaration = ?,
  business_info_complete = 1,
  updated_at = NOW()
WHERE seller_id = ?
```

---

## 3. Shop Management

### 3.1 Shop Creation & Configuration (`shop.php`)

#### Purpose:
Create and manage the seller's online storefront with branding, policies, and business hours.

#### Shop Information Categories:

**A. Basic Information:**
- **Shop Name**: Display name for the store
- **Shop Slug**: URL-friendly identifier (e.g., `my-awesome-shop`)
  - Auto-generated from shop name via AI
  - Must be unique across platform
  - Pattern: `[a-z0-9-]+`
- **Description**: Brief shop description (max 500 chars)
- **Status**: Open/Closed toggle

**B. Shop Images:**
- **Logo**: Stored as `shop-logo-{seller_id}.{ext}`
- **Banner**: Stored as `shop-banner-{seller_id}.{ext}`
- Supported formats: JPG, JPEG, PNG, GIF
- Old images deleted when new ones uploaded

**C. Contact Information:**
- Address, City, State/Province, ZIP, Country
- Phone number, Email, Website URL

**D. Social Media Links:**
- Facebook, Twitter, Instagram, YouTube
- Full URL format expected

**E. Business Hours:**
```json
{
  "monday": {"open": "09:00", "close": "18:00", "is_open": true},
  "tuesday": {"open": "09:00", "close": "18:00", "is_open": true},
  ...
}
```
- Each day has open/close times and is_open boolean
- Stored as JSON in database

**F. Shop Policies:**
- **Return Policy**: Custom return/refund terms (CKEditor)
- **Shipping Policy**: Shipping terms and conditions (CKEditor)

**G. SEO Settings:**
- Meta Title (50-60 chars optimal)
- Meta Description (120-160 chars optimal)
- Meta Keywords (comma-separated)
- AI-powered generation available for all SEO fields

#### AI-Powered Features (`shop-ai-generate.php`):

The shop management includes AI generation for:

1. **Shop Slug Generation**
   ```javascript
   // Converts "My Awesome Shop" → "my-awesome-shop"
   generateShopSlug()
   ```

2. **SEO Meta Title**
   - Optimized for search engines
   - Includes shop name and key differentiators

3. **SEO Meta Description**
   - Compelling description within character limits
   - Highlights shop's unique value proposition

4. **SEO Keywords**
   - Relevant comma-separated keywords
   - Based on shop name and description

5. **Generate All**
   - Batch generation of all SEO elements

**AI Implementation:**
```javascript
function callAIGenerator(action, callback) {
    // Sends shop_name and shop_description to AI endpoint
    // Actions: generate_slug, generate_meta_title, 
    //          generate_meta_description, generate_keywords
    xhr.open('POST', 'shop-ai-generate.php', true);
    // Returns generated content via JSON
}
```

#### Data Validation:
- Shop name required
- Shop slug must be unique (checked against `tbl_shop` excluding current seller)
- Image upload validation (type, size, directory permissions)
- CSRF token validation on form submission

---

## 4. Product Management

### 4.1 Product Listing (`product.php`)

Displays all products for the logged-in seller with:
- Product photo, name, price
- Category information
- Featured product status
- Quick actions: Edit, Delete

### 4.2 Add Product (`product-add.php`)

#### Product Information Required:
1. **Basic Details:**
   - Product name
   - Category (Top → Mid → End level)
   - Description (CKEditor with rich formatting)
   - Short description

2. **Pricing & Inventory:**
   - Regular price
   - Discounted price (optional)
   - Quantity in stock
   - SKU/Product code

3. **Media:**
   - Featured photo (main product image)
   - Additional photos (multiple image upload)

4. **Product Features:**
   - Size, color, weight
   - Return policy applicable
   - Featured product toggle

5. **SEO:**
   - Meta title, description, keywords

#### Category Management:
- Dynamic cascade: Top Category → Mid Category → End Category
- AJAX calls to `get-mid-category.php` and `get-end-category.php`
- Uses SELECT elements with dynamic population

#### Image Upload Process:
- Featured photo stored with unique name
- Multiple additional photos supported
- Validation: JPG, JPEG, PNG, GIF only
- Stored in `assets/uploads/`

### 4.3 Edit Product (`product-edit.php`)

- Pre-populates all existing product data
- Allows updating all fields
- Can delete additional photos via `product-other-photo-delete.php`
- Maintains product history and associations

### 4.4 Delete Product (`product-delete.php`)

- Soft delete or hard delete based on configuration
- Removes associated images
- Checks for existing orders before deletion

---

## 5. Order Management

### 5.1 Order Dashboard (`order.php`)

#### Order Display & Filtering:

Displays orders for products belonging to the seller with:
- Payment ID, customer information
- Order date, payment status
- Shipping status, fulfillment status
- Total amount

**Status Categories:**
- **Payment Status**: Pending, Completed, Rejected
- **Shipping Status**: Pending, Processing, Shipped, Delivered
- **Fulfillment Status**: pending, processing, packed, shipped, in_transit, out_for_delivery, delivered

#### Order Details View:
- Customer name, email, phone
- Billing and shipping addresses
- Payment method and transaction details
- Ordered products with quantities and prices
- Shipping courier and tracking information

### 5.2 Order Status Management (`order-change-status.php`)

Sellers can update:
1. **Payment Status** (if authorized)
2. **Shipping Status**
3. **Fulfillment Status**

Updates stored with timestamps for audit trail.

### 5.3 Order Product Details (`get-order-products.php`)

AJAX endpoint that returns:
- All products in a specific order
- Product names, quantities, prices
- Seller associations
- Used for order detail modals

---

## 6. Return, Refund & Cancellation Management

### 6.1 RRC Dashboard (`return-refund-cancel.php`)

#### Request Categories:
- **Returns**: Product return requests
- **Refunds**: Money refund requests  
- **Cancellations**: Order cancellation requests

#### RRC Status Flow:
```
Pending → Under Review → Approved/Rejected → 
Processed → Completed
```

#### Display Information:
- Request ID, type (Return/Refund/Cancel)
- Order information
- Customer details
- Reason and description
- Requested amount
- Status and timestamps
- Attached evidence (photos/documents)

### 6.2 Process RRC Requests

**View Request (`return-refund-cancel-edit.php`):**
- Full request details
- Customer information
- Order line items affected
- Evidence attachments
- Status history

**Update Status (`return-refund-cancel-status-update.php`):**
- Change status with notes
- Notify customer via email
- Update refund processing status

**Reply to Customer (`return-refund-cancel-reply.php`):**
- Send message to customer
- Request additional information
- Provide status updates

**Reject Request (`return-refund-cancel-rejected.php`):**
- Provide rejection reason
- Automatic customer notification
- Close request

### 6.3 Create RRC on Behalf (`return-refund-cancel-add.php`)

Sellers can initiate RRC for customers:
- Select order
- Choose request type
- Enter reason and amount
- Attach evidence
- Submit for processing

---

## 7. Fulfillment & Shipping

### 7.1 Fulfillment Management System (`fulfillment-management.php`)

#### Overview:
Comprehensive order fulfillment workflow with multi-center support.

#### Fulfillment Status Stages:
1. **Pending**: New orders awaiting processing
2. **Processing**: Orders being prepared
3. **Packed**: Orders packed and ready to ship
4. **Shipped**: Orders handed to courier
5. **In Transit**: En route to customer
6. **Out for Delivery**: Final mile delivery
7. **Delivered**: Successfully delivered

#### Features:
- **Bulk Actions**: Process multiple orders together
- **Barcode Scanning**: Quick product identification
- **Late Shipment Alerts**: Automatic flagging of delayed orders
- **Fulfillment Center Assignment**: Multi-warehouse support
- **Picking Lists**: Generated for warehouse staff
- **Packing Slips**: Printable shipping documents

#### Dashboard Metrics:
- Orders by fulfillment status
- Late shipment count
- Today's shipments
- Pending items needing action

### 7.2 Fulfillment Center Management (`fulfillment-center.php`)

#### Center Configuration:
- Center name and code
- Address and contact information
- Operating hours
- Capacity and capabilities
- Active/Inactive status

### 7.3 Inventory Management (`inventory-management.php`)

#### Inventory Tracking:
- **Product SKU and name**
- **Location**: Warehouse, Fulfillment Center, Store
- **Quantity on hand**
- **Min stock level**: Low stock threshold
- **Reserved quantity**: Allocated to pending orders
- **Available quantity**: On hand - Reserved

#### Inventory Actions:
1. **Stock Adjustment**: Add/remove inventory
2. **Transfer**: Move between locations
3. **Low Stock Alerts**: Automatic notifications
4. **Reorder Suggestions**: Based on sales velocity

#### Inventory by Location:
```sql
SELECT product_id, location_type, location_id, 
       quantity, min_stock_level, reserved_quantity
FROM tbl_seller_inventory
WHERE seller_id = ? AND quantity <= min_stock_level
```

### 7.4 Inbound Shipments (`inventory-shipment.php`, `inventory-shipment-add.php`)

#### Shipment Process:
1. **Create Shipment Plan**
   - Select products and quantities
   - Choose destination fulfillment center
   - Generate shipment ID

2. **Shipping Details**
   - Carrier and tracking number
   - Expected delivery date
   - Number of boxes/pallets

3. **Track Shipment**
   - Status: pending, in_transit, delivered, received
   - Receive inventory at destination
   - Update inventory levels

4. **View Shipments** (`inventory-shipment-view.php`)
   - Shipment details and timeline
   - Product breakdown
   - Receiving status

### 7.5 Shipping Settings (`shipping-settings.php`)

#### Configuration Options:
- **Default Shipping Method**
- **Free Shipping Threshold**
- **Handling Time** (days to process)
- **Shipping Zones and Rates**
- **Package Dimensions**: Default box sizes
- **Weight-Based Pricing**

### 7.6 Shipping Channels (`shipping-channels.php`)

#### Supported Couriers:
- Manual entry for any courier
- Tracking number management
- Rate configuration
- Service level selection (Standard, Express, etc.)

#### Integration Features:
- API connections to courier services
- Real-time tracking updates
- Automatic shipping label generation
- Bulk label printing

### 7.7 Shipping Status Updates (`shipping-change-status.php`)

Updates shipping status with:
- Tracking number
- Courier details
- Shipping date and time
- Delivery confirmation
- Customer notifications

#### Process Flow:
```javascript
// Mark as shipped
1. Enter tracking number and courier
2. Update tbl_payment.shipping_status = 'Shipped'
3. Insert into tbl_order_shipping
4. Send email to customer with tracking info
5. Update fulfillment_status = 'shipped'
```

---

## 8. Analytics Dashboard

### 8.1 Main Analytics (`dashboard-analytics.php`)

#### Key Performance Indicators (KPIs):

**A. Sales Metrics:**
- **Total Revenue**: Sum of all completed orders
- **Average Order Value (AOV)**: Revenue / # of orders
- **Sales Growth**: Month-over-month and year-over-year
- **Revenue by Product Category**
- **Top Selling Products**: By quantity and revenue

**B. Customer Metrics (via `dashboard-analytics-api.php`):**
- **Customer Acquisition Cost (CAC)**
  ```
  CAC = Total Marketing Spend / # of New Customers
  ```
- **Customer Lifetime Value (CLV)**
  ```
  CLV = Average Order Value × Purchase Frequency × Customer Lifespan
  ```
- **Customer Retention Rate**
  ```
  Retention = ((CE - CN) / CS) × 100
  CE = Customers at end
  CN = New customers acquired
  CS = Customers at start
  ```
- **Churn Rate**: Percentage of customers who stopped buying

**C. Conversion Metrics:**
- **Conversion Rate**: (Orders / Visitors) × 100
- **Add-to-Cart Rate**: Products added vs viewed
- **Cart Abandonment Rate**: Carts not checked out
- **Checkout Completion Rate**

**D. Marketing Metrics (`dashboard-marketing-costs.php`):**
- Marketing spend by channel
- Return on Ad Spend (ROAS)
- Cost per acquisition (CPA)
- Marketing efficiency ratio

**E. Social Media Performance (`dashboard-social-media.php`):**
- Follower growth across platforms
- Engagement rates
- Traffic from social media
- Social media ROI

**F. Inventory & Fulfillment:**
- **Inventory Turnover Rate**
  ```
  Turnover = Cost of Goods Sold / Average Inventory Value
  ```
- Days of inventory on hand
- Stock-out rate
- Fulfillment speed (order to ship time)

#### Data Visualization:
- Line charts for trends (sales over time)
- Bar charts for comparisons (revenue by category)
- Pie charts for distribution (traffic sources)
- Gauge charts for KPI achievement
- Tables for detailed breakdowns

#### Analytics API (`dashboard-analytics-api.php`):

**Endpoints via Action Parameter:**
- `get_sales_data`: Revenue and order metrics
- `get_customer_metrics`: CAC, CLV, retention
- `get_conversion_rates`: Conversion funnel data
- `get_inventory_metrics`: Stock and turnover
- `get_top_products`: Best sellers
- `get_revenue_by_category`: Category performance

**Security Features:**
- Input validation on all parameters
- Prepared statements for SQL queries
- Error handling for missing tables
- Division by zero protection
- XSS prevention in output

**Encryption for Sensitive Data:**
```php
// Uses AES-256-CBC encryption
function encryptData($data) {
    $key = getenv('ANALYTICS_KEY');
    $iv = openssl_random_pseudo_bytes(16);
    $encrypted = openssl_encrypt($data, 'AES-256-CBC', $key, 0, $iv);
    return base64_encode($iv . $encrypted);
}
```

### 8.2 AI-Powered Insights (`dashboard-ai-insights.php`)

#### Insight Categories:

**A. Sales Trends:**
- Seasonal patterns detection
- Growth trajectory analysis
- Revenue forecasting
- Anomaly detection (unusual spikes/drops)

**B. Product Performance:**
- Underperforming product identification
- Cross-sell opportunities
- Bundle recommendations
- Pricing optimization suggestions

**C. Customer Behavior:**
- Purchasing patterns
- Segment identification (VIP, at-risk, new)
- Churn prediction
- Personalization recommendations

**D. Inventory Optimization:**
- Stock level recommendations
- Reorder point optimization
- Slow-moving inventory alerts
- Demand forecasting

**E. Marketing Effectiveness:**
- Channel performance comparison
- Campaign ROI analysis
- Attribution modeling
- Budget allocation suggestions

#### AI Implementation:
```php
// Gemini AI integration for insights
$ai->generateInsights([
    'sales_data' => $salesMetrics,
    'customer_data' => $customerMetrics,
    'inventory_data' => $inventoryLevels,
    'marketing_data' => $marketingSpend
]);
```

**Insight Presentation:**
- Color-coded severity (green, yellow, red)
- Actionable recommendations
- Trend visualizations
- Confidence scores
- Historical context

### 8.3 Sales Forecasting (`sales-forecast.php`)

#### Forecasting Models:

**A. Time Series Analysis:**
- Moving averages
- Exponential smoothing
- Seasonal decomposition

**B. ML-Powered Predictions:**
- Historical pattern learning
- External factor consideration (holidays, promotions)
- Multiple scenario generation (optimistic, realistic, pessimistic)

**C. Calculation Endpoint (`sales-forecast-calculate.php`):**
```php
// Analyzes past sales data
// Returns predictions for next 30/60/90 days
// Includes confidence intervals
```

#### Forecast Outputs:
- Daily/Weekly/Monthly predictions
- Revenue and unit predictions
- Trend direction indicators
- Seasonality factors
- Accuracy metrics (MAPE, RMSE)

---

## 9. AI Features Throughout Platform

### 9.1 AI Message Reply Suggestions (`ai-suggest-reply.php`)

#### Purpose:
Help sellers respond quickly to customer messages with AI-generated suggestions.

#### Process:
1. Seller viewing customer message
2. Clicks "AI Suggest Reply" button
3. System sends:
   - Customer's message
   - Conversation history
   - Order context (if applicable)
4. AI generates 2-3 response options
5. Seller selects or modifies suggestion
6. Sends response

**AI Prompt Structure:**
```
Context: This is a customer inquiry about {order_id}
Customer Message: {message}
Previous Conversation: {history}

Generate 3 professional, helpful responses:
```

### 9.2 Product Description Enhancement

AI can enhance product descriptions:
- Expand short descriptions
- Improve readability and SEO
- Add compelling product benefits
- Optimize for conversions

### 9.3 SEO Optimization

All AI-generated SEO content (shop and products):
- Keyword optimization
- Character count compliance
- Search intent matching
- Competitive differentiation

### 9.4 Chatbot Settings (`chatbot-settings.php`)

Configuration for AI-powered customer service:
- **Welcome Message**: Automatically greet visitors
- **Common Questions**: Pre-configured Q&A pairs
- **Response Tone**: Formal, casual, or friendly
- **Escalation Rules**: When to transfer to human
- **Business Hours**: Auto-response outside hours
- **Language Preferences**

**AI Training:**
- Uses shop policies for answers
- Learns from past conversations
- Product catalog integration
- Order status queries

### 9.5 Automation Rules (`dashboard-automation.php`)

#### Automated Actions:

**A. Order Processing:**
- Auto-confirm orders above threshold
- Auto-assign to fulfillment centers
- Priority ordering for VIP customers
- Fraud detection and hold

**B. Inventory Management:**
- Auto-reorder when low stock
- Transfer between locations
- Update product status (in stock/out of stock)

**C. Customer Communication:**
- Order confirmation emails
- Shipping notifications
- Delivery confirmations
- Review request automation

**D. Pricing Rules:**
- Dynamic pricing based on demand
- Competitor price matching
- Seasonal discounts
- Flash sales automation

**E. Marketing Automation:**
- Abandoned cart emails
- Post-purchase follow-ups
- Re-engagement campaigns
- Birthday/anniversary offers

#### Evaluation System (`automation-evaluate.php`):
- Tests automation rules
- Simulates outcomes
- Performance measurement
- A/B testing capabilities

---

## 10. Security Features

### 10.1 Authentication Security

**A. Password Security:**
- `password_hash()` with `PASSWORD_DEFAULT` (bcrypt)
- Minimum length requirements
- No plain-text storage
- `password_verify()` for authentication

**B. Session Security:**
- `session_regenerate_id(true)` on login
- Secure session configuration
- Session timeout after inactivity
- Logout clears all session data

**C. Two-Factor Authentication:**
```php
class TwoFactorAuth {
    public function generateCode(): string {
        return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }
    
    public function sendOTPEmail($email, $code, $userName) {
        // Email with OTP code
        // 5-minute expiration
    }
    
    public function verifyOTP($inputCode, $storedData): bool {
        // Time-based validation
        // Single-use enforcement
    }
}
```

### 10.2 Input Validation & Sanitization

**A. CSRF Protection:**
```php
class CSRF_Protect {
    private function generate_token() {
        return bin2hex(random_bytes(32));
    }
    
    public function validate_token() {
        return hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
    }
}
```

**B. XSS Prevention:**
- `htmlspecialchars()` for output
- `strip_tags()` for input
- Content Security Policy headers
- Input validation and whitelisting

**C. SQL Injection Prevention:**
- PDO prepared statements exclusively
- Parameterized queries
- No string concatenation in SQL
```php
$statement = $pdo->prepare("SELECT * FROM tbl_seller WHERE seller_id = ?");
$statement->execute(array($seller_id));
```

### 10.3 CAPTCHA Integration (`CaptchaVerify`)

Prevents bot attacks on:
- Registration forms
- Login forms
- Contact forms
- Review submissions

**Supported Providers:**
- Google reCAPTCHA v2/v3
- hCaptcha
- Cloudflare Turnstile

### 10.4 File Upload Security

**Validation Checks:**
```php
// Type validation
$allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
if (!in_array($ext, $allowed_types)) {
    throw new Exception('Invalid file type');
}

// Size validation (5MB max)
if ($_FILES['file']['size'] > 5 * 1024 * 1024) {
    throw new Exception('File too large');
}

// MIME type validation
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $_FILES['file']['tmp_name']);
// Verify MIME matches extension

// Secure filename
$safe_filename = preg_replace('/[^a-zA-Z0-9._-]/', '', $filename);
```

### 10.5 Access Control

**Role-Based Permissions:**
- Sellers can only access their own data
- SQL queries filtered by `seller_id`
```php
// Always filter by logged-in seller
$statement = $pdo->prepare("
    SELECT * FROM tbl_product 
    WHERE seller_id = ?
");
$statement->execute(array($_SESSION['seller']['seller_id']));
```

**Authorization Checks:**
```php
// Every protected page
if(!isset($_SESSION['seller'])) {
    header('location: login.php');
    exit;
}
```

### 10.6 Data Encryption

**Sensitive Data Encryption:**
```php
// Analytics and financial data
$encryption_key = getenv('ANALYTICS_KEY');
$encrypted = openssl_encrypt(
    $data, 
    'AES-256-CBC', 
    $encryption_key, 
    0, 
    $iv
);
```

**Configuration:**
- Keys stored in environment variables
- Never hardcoded in source
- Rotation policy enforced
- Secure key generation

### 10.7 Secure Communication

**SMTP Configuration:**
```php
// Email via TLS/SSL
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port = 587;

// OR SSL
$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
$mail->Port = 465;
```

**API Security:**
- HTTPS enforcement
- API key authentication
- Rate limiting
- Request signing

---

## 11. Messaging & Communication

### 11.1 Message System (`messages.php`)

#### Features:
- Real-time messaging with customers
- Admin communication channel
- Message threading
- File attachments
- Read/unread status
- AI-suggested responses

#### Message Flow:
1. **Receive Message**
   - New message notification
   - Unread count badge
   - Sound/visual alert

2. **View Conversation** (`message-fetch.php`)
   - Load message history
   - Display sender/recipient info
   - Show timestamps
   - Mark as read

3. **Send Reply** (`message-send.php`)
   ```php
   INSERT INTO tbl_messages (
       from_user_id, from_user_type,
       to_user_id, to_user_type,
       message, attachment, sent_at
   ) VALUES (?, 'seller', ?, ?, ?, ?, NOW())
   ```

4. **AI Integration** (`message-toggle-ai.php`)
   - Enable/disable AI suggestions per conversation
   - Generate smart replies based on context

5. **Unread Count** (`message-unread-count.php`)
   - Real-time unread message count
   - Badge display in header
   - Desktop notifications (optional)

### 11.2 Notification System (`notifications.php`)

#### Notification Types:
- New order received
- Order status changed
- Return/refund request
- Low stock alert
- Review received
- Payment received
- Message from customer
- System announcements

#### Implementation:
```php
class NotificationManager {
    public function createNotification($user_id, $type, $title, $message, $link = null) {
        $stmt = $this->pdo->prepare("
            INSERT INTO tbl_notifications 
            (user_id, user_type, type, title, message, link, created_at)
            VALUES (?, 'seller', ?, ?, ?, ?, NOW())
        ");
        $stmt->execute([$user_id, $type, $title, $message, $link]);
    }
}
```

#### Features:
- **Fetch Notifications** (`notification-fetch.php`)
  - Paginated results
  - Filtered by type
  - Sorted by date

- **Mark as Read** (`notification-mark-read.php`)
  - Individual marking
  - Bulk mark all as read

- **Real-time Updates**
  - Polling every 30 seconds
  - WebSocket support (if available)
  - Browser push notifications

---

## 12. Review Management (`reviews.php`)

### 12.1 Review Display

Shows all reviews for seller's products:
- Customer name and rating (1-5 stars)
- Review text and images
- Product associated
- Review date
- Response status

### 12.2 Respond to Reviews

Sellers can reply to customer reviews:
- Thank customers for positive reviews
- Address concerns in negative reviews
- Improve customer perception
- Demonstrate engagement

**Best Practices Suggested by AI:**
- Personalize responses
- Address specific points
- Offer solutions for issues
- Maintain professional tone
- Response template suggestions

---

## 13. API Integrations (`dashboard-api-integrations.php`)

### 13.1 Supported Integrations:

**A. Payment Gateways:**
- PayPal
- Stripe
- PayMongo (local Philippine gateway)
- Bank transfers

**B. Shipping Carriers:**
- J&T Express
- LBC
- DHL
- FedEx
- Custom carriers

**C. Marketing Platforms:**
- Google Analytics
- Facebook Pixel
- Google Ads
- Email marketing (Mailchimp, etc.)

**D. Accounting Software:**
- QuickBooks
- Xero
- Wave

**E. Inventory Systems:**
- Shopify sync
- WooCommerce
- Custom ERP systems

### 13.2 API Sync (`dashboard-api-sync.php`)

**Sync Operations:**
- Product catalog sync
- Inventory level updates
- Order import/export
- Customer data sync
- Financial transaction sync

**Sync Configuration:**
- Automatic (scheduled) vs Manual
- Sync frequency
- Data mapping
- Error handling and retry logic

---

## 14. Complete Process Workflows

### 14.1 New Seller Onboarding Journey

```mermaid
graph TD
    A[Seller Visits Register Page] --> B[Fill Registration Form]
    B --> C[CAPTCHA Validation]
    C --> D[Submit Registration]
    D --> E[Account Created - Status: Pending Verification]
    E --> F[Email Verification Sent]
    F --> G[Seller Clicks Verification Link]
    G --> H[Email Verified - Status: Pending Approval]
    H --> I[Admin Reviews Application]
    I --> J{Approved?}
    J -->|No| K[Seller Notified - Account Denied]
    J -->|Yes| L[Status Changed to Active]
    L --> M[Seller Logs In]
    M --> N{Business Info Complete?}
    N -->|No| O[Redirect to Business Information Form]
    O --> P[Fill Business Details & Upload Documents]
    P --> Q[Submit Business Information]
    Q --> R[Business Info Complete = 1]
    N -->|Yes| S[Redirect to Dashboard]
    R --> S
    S --> T{Shop Created?}
    T -->|No| U[Create Shop via Shop Management]
    U --> V[Configure Shop Details]
    V --> W[Shop Created]
    T -->|Yes| W
    W --> X[Add Products]
    X --> Y[Configure Shipping Settings]
    Y --> Z[Ready to Receive Orders!]
```

### 14.2 Order Fulfillment Complete Workflow

```mermaid
graph TD
    A[Customer Places Order] --> B[Order Created - Payment Pending]
    B --> C[Payment Processed]
    C --> D[Payment Status: Completed]
    D --> E[Seller Notified of New Order]
    E --> F[Seller Views Order in Dashboard]
    F --> G[Order Appears in Fulfillment Management]
    G --> H[Fulfillment Status: Pending]
    H --> I[Warehouse Picks Items]
    I --> J[Fulfillment Status: Processing]
    J --> K[Items Packed]
    K --> L[Fulfillment Status: Packed]
    L --> M[Generate Shipping Label]
    M --> N[Hand to Courier]
    N --> O[Update Shipping Status: Shipped]
    O --> P[Enter Tracking Number]
    P --> Q[Customer Notified with Tracking]
    Q --> R[Fulfillment Status: In Transit]
    R --> S[Courier Updates: Out for Delivery]
    S --> T[Fulfillment Status: Out for Delivery]
    T --> U[Package Delivered]
    U --> V[Fulfillment Status: Delivered]
    V --> W[Shipping Status: Completed]
    W --> X[Request Customer Review]
    X --> Y[Order Complete]
```

### 14.3 Return/Refund Process Workflow

```mermaid
graph TD
    A[Customer Requests Return/Refund] --> B[RRC Created - Status: Pending]
    B --> C[Seller Notified]
    C --> D[Seller Views RRC Request]
    D --> E{Valid Request?}
    E -->|No| F[Seller Rejects with Reason]
    F --> G[Customer Notified - Status: Rejected]
    G --> H[RRC Closed]
    E -->|Yes| I[Status: Under Review]
    I --> J[Seller Approves Request]
    J --> K[Status: Approved]
    K --> L{Type?}
    L -->|Return| M[Generate Return Label]
    M --> N[Customer Ships Item Back]
    N --> O[Seller Receives Return]
    O --> P[Inspect Item]
    P --> Q{Item Acceptable?}
    Q -->|No| R[Partial Refund or Reject]
    Q -->|Yes| S[Process Full Refund]
    L -->|Refund Only| S
    L -->|Cancellation| S
    S --> T[Status: Processed]
    T --> U[Refund Issued to Customer]
    U --> V[Status: Completed]
    V --> W[RRC Closed]
```

---

## 15. System Architecture & Database

### 15.1 Key Database Tables

**A. Seller Account:**
- `tbl_seller`: Main seller information
  - Columns: seller_id, seller_name, seller_email, seller_password, seller_status, seller_token, business_info_complete, seller_type, etc.

**B. Shop:**
- `tbl_shop`: Shop details
  - Columns: shop_id, seller_id, shop_name, shop_slug, shop_description, shop_logo, shop_banner, business_hours, shop_status, etc.

**C. Products:**
- `tbl_product`: Product catalog
  - Columns: p_id, seller_id, p_name, p_category, p_description, p_current_price, p_qty, p_featured_photo, etc.
- `tbl_product_photo`: Additional product images

**D. Orders:**
- `tbl_payment`: Payment and order master
  - Columns: payment_id, customer_id, amount, payment_status, shipping_status, fulfillment_status, etc.
- `tbl_order`: Order line items
  - Columns: id, payment_id, product_id, quantity, unit_price, etc.

**E. Fulfillment:**
- `tbl_seller_inventory`: Stock levels by location
- `tbl_fulfillment_shipment`: Inbound shipments
- `tbl_order_shipping`: Outbound shipping details

**F. Returns:**
- `tbl_return_refund_cancel`: RRC requests
  - Columns: rrc_id, order_id, customer_id, type, reason, status, amount, etc.

**G. Communication:**
- `tbl_messages`: Message threads
- `tbl_notifications`: System notifications

**H. Reviews:**
- `tbl_seller_reviews`: Seller ratings
- `tbl_rating`: Product reviews

### 15.2 Session Management

```php
// Session structure
$_SESSION['seller'] = [
    'seller_id' => 123,
    'seller_name' => 'John Doe',
    'seller_email' => 'john@example.com',
    'seller_status' => 1,
    'business_info_complete' => 1,
    'seller_type' => 'sole_proprietorship',
    // ... other seller fields
];

// Authorization check on every page
if(!isset($_SESSION['seller'])) {
    header('location: login.php');
    exit;
}
```

### 15.3 File Structure

```
seller/
├── inc/
│   ├── config.php                    # Database connection
│   ├── business-info-validator.php   # Validation logic
│   └── [other includes]
├── css/                              # Stylesheets
├── login.php                         # Authentication
├── register.php                      # Registration
├── verify.php                        # Email verification
├── otp-verify.php                    # 2FA verification
├── index.php                         # Main dashboard
├── business-information.php          # Business info form
├── shop.php                          # Shop management
├── product.php                       # Product listing
├── product-add.php                   # Add product
├── product-edit.php                  # Edit product
├── order.php                         # Order management
├── return-refund-cancel.php          # RRC dashboard
├── fulfillment-management.php        # Fulfillment center
├── inventory-management.php          # Stock management
├── dashboard-analytics.php           # Analytics
├── dashboard-ai-insights.php         # AI insights
├── messages.php                      # Messaging
├── notifications.php                 # Notifications
├── reviews.php                       # Review management
├── shipping-settings.php             # Shipping config
├── ai-suggest-reply.php              # AI messaging
└── README.md, INSTALLATION_GUIDE.txt # Documentation
```

---

## 16. Best Practices & Recommendations

### 16.1 For Sellers:

1. **Complete Business Information Early**
   - Enables full platform access
   - Builds trust with customers
   - Required for payment processing

2. **Optimize Product Listings**
   - High-quality images
   - Detailed descriptions
   - Accurate pricing and inventory
   - Use AI suggestions for SEO

3. **Manage Orders Promptly**
   - Process within 24 hours
   - Update shipping status regularly
   - Maintain low cancellation rate

4. **Provide Excellent Customer Service**
   - Respond to messages quickly
   - Use AI suggestions for efficiency
   - Handle returns professionally
   - Request reviews politely

5. **Monitor Analytics**
   - Review dashboard weekly
   - Act on AI insights
   - Track KPIs
   - Adjust strategies based on data

6. **Maintain Inventory Accuracy**
   - Update stock levels regularly
   - Use low stock alerts
   - Plan for demand surges
   - Leverage sales forecasting

### 16.2 Security Best Practices:

1. **Password Management**
   - Use strong, unique passwords
   - Enable 2FA
   - Change passwords regularly
   - Don't share login credentials

2. **Data Protection**
   - Review document access logs
   - Secure file uploads
   - Monitor suspicious activity
   - Report security concerns

3. **Transaction Security**
   - Verify customer information
   - Watch for fraud patterns
   - Use secure payment methods
   - Keep financial records

---

## Summary

The ECommerceCore2 seller platform provides a comprehensive, secure, and AI-enhanced e-commerce management system. From registration through order fulfillment, every step is designed to:

- ✅ Ensure security and compliance
- ✅ Streamline operations with automation
- ✅ Provide actionable insights via AI
- ✅ Enable scalable growth
- ✅ Deliver excellent customer experiences

Sellers benefit from enterprise-grade features typically found in expensive SaaS platforms, all integrated into a cohesive, user-friendly system.
