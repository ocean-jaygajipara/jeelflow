<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
// $response['request_data'] = $_REQUEST;
foreach($_REQUEST as $key => $value){
    $response[$key] = $value;
}

try {
    // extract($_POST);

    $login_id = (LOGIN_ID) ? LOGIN_ID : null;
    $company_id = $_POST['company_id'];
    (empty($login_id) && isset($_POST['login_id'])) ? $login_id = $_POST['login_id'] : null;
    (isset($_POST['inquiry_assigned_to_id']) && !empty($_POST['inquiry_assigned_to_id'])) ? $inquiry_assigned_to_id = $_POST['inquiry_assigned_to_id'] : null;
    (isset($_POST['inquiry_ids']) && !empty($_POST['inquiry_ids'])) ? $inquiry_ids = $_POST['inquiry_ids'] : null;

    if (empty($login_id) && isset($_POST['login_id'])) {
        $required_fields = [
            'login_id',
            'company_id',
            'inquiry_ids',
            'inquiry_assigned_to_id'
        ];

        $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

        // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
        if (!$companyExist[0]->id) {
            $response['message'] = 'This company not exist.';
            goto gotoExit;
        }
    } else {
        $required_fields = [
            'inquiry_ids',
            'inquiry_assigned_to_id'
        ];
    }


    foreach ($required_fields as $field) {
        if (empty($_REQUEST[$field])) {
            $response['statusCode'] = '400';
            $response['message'] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
            goto gotoExit;
        }
    }


    // $customer_ids = explode(",", $customer_ids);
    // print_r($customer_ids);

    $updateQuery = "UPDATE `inquiry` SET inquiry_assigned_to_id = '" . $inquiry_assigned_to_id . "' WHERE id IN (" . $inquiry_ids . ")";
    $ai_db->aiQuery($updateQuery);

    $response['statusCode'] = "200";
    $response['message'] = "Team person assign successfully.";
    goto gotoExit;
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
header("Content-Type:application/json");
echo json_encode($response);
exit;
