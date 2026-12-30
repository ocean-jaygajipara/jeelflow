<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

try {
    $company_id = trim($_POST['company_id']);
    $login_id = trim($_POST['login_id']);
    
    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    if (empty($login_id)) {
        $response['message'] = 'Login id is required';
        goto gotoExit;
    }

    $teamPersonExist = $ai_db->aiGetQueryObj("SELECT * FROM team_person WHERE id = $login_id LIMIT 1");
    if (!$teamPersonExist[0]->id) {
        $response['message'] = 'This team person does not exist.';
        goto gotoExit;
    }

    $customer_type = trim($_POST['customer_type']);
    $customer_name = trim($_POST['customer_name']);
    $mobile_no = trim($_POST['mobile_no']);
    $country_id = trim($_POST['country_id']);
    $state_id = trim($_POST['state_id']);
    $city_id = trim($_POST['city_id']);
    $route_id = trim($_POST['route_id']);
    $search_by = trim($_POST['search_by']);

    // Get Company Main URL
    $query_company = "SELECT app_main_url FROM company WHERE is_deleted = 'No'";
    $companies = $ai_db->aiGetQuery($query_company);
    $company_map = !empty($companies) ? $companies[0]['app_main_url'] : '';

    $where = "is_deleted = 'No' AND status = '1' AND flag = 'customer' ";

    if (!empty($customer_type)) {
        $where .= " AND customer_type = '" . $customer_type . "'";
    }
    if (!empty($customer_name)) {
        $where .= " AND customer_name LIKE '%" . $customer_name . "%'";
    }
    if (!empty($mobile_no)) {
        $where .= " AND mobile_no LIKE '%" . $mobile_no . "%'";
    }
    if (!empty($country_id)) {
        $where .= " AND country_id = '" . $country_id . "'";
    }
    if (!empty($state_id)) {
        $where .= " AND state_id = '" . $state_id . "'";
    }
    if (!empty($city_id)) {
        $where .= " AND city_id = '" . $city_id . "'";
    }
    if (!empty($route_id)) {
        $where .= " AND route_id = '" . $route_id . "'";
    }
    if(!empty($search_by)) {
        $where .= " AND (customer_name LIKE '%" . $search_by . "%' OR email LIKE '%" . $search_by . "%' OR mobile_no LIKE '%" . $search_by . "%' OR whatsapp_no LIKE '%" . $search_by . "%')";
    }

    $query = "SELECT * FROM customer WHERE $where ORDER BY id DESC";
    $row = $ai_db->aiGetQuery($query);

    $customer_data = [];

    if (!empty($row)) {
        foreach ($row as $mcrow) {
            $img_url = !empty($mcrow['image']) ? $company_map . '/uploads/customers/' . $mcrow['image'] : '';

            $customer_data[] = array(
                'id' => $mcrow['id'],
                'company_id' => $mcrow['company_id'],
                'customer_type' => $mcrow['customer_type'],
                'customer_name' => $mcrow['customer_name'],
                'contact_person_name' => $mcrow['contact_person_name'],
                'mobile_no' => $mcrow['mobile_no'],
                'whatsapp_no' => $mcrow['whatsapp_no'],
                'address_line1' => $mcrow['address_line1'],
                'country_id' => $mcrow['country_id'],
                'state_id' => $mcrow['state_id'],
                'city_id' => $mcrow['city_id'],
                'route_id' => $mcrow['route_id'],
                'shipping_address' => $mcrow['shipping_address'],
                'billing_address' => $mcrow['billing_address'],
                'zone_id' => $mcrow['zone_id'],
                'pincode' => $mcrow['pincode'],
                'email' => $mcrow['email'],
                'cc_email' => $mcrow['cc_email'],
                'gst_number' => $mcrow['gst_number'],
                'pricelist_id' => $mcrow['pricelist_id'],
                'type_of_industry_id' => $mcrow['type_of_industry_id'],
                'company_type_id' => $mcrow['company_type_id'],
                'team_person_id' => $mcrow['team_person_id'],
                'pan_number' => $mcrow['pan_number'],
                'cash_discount' => $mcrow['cash_discount'],
                'additional_discount' => $mcrow['additional_discount'],
                'birth_date' => $mcrow['birth_date'],
                'other' => $mcrow['other'],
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

gotoExit:
header("Content-Type:application/json");
echo json_encode($response);
exit();
