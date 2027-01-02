<?php
include('../root/config.php');
include('apifunctions.php');

$response = array();
$response['statusCode'] = '400';
$response['message'] = 'Something went wrong';
$response['data'] = (object)array();

/**
 * Send OTP to user email using PHP mail() with HTML formatting.
 */
function sendRegisterOtpEmail($toEmail, $userName, $otp)
{
    $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
    $isLocal = (strpos($host, 'localhost') !== false || strpos($host, '127.0.0.1') !== false);
    if ($isLocal) {
        return true;
    }

    $subject = SITE_TITLE . ' - Email Verification OTP';
    $displayName = !empty($userName) ? htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') : 'Partner';
    $body = '
        <div style="font-family: Arial, sans-serif; max-width: 520px; margin: 0 auto; padding: 20px; border: 1px solid #eee; border-radius: 8px;">
            <h2 style="color: #f49213; margin-top: 0;">Email Verification</h2>
            <p>Hello ' . $displayName . ',</p>
            <p>Your OTP for registering on <strong>JeelFlow Partner</strong> is:</p>
            <div style="font-size: 28px; font-weight: bold; letter-spacing: 6px; color: #1a1a2e; background: #f3f3f9; padding: 14px 20px; text-align: center; border-radius: 6px; margin: 16px 0;">
                ' . htmlspecialchars($otp, ENT_QUOTES, 'UTF-8') . '
            </div>
            <p style="color: #666; font-size: 13px;">Please do not share this OTP with anyone.</p>
        </div>';

    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    $headers .= "From: " . SITE_TITLE . " <" . SITE_EMAIL . ">\r\n";

    return @mail($toEmail, $subject, $body, $headers);
}

