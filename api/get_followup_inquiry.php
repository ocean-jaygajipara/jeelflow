<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

try {
    $company_id = trim($_POST['company_id']);

    if (empty($company_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Company ID is required';
        echo json_encode($response);
        exit;
    }

    // Get follow-up records
    $query = "SELECT *
              FROM followup 
              WHERE is_deleted = 'No' AND company_id = '$company_id' 
              ORDER BY id DESC";

    $rows = $ai_db->aiGetQuery($query);

    $followup_data = [];

    if (!empty($rows)) {
        foreach ($rows as $row) {
            $followup_data[] = array(
                'id' => $row['id'],
                'company_id' => $row['company_id'],
                'customer_id' => $row['customer_id'],
                'inquiry_id' => $row['inquiry_id'],
                'followup_reminder_date' => date("d-m-Y g:i A", strtotime($row['followup_reminder_date'])),
                'assign_to_id' => $row['assign_to_id'],
                'followup_through' => $row['followup_through'],
                'status' => $row['status'],
                'remark' => $row['remark'],
                'response' => $row['response'],
                'response_datetime' => date("d-m-Y g:i A", strtotime($row['response_datetime'])),
                'followup_action' => $row['followup_action'],
                'created_by_id' => $row['created_by_id'],
                'created_by' => $row['created_by'],
                'created_from' => $row['created_from'],
                'created_at' => date("d-m-Y g:i A", strtotime($row['created_at'])),
                'updated_at' => date("d-m-Y g:i A", strtotime($row['updated_at']))
            );
        }

        $response['statusCode'] = "200";
        $response['data'] = $followup_data;
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No Record Found";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

echo json_encode($response);
exit();
