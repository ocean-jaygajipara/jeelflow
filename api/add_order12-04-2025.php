<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

try {
    $headers = getallheaders();

    // Read the raw POST body
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    $company_id = $data['company_id'];
    $sales_order_id = $data['sales_order_id'];
    $quotation_id = $data['quotation_id'];
    $invoice_id = $data['invoice_id'];
    $order_dispatch_id = $data['order_dispatch_id'];
    $customer_id = $data['customer_id'];
    $term_condition_id  = $data['term_condition_id'];
    $person_name = $data['person_name'];
    $phone = $data['phone'];
    $state_id  = $data['state_id'];
    $state = $data['state'];
    $gst_no  = $data['gst_no '];
    $address = $data['address'];
    $shipping_address = $data['shipping_address'];
    $billing_address = $data['billing_address'];
    $sales_management_date = $data['sales_management_date'];
    $sales_management_no = $data['sales_management_no'];
    $transport_by = $data['transport_by'];
    $transport_detail = $data['transport_detail'];
    $expected_dispatch_date = $data['expected_dispatch_date'];
    $cash_discount_percentage = $data['cash_discount_percentage'];
    $cash_discount_amount = $data['cash_discount_amount'];
    $additional_discount_percentage = $data['additional_discount_percentage'];
    $additional_discount_amount = $data['additional_discount_amount'];
    $packing_forwarding_charge = $data['packing_forwarding_charge'];
    $transport = $data['transport'];
    $total_taxable = $data['total_taxable'];
    $is_gst_applicable = $data['is_gst_applicable'];
    $gst_amount = $data['gst_amount'];
    $is_tcs_applicable = $data['is_tcs_applicable'];
    $tcs_amount = $data['tcs_amount'];
    $round_off = $data['round_off'];
    $grand_total = $data['grand_total'];
    $master_quantity = $data['master_quantity'];
    $master_amount = $data['master_amount'];
    $master_taxable_amount = $data['master_taxable_amount'];
    $master_gst_amount = $data['master_gst_amount'];
    $master_sub_total = $data['master_sub_total'];
    $term_and_condition = $data['term_and_condition'];
    $regards = $data['regards'];
    $notes = $data['notes'];
    $sales_management_type = $data['sales_management_type'];
    $created_by_id = $data['created_by_id'];
    $status = '6';
    $is_deleted = 'No';
    $created_at = date("Y-m-d H:i:s");

    $required_fields = [
        'company_id',
        'customer_id',
        'person_name',
        'phone',
        'state_id',
        'state',
        'gst_no',
        'address',
        'shipping_address',
        'billing_address',
        'sales_management_date',
        'sales_management_no',
        'expected_dispatch_date',
        'cash_discount_percentage',
        'cash_discount_amount',
        'additional_discount_percentage',
        'additional_discount_amount',
        'packing_forwarding_charge',
        'transport',
        'total_taxable',
        'is_gst_applicable',
        'gst_amount',
        'is_tcs_applicable',
        'tcs_amount',
        'round_off',
        'grand_total',
        'master_quantity',
        'master_amount',
        'master_taxable_amount',
        'master_gst_amount',
        'master_sub_total',
        'term_and_condition',
        'regards',
        'notes',
        'sales_management_type',
        'created_by_id',
    ];

    foreach ($required_fields as $field) {
        if (empty($data[$field])) {
            $response['statusCode'] = '400';
            $response['message'] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
            echo json_encode($response);
            exit;
        }
    }

    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        echo json_encode($response);
        exit;
    }

    $query = "
        INSERT INTO sales_management SET
            company_id = '$company_id',
            sales_order_id = '$sales_order_id',
            quotation_id = '$quotation_id',
            invoice_id = '$invoice_id',
            order_dispatch_id = '$order_dispatch_id',
            customer_id = '$customer_id',
            term_condition_id = '$term_condition_id',
            person_name = '$person_name',
            phone = '$phone',
            state_id = '$state_id',
            state = '$state',
            gst_no = '$gst_no',
            address = '$address',
            shipping_address = '$shipping_address',
            billing_address = '$billing_address',
            sales_management_date = '$sales_management_date',
            sales_management_no = '$sales_management_no',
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
            sales_management_type = '$sales_management_type',
            created_by_id = '$created_by_id',
            created_by_type = '$created_by_type',
            status = '$status',
            is_deleted = '$is_deleted',
            created_at = '$created_at'
    ";
    $ai_db->aiQuery($query);

    $last_id = $ai_db->aiLastInsert();

    foreach ($data['product_items'] as $row_product) {

        $product_id = $row_product['product_id'];
        $product_price_id = $row_product['product_price_id'];
        $product_name = $row_product['product_name'];
        $product_desc = $row_product['product_description'];
        $item_id = $row_product['item_id'];
        $hsn_code = $row_product['hsn_code'];
        $box = $row_product['box'];
        $bag = $row_product['bag'];
        $loose = $row_product['loose'];
        $unit = $row_product['unit'];
        $qty = $row_product['qty'];
        $price = $row_product['price'];
        $discount_flat = isset($row_product['discount_flat']) ? $row_product['discount_flat'] : 0;
        $discount_percentage = isset($row_product['discount_percentage']) ? $row_product['discount_percentage'] : 0;
        $rate_in_amount = isset($row_product['rate_in_amount']) ? $row_product['rate_in_amount'] : 0;
        $amount = isset($row_product['amount']) ? $row_product['amount'] : 0;
        $taxable_amount = isset($row_product['taxable_amount']) ? $row_product['taxable_amount'] : 0;
        $gst_amount = isset($row_product['gst_amount']) ? $row_product['gst_amount'] : 0;
        $sub_total = isset($row_product['subtotal']) ? $row_product['subtotal'] : 0;
        $gst_in_percentage = isset($row_product['gst_in_percentage']) ? $row_product['gst_in_percentage'] : 0;

        $query = "
            insert into sales_management_items set
            company_id = '" . $company_id . "',
            sales_management_id = '" . $last_id . "',
            product_id = '" . $product_id . "',
            product_price_id = '" . $product_price_id . "',
            quotation_item_id = '" . $item_id . "',
            display_order = '" . $display_order . "',
            product_name = '" . $product_name . "',
            product_description = '" . $product_desc . "',
            hsn_code = '" . $hsn_code . "',
            box = '" . $box . "',
            gst_in_percentage = '" . $gst_in_percentage . "',
            bag = '" . $bag . "',
            loose = '" . $loose . "',
            unit = '" . $unit . "',
            quantity = '" . $qty . "',
            remaining_quantity = '" . $qty . "',
            price_in_amount = '" . $price . "',
            discount_flat = '" . $discount_flat . "',
            discount_percentage = '" . $discount_percentage . "',
            rate_in_amount = '" . $rate_in_amount . "',
            amount = '" . $amount . "',
            taxable_amount = '" . $taxable_amount . "',
            gst_amount = '" . $gst_amount . "',
            sub_total = '" . $sub_total . "',
            sales_management_items_type = '" . $sales_management_type . "',
            created_at = '" . date('Y-m-d H:i:s') . "',
            updated_at = '" . date('Y-m-d H:i:s') . "'
        ";
        $ai_db->aiQuery($query);
    }

    $response['statusCode'] = "200";
    $response['message'] = "record added successfully";
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

echo json_encode($response);
