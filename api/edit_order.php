<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

try {
    $headers = getallheaders();

    // Read the raw POST body
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    $required_fields = [
        'order_id',
        'login_id',
        'company_id',
        'customer_id',
        'person_name',
        'phone',
        'address',
    ];

    foreach ($required_fields as $field) {
        if (empty($data[$field])) {
            $response['statusCode'] = '400';
            $response['message'] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
            goto returnResponse;
        }
    }

    // if (isset($data['product_items']) && empty($data['product_items']) && count($data['product_items']) < 1) {
    //     $response['statusCode'] = '400';
    //     $response['message'] = 'Minimum one product is required';
    //     goto returnResponse;
    // }


    $produt_required_fields = [
        'grand_total',
        'master_quantity',
        'master_amount',
        'master_taxable_amount',
        'master_gst_amount',
        'master_sub_total'
    ];

    foreach ($produt_required_fields as $field) {
        if (empty($data[$field])) {
            $response['statusCode'] = '400';
            $response['message'] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
            goto returnResponse;
        }
    }


    $id = $data['order_id'];
    $login_id = $data['login_id'];
    $company_id = $data['company_id'];
    $customer_id = $data['customer_id'];
    $term_condition_id  = $data['term_condition_id'];
    $person_name = $data['person_name'];
    $phone = $data['phone'];
    $state_id  = $data['state_id'];
    $gst_no  = $data['gst_no'];
    $price_list_id = $data['price_list_id'];
    $address = $data['address'];
    $shipping_address = $data['shipping_address'] ?? '';
    $billing_address = $data['billing_address'] ?? '';
    $transport_by = $data['transport_by_id'] ?? '';
    $transport_detail = $data['transport_detail_id'] ?? '';
    $expected_dispatch_date = $data['expected_dispatch_date'] ?? '';
    $cash_discount_percentage = $data['cash_discount_percentage'] ?? 0;
    $cash_discount_amount = $data['cash_discount_amount'] ?? 0.00;
    $additional_discount_percentage = $data['additional_discount_percentage'] ?? 0;
    $additional_discount_amount = $data['additional_discount_amount'] ?? 0.00;
    $packing_forwarding_charge = $data['packing_forwarding_charge'] ?? 0.00;
    $transport = $data['transport_charge'] ?? 0.00;
    $total_taxable = $data['total_taxable'] ?? 0.00;
    $is_gst_applicable = $data['is_gst_applicable'];
    $gst_amount = $data['gst_amount'] ?? 0.00;
    $is_tcs_applicable = $data['is_tcs_applicable'];
    $tcs_amount = $data['tcs_amount'] ?? 0.00;
    $round_off = $data['round_off'] ?? 0.00;
    $grand_total = $data['grand_total'] ?? 0.00;
    $master_quantity = $data['master_quantity'] ?? 0;
    $master_amount = $data['master_amount'] ?? 0.00;
    $master_taxable_amount = $data['master_taxable_amount'] ?? 0.00;
    $master_gst_amount = $data['master_gst_amount'] ?? 0.00;
    $master_sub_total = $data['master_sub_total'] ?? 0.00;
    $term_and_condition = $data['term_and_condition'] ?? '';
    $regards = $data['regards'] ?? '';
    $notes = $data['notes'] ?? '';
    $status = '1';
    $is_deleted = 'No';


    $state_name = $ai_core->aiGetValue("state", "state_name", "id", $state_id);
    $price_list_name = $ai_core->aiGetValue("pricelist", "price_list_name", "id", $price_list_id);
    $type = "Order";



    $query = "
        UPDATE sales_management SET
            company_id = '$company_id',
            customer_id = '$customer_id',
            term_condition_id = '$term_condition_id',
            person_name = '$person_name',
            phone = '$phone',
            state_id = '$state_id',
            state = '$state_name',
            gst_no = '$gst_no',
            price_list_id = '$price_list_id',
            price_list_name = '$price_list_name',
            address = '$address',
            shipping_address = '$shipping_address',
            billing_address = '$billing_address',
            transport_by = '$transport_by',
            transport_detail = '$transport_detail',
            expected_dispatch_date = '$expected_dispatch_date',
            cash_discount_percentage = '$cash_discount_percentage',
            cash_discount_amount = '$cash_discount_amount',
            additional_discount_percentage = '$additional_discount_percentage',
            additional_discount_amount = '$additional_discount_amount',
            packing_forwarding_charge = '$packing_forwarding_charge',
            transport = '$transport',
            total_taxable = '$total_taxable',
            is_gst_applicable = '$is_gst_applicable',
            gst_amount = '$gst_amount',
            is_tcs_applicable = '$is_tcs_applicable',
            tcs_amount = '$tcs_amount',
            round_off = '$round_off',
            grand_total = '$grand_total',
            master_quantity = '$master_quantity',
            master_amount = '$master_amount',
            master_taxable_amount = '$master_taxable_amount',
            master_gst_amount = '$master_gst_amount',
            master_sub_total = '$master_sub_total',
            term_and_condition = '$term_and_condition',
            regards = '$regards',
            notes = '$notes',
            sales_management_type = '$type',
            created_by_id = '$login_id',
            status = '$status',
            created_from = 'App'
        WHERE id = '$id'
    ";
    $ai_db->aiQuery($query);


    foreach ($data['product_items'] as $index => $row_product) {

        $product_id = $row_product['product_id'] ?? '';
        $product_price_id = $row_product['product_price_id'] ?? '';
        $price_list_product_id = $row_product['price_list_product_id'] ?? '';
        $display_order = $row_product['display_order'] ?? '';
        $product_name = isset($row_product['product_name']) ? addslashes($row_product['product_name']) : '';
        $product_description = $row_product['product_description'] ?? '';
        $hsn_code = $row_product['hsn_code'] ?? '';
        $box = $row_product['box'] ?? 0;
        $bag = $row_product['bag'] ?? 0;
        $loose = $row_product['loose'] ?? 0;
        $unit = $row_product['unit'] ?? '';
        $quantity = $row_product['quantity'] ?? 0;
        $price = $row_product['price'] ?? 0.00;
        $discount_flat = isset($row_product['discount_flat']) ? $row_product['discount_flat'] : 0.00;
        $discount_percentage = isset($row_product['discount_percentage']) ? $row_product['discount_percentage'] : 0;
        $rate_in_amount = isset($row_product['rate_in_amount']) ? $row_product['rate_in_amount'] : 0.00;
        $amount = isset($row_product['amount']) ? $row_product['amount'] : 0.00;
        $taxable_amount = isset($row_product['taxable_amount']) ? $row_product['taxable_amount'] : 0.00;
        $gst_in_percentage = isset($row_product['gst_in_percentage']) ? $row_product['gst_in_percentage'] : 0;
        $gst_amount = isset($row_product['gst_amount']) ? $row_product['gst_amount'] : 0.00;
        $sub_total = isset($row_product['subtotal']) ? $row_product['subtotal'] : 0.00;

        $order_item_id = $row_product['order_product_item_id'] ?? '';
        $order_product_item_name = $row_product['order_product_item_name'] ?? '';

        if ($quantity <= 0 || $price <= 0.00) {
            $response['statusCode'] = '400';
            $response['message'] = "Product at index $index has invalid quantity or price. Both must be greater than zero.";
            goto returnResponse;
        }

        if (empty($order_item_id)) {
            $query = "
                insert into sales_management_items set
                company_id = '" . $company_id . "',
                sales_management_id = '" . $id . "',
                product_id = '" . $product_id . "',
                product_price_id = '" . $product_price_id . "',
                price_list_product_id = '" . $price_list_product_id . "',
                display_order = '" . $display_order . "',
                product_name = '" . $product_name . "',
                product_description = '" . $product_description . "',
                hsn_code = '" . $hsn_code . "',
                box = '" . $box . "',
                bag = '" . $bag . "',
                loose = '" . $loose . "',
                unit = '" . $unit . "',
                quantity = '" . $quantity . "',
                price_in_amount = '" . $price . "',
                discount_flat = '" . $discount_flat . "',
                discount_percentage = '" . $discount_percentage . "',
                rate_in_amount = '" . $rate_in_amount . "',
                amount = '" . $amount . "',
                taxable_amount = '" . $taxable_amount . "',
                gst_in_percentage = '" . $gst_in_percentage . "',
                gst_amount = '" . $gst_amount . "',
                sub_total = '" . $sub_total . "',
                sales_management_items_type = '" . $type . "'";
            $ai_db->aiQuery($query);
        } else {
            $query = "
                UPDATE sales_management_items set
                company_id = '" . $company_id . "',
                sales_management_id = '" . $id . "',
                product_id = '" . $product_id . "',
                product_price_id = '" . $product_price_id . "',
                price_list_product_id = '" . $price_list_product_id . "',
                display_order = '" . $display_order . "',
                product_name = '" . $product_name . "',
                product_description = '" . $product_description . "',
                hsn_code = '" . $hsn_code . "',
                box = '" . $box . "',
                bag = '" . $bag . "',
                loose = '" . $loose . "',
                unit = '" . $unit . "',
                quantity = '" . $quantity . "',
                price_in_amount = '" . $price . "',
                discount_flat = '" . $discount_flat . "',
                discount_percentage = '" . $discount_percentage . "',
                rate_in_amount = '" . $rate_in_amount . "',
                amount = '" . $amount . "',
                taxable_amount = '" . $taxable_amount . "',
                gst_in_percentage = '" . $gst_in_percentage . "',
                gst_amount = '" . $gst_amount . "',
                sub_total = '" . $sub_total . "',
                sales_management_items_type = '" . $type . "'
                WHERE id = '" . $order_item_id . "'
            ";
            $ai_db->aiQuery($query);
        }
    }

    $response['statusCode'] = "200";
    $response['message'] = "Order updated successfully";
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}
returnResponse:
gotoExit:


header('Content-Type: application/json; charset=utf-8');
http_response_code($response['statusCode']);

echo json_encode($response);
