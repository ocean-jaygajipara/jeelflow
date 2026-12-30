<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';

try {
    $company_id = trim($_POST['company_id']);
    $login_id = trim($_POST['login_id']);


    if (empty($company_id)) {
        $response['message'] = 'Company ID is required';
        goto gotoExit;
    }

    if (empty($login_id)) {
        $response['message'] = 'login ID is required';
        goto gotoExit;
    }

    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }

    // Get company URLs
    $query_company = "SELECT id, app_main_url FROM company WHERE is_deleted = 'No'";
    $companies = $ai_db->aiGetQuery($query_company);

    $company_map = [];
    foreach ($companies as $comp) {
        $company_map[$comp['id']] = $comp['app_main_url'];
    }

    // Get inquiry data
    // $query = "SELECT * FROM inquiry WHERE is_deleted = 'No' AND company_id = '$company_id' ORDER BY id DESC";
    // $rows = $ai_db->aiGetQuery($query);
    $query = "SELECT * FROM inquiry WHERE is_deleted = 'No' AND company_id = '$company_id' AND type = 'lead' AND (inquiry_assigned_to_id = '" . $login_id . "' OR  inquiry_created_by_id = '" . $login_id . "') ORDER BY id DESC";
    $rows = $ai_db->aiGetQuery($query);


    $inquiry_data = [];



    if (!empty($rows)) {
        foreach ($rows as $row) {
            $image_url = isset($company_map[$company_id]) && !empty($row['image']) ? $company_map[$company_id] . 'uploads/Inquiry/' . $row['image'] : '';
            $source = $ai_core->aiGetValue("lead_source", "name", "id", $row->source_of_inquiry_id);
            $inquiry_data[] = array(
                'id' => $row['id'],
                'company_id' => $row['company_id'],
                'customer_type_id' => $row['customer_type_id'],
                'inquiry_number' => $row['inquiry_number'],
                'customer_name' => $row['customer_name'],
                'person_name' => $row['person_name'],
                'mobile' => $row['mobile'],
                'whatsapp_no' => $row['whatsapp_no'],
                'source_of_inquiry_id' => $row['source_of_inquiry_id'],
                'first_followup_status_id' => $row['first_followup_status_id'],
                'first_followup_date' => date("d-m-Y", strtotime($row['first_followup_date'])),
                'first_followup_details' => $row['first_followup_details'],
                'requirement_details' => $row['requirement_details'],
                'image' => $row['image'],
                'customer_address' => $row['customer_address'],
                'country_id' => $row['country_id'],
                'state_id' => $row['state_id'],
                'city_id' => $row['city_id'],
                'route_id' => $row['route_id'],
                'zone_id' => $row['zone_id'],
                'shipping_address' => $row['shipping_address'],
                'billing_address' => $row['billing_address'],
                'pincode' => $row['pincode'],
                'email' => $row['email'],
                'type_of_company_id' => $row['type_of_company_id'],
                'inquiry_created_by_id' => $row['inquiry_created_by_id'],
                'inquiry_assigned_to_id' => $row['inquiry_assigned_to_id'],
                'priority_id' => $row['priority_id'],
                'industry_type_id' => $row['industry_type_id'],
                'gst_no' => $row['gst_no'],
                'customer_birthdate' => date("d-m-Y", strtotime($row['customer_birthdate'])),
                'date_of_call' => date("d-m-Y", strtotime($row['date_of_call'])),
                'inquiry_assigned_date' => date("d-m-Y", strtotime($row['inquiry_assigned_date'])),
                'others' => $row['others'],
                'inquiry_status_id' => $row['inquiry_status_id'],
                'type' => $row['type'],
                'created_from' => $row['created_from'],
                'latitude' => $row['latitude'],
                'longitude' => $row['longitude'],
                'created_by_id' => $row['created_by_id'],
                'created_by_type' => $row['created_by_type'],
                'image_url' => $image_url
            );
        }

        $response['statusCode'] = "200";
        $response['data'] = $inquiry_data;
    }
    // if (!empty($rows)) {
    //     foreach ($rows as $row) {
    //         $image_url = isset($company_map[$company_id]) && !empty($row['image'])
    //             ? $company_map[$company_id] . '/uploads/inquiry/' . $row['image']
    //             : '';

    //         $inquiry_data[] = array(
    //             'customer_type_id' => $row['customer_type_id'],
    //             'inquiry_number' => $row['inquiry_number'],
    //             'customer_name' => $row['customer_name'],
    //             'person_name' => $row['person_name'],
    //             'mobile' => $row['mobile'],
    //             'whatsapp_no' => $row['whatsapp_no'],
    //             'source_of_inquiry_id' => $row['source_of_inquiry_id'],
    //             'inquiry_status_id' => $row['inquiry_status_id'],
    //             'country_id' => $row['country_id'],
    //             'state_id' => $row['state_id'],
    //             'city_id' => $row['city_id'],
    //             'route_id' => $row['route_id'],
    //             'email' => $row['email'],
    //             'inquiry_created_by_id' => $row['inquiry_created_by_id'],
    //             'inquiry_assigned_to_id' => $row['inquiry_assigned_to_id'],
    //             'priority_id' => $row['priority_id'],
    //             'inquiry_date' => $row['created_at'], // this is the inquiry date
    //             'image_url' => $image_url // optional if needed
    //         );
    //     }

    //     $response['statusCode'] = "200";
    //     $response['data'] = $inquiry_data;
    // }
    else {
        $response['statusCode'] = "400";
        $response['message'] = "No Record Found";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
echo json_encode($response);
exit;
