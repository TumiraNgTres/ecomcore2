# Database Update Instructions

This document provides instructions for updating the database schema for new features.

## 2026-01-11: PayMongo Secret

A recent change requires an update to the database schema. Please execute the following SQL query on your database to add the `paymongo_secret` column to the `tbl_settings` table.

```sql
ALTER TABLE tbl_settings ADD paymongo_secret VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL;
```

You can also find this query in the file `database_updates/2026-01-11-add-paymongo-secret.sql`.


## 2026-01-09: Product Barcode

A recent change requires an update to the database schema. Please execute the following SQL query on your database to add the `p_barcode` column to the `tbl_product` table.

```sql
ALTER TABLE tbl_product
ADD p_barcode VARCHAR(255) NULL,
ADD INDEX `idx_barcode` (`p_barcode`);
```

You can also find this query in the file `database_updates/2026-01-09-add-barcode-to-product.sql`.
