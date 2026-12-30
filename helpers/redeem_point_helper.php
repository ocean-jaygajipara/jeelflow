<?php

/**
 * Redeem Point Helper Functions
 * 
 * This file contains helper functions for point calculations, FIFO logic, and point management.
 * All functions work with the existing AI_Db database abstraction layer.
 */

/**
 * Calculate available points for a user (excluding expired points)
 * 
 * @param object $ai_db Database object
 * @param int $company_id Company ID
 * @param int $user_id User ID
 * @return float Available points (non-expired)
 */
function calculateAvailablePoints($ai_db, $company_id, $user_id)
{
    // Get user's current point balance
    $userQuery = "SELECT current_point FROM redeem_user 
                WHERE company_id = '" . $company_id . "' 
                AND id = '" . $user_id . "' 
                AND is_deleted = 'No' 
                LIMIT 1";
    $userData = $ai_db->aiGetQuery($userQuery);

    if (empty($userData) || !isset($userData[0]['current_point'])) {
        return 0;
    }

    $currentPoint = (float)$userData[0]['current_point'];

    // Calculate expired points (points received that have expired)
    $expiredPointsQuery = "SELECT COALESCE(SUM(points), 0) as expired_points 
                        FROM redeem_point_transactions 
                        WHERE company_id = '" . $company_id . "' 
                        AND redeem_user_id = '" . $user_id . "' 
                        AND transaction_type = 'credit' 
                        AND expire_at IS NOT NULL 
                        AND expire_at <= NOW() 
                        AND is_deleted = 'No'";

    $expiredResult = $ai_db->aiGetQueryObj($expiredPointsQuery);
    $expiredPoints = isset($expiredResult[0]->expired_points) ? (float)$expiredResult[0]->expired_points : 0;

    // Available points = current points - expired points
    $availablePoints = $currentPoint - $expiredPoints;

    // Ensure non-negative
    return max(0, $availablePoints);
}

/**
 * Calculate total points, used points, expired points for a user
 * 
 * @param object $ai_db Database object
 * @param int $company_id Company ID
 * @param int $user_id User ID
 * @return array Array with total_points, used_points, available_points, expired_points
 */
function calculatePointSummary($ai_db, $company_id, $user_id)
{
    // Get user's current point balance
    $userQuery = "SELECT current_point FROM redeem_user 
                WHERE company_id = '" . $company_id . "' 
                AND id = '" . $user_id . "' 
                AND is_deleted = 'No' 
                LIMIT 1";
    $userData = $ai_db->aiGetQuery($userQuery);

    $currentPoint = 0;
    if (!empty($userData) && isset($userData[0]['current_point'])) {
        $currentPoint = (float)$userData[0]['current_point'];
    }

    // Total points earned (all credit transactions)
    $totalPointsQuery = "SELECT COALESCE(SUM(points), 0) as total_points 
                        FROM redeem_point_transactions 
                        WHERE company_id = '" . $company_id . "' 
                        AND redeem_user_id = '" . $user_id . "' 
                        AND transaction_type = 'credit' 
                        AND is_deleted = 'No'";
    $totalResult = $ai_db->aiGetQueryObj($totalPointsQuery);
    $totalPoints = isset($totalResult[0]->total_points) ? (float)$totalResult[0]->total_points : 0;

    // Used points (all debit transactions)
    $usedPointsQuery = "SELECT COALESCE(SUM(points), 0) as used_points 
                    FROM redeem_point_transactions 
                    WHERE company_id = '" . $company_id . "' 
                    AND (from_user_id = '" . $user_id . "' OR redeem_user_id = '" . $user_id . "')
                    AND transaction_type = 'debit' 
                    AND is_deleted = 'No'";
    $usedResult = $ai_db->aiGetQueryObj($usedPointsQuery);
    $usedPoints = isset($usedResult[0]->used_points) ? (float)$usedResult[0]->used_points : 0;

    // Expired points (credit transactions that have expired)
    $expiredPointsQuery = "SELECT COALESCE(SUM(points), 0) as expired_points 
                        FROM redeem_point_transactions 
                        WHERE company_id = '" . $company_id . "' 
                        AND redeem_user_id = '" . $user_id . "' 
                        AND transaction_type = 'credit' 
                        AND expire_at IS NOT NULL 
                        AND expire_at <= NOW() 
                        AND is_deleted = 'No'";
    $expiredResult = $ai_db->aiGetQueryObj($expiredPointsQuery);
    $expiredPoints = isset($expiredResult[0]->expired_points) ? (float)$expiredResult[0]->expired_points : 0;

    // Available points = current points - expired points
    $availablePoints = max(0, $currentPoint - $expiredPoints);

    return [
        'total_points' => $totalPoints,
        'used_points' => $usedPoints,
        'available_points' => $availablePoints,
        'expired_points' => $expiredPoints,
        'current_point' => $currentPoint
    ];
}

/**
 * Deduct points using FIFO (First In First Out) logic
 * Deducts oldest expiring points first
 * 
 * @param object $ai_db Database object
 * @param int $company_id Company ID
 * @param int $user_id User ID
 * @param float $amount Points to deduct
 * @param string $transactionType Type of transaction (e.g., 'gift_redeem')
 * @param string $remarks Remarks for the transaction
 * @return array Result array with success status and transaction IDs
 */
