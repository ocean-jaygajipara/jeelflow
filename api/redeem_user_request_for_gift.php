<?php
include('../root/config.php');
include('apifunctions.php');
include(SITE_URL.'helpers/redeem_point_helper.php'); // Include helper functions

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

    if (empty($login_user_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Login user field id required.';
        $response['data'] = (object)array();
        goto gotoExit;
    }
    if (empty($redeem_product_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Redeem product field is required.';
        $response['data'] = (object)array();
        goto gotoExit;
    }
    if (empty($address)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Redeem address field is required.';
        $response['data'] = (object)array();
        goto gotoExit;
    }
    if (isset($login_user_id) && isset($redeem_product_id) && isset($address)) {

        $query = "SELECT * FROM `redeem_user` where company_id ='" . $company_id . "' AND id ='" . $login_user_id . "' ";
        $checkRedeemUserExist = $ai_db->aiGetQuery($query);
        if (!$checkRedeemUserExist) {
            $response['statusCode'] = '400';
            $response['message'] = 'Login user not found. login again.';
            $response['data'] = (object)array();
            goto gotoExit;
        }

        $checkRedeemGiftProductAvailble = $ai_db->aiGetDirectValue('redeem_gift_product_master', '*', ' company_id ="' . $company_id . '" AND id="' . $redeem_product_id . '"');
        if (!isset($checkRedeemGiftProductAvailble['id']) && empty(isset($checkRedeemGiftProductAvailble['id']))) {
            $response['statusCode'] = '400';
            $response['message'] = 'Select product not found try again.';
            $response['data'] = (object)array();
            goto gotoExit;
        }

        // Removed duplicate request check - users can now request the same product multiple times
        // $alreadyRequested = $ai_db->aiGetDirectValue('redeem_user_request_for_gift', '*', " company_id = '". $company_id ."' AND request_user_id = '".$login_user_id."' AND redeem_product_id = '".$redeem_product_id."' AND is_deleted = 'No' AND status != 'cancel'");
        // if (isset($alreadyRequested['id']) && !empty($alreadyRequested['id'])) {
        //     $response['statusCode'] = "400";
        //     $response['message'] = "You have all ready requested. try another products.";
        //     $response['data'] = (object)array();
        //     goto gotoExit;
        // }

        $product_point = (isset($checkRedeemGiftProductAvailble['min_product_point']) && !empty($checkRedeemGiftProductAvailble['min_product_point'])) ? (float)$checkRedeemGiftProductAvailble['min_product_point'] : 0;
        
        // Use helper function to calculate available points (excluding expired)
        $availablePoints = calculateAvailablePoints($ai_db, $company_id, $login_user_id);
        
        // Validate points - check if user has available points greater than 0
        if ($availablePoints <= 0) {
            $response['statusCode'] = '400';
            $response['message'] = 'You do not have enough available points to redeem this product. Your available points balance is 0.';
            $response['data'] = (object)array();
            goto gotoExit;
        }
        
        // Validate points - check if user has enough available points for the product
        if ($product_point > 0 && $availablePoints < $product_point) {
            $response['statusCode'] = '400';
            $response['message'] = 'You do not have enough available points to redeem this product. Required points: ' . $product_point . ', Your available points: ' . $availablePoints;
            $response['data'] = (object)array();
            goto gotoExit;
        }
        // print_r($_REQUEST);
        // exit;

        // Use calculated available points instead of passed value
        $current_availbe_point = $availablePoints;
        
        // Check if user has Aadhar details (optional validation - can be made required)
        $userAadharQuery = "SELECT aadhar_number, aadhar_image_1 FROM redeem_user 
                           WHERE company_id = '" . $company_id . "' 
                           AND id = '" . $login_user_id . "' 
                           AND is_deleted = 'No' 
                           LIMIT 1";
        $userAadharData = $ai_db->aiGetQuery($userAadharQuery);
        $hasAadhar = !empty($userAadharData) && !empty($userAadharData[0]['aadhar_number']);
        
        $queryFelds = "INSERT INTO `redeem_user_request_for_gift` SET created_at = '" . date('Y-m-d h:i:s') . "' ";
        $queryFelds .= ", company_id ='" . $company_id . "'";
        $queryFelds .= ", request_user_id ='" . $login_user_id . "'";
        $queryFelds .= ", redeem_product_id ='" . $redeem_product_id . "'";
        $queryFelds .= ", current_availbe_point ='" . $current_availbe_point . "'";
        $queryFelds .= ", product_point ='" . $product_point . "'";
        $queryFelds .= ", address ='" . addslashes($address) . "'";
        $queryFelds .= ", country_id ='" . (isset($country_id) ? $country_id : '') . "'";
        $queryFelds .= ", state_id ='" . (isset($state_id) ? $state_id : '') . "'";
        $queryFelds .= ", city_id ='" . (isset($city_id) ? $city_id : '') . "'";
        $queryFelds .= ", pincode ='" . (isset($pincode) ? addslashes($pincode) : '') . "'";
        $queryFelds .= ", verification_status ='pending'";
        // echo $queryFelds; exit;
        $ai_db->aiQuery($queryFelds);

        $response['statusCode'] = "200";
        $response['message'] = "Your request successfully.";
        $response['data'] = (object)array();
        goto gotoExit;
    } else {
        $response['statusCode'] = '400';
        $response['message'] = 'Login user field id required.';
        $response['data'] = (object)array();
        goto gotoExit;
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
