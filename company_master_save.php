<?php
include('root/config.php');


// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
if ($_POST['action'] == 'edit') {
    // echo "<pre>";
    // print_r($_POST);
    // die;

    $imageUrl1 = "image/company_master/";
    $app_about_us_image_name = $_POST['app_about_us_image_old'];
    if ($_FILES['app_about_us_image']['name'] != '') {
        $app_about_us_image_name = $ai_core->aiUpload($_FILES['app_about_us_image'], $imageUrl1, 'image', $app_about_us_image_name);
    }

    $header_image_name = $_POST['header_image_old'];
    if ($_FILES['header_image']['name'] != '') {
        $header_image_name = $ai_core->aiUpload($_FILES['header_image'], $imageUrl1, 'image', $header_image_name);
    }

    $footer_image_name = $_POST['footer_image_old'];
    if ($_FILES['footer_image']['name'] != '') {
        $footer_image_name = $ai_core->aiUpload($_FILES['footer_image'], $imageUrl1, 'image', $footer_image_name);
    }

    $company_logo_image_name = $_POST['company_logo_image_old'];
    if ($_FILES['company_logo_image']['name'] != '') {
        $company_logo_image_name = $ai_core->aiUpload($_FILES['company_logo_image'], $imageUrl1, 'image', $company_logo_image_name);
    }

    $app_logo_image_name = $_POST['app_logo_image_old'];
    if ($_FILES['app_logo_image']['name'] != '') {
        $app_logo_image_name = $ai_core->aiUpload($_FILES['app_logo_image'], $imageUrl1, 'image', $app_logo_image_name);
    }

    $company_id = $_POST['company_id'];
    $company_name = $_POST['company_name'];
    $gst_no = $_POST['gst_no'];
    $owner_name = $_POST['owner_name'];
    $mobile_no = $_POST['mobile_no'];
    $pan_card_no = $_POST['pan_card_no'];
    $bank_details = $_POST['bank_details'];
    $billing_address = $_POST['billing_address'];
    $shipping_address = $_POST['shipping_address'];
    $order_view_format = $_POST['order_view_format'];
    $quotation_view_format = $_POST['quotation_view_format'];
    $invoice_view_format = $_POST['invoice_view_format'];
    $purchase_order_view_format = $_POST['purchase_order_view_format'];
    $dispatch_view_format = $_POST['dispatch_view_format'];
    $inward_view_format = $_POST['inward_view_format'];
    $account_effect = $_POST['account_effect'];
    $qty_allow_option = $_POST['qty_allow_option'];
    $currency = $_POST['currency'];

    $date_in_prefix = $_POST['date_in_prefix'];
    $order_prefix = $_POST['order_prefix'];
    $order_title = $_POST['order_title'];
    $order_view_color = $_POST['order_view_color'];
    $quotation_prefix = $_POST['quotation_prefix'];
    $quotation_title = $_POST['quotation_title'];
    $quotation_view_color = $_POST['quotation_view_color'];
    $invoice_prefix = $_POST['invoice_prefix'];
    $invoice_title = $_POST['invoice_title'];
    $invoice_view_color = $_POST['invoice_view_color'];
    $dispatch_prefix = $_POST['dispatch_prefix'];
    $dispatch_title = $_POST['dispatch_title'];
    $dispatch_view_color = $_POST['dispatch_view_color'];
    $inward_prefix = $_POST['inward_prefix'];
    $inward_title = $_POST['inward_title'];
    $inward_view_color = $_POST['inward_view_color'];
    $purchase_order_prefix = $_POST['purchase_order_prefix'];
    $purchase_order_title = $_POST['purchase_order_title'];
    $purchase_order_view_color = $_POST['purchase_order_view_color'];
    $batch_creation_prefix = $_POST['batch_creation_prefix'];
    $batch_creation_title = $_POST['batch_creation_title'];
    $batch_creation_view_color = $_POST['batch_creation_view_color'];


    $order_unit = $_POST['order_unit'];
    $gst_apply = $_POST['gst_apply'];
    $inner_display_name = $_POST['inner_display_name'];
    $outer_display_name = $_POST['outer_display_name'];
    $product_show_in_app = $_POST['product_show_in_app'];
    $is_stock_check = $_POST['is_stock_check'];
    $stock_check_by = $_POST['stock_check_by'];

    $app_mobile_no = $_POST['app_mobile_no'];
    $app_contact_person_name = $_POST['app_contact_person_name'];
    $app_email_id = $_POST['app_email_id'];
    $app_event_url = $_POST['app_event_url'];
    $app_distributor_url = $_POST['app_distributor_url'];
    $app_company_contact_us_url = $_POST['app_company_contact_us_url'];
    $app_catalogue_url = $_POST['app_catalogue_url'];
    $app_about_us_url = $_POST['app_about_us_url'];

    $app_about_us_details = $_POST['app_about_us_details'];
    $app_privacy_policy_url = $_POST['app_privacy_policy_url'];
    $app_contact_us_url = $_POST['app_contact_us_url'];
    $app_screen_shot_restricted = $_POST['app_screen_shot_restricted'];
    $india_mart_place_type = $_POST['india_mart_place_type'];
    $india_mart_api_key = $_POST['india_mart_api_key'];
    $trade_india_place_type = $_POST['trade_india_place_type'];
    $trade_india_user_id = $_POST['trade_india_user_id'];
    $trade_india_profile_id = $_POST['trade_india_profile_id'];
    $trade_india_key = $_POST['trade_india_key'];
    $is_whatsapp_messages_send = $_POST['is_whatsapp_messages_send'];
    $report_amount_shows_from = $_POST['report_amount_shows_from'];



    $encrypted_key_panel = $_POST['encrypted_key_panel'];
    $licence_key_app = $_POST['licence_key_app'];
    $app_main_url = $_POST['app_main_url'];
    $app_tracking_url = $_POST['app_tracking_url'];
    $sales_user_count = $_POST['sales_user_count'];
    $customer_count = $_POST['customer_count'];


    $company_sales_person = $_POST['company_sales_person'];
    $type_of_company_show = $_POST['type_of_company_show'];
    $mobile_no_min_length = $_POST['mobile_no_min_length'];
    $mobile_no_max_length = $_POST['mobile_no_max_length'];
    $customer_color_show = $_POST['customer_color_show'];
    $assign_inquiry = $_POST['assign_inquiry'];
    $team_other_details_show = $_POST['team_other_details_show'];
    $advanced_amount_show_flag = $_POST['advanced_amount_show_flag'];
    $due_date_show = $_POST['due_date_show'];
    $payment_terms_show = $_POST['payment_terms_show'];
    $country_id = $_POST['country_id'];
    $tax_type = $_POST['tax_type'];
    $service_form_view_format = $_POST['service_form_view_format'];
    $order_views_buttons_design_type = $_POST['order_views_buttons_design_type'];
    $order_views_status_row_version = $_POST['order_views_status_row_version'];
    $route_dialog_show = $_POST['route_dialog_show'];
    $app_to_do_list_image_attach_flag = $_POST['app_to_do_list_image_attach_flag'];
    $attendance_image_mandatory_flag = $_POST['attendance_image_mandatory_flag'];
    $visit_image_type = $_POST['visit_image_type'];
    $complain_image_type = $_POST['complain_image_type'];
    $visit_start_image_mandatory_flag = $_POST['visit_start_image_mandatory_flag'];
    $complain_start_image_mandatory_flag = $_POST['complain_start_image_mandatory_flag'];
    $visit_stop_image_mandatory_flag = $_POST['visit_stop_image_mandatory_flag'];
    $complain_stop_image_mandatory_flag = $_POST['complain_stop_image_mandatory_flag'];
    $inquiry_attachment_flag = $_POST['inquiry_attachment_flag'];
    $inquiry_attachment_mandatory_flag = $_POST['inquiry_attachment_mandatory_flag'];
    $visit_type = $_POST['visit_type'];
    $approx_order_amount = $_POST['approx_order_amount'];


    $product_name_show = isset($_POST['product_name_show']) ? $_POST['product_name_show'] : '';
    $product_description_show = isset($_POST['product_description_show']) ? $_POST['product_description_show'] : '';
    $unit_show = isset($_POST['unit_show']) ? $_POST['unit_show'] : '';
    $qty_show = isset($_POST['qty_show']) ? $_POST['qty_show'] : '';
    $min_sell_price_show = isset($_POST['min_sell_price_show']) ? $_POST['min_sell_price_show'] : '';
    $price_show = isset($_POST['price_show']) ? $_POST['price_show'] : '';
    $discount_flat_show = isset($_POST['discount_flat_show']) ? $_POST['discount_flat_show'] : '';
    $discount_show = isset($_POST['discount_show']) ? $_POST['discount_show'] : '';
    $rate_show = isset($_POST['rate_show']) ? $_POST['rate_show'] : '';
    $amount_show = isset($_POST['amount_show']) ? $_POST['amount_show'] : '';
    $total_qty_show = isset($_POST['total_qty_show']) ? $_POST['total_qty_show'] : '';
    $total_amount_show = isset($_POST['total_amount_show']) ? $_POST['total_amount_show'] : '';
    $cash_discount_show = isset($_POST['cash_discount_show']) ? $_POST['cash_discount_show'] : '';
    $add_discount_show = isset($_POST['add_discount_show']) ? $_POST['add_discount_show'] : '';
    $total_taxable_show = isset($_POST['total_taxable_show']) ? $_POST['total_taxable_show'] : '';
    $gst_show = isset($_POST['gst_show']) ? $_POST['gst_show'] : '';
    $tcs_show = isset($_POST['tcs_show']) ? $_POST['tcs_show'] : '';
    $round_off_show = isset($_POST['round_off_show']) ? $_POST['round_off_show'] : '';
    $grand_total_show = isset($_POST['grand_total_show']) ? $_POST['grand_total_show'] : '';
    $transport_charge_show = isset($_POST['transport_charge_show']) ? $_POST['transport_charge_show'] : '';
    $packing_charge_show = isset($_POST['packing_charge_show']) ? $_POST['packing_charge_show'] : '';

    $check_company = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE company_name = '" . $company_name . "' AND is_deleted = '" . IS_DELETED_NO . "' AND id != '" . $company_id . "'");
    if (count($check_company) > 0) {
        $_SESSION['message'] = "Company already exists";
        $_SESSION['message_type'] = "error";

        header("Location: company_master.php");
        exit;
    }

    $update_company_query = "UPDATE company SET 
    company_name = '" . $company_name . "', 
    gst_no = '" . $gst_no . "', 
    owner_name = '" . $owner_name . "', 
    mobile_no = '" . $mobile_no . "', 
    pan_card_no = '" . $pan_card_no . "', 
    bank_details = '" . $bank_details . "', 
    billing_address = '" . $billing_address . "', 
    shipping_address = '" . $shipping_address . "', 
    order_view_format = '" . $order_view_format . "', 
    quotation_view_format = '" . $quotation_view_format . "', 
    invoice_view_format = '" . $invoice_view_format . "', 
    purchase_order_view_format = '" . $purchase_order_view_format . "', 
    dispatch_view_format = '" . $dispatch_view_format . "', 
    inward_view_format = '" . $inward_view_format . "', 
    account_effect = '" . $account_effect . "', 
    qty_allow_option = '" . $qty_allow_option . "', 
    currency = '" . $currency . "', 
    date_in_prefix = '" . $date_in_prefix . "', 
    order_prefix = '" . $order_prefix . "', 
    order_title = '" . $order_title . "', 
    order_view_color = '" . $order_view_color . "', 
    quotation_prefix = '" . $quotation_prefix . "', 
    quotation_title = '" . $quotation_title . "', 
    quotation_view_color = '" . $quotation_view_color . "', 
    invoice_prefix = '" . $invoice_prefix . "', 
    invoice_title = '" . $invoice_title . "', 
    invoice_view_color = '" . $invoice_view_color . "', 
    dispatch_prefix = '" . $dispatch_prefix . "', 
    dispatch_title = '" . $dispatch_title . "', 
    dispatch_view_color = '" . $dispatch_view_color . "', 
    inward_prefix = '" . $inward_prefix . "', 
    inward_title = '" . $inward_title . "', 
    inward_view_color = '" . $inward_view_color . "', 
    purchase_order_prefix = '" . $purchase_order_prefix . "', 
    purchase_order_title = '" . $purchase_order_title . "', 
    purchase_order_view_color = '" . $purchase_order_view_color . "', 
    batch_creation_prefix = '" . $batch_creation_prefix . "', 
    batch_creation_title = '" . $batch_creation_title . "', 
    batch_creation_view_color = '" . $batch_creation_view_color . "', 
    order_unit = '" . $order_unit . "', 
    gst_apply = '" . $gst_apply . "', 
    inner_display_name = '" . $inner_display_name . "', 
    outer_display_name = '" . $outer_display_name . "', 
    product_show_in_app = '" . $product_show_in_app . "', 
    is_stock_check = '" . $is_stock_check . "', 
    stock_check_by = '" . $stock_check_by . "', 
    app_mobile_no = '" . $app_mobile_no . "', 
    app_contact_person_name = '" . $app_contact_person_name . "', 
    app_email_id = '" . $app_email_id . "', 
    app_event_url = '" . $app_event_url . "', 
    app_distributor_url = '" . $app_distributor_url . "', 
    app_company_contact_us_url = '" . $app_company_contact_us_url . "', 
    app_catalogue_url = '" . $app_catalogue_url . "', 
    app_about_us_url = '" . $app_about_us_url . "', 
    app_about_us_details = '" . $app_about_us_details . "', 
    app_privacy_policy_url = '" . $app_privacy_policy_url . "', 
    app_contact_us_url = '" . $app_contact_us_url . "', 
    app_screen_shot_restricted = '" . $app_screen_shot_restricted . "', 
    india_mart_place_type = '" . $india_mart_place_type . "', 
    india_mart_api_key = '" . $india_mart_api_key . "', 
    trade_india_place_type = '" . $trade_india_place_type . "', 
    trade_india_user_id = '" . $trade_india_user_id . "', 
    trade_india_profile_id = '" . $trade_india_profile_id . "', 
    trade_india_key = '" . $trade_india_key . "', 
    is_whatsapp_messages_send = '" . $is_whatsapp_messages_send . "', 
    report_amount_shows_from = '" . $report_amount_shows_from . "', 
    encrypted_key_panel = '" . $encrypted_key_panel . "', 
    licence_key_app = '" . $licence_key_app . "', 
    app_main_url = '" . $app_main_url . "', 
    app_tracking_url = '" . $app_tracking_url . "', 
    sales_user_count = '" . $sales_user_count . "', 
    customer_count = '" . $customer_count . "', 

    company_sales_person = '" . $company_sales_person . "', 
    type_of_company_show = '" . $type_of_company_show . "', 
    mobile_no_min_length = '" . $mobile_no_min_length . "', 
    mobile_no_max_length = '" . $mobile_no_max_length . "', 
    customer_color_show = '" . $customer_color_show . "', 
    assign_inquiry = '" . $assign_inquiry . "', 
    team_other_details_show = '" . $team_other_details_show . "', 
    advanced_amount_show_flag = '" . $advanced_amount_show_flag . "', 
    due_date_show = '" . $due_date_show . "', 
    payment_terms_show = '" . $payment_terms_show . "', 
    country_id = '" . $country_id . "', 
    tax_type = '" . $tax_type . "', 
    service_form_view_format = '" . $service_form_view_format . "', 
    order_views_buttons_design_type = '" . $order_views_buttons_design_type . "', 
    order_views_status_row_version = '" . $order_views_status_row_version . "', 
    route_dialog_show = '" . $route_dialog_show . "', 
    app_to_do_list_image_attach_flag = '" . $app_to_do_list_image_attach_flag . "', 
    attendance_image_mandatory_flag = '" . $attendance_image_mandatory_flag . "', 
    visit_image_type = '" . $visit_image_type . "', 
    complain_image_type = '" . $complain_image_type . "', 
    visit_start_image_mandatory_flag = '" . $visit_start_image_mandatory_flag . "', 
    complain_start_image_mandatory_flag = '" . $complain_start_image_mandatory_flag . "', 
    visit_stop_image_mandatory_flag = '" . $visit_stop_image_mandatory_flag . "', 
    complain_stop_image_mandatory_flag = '" . $complain_stop_image_mandatory_flag . "', 
    inquiry_attachment_flag = '" . $inquiry_attachment_flag . "', 
    inquiry_attachment_mandatory_flag = '" . $inquiry_attachment_mandatory_flag . "', 
    visit_type = '" . $visit_type . "', 
    approx_order_amount = '" . $approx_order_amount . "',
    header_image = '" . $header_image_name . "',
    footer_image = '" . $footer_image_name . "',
    company_logo_image = '" . $company_logo_image_name . "',
    app_logo_image = '" . $app_logo_image_name . "',
    app_about_us_image = '" . $app_about_us_image_name . "',
    product_name_show = '" . $product_name_show . "',
    product_description_show = '" . $product_description_show . "',
    unit_show = '" . $unit_show . "',
    qty_show = '" . $qty_show . "',
    min_sell_price_show = '" . $min_sell_price_show . "',
    price_show = '" . $price_show . "',
    discount_flat_show = '" . $discount_flat_show . "',
    discount_show = '" . $discount_show . "',
    rate_show = '" . $rate_show . "',
    amount_show = '" . $amount_show . "',
    total_qty_show = '" . $total_qty_show . "',
    total_amount_show = '" . $total_amount_show . "',
    cash_discount_show = '" . $cash_discount_show . "',
    add_discount_show = '" . $add_discount_show . "',
    total_taxable_show = '" . $total_taxable_show . "',
    gst_show = '" . $gst_show . "',
    tcs_show = '" . $tcs_show . "',
    round_off_show = '" . $round_off_show . "',
    grand_total_show = '" . $grand_total_show . "',
    transport_charge_show = '" . $transport_charge_show . "',
    packing_charge_show = '" . $packing_charge_show . "'

    WHERE id = '" . $company_id . "'";


    $ai_db->aiQuery($update_company_query);

    $_SESSION['message'] = "Company updated successfully";
    $_SESSION['message_type'] = "success";

    header("Location: company_master.php");
    exit;
}