function deductPointsFIFO($ai_db, $company_id, $user_id, $amount, $transactionType = 'debit', $remarks = '', $useTransaction = true, $isSuperAdmin = false)
{
    global $ai_conn;

    $redeem_user_id = isset($_REQUEST['redeem_user_id']) ? $_REQUEST['redeem_user_id'] : 0;
    // If redeem_user_id exists, get the user's role and set $redeemUserRoleId
    $redeemUserRoleId = null;
    if (!empty($redeem_user_id)) {
        $userRoleQuery = "SELECT redeem_role_id FROM redeem_user
                        WHERE company_id = '" . $company_id . "'
                        AND id = '" . $redeem_user_id . "'
                        AND is_deleted = 'No'
                        LIMIT 1";
        $userRoleData = $ai_db->aiGetQuery($userRoleQuery);
        if (!empty($userRoleData)) {
            $redeemUserRoleId = $userRoleData[0]['redeem_role_id'];
        }
    }
    // Start transaction only if requested
    if ($useTransaction) {
        mysqli_begin_transaction($ai_conn);
    }

    try {
        // For Super-Admin, bypass available points check and deduction
        if ($isSuperAdmin) {
            // Get user's role from team_person -> company_roles
            $userQuery = "SELECT tp.role_id, cr.parent_id 
                        FROM team_person tp
                        LEFT JOIN company_role cr ON tp.role_id = cr.id
                        WHERE tp.company_id = '" . $company_id . "' 
                        AND tp.id = '" . $user_id . "' 
                        AND tp.status = 'Active'
                        AND tp.is_deleted = 'No' 
                        LIMIT 1";
            $userData = $ai_db->aiGetQuery($userQuery);
            $userRoleId = isset($userData[0]['role_id']) ? $userData[0]['role_id'] : null;
            $parentId = isset($userData[0]['parent_id']) ? $userData[0]['parent_id'] : null;
            
            // Verify it's Super-Admin (parent_id = 0)
            if ($parentId == 0 || $parentId === '0' || $parentId === null) {
                // Super-Admin: Skip deduction, just return success
                if ($useTransaction) {
                    mysqli_commit($ai_conn);
                }
                return [
                    'success' => true,
                    'message' => 'Points deducted successfully (Super-Admin bypass)',
                    'amount_deducted' => $amount,
                    'transaction_ids' => [],
                    'deduction_details' => [],
                    'new_balance' => 0, // Super-Admin doesn't have balance
                    'is_super_admin' => true
                ];
            }
        }

        // Get available points (only for non-Super-Admin)
        $availablePoints = calculateAvailablePoints($ai_db, $company_id, $user_id);
        
        if ($availablePoints < $amount) {
            if ($useTransaction) {
                mysqli_rollback($ai_conn);
            }
            return [
                'success' => false,
                'message' => 'Insufficient available points. Available: ' . $availablePoints . ', Required: ' . $amount,
                'available_points' => $availablePoints,
                'transaction_ids' => []
            ];
        }

        // Get user's role from redeem_user
        $userQuery = "SELECT redeem_role_id FROM redeem_user 
                    WHERE company_id = '" . $company_id . "' 
                    AND id = '" . $user_id . "' 
                    AND is_deleted = 'No' 
                    LIMIT 1";
        $userData = $ai_db->aiGetQuery($userQuery);
        $userRoleId = isset($userData[0]['redeem_role_id']) ? $userData[0]['redeem_role_id'] : null;

        // Get credit transactions ordered by expire_at (FIFO - oldest expiring first)
        // If expire_at is NULL, treat as never expiring (use last)
        $creditTransactionsQuery = "SELECT id, points, expire_at 
                                FROM redeem_point_transactions 
                                WHERE company_id = '" . $company_id . "' 
                                AND redeem_user_id = '" . $user_id . "' 
                                AND transaction_type = 'credit' 
                                AND is_deleted = 'No' 
                                ORDER BY 
                                    CASE WHEN expire_at IS NULL THEN 1 ELSE 0 END,
                                    expire_at ASC,
                                    created_at ASC";

        $creditTransactions = $ai_db->aiGetQueryObj($creditTransactionsQuery);

        $remainingAmount = $amount;
        $transactionIds = [];
        $deductionDetails = [];

        // Deduct from oldest expiring points first
        foreach ($creditTransactions as $transaction) {
            if ($remainingAmount <= 0) {
                break;
            }

            // aiGetQueryObj returns stdClass objects, so use object property access only
            $transactionId = isset($transaction->id) ? $transaction->id : null;
            $transactionPoints = isset($transaction->points) ? (float)$transaction->points : 0;
            $expireAt = isset($transaction->expire_at) ? $transaction->expire_at : null;

            // Skip if this transaction is expired (shouldn't happen if available points calculation is correct)
            if ($expireAt && strtotime($expireAt) <= time()) {
                continue;
            }

            $deductFromThis = min($remainingAmount, $transactionPoints);

            // Create debit transaction
            $debitRemarks = $remarks . " (Deducted from transaction ID: $transactionId, Expires: " . ($expireAt ? $expireAt : 'Never') . ")";

            $debitQuery = "INSERT INTO redeem_point_transactions SET 
                        company_id = '" . $company_id . "',
                        transaction_type = 'debit',
                        from_user_id = '" . $user_id . "',
                        from_user_role_id = '" . $userRoleId . "',
                        redeem_user_id = '" . $redeem_user_id . "',
                        redeem_user_role_id = '" . $redeemUserRoleId . "',
                        points = '" . $deductFromThis . "',
                        remarks = '" . addslashes($debitRemarks) . "',
                        status = 'completed',
                        created_at = '" . date('Y-m-d H:i:s') . "',
                        is_deleted = 'No'";

            $ai_db->aiQuery($debitQuery);
            $debitTransactionId = mysqli_insert_id($ai_conn);

            $transactionIds[] = $debitTransactionId;
            $deductionDetails[] = [
                'transaction_id' => $transactionId,
                'deducted' => $deductFromThis,
                'expire_at' => $expireAt
            ];

            $remainingAmount -= $deductFromThis;
        }

        if ($remainingAmount > 0) {
            if ($useTransaction) {
                mysqli_rollback($ai_conn);
            }
            return [
                'success' => false,
                'message' => 'Could not deduct all points. Remaining: ' . $remainingAmount,
                'transaction_ids' => []
            ];
        }

        // Update user's current_point
        $userCurrentPointQuery = "SELECT current_point FROM redeem_user 
                                WHERE company_id = '" . $company_id . "' 
                                AND id = '" . $user_id . "' 
                                AND is_deleted = 'No' 
                                LIMIT 1";
        $userCurrentData = $ai_db->aiGetQuery($userCurrentPointQuery);
        $currentPoint = isset($userCurrentData[0]['current_point']) ? (float)$userCurrentData[0]['current_point'] : 0;
        $newPoint = max(0, $currentPoint - $amount);

        $updateUserQuery = "UPDATE redeem_user SET 
                        current_point = '" . $newPoint . "',
                        updated_at = '" . date('Y-m-d H:i:s') . "'
                        WHERE company_id = '" . $company_id . "' 
                        AND id = '" . $user_id . "' 
                        AND is_deleted = 'No'";
        $ai_db->aiQuery($updateUserQuery);

        // Commit transaction only if we started it
        if ($useTransaction) {
            mysqli_commit($ai_conn);
        }

        return [
            'success' => true,
            'message' => 'Points deducted successfully',
            'amount_deducted' => $amount,
            'transaction_ids' => $transactionIds,
            'deduction_details' => $deductionDetails,
            'new_balance' => $newPoint
        ];
    } catch (Exception $e) {
        if ($useTransaction) {
            mysqli_rollback($ai_conn);
        }
        return [
            'success' => false,
            'message' => 'Error deducting points: ' . $e->getMessage(),
            'transaction_ids' => []
        ];
    }
}

