<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';


try {
    $company_id = trim($_POST['company_id']);
    $expense_category_id = trim($_POST['expense_category_id']);
    $login_id = trim($_POST['login_id']);



    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    if (empty($login_id)) {
        $response['message'] = 'Login id is required';
        goto gotoExit;
    }

    if (empty($expense_category_id)) {
        $response['message'] = 'Expense Category id is required';
        goto gotoExit;
    }

    $query = "SELECT * FROM `expense_sub_category` where company_id = '" . $company_id . "' AND expense_category_id = '" . $expense_category_id . "' AND  sales_executive='" . $login_id . "' AND status = 'Active' AND is_deleted='No' ORDER BY `id` DESC";
    $row = $ai_db->aiGetQuery($query);

    $arr = [];
    if (count($row) > 0) {
        foreach ($row as $mcrow) {
            $arr[] = array(
                "id" => $mcrow['id'],
                "expense_category_id" => $mcrow['expense_category_id'],
                "expense_sub_category_name" => $mcrow['expense_sub_category_name'],
                "select_type" => $mcrow['select_type'],
            );
        }
        $response['statusCode'] = "200";
        $response['get_expence_sub_category'] = $arr;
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
