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
    $query = "SELECT * FROM `redeem_user_request_for_gift` where company_id ='" . $company_id . "' ORDER BY id DESC";
    $redeemUserRequestGift = $ai_db->aiGetQueryObj($query);
    $response['statusCode'] = "200";
    $response['message'] = "Your gift request list.";
    $response['data'] = (object)array();
    if ($redeemUserRequestGift && count($redeemUserRequestGift) > 0 && isset($redeemUserRequestGift['0'])) {
        $response['message'] = "Login user profile detail.";

        // $redeemUserRequestGiftSignle = (array)$redeemUserRequestGift['0'];
        $arry = [];
        foreach($redeemUserRequestGift as $key => $redeemUserRequestGiftSignle){
            $redeemUserRequestGiftSignle = (array)$redeemUserRequestGiftSignle;

            if (isset($redeemUserRequestGiftSignle['request_user_id'])) {
                $redeemUserRequestGiftSignle['request_user_name'] = $ai_db->aiGetDirectValue('redeem_user', 'name', ' id=' . $redeemUserRequestGiftSignle['request_user_id'] . " AND company_id ='" . $company_id . "'");
            }
            $redeemUserRequestGiftSignle['dispatch_image'] = !empty($redeemUserRequestGiftSignle['dispatch_image']) ? SITE_URL . $redeemUserRequestGiftSignle['dispatch_image'] : '';

            if (isset($redeemUserRequestGiftSignle['redeem_product_id'])) {
                
                $redeemUserRequestGiftSignle['redeem_product_detail'] = $ai_db->aiGetDirectValue('redeem_gift_product_master', '*', ' company_id ="' . $company_id . '" AND id="' . $redeemUserRequestGiftSignle['redeem_product_id'] . '"');
    
                if(isset($redeemUserRequestGiftSignle['redeem_product_detail']['id'])){
                    $redeemUserRequestGiftSignle['redeem_product_detail']['product_image'] = SITE_URL.$redeemUserRequestGiftSignle['redeem_product_detail']['product_image'];
                    $unsetVariables = ['is_deleted', 'created_by_id', 'created_at', 'updated_at'];
                    foreach ($unsetVariables as $key => $value) {
                        if (isset($value) && isset($redeemUserRequestGiftSignle['redeem_product_detail'][$value])) {
                            unset($redeemUserRequestGiftSignle['redeem_product_detail'][$value]);
                        }
                    }
                }
            }
    
            $unsetVariables = ['is_deleted', 'created_by_id', 'updated_at'];
            foreach ($unsetVariables as $key => $value) {
                if (isset($value) && isset($redeemUserRequestGiftSignle[$value])) {
                    unset($redeemUserRequestGiftSignle[$value]);
                }
            }
            $arry[] = $redeemUserRequestGiftSignle;
        }
        $response['data'] = $arry;
    }
    goto gotoExit;
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
    if (!isset($response['data'])) {
        $response['data'] = (object)array();
    }
}

gotoExit:
if (!isset($response['data'])) {
    $response['data'] = (object)array();
}
setHttpStatusCodeFromResponse($response);
header("Content-Type:application/json");
echo json_encode($response);
exit;
