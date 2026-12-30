<?php

include('../root/config.php');
$action = $_REQUEST['action'];

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

if ($action == 'get_company_wise_data') {
    $company_id = $_REQUEST['company_id'];
    $type = $_REQUEST['type'];

    if ($type == 'Purchase Order') {
        $sqlCustomer = "SELECT * FROM customer WHERE company_id = '" . $company_id . "' AND is_deleted = 'No' AND status = '1' AND flag = 'vendor' ORDER BY id DESC";
    } else {
        $sqlCustomer = "SELECT * FROM customer WHERE company_id = '" . $company_id . "' AND is_deleted = 'No' AND status = '1' AND flag = 'customer' ORDER BY id DESC";
    }

    $resultCustomer = $ai_db->aiGetQuery($sqlCustomer);

    $sqlTerms = "SELECT * FROM terms_condition WHERE company_id = '" . $company_id . "' AND is_deleted = 'No' AND status = 'Active' ORDER BY id DESC";
    $resultTerms = $ai_db->aiGetQuery($sqlTerms);

    $sqlTransport = "SELECT * FROM transport WHERE company_id = '" . $company_id . "' AND is_deleted = 'No' AND status = 'Active' ORDER BY id DESC";
    $resultTransport = $ai_db->aiGetQuery($sqlTransport);

    $sqlProduct = "SELECT pp.id as product_price_id, concat(pp.product_code,' - ',p.product_name,' - ',pv.variant_name) as final_name, p.* FROM product p LEFT JOIN product_pricing pp ON pp.product_id = p.id LEFT JOIN product_variant pv ON pv.id = pp.variant_id WHERE p.status = 'Active' AND p.company_id = '" . $company_id . "'";
    $resultProduct = $ai_db->aiGetQuery($sqlProduct);

    $response = [];
    $response['customer'] = $resultCustomer;
    $response['terms'] = $resultTerms;
    $response['transport'] = $resultTransport;
    $response['product'] = $resultProduct;
    echo json_encode($response);
    exit;
}

