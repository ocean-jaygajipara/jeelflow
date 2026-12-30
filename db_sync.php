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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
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

