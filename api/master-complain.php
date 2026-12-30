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

    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }

    $query_company = "SELECT id, app_main_url FROM company WHERE is_deleted = 'No'";
    $companies = $ai_db->aiGetQuery($query_company);

    $company_map = [];
    foreach ($companies as $comp) {
        $company_map[$comp['id']] = $comp['app_main_url'];
    }

    $query = "SELECT * FROM complain
WHERE company_id = '$company_id' 
  AND status = 'Active'
  AND is_deleted = 'No'  
ORDER BY id DESC";


    $row = $ai_db->aiGetQuery($query);

    $complain_data = [];

    if (count($row) > 0) {
        foreach ($row as $mcrow) {
            $img_url = isset($company_map[$company_id]) ? $company_map[$company_id] : '';
            $complain_data[] =  array(
                'id' => $mcrow['id'],
                'company_id' => $mcrow['company_id'],
                'complain_no' => $mcrow['complain_no'],
                'customer_type_id' => $mcrow['customer_type_id'],
                'customer_id' => $mcrow['customer_id'],
                'source_of_complain' => $mcrow['source_of_complain'],
                'complain_category_id' => $mcrow['complain_category_id'],
                'complain_sub_category_id' => $mcrow['complain_sub_category_id'],
                'complain_create_by_id' => $mcrow['complain_create_by_id'],
                'complain_assign_to_id' => $mcrow['complain_assign_to_id'],
                'date_of_complain' => $mcrow['date_of_complain'],
                'remark' => $mcrow['remark'],
                'image_url' =>  $img_url . '/uploads/complain/' . $mcrow['image']
            );
        }
        $response['statusCode'] = "200";
        $response['data'] = $complain_data;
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
