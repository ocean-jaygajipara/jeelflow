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

    $query = "SELECT * FROM `redeem_gift_product_master` where company_id ='" . $company_id . "' AND status = 'Active' AND is_deleted='No' ORDER BY `id` DESC";
    $row = $ai_db->aiGetQuery($query);

    $arr = [];
    if (count($row) > 0) {
        foreach ($row as $mcrow) {
            $preview_gift_requested = "";
            if(isset($login_user_id) && $login_user_id){
                $preview_gift_requested = $ai_db->aiGetDirectValue("redeem_user_request_for_gift", 'id', " company_id = '". $company_id ."' AND request_user_id = '".$login_user_id."' AND redeem_product_id = '".$mcrow['id']."' AND is_deleted = 'No' AND status != 'cancel'");
            }
            // $arr[] = $mcrow;
            $arr[] = array(
                'id' => $mcrow['id'],
                "product_name" => $mcrow['product_name']."",
                "product_image" => SITE_URL.$mcrow['product_image']."",
                "min_product_point" => $mcrow['min_product_point']."",
                "total_purche" => $mcrow['total_purche']."",
                "from_date" => $mcrow['from_date']."",
                "to_date" => $mcrow['to_date']."",
                "status" => $mcrow['status']."",
                "preview_gift_requested" => $preview_gift_requested."",
            );
        }
        $response['statusCode'] = "200";
        $response['message'] = "Gift products retrieved successfully";
        $response['data'] = $arr;
    } else {
        $response['statusCode'] = "200";
        $response['message'] = "No record available";
        $response['data'] = [];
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
