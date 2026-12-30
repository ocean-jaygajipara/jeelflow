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
        goto gotoExit;
    }
    if (isset($_REQUEST['form_type'])) {
        $checkRedeemUserExist = $ai_db->aiGetDirectValue('redeem_user', '*', " company_id ='" . $company_id . "' AND mobile_no ='" . $mobile_no . "' ");

        $queryFelds = "";
        if ($redeem_role_id) $queryFelds .= ", redeem_role_id ='" . $redeem_role_id . "'";
        if ($name) $queryFelds .= ", name ='" . $name . "'";
        if ($email) $queryFelds .= ", email ='" . $email . "'";
        if ($aadhar_number) $queryFelds .= ", aadhar_number ='" . $aadhar_number . "'";


        /** Image Upload */
        if (isset($_FILES['aadhar_image_1']) && $_FILES['aadhar_image_1']['error'] === 0) {
            $currentYear = date("Y");
            $currentMonth = strtolower(date("F"));
            $uploadDir = "../";
            $path = "uploads/redeem/user-detail/aadhar/{$currentYear}/{$currentMonth}/";
            $aadhar_image_1 = dynamicUploadImage($uploadDir . $path, $_FILES['aadhar_image_1'], $path, 'aadhar-image-1');
            $queryFelds .= ", aadhar_image_1 ='" . $aadhar_image_1 . "'";
        }

        if (isset($_FILES['aadhar_image_2']) && $_FILES['aadhar_image_2']['error'] === 0) {
            $currentYear = date("Y");
            $currentMonth = strtolower(date("F"));
            $uploadDir = "../";
            $path = "uploads/redeem/user-detail/aadhar/{$currentYear}/{$currentMonth}/";
            $aadhar_image_2 = dynamicUploadImage($uploadDir . $path, $_FILES['aadhar_image_2'], $path, 'aadhar-image-2');
            $queryFelds .= ", aadhar_image_2 ='" . $aadhar_image_2 . "'";
        }
        if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === 0) {
            $currentYear = date("Y");
            $currentMonth = strtolower(date("F"));
            $uploadDir = "../";
            $path = "uploads/redeem/user-detail/{$currentYear}/{$currentMonth}/";
            $profile_photo = dynamicUploadImage($uploadDir . $path, $_FILES['profile_photo'], $path, 'profile-photo');
            $queryFelds .= ", profile_photo ='" . $profile_photo . "'";
        }

        if ($_REQUEST['form_type'] == "new") {
            if (count($checkRedeemUserExist) != 0) {
                $response['statusCode'] = "200";
                $response['message'] = "Record Exist.";
                goto updateProfile;
                goto gotoExit;
            }
            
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
            }
            
            $queryFelds .= ", mobile_no ='" . $mobile_no . "'";
            $queryFelds .= ", current_point ='" . rand(999, 9999) . "'";
            $queryFelds .= ", status ='verify-pending'";
            $redeemDataQuery = "INSERT `redeem_user` SET `company_id`='" . $company_id . "'";
            $redeemDataQuery .= $queryFelds;
            // $redeemDataQuery .= " WHERE mobile_no ='" . $mobile_no . "'";
            // echo $redeemDataQuery;
            // echo "<br>L-66<br><br>"; print_r($_REQUEST); exit;

            $ai_db->aiQuery($redeemDataQuery);

            $response['statusCode'] = "200";
            $response['message'] = "You have login successfully.";
            $response['data'] = (object)array();

            goto gotoExit;
        } else if ($_REQUEST['form_type'] == "update-profile") {
            updateProfile:
            $redeemDataQuery = "Update `redeem_user` SET `company_id`='" . $company_id . "'";
            $queryFelds .= ", otp ='" . $otp . "'";
            $redeemDataQuery .= $queryFelds;
            $redeemDataQuery .= " WHERE mobile_no ='" . $mobile_no . "' AND `id`='" . $checkRedeemUserExist['id'] . "'";

            $ai_db->aiQuery($redeemDataQuery);

            $response['statusCode'] = "200";
            $response['message'] = "Successfully update your profile.";
            $response['data'] = (object)array();

            goto gotoExit;
        } else if ($_REQUEST['form_type'] == "address") {
            $queryFelds = "";
            $queryFelds .= ", address = '" . $address . "'";
            $queryFelds .= ", country_id = '" . $country_id . "'";
            $queryFelds .= ", state_id = '" . $state_id . "'";
            $queryFelds .= ", city_id = '" . $city_id . "'";
            $queryFelds .= ", pincode = '" . $pincode . "'";

            $redeemDataQuery = "Update `redeem_user` SET `company_id`='" . $company_id . "'";
            $redeemDataQuery .= $queryFelds;
            $redeemDataQuery .= " WHERE mobile_no ='" . $mobile_no . "' OR id = '" . $login_user_id . "'";

            $ai_db->aiQuery($redeemDataQuery);

            $response['statusCode'] = "200";
            $response['message'] = "Successfully update your address.";
            $response['data'] = (object)array();

            goto gotoExit;
        } else {
            $response['statusCode'] = "400";
            $response['message'] = "Form type not match";
            $response['data'] = (object)array();
            goto gotoExit;
        }
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "Form type field is required.";
        $response['data'] = (object)array();
        goto gotoExit;
    }
    goto gotoExit;

    $query = "SELECT * FROM `redeem_gift_product_master` where company_id ='" . $company_id . "' AND status = 'Active' AND is_deleted='No' ORDER BY `id` DESC";
    $row = $ai_db->aiGetQuery($query);

    $arr = [];
    if (count($row) > 0) {
        foreach ($row as $mcrow) {

            $arr[] = array(
                'id' => $mcrow['id'],
                "product_name" => $mcrow['product_name'] . "",
                "product_name" => $mcrow['product_name'] . "",
                "min_product_point" => $mcrow['min_product_point'] . "",
                "total_purche" => $mcrow['total_purche'] . "",
                "from_date" => $mcrow['from_date'] . "",
                "to_date" => $mcrow['to_date'] . "",
                "status" => $mcrow['status'] . "",
            );
        }
        $response['statusCode'] = "200";
        $response['data'] = $arr;
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No record available";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
    $response['data'] = (object)array();
}

gotoExit:
if ($response['statusCode'] == "200") {
    // Use reusable function to get formatted user data
    $userData = getFormattedRedeemUserData($ai_db, $company_id, $mobile_no);
    
    if (!empty($userData)) {
        $response['data'] = $userData;
    } else {
        $response['data'] = (object)array();
    }
}
setHttpStatusCodeFromResponse($response);
header("Content-Type:application/json");
echo json_encode($response);
exit;
