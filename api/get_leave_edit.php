<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

try {

    // $company_id = trim($_POST['company_id']);
    $id = trim($_POST['id']);


    if (empty($id)) {

        $response['message'] = 'id is required';
        goto gotoExit;
    }

    $query_company = "SELECT app_main_url FROM company WHERE is_deleted = 'No'";
    $companies = $ai_db->aiGetQuery($query_company);

    $company_map = [];
    foreach ($companies as $comp) {
        $company_map = $comp['app_main_url'];
    }


    $query = "SELECT * FROM leave_application WHERE is_deleted = 'No' AND  id = '$id'  ORDER BY id DESC";




    $row = $ai_db->aiGetQuery($query);

    $leave_data = [];

    if (count($row) > 0) {
        foreach ($row as $mcrow) {

            $img_url = isset($company_map) ? $company_map : '';
            $leave_data[] =  array(
                'company_id' => $mcrow['company_id'],
                'id' => $mcrow['id'],
                'hr_id' => $mcrow['hr_id'],
                'formdate' => date("d-m-Y", strtotime($mcrow['formdate'])),
                'todate' => date("d-m-Y", strtotime($mcrow['todate'])),
                'requestleaveforhalfday' => $mcrow['requestleaveforhalfday'],
                'leavetype' => $mcrow['leavetype'],
                'reason' => $mcrow['reason'],
                'image_url' =>  $img_url . '/uploads/leave/' . $mcrow['image']

            );
        }
        $response['statusCode'] = "200";
        $response['data'] = $leave_data;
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