/**
 * Send FCM notification to receiver when points are shared.
 * Mobile app should use payload.type + payload.screen to open the appropriate screen.
 *
 * @param object $ai_db Database object
 * @param int $company_id Company ID
 * @param int $to_user_id Receiver user ID
 * @param float $points Points received
 * @param int $from_user_id Sender user ID (0 for Super-Admin)
 * @param bool $isSuperAdmin Whether sender is Super-Admin
 * @param string $fromUserRoleName Sender role name
 * @param int|null $transaction_id Credit transaction ID (optional, for deep link)
 */
function sendRedeemPointsReceivedNotification($ai_db, $company_id, $to_user_id, $points, $from_user_id, $isSuperAdmin, $fromUserRoleName = '', $transaction_id = null)
{
    global $ai_core;

    if (!isset($ai_core) || !method_exists($ai_core, 'sendPushNotificationSecure')) {
        return [
            'attempted' => false,
            'sent' => false,
            'reason' => 'push_method_missing'
        ];
    }
    if (!defined('FCM_V1_JSON_PATH') || !defined('FCM_PROJECT_ID') || !FCM_V1_JSON_PATH || !FCM_PROJECT_ID) {
        return [
            'attempted' => false,
            'sent' => false,
            'reason' => 'fcm_v1_config_missing'
        ];
    }

    $tokenQuery = "SELECT ru.device_token, rr.name AS role_name
                   FROM redeem_user ru
                   LEFT JOIN redeem_roles rr ON ru.redeem_role_id = rr.id AND rr.company_id = ru.company_id AND rr.is_deleted = 'No'
                   WHERE ru.company_id = '" . $company_id . "' AND ru.id = '" . $to_user_id . "' AND ru.is_deleted = 'No' AND ru.device_token IS NOT NULL AND ru.device_token != '' LIMIT 1";
    $tokenResult = $ai_db->aiGetQuery($tokenQuery);

    if (empty($tokenResult) || empty($tokenResult[0]['device_token'])) {
        return [
            'attempted' => false,
            'sent' => false,
            'reason' => 'receiver_device_token_missing'
        ];
    }

    $tokens = [$tokenResult[0]['device_token']];
    $receiverRoleType = (isset($tokenResult[0]['role_name']) && $tokenResult[0]['role_name'] !== null && $tokenResult[0]['role_name'] !== '') ? trim((string)$tokenResult[0]['role_name']) : '';

    $fromUserName = 'Admin';
    if (!$isSuperAdmin && $from_user_id > 0) {
        $fromUserQuery = "SELECT name FROM redeem_user WHERE company_id = '" . $company_id . "' AND id = '" . $from_user_id . "' AND is_deleted = 'No' LIMIT 1";
        $fromUserResult = $ai_db->aiGetQuery($fromUserQuery);
        if (!empty($fromUserResult) && !empty($fromUserResult[0]['name'])) {
            $fromUserName = $fromUserResult[0]['name'];
        }
    }

    // FCM data payload: all values string; if not found use "" (empty string). role_type = receiver's role from redeem_roles.
    $payload = [
        'message' => (string)('You have received ' . $points . ' points from ' . $fromUserName . '.'),
        'type' => 'points_received',
        'screen' => 'points_ledger',
        'points' => (string)$points,
        'from_user_id' => (string)$from_user_id,
        'to_user_id' => (string)$to_user_id,
        'company_id' => (string)$company_id,
        'role_type' => (string)($receiverRoleType !== '' ? $receiverRoleType : ''),
    ];
    if ($transaction_id !== null && $transaction_id > 0) {
        $payload['transaction_id'] = (string)$transaction_id;
    } else {
        $payload['transaction_id'] = '';
    }
    $title = 'Points Received';

    $sendResult = $ai_core->sendPushNotificationSecure($tokens, $payload, $title);
    $sent = false;

    if (is_array($sendResult) && isset($sendResult['success'])) {
        $sent = (bool)$sendResult['success'];
    } else if (is_string($sendResult) && $sendResult !== '') {
        $decoded = json_decode($sendResult, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            if (isset($decoded['failure'])) {
                $sent = ((int)$decoded['failure'] === 0);
            } else if (isset($decoded['success'])) {
                $sent = ((int)$decoded['success'] > 0);
            }
        }
    }

    return [
        'attempted' => true,
        'sent' => $sent,
        'reason' => $sent ? 'sent' : 'fcm_error',
        'result' => $sendResult
    ];
}

