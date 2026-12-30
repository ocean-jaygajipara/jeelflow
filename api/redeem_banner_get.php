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
    $query = "SELECT * FROM `redeem_app_banner` where company_id ='" . $company_id . "' AND status = 'Active' AND is_deleted = 'No'";
    if (isset($_REQUEST['banner_from'])) {
        $query .= " AND banner_from ='" . $banner_from . "' ";
    }

    $row = $ai_db->aiGetQueryObj($query);
    $response['statusCode'] = "200";
    $response['message'] = "Redeem Banner list";
    $arr = [];

    if (count($row) > 0) {
        foreach ($row as $mcrow) {

            $arr[] = array(
                'id' => $mcrow->id ?? '',
                "banner_from" => $mcrow->banner_from ?? '',
                "banner_path" => (isset($mcrow->banner_path)) ? SITE_URL . $mcrow->banner_path : '',
                "redirect" => $mcrow->redirect ?? '',
                "status" => $mcrow->status ?? '',
            );
        }
        $response['statusCode'] = "200";
        $response['message'] = "Banners retrieved successfully";
        $response['data'] = $arr;
    } else {
        $response['statusCode'] = "200";
        $response['message'] = "No record available";
        $response['data'] = [];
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
