<?php
/**
 * API: Verify Partner User
 * 
 * Admin verifies Partner users by checking Aadhar number and photos
 * Only Partner role users can be verified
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
    
    if (empty($user_id)) {
        $response['message'] = 'User id is required';
        goto gotoExit;
    }
    
    if (empty($action) || !in_array($action, ['verify', 'reject'])) {
        $response['message'] = 'Action must be either "verify" or "reject"';
        goto gotoExit;
    }
    
    // Get user details with role
    $userQuery = "SELECT ru.*, rr.name as role_name 
                  FROM redeem_user ru
                  LEFT JOIN redeem_roles rr ON ru.redeem_role_id = rr.id
                  WHERE ru.company_id = '" . $company_id . "' 
                  AND ru.id = '" . $user_id . "' 
                  AND ru.is_deleted = 'No' 
                  LIMIT 1";
    $userData = $ai_db->aiGetQuery($userQuery);
    
    if (empty($userData)) {
        $response['message'] = 'User not found';
        goto gotoExit;
    }
    
    $user = $userData[0];
    $roleName = isset($user['role_name']) ? strtolower(trim($user['role_name'])) : '';
    
    // Only Partner role can be verified
    if ($roleName != 'partner') {
        $response['message'] = 'Only Partner role users can be verified. This user has role: ' . (isset($user['role_name']) ? $user['role_name'] : 'Unknown');
        goto gotoExit;
    }
    
    // Check if Aadhar details exist
    if (empty($user['aadhar_number'])) {
        $response['message'] = 'User Aadhar number is missing. Please ask user to complete profile with Aadhar details.';
        goto gotoExit;
    }
    
    $adminUserId = isset($_SESSION['aid']) ? $_SESSION['aid'] : (isset($admin_user_id) ? $admin_user_id : null);
    $verificationRemarks = isset($verification_remarks) ? trim($verification_remarks) : '';
    
    $verificationStatus = ($action == 'verify') ? 'Active' : 'verify-rejected';
    
    // Update user status and verification details
    $updateQuery = "UPDATE redeem_user SET 
                  status = '" . $verificationStatus . "',
                  verified_by_id = " . ($adminUserId ? "'" . $adminUserId . "'" : "NULL") . ",
                  verified_at = '" . date('Y-m-d H:i:s') . "',
                  verification_remarks = '" . addslashes($verificationRemarks) . "',
                  updated_at = '" . date('Y-m-d H:i:s') . "'
                  WHERE id = '" . $user_id . "' 
                  AND company_id = '" . $company_id . "' 
                  AND is_deleted = 'No'";
    $ai_db->aiQuery($updateQuery);

    // Send FCM notification only for Partner role users
    $notificationResult = null;
    if (function_exists('sendPartnerVerificationNotification')) {
        $notificationResult = sendPartnerVerificationNotification($ai_db, $company_id, $user_id, $verificationStatus);
    }
    
    $response['statusCode'] = '200';
    $response['message'] = 'User verification ' . ($action == 'verify' ? 'verified' : 'rejected') . ' successfully.';
    $response['data'] = [
        'user_id' => $user_id,
        'status' => $verificationStatus,
        'verified_at' => date('Y-m-d H:i:s'),
        'verified_by_id' => $adminUserId,
        'notification' => $notificationResult
    ];
    
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
    logMessage("EXCEPTION in redeem_user_verify: " . $e->getMessage() . " | Stack Trace: " . $e->getTraceAsString() . " | Request: " . json_encode($_REQUEST), 'redeem_user_verify');
}

gotoExit:
if (!isset($response['data'])) {
    $response['data'] = (object)array();
}
setHttpStatusCodeFromResponse($response);
header("Content-Type:application/json");
echo json_encode($response);
exit;

