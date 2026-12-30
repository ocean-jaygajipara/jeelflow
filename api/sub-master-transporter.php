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
    $transport_id = trim($_POST['transport_id']);


    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    if (empty($transport_id)) {
        $response['message'] = 'Transport id is required';
        goto gotoExit;
    }



    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }
    $query = "SELECT * FROM transporter_detail WHERE transport_id = $transport_id AND status = '".STATUS_ACTIVE."' AND is_deleted = 'No' ORDER BY id DESC";


    $row = $ai_db->aiGetQuery($query);

    $transporter_data = [];

    if (count($row) > 0) {
        foreach ($row as $mcrow) {
            $transporter_data[] =  array(
                'id' => $mcrow['id'],
                'transport_id' => $mcrow['transport_id'],
                'transporter_name' => $mcrow['transporter_name'],
            );
        }
        $response['statusCode'] = "200";
        $response['data'] = $transporter_data;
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