if ($action == 'create_invoice') {
    $company_id = $_REQUEST['company_id'];
    $type = $_REQUEST['type'];
    $customer_id = $_REQUEST['customer_id'];
    $term_condition_id = $_REQUEST['term_condition_id'];
    $person_name = $_REQUEST['person_name'];
    $phone = $_REQUEST['phone'];
    $state_id = $_REQUEST['state_id'];
    $state = $_REQUEST['state'];
    $gst_no = $_REQUEST['gst_no'];
    $address = $_REQUEST['address'];
    $shipping_address = $_REQUEST['shipping_address'];
    $billing_address = $_REQUEST['billing_address'];
    $sales_management_date = $_REQUEST['sales_management_date'];
    $sales_management_no = $_REQUEST['sales_management_no'];
    $transport_by = $_REQUEST['transport_by'];
    $transport_detail = $_REQUEST['transport_detail'];
    $expected_dispatch_date = $_REQUEST['expected_dispatch_date'];
    $cash_discount_percentage = $_REQUEST['cash_discount_percentage'];
    $additional_discount_percentage = $_REQUEST['additional_discount_percentage'];
    $packing_forwarding_charge = $_REQUEST['packing_forwarding_charge'];
    $cash_discount_amount = $_REQUEST['cash_discount_amount'];
    $additional_discount_amount = $_REQUEST['additional_discount_amount'];
    $transport = $_REQUEST['transport'];
    $total_taxable = $_REQUEST['total_taxable'];
    $gst_on_off_switch = isset($_REQUEST['gst_on_off_switch']) ? 'Yes' : 'No';
    $gst_amount = $_REQUEST['gst_amount'];
    $is_tcs_applicable = isset($_REQUEST['is_tcs_applicable']) ? 'Yes' : 'No';
    $round_off = $_REQUEST['round_off'];
    $grand_total = $_REQUEST['grand_total'];
    $term_and_condition = $_REQUEST['term_and_condition'];
    $regards = $_REQUEST['regards'];
    $notes = $_REQUEST['notes'];
    $master_quantity = $_REQUEST['master_quantity'];
    $master_amount = $_REQUEST['master_amount'];
    $master_taxable_amount = $_REQUEST['master_taxable_amount'];
    $master_gst_amount = $_REQUEST['master_gst_amount'];
    $master_sub_total = $_REQUEST['master_sub_total'];
    $price_list_id = $_REQUEST['price_list_id'];
    $price_list_name = $_REQUEST['price_list_name'];
    $id = $_REQUEST['id'];
    $tcs_amount = isset($_REQUEST['tcs_amount']) ? $_REQUEST['tcs_amount'] : 0;
    $status = 16;
    $created_by_id = $_SESSION['login_id'];
    $created_by_type = $_SESSION['login_type'];

    $isExistsRow = [];
    if ($sales_management_no != 'IN-XXX-XXX') {
        $isExistsSql = "select * from sales_management where sales_management_no = '" . $sales_management_no . "' and id != '" . $id . "' limit 1";
        $isExistsRow = $ai_db->aiGetQueryObj($isExistsSql);
    }

    if (count($isExistsRow) > 0) {
        echo json_encode(array('status' => 'error', 'message' => $type . ' already exists'));
        exit;
    }

    $query = "
        insert into sales_management set
        master_quantity = '" . $master_quantity . "',
        master_taxable_amount = '" . $master_taxable_amount . "',
        master_gst_amount = '" . $master_gst_amount . "',
        master_sub_total = '" . $master_sub_total . "',
        master_amount = '" . $master_amount . "',
        company_id = '" . $company_id . "',
        customer_id = '" . $customer_id . "',
        term_condition_id = '" . $term_condition_id . "',
        person_name = '" . $person_name . "',
        cash_discount_amount = '" . $cash_discount_amount . "',
        additional_discount_amount = '" . $additional_discount_amount . "',
        phone = '" . $phone . "',
        state_id = '" . $state_id . "',
        state = '" . $state . "',
        gst_no = '" . $gst_no . "',
        price_list_id = '" . $price_list_id . "',
        price_list_name = '" . $price_list_name . "',
        address = '" . $address . "',
        shipping_address = '" . $shipping_address . "',
        billing_address = '" . $billing_address . "',
        sales_management_date = '" . $sales_management_date . "',
        sales_management_no = '" . $sales_management_no . "',
        transport_by = '" . $transport_by . "',
        transport_detail = '" . $transport_detail . "',
        expected_dispatch_date = '" . $expected_dispatch_date . "',
        cash_discount_percentage = '" . $cash_discount_percentage . "',
        additional_discount_percentage = '" . $additional_discount_percentage . "',
        packing_forwarding_charge = '" . $packing_forwarding_charge . "',
        transport = '" . $transport . "',
        total_taxable = '" . $total_taxable . "',
        is_gst_applicable = '" . $gst_on_off_switch . "',
        gst_amount = '" . $gst_amount . "',
        is_tcs_applicable = '" . $is_tcs_applicable . "',
        round_off = '" . $round_off . "',
        grand_total = '" . $grand_total . "',
        term_and_condition = '" . $term_and_condition . "',
        regards = '" . $regards . "',
        notes = '" . $notes . "',
        sales_management_type = 'Invoice',
        status = '" . $status . "',
        order_dispatch_id = '" . $id . "',
        created_by_id = '" . $created_by_id . "',
        created_by_type = '" . $created_by_type . "',
        is_deleted = 'No',
        created_at = '" . date('Y-m-d H:i:s') . "',
        updated_at = '" . date('Y-m-d H:i:s') . "',
        tcs_amount = '" . $tcs_amount . "'
    ";
    $ai_db->aiQuery($query);
    $lastQuotationId = $ai_db->aiLastInsert();


    $idArray = explode(',', $id);

    // Sanitize the IDs to prevent SQL injection (assuming all are integers)
    $idArray = array_map('intval', $idArray);
    $idList = implode(',', $idArray);

    $sqlUpdate = "UPDATE sales_dispatch SET 
        invoice_id = '" . $lastQuotationId . "',
        status = '17',
        updated_at = '" . date('Y-m-d H:i:s') . "'
        WHERE id IN ($idList)";
    $ai_db->aiQuery($sqlUpdate);

    $query = "
        UPDATE sales_management set
        invoice_id = '" . $lastQuotationId . "',
        status = '3',
        updated_at = '" . date('Y-m-d H:i:s') . "'
        WHERE id IN ($idList)
    ";
    $ai_db->aiQuery($query);

    $display_order = $_REQUEST['display_order'];
    $product_id = $_REQUEST['product_id'];
    $product_price_id = $_REQUEST['product_price_id'];
    $product_name = $_REQUEST['product_name'];
    $product_desc = $_REQUEST['product_description'];
    $item_id = $_REQUEST['item_id'];
    $hsn_code = $_REQUEST['hsn_code'];
    $box = $_REQUEST['box'];
    $bag = $_REQUEST['bag'];
    $loose = $_REQUEST['loose'];
    $unit = $_REQUEST['unit'];
    $qty = $_REQUEST['qty'];
    $price = $_REQUEST['price'];
    $discount_flat = isset($_REQUEST['discount_flat']) ? $_REQUEST['discount_flat'] : 0;
    $discount_percentage = isset($_REQUEST['discount_percentage']) ? $_REQUEST['discount_percentage'] : 0;
    $rate_in_amount = isset($_REQUEST['rate_in_amount']) ? $_REQUEST['rate_in_amount'] : 0;
    $amount = isset($_REQUEST['amount']) ? $_REQUEST['amount'] : 0;
    $taxable_amount = isset($_REQUEST['taxable_amount']) ? $_REQUEST['taxable_amount'] : 0;
    $gst_amount = isset($_REQUEST['gst_amount']) ? $_REQUEST['gst_amount'] : 0;
    $sub_total = isset($_REQUEST['subtotal']) ? $_REQUEST['subtotal'] : 0;
    $gst_in_percentage = isset($_REQUEST['gst_in_percentage']) ? $_REQUEST['gst_in_percentage'] : 0;
    $price_list_product_id = isset($_REQUEST['price_list_product_id']) ? $_REQUEST['price_list_product_id'] : 0;

    foreach ($display_order as $key => $value) {
        $query = "
            insert into sales_management_items set
            company_id = '" . $company_id . "',
            sales_management_id = '" . $lastQuotationId . "',
            product_id = '" . $product_id[$key] . "',
            product_price_id = '" . $product_price_id[$key] . "',
            price_list_product_id = '" . $price_list_product_id[$key] . "',
            sales_order_item_id = '" . $item_id[$key] . "',
            display_order = '" . $display_order[$key] . "',
            product_name = '" . $product_name[$key] . "',
            product_description = '" . $product_desc[$key] . "',
            hsn_code = '" . $hsn_code[$key] . "',
            box = '" . $box[$key] . "',
            gst_in_percentage = '" . $gst_in_percentage[$key] . "',
            bag = '" . $bag[$key] . "',
            loose = '" . $loose[$key] . "',
            unit = '" . $unit[$key] . "',
            quantity = '" . $qty[$key] . "',
            remaining_quantity = '" . $qty[$key] . "',
            price_in_amount = '" . $price[$key] . "',
            discount_flat = '" . $discount_flat[$key] . "',
            discount_percentage = '" . $discount_percentage[$key] . "',
            rate_in_amount = '" . $rate_in_amount[$key] . "',
            amount = '" . $amount[$key] . "',
            taxable_amount = '" . $taxable_amount[$key] . "',
            gst_amount = '" . $gst_amount[$key] . "',
            sub_total = '" . $sub_total[$key] . "',
            sales_management_items_type = 'Invoice',
            created_at = '" . date('Y-m-d H:i:s') . "',
            updated_at = '" . date('Y-m-d H:i:s') . "'
        ";
        $ai_db->aiQuery($query);
        $lastId = $ai_db->aiLastInsert();

        $query = "
            UPDATE sales_management_items set
            invoice_item_id = '" . $lastId . "',
            updated_at = '" . date('Y-m-d H:i:s') . "'
            where id = '" . $item_id[$key] . "'
        ";
        $ai_db->aiQuery($query);
    }

    echo json_encode(array('status' => 'success', 'message' => $type . ' added successfully' . $id));
    exit;
}

