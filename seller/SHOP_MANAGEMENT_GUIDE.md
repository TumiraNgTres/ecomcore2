# Shop Management Feature - User Guide

## Overview
The Shop Management feature allows sellers to create and manage their online shop profile, including branding, contact information, business hours, policies, and social media links.

## Features

### 1. Shop Profile
- **Shop Name**: Your store's display name
- **Shop Slug**: URL-friendly identifier (e.g., `my-awesome-shop`)
- **Description**: Brief description of your shop
- **Status**: Open/Closed toggle

### 2. Branding
- **Shop Logo**: Upload your shop logo (Recommended: 200x200px)
- **Shop Banner**: Upload a banner image (Recommended: 1200x300px)

### 3. Contact Information
- **Address**: Street address
- **City**: City name
- **State/Province**: State or province
- **ZIP/Postal Code**: Postal code
- **Country**: Country name
- **Phone**: Contact phone number
- **Email**: Contact email address
- **Website**: Your website URL

### 4. Social Media Links
- **Facebook**: Your Facebook page URL
- **Twitter**: Your Twitter profile URL
- **Instagram**: Your Instagram profile URL
- **YouTube**: Your YouTube channel URL

### 5. Business Hours
Configure your operating hours for each day of the week:
- Check "Open" if you operate on that day
- Set opening and closing times
- Times are in 24-hour format

### 6. Shop Policies
- **Return Policy**: Your product return policy (Rich text editor)
- **Shipping Policy**: Your shipping terms and conditions (Rich text editor)

### 7. SEO Settings
- **Meta Title**: Page title for search engines
- **Meta Description**: Page description for search engines
- **Meta Keywords**: Keywords for search engines (comma-separated)

## Getting Started

### Step 1: Create Your Shop
1. Login to the Seller Panel
2. Click on **Shop Management** in the left sidebar
3. Fill in the required fields (Shop Name and Shop Slug)
4. Click **Save Shop Information**

### Step 2: Upload Branding
1. Go to **Shop Management**
2. Scroll to **Shop Images** section
3. Upload your logo and banner
4. Click **Save Shop Information**

### Step 3: Set Business Hours
1. Go to **Shop Management**
2. Scroll to **Business Hours** section
3. For each day:
   - Check "Open" if you operate
   - Set opening and closing times
4. Click **Save Shop Information**

### Step 4: Configure Policies
1. Go to **Shop Management**
2. Scroll to **Shop Policies** section
3. Use the rich text editor to write your policies
4. Click **Save Shop Information**

## Shop URL Structure
Your shop will be accessible at:
```
http://localhost/ecomcore2/shop/your-shop-slug
```

Replace `your-shop-slug` with the slug you configured.

## Tips & Best Practices

### Shop Name
- Keep it short and memorable
- Use your brand name
- Avoid special characters

### Shop Slug
- Use lowercase letters
- Use hyphens instead of spaces
- Keep it simple (e.g., `johns-electronics`)
- Must be unique across all shops

### Logo Guidelines
- Recommended size: 200x200 pixels
- Square format works best
- Use PNG for transparency
- File formats: JPG, PNG, GIF

### Banner Guidelines
- Recommended size: 1200x300 pixels
- Wide format
- High-quality image
- File formats: JPG, PNG, GIF

### Business Hours
- Set realistic hours
- Update during holidays
- Consider different time zones if applicable

### Policies
- Be clear and concise
- Cover all important points
- Update regularly
- Comply with local laws

### SEO Settings
- Use descriptive meta titles
- Write compelling meta descriptions
- Include relevant keywords
- Avoid keyword stuffing

## Viewing Your Shop

### Dashboard View
- Your shop info is displayed on the dashboard
- Shows shop name, status, and logo
- Quick links to edit or view full details

### Full Shop View
To see your shop as customers will see it:
1. Click **Shop Management** in sidebar
2. Then click the **View** button on the dashboard shop box
3. Or go to `shop-view.php` directly

