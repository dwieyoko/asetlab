-- ========================================================
-- AsetLab Platform - Migration v3: Multi-Screenshot Product Gallery
-- ========================================================

SET NAMES utf8mb4;

SET @col_exists = (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'products'
    AND COLUMN_NAME = 'gallery_images'
);

SET @sql_stmt = IF(
  @col_exists = 0,
  'ALTER TABLE `products` ADD COLUMN `gallery_images` JSON NULL AFTER `image`',
  'SELECT 1'
);

PREPARE stmt FROM @sql_stmt;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;
