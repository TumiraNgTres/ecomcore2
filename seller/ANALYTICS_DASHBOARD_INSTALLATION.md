# Performance & Earnings Dashboard - Installation Guide

## Overview
The Performance & Earnings Dashboard provides comprehensive analytics for sellers including customer metrics, social media performance, AI-powered insights, and automation features.

## Installation Steps

### 1. Database Setup
Run the SQL script to create all necessary tables:

```sql
-- Execute this file in your MySQL database
source seller/dashboard-analytics-setup.sql;
```

Or import it via phpMyAdmin or your database management tool.

### 2. Files Created
The following files have been created:

#### Core Dashboard Files
- `seller/dashboard-analytics.php` - Main analytics dashboard
- `seller/dashboard-analytics-api.php` - AJAX API endpoint for metrics
- `seller/dashboard-ai-insights.php` - AI insights and recommendations
- `seller/dashboard-automation.php` - Automation rules management
- `seller/dashboard-api-integrations.php` - API integration management
- `seller/dashboard-marketing-costs.php` - Marketing cost tracking
- `seller/dashboard-social-media.php` - Social media metrics tracking
- `seller/dashboard-api-sync.php` - Background API sync script

#### Helper Files
- `seller/inc/analytics-functions.php` - Analytics calculation functions
- `seller/inc/cart-tracking.php` - Cart tracking helper functions
- `seller/cart-abandoned-track.php` - Abandoned cart tracking script

#### Database
- `seller/dashboard-analytics-setup.sql` - Database schema

### 3. Navigation
The Analytics Dashboard menu has been added to the seller navigation with the following submenu items:
- Analytics Dashboard
- AI Insights
- Automation Rules
- API Integrations
- Marketing Costs
- Social Media Metrics

### 4. Cron Jobs Setup
Set up the following cron jobs for automated features:

#### Abandoned Cart Tracking (Run hourly)
```
0 * * * * php /path/to/seller/cart-abandoned-track.php
```

#### API Data Sync (Run every hour)
```
0 * * * * php /path/to/seller/dashboard-api-sync.php
```

### 5. Cart Tracking Integration
See `seller/CART_TRACKING_INTEGRATION.md` for instructions on integrating cart tracking into your customer-facing cart system.

## Features Implemented

### Metrics Tracked
1. **Customer Acquisition Cost (CAC)** - Total marketing costs / New customers
2. **Conversion Rate** - Completed orders / Total visitors
3. **Customer Lifetime Value (CLV)** - Average order value × Purchase frequency × Customer lifespan
4. **Customer Churn Rate** - Lost customers / Total customers
5. **Abandoned Cart Rate** - Abandoned carts / Total carts created
6. **Order Completion Rate** - Completed orders / Started orders
7. **Customer Retention Rate** - Returning customers / Total customers
8. **Refund/Return Rate** - Refunds + Returns / Total orders
9. **CSAT Score** - Average customer satisfaction (1-5)
10. **NPS Score** - Net Promoter Score (% Promoters - % Detractors)

### AI Features
- Predictive analytics (sales forecasting, churn prediction)
- Automated recommendations (product suggestions, pricing optimization)
- Automated alerts (low metric thresholds, anomaly detection)
- Trend analysis (customer behavior patterns, seasonal trends)
- Customer segmentation (high-value, at-risk, new customers)

### Automation Features
- Custom threshold-based alerts
- Scheduled automated reports
- Auto-tagging of high-value customers
- Workflow automation triggers

### API Integrations
- Facebook Graph API
- Instagram Basic Display API
- Google Ads API
- Twitter API v2

### Time Period Options
- Quick filters: Last 7/30/90 days, This/Last month/quarter/year
- Custom date range picker
- Granularity: Daily, Weekly, Monthly, Quarterly, Yearly
- Period comparison mode

## Usage

### Accessing the Dashboard
1. Log in to the seller panel
2. Click on "Analytics Dashboard" in the sidebar
3. Select "Analytics Dashboard" from the submenu

### Adding Marketing Costs
1. Go to Analytics Dashboard > Marketing Costs
2. Click "Add Marketing Cost"
3. Fill in campaign details and save

### Adding Social Media Metrics
1. Go to Analytics Dashboard > Social Media Metrics
2. Click "Add Social Media Metric"
3. Enter platform data and save

### Setting Up API Integrations
1. Go to Analytics Dashboard > API Integrations
2. Click "Connect API Integration"
3. Enter API credentials for your platform
4. Data will sync automatically via cron job

### Creating Automation Rules
1. Go to Analytics Dashboard > Automation Rules
2. Click "Add New Automation Rule"
3. Set metric, condition, threshold, and action
4. Save and activate

### Generating AI Insights
1. Go to Analytics Dashboard > AI Insights
2. Click "Generate New Insights"
3. Review AI-generated recommendations and alerts

## Notes
- All metrics are calculated in real-time via AJAX
- Charts use Chart.js library (already included)
- Data is cached for performance
- Manual data entry is available for all metrics
- API integrations are optional but recommended for automated data sync

## Support
For issues or questions, refer to the individual feature documentation files or check the code comments in the respective files.