/**
 * Send FCM notification when a gift request status changes (approve / reject / dispatch).
 * Used for notifying the requesting user about their gift request.
 *
 * @param object $ai_db Database object
 * @param int $company_id Company ID
 * @param int $request_id Gift request ID (redeem_user_request_for_gift.id)
 * @param string $status New status: approved, rejected, dispatch, etc.
 * @return array Result with attempted/sent flags
 */
function sendRedeemGiftStatusNotification($ai_db, $company_id, $request_id, $status)
{
    global $ai_core;

    if (!isset($ai_core) || !method_exists($ai_core, 'sendPushNotificationSecure')) {
        return [
            'attempted' => false,
            'sent' => false,
            'reason' => 'push_method_missing'
        ];
    }
    if (!defined('FCM_V1_JSON_PATH') || !defined('FCM_PROJECT_ID') || !FCM_V1_JSON_PATH || !FCM_PROJECT_ID) {
        return [
            'attempted' => false,
            'sent' => false,
            'reason' => 'fcm_v1_config_missing'
        ];
    }

    // Load gift request + user + product details (receiver role from redeem_roles for role_type)
    $reqQuery = "SELECT r.*, 
                        ru.id AS user_id, 
                        ru.name AS user_name, 
                        ru.device_token, 
                        ru.redeem_role_id,
                        rr.name AS role_name,
                        g.product_name, 
                        g.min_product_point 
                 FROM redeem_user_request_for_gift r
                 LEFT JOIN redeem_user ru 
                    ON r.request_user_id = ru.id 
                   AND ru.company_id = r.company_id
                 LEFT JOIN redeem_roles rr ON ru.redeem_role_id = rr.id AND rr.company_id = ru.company_id AND rr.is_deleted = 'No'
                 LEFT JOIN redeem_gift_product_master g
                    ON r.redeem_product_id = g.id
                   AND g.company_id = r.company_id
                 WHERE r.company_id = '" . $company_id . "'
                   AND r.id = '" . $request_id . "'
                   AND r.is_deleted = 'No'
                 LIMIT 1";

    $reqData = $ai_db->aiGetQuery($reqQuery);
    if (empty($reqData)) {
        return [
            'attempted' => false,
            'sent' => false,
            'reason' => 'request_not_found'
        ];
    }

    $row = $reqData[0];
    if (empty($row['device_token'])) {
        return [
            'attempted' => false,
            'sent' => false,
            'reason' => 'receiver_device_token_missing'
        ];
    }

    $tokens = [$row['device_token']];

    $userName = !empty($row['user_name']) ? $row['user_name'] : 'User';
    $productName = !empty($row['product_name']) ? $row['product_name'] : 'Gift';
    $productPoint = isset($row['min_product_point']) && $row['min_product_point'] !== null
        ? (float)$row['min_product_point']
        : (isset($row['product_point']) ? (float)$row['product_point'] : 0);

    $statusLower = strtolower($status);
    if ($statusLower === 'approved') {
        $message = 'Your gift request for ' . $productName . ' has been approved.';
    } elseif ($statusLower === 'rejected') {
        $message = 'Your gift request for ' . $productName . ' has been rejected.';
    } elseif ($statusLower === 'dispatch' || $statusLower === 'dispatched') {
        $message = 'Your gift ' . $productName . ' has been dispatched.';
    } else {
        $message = 'Your gift request status has been updated to ' . ucfirst($statusLower) . '.';
    }

    $receiverRoleType = (isset($row['role_name']) && $row['role_name'] !== null && $row['role_name'] !== '') ? trim((string)$row['role_name']) : '';
    $payload = [
        'message' => (string)$message,
        'type' => 'gift_status',
        'screen' => 'gift_request_detail',
        'status' => (string)$statusLower,
        'request_id' => (string)$request_id,
        'user_id' => isset($row['user_id']) && $row['user_id'] !== null && $row['user_id'] !== '' ? (string)$row['user_id'] : '',
        'company_id' => (string)$company_id,
        'product_name' => $productName !== null && $productName !== '' ? (string)$productName : '',
        'product_point' => $productPoint !== null && $productPoint !== '' ? (string)$productPoint : '',
        'role_type' => (string)($receiverRoleType !== '' ? $receiverRoleType : ''),
    ];

    $title = 'Gift Status';

    $sendResult = $ai_core->sendPushNotificationSecure($tokens, $payload, $title);
    $sent = false;

    if (is_array($sendResult) && isset($sendResult['success'])) {
        $sent = (bool)$sendResult['success'];
    } else if (is_string($sendResult) && $sendResult !== '') {
        $decoded = json_decode($sendResult, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            if (isset($decoded['failure'])) {
                $sent = ((int)$decoded['failure'] === 0);
            } else if (isset($decoded['success'])) {
                $sent = ((int)$decoded['success'] > 0);
            }
        }
    }

    return [
        'attempted' => true,
        'sent' => $sent,
        'reason' => $sent ? 'sent' : 'fcm_error',
        'result' => $sendResult
    ];
}

