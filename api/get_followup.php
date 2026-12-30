<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';

try {

    $per_page = trim($_POST['per_page']) ?? 10;
    $current_page = trim($_POST['current_page']);

    $company_id = trim($_POST['company_id']);
    $login_id = trim($_POST['login_id']);
    $type = trim($_POST['type']);

    if (empty($company_id)) {
        $response['message'] = 'Company ID is required';
        goto gotoExit;
    }

    if (empty($login_id)) {
        $response['message'] = 'Login User is required';
        goto gotoExit;
    }

    if (empty($type)) {
        $response['message'] = 'Type is required';
        goto gotoExit;
    }

    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }

    $query = "SELECT * FROM followup WHERE is_deleted = 'No' AND company_id = '" . $company_id . "' ";
    $query .= " AND  follow_up_type='" . $type . "' ";
    $query .= " AND (assign_to_id = '" . $login_id . "' OR  created_by_id = '" . $login_id . "') ";
    $query .= " ORDER BY id DESC ";
    if (isset($current_page) && $current_page >= 0 && $per_page) {
        $query .= " LIMIT " . $current_page * $per_page . ", $per_page";
    }

    $rows = $ai_db->aiGetQuery($query);

    $followup_data = [];

    if (!empty($rows)) {
        foreach ($rows as $row) {

            $temp = array(
                'id' => $row['id'],
                'inquiry_number' => $ai_core->aiGetValue("inquiry", "inquiry_number", "id", $row['inquiry_id']),
                'customer_id' => $row['customer_id'],
                'inquiry_id' => $row['inquiry_id'],
                'customer_name' =>  $ai_core->aiGetValue("inquiry", "customer_name", "id", $row['inquiry_id']),
                'remark' => $row['remark'],
                'response' => $row['response'],
                'response_datetime' => date("d-m-Y g:i A", strtotime($row['response_datetime'])),
                'created_at' => $row['created_at'],
                'followup_reminder_date' => date("d-m-Y g:i A", strtotime($row['followup_reminder_date'])),
                'status' => $ai_core->aiGetValue("followup_status", "followup_status_name", "id", $row['status']),
            );

            if ($row['follow_up_type'] == "customer") {
                $temp['customer_id'] = $row['customer_id'];
                $temp['customer_name'] = $ai_core->aiGetValue("customer", "customer_name", "id", $row['customer_id']);
            }

            $followup_data[] = $temp;
        }

        $response['statusCode'] = "200";
        $response['data'] = convertNullToEmptyString($followup_data);
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No Record Found";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}
gotoExit:
header("Content-Type:application/json");
echo json_encode($response);
exit;
