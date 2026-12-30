<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';
$response['message'] = 'Something went wrong';
$response['data'] = (object)array();

try {
    extract($_REQUEST);
    
    // Validate company_id (required)
    $company_id = isset($_REQUEST['company_id']) ? trim($_REQUEST['company_id']) : '';
    if (empty($company_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Company id is required';
        $response['data'] = (object)array();
        goto gotoExit;
    }
    
    // Check if edit mode (user_id provided)
    $user_id = isset($_REQUEST['user_id']) ? trim($_REQUEST['user_id']) : '';
    $isEditMode = !empty($user_id);
    
    // Validate required fields
    $requiredFields = array(
        'redeem_role_id' => 'Redeem Role is required',
        'name' => 'Name is required',
        'email' => 'Email is required',
        'mobile_no' => 'Mobile Number is required',
        'address' => 'Address is required',
        'country_id' => 'Country is required',
        'state_id' => 'State is required',
        'city_id' => 'City is required',
        'pincode' => 'Pincode is required'
    );
    
    foreach ($requiredFields as $field => $errorMessage) {
        if (!isset($_REQUEST[$field]) || empty(trim($_REQUEST[$field]))) {
            $response['statusCode'] = '400';
            $response['message'] = $errorMessage;
            $response['data'] = (object)array();
            goto gotoExit;
        }
    }
    
    // Get and sanitize field values
    // $redeem_role_id = mysqli_real_escape_string($ai_db->connection, trim($_REQUEST['redeem_role_id']));
    // $name = mysqli_real_escape_string($ai_db->connection, trim($_REQUEST['name']));
    // $email = mysqli_real_escape_string($ai_db->connection, trim($_REQUEST['email']));
    // $mobile_no = mysqli_real_escape_string($ai_db->connection, trim($_REQUEST['mobile_no']));
    // $address = mysqli_real_escape_string($ai_db->connection, trim($_REQUEST['address']));
    // $country_id = mysqli_real_escape_string($ai_db->connection, trim($_REQUEST['country_id']));
    // $state_id = mysqli_real_escape_string($ai_db->connection, trim($_REQUEST['state_id']));
    // $city_id = mysqli_real_escape_string($ai_db->connection, trim($_REQUEST['city_id']));
    // $pincode = mysqli_real_escape_string($ai_db->connection, trim($_REQUEST['pincode']));
    // $aadhar_number = isset($_REQUEST['aadhar_number']) && !empty(trim($_REQUEST['aadhar_number'])) ? mysqli_real_escape_string($ai_db->connection, trim($_REQUEST['aadhar_number'])) : '';
    
    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Please enter a valid email address';
        $response['data'] = (object)array();
        goto gotoExit;
    }
    
    // Validate mobile number (10 digits)
    if (!preg_match("/^[0-9]{10}$/", $mobile_no)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Mobile Number must be exactly 10 digits';
        $response['data'] = (object)array();
        goto gotoExit;
    }
    
    // Validate aadhar number if provided (12 digits)
    if (!empty($aadhar_number) && !preg_match("/^[0-9]{12}$/", $aadhar_number)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Aadhar Number must be exactly 12 digits';
        $response['data'] = (object)array();
        goto gotoExit;
    }
    
    // Check if redeem_role exists and is valid
    $checkRole = $ai_db->aiGetDirectValue("redeem_roles", '*', " company_id = '" . $company_id . "' AND id = '" . $redeem_role_id . "' AND is_deleted = 'No' AND status = 'Active'", false);
    if (!$checkRole || !isset($checkRole['id'])) {
        $response['statusCode'] = '400';
        $response['message'] = 'Invalid redeem role selected';
        $response['data'] = (object)array();
        goto gotoExit;
    }
    
    // Check for duplicate mobile number
    $duplicateCheckQuery = "SELECT * FROM `redeem_user` WHERE company_id = '" . $company_id . "' AND mobile_no = '" . $mobile_no . "' AND is_deleted = 'No' ";
    if ($isEditMode) {
        $duplicateCheckQuery .= " AND id != '" . mysqli_real_escape_string($ai_db->connection, $user_id) . "' ";
    }
    $duplicateMobile = $ai_db->aiGetQuery($duplicateCheckQuery);
    
    if (count($duplicateMobile) > 0) {
        $response['statusCode'] = '400';
        $response['message'] = 'This mobile number already exists for this company';
        $response['data'] = (object)array();
        goto gotoExit;
    }
    
    // Check for duplicate aadhar number if provided
    if (!empty($aadhar_number)) {
        $duplicateAadharQuery = "SELECT * FROM `redeem_user` WHERE company_id = '" . $company_id . "' AND aadhar_number = '" . $aadhar_number . "' AND is_deleted = 'No' ";
        if ($isEditMode) {
            $duplicateAadharQuery .= " AND id != '" . mysqli_real_escape_string($ai_db->connection, $user_id) . "' ";
        }
        $duplicateAadhar = $ai_db->aiGetQuery($duplicateAadharQuery);
        
        if (count($duplicateAadhar) > 0) {
            $response['statusCode'] = '400';
            $response['message'] = 'This aadhar number already exists for this company';
            $response['data'] = (object)array();
            goto gotoExit;
        }
    }
    
    // Build query fields
    $queryFields = " `redeem_role_id` = '" . $redeem_role_id . "'";
    $queryFields .= ", `name` = '" . $name . "'";
    $queryFields .= ", `email` = '" . $email . "'";
    $queryFields .= ", `mobile_no` = '" . $mobile_no . "'";
    $queryFields .= ", `address` = '" . $address . "'";
    $queryFields .= ", `country_id` = '" . $country_id . "'";
    $queryFields .= ", `state_id` = '" . $state_id . "'";
    $queryFields .= ", `city_id` = '" . $city_id . "'";
    $queryFields .= ", `pincode` = '" . $pincode . "'";
    
    if (!empty($aadhar_number)) {
        $queryFields .= ", `aadhar_number` = '" . $aadhar_number . "'";
    }
    
    // Handle image uploads if provided
    $currentYear = date("Y");
    $currentMonth = strtolower(date("F"));
    $uploadDir = "../";
    
    if (isset($_FILES['aadhar_image_1']) && $_FILES['aadhar_image_1']['error'] === 0) {
        $path = "uploads/redeem/user-detail/aadhar/{$currentYear}/{$currentMonth}/";
        $aadhar_image_1 = dynamicUploadImage($uploadDir . $path, $_FILES['aadhar_image_1'], $path, 'aadhar-image-1');
        $queryFields .= ", `aadhar_image_1` = '" . $aadhar_image_1 . "'";
    }
    
    if (isset($_FILES['aadhar_image_2']) && $_FILES['aadhar_image_2']['error'] === 0) {
        $path = "uploads/redeem/user-detail/aadhar/{$currentYear}/{$currentMonth}/";
        $aadhar_image_2 = dynamicUploadImage($uploadDir . $path, $_FILES['aadhar_image_2'], $path, 'aadhar-image-2');
        $queryFields .= ", `aadhar_image_2` = '" . $aadhar_image_2 . "'";
    }
    
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === 0) {
        $path = "uploads/redeem/user-detail/{$currentYear}/{$currentMonth}/";
        $profile_photo = dynamicUploadImage($uploadDir . $path, $_FILES['profile_photo'], $path, 'profile-photo');
        $queryFields .= ", `profile_photo` = '" . $profile_photo . "'";
    }
    
    // Execute INSERT or UPDATE query
    if ($isEditMode) {
        // Edit mode - UPDATE
        // Verify user exists
        $checkUserExist = $ai_db->aiGetDirectValue("redeem_user", '*', " company_id = '" . $company_id . "' AND id = '" . mysqli_real_escape_string($ai_db->connection, $user_id) . "' AND is_deleted = 'No'", false);
        
        if (!$checkUserExist || !isset($checkUserExist['id'])) {
            $response['statusCode'] = '400';
            $response['message'] = 'User not found';
            $response['data'] = (object)array();
            goto gotoExit;
        }
        
        $updateQuery = "UPDATE `redeem_user` SET " . $queryFields;
        $updateQuery .= ", `updated_at` = '" . date('Y-m-d H:i:s') . "'";
        $updateQuery .= " WHERE id = '" . mysqli_real_escape_string($ai_db->connection, $user_id) . "' AND company_id = '" . $company_id . "'";
        
        $ai_db->aiQuery($updateQuery);
        
        $response['statusCode'] = '200';
        $response['message'] = 'User updated successfully';
        
        // Get updated user data
        $userData = getFormattedRedeemUserData($ai_db, $company_id, null, $user_id);
        if (!empty($userData)) {
            $response['data'] = $userData;
        } else {
            $response['data'] = (object)array();
        }
        
    } else {
        // Add mode - INSERT
        // Check if role is Partner - set status to verify-pending for new Partner users
        $roleName = isset($checkRole['name']) ? trim($checkRole['name']) : '';
        $userStatus = 'Active'; // Default status
        
        if (strtolower($roleName) == 'partner') {
            $userStatus = 'verify-pending';
        }
        
        $insertQuery = "INSERT INTO `redeem_user` SET `company_id` = '" . $company_id . "'";
        $insertQuery .= ", " . $queryFields;
        $insertQuery .= ", `current_point` = '0'";
        $insertQuery .= ", `created_by_id` = '".$login_user_id."'";
        $insertQuery .= ", `status` = '" . $userStatus . "'";
        $insertQuery .= ", `created_at` = '" . date('Y-m-d H:i:s') . "'";
        
        $ai_db->aiQuery($insertQuery);
        
        // Get the newly inserted user ID
        // $newUserId = mysqli_insert_id($ai_db->connection);
        $newUserId = $ai_db->aiGetDirectValue("redeem_user", "id", " `company_id` = '" . $company_id . "' AND mobile_no = '".$mobile_no."'", false);
        
        if ($newUserId) {
            $response['statusCode'] = '200';
            $response['message'] = 'User created successfully';
            
            // Get newly created user data
            $userData = getFormattedRedeemUserData($ai_db, $company_id, null, $newUserId);
            if (!empty($userData)) {
                $response['data'] = $userData;
            } else {
                $response['data'] = (object)array();
            }
        } else {
            $response['statusCode'] = '400';
            $response['message'] = 'Failed to create user. Please try again.';
            $response['data'] = (object)array();
        }
    }
    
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

