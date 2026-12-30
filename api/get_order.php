<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    $response['statusCode'] = '400';
    $response['message'] = 'Invalid request method';
    goto gotoExit;
}

try {
    $login_id = trim($_POST['login_id']);
    $company_id = trim($_POST['company_id']);
    $page = isset($_POST['page']) && is_numeric($_POST['page']) && $_POST['page'] > 0 ? (int)$_POST['page'] : 1;
    $limit = isset($_POST['limit']) && is_numeric($_POST['limit']) && $_POST['limit'] > 0 ? (int)$_POST['limit'] : 10;
    $offset = ($page - 1) * $limit;

    if (empty($login_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Login ID is required';
        goto gotoExit;
    }

    if (empty($company_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Company ID is required';
        goto gotoExit;
    }



    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE status = 'Active' AND id = $company_id LIMIT 1");

    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }

    // Get total record count for pagination
    $totalQuery = "SELECT COUNT(*) as total FROM `sales_management` 
                   WHERE company_id = '$company_id' AND sales_management_type = 'Order' AND is_deleted='No' AND created_by_id = '$login_id' and created_by_type = 'TEAM'";
    $totalResult = $ai_db->aiGetQuery($totalQuery);
    $totalRecords = $totalResult[0]['total'];
    $totalPages = ceil($totalRecords / $limit);

    // Get paginated data
    $query = "SELECT * FROM `sales_management` 
              WHERE company_id = '$company_id' AND sales_management_type = 'Order' AND is_deleted='No' AND created_by_id = '$login_id' and created_by_type = 'TEAM'
              ORDER BY id DESC 
              LIMIT $limit OFFSET $offset";
    $orders_result = $ai_db->aiGetQuery($query);


    $arr = [];

    if (count($orders_result) > 0) {
        foreach ($orders_result as $order) {
            $item_query = "SELECT * FROM `sales_management_items` 
                           WHERE sales_management_id = '" . $order['id'] . "' 
                           AND sales_management_items_type = 'Order' AND is_deleted = 'No'
                           ORDER BY id ASC";
            $items_result = $ai_db->aiGetQuery($item_query);

            $items_arr = [];
            foreach ($items_result as $items) {
                $items_arr[] = array(
                    'id' => $items['id'],
                    'product_id' => $items['product_id'],
                    'product_price_id' => $items['product_price_id'],
                    'price_list_product_id' => $items['price_list_product_id'],
                    'product_name' => $items['product_name'],
                    'product_description' => $items['product_description'],
                    'hsn_code' => $items['hsn_code'],
                    'box' => $items['box'],
                    'bag' => $items['bag'],
                    'loose' => $items['loose'],
                    'unit' => $items['unit'],
                    'quantity' => $items['quantity'],
                    'remaining_quantity' => $items['remaining_quantity'],
                    'price' => $items['price_in_amount'],
                    'discount_flat' => $items['discount_flat'],
                    'discount_percentage' => $items['discount_percentage'],
                    'rate_in_amount' => $items['rate_in_amount'],
                    'amount' => $items['amount'],
                    'taxable_amount' => $items['taxable_amount'],
                    'gst_in_percentage' => $items['gst_in_percentage'],
                    'gst_amount' => $items['gst_amount'],
                    'sub_total' => $items['sub_total'],
                    'sales_management_items_type' => $items['sales_management_items_type'],
                );
            }

            $arr[] = array(
                'id' => $order['id'],
                'company_id' => $order['company_id'],
                'customer_id' => $order['customer_id'],
                'term_condition_id' => $order['term_condition_id'],
                'person_name' => $order['person_name'],
                'phone' => $order['phone'],
                'state_id' => $order['state_id'],
                'state_name' => $ai_core->aiGetValue("state", "state_name", "id", $quotation['state_id']),
                'price_list_id' => $quotation['price_list_id'],
                'price_list_name' => $quotation['price_list_name'],
                'gst_no' => $order['gst_no'],
                'address' => $order['address'],
                'billing_address' => $order['billing_address'],
                'shipping_address' => $order['shipping_address'],
                'sales_management_date' => date("d-m-Y", strtotime($order['sales_management_date'])),
                'sales_management_no' => $order['sales_management_no'],
                'transport_by_id' => $order['transport_by'],
                'transport_detail_id' => $order['transport_detail'],
                'expected_dispatch_date' => date("d-m-Y", strtotime($order['expected_dispatch_date'])),
                'cash_discount_percentage' => $order['cash_discount_percentage'],
                'cash_discount_amount' => $order['cash_discount_amount'],
                'additional_discount_percentage' => $order['additional_discount_percentage'],
                'additional_discount_amount' => $order['additional_discount_amount'],
                'packing_forwarding_charge' => $order['packing_forwarding_charge'],
                'transport_charge' => $order['transport'],
                'total_taxable' => $order['total_taxable'],
                'is_gst_applicable' => $order['is_gst_applicable'],
                'gst_amount' => $order['gst_amount'],
                'is_tcs_applicable' => $order['is_tcs_applicable'],
                'tcs_amount' => $order['tcs_amount'],
                'round_off' => $order['round_off'],
                'grand_total' => $order['grand_total'],
                'master_quantity' => $order['master_quantity'],
                'master_amount' => $order['master_amount'],
                'master_taxable_amount' => $order['master_taxable_amount'],
                'master_gst_amount' => $order['master_gst_amount'],
                'master_sub_total' => $order['master_sub_total'],
                'term_and_condition' => $order['term_and_condition'],
                'regards' => $order['regards'],
                'notes' => $order['notes'],
                'sales_management_type' => $order['sales_management_type'],
                'created_by_id' => $order['created_by_id'],
                'created_by_type' => $order['created_by_type'],
                'status' => $order['status'],
                'status_name' => $ai_core->aiGetValue("status_master", "status_name", "id", $order['status']),
                'order_product_items' => convertNullToEmptyString($items_arr),
            );
        }

        $response['statusCode'] = "200";
        $response['message'] = "Get Order List";
        $response['data'] = convertNullToEmptyString($arr);
        $response['total_pages'] = $totalPages;
        $response['current_page'] = $page;
        $response['total_records'] = $totalRecords;
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No Records Found!";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
header("Content-Type:application/json");
http_response_code($response['statusCode']);

echo json_encode($response);
exit;
