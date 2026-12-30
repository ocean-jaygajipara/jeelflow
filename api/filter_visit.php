<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

try {
    $customer_id = trim($_POST['customer_id']);
    $from_date = !empty($_POST['from_date']) ? date("Y-m-d", strtotime($_POST['from_date'])) : '';
    $to_date = !empty($_POST['to_date']) ? date("Y-m-d", strtotime($_POST['to_date'])) : '';

    // Get Company Main URL
    $query_company = "SELECT app_main_url FROM company WHERE is_deleted = 'No'";
    $companies = $ai_db->aiGetQuery($query_company);
    $company_map = !empty($companies) ? $companies[0]['app_main_url'] : '';

    $where = "is_deleted = 'No'";
    if (!empty($customer_id)) {
        $where .= " AND customer_id = '" . $customer_id . "'";
    }
    if (!empty($from_date) && !empty($to_date)) {
        $where .= " AND (
            created_at BETWEEN '" . $from_date . "' AND '" . $to_date . "'
        )";
    }

    $query = "SELECT * FROM customer_visit WHERE $where ORDER BY id DESC";
    $row = $ai_db->aiGetQuery($query);
    $visit_data = [];

    if (!empty($row)) {
        foreach ($row as $visit) {
            $image_full_path = !empty($visit['image']) ? $company_map . '/uploads/image/customer-visit/' . $visit['image'] : '';
            $exit_image_full_path = !empty($visit['exit_image']) ? $company_map . '/uploads/image/customer-visit/' . $visit['exit_image'] : '';

            $visit_data[] = array(
                'id' => $visit['id'],
                'company_id' => $visit['company_id'],
                'customer_id' => $visit['customer_id'],
                'team_id' => $visit['team_id'],
                'date_of_visit' => $visit['date_of_visit'],
                'person_name' => $visit['person_name'],
                'remark' => $visit['remark'],
                'latitude' => $visit['latitude'],
                'longitude' => $visit['longitude'],
                'image_url' => $image_full_path,
                'exit_latitude' => $visit['exit_latitude'],
                'exit_longitude' => $visit['exit_longitude'],
                'exit_location' => $visit['exit_location'],
                'exit_image_url' => $exit_image_full_path,
                'visit_status' => $visit['visit_status'],
                'created_at' => $visit['created_at'],
            );
        }

        $response['statusCode'] = "200";
        $response['data'] = convertNullToEmptyString($visit_data);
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
