-- Add cancellation_reason and delivery_status columns to tbl_payment
ALTER TABLE `tbl_payment`
    ADD COLUMN `cancellation_reason` TEXT NULL AFTER `payment_status`,
    ADD COLUMN `delivery_status` VARCHAR(50) NOT NULL DEFAULT 'Pending' AFTER `shipping_status`;

-- Optional: track when delivery was confirmed
ALTER TABLE `tbl_payment`
    ADD COLUMN `delivery_confirmed_at` DATETIME NULL AFTER `delivery_status`;

-- Ensure existing cancelled orders have a default reason
UPDATE `tbl_payment`
SET `cancellation_reason` = COALESCE(`cancellation_reason`, 'Cancelled by administrator')
WHERE `payment_status` = 'Cancelled' AND `cancellation_reason` IS NULL;


