<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

try {
    $id = trim($_POST['id']);

    if (empty($id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'ID is required';
        echo json_encode($response);
        exit;
    }

    if (empty($company_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Company ID is required';
        echo json_encode($response);
        exit;
    }
    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        echo json_encode($response);
        exit;
    }

    // Get app_main_url from company table
    $query_company = "SELECT app_main_url FROM company WHERE is_deleted = 'No'";
    $companies = $ai_db->aiGetQuery($query_company);

    $company_map = '';
    foreach ($companies as $comp) {
        $company_map = $comp['app_main_url'];
    }

    // Get customer data
    $query = "SELECT * FROM customer WHERE is_deleted = 'No' AND id = '$id' ORDER BY id DESC";
    $rows = $ai_db->aiGetQuery($query);

    $customer_data = [];

    if (count($rows) > 0) {
        foreach ($rows as $row) {
            $img_url = !empty($row['image']) ? $company_map . '/uploads/customers/' . $row['image'] : '';

            $customer_data[] = array(
                'id' => $row['id'],
                'company_id' => $row['company_id'],
                'customer_type' => $row['customer_type'],
                'customer_name' => $row['customer_name'],
                'contact_person_name' => $row['contact_person_name'],
                'mobile_no' => $row['mobile_no'],
                'whatsapp_no' => $row['whatsapp_no'],
                'address_line1' => $row['address_line1'],
                'country_id' => $row['country_id'],
                'state_id' => $row['state_id'],
                'city_id' => $row['city_id'],
                'route_id' => $row['route_id'],
                'shipping_address' => $row['shipping_address'],
                'billing_address' => $row['billing_address'],
                'zone_id' => $row['zone_id'],
                'pincode' => $row['pincode'],
                'email' => $row['email'],
                'cc_email' => $row['cc_email'],
                'gst_number' => $row['gst_number'],
                'pricelist_id' => $row['pricelist_id'],
                'type_of_industry_id' => $row['type_of_industry_id'],
                'company_type_id' => $row['company_type_id'],
                'team_person_id' => $row['team_person_id'],
                'pan_number' => $row['pan_number'],
                'cash_discount' => $row['cash_discount'],
                'additional_discount' => $row['additional_discount'],
                'birth_date' => date("d-m-Y", strtotime($row['birth_date'])),
                'other' => $row['other'],
                'image_url' => $img_url
            );
        }

        $response['statusCode'] = "200";
        $response['data'] = $customer_data;
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No Record Found";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

echo json_encode($response);
exit();
