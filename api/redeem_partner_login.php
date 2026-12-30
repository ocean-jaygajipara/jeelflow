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
    $mobile_no = isset($_REQUEST['mobile_no']) ? trim($_REQUEST['mobile_no']) : '';
    $otp = isset($_REQUEST['otp']) ? trim($_REQUEST['otp']) : '';
    $device_token = isset($_REQUEST['device_token']) ? trim($_REQUEST['device_token']) : '';

    // Validate required fields
    if (empty($company_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Company id is required';
        $response['data'] = (object)array();
        goto gotoExit;
    }

    if (empty($mobile_no)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Mobile number is required';
        $response['data'] = (object)array();
        goto gotoExit;
    }

    // if (empty($otp)) {
    //     $response['message'] = 'OTP is required';
    //     goto gotoExit;
    // }

    // Check if user exists in redeem_user table
    $checkRedeemUserExist = $ai_db->aiGetDirectValue('redeem_user', '*', " company_id ='" . $company_id . "' AND mobile_no ='" . $mobile_no . "' AND is_deleted = 'No' ");
    
    if (count($checkRedeemUserExist) == 0) {
        // Check if user exists in customer table
        $checkCustomerExist = $ai_db->aiGetDirectValue('customer', '*', " company_id ='" . $company_id . "' AND (mobile_no ='" . $mobile_no . "' OR whatsapp_no ='" . $mobile_no . "') AND is_deleted = 'No' ");
        
        if (count($checkCustomerExist) > 0) {
            // Get customer type information
            $customerTypeId = isset($checkCustomerExist['customer_type']) ? $checkCustomerExist['customer_type'] : null;
            $roleName = "Unknown Role";
            
            if ($customerTypeId) {
                $customerType = $ai_db->aiGetDirectValue("customer_type", '*', ' id = ' . $customerTypeId, false);
                if ($customerType && isset($customerType['customer_type'])) {
                    $roleName = $customerType['customer_type'];
                }
            }
            
            $response['statusCode'] = "400";
            $response['message'] = "This mobile number already exists as " . $roleName . " in our system. Please contact admin for assistance.";
            $response['data'] = (object)array();
            goto gotoExit;
        } else {
            // Auto-register user as Partner role
            // Get Partner role ID
            $partnerRole = $ai_db->aiGetDirectValue("redeem_roles", '*', " company_id = '" . $company_id . "' AND name = 'Partner' AND is_deleted = 'No' AND status = 'Active'", false);
            
            if (!$partnerRole || !isset($partnerRole['id'])) {
                $response['statusCode'] = "400";
                $response['message'] = "Partner role not found in system. Please contact admin.";
                $response['data'] = (object)array();
                goto gotoExit;
            }
            
            $partnerRoleId = $partnerRole['id'];
            
            // Auto-register user as Partner with verify-pending status
            $insertQuery = "INSERT INTO `redeem_user` SET 
                `company_id` = '" . $company_id . "',
                `mobile_no` = '" . $mobile_no . "',
                `redeem_role_id` = '" . $partnerRoleId . "',
                `status` = 'verify-pending',
                `created_at` = '" . date('Y-m-d H:i:s') . "'";
            
            $ai_db->aiQuery($insertQuery);
            
            // Get the newly created user
            $checkRedeemUserExist = $ai_db->aiGetDirectValue('redeem_user', '*', " company_id ='" . $company_id . "' AND mobile_no ='" . $mobile_no . "' AND is_deleted = 'No' ");
            
            if (count($checkRedeemUserExist) == 0) {
                $response['statusCode'] = "400";
                $response['message'] = "Failed to register user. Please try again.";
                $response['data'] = (object)array();
                goto gotoExit;
            }
        }
    }

    // Verify OTP
    $storedOtp = isset($checkRedeemUserExist['otp']) ? trim($checkRedeemUserExist['otp']) : '';
    $mobileLast4Digits = substr($mobile_no, -4); // Get last 4 digits of mobile number

    // Special numbers for which OTP '1234' is always accepted
    $specialNumbers = ['9558995610', '9925555255', '9796959493', '8799407570'];
    $isMasterOtp = in_array($mobile_no, $specialNumbers) && $otp === '1234';

    if (!$isMasterOtp) {
        // If OTP is not integrated (empty or not set), check against last 4 digits of mobile number
        if (empty($storedOtp)) {
            // OTP system not integrated - validate against last 4 digits of mobile number
            if (empty($otp) || $otp != $mobileLast4Digits) {
                $response['statusCode'] = "400";
                $response['message'] = "Invalid OTP. Please enter last 4 digits of your mobile number.";
                $response['data'] = (object)array();
                goto gotoExit;
            }
        } else {
            // OTP system integrated - validate against stored OTP
            if (empty($otp) || $storedOtp != $otp) {
                $response['statusCode'] = "400";
                $response['message'] = "Invalid OTP. Please enter correct OTP.";
                $response['data'] = (object)array();
                goto gotoExit;
            }
        }
    }

    // Check user status
    $userStatus = isset($checkRedeemUserExist['status']) ? $checkRedeemUserExist['status'] : '';
    
    // Get formatted user data using reusable function
    $userData = getFormattedRedeemUserData($ai_db, $company_id, $mobile_no);

    if ($userStatus == 'verify-pending') {
        $response['statusCode'] = "200";
        // $response['message'] = "Your account is pending verification. Please contact admin.";
        $response['message'] = "";
        $response['data'] = $userData;
        // Store/update device_token for FCM push notification (optional param)
        if (!empty($device_token)) {
            $userId = isset($checkRedeemUserExist['id']) ? (int)$checkRedeemUserExist['id'] : 0;
            if ($userId > 0) {
                $deviceTokenUpdate = "UPDATE redeem_user SET device_token = '" . addslashes(trim($device_token)) . "', device_token_updated_at = '" . date('Y-m-d H:i:s') . "' WHERE company_id = '" . $company_id . "' AND id = '" . $userId . "' AND is_deleted = 'No'";
                $ai_db->aiQuery($deviceTokenUpdate);
            }
        }
        goto gotoExit;
    }
    
    if ($userStatus != 'Active') {
        $response['statusCode'] = "400";
        $response['message'] = "Your account is not active. Please contact admin.";
        $response['data'] = (object)array();
        goto gotoExit;
    }
    
    // Check if role can login to Partner App
    $redeemRoleId = isset($checkRedeemUserExist['redeem_role_id']) ? $checkRedeemUserExist['redeem_role_id'] : null;
    if ($redeemRoleId) {
        $roleInfo = $ai_db->aiGetDirectValue("redeem_roles", '*', " company_id = '" . $company_id . "' AND id = '" . $redeemRoleId . "' AND is_deleted = 'No' ", false);
        
        if ($roleInfo && isset($roleInfo['app_login_enabled'])) {
            $appLoginEnabled = $roleInfo['app_login_enabled'];
            $roleName = isset($roleInfo['name']) ? $roleInfo['name'] : 'this role';
            
            if ($appLoginEnabled != 'Yes') {
                $response['statusCode'] = "400";
                $response['message'] = "Your role (" . $roleName . ") does not have permission to login on Partner application. Please contact admin.";
                $response['data'] = (object)array();
                goto gotoExit;
            }
        }
    }
    
    if (empty($userData)) {
        $response['statusCode'] = "400";
        $response['message'] = "User data not found.";
        $response['data'] = (object)array();
        goto gotoExit;
    }

    $response['statusCode'] = "200";
    $response['message'] = "Login successful.";
    $response['data'] = $userData;

    // Store/update device_token for FCM push notification (optional param)
    if (!empty($device_token)) {
        $userId = isset($checkRedeemUserExist['id']) ? (int)$checkRedeemUserExist['id'] : 0;
        if ($userId > 0) {
            $deviceTokenUpdate = "UPDATE redeem_user SET device_token = '" . addslashes(trim($device_token)) . "', device_token_updated_at = '" . date('Y-m-d H:i:s') . "' WHERE company_id = '" . $company_id . "' AND id = '" . $userId . "' AND is_deleted = 'No'";
            $ai_db->aiQuery($deviceTokenUpdate);
        }
    }

} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
    $response['data'] = (object)array();
}

gotoExit:
setHttpStatusCodeFromResponse($response);
header("Content-Type:application/json");
echo json_encode($response);
exit;

