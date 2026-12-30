<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

try {
    $leavetype = trim($_POST['leavetype']);
    $formdate = !empty($_POST['formdate']) ? date("Y-m-d", strtotime($_POST['formdate'])) : '';
    $todate = !empty($_POST['todate']) ? date("Y-m-d", strtotime($_POST['todate'])) : '';

    // Get Company Main URL
    $query_company = "SELECT app_main_url FROM company WHERE is_deleted = 'No'";
    $companies = $ai_db->aiGetQuery($query_company);
    $company_map = !empty($companies) ? $companies[0]['app_main_url'] : '';

    $where = "is_deleted = 'No'";
    if (!empty($leavetype)) {
        $where .= " AND leavetype = '" . $leavetype . "'";
    }
    if (!empty($formdate) && !empty($todate)) {
        $where .= " AND (
        DATE(formdate) BETWEEN '" . $formdate . "' AND '" . $todate . "' 
        OR DATE(todate) BETWEEN '" . $formdate . "' AND '" . $todate . "'
    )";
    }

    $query = "SELECT * FROM leave_application WHERE $where ORDER BY id DESC";

    // echo $query;
    // exit();
    $row = $ai_db->aiGetQuery($query);
    $leave_data = [];

    if (!empty($row)) {
        foreach ($row as $mcrow) {
            $img_url = $company_map . 'uploads/leave/' . $mcrow['image'];
            $leave_data[] = array(
                'company_id' => $mcrow['company_id'],
                'id' => $mcrow['id'],
                'hr_id' => $mcrow['hr_id'],
                'formdate' => $mcrow['formdate'],
                'todate' => $mcrow['todate'],
                'requestleaveforhalfday' => $mcrow['requestleaveforhalfday'],
                'leavetype' => $mcrow['leavetype'],
                'reason' => $mcrow['reason'],
                'image_url' => $img_url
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

header("Content-Type:application/json");
echo json_encode($response);
exit();