/**
 * Send FCM notification when a Partner user is verified / rejected.
 * Only intended for Partner role users.
 *
 * @param object $ai_db Database object
 * @param int $company_id Company ID
 * @param int $user_id Redeem user ID (must be Partner role)
 * @param string $verificationStatus 'Active', 'verify-rejected', etc.
 * @return array Result with attempted/sent flags
 */
function sendPartnerVerificationNotification($ai_db, $company_id, $user_id, $verificationStatus)
{
    global $ai_core;

    if (!isset($ai_core) || !method_exists($ai_core, 'sendPushNotificationSecure')) {
        return [
            'attempted' => false,
            'sent' => false,
            'reason' => 'push_method_missing'
        ];
    }
    if (!defined('FCM_V1_JSON_PATH') || !defined('FCM_PROJECT_ID') || !FCM_V1_JSON_PATH || !FCM_PROJECT_ID) {
        return [
            'attempted' => false,
            'sent' => false,
            'reason' => 'fcm_v1_config_missing'
        ];
    }

    // Ensure user is Partner role and get token
    $userQuery = "SELECT ru.id, ru.name, ru.device_token, rr.name AS role_name
                  FROM redeem_user ru
                  LEFT JOIN redeem_roles rr ON ru.redeem_role_id = rr.id AND rr.company_id = ru.company_id
                  WHERE ru.company_id = '" . $company_id . "'
                    AND ru.id = '" . $user_id . "'
                    AND ru.is_deleted = 'No'
                  LIMIT 1";
    $userData = $ai_db->aiGetQuery($userQuery);
    if (empty($userData)) {
        return [
            'attempted' => false,
            'sent' => false,
            'reason' => 'user_not_found'
        ];
    }

    $user = $userData[0];
    $roleName = isset($user['role_name']) ? strtolower(trim($user['role_name'])) : '';
    if ($roleName !== 'partner') {
        // Do not send notification for non-partner roles
        return [
            'attempted' => false,
            'sent' => false,
            'reason' => 'not_partner_role'
        ];
    }

    if (empty($user['device_token'])) {
        return [
            'attempted' => false,
            'sent' => false,
            'reason' => 'receiver_device_token_missing'
        ];
    }

    $tokens = [$user['device_token']];

    $statusLower = strtolower($verificationStatus);
    if ($statusLower === 'active' || $statusLower === 'verified') {
        $message = 'Your Partner account has been verified and activated.';
        $statusForPayload = 'verified';
    } elseif ($statusLower === 'verify-rejected' || $statusLower === 'rejected') {
        $message = 'Your Partner verification has been rejected. Please contact support or update your documents.';
        $statusForPayload = 'rejected';
    } else {
        $message = 'Your Partner verification status has been updated.';
        $statusForPayload = $statusLower;
    }

    $roleTypeDisplay = (isset($user['role_name']) && $user['role_name'] !== null && $user['role_name'] !== '') ? trim((string)$user['role_name']) : '';
    $payload = [
        'message' => (string)$message,
        'type' => 'partner_verification',
        'screen' => 'partner_verification_status',
        'status' => (string)$statusForPayload,
        'user_id' => (string)$user_id,
        'company_id' => (string)$company_id,
        'role_type' => (string)($roleTypeDisplay !== '' ? $roleTypeDisplay : ''),
    ];

    $title = 'Partner Verification';

    $sendResult = $ai_core->sendPushNotificationSecure($tokens, $payload, $title);
    $sent = false;

    if (is_array($sendResult) && isset($sendResult['success'])) {
        $sent = (bool)$sendResult['success'];
    } else if (is_string($sendResult) && $sendResult !== '') {
        $decoded = json_decode($sendResult, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            if (isset($decoded['failure'])) {
                $sent = ((int)$decoded['failure'] === 0);
            } else if (isset($decoded['success'])) {
                $sent = ((int)$decoded['success'] > 0);
            }
        }
    }

    return [
        'attempted' => true,
        'sent' => $sent,
        'reason' => $sent ? 'sent' : 'fcm_error',
        'result' => $sendResult
    ];
}

