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

    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }

    $query = "SELECT * FROM terms_condition WHERE is_deleted = 'No' AND company_id = '" . $company_id . "' ORDER BY id DESC";


    $row = $ai_db->aiGetQuery($query);

    $term_and_condition_data = [];

    if (count($row) > 0) {
        foreach ($row as $mcrow) {
            $term_and_condition_data[] =  array(
                'id' => $mcrow['id'],
                'name' => $mcrow['name'],
                'tr_con' => $mcrow['tr_con'],
            );
        }
        $response['statusCode'] = "200";
        $response['data'] = $term_and_condition_data;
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
