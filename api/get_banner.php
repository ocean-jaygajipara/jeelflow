<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

try {

    $company_id = trim($_POST['company_id']);


    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    $query_company = "SELECT id, app_main_url FROM company WHERE is_deleted = 'No'";
    $companies = $ai_db->aiGetQuery($query_company);

    $company_map = [];
    foreach ($companies as $comp) {
        $company_map[$comp['id']] = $comp['app_main_url'];
    }


    $query = "SELECT * FROM banner WHERE is_deleted = 'No' AND company_id = '$company_id' ORDER BY id DESC";




    $row = $ai_db->aiGetQuery($query);

    $banner_data = [];

    if (count($row) > 0) {
        foreach ($row as $mcrow) {

            $img_url = isset($company_map[$company_id]) ? $company_map[$company_id] : '';
            $banner_data[] =  array(
                'country_id' => $mcrow['country_id'],
                'state_id' => $mcrow['state_id'],
                'city_id' => $mcrow['city_id'],
                'image_url' =>  $img_url . '/uploads/banner/'. $mcrow['image']

            );
        }
        $response['statusCode'] = "200";
        $response['data'] = $banner_data;
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No Record Found";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
echo json_encode($response);
exit;
