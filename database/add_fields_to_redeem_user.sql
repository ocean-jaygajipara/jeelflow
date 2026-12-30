-- ============================================
-- Add fields to redeem_user table for point tracking
-- ============================================

-- Add total_points, used_points, available_points, expired_points if they don't exist
ALTER TABLE `redeem_user` 
ADD COLUMN IF NOT EXISTS `total_points` decimal(10,2) NOT NULL DEFAULT 0.00 AFTER `current_point`,
ADD COLUMN IF NOT EXISTS `used_points` decimal(10,2) NOT NULL DEFAULT 0.00 AFTER `total_points`,
ADD COLUMN IF NOT EXISTS `available_points` decimal(10,2) NOT NULL DEFAULT 0.00 AFTER `used_points`,
ADD COLUMN IF NOT EXISTS `expired_points` decimal(10,2) NOT NULL DEFAULT 0.00 AFTER `available_points`;

-- Note: These fields are calculated dynamically, but can be cached for performance
-- The helper functions calculate these values on-the-fly from transactions