/**
 * Share points from one user to another
 * 
 * @param object $ai_db Database object
 * @param int $company_id Company ID
 * @param int $from_user_id User ID who shares points
 * @param int $to_user_id User ID who receives points
 * @param float $points Points to share
 * @param string $remarks Remarks for the transaction
 * @param string $request_from 'web' or 'app'
 * @param bool $isSuperAdmin Whether the from user is Super-Admin
 * @param string $expire_date_type Type of expiration: 'auto', 'manual', 'end_of_day'
 * @param string $manual_expire_at Manual expire date (for 'manual' or 'end_of_day' types)
 * @return array Result array with success status
 */
function sharePoints($ai_db, $company_id, $from_user_id, $to_user_id, $points, $remarks = '', $request_from = 'app', $isSuperAdmin = false, $expire_date_type = 'auto', $manual_expire_at = null)
{
    global $ai_conn;
    $isWebRequest = ($request_from == "web");
    $webUserType = null;
    if($isWebRequest){
        $webUserType = isset($_REQUEST['web_user_type']) ? $_REQUEST['web_user_type'] : 'Super-Admin';
    }

    // Start transaction
    mysqli_begin_transaction($ai_conn);

    try {
        // Validate points
        if ($points <= 0) {
            mysqli_rollback($ai_conn);
            return [
                'success' => false,
                'message' => 'Points must be greater than 0'
            ];
        }

        $fromUserData = null;
        if(!in_array($webUserType, ['Super-Admin', 'TEAM'])){
            // $isSuperAdmin = true;
            // Get from user details
            $fromUserQuery = "SELECT id, redeem_role_id, current_point FROM redeem_user 
                            WHERE company_id = '" . $company_id . "' 
                            AND id = '" . $from_user_id . "' 
                            AND is_deleted = 'No' 
                            LIMIT 1";
            // echo "<br><br>redeem_point_helper.php L-364 ==> " . $fromUserQuery . "</br></br>"; exit;
            $fromUserData = $ai_db->aiGetQuery($fromUserQuery);
        }

        $fromUserRoleId = null;
        $fromUserCurrentPoint = 0;
        $fromUserRoleName = '';

        if (empty($fromUserData)) {
            // Check if it's a web request (Super-Admin from team_person)
            if ($isWebRequest) {
                $fromUserQuery = "SELECT tp.id, tp.role_id AS redeem_role_id, tp.team_person_type_name AS name, cr.parent_id, cr.name AS role_name
                                FROM team_person tp
                                LEFT JOIN company_role cr ON tp.role_id = cr.id
                                WHERE tp.company_id = '" . $company_id . "' 
                                AND tp.id = '" . $from_user_id . "' 
                                AND tp.status = 'Active'
                                AND tp.is_deleted = 'No' 
                                LIMIT 1";
                $fromUserData = $ai_db->aiGetQuery($fromUserQuery);
                
                if (!empty($fromUserData)) {
                    $fromUserRoleId = $fromUserData[0]['redeem_role_id'];
                    $parentId = isset($fromUserData[0]['parent_id']) ? $fromUserData[0]['parent_id'] : null;
                    
                    // Check if parent_id is 0 (Super-Admin)
                    if ($parentId == 0 || $parentId === '0' || $parentId === null) {
                        $fromUserRoleName = 'Super-Admin';
                        $isSuperAdmin = true;
                        $fromUserCurrentPoint = 0; // Super-Admin doesn't have points in redeem_user
                    } else {
                        $fromUserRoleName = isset($fromUserData[0]['role_name']) ? $fromUserData[0]['role_name'] : '';
                    }
                }
            }
            
            if (empty($fromUserData)) {
                mysqli_rollback($ai_conn);
                return [
                    'success' => false,
                    'message' => 'From user not found'
                ];
            }
        } else {
            $fromUserRoleId = $fromUserData[0]['redeem_role_id'];
            $fromUserCurrentPoint = isset($fromUserData[0]['current_point']) ? (float)$fromUserData[0]['current_point'] : 0;

            // Check if from user can share points (check redeem_roles)
            $fromUserRoleQuery = "SELECT name FROM redeem_roles 
                                WHERE company_id = '" . $company_id . "' 
                                AND id = '" . $fromUserRoleId . "' 
                                AND is_deleted = 'No' 
                                LIMIT 1";
            $fromUserRoleData = $ai_db->aiGetQuery($fromUserRoleQuery);
            
            if (!empty($fromUserRoleData)) {
                $fromUserRoleName = $fromUserRoleData[0]['name'];
            } else {
                mysqli_rollback($ai_conn);
                return [
                    'success' => false,
                    'message' => 'From user role not found'
                ];
            }
        }

        $shareableRoles = ["Super-Admin", "Distributor", "Distributers", "Dealer", "Retailer"];

        if (!in_array($fromUserRoleName, $shareableRoles)) {
            mysqli_rollback($ai_conn);
            return [
                'success' => false,
                'message' => 'You do not have permission to share points. Only ' . implode(', ', $shareableRoles) . ' can share points.'
            ];
        }

        // Check available points (excluding expired) - Skip for Super-Admin
        if (!$isSuperAdmin) {
            $availablePoints = calculateAvailablePoints($ai_db, $company_id, $from_user_id);
            
            if ($availablePoints < $points) {
                mysqli_rollback($ai_conn);
                return [
                    'success' => false,
                    'message' => 'Insufficient available points. Available: ' . $availablePoints . ', Required: ' . $points,
                    'available_points' => $availablePoints
                ];
            }
        }

        // Get to user details
        $toUserQuery = "SELECT id, redeem_role_id, current_point FROM redeem_user 
                    WHERE company_id = '" . $company_id . "' 
                    AND id = '" . $to_user_id . "' 
                    AND is_deleted = 'No' 
                    LIMIT 1";
        $toUserData = $ai_db->aiGetQuery($toUserQuery);

        if (empty($toUserData)) {
            mysqli_rollback($ai_conn);
            return [
                'success' => false,
                'message' => 'To user not found'
            ];
        }

        $toUserRoleId = $toUserData[0]['redeem_role_id'];
        $toUserCurrentPoint = (float)$toUserData[0]['current_point'];

        // Get to user role to determine expiry
        $toUserRoleQuery = "SELECT name FROM redeem_roles 
                        WHERE company_id = '" . $company_id . "' 
                        AND id = '" . $toUserRoleId . "' 
                        AND is_deleted = 'No' 
                        LIMIT 1";
        $toUserRoleData = $ai_db->aiGetQuery($toUserRoleQuery);
        $toUserRoleName = !empty($toUserRoleData) ? $toUserRoleData[0]['name'] : '';
        $toUserRoleName = strtolower($toUserRoleName);

        // Calculate expiry date based on type
        $expireAt = null;
        $expireDateType = !empty($expire_date_type) ? $expire_date_type : 'auto';
        
        if ($expireDateType == 'manual' && !empty($manual_expire_at)) {
            // Manual date provided - use as is
            $expireAt = date('Y-m-d H:i:s', strtotime($manual_expire_at));
        } else if ($expireDateType == 'end_of_day' && !empty($manual_expire_at)) {
            // End of selected day (23:59:59)
            $expireAt = date('Y-m-d 23:59:59', strtotime($manual_expire_at));
        } else {
            // Auto calculation (existing logic based on role settings)
            $chainRoles = ['distributor', 'distributers', 'dealer', 'retailer'];

            if (in_array($toUserRoleName, $chainRoles)) {
                $expireDay = RedeemSetting::getValue($ai_db, $company_id, 'chain_point_expire_day', 0);
                if ($expireDay > 0) {
                    $expireAt = date('Y-m-d H:i:s', strtotime('+' . $expireDay . ' days'));
                }
            } else if ($toUserRoleName == 'partner') {
                $expireDay = RedeemSetting::getValue($ai_db, $company_id, 'partner_point_expire_day', 0);
                if ($expireDay > 0) {
                    $expireAt = date('Y-m-d H:i:s', strtotime('+' . $expireDay . ' days'));
                }
            }
        }

        // Deduct points from from_user using FIFO (don't start new transaction, we're already in one)
        $deductResult = deductPointsFIFO($ai_db, $company_id, $from_user_id, $points, 'debit', 'Points shared to user ID: ' . $to_user_id, false, $isSuperAdmin);

        if (!$deductResult['success']) {
            mysqli_rollback($ai_conn);
            return $deductResult;
        }

        // Add points to to_user (credit transaction)
        $newToUserPoint = $toUserCurrentPoint + $points;

        // For Super-Admin, set from_user_id and from_user_role_id to NULL
        $fromUserIdValue = $isSuperAdmin ? "0" : "'" . $from_user_id . "'";
        $fromUserRoleIdValue = $isSuperAdmin ? "NULL" : ($fromUserRoleId ? "'" . $fromUserRoleId . "'" : "NULL");
        // $createdByIdValue = $isSuperAdmin ? "NULL" : "'" . $from_user_id . "'";
        $createdByIdValue = "'" . $from_user_id . "'";

        $creditQuery = "INSERT INTO redeem_point_transactions SET company_id = '" . $company_id . "', transaction_type = 'credit', request_from = '" . $request_from . "', from_user_id = " . $fromUserIdValue . ", from_user_role_id = " . $fromUserRoleIdValue . ", redeem_user_id = '" . $to_user_id . "', redeem_user_role_id = '" . $toUserRoleId . "', points = '" . $points . "', expire_at = " . ($expireAt ? "'" . $expireAt . "'" : "NULL") . ", expire_date_type = '" . addslashes($expireDateType) . "', remarks = '" . addslashes($remarks) . "', status = 'completed', created_at = '" . date('Y-m-d H:i:s') . "', created_by_id = " . $createdByIdValue . ", is_deleted = 'No'";
        // echo "<br><br>redeem_point_helper.php L-595 ==> " . $creditQuery . "</br></br>"; exit;

        $ai_db->aiQuery($creditQuery);
        $creditTransactionId = $ai_db->aiLastInsert();

        // Update to_user current_point
        $updateToUserQuery = "UPDATE redeem_user SET 
                            current_point = '" . $newToUserPoint . "',
                            updated_at = '" . date('Y-m-d H:i:s') . "'
                            WHERE company_id = '" . $company_id . "' 
                            AND id = '" . $to_user_id . "' 
                            AND is_deleted = 'No'";
        $ai_db->aiQuery($updateToUserQuery);

        // Commit transaction
        mysqli_commit($ai_conn);

        // Send FCM notification to receiver (after successful share)
        $notificationResult = sendRedeemPointsReceivedNotification($ai_db, $company_id, $to_user_id, $points, $from_user_id, $isSuperAdmin, $fromUserRoleName, $creditTransactionId);

        return [
            'success' => true,
            'message' => 'Points shared successfully',
            'from_user_new_balance' => $deductResult['new_balance'],
            'to_user_new_balance' => $newToUserPoint,
            'expire_at' => $expireAt,
            'expire_date_type' => $expireDateType,
            'notification' => $notificationResult
        ];
    } catch (Exception $e) {
        mysqli_rollback($ai_conn);
        // Add log entry for exception using logMessage from constants.php
        if (function_exists('logMessage')) {
            logMessage("[sharePoints] EXCEPTION: " . $e->getMessage() . " | Stack Trace: " . $e->getTraceAsString(), 'redeem_point_helper');
        }
        return [
            'success' => false,
            'message' => 'Error sharing points: ' . $e->getMessage()
        ];
    }
}