if ($action == 'convert_to_sales_order') {
    $company_id = $_REQUEST['company_id'];
    $type = $_REQUEST['type'];
    $customer_id = $_REQUEST['customer_id'];
    $term_condition_id = $_REQUEST['term_condition_id'];
    $person_name = $_REQUEST['person_name'];
    $phone = $_REQUEST['phone'];
    $state_id = $_REQUEST['state_id'];
    $state = $_REQUEST['state'];
    $gst_no = $_REQUEST['gst_no'];
    $address = $_REQUEST['address'];
    $shipping_address = $_REQUEST['shipping_address'];
    $billing_address = $_REQUEST['billing_address'];
    $sales_management_date = $_REQUEST['sales_management_date'];
    $sales_management_no = $_REQUEST['sales_management_no'];
    $transport_by = $_REQUEST['transport_by'];
    $transport_detail = $_REQUEST['transport_detail'];
    $expected_dispatch_date = $_REQUEST['expected_dispatch_date'];
    $cash_discount_percentage = $_REQUEST['cash_discount_percentage'];
    $additional_discount_percentage = $_REQUEST['additional_discount_percentage'];
    $packing_forwarding_charge = $_REQUEST['packing_forwarding_charge'];
    $cash_discount_amount = $_REQUEST['cash_discount_amount'];
    $additional_discount_amount = $_REQUEST['additional_discount_amount'];
    $transport = $_REQUEST['transport'];
    $total_taxable = $_REQUEST['total_taxable'];
    $gst_on_off_switch = isset($_REQUEST['gst_on_off_switch']) ? 'Yes' : 'No';
    $gst_amount = $_REQUEST['gst_amount'];
    $is_tcs_applicable = isset($_REQUEST['is_tcs_applicable']) ? 'Yes' : 'No';
    $round_off = $_REQUEST['round_off'];
    $grand_total = $_REQUEST['grand_total'];
    $term_and_condition = $_REQUEST['term_and_condition'];
    $regards = $_REQUEST['regards'];
    $notes = $_REQUEST['notes'];
    $master_quantity = $_REQUEST['master_quantity'];
    $master_amount = $_REQUEST['master_amount'];
    $master_taxable_amount = $_REQUEST['master_taxable_amount'];
    $master_gst_amount = $_REQUEST['master_gst_amount'];
    $master_sub_total = $_REQUEST['master_sub_total'];
    $price_list_id = $_REQUEST['price_list_id'];
    $price_list_name = $_REQUEST['price_list_name'];
    $id = $_REQUEST['id'];
    $tcs_amount = isset($_REQUEST['tcs_amount']) ? $_REQUEST['tcs_amount'] : 0;
    $status = 6;
    $created_by_id = $_SESSION['login_id'];
    $created_by_type = $_SESSION['login_type'];

    $isExistsSql = "select * from sales_management where sales_management_no = '" . $sales_management_no . "' limit 1";
    $isExistsRow = $ai_db->aiGetQueryObj($isExistsSql);

    if (count($isExistsRow) > 0) {
        echo json_encode(array('status' => 'error', 'message' => $type . ' already exists'));
        exit;
    }

    $query = "
        insert into sales_management set
        master_quantity = '" . $master_quantity . "',
        master_taxable_amount = '" . $master_taxable_amount . "',
        master_gst_amount = '" . $master_gst_amount . "',
        master_sub_total = '" . $master_sub_total . "',
        master_amount = '" . $master_amount . "',
        company_id = '" . $company_id . "',
        customer_id = '" . $customer_id . "',
        term_condition_id = '" . $term_condition_id . "',
        person_name = '" . $person_name . "',
        cash_discount_amount = '" . $cash_discount_amount . "',
        additional_discount_amount = '" . $additional_discount_amount . "',
        phone = '" . $phone . "',
        state_id = '" . $state_id . "',
        state = '" . $state . "',
        gst_no = '" . $gst_no . "',
        price_list_id = '" . $price_list_id . "',
        price_list_name = '" . $price_list_name . "',
        address = '" . $address . "',
        shipping_address = '" . $shipping_address . "',
        billing_address = '" . $billing_address . "',
        sales_management_date = '" . $sales_management_date . "',
        sales_management_no = '" . $sales_management_no . "',
        transport_by = '" . $transport_by . "',
        transport_detail = '" . $transport_detail . "',
        expected_dispatch_date = '" . $expected_dispatch_date . "',
        cash_discount_percentage = '" . $cash_discount_percentage . "',
        additional_discount_percentage = '" . $additional_discount_percentage . "',
        packing_forwarding_charge = '" . $packing_forwarding_charge . "',
        transport = '" . $transport . "',
        total_taxable = '" . $total_taxable . "',
        is_gst_applicable = '" . $gst_on_off_switch . "',
        gst_amount = '" . $gst_amount . "',
        is_tcs_applicable = '" . $is_tcs_applicable . "',
        round_off = '" . $round_off . "',
        grand_total = '" . $grand_total . "',
        term_and_condition = '" . $term_and_condition . "',
        regards = '" . $regards . "',
        notes = '" . $notes . "',
        sales_management_type = '" . $type . "',
        status = '" . $status . "',
        quotation_id = '" . $id . "',
        created_by_id = '" . $created_by_id . "',
        created_by_type = '" . $created_by_type . "',
        is_deleted = 'No',
        created_at = '" . date('Y-m-d H:i:s') . "',
        updated_at = '" . date('Y-m-d H:i:s') . "',
        tcs_amount = '" . $tcs_amount . "'
    ";
    $ai_db->aiQuery($query);
    $lastQuotationId = $ai_db->aiLastInsert();

    $query = "
        UPDATE sales_management set
        sales_order_id = '" . $lastQuotationId . "',
        status = '3',
        updated_at = '" . date('Y-m-d H:i:s') . "'
        where id = '" . $id . "'
    ";
    $ai_db->aiQuery($query);

    $display_order = $_REQUEST['display_order'];
    $product_id = $_REQUEST['product_id'];
    $product_price_id = $_REQUEST['product_price_id'];
    $price_list_product_id = isset($_REQUEST['price_list_product_id']) ? $_REQUEST['price_list_product_id'] : 0;
    $product_name = $_REQUEST['product_name'];
    $product_desc = $_REQUEST['product_description'];
    $item_id = $_REQUEST['item_id'];
    $hsn_code = $_REQUEST['hsn_code'];
    $box = $_REQUEST['box'];
    $bag = $_REQUEST['bag'];
    $loose = $_REQUEST['loose'];
    $unit = $_REQUEST['unit'];
    $qty = $_REQUEST['qty'];
    $price = $_REQUEST['price'];
    $discount_flat = isset($_REQUEST['discount_flat']) ? $_REQUEST['discount_flat'] : 0;
    $discount_percentage = isset($_REQUEST['discount_percentage']) ? $_REQUEST['discount_percentage'] : 0;
    $rate_in_amount = isset($_REQUEST['rate_in_amount']) ? $_REQUEST['rate_in_amount'] : 0;
    $amount = isset($_REQUEST['amount']) ? $_REQUEST['amount'] : 0;
    $taxable_amount = isset($_REQUEST['taxable_amount']) ? $_REQUEST['taxable_amount'] : 0;
    $gst_amount = isset($_REQUEST['gst_amount']) ? $_REQUEST['gst_amount'] : 0;
    $sub_total = isset($_REQUEST['subtotal']) ? $_REQUEST['subtotal'] : 0;
    $gst_in_percentage = isset($_REQUEST['gst_in_percentage']) ? $_REQUEST['gst_in_percentage'] : 0;

    foreach ($display_order as $key => $value) {
        $query = "
            insert into sales_management_items set
            company_id = '" . $company_id . "',
            sales_management_id = '" . $lastQuotationId . "',
            product_id = '" . $product_id[$key] . "',
            product_price_id = '" . $product_price_id[$key] . "',
            price_list_product_id = '" . $price_list_product_id[$key] . "',
            quotation_item_id = '" . $item_id[$key] . "',
            display_order = '" . $display_order[$key] . "',
            product_name = '" . $product_name[$key] . "',
            product_description = '" . $product_desc[$key] . "',
            hsn_code = '" . $hsn_code[$key] . "',
            box = '" . $box[$key] . "',
            gst_in_percentage = '" . $gst_in_percentage[$key] . "',
            bag = '" . $bag[$key] . "',
            loose = '" . $loose[$key] . "',
            unit = '" . $unit[$key] . "',
            quantity = '" . $qty[$key] . "',
            remaining_quantity = '" . $qty[$key] . "',
            price_in_amount = '" . $price[$key] . "',
            discount_flat = '" . $discount_flat[$key] . "',
            discount_percentage = '" . $discount_percentage[$key] . "',
            rate_in_amount = '" . $rate_in_amount[$key] . "',
            amount = '" . $amount[$key] . "',
            taxable_amount = '" . $taxable_amount[$key] . "',
            gst_amount = '" . $gst_amount[$key] . "',
            sub_total = '" . $sub_total[$key] . "',
            sales_management_items_type = '" . $type . "',
            created_at = '" . date('Y-m-d H:i:s') . "',
            updated_at = '" . date('Y-m-d H:i:s') . "'
        ";
        $ai_db->aiQuery($query);
        $lastId = $ai_db->aiLastInsert();

        $query = "
            UPDATE sales_management_items set
            sales_order_item_id = '" . $lastId . "',
            updated_at = '" . date('Y-m-d H:i:s') . "'
            where id = '" . $item_id[$key] . "'
        ";
        $ai_db->aiQuery($query);
    }

    echo json_encode(array('status' => 'success', 'message' => $type . ' added successfully'));
    exit;
}

