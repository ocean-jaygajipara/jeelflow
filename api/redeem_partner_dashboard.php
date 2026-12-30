<?php

/**
 * API: Partner Dashboard
 * 
 * Returns partner dashboard data including:
 * - collected_points (total earned)
 * - current_year_points
 * - total_redeem_points
 * - available_points
 * - expired_points
 */

include('../root/config.php');
include('apifunctions.php');
include(SITE_URL . '/helpers/redeem_point_helper.php');

$response = array();
$response['statusCode'] = '400';
$response['message'] = 'Something went wrong';
$response['data'] = (object)array();

try {
    extract($_REQUEST);
    $company_id = trim($_REQUEST['company_id']);

    // Required fields
    if (empty($company_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Company id is required';
        $response['data'] = (object)array();
        goto gotoExit;
    }

    if (empty($login_user_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Login user id is required';
        $response['data'] = (object)array();
        goto gotoExit;
    }

    $userId = $login_user_id;

    // Get user details
    $userQuery = "SELECT * FROM redeem_user 
                 WHERE company_id = '" . $company_id . "' 
                 AND id = '" . $userId . "' 
                 AND is_deleted = 'No' 
                 LIMIT 1";
    $userData = $ai_db->aiGetQuery($userQuery);

    if (empty($userData)) {
        $response['statusCode'] = '400';
        $response['message'] = 'User not found';
        $response['data'] = (object)array();
        goto gotoExit;
    }

    $user = $userData[0];

    // Calculate point summary
    $pointSummary = calculatePointSummary($ai_db, $company_id, $userId);

    // Calculate collected_points (total earned from gift requests)
    $collectedPointsQuery = "SELECT COALESCE(SUM(CAST(product_point AS DECIMAL(10,2))), 0) AS total_points 
                            FROM redeem_user_request_for_gift 
                            WHERE request_user_id = '" . $userId . "' 
                            AND company_id = '" . $company_id . "' 
                            AND is_deleted = 'No'";
    $collectedResult = $ai_db->aiGetQueryObj($collectedPointsQuery);
    $collectedPoints = isset($collectedResult[0]->total_points) ? (float)$collectedResult[0]->total_points : 0;

    // Calculate current_year_points (collected points in current year)
    $currentYearPointsQuery = $collectedPointsQuery . " AND YEAR(created_at) = YEAR(CURDATE())";
    $currentYearResult = $ai_db->aiGetQueryObj($currentYearPointsQuery);
    $currentYearPoints = isset($currentYearResult[0]->total_points) ? (float)$currentYearResult[0]->total_points : 0;

    // Calculate total_redeem_points (points used for approved gifts)
    $totalRedeemPointsQuery = "SELECT COALESCE(SUM(CAST(points_deducted AS DECIMAL(10,2))), 0) AS total_points 
                              FROM partner_redeem_history 
                              WHERE partner_id = '" . $userId . "' 
                              AND company_id = '" . $company_id . "' 
                              AND status = 'completed' 
                              AND is_deleted = 'No'";
    $redeemResult = $ai_db->aiGetQueryObj($totalRedeemPointsQuery);
    $totalRedeemPoints = isset($redeemResult[0]->total_points) ? (float)$redeemResult[0]->total_points : 0;

    // Get available and expired points from point summary
    $availablePoints = $pointSummary['available_points'];
    $expiredPoints = $pointSummary['expired_points'];

    // Get recent transactions
    $recentTransactionsQuery = "SELECT * FROM redeem_point_transactions 
                               WHERE (from_user_id = '" . $userId . "' OR redeem_user_id = '" . $userId . "')
                               AND company_id = '" . $company_id . "' 
                               AND is_deleted = 'No' 
                               ORDER BY created_at DESC 
                               LIMIT 10";
    $recentTransactions = $ai_db->aiGetQuery($recentTransactionsQuery);

    // Format transactions
    $formattedTransactions = [];
    foreach ($recentTransactions as $transaction) {
        $formattedTransactions[] = [
            'id' => $transaction['id'],
            'transaction_type' => $transaction['transaction_type'],
            'points' => (float)$transaction['points'],
            'expire_at' => $transaction['expire_at'],
            'remarks' => $transaction['remarks'],
            'created_at' => $transaction['created_at']
        ];
    }

    // Get pending gift requests
    $pendingRequestsQuery = "SELECT r.*, g.product_name, g.product_image 
                            FROM redeem_user_request_for_gift r
                            LEFT JOIN redeem_gift_product_master g ON r.redeem_product_id = g.id
                            WHERE r.request_user_id = '" . $userId . "' 
                            AND r.company_id = '" . $company_id . "' 
                            AND r.status = 'pending' 
                            AND r.is_deleted = 'No' 
                            ORDER BY r.created_at DESC";
    $pendingRequests = $ai_db->aiGetQuery($pendingRequestsQuery);

    $response['statusCode'] = '200';
    $response['message'] = 'Dashboard data retrieved successfully';
    $response['data'] = [
        'user_id' => $userId,
        'user_name' => $user['name'],
        'mobile_no' => $user['mobile_no'],
        'collected_points' => (string)$collectedPoints,
        'current_year_points' => (string)$currentYearPoints,
        'total_redeem_points' => (string)$totalRedeemPoints,
        'available_points' => (string)$availablePoints,
        'expired_points' => (string)$expiredPoints,
        'total_points' => (string)$pointSummary['total_points'],
        'used_points' => (string)$pointSummary['used_points'],
        'current_point' => (string)$pointSummary['current_point'],
        'recent_transactions' => $formattedTransactions,
        'pending_gift_requests' => $pendingRequests
    ];
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
    $response['data'] = (object)array();
}

gotoExit:
if (!isset($response['data'])) {
    $response['data'] = (object)array();
}
setHttpStatusCodeFromResponse($response);
header("Content-Type:application/json");
echo json_encode($response);
exit;
