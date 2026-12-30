<?php 

include('../root/config.php');

$action = $_POST['action'];

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

if($action == 'get_receipt_details') {
    $receipt_id = $_REQUEST['receipt_id'];
    $query = "SELECT sm.id AS sales_management_id, sm.sales_management_no, sm.sales_management_date, ac.remaining_amount FROM sales_management sm LEFT JOIN account_transaction ac ON sm.customer_id = ac.customer_id AND ac.id = (SELECT MAX(id) FROM account_transaction WHERE customer_id = sm.customer_id AND reference_id = sm.id) WHERE sm.sales_management_type = 'Invoice' AND sm.is_deleted = 'No' AND sm.id = $receipt_id ORDER BY sm.id DESC";
    $result = $ai_db->aiGetQuery($query);
    echo json_encode($result[0]);  
    exit;
}

if ($action === 'get_receipts') {
    $receipt_type = $_REQUEST['receipt_type'];
    $customer_id = $_REQUEST['customer_id'];

    if($receipt_type == 'Invoice') {
        $query = "SELECT sm.id AS sales_management_id, sm.sales_management_no, sm.sales_management_date, ac.remaining_amount FROM sales_management sm LEFT JOIN account_transaction ac ON sm.customer_id = ac.customer_id AND ac.id = (SELECT MAX(id) FROM account_transaction WHERE customer_id = sm.customer_id AND reference_id = sm.id) WHERE sm.sales_management_type = 'Invoice' AND sm.is_deleted = 'No' AND sm.customer_id = $customer_id AND ac.remaining_amount != 0 ORDER BY sm.id DESC";
        $result = $ai_db->aiGetQueryObj($query);
        $options = '<option value="">Select Invoice</option>';
        foreach ($result as $row) {
            $options .= "<option value='{$row->sales_management_id}'>({$row->sales_management_no})-({$row->sales_management_date})-({$row->remaining_amount})</option>";
        }
    }
    echo $options;
}
