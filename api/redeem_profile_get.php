<?php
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
        $response['statusCode'] = '400';
        $response['message'] = 'Company id is required';
        $response['data'] = (object)array();
        $response['redeem_setting'] = (object)array();
        goto gotoExit;
    }
    // Use reusable function to get formatted user data
    $userData = getFormattedRedeemUserData($ai_db, $company_id, $mobile_no, $login_user_id);
    if (!empty($userData) && isset($userData['otp'])) {
        unset($userData['otp']);
    }
    
    $response['statusCode'] = "200";
    if (!empty($userData)) {
        $response['message'] = "Login user profile detail.";
        $response['data'] = $userData;
        
        // Store/update device_token for FCM push notification (optional param)
        $device_token = isset($_REQUEST['device_token']) ? trim($_REQUEST['device_token']) : '';
        if (!empty($device_token)) {
            $userId = isset($userData['id']) ? (int)$userData['id'] : 0;
            if ($userId > 0) {
                $deviceTokenUpdate = "UPDATE redeem_user SET device_token = '" . addslashes($device_token) . "', device_token_updated_at = '" . date('Y-m-d H:i:s') . "' WHERE company_id = '" . $company_id . "' AND id = '" . $userId . "' AND is_deleted = 'No'";
                $ai_db->aiQuery($deviceTokenUpdate);
            }
        }
        
        // Get redeem settings and add to response
        $redeemSettings = getRedeemSettings($ai_db, $company_id);
        $response['redeem_setting'] = $redeemSettings;
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "Login user detail not found.";
        $response['data'] = (object)array();
        $response['redeem_setting'] = (object)array();
    }
    goto gotoExit;
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
    $response['data'] = (object)array();
    $response['redeem_setting'] = (object)array();
}

gotoExit:
if (!isset($response['redeem_setting'])) {
    $response['redeem_setting'] = (object)array();
}
setHttpStatusCodeFromResponse($response);
header("Content-Type:application/json");
echo json_encode($response);
exit;