try {
    extract($_REQUEST);
    $company_id = isset($_REQUEST['company_id']) ? trim($_REQUEST['company_id']) : '';
    $action = isset($_REQUEST['action']) ? strtolower(trim($_REQUEST['action'])) : 'register';
    $email = isset($_REQUEST['email']) ? trim($_REQUEST['email']) : '';
    $mobile_no = isset($_REQUEST['mobile_no']) ? trim($_REQUEST['mobile_no']) : '';
    $otp = isset($_REQUEST['otp']) ? trim($_REQUEST['otp']) : '';

    if (empty($company_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Valid email is required';
        goto gotoExit;
    }

    $company_id_int = (int)$company_id;
    $escapedEmail = mysqli_real_escape_string($ai_conn, $email);

    if ($action === 'verify_otp') {
        if (empty($otp)) {
            $response['statusCode'] = '400';
            $response['message'] = 'OTP is required';
            goto gotoExit;
        }

        $userRow = $ai_db->aiGetDirectValue(
            'redeem_user',
            '*',
            " company_id = '" . $company_id_int . "' AND email = '" . $escapedEmail . "' AND is_deleted = 'No' ",
            false
        );

        if (!$userRow || !isset($userRow['id'])) {
            $response['statusCode'] = '400';
            $response['message'] = 'User not found for this email.';
            goto gotoExit;
        }

        $storedOtp = isset($userRow['otp']) ? trim((string)$userRow['otp']) : '';
        if (empty($storedOtp) || $storedOtp !== $otp) {
            $response['statusCode'] = '400';
            $response['message'] = 'Invalid OTP. Please enter correct OTP.';
            goto gotoExit;
        }

        $nameVal = isset($_REQUEST['name']) ? mysqli_real_escape_string($ai_conn, trim($_REQUEST['name'])) : '';
        $aadharVal = isset($_REQUEST['aadhar_number']) ? mysqli_real_escape_string($ai_conn, trim($_REQUEST['aadhar_number'])) : '';
        $addressVal = isset($_REQUEST['address']) ? mysqli_real_escape_string($ai_conn, trim($_REQUEST['address'])) : '';
        $countryVal = isset($_REQUEST['country_id']) && $_REQUEST['country_id'] !== '' ? (int)$_REQUEST['country_id'] : 0;
        $stateVal = isset($_REQUEST['state_id']) && $_REQUEST['state_id'] !== '' ? (int)$_REQUEST['state_id'] : 0;
        $cityVal = isset($_REQUEST['city_id']) && $_REQUEST['city_id'] !== '' ? (int)$_REQUEST['city_id'] : 0;
        $pincodeVal = isset($_REQUEST['pincode']) ? mysqli_real_escape_string($ai_conn, trim($_REQUEST['pincode'])) : '';
        $roleVal = !empty($_REQUEST['redeem_role_id']) ? (int)$_REQUEST['redeem_role_id'] : 0;

        $currentYear = date('Y');
        $currentMonth = strtolower(date('F'));
        $uploadDir = '../';

        $currentStatus = isset($userRow['status']) ? trim($userRow['status']) : '';
        $nextStatus = ($currentStatus === 'Active') ? 'Active' : 'verify-pending';
        $updateFields = "`status` = '" . $nextStatus . "', `updated_at` = '" . date('Y-m-d H:i:s') . "'";
        if ($nameVal !== '') $updateFields .= ", `name` = '" . $nameVal . "'";
        if ($aadharVal !== '') $updateFields .= ", `aadhar_number` = '" . $aadharVal . "'";
        if ($addressVal !== '') $updateFields .= ", `address` = '" . $addressVal . "'";
        if ($countryVal > 0) $updateFields .= ", `country_id` = '" . $countryVal . "'";
        if ($stateVal > 0) $updateFields .= ", `state_id` = '" . $stateVal . "'";
        if ($cityVal > 0) $updateFields .= ", `city_id` = '" . $cityVal . "'";
        if ($pincodeVal !== '') $updateFields .= ", `pincode` = '" . $pincodeVal . "'";
        if ($roleVal > 0) $updateFields .= ", `redeem_role_id` = '" . $roleVal . "'";

        if (isset($_FILES['aadhar_image_1']) && $_FILES['aadhar_image_1']['error'] === 0) {
            $path = "uploads/redeem/user-detail/aadhar/{$currentYear}/{$currentMonth}/";
            $aadhar_image_1 = dynamicUploadImage($uploadDir . $path, $_FILES['aadhar_image_1'], $path, 'aadhar-image-1');
            if (!empty($aadhar_image_1)) {
                $updateFields .= ", `aadhar_image_1` = '" . mysqli_real_escape_string($ai_conn, $aadhar_image_1) . "'";
            }
        }

        if (isset($_FILES['aadhar_image_2']) && $_FILES['aadhar_image_2']['error'] === 0) {
            $path = "uploads/redeem/user-detail/aadhar/{$currentYear}/{$currentMonth}/";
            $aadhar_image_2 = dynamicUploadImage($uploadDir . $path, $_FILES['aadhar_image_2'], $path, 'aadhar-image-2');
            if (!empty($aadhar_image_2)) {
                $updateFields .= ", `aadhar_image_2` = '" . mysqli_real_escape_string($ai_conn, $aadhar_image_2) . "'";
            }
        }

        if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === 0) {
            $path = "uploads/redeem/user-detail/{$currentYear}/{$currentMonth}/";
            $profile_photo = dynamicUploadImage($uploadDir . $path, $_FILES['profile_photo'], $path, 'profile-photo');
            if (!empty($profile_photo)) {
                $updateFields .= ", `profile_photo` = '" . mysqli_real_escape_string($ai_conn, $profile_photo) . "'";
            }
        }

        $updateQuery = "UPDATE `redeem_user` SET " . $updateFields . "
            WHERE `id` = '" . (int)$userRow['id'] . "' AND `company_id` = '" . $company_id_int . "'";
        $ai_db->aiQuery($updateQuery);

        $userData = getFormattedRedeemUserData($ai_db, $company_id_int, $userRow['mobile_no'], $userRow['id']);
        $response['statusCode'] = '200';
        $response['message'] = 'Email OTP verified and registration completed successfully.';
        $response['data'] = !empty($userData) ? $userData : (object)array();
        goto gotoExit;
    }

    if ($action === 'resend_otp') {
        $userRow = $ai_db->aiGetDirectValue(
            'redeem_user',
            '*',
            " company_id = '" . $company_id_int . "' AND email = '" . $escapedEmail . "' AND is_deleted = 'No' ",
            false
        );

        if (!$userRow || !isset($userRow['id'])) {
            $response['statusCode'] = '400';
            $response['message'] = 'User not found for this email.';
            goto gotoExit;
        }

        $newOtp = str_pad((string)mt_rand(1000, 9999), 4, '0', STR_PAD_LEFT);
        $ai_db->aiQuery("UPDATE `redeem_user` SET `otp` = '" . $newOtp . "', `updated_at` = '" . date('Y-m-d H:i:s') . "' WHERE `id` = '" . (int)$userRow['id'] . "'");

        $userName = isset($userRow['name']) ? $userRow['name'] : '';
        sendRegisterOtpEmail($email, $userName, $newOtp);

        $response['statusCode'] = '200';
        $response['message'] = 'OTP resent to your email successfully.';
        $response['data'] = (object)[
            'email' => $email,
            'otp_sent' => true,
            'otp' => $newOtp
        ];
        goto gotoExit;
    }

    if ($action !== 'register') {
        $response['statusCode'] = '400';
        $response['message'] = 'Invalid action. Allowed: register, verify_otp, resend_otp';
        goto gotoExit;
    }

    // --- REGISTER FLOW ---
    if (empty($mobile_no)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Mobile number is required';
        goto gotoExit;
    }

    $escapedMobile = mysqli_real_escape_string($ai_conn, $mobile_no);

    // Check existing user in redeem_user by email or mobile_no
    $existingUser = $ai_db->aiGetDirectValue(
        'redeem_user',
        '*',
        " company_id = '" . $company_id_int . "' AND (email = '" . $escapedEmail . "' OR mobile_no = '" . $escapedMobile . "') AND is_deleted = 'No' ",
        false
    );

    if ($existingUser && isset($existingUser['id']) && isset($existingUser['status']) && $existingUser['status'] === 'Active') {
        $response['statusCode'] = '400';
        $response['message'] = 'Email or mobile number is already registered and active.';
        goto gotoExit;
    }

    // Check if mobile number exists in customer table (same rule as redeem_profile_update.php)
    $checkCustomerExist = $ai_db->aiGetDirectValue(
        'customer',
        '*',
        " company_id = '" . $company_id_int . "' AND (mobile_no = '" . $escapedMobile . "' OR whatsapp_no = '" . $escapedMobile . "') AND is_deleted = 'No' ",
        false
    );
    if ($checkCustomerExist && count($checkCustomerExist) > 0) {
        $customerTypeId = isset($checkCustomerExist['customer_type']) ? $checkCustomerExist['customer_type'] : null;
        $roleName = 'Unknown Role';
        if ($customerTypeId) {
            $customerType = $ai_db->aiGetDirectValue('customer_type', '*', ' id = ' . (int)$customerTypeId, false);
            if ($customerType && isset($customerType['customer_type'])) {
                $roleName = $customerType['customer_type'];
            }
        }
        $response['statusCode'] = '400';
        $response['message'] = 'This mobile number already exists as ' . $roleName . ' in our system. Please contact admin for assistance.';
        goto gotoExit;
    }

    // Resolve redeem_role_id (default to Partner role if not passed)
    $resolvedRoleId = !empty($_REQUEST['redeem_role_id']) ? (int)$_REQUEST['redeem_role_id'] : 0;
    if ($resolvedRoleId <= 0) {
        $partnerRole = $ai_db->aiGetDirectValue(
            'redeem_roles',
            'id',
            " company_id = '" . $company_id_int . "' AND name = 'Partner' AND is_deleted = 'No' AND status = 'Active' ",
            false
        );
        if (!$partnerRole || !isset($partnerRole['id'])) {
            $response['statusCode'] = '400';
            $response['message'] = 'Partner role not found in system. Please contact admin.';
            goto gotoExit;
        }
        $resolvedRoleId = (int)$partnerRole['id'];
    }

    // Optional fields
    $nameVal = isset($_REQUEST['name']) ? mysqli_real_escape_string($ai_conn, trim($_REQUEST['name'])) : '';
    $aadharVal = isset($_REQUEST['aadhar_number']) ? mysqli_real_escape_string($ai_conn, trim($_REQUEST['aadhar_number'])) : '';
    $addressVal = isset($_REQUEST['address']) ? mysqli_real_escape_string($ai_conn, trim($_REQUEST['address'])) : '';
    $countryVal = isset($_REQUEST['country_id']) && $_REQUEST['country_id'] !== '' ? (int)$_REQUEST['country_id'] : 0;
    $stateVal = isset($_REQUEST['state_id']) && $_REQUEST['state_id'] !== '' ? (int)$_REQUEST['state_id'] : 0;
    $cityVal = isset($_REQUEST['city_id']) && $_REQUEST['city_id'] !== '' ? (int)$_REQUEST['city_id'] : 0;
    $pincodeVal = isset($_REQUEST['pincode']) ? mysqli_real_escape_string($ai_conn, trim($_REQUEST['pincode'])) : '';

    // Optional file uploads (same paths as redeem_profile_update.php)
    $currentYear = date('Y');
    $currentMonth = strtolower(date('F'));
    $uploadDir = '../';

    $queryFields = " `company_id` = '" . $company_id_int . "',
        `redeem_role_id` = '" . $resolvedRoleId . "',
        `mobile_no` = '" . $escapedMobile . "',
        `email` = '" . $escapedEmail . "'";

    if ($nameVal !== '') $queryFields .= ", `name` = '" . $nameVal . "'";
    if ($aadharVal !== '') $queryFields .= ", `aadhar_number` = '" . $aadharVal . "'";
    if ($addressVal !== '') $queryFields .= ", `address` = '" . $addressVal . "'";
    if ($countryVal > 0) $queryFields .= ", `country_id` = '" . $countryVal . "'";
    if ($stateVal > 0) $queryFields .= ", `state_id` = '" . $stateVal . "'";
    if ($cityVal > 0) $queryFields .= ", `city_id` = '" . $cityVal . "'";
    if ($pincodeVal !== '') $queryFields .= ", `pincode` = '" . $pincodeVal . "'";

    if (isset($_FILES['aadhar_image_1']) && $_FILES['aadhar_image_1']['error'] === 0) {
        $path = "uploads/redeem/user-detail/aadhar/{$currentYear}/{$currentMonth}/";
        $aadhar_image_1 = dynamicUploadImage($uploadDir . $path, $_FILES['aadhar_image_1'], $path, 'aadhar-image-1');
        if (!empty($aadhar_image_1)) {
            $queryFields .= ", `aadhar_image_1` = '" . mysqli_real_escape_string($ai_conn, $aadhar_image_1) . "'";
        }
    }

    if (isset($_FILES['aadhar_image_2']) && $_FILES['aadhar_image_2']['error'] === 0) {
        $path = "uploads/redeem/user-detail/aadhar/{$currentYear}/{$currentMonth}/";
        $aadhar_image_2 = dynamicUploadImage($uploadDir . $path, $_FILES['aadhar_image_2'], $path, 'aadhar-image-2');
        if (!empty($aadhar_image_2)) {
            $queryFields .= ", `aadhar_image_2` = '" . mysqli_real_escape_string($ai_conn, $aadhar_image_2) . "'";
        }
    }

    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === 0) {
        $path = "uploads/redeem/user-detail/{$currentYear}/{$currentMonth}/";
        $profile_photo = dynamicUploadImage($uploadDir . $path, $_FILES['profile_photo'], $path, 'profile-photo');
        if (!empty($profile_photo)) {
            $queryFields .= ", `profile_photo` = '" . mysqli_real_escape_string($ai_conn, $profile_photo) . "'";
        }
    }

    $generatedOtp = str_pad((string)mt_rand(1000, 9999), 4, '0', STR_PAD_LEFT);
    $now = date('Y-m-d H:i:s');

    if ($existingUser && isset($existingUser['id'])) {
        $sql = "UPDATE `redeem_user` SET " . $queryFields . ", `otp` = '" . $generatedOtp . "', `status` = 'verify-pending', `updated_at` = '" . $now . "' WHERE `id` = '" . (int)$existingUser['id'] . "'";
        $ai_db->aiQuery($sql);
        $userId = (int)$existingUser['id'];
    } else {
        $sql = "INSERT INTO `redeem_user` SET " . $queryFields . ", `otp` = '" . $generatedOtp . "', `status` = 'verify-pending', `is_deleted` = 'No', `created_at` = '" . $now . "'";
        $ai_db->aiQuery($sql);
        $userId = (int)$ai_db->aiLastInsert();
    }

    sendRegisterOtpEmail($email, $nameVal, $generatedOtp);

    $response['statusCode'] = '200';
    $response['message'] = 'OTP sent to your email. Please verify OTP to complete registration.';
    $response['data'] = (object)[
        'user_id' => (string)$userId,
        'company_id' => (string)$company_id_int,
        'email' => $email,
        'mobile_no' => $mobile_no,
        'status' => 'verify-pending',
        'otp_sent' => true,
        'otp' => $generatedOtp
    ];
    goto gotoExit;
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

