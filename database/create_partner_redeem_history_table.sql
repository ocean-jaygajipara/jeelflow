-- ============================================
-- Table: partner_redeem_history
-- Description: Stores approved gift redemption history for partners
-- ============================================

CREATE TABLE IF NOT EXISTS `partner_redeem_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `partner_id` int(11) NOT NULL COMMENT 'redeem_user_id (Partner)',
  `gift_request_id` int(11) NOT NULL COMMENT 'redeem_user_request_for_gift.id',
  `gift_product_id` int(11) NOT NULL,
  `points_deducted` decimal(10,2) NOT NULL DEFAULT 0.00,
  `points_balance_before` decimal(10,2) NOT NULL DEFAULT 0.00,
  `points_balance_after` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('completed','cancelled') NOT NULL DEFAULT 'completed',
  `remarks` text DEFAULT NULL,
  `approved_by_id` int(11) DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `is_deleted` enum('Yes','No') NOT NULL DEFAULT 'No',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_company_partner` (`company_id`,`partner_id`,`is_deleted`),
  KEY `idx_gift_request` (`gift_request_id`),
  KEY `idx_approved_by` (`approved_by_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

