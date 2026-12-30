<?php
/**
 * API: Approve/Reject Gift Request
 * 
 * Super-admin can approve or reject gift requests from partners.
 * On approval: Points are deducted using FIFO logic and entry is added to partner_redeem_history.
 * On rejection: No deduction, just status update.
 */

include('../root/config.php');
include('apifunctions.php');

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
    
    if (empty($request_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Request id is required';
        $response['data'] = (object)array();
        goto gotoExit;
    }
    
    if (empty($action) || !in_array($action, ['approve', 'reject'])) {
        $response['statusCode'] = '400';
        $response['message'] = 'Action must be either "approve" or "reject"';
        $response['data'] = (object)array();
        goto gotoExit;
    }
    
    // Get gift request
    $giftRequestQuery = "SELECT * FROM redeem_user_request_for_gift 
                        WHERE company_id = '" . $company_id . "' 
                        AND id = '" . $request_id . "' 
                        AND is_deleted = 'No' 
                        LIMIT 1";
    $giftRequestData = $ai_db->aiGetQuery($giftRequestQuery);
    
    if (empty($giftRequestData)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Gift request not found';
        $response['data'] = (object)array();
        goto gotoExit;
    }
    
    $giftRequest = $giftRequestData[0];
    $currentStatus = isset($giftRequest['status']) ? $giftRequest['status'] : '';
    
    // Check if request is already processed
    if ($currentStatus != 'pending') {
        $response['statusCode'] = '400';
        $response['message'] = 'This request has already been processed. Current status: ' . $currentStatus;
        $response['data'] = (object)array();
        goto gotoExit;
    }
    
    // Check verification status before approval
    if ($action == 'approve') {
        $verificationStatus = isset($giftRequest['verification_status']) ? $giftRequest['verification_status'] : 'pending';
        if ($verificationStatus != 'verified') {
            $response['statusCode'] = '400';
            $response['message'] = 'User must be verified before approving gift request. Current verification status: ' . $verificationStatus . '. Please verify the user first.';
            $response['data'] = (object)array();
            goto gotoExit;
        }
    }
    
    $requestUserId = $giftRequest['request_user_id'];
    $giftProductId = $giftRequest['redeem_product_id'];
    $productPoint = (float)$giftRequest['product_point'];
    $adminRemarks = isset($admin_remarks) ? trim($admin_remarks) : '';
    
    // Get admin user ID (from session or request)
    $adminUserId = isset($_SESSION['aid']) ? $_SESSION['aid'] : (isset($admin_user_id) ? $admin_user_id : null);
    
    if ($action == 'approve') {
        // Check available points before approval
        $availablePoints = calculateAvailablePoints($ai_db, $company_id, $requestUserId);
        
        if ($availablePoints < $productPoint) {
            $response['statusCode'] = '400';
            $response['message'] = 'Partner does not have enough available points. Available: ' . $availablePoints . ', Required: ' . $productPoint;
            $response['data'] = (object)array();
            goto gotoExit;
        }
        
        // Get user's current balance before deduction
        $userQuery = "SELECT current_point FROM redeem_user 
                     WHERE company_id = '" . $company_id . "' 
                     AND id = '" . $requestUserId . "' 
                     AND is_deleted = 'No' 
                     LIMIT 1";
        $userData = $ai_db->aiGetQuery($userQuery);
        $pointsBalanceBefore = isset($userData[0]['current_point']) ? (float)$userData[0]['current_point'] : 0;
        
        // Deduct points using FIFO
        $deductResult = deductPointsFIFO($ai_db, $company_id, $requestUserId, $productPoint, 'debit', 'Gift redemption approved. Gift Request ID: ' . $request_id . '. Product ID: ' . $giftProductId);
        
        if (!$deductResult['success']) {
            $response['statusCode'] = '400';
            $response['message'] = 'Failed to deduct points: ' . $deductResult['message'];
            $response['data'] = (object)array();
            goto gotoExit;
        }
        
        $pointsBalanceAfter = $deductResult['new_balance'];
        
        // Update gift request status
        $updateRequestQuery = "UPDATE redeem_user_request_for_gift SET 
                              status = 'approved',
                              approved_by_id = " . ($adminUserId ? "'" . $adminUserId . "'" : "NULL") . ",
                              approved_at = '" . date('Y-m-d H:i:s') . "',
                              admin_remarks = '" . addslashes($adminRemarks) . "',
                              updated_at = '" . date('Y-m-d H:i:s') . "'
                              WHERE id = '" . $request_id . "' 
                              AND company_id = '" . $company_id . "' 
                              AND is_deleted = 'No'";
        $ai_db->aiQuery($updateRequestQuery);
        
        // Add entry to partner_redeem_history
        $historyQuery = "INSERT INTO partner_redeem_history SET 
                        company_id = '" . $company_id . "',
                        partner_id = '" . $requestUserId . "',
                        gift_request_id = '" . $request_id . "',
                        gift_product_id = '" . $giftProductId . "',
                        points_deducted = '" . $productPoint . "',
                        points_balance_before = '" . $pointsBalanceBefore . "',
                        points_balance_after = '" . $pointsBalanceAfter . "',
                        status = 'completed',
                        remarks = '" . addslashes($adminRemarks) . "',
                        approved_by_id = " . ($adminUserId ? "'" . $adminUserId . "'" : "NULL") . ",
                        approved_at = '" . date('Y-m-d H:i:s') . "',
                        created_at = '" . date('Y-m-d H:i:s') . "',
                        is_deleted = 'No'";
        $ai_db->aiQuery($historyQuery);

        // Notify user that their gift request is approved
        $notificationResult = null;
        if (function_exists('sendRedeemGiftStatusNotification')) {
            $notificationResult = sendRedeemGiftStatusNotification($ai_db, $company_id, $request_id, 'approved');
        }
        
        $response['statusCode'] = '200';
        $response['message'] = 'Gift request approved successfully. Points deducted: ' . $productPoint;
        $response['data'] = [
            'request_id' => $request_id,
            'status' => 'approved',
            'points_deducted' => $productPoint,
            'points_balance_before' => $pointsBalanceBefore,
            'points_balance_after' => $pointsBalanceAfter,
            'notification' => $notificationResult
        ];
        
    } else if ($action == 'reject') {
        // Update gift request status to rejected
        $updateRequestQuery = "UPDATE redeem_user_request_for_gift SET 
                              status = 'rejected',
                              approved_by_id = " . ($adminUserId ? "'" . $adminUserId . "'" : "NULL") . ",
                              approved_at = '" . date('Y-m-d H:i:s') . "',
                              admin_remarks = '" . addslashes($adminRemarks) . "',
                              updated_at = '" . date('Y-m-d H:i:s') . "'
                              WHERE id = '" . $request_id . "' 
                              AND company_id = '" . $company_id . "' 
                              AND is_deleted = 'No'";
        $ai_db->aiQuery($updateRequestQuery);

        // Notify user that their gift request is rejected
        $notificationResult = null;
        if (function_exists('sendRedeemGiftStatusNotification')) {
            $notificationResult = sendRedeemGiftStatusNotification($ai_db, $company_id, $request_id, 'rejected');
        }
        
        $response['statusCode'] = '200';
        $response['message'] = 'Gift request rejected successfully. No points deducted.';
        $response['data'] = [
            'request_id' => $request_id,
            'status' => 'rejected',
            'notification' => $notificationResult
        ];
    }
    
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

