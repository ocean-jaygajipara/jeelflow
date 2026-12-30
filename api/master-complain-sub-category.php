<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

try {

    $company_id = trim($_POST['company_id']);
    $complain_category_id = trim($_POST['complain_category_id']);




    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    if (empty($complain_category_id)) {
        $response['message'] = 'Complain Category id is required';
        goto gotoExit;
    }


    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }

    $query = $query = "SELECT * FROM complain_sub_category WHERE is_deleted = 'No' ORDER BY id DESC";
    

    $row = $ai_db->aiGetQuery($query);

    $complain_sub_category_data = [];

    if (count($row) > 0) {
        foreach ($row as $mcrow) {
            $complain_sub_category_data[] =  array(
                'id' => $mcrow['id'],
                'complain_category_id' => $mcrow['complain_category_id'],
                'complain_sub_category_name' => $mcrow['complain_sub_category_name'],
            );
        }
        $response['statusCode'] = "200";
        $response['data'] = $complain_sub_category_data;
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
