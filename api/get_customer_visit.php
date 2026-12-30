<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';


// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

try {

    $login_id = trim($_POST['login_id']);
    $company_id = trim($_POST['company_id']);

    $current_date = date("Y-m-d");

    $customer_id = trim($_POST['customer_id']);

    if (empty($login_id)) {
        $response['message'] = 'Login Id is required';
        goto gotoExit;
    }

    // if (empty($customer_id)) {
    //     $response['statusCode'] = '400';
    //     $response['message'] = 'Customer id is required';
    //     goto gotoExit;
    // }

    if (empty($company_id)) {
        $response['statusCode'] = '400';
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

    $query =  "SELECT * FROM customer_visit  WHERE is_deleted = 'No' AND company_id = '" . $company_id . "'";
    if (!empty($customer_id)) {
        $query .= "AND customer_id = '" . $customer_id . "'";
    } else {
        $query .= "AND date(date_of_visit) = '" . $current_date . "'";
    }
    $query .= "AND team_id = '" . $login_id . "'";

    $row = $ai_db->aiGetQuery($query);
    $url_company = $ai_core->aiGetValue("company", "app_main_url", "id", $company_id);

    $visit_data = [];

    if (count($row) > 0) {
        foreach ($row as $visit) {

            $image_url = !empty($visit['image']) ? $url_company . '/uploads/customer_visit/' . $visit['image'] : '';
            $exit_image_url = !empty($visit['exit_image']) ? $url_company . '/uploads/customer_visit/' . $visit['exit_image'] : '';
            $visit_data[] = array(
                'id' => $visit['id'],
                'company_id' => $visit['company_id'],
                'customer_name' => $ai_core->aiGetValue("customer", "customer_name", "id", $visit['customer_id']),
                'latitude' => $visit['latitude'],
                'team_id' => $visit['login_id'],
                'longitude' => $visit['longitude'],
                'date_of_visit' => date("d-m-Y h:i A", strtotime($visit['date_of_visit'])),
                'person_name' => $visit['person_name'],
                'visit_status' => $visit['visit_status'],
                'location' => $visit['location'],
                'image' => $visit['image'],
                'image_full_path' => $image_url,
                'exit_latitude' => $visit['exit_latitude'],
                'exit_longitude' => $visit['exit_longitude'],
                'exit_location' => $visit['exit_location'],
                'exit_image' => $visit['exit_image'],
                'exit_image_full_path' => $exit_image_url,
                'remark' => $visit['remark'],
                'created_at' => date("d-m-Y h:i A", strtotime($visit['created_at']))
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

gotoExit:
header("Content-Type:application/json");
echo json_encode($response);
exit;