## Managing Shop Status

### Open Status
- Customers can see and purchase products
- Shop appears in search results
- All features are active

### Closed Status
- Shop is temporarily unavailable
- Customers see "Closed" message
- Products remain in database but may not be purchasable

To change status:
1. Go to **Shop Management**
2. Find **Shop Status** under Basic Information
3. Select **Open** or **Closed**
4. Click **Save Shop Information**

## Database Information

### Table: tbl_shop
Stores all shop information including:
- Basic info (name, slug, description, status)
- Images (logo, banner)
- Contact details (address, phone, email)
- Social media links
- Business hours (JSON format)
- Policies
- SEO settings
- Timestamps (created_at, updated_at)

### Relationships
- Each shop is linked to a seller via `seller_id`
- One seller can have one shop
- Shop slug must be unique across all shops

## Troubleshooting

### Can't Save Shop Information
**Problem**: Form submission doesn't work
**Solutions**:
1. Check that Shop Name is filled
2. Check that Shop Slug is filled
3. Ensure Shop Slug is unique
4. Check for error messages

### Images Not Uploading
**Problem**: Logo/banner doesn't upload
**Solutions**:
1. Check file format (JPG, PNG, GIF only)
2. Ensure file size is reasonable
3. Check folder permissions on `assets/uploads/`
4. Try a different image

### Shop Slug Already Exists
**Problem**: Error says slug is taken
**Solutions**:
1. Choose a different slug
2. Make it more specific
3. Add numbers or location (e.g., `johns-shop-manila`)

### Business Hours Not Displaying
**Problem**: Hours don't show correctly
**Solutions**:
1. Ensure you checked "Open" for that day
2. Set both opening and closing times
3. Use valid time format (HH:MM)

## Updating Your Shop

To update any shop information:
1. Go to **Shop Management**
2. Modify the fields you want to change
3. Click **Save Shop Information**
4. You'll see a success message
5. Changes are immediate

## Deleting Shop Images

### To Remove Logo
1. Go to **Shop Management**
2. The current logo is shown
3. Upload a new image to replace it
4. Old logo is automatically deleted

### To Remove Banner
1. Go to **Shop Management**
2. The current banner is shown
3. Upload a new image to replace it
4. Old banner is automatically deleted

## SEO Best Practices

### Meta Title
- Length: 50-60 characters
- Include your shop name
- Include primary keyword
- Example: "John's Electronics - Quality Gadgets & Accessories"

### Meta Description
- Length: 150-160 characters
- Summarize what you offer
- Include call-to-action
- Example: "Shop the latest electronics and gadgets at John's Electronics. Free shipping on orders over $50. Browse our catalog today!"

### Meta Keywords
- 5-10 relevant keywords
- Separate with commas
- Focus on your niche
- Example: "electronics, gadgets, smartphones, laptops, accessories"

## Integration with Products

Your shop information is linked to all your products:
- Products display your shop name
- Customers can view your shop profile
- Shop policies apply to all products
- Shop status affects product visibility

## Mobile Responsiveness

The shop management interface is fully responsive:
- Works on desktop, tablet, and mobile
- All features accessible on mobile
- Images display properly on all devices
- Forms are touch-friendly

## Security

### Shop Data Protection
- Only you can edit your shop
- Shop information is validated
- SQL injection prevention
- File upload validation

### Privacy
- Shop email is optional
- Contact info is publicly visible if added
- Consider using business email
- Don't share sensitive information

## Support

If you need help with shop management:
1. Check this guide first
2. Review error messages
3. Contact system administrator
4. Check database setup

## Version History

**Version 1.0** - Initial Release
- Basic shop profile
- Branding (logo, banner)
- Contact information
- Social media links
- Business hours
- Policies
- SEO settings

---

**Last Updated**: 2024  
**Feature**: Shop Management  
**System**: ECommerceCore2 Seller Panel
