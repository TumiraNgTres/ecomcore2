-- SQL Script for Seller Business Information and Terms Management
-- Execute this script in your MySQL database (ecommerceweb)
-- Date: 2026-01-23

-- ============================================================
-- PART 1: Add Business Information Fields to tbl_seller
-- ============================================================

-- Entity Information Fields
ALTER TABLE `tbl_seller`
ADD COLUMN `seller_type` ENUM('sole_proprietorship', 'corporation_partnership_cooperative', 'one_person_corporation') DEFAULT NULL AFTER `seller_status`,
ADD COLUMN `individual_registered_name` VARCHAR(500) DEFAULT NULL COMMENT 'For displaying as business name/trade name',
ADD COLUMN `first_name` VARCHAR(255) DEFAULT NULL,
ADD COLUMN `last_name` VARCHAR(255) DEFAULT NULL,
ADD COLUMN `suffix` VARCHAR(50) DEFAULT NULL,
ADD COLUMN `middle_name` VARCHAR(255) DEFAULT NULL,
ADD COLUMN `business_name_trade_name` VARCHAR(500) DEFAULT NULL,
ADD COLUMN `general_location` VARCHAR(255) DEFAULT NULL COMMENT 'City/Province dropdown selection',
ADD COLUMN `registered_address` TEXT DEFAULT NULL,
ADD COLUMN `zip_code` VARCHAR(20) DEFAULT NULL;

-- Business Documents
ALTER TABLE `tbl_seller`
ADD COLUMN `primary_business_document_type` VARCHAR(100) DEFAULT NULL COMMENT 'TIN Certificate, DTI Registration, etc.',
ADD COLUMN `primary_business_document` VARCHAR(500) DEFAULT NULL COMMENT 'File path',
ADD COLUMN `government_id_type` VARCHAR(100) DEFAULT NULL COMMENT 'e.g., National ID, Driver License, Passport',
ADD COLUMN `government_id_front` VARCHAR(500) DEFAULT NULL COMMENT 'File path',
ADD COLUMN `government_id_back` VARCHAR(500) DEFAULT NULL COMMENT 'File path';

-- Contact Information
ALTER TABLE `tbl_seller`
ADD COLUMN `business_email` VARCHAR(255) DEFAULT NULL,
ADD COLUMN `business_email_verified` TINYINT(1) DEFAULT 0,
ADD COLUMN `business_phone` VARCHAR(50) DEFAULT NULL,
ADD COLUMN `business_phone_verified` TINYINT(1) DEFAULT 0;

-- Tax Information (BIR Philippine Requirements)
ALTER TABLE `tbl_seller`
ADD COLUMN `taxpayer_identification_number` VARCHAR(50) DEFAULT NULL COMMENT 'TIN format: ###-###-###-###',
ADD COLUMN `value_added_tax_status` ENUM('vat_registered', 'non_vat_registered', 'vat_required') DEFAULT NULL,
ADD COLUMN `bir_certificate_registration` VARCHAR(500) DEFAULT NULL COMMENT 'BIR CoR file path',
ADD COLUMN `bir_certificate_verified` TINYINT(1) DEFAULT 0 COMMENT 'Admin verification flag',
ADD COLUMN `submit_sworn_declaration` ENUM('yes', 'no') DEFAULT NULL;

-- Contract Acceptance Tracking
ALTER TABLE `tbl_seller`
ADD COLUMN `terms_accepted` TINYINT(1) DEFAULT 0,
ADD COLUMN `terms_accepted_at` TIMESTAMP NULL DEFAULT NULL,
ADD COLUMN `terms_version` INT(11) DEFAULT NULL COMMENT 'References tbl_seller_terms.terms_id',
ADD COLUMN `business_info_complete` TINYINT(1) DEFAULT 0 COMMENT 'Flag indicating all required business info is provided';

-- Add indexes for better query performance
ALTER TABLE `tbl_seller`
ADD INDEX `idx_business_info_complete` (`business_info_complete`),
ADD INDEX `idx_bir_certificate_verified` (`bir_certificate_verified`),
ADD INDEX `idx_terms_version` (`terms_version`);

-- ============================================================
-- PART 2: Create tbl_seller_terms for Admin-Managed Terms
-- ============================================================