if ($action == 'delete') {
    $id = $_REQUEST['id'];

    $qry = "SELECT * FROM sales_management WHERE id=" . $id;
    $row_edit = $ai_db->aiGetQueryObj($qry);

    $quotation_id = $row_edit[0]->quotation_id;
    $sales_order_id = $row_edit[0]->sales_order_id;
    $order_dispatch_id = $row_edit[0]->order_dispatch_id;


    $idArray = explode(',', $order_dispatch_id);

    // Sanitize the IDs to prevent SQL injection (assuming all are integers)
    $idArray = array_map('intval', $idArray);
    $order_dispatch_idList = implode(',', $idArray);

    if (!empty($quotation_id)) {
        $editqry3 = "UPDATE sales_management SET
                status='2',
                sales_order_id=''
            WHERE id=" . $quotation_id;
        $editresult =  $ai_db->aiQuery($editqry3);
    }

    if (!empty($order_dispatch_id)) {
        $editqry3 = "UPDATE sales_dispatch SET
                status='16'
         WHERE id IN ($order_dispatch_idList)";
        $editresult =  $ai_db->aiQuery($editqry3);
    }

    // if (!empty($id)) {
    //     $account_transaction_qry = "UPDATE `account_transaction` SET 
    //                 `is_deleted` = 'Yes',
    //                 updated_at = '" . date('Y-m-d H:i:s') . "' 
    //                 WHERE `reference_id` = '" . $id . "'";
    //     $ai_db->aiQuery($account_transaction_qry);
    // }

    $query = "
        update sales_management set
        is_deleted = 'Yes',
        updated_at = '" . date('Y-m-d H:i:s') . "'
        where id = '" . $id . "'
    ";
    $ai_db->aiQuery($query);
    echo json_encode(array('status' => 'success', 'message' => 'Record deleted successfully'));
    exit;
}

