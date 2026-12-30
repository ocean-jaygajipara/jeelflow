<?php
include('root/config.php');

header('Content-Type: application/json');

$queries = [
    'redeem_feedback_review' => "CREATE TABLE IF NOT EXISTS `redeem_feedback_review` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `company_id` int(11) NOT NULL,
      `product_id` int(11) NOT NULL,
      `redeem_user_id` int(11) DEFAULT NULL,
      `review` text NOT NULL,
      `attachment` varchar(255) DEFAULT NULL,
      `status` enum('Active','Deactive') NOT NULL DEFAULT 'Active',
      `is_deleted` enum('Yes','No') NOT NULL DEFAULT 'No',
      `created_at` datetime NOT NULL DEFAULT current_timestamp(),
      `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
      PRIMARY KEY (`id`),
      KEY `idx_company_product` (`company_id`, `product_id`),
      KEY `idx_company_user` (`company_id`, `redeem_user_id`),
      KEY `idx_is_deleted` (`is_deleted`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",
    'sub_menu_feedback_review' => "INSERT IGNORE INTO `sub_menu` (`id`, `main_menu_id`, `name`, `link`, `order_by_display`, `status`, `created_at`, `updated_at`) VALUES ('91', '13', 'Feedback Review', 'redeem_feedback_review', '7', 'Active', current_timestamp(), current_timestamp())",
    'permission_feedback_review' => "INSERT INTO `company_role_permission` (`company_id`, `company_role_id`, `main_menu_id`, `sub_menu_id`, `view_flag`, `delete_flag`, `all_data_flag`)
    SELECT p.company_id, p.company_role_id, 13, 91, 1, MAX(p.delete_flag), 1
    FROM `company_role_permission` p
    INNER JOIN `company_role` r ON r.id = p.company_role_id AND r.company_id = p.company_id
    WHERE p.main_menu_id = 13 AND p.sub_menu_id = 87 AND p.view_flag = 1 AND p.is_deleted = 'No'
      AND (r.parent_id = 0 OR r.parent_id IS NULL) AND r.is_deleted = 'No'
      AND NOT EXISTS (SELECT 1 FROM `company_role_permission` x WHERE x.company_id = p.company_id AND x.company_role_id = p.company_role_id AND x.main_menu_id = 13 AND x.sub_menu_id = 91)
    GROUP BY p.company_id, p.company_role_id"
];

$results = [];

try {
    foreach ($queries as $tableName => $sql) {
        $ai_db->aiQuery($sql);
        $results[$tableName] = 'synced';
    }

    echo json_encode([
        'status' => 'success',
        'message' => 'Database sync completed successfully.',
        'tables' => $results
    ], JSON_PRETTY_PRINT);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ], JSON_PRETTY_PRINT);
}

