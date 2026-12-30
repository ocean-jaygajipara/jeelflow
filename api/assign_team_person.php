<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

try {
    $login_id = (LOGIN_ID) ? LOGIN_ID : null;
    $company_id = $_POST['company_id'];
    (empty($login_id) && isset($_POST['login_id'])) ? $login_id = $_POST['login_id'] : null;
    (isset($_POST['assign_team_person_id']) && !empty($_POST['assign_team_person_id'])) ? $assign_team_person_id = $_POST['assign_team_person_id'] : null;
    (isset($_POST['customer_ids']) && !empty($_POST['customer_ids'])) ? $customer_ids = $_POST['customer_ids'] : null;
    // extract($_POST);

    if (empty($login_id) && isset($_POST['login_id'])) {
        $required_fields = [
            'login_id',
            'company_id',
            'customer_ids',
            'assign_team_person_id'
        ];

        $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

        // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
        if (!$companyExist[0]->id) {
            $response['message'] = 'This company not exist.';
            goto gotoExit;
        }
    } else {

        $required_fields = [
            'customer_ids',
            'assign_team_person_id'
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

    $updateQuery = "UPDATE `customer` SET team_person_id = '" . $assign_team_person_id . "' WHERE id IN (" . $customer_ids . ")";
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