if ($action == 'change_status') {
    $id = $_REQUEST['id'];
    $next_status_id = $_REQUEST['next_status_id'];

    $query = "
        update sales_management set
        status = '" . $next_status_id . "',
        updated_at = '" . date('Y-m-d H:i:s') . "'
        where id = '" . $id . "'
    ";
    $ai_db->aiQuery($query);

    if ($next_status_id == '17') {
        $sql = "SELECT count(*) as total FROM sales_management where sales_management_type = 'Invoice' AND status = '17' ORDER BY id DESC LIMIT 1";
        $resultManagement = $ai_db->aiGetQuery($sql);

        if (count($resultManagement) > 0) {
            $lastManagementNo = $resultManagement[0]['total'];
            $nextNumber = intval($lastManagementNo);
        } else {
            $nextNumber = 1;
        }
        $quotationNo = "INV-" . date("Ymd") . "-" . str_pad($nextNumber, 3, "0", STR_PAD_LEFT);

        $query = "
            update sales_management set
            sales_management_no = '" . $quotationNo . "',
            updated_at = '" . date('Y-m-d H:i:s') . "'
            where id = '" . $id . "'
        ";
        $ai_db->aiQuery($query);

        $salesManagementDataSql = "SELECT * from sales_management where id = '" . $id . "'";
        $salesManagementData = $ai_db->aiGetQueryObj($salesManagementDataSql)[0];

        $customerSql = "SELECT * from customer where id = '" . $salesManagementData->customer_id . "'";
        $customerData = $ai_db->aiGetQueryObj($customerSql)[0];

        $accountSql = "SELECT * from account where customer_id = '" . $salesManagementData->customer_id . "'";
        $accountData = $ai_db->aiGetQueryObj($accountSql)[0];

        $sqlAccountTransaction = "
            INSERT INTO account_transaction SET
                company_id = '" . $salesManagementData->company_id . "',
                created_by_type = '" . $_SESSION['login_type'] . "',
                status = 'Active',
                is_deleted = 'No',
                reference_id = '" . $id . "',                
                reference_type = 'Invoice',
                customer_type_id = '" . $customerData->customer_type . "',
                customer_id = '" . $salesManagementData->customer_id . "',
                amount = '" . $salesManagementData->grand_total . "',
                remaining_amount = '" . $salesManagementData->grand_total . "',
                account_id = '" . $accountData->id . "',
                transaction_type = 'Debit',
                debit = '" . $salesManagementData->grand_total . "',
                description = 'Invoice Entry Of Invoice No. " . $salesManagementData->sales_management_no . "',
                created_at = '" . date('Y-m-d H:i:s') . "',
                created_by = '" . $_SESSION['login_id'] . "'
            ";
        $ai_db->aiQuery($sqlAccountTransaction);
    }

    echo json_encode(array('status' => 'success', 'message' => 'Status changed successfully'));
    exit;
}

