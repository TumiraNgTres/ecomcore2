---
description: How to implement customer complaint system for seller suspension
---

# Customer Complaint System Workflow

## Overview
This workflow implements a customer complaint system where customers can report sellers to admin, and admins can suspend sellers with specific reasons.

## Steps

### 1. Run Database Migration
// turbo
Execute the SQL script to create the complaints table:
```bash
mysql -u root -p core2_ecommerce < c:\xampp\htdocs\ecomcore2\database_updates\tbl_seller_complaints_setup.sql
```

### 2. Customer-Side Files
Create or modify:
- `customer-seller-complaint.php` - Complaint submission form
- Update `customer-order.php` - Add "Report Seller" button

### 3. Admin-Side Files
Create or modify:
- `admin/seller-complaints.php` - List all complaints
- `admin/seller-complaint-view.php` - View/act on complaint
- Update `admin/seller-suspend.php` - Add suspension reason modal
- Update `admin/seller-management.php` - Add complaint count badges

### 4. Testing
1. Login as customer, go to orders, click "Report Seller"
2. Fill complaint form with type, description, evidence
3. Login as admin, view complaints list
4. Open complaint, review details
5. Test "Suspend Seller" with reason selection
6. Verify seller status changes and email notification sent

## Complaint Types
- Fraud/Scam
- Poor Service
- Non-Delivery
- Counterfeit Products
- Harassment
- Other

## Suspension Reasons (Admin Choices)
- Multiple customer complaints
- Policy violations
- Fraudulent activities
- Poor seller performance
- Non-compliance with requirements
- Other (custom)
