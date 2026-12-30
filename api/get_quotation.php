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
        print_r($_POST);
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
                   WHERE company_id = '$company_id' AND sales_management_type = 'Quotation' AND is_deleted='No' AND created_by_id = '$login_id' and created_by_type = 'TEAM'";
    $totalResult = $ai_db->aiGetQuery($totalQuery);
    $totalRecords = $totalResult[0]['total'];
    $totalPages = ceil($totalRecords / $limit);

    // Get paginated data
    $query = "SELECT * FROM `sales_management` 
              WHERE company_id = '$company_id' AND sales_management_type = 'Quotation' AND is_deleted='No' AND created_by_id = '$login_id' and created_by_type = 'TEAM'
              ORDER BY id DESC 
              LIMIT $limit OFFSET $offset";
    $row = $ai_db->aiGetQuery($query);

    $arr = [];

    if (count($row) > 0) {
        foreach ($row as $quotation) {
            $item_query = "SELECT * FROM `sales_management_items` 
                           WHERE sales_management_id = '" . $quotation['id'] . "' 
                           AND sales_management_items_type = 'Quotation' AND is_deleted = 'No' 
                           ORDER BY id ASC";
            $item_rows = $ai_db->aiGetQuery($item_query);

            $items_arr = [];
            foreach ($item_rows as $items) {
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
                    'sales_management_items_type' => $items['sales_management_items_type'], // fixed key
                );
            }

            $arr[] = array(
                'id' => $quotation['id'],
                'company_id' => $quotation['company_id'],
                'customer_id' => $quotation['customer_id'],
                'term_condition_id' => $quotation['term_condition_id'],
                'person_name' => $quotation['person_name'],
                'phone' => $quotation['phone'],
                'state_id' => $quotation['state_id'],
                'state_name' => $ai_core->aiGetValue("state", "state_name", "id", $quotation['state_id']),
                'price_list_id' => $quotation['price_list_id'],
                'price_list_name' => $quotation['price_list_name'],
                'gst_no' => $quotation['gst_no'],
                'address' => $quotation['address'],
                'billing_address' => $quotation['billing_address'],
                'shipping_address' => $quotation['shipping_address'],
                'sales_management_date' => date("d-m-Y", strtotime($quotation['sales_management_date'])),
                'sales_management_no' => $quotation['sales_management_no'],
                'transport_by_id' => $quotation['transport_by'],
                'transport_detail_id' => $quotation['transport_detail'],
                'expected_dispatch_date' => date("d-m-Y", strtotime($quotation['expected_dispatch_date'])),
                'cash_discount_percentage' => $quotation['cash_discount_percentage'],
                'cash_discount_amount' => $quotation['cash_discount_amount'],
                'additional_discount_percentage' => $quotation['additional_discount_percentage'],
                'additional_discount_amount' => $quotation['additional_discount_amount'],
                'packing_forwarding_charge' => $quotation['packing_forwarding_charge'],
                'transport_charge' => $quotation['transport'],
                'total_taxable' => $quotation['total_taxable'],
                'is_gst_applicable' => $quotation['is_gst_applicable'],
                'gst_amount' => $quotation['gst_amount'],
                'is_tcs_applicable' => $quotation['is_tcs_applicable'],
                'tcs_amount' => $quotation['tcs_amount'],
                'round_off' => $quotation['round_off'],
                'grand_total' => $quotation['grand_total'],
                'master_quantity' => $quotation['master_quantity'],
                'master_amount' => $quotation['master_amount'],
                'master_taxable_amount' => $quotation['master_taxable_amount'],
                'master_gst_amount' => $quotation['master_gst_amount'],
                'master_sub_total' => $quotation['master_sub_total'],
                'term_and_condition' => $quotation['term_and_condition'],
                'regards' => $quotation['regards'],
                'notes' => $quotation['notes'],
                'sales_management_type' => $quotation['sales_management_type'],
                'created_by_id' => $quotation['created_by_id'],
                'created_by_type' => $quotation['created_by_type'],
                'status' => $quotation['status'],
                'status_name' => $ai_core->aiGetValue("status_master", "status_name", "id", $quotation['status']),
                'quotation_product_items' => convertNullToEmptyString($items_arr),
            );
        }

        $response['statusCode'] = "200";
        $response['message'] = "Get Quotation List";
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