if ($action == 'edit') {
    $id = $_REQUEST['id'];
    $company_id = $_REQUEST['company_id'];
    $customer_id = $_REQUEST['customer_id'];
    $term_condition_id = $_REQUEST['term_condition_id'];
    $person_name = $_REQUEST['person_name'];
    $phone = $_REQUEST['phone'];
    $state_id = $_REQUEST['state_id'];
    $state = $_REQUEST['state'];
    $gst_no = $_REQUEST['gst_no'];
    $price_list_id = $_REQUEST['price_list_id'];
    $price_list_name = $_REQUEST['price_list_name'];
    $address = $_REQUEST['address'];
    $shipping_address = $_REQUEST['shipping_address'];
    $billing_address = $_REQUEST['billing_address'];
    $sales_management_date = $_REQUEST['sales_management_date'];
    $sales_management_no = $_REQUEST['sales_management_no'];
    $transport_by = $_REQUEST['transport_by'];
    $transport_detail = $_REQUEST['transport_detail'];
    $expected_dispatch_date = $_REQUEST['expected_dispatch_date'];
    $cash_discount_percentage = $_REQUEST['cash_discount_percentage'];
    $additional_discount_percentage = $_REQUEST['additional_discount_percentage'];
    $packing_forwarding_charge = $_REQUEST['packing_forwarding_charge'];
    $transport = $_REQUEST['transport'];
    $total_taxable = $_REQUEST['total_taxable'];
    $gst_on_off_switch = isset($_REQUEST['gst_on_off_switch']) ? 'Yes' : 'No';
    $gst_amount = $_REQUEST['gst_amount'];
    $is_tcs_applicable = isset($_REQUEST['is_tcs_applicable']) ? 'Yes' : 'No';
    $round_off = $_REQUEST['round_off'];
    $grand_total = $_REQUEST['grand_total'];
    $term_and_condition = $_REQUEST['term_and_condition'];
    $regards = $_REQUEST['regards'];
    $notes = $_REQUEST['notes'];
    $cash_discount_amount = $_REQUEST['cash_discount_amount'];
    $additional_discount_amount = $_REQUEST['additional_discount_amount'];
    $master_quantity = $_REQUEST['master_quantity'];
    $master_amount = $_REQUEST['master_amount'];
    $master_taxable_amount = $_REQUEST['master_taxable_amount'];
    $master_gst_amount = $_REQUEST['master_gst_amount'];
    $master_sub_total = $_REQUEST['master_sub_total'];
    $tcs_amount = isset($_REQUEST['tcs_amount']) ? $_REQUEST['tcs_amount'] : 0;
    $type = isset($_REQUEST['type']) ? $_REQUEST['type'] : 'Quotation';

    $isExistsRow = [];
    if ($sales_management_no != 'IN-XXX-XXX') {
        $isExistsSql = "select * from sales_management where sales_management_no = '" . $sales_management_no . "' and id != '" . $id . "' limit 1";
        // echo $isExistsSql;
        // exit;
        $isExistsRow = $ai_db->aiGetQueryObj($isExistsSql);
    }

    if (count($isExistsRow) > 0) {
        echo json_encode(array('status' => 'error', 'message' => $type . ' already exists'));
        exit;
    }

    $query = "
        update sales_management set
        company_id = '" . $company_id . "',
        customer_id = '" . $customer_id . "',
        term_condition_id = '" . $term_condition_id . "',
        person_name = '" . $person_name . "',
        phone = '" . $phone . "',
        state_id = '" . $state_id . "',
        state = '" . $state . "',
        gst_no = '" . $gst_no . "',
        price_list_id = '" . $price_list_id . "',
        price_list_name = '" . $price_list_name . "',
        address = '" . $address . "',
        shipping_address = '" . $shipping_address . "',
        billing_address = '" . $billing_address . "',
        sales_management_date = '" . $sales_management_date . "',
        sales_management_no = '" . $sales_management_no . "',
        transport_by = '" . $transport_by . "',
        transport_detail = '" . $transport_detail . "',
        expected_dispatch_date = '" . $expected_dispatch_date . "',
        cash_discount_percentage = '" . $cash_discount_percentage . "',
        additional_discount_percentage = '" . $additional_discount_percentage . "',
        packing_forwarding_charge = '" . $packing_forwarding_charge . "',
        transport = '" . $transport . "',
        total_taxable = '" . $total_taxable . "',
        is_gst_applicable = '" . $gst_on_off_switch . "',
        gst_amount = '" . $gst_amount . "',
        is_tcs_applicable = '" . $is_tcs_applicable . "',
        round_off = '" . $round_off . "',
        grand_total = '" . $grand_total . "',
        term_and_condition = '" . $term_and_condition . "',
        regards = '" . $regards . "',
        notes = '" . $notes . "',
        status='1',
        is_deleted = 'No',
        created_at = '" . date('Y-m-d H:i:s') . "',
        updated_at = '" . date('Y-m-d H:i:s') . "',
        master_quantity = '" . $master_quantity . "',
        master_taxable_amount = '" . $master_taxable_amount . "',
        master_gst_amount = '" . $master_gst_amount . "',
        master_sub_total = '" . $master_sub_total . "',
        master_amount = '" . $master_amount . "',
        cash_discount_amount = '" . $cash_discount_amount . "',
        additional_discount_amount = '" . $additional_discount_amount . "',
        tcs_amount = '" . $tcs_amount . "' where id = '" . $id . "'
    ";
    $ai_db->aiQuery($query);

    $qry_del_su = "DELETE from sales_management_items WHERE sales_management_id=" . $id;
    $ai_db->aiQuery($qry_del_su);

    $display_order = $_REQUEST['display_order'];
    $product_id = $_REQUEST['product_id'];
    $product_price_id = $_REQUEST['product_price_id'];
    $product_name = $_REQUEST['product_name'];
    $product_desc = $_REQUEST['product_description'];
    $hsn_code = $_REQUEST['hsn_code'];
    $box = $_REQUEST['box'];
    $bag = $_REQUEST['bag'];
    $loose = $_REQUEST['loose'];
    $unit = $_REQUEST['unit'];
    $qty = $_REQUEST['qty'];
    $price = $_REQUEST['price'];
    $discount_flat = isset($_REQUEST['discount_flat']) ? $_REQUEST['discount_flat'] : 0;
    $discount_percentage = isset($_REQUEST['discount_percentage']) ? $_REQUEST['discount_percentage'] : 0;
    $rate_in_amount = isset($_REQUEST['rate_in_amount']) ? $_REQUEST['rate_in_amount'] : 0;
    $amount = isset($_REQUEST['amount']) ? $_REQUEST['amount'] : 0;
    $taxable_amount = isset($_REQUEST['taxable_amount']) ? $_REQUEST['taxable_amount'] : 0;
    $gst_amount = isset($_REQUEST['gst_amount']) ? $_REQUEST['gst_amount'] : 0;
    $sub_total = isset($_REQUEST['subtotal']) ? $_REQUEST['subtotal'] : 0;
    $gst_in_percentage = isset($_REQUEST['gst_in_percentage']) ? $_REQUEST['gst_in_percentage'] : 0;
    $price_list_product_id = isset($_REQUEST['price_list_product_id']) ? $_REQUEST['price_list_product_id'] : 0;

    foreach ($display_order as $key => $value) {
        $query = "
            insert into sales_management_items set
            company_id = '" . $company_id . "',
            sales_management_items_type = '" . $type . "',
            sales_management_id = '" . $id . "',
            product_id = '" . $product_id[$key] . "',
            product_price_id = '" . $product_price_id[$key] . "',
            price_list_product_id = '" . $price_list_product_id[$key] . "',
            display_order = '" . $display_order[$key] . "',
            product_name = '" . $product_name[$key] . "',
            product_description = '" . $product_desc[$key] . "',
            hsn_code = '" . $hsn_code[$key] . "',
            box = '" . $box[$key] . "',
            bag = '" . $bag[$key] . "',
            loose = '" . $loose[$key] . "',
            unit = '" . $unit[$key] . "',
            quantity = '" . $qty[$key] . "',
            remaining_quantity = '" . $qty[$key] . "',
            price_in_amount = '" . $price[$key] . "',
            discount_flat = '" . $discount_flat[$key] . "',
            discount_percentage = '" . $discount_percentage[$key] . "',
            rate_in_amount = '" . $rate_in_amount[$key] . "',
            amount = '" . $amount[$key] . "',
            taxable_amount = '" . $taxable_amount[$key] . "',
            gst_amount = '" . $gst_amount[$key] . "',
            sub_total = '" . $sub_total[$key] . "',
            created_at = '" . date('Y-m-d H:i:s') . "',
            gst_in_percentage = '" . $gst_in_percentage[$key] . "',
            updated_at = '" . date('Y-m-d H:i:s') . "'
        ";
        $ai_db->aiQuery($query);
    }

    echo json_encode(array('status' => 'success', 'message' => $type . ' updated successfully'));
    exit;
}