CREATE TABLE IF NOT EXISTS `tbl_seller_terms` (
  `terms_id` INT(11) NOT NULL AUTO_INCREMENT,
  `version_number` VARCHAR(50) NOT NULL COMMENT 'e.g., 1.0, 1.1, 2.0',
  `title` VARCHAR(500) NOT NULL DEFAULT 'Seller Terms and Conditions',
  `content` LONGTEXT NOT NULL COMMENT 'HTML content from rich text editor',
  `is_published` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Only one version can be published at a time',
  `created_by` INT(11) DEFAULT NULL COMMENT 'Admin user ID who created this version',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `published_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`terms_id`),
  UNIQUE KEY `version_number` (`version_number`),
  INDEX `idx_is_published` (`is_published`),
  INDEX `idx_created_by` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- PART 3: Insert Default Terms Template (Version 1.0)
-- ============================================================

INSERT INTO `tbl_seller_terms` (`version_number`, `title`, `content`, `is_published`, `published_at`) VALUES
('1.0', 'Seller Terms and Conditions', 
'<h2>Contract and Terms</h2>
<p>By creating an account and listing products, you agree to the following Terms of Service, which constitute a binding contract between you and our platform.</p>

<h3>1. Binding Contract</h3>
<p>By creating a seller account and listing products, you acknowledge that you have read, understood, and agree to be bound by these Terms of Service. This agreement is legally binding and enforceable.</p>

<h3>2. Nature of Contract</h3>
<p><strong>Intermediary Platform:</strong> This platform acts as an intermediary marketplace connecting Buyers and Sellers. The contract for sale is directly between the Buyer and the Seller. The platform is not a party to the product sale transaction.</p>
<p>The platform provides the infrastructure, tools, and services to facilitate transactions but does not take ownership of products or assume liability for seller-buyer agreements.</p>

<h3>3. Commission & Fees</h3>
<p><strong>Registration:</strong> Registration as a seller is FREE.</p>
<p><strong>Transaction Fees:</strong> The platform charges the following fees depending on your seller type:</p>
<ul>
    <li><strong>Marketplace Sellers:</strong> Commission fees, service fees, and transaction fees apply per sale.</li>
    <li><strong>Mall Sellers:</strong> Different fee structure applies based on seller tier and agreement.</li>
</ul>
<p>All applicable fees will be clearly displayed before you confirm a transaction. Fees are automatically deducted from your seller earnings.</p>

<h3>4. Compliance</h3>
<p><strong>Tax Compliance:</strong> You must comply with all Bureau of Internal Revenue (BIR) tax regulations applicable to your business type. This includes:</p>
<ul>
    <li>Providing accurate Taxpayer Identification Number (TIN)</li>
    <li>Uploading valid BIR Certificate of Registration (CoR)</li>
    <li>Maintaining proper tax documentation</li>
    <li>Reporting income as required by law</li>
</ul>
<p><strong>Product Compliance:</strong> You must comply with all prohibited and restricted item policies. Selling prohibited items may result in immediate account termination and legal action.</p>
<p><strong>Business Licenses:</strong> You are responsible for obtaining and maintaining all necessary business licenses, permits, and registrations required by local, state, and national authorities.</p>

<h3>5. Account Termination</h3>
<p>Violations of these terms may result in account suspension or termination, including but not limited to:</p>
<ul>
    <li><strong>Fraudulent Activity:</strong> Misrepresentation of products, fake reviews, price manipulation</li>
    <li><strong>Prohibited Items:</strong> Listing or selling prohibited or restricted items</li>
    <li><strong>Non-Compliance:</strong> Failure to maintain required business documentation or tax compliance</li>
    <li><strong>Customer Complaints:</strong> Repeated violations of customer service standards</li>
    <li><strong>Payment Issues:</strong> Chargebacks, refund abuse, or payment fraud</li>
</ul>
<p>The platform reserves the right to suspend or terminate accounts at its discretion to protect the marketplace integrity.</p>

<h3>6. Seller Responsibilities</h3>
<ul>
    <li>Provide accurate product descriptions, images, and pricing</li>
    <li>Fulfill orders promptly and professionally</li>
    <li>Maintain adequate inventory levels</li>
    <li>Respond to customer inquiries within 24-48 hours</li>
    <li>Process returns and refunds according to stated policies</li>
    <li>Maintain business information accuracy and update as needed</li>
</ul>

<h3>7. Intellectual Property</h3>
<p>You represent and warrant that you have the right to sell all products listed and that your listings do not infringe on any intellectual property rights of third parties.</p>

<h3>8. Privacy and Data Protection</h3>
<p>Your use of the platform is subject to our Privacy Policy. You agree to handle customer data responsibly and in compliance with applicable data protection laws.</p>

<h3>9. Dispute Resolution</h3>
<p>Any disputes arising from these terms or your use of the platform shall be resolved through:</p>
<ol>
    <li>Good faith negotiation between parties</li>
    <li>Mediation if negotiation fails</li>
    <li>Arbitration or legal proceedings as a last resort</li>
</ol>

<h3>10. Modifications to Terms</h3>
<p>The platform reserves the right to modify these terms at any time. Sellers will be notified of significant changes and continued use of the platform constitutes acceptance of modified terms.</p>

<hr>
<p><em>Last Updated: January 23, 2026</em></p>
<p><em>Version: 1.0</em></p>',
1, 
NOW());

-- ============================================================
-- PART 4: Create Upload Directories (Manual Step)
-- ============================================================

-- NOTE: The following directories need to be created manually with proper permissions:
-- /assets/uploads/seller_documents/
-- /assets/uploads/seller_documents/bir_certificates/
-- /assets/uploads/seller_documents/government_ids/
-- /assets/uploads/seller_documents/business_docs/

-- Ensure that these directories have write permissions (chmod 755 or 777)
-- and are secured with .htaccess to prevent direct execution of uploaded files

-- ============================================================
-- PART 5: Update Existing Sellers (Optional Migration)
-- ============================================================

-- Set business_info_complete to 0 for all existing sellers
-- They will be prompted to complete their business information on next login
UPDATE `tbl_seller` 
SET `business_info_complete` = 0 
WHERE `business_info_complete` IS NULL OR `business_info_complete` = 0;

-- ============================================================
-- End of SQL Script
-- ============================================================

-- Verification Queries:
-- Check if columns were added successfully:
-- DESCRIBE tbl_seller;

-- Check if tbl_seller_terms was created:
-- SELECT * FROM tbl_seller_terms;

-- Count sellers needing business info:
-- SELECT COUNT(*) FROM tbl_seller WHERE business_info_complete = 0;
