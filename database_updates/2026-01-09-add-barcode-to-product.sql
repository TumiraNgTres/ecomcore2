ALTER TABLE tbl_product
ADD p_barcode VARCHAR(255) NULL,
ADD INDEX `idx_barcode` (`p_barcode`);