if ($action == 'add') {
    $company_id = $_REQUEST['company_id'];
    $type = $_REQUEST['type'];
    $customer_id = $_REQUEST['customer_id'];
    $term_condition_id = $_REQUEST['term_condition_id'];
    $person_name = $_REQUEST['person_name'];
    $phone = $_REQUEST['phone'];
    $state_id = $_REQUEST['state_id'];
    $state = $_REQUEST['state'];
    $gst_no = $_REQUEST['gst_no'];
    $address = $_REQUEST['address'];
    $shipping_address = $_REQUEST['shipping_address'];
    $billing_address = $_REQUEST['billing_address'];
    $sales_management_date = $_REQUEST['sales_management_date'];
    $sales_management_no = $_REQUEST['sales_management_no'];
    $transport_by = $_REQUEST['transport_by'];
    $transport_detail = $_REQUEST['transport_detail'];
    $expected_dispatch_date = $_REQUEST['expected_dispatch_date'];
    $cash_discount_percentage = $_REQUEST['cash_discount_percentage'];
    $additional_discount_percentage = $_REQUEST['additional_discount_percentage'];
    $packing_forwarding_charge = $_REQUEST['packing_forwarding_charge'];
    $cash_discount_amount = $_REQUEST['cash_discount_amount'];
    $additional_discount_amount = $_REQUEST['additional_discount_amount'];
    $transport = $_REQUEST['transport'];
    $total_taxable = $_REQUEST['total_taxable'];
    $gst_on_off_switch = isset($_REQUEST['gst_on_off_switch']) ? 'Yes' : 'No';
    $gst_amount = $_REQUEST['gst_amount'];
    $is_tcs_applicable = isset($_REQUEST['is_tcs_applicable']) ? 'Yes' : 'No';
    $round_off = $_REQUEST['round_off'];
    $grand_total = $_REQUEST['grand_total'];
    $term_and_condition = $_REQUEST['term_and_condition'];
    $regards = $_REQUEST['regards'];
    $notes = $_REQUEST['notes'];
    $master_quantity = $_REQUEST['master_quantity'];
    $master_amount = $_REQUEST['master_amount'];
    $master_taxable_amount = $_REQUEST['master_taxable_amount'];
    $master_gst_amount = $_REQUEST['master_gst_amount'];
    $master_sub_total = $_REQUEST['master_sub_total'];
    $price_list_id = $_REQUEST['price_list_id'];
    $price_list_name = $_REQUEST['price_list_name'];
    $tcs_amount = isset($_REQUEST['tcs_amount']) ? $_REQUEST['tcs_amount'] : 0;
    $dispatch_id = '0';

    $created_by_id = $_SESSION['login_id'];
    $created_by_type = $_SESSION['login_type'];

    if ($type == 'Quotation') {
        $status = 1;
    } else if ($type == 'Purchase Order') {
        $status = 18;
    } else if ($type == 'Invoice') {
        $dispatch_id = '1';
        $status = 16;
    } else {
        $status = 6;
    }

    $isExistsRow = [];
    if ($sales_management_no != 'IN-XXX-XXX') {
        $isExistsSql = "select * from sales_management where sales_management_no = '" . $sales_management_no . "' limit 1";
        $isExistsRow = $ai_db->aiGetQueryObj($isExistsSql);
    }

    if (count($isExistsRow) > 0) {
        echo json_encode(array('status' => 'error', 'message' => $type . ' already exists'));
        exit;
    }

    $query = "
        insert into sales_management set
        master_quantity = '" . $master_quantity . "',
        master_taxable_amount = '" . $master_taxable_amount . "',
        master_gst_amount = '" . $master_gst_amount . "',
        master_sub_total = '" . $master_sub_total . "',
        master_amount = '" . $master_amount . "',
        company_id = '" . $company_id . "',
        customer_id = '" . $customer_id . "',
        term_condition_id = '" . $term_condition_id . "',
        person_name = '" . $person_name . "',
        cash_discount_amount = '" . $cash_discount_amount . "',
        additional_discount_amount = '" . $additional_discount_amount . "',
        phone = '" . $phone . "',
        state_id = '" . $state_id . "',
        state = '" . $state . "',
        gst_no = '" . $gst_no . "',
        price_list_id = '" . $price_list_id . "',
        price_list_name = '" . $price_list_name . "',
        address = '" . $address . "',
        shipping_address = '" . $shipping_address . "',
        billing_address = '" . $billing_address . "',
        sales_management_date = '" . $sales_management_date . "',
        sales_management_no = '" . $sales_management_no . "',
        transport_by = '" . $transport_by . "',
        transport_detail = '" . $transport_detail . "',
        expected_dispatch_date = '" . $expected_dispatch_date . "',
        cash_discount_percentage = '" . $cash_discount_percentage . "',
        additional_discount_percentage = '" . $additional_discount_percentage . "',
        packing_forwarding_charge = '" . $packing_forwarding_charge . "',
        transport = '" . $transport . "',
        total_taxable = '" . $total_taxable . "',
        is_gst_applicable = '" . $gst_on_off_switch . "',
        gst_amount = '" . $gst_amount . "',
        is_tcs_applicable = '" . $is_tcs_applicable . "',
        round_off = '" . $round_off . "',
        grand_total = '" . $grand_total . "',
        term_and_condition = '" . $term_and_condition . "',
        regards = '" . $regards . "',
        notes = '" . $notes . "',
        sales_management_type = '" . $type . "',
        status = '" . $status . "',
        order_dispatch_id = '" . $dispatch_id . "',
        created_by_id = '" . $created_by_id . "',
        created_by_type = '" . $created_by_type . "',
        is_deleted = 'No',
        created_at = '" . date('Y-m-d H:i:s') . "',
        updated_at = '" . date('Y-m-d H:i:s') . "',
        tcs_amount = '" . $tcs_amount . "'
    ";

    $ai_db->aiQuery($query);
    $lastQuotationId = $ai_db->aiLastInsert();

    $display_order = $_REQUEST['display_order'];
    $product_id = $_REQUEST['product_id'];
    $product_price_id = $_REQUEST['product_price_id'];
    $product_name = $_REQUEST['product_name'];
    $product_desc = $_REQUEST['product_description'];
    $hsn_code = $_REQUEST['hsn_code'];
    $box = $_REQUEST['box'];
    $bag = $_REQUEST['bag'];
    $loose = $_REQUEST['loose'];
    $unit = $_REQUEST['unit'];
    $qty = $_REQUEST['qty'];
    $price = $_REQUEST['price'];
    $discount_flat = isset($_REQUEST['discount_flat']) ? $_REQUEST['discount_flat'] : 0;
    $discount_percentage = isset($_REQUEST['discount_percentage']) ? $_REQUEST['discount_percentage'] : 0;
    $rate_in_amount = isset($_REQUEST['rate_in_amount']) ? $_REQUEST['rate_in_amount'] : 0;
    $amount = isset($_REQUEST['amount']) ? $_REQUEST['amount'] : 0;
    $taxable_amount = isset($_REQUEST['taxable_amount']) ? $_REQUEST['taxable_amount'] : 0;
    $gst_amount = isset($_REQUEST['gst_amount']) ? $_REQUEST['gst_amount'] : 0;
    $sub_total = isset($_REQUEST['subtotal']) ? $_REQUEST['subtotal'] : 0;
    $gst_in_percentage = isset($_REQUEST['gst_in_percentage']) ? $_REQUEST['gst_in_percentage'] : 0;
    $price_list_product_id = isset($_REQUEST['price_list_product_id']) ? $_REQUEST['price_list_product_id'] : 0;

    foreach ($display_order as $key => $value) {
        $query = "
            insert into sales_management_items set
            company_id = '" . $company_id . "',
            sales_management_id = '" . $lastQuotationId . "',
            order_dispatch_items_id = '" . $dispatch_id . "',
            price_list_product_id = '" . $price_list_product_id[$key] . "',
            product_id = '" . $product_id[$key] . "',
            product_price_id = '" . $product_price_id[$key] . "',
            display_order = '" . $display_order[$key] . "',
            product_name = '" . $product_name[$key] . "',
            product_description = '" . $product_desc[$key] . "',
            hsn_code = '" . $hsn_code[$key] . "',
            box = '" . $box[$key] . "',
            gst_in_percentage = '" . $gst_in_percentage[$key] . "',
            bag = '" . $bag[$key] . "',
            loose = '" . $loose[$key] . "',
            unit = '" . $unit[$key] . "',
            quantity = '" . $qty[$key] . "',
            remaining_quantity = '" . $qty[$key] . "',
            price_in_amount = '" . $price[$key] . "',
            discount_flat = '" . $discount_flat[$key] . "',
            discount_percentage = '" . $discount_percentage[$key] . "',
            rate_in_amount = '" . $rate_in_amount[$key] . "',
            amount = '" . $amount[$key] . "',
            taxable_amount = '" . $taxable_amount[$key] . "',
            gst_amount = '" . $gst_amount[$key] . "',
            sub_total = '" . $sub_total[$key] . "',
            sales_management_items_type = '" . $type . "',
            created_at = '" . date('Y-m-d H:i:s') . "',
            updated_at = '" . date('Y-m-d H:i:s') . "'
        ";
        $ai_db->aiQuery($query);
    }

    echo json_encode(array('status' => 'success', 'message' => $type . ' added successfully'));
    exit;
}

