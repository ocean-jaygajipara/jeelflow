-- =====================================================
-- Redeem Module Database Updates
-- Execute these SQL statements to add new features
-- =====================================================

-- Phase 1: Add expire_date_type to redeem_point_transactions
-- This allows manual expire date selection when sharing points
ALTER TABLE redeem_point_transactions 
ADD COLUMN expire_date_type ENUM('auto', 'manual', 'end_of_day') DEFAULT 'auto' AFTER expire_at;

-- Phase 2: Add verification fields to redeem_user_request_for_gift
-- This enables end-user verification workflow before gift approval
ALTER TABLE redeem_user_request_for_gift 
ADD COLUMN verification_status ENUM('pending', 'verified', 'rejected') DEFAULT 'pending' AFTER status,
ADD COLUMN verified_by_id INT NULL AFTER verification_status,
ADD COLUMN verified_at DATETIME NULL AFTER verified_by_id,
ADD COLUMN verification_remarks TEXT NULL AFTER verified_at;

-- Phase 3: Add verification fields to redeem_user (for Partner verification)
-- This enables Partner user verification in admin panel
ALTER TABLE redeem_user 
ADD COLUMN verified_by_id INT NULL AFTER status,
ADD COLUMN verified_at DATETIME NULL AFTER verified_by_id,
ADD COLUMN verification_remarks TEXT NULL AFTER verified_at;

-- Add indexes for better performance
CREATE INDEX idx_verification_status ON redeem_user_request_for_gift(verification_status, company_id);
CREATE INDEX idx_expire_date_type ON redeem_point_transactions(expire_date_type, expire_at);
CREATE INDEX idx_verified_by ON redeem_user(verified_by_id, company_id);

-- =====================================================
-- Verification: Check if columns already exist before running
-- =====================================================
-- If you get "Duplicate column name" errors, the columns already exist
-- You can safely ignore those errors or comment out those ALTER TABLE statements

