<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include('../root/config.php');

$end_time = date("d-M-Y"); // Today's date
$start_time = date("d-M-Y", strtotime("-7 days")); // 7 days ago
$api_url = "https://mapi.indiamart.com/wservce/crm/crmListing/v2/?glusr_crm_key=mRy3Frhl5X/JQPes4HyC7liOplbMmTVm&start_time=$start_time&end_time=$end_time";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);

// echo '<pre>';
// print_r($response);

if (curl_errno($ch)) {
    echo 'cURL Error: ' . curl_error($ch);
} else {
    $responseArray = json_decode($response, true);
    $sqlLead = "SELECT * FROM lead_source where name = 'Indiamart' LIMIT 1";
    
    $resultLead = $ai_db->aiGetQueryObj($sqlLead);
    if (count($resultLead) > 0) {
        $leadId = $resultLead[0]->id;
    } else {
        $leadId = 1;
    }

    foreach ($responseArray['RESPONSE'] as $row) {
        $inquiryNo = $ai_core->aiNextInquiryNumber();

        $requirementDetails = "Product : " . $row['QUERY_PRODUCT_NAME'] . "\n";
        $requirementDetails .= "Message : " . $row['QUERY_MESSAGE'] . "\n";
        $requirementDetails .= "Product Category : " . $row['QUERY_MCAT_NAME'] . "\n";

        $country_id = 0;
        $sqlCountry = "SELECT * FROM country WHERE iso3 = '" . $row['SENDER_COUNTRY_ISO'] . "' LIMIT 1";
        $resultCountry = $ai_db->aiGetQueryObj($sqlCountry);
        if (count($resultCountry) > 0) {
            $country_id = $resultCountry[0]->id;
        }

        $state_id = 0;
        $sqlState = "SELECT * from state where state_name = '".$row['SENDER_STATE']."'";
        $resultState = $ai_db->aiGetQueryObj($sqlState);
        if (count($resultState) > 0) {
            $state_id = $resultState[0]->id;
        }

        $city_id = 0;
        $sqlCity = "SELECT * from city where city_name = '".$row['SENDER_CITY']."'";
        $resultCity = $ai_db->aiGetQueryObj($sqlCity);
        if (count($resultCity) > 0) {
            $city_id = $resultCity[0]->id;
        }
        
        try {
            $sqlInquiryAdd = "INSERT INTO inquiry SET 
                inquiry_number = '" . $inquiryNo . "',
                customer_name = '" . $row['SENDER_NAME'] . "',
                person_name = '" . $row['SENDER_NAME'] . "',
                mobile = '" . (isset($row['SENDER_MOBILE']) ? $row['SENDER_MOBILE'] : '') . "',
                whatsapp_no = '" . (isset($row['SENDER_MOBILE']) ? $row['SENDER_MOBILE'] : '') . "',
                source_of_inquiry_id = '" . $leadId . "',
                inquiry_status_id = '1',
                first_followup_status_id = '1',
                requirement_details = '" . $requirementDetails . "',
                customer_address = '" . (isset($row['SENDER_ADDRESS']) ? $row['SENDER_ADDRESS'] : '') . "',
                country_id = '" . $country_id . "',
                state_id = '" . $state_id . "',
                city_id = '" . $city_id . "',
                pincode = '". (isset($row['SENDER_PINCODE']) ? $row['SENDER_PINCODE'] : '') ."',
                email = '". (isset($row['SENDER_EMAIL']) ? $row['SENDER_EMAIL'] : '') ."',
                inquiry_assigned_date = '" . date("Y-m-d") . "',
                type = 'Inquiry',
                created_from = 'Web',
                created_by_type = 'ADMIN',
                indiamart_unique_id = '" . $row['UNIQUE_QUERY_ID'] . "',
                is_deleted = 'No',
                created_at = '".date('Y-m-d H:i:s')."',
                updated_at = '".date('Y-m-d H:i:s')."'
            ";
            $ai_db->aiQuery($sqlInquiryAdd);
            echo $sqlInquiryAdd;
        } catch (Exception $e) {
            echo 'Message: ' .$e->getMessage();
        }

        //     $query1 = "INSERT INTO tbl_indiamart_external_lead SET 
        //                 unique_query_id = '" . $row['UNIQUE_QUERY_ID'] . "',
        //                 query_type = '" . $row['QUERY_TYPE'] . "',
        //                 query_time = '" . $row['QUERY_TIME'] . "',
        //                 sender_name = '" . $row['SENDER_NAME'] . "',
        //                 sender_mobile = '" . $row['SENDER_MOBILE'] . "',
        //                 sender_email = '" . $row['SENDER_EMAIL'] . "',
        //                 subject = '" . $row['SUBJECT'] . "',
        //                 sender_company = '" . $row['SENDER_COMPANY'] . "',
        //                 sender_address = '" . $row['SENDER_ADDRESS'] . "',
        //                 sender_pincode = '" . $row['SENDER_PINCODE'] . "',
        //                 sender_country_iso = '" . $row['SENDER_COUNTRY_ISO'] . "',
        //                 sender_mobile_alt = '" . $row['SENDER_MOBILE_ALT'] . "',
        //                 sender_phone = '" . $row['SENDER_PHONE'] . "',
        //                 sender_phone_alt = '" . $row['SENDER_PHONE_ALT'] . "',
        //                 sender_email_alt = '" . $row['SENDER_EMAIL_ALT'] . "',
        //                 query_product_name = '" . $row['QUERY_PRODUCT_NAME'] . "',
        //                 query_message = '" . $row['QUERY_MESSAGE'] . "',
        //                 query_mcat_name = '" . $row['QUERY_MCAT_NAME'] . "',
        //                 call_duration = '" . $row['CALL_DURATION'] . "',
        //                 receiver_mobile = '" . $row['RECEIVER_MOBILE'] . "',
        //                 receiver_catalog = '" . $row['RECEIVER_CATALOG'] . "'";
        //     $ai_db->aiQuery($query1);
    }
    echo "Data imported successfully";
}

curl_close($ch);