/**
 * Expire old points (update expired points status)
 * This should be called by cron job
 * 
 * @param object $ai_db Database object
 * @param int $company_id Company ID (optional, if null processes all companies)
 * @return array Result array with processed counts
 */
function expireOldPoints($ai_db, $company_id = null)
{
    $currentDateTime = date('Y-m-d H:i:s');
    $companyFilter = $company_id ? "AND company_id = '" . $company_id . "'" : "";

    // Find expired credit transactions that haven't been marked
    $expiredQuery = "SELECT id, company_id, redeem_user_id, points 
                    FROM redeem_point_transactions 
                    WHERE expire_at IS NOT NULL 
                    AND expire_at <= '" . $currentDateTime . "'
                    AND transaction_type = 'credit' 
                    AND is_deleted = 'No' 
                    " . $companyFilter . "
                    AND (remarks IS NULL OR remarks NOT LIKE '%Expired and deducted%')
                    ORDER BY company_id, redeem_user_id, expire_at ASC";

    $expiredTransactions = $ai_db->aiGetQueryObj($expiredQuery);

    $processedCount = 0;
    $pointsDeducted = 0;

    // Group by user and process
    $usersToUpdate = [];

    foreach ($expiredTransactions as $transaction) {
        // aiGetQueryObj returns stdClass objects, so use object property access only
        $companyId = isset($transaction->company_id) ? $transaction->company_id : null;
        $userId = isset($transaction->redeem_user_id) ? $transaction->redeem_user_id : null;
        $points = isset($transaction->points) ? (float)$transaction->points : 0;
        $transactionId = isset($transaction->id) ? $transaction->id : null;

        if (!$companyId || !$userId || !$transactionId) {
            continue;
        }

        $key = $companyId . '_' . $userId;

        if (!isset($usersToUpdate[$key])) {
            $usersToUpdate[$key] = [
                'company_id' => $companyId,
                'user_id' => $userId,
                'total_points' => 0,
                'transaction_ids' => []
            ];
        }

        $usersToUpdate[$key]['total_points'] += $points;
        $usersToUpdate[$key]['transaction_ids'][] = $transactionId;
    }

    // Update each user's balance
    foreach ($usersToUpdate as $userData) {
        $userQuery = "SELECT current_point FROM redeem_user 
                     WHERE company_id = '" . $userData['company_id'] . "' 
                     AND id = '" . $userData['user_id'] . "' 
                     AND is_deleted = 'No' 
                     LIMIT 1";
        $userResult = $ai_db->aiGetQuery($userQuery);

        if (!empty($userResult)) {
            $currentPoint = (float)$userResult[0]['current_point'];
            $newPoint = max(0, $currentPoint - $userData['total_points']);

            $updateQuery = "UPDATE redeem_user SET 
                           current_point = '" . $newPoint . "',
                           updated_at = '" . date('Y-m-d H:i:s') . "'
                           WHERE company_id = '" . $userData['company_id'] . "' 
                           AND id = '" . $userData['user_id'] . "' 
                           AND is_deleted = 'No'";
            $ai_db->aiQuery($updateQuery);

            // Mark transactions as expired
            $transactionIdsStr = implode(',', $userData['transaction_ids']);
            $markExpiredQuery = "UPDATE redeem_point_transactions 
                               SET remarks = CONCAT(IFNULL(remarks, ''), ' | Expired and deducted on " . date('Y-m-d H:i:s') . "')
                               WHERE id IN (" . $transactionIdsStr . ") 
                               AND is_deleted = 'No'";
            $ai_db->aiQuery($markExpiredQuery);

            $processedCount++;
            $pointsDeducted += $userData['total_points'];
        }
    }

    return [
        'success' => true,
        'users_processed' => $processedCount,
        'points_deducted' => $pointsDeducted,
        'transactions_processed' => count($expiredTransactions)
    ];
}

/**
 * Helper class for RedeemSetting
 */
class RedeemSetting
{
    /**
     * Get setting value
     */
    public static function getValue($ai_db, $company_id, $key, $default = null)
    {
        $query = "SELECT _value FROM redeem_settings 
                WHERE company_id = '" . $company_id . "' 
                AND _key = '" . addslashes($key) . "' 
                AND is_deleted = 'No' 
                LIMIT 1";
        $result = $ai_db->aiGetQuery($query);

        if (!empty($result) && isset($result[0]['_value'])) {
            return $result[0]['_value'];
        }

        return $default;
    }
}
