<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';


try {
    $company_id = trim($_POST['company_id']);

    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    $query = "SELECT * FROM `expence_category` where company_id = '" . $company_id . "' AND status = 'Active' AND is_deleted='No' ORDER BY `id` DESC";
    $row = $ai_db->aiGetQuery($query);

    $arr = [];
    if (count($row) > 0) {
        foreach ($row as $mcrow) {
            $arr[] = array(
                "id" => $mcrow['id'],
                "expense_category_name" => $mcrow['expense_category_name'],
            );
        }
        $response['statusCode'] = "200";
        $response['get_expence_category'] = $arr;
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No record available";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
echo json_encode($response);
exit;
