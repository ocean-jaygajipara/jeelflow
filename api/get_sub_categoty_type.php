<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';


try {
    $expense_category_id = trim($_POST['expense_category_id']);
    $expense_sub_category_id = trim($_POST['expense_sub_category_id']);
    $select_type = trim($_POST['select_type']);

    if (empty($expense_category_id)) {
        $response['message'] = 'Expense Category id is required';
        goto gotoExit;
    }

    if (empty($expense_sub_category_id)) {
        $response['message'] = 'Expense sub Category id is required';
        goto gotoExit;
    }

    if (empty($select_type)) {
        $response['message'] = 'Expense sub Category type is required';
        goto gotoExit;
    }

    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }

    $query = "SELECT * FROM `expense_sub_category` where expense_category_id = '" . $expense_category_id . "' AND id = '" . $expense_sub_category_id . "' AND status = 'Active' AND is_deleted='No' ORDER BY `id` DESC";
    $row = $ai_db->aiGetQuery($query);

    $arr = [];
    if (count($row) > 0 && $select_type == "food") {
        // foreach ($row as $mcrow) {
        //     $arr[] = array(
        //         "select_type" => $mcrow['select_type'],
        //         "price" => $mcrow['price'],
        //     );
        // }
        $response['statusCode'] = "200";
        $response['select_type'] = $row[0]['select_type'];
        $response['price'] = $row[0]['price'];
        $response['get_expence_sub_category_type'] = $arr;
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