if ($action == 'get_term_condition') {
    $term_condition_id = $_REQUEST['term_condition_id'];
    $query = "SELECT * FROM terms_condition WHERE id = '" . $term_condition_id . "' limit 1";
    $row = $ai_db->aiGetQuery($query);
    if (count($row) && isset($row[0])) {
        echo json_encode($row[0]);
    }
    echo null;
    exit;
}

if ($action == 'get_product') {
    $product_id = $_REQUEST['product_id'];
    $customer_id = $_REQUEST['customer_id'];

    $sqlCustomer = "select * from customer where id = '" . $customer_id . "' limit 1";
    $rowCustomer = $ai_db->aiGetQueryObj($sqlCustomer);
    $price_list_id = $rowCustomer[0]->pricelist_id;

    $query = "SELECT plp.id AS price_list_product_id, plp.discount_percentage_value as discount, u.unit_name AS order_unit_name, u1.unit_name AS display_unit_name, pp.price, pp.id AS product_price_id, pp.bag_qty_inner, pp.box_qty_outer, CONCAT(pp.product_code, ' - ', p.product_name, ' - ', pv.variant_name) AS final_name, p.* FROM product p LEFT JOIN product_pricing pp ON pp.product_id = p.id LEFT JOIN unit u ON u.id = p.order_unit LEFT JOIN unit u1 ON u1.id = p.display_unit LEFT JOIN product_variant pv ON pv.id = pp.variant_id LEFT JOIN price_list_products plp ON plp.product_pricing_id = pp.id AND plp.price_list_id = '" . $price_list_id . "' WHERE p.status = 'Active' AND pp.id = '" . $product_id . "' LIMIT 1;";
    $row = $ai_db->aiGetQuery($query);
    $row[0]['description'] = strip_tags($row[0]['description']);
    echo json_encode($row[0]);
    exit;
}

if ($action == 'get_customer') {
    $customer_id = $_REQUEST['customer_id'];
    $query = "SELECT pl.id AS price_list_id, pl.price_list_name, c.*, s.state_name FROM customer AS c LEFT JOIN pricelist pl ON pl.id = c.pricelist_id LEFT JOIN state AS s ON c.state_id = s.id where c.id = '" . $customer_id . "' limit 1;";
    $row = $ai_db->aiGetQuery($query);
    echo json_encode($row[0]);
    exit;
}

if ($action == 'get_transport_details') {
    $transport_by = $_REQUEST['transport_by'];
    $company_id = $_REQUEST['company_id'];
    $qrys = "SELECT * FROM transporter_detail where transport_id = '" . $transport_by . "' and company_id = '" . $company_id . "' and status = 'Active' ORDER BY id DESC";
    $rows = $ai_db->aiGetQueryObj($qrys);
    $options = '<option value="">Select Transport Detail</option>';
    if ($rows) {
        foreach ($rows as $row) {
            $options .= '<option value="' . $row->id . '">' . $row->transporter_name . '</option>';
        }
    }
    echo $options;
    exit;
}
