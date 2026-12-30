<?php
/**
 * API: Verify End-User for Gift Request
 * 
 * Admin verifies end-user by checking Aadhar number and photos
 * before approving gift request.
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
    
    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }
    
    if (empty($request_id)) {
        $response['message'] = 'Request id is required';
        goto gotoExit;
    }
    
    if (empty($action) || !in_array($action, ['verify', 'reject'])) {
        $response['message'] = 'Action must be either "verify" or "reject"';
        goto gotoExit;
    }
    
    // Get gift request with user details
    $giftRequestQuery = "SELECT r.*, ru.aadhar_number, ru.aadhar_image_1, ru.aadhar_image_2, ru.profile_photo, ru.name as user_name, ru.mobile_no
                        FROM redeem_user_request_for_gift r
                        LEFT JOIN redeem_user ru ON r.request_user_id = ru.id AND ru.company_id = r.company_id
                        WHERE r.company_id = '" . $company_id . "' 
                        AND r.id = '" . $request_id . "' 
                        AND r.is_deleted = 'No' 
                        LIMIT 1";
    $giftRequestData = $ai_db->aiGetQuery($giftRequestQuery);
    
    if (empty($giftRequestData)) {
        $response['message'] = 'Gift request not found';
        goto gotoExit;
    }
    
    $giftRequest = $giftRequestData[0];
    
    // Check if already verified
    $currentVerificationStatus = isset($giftRequest['verification_status']) ? $giftRequest['verification_status'] : 'pending';
    if ($currentVerificationStatus != 'pending') {
        $response['message'] = 'User already verified. Current verification status: ' . $currentVerificationStatus;
        goto gotoExit;
    }
    
    // Check if Aadhar details exist
    if (empty($giftRequest['aadhar_number'])) {
        $response['message'] = 'User Aadhar number is missing. Please ask user to complete profile with Aadhar details.';
        goto gotoExit;
    }
    
    $adminUserId = isset($_SESSION['aid']) ? $_SESSION['aid'] : (isset($admin_user_id) ? $admin_user_id : null);
    $verificationRemarks = isset($verification_remarks) ? trim($verification_remarks) : '';
    
    $verificationStatus = ($action == 'verify') ? 'verified' : 'rejected';
    
    // Update verification status
    $updateQuery = "UPDATE redeem_user_request_for_gift SET 
                  verification_status = '" . $verificationStatus . "',
                  verified_by_id = " . ($adminUserId ? "'" . $adminUserId . "'" : "NULL") . ",
                  verified_at = '" . date('Y-m-d H:i:s') . "',
                  verification_remarks = '" . addslashes($verificationRemarks) . "',
                  updated_at = '" . date('Y-m-d H:i:s') . "'
                  WHERE id = '" . $request_id . "' 
                  AND company_id = '" . $company_id . "' 
                  AND is_deleted = 'No'";
    $ai_db->aiQuery($updateQuery);
    
    $response['statusCode'] = '200';
    $response['message'] = 'User verification ' . $verificationStatus . ' successfully.';
    $response['data'] = [
        'request_id' => $request_id,
        'verification_status' => $verificationStatus,
        'verified_at' => date('Y-m-d H:i:s'),
        'verified_by_id' => $adminUserId
    ];
    
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
    logMessage("EXCEPTION in redeem_gift_verify_user: " . $e->getMessage() . " | Stack Trace: " . $e->getTraceAsString() . " | Request: " . json_encode($_REQUEST), 'redeem_gift_verify_user');
}

gotoExit:
if (!isset($response['data'])) {
    $response['data'] = (object)array();
}
setHttpStatusCodeFromResponse($response);
header("Content-Type:application/json");
echo json_encode($response);
exit;

