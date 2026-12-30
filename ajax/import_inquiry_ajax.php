<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    include("../root/config.php");
    require '../vendor/autoload.php';

    use PhpOffice\PhpSpreadsheet\IOFactory;
    $uploadDir = "../assets/uploads/inquiry/";

    if (isset($_FILES['excelFile']['name']) && !empty($_FILES['excelFile']['name'])) {
        $fileName = str_replace(' ', '-', basename($_FILES['excelFile']['name']));
        $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
        $fileBaseName = pathinfo($fileName, PATHINFO_FILENAME);
        $newFileName = $fileBaseName . '_' . date('Y-m-d-H-i-s') . '.' . $fileExtension;
        $targetFilePath = $uploadDir . $newFileName;

        if ($fileExtension != "xlsx" && $fileExtension != "xls") {
            $response['statusCode'] = 'error';
            $response['message'] = 'Invalid file type. Please upload an Excel file.';
            echo json_encode($response);
            exit;
        }

        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0777, true)) {
                $response['statusCode'] = 'error';
                $response['message'] = 'Failed to create upload directory.';
                echo json_encode($response);
                exit;
            }
        }
        
        // Check if directory is writable
        if (!is_writable($uploadDir)) {
            $response['statusCode'] = 'error';
            $response['message'] = 'Upload directory is not writable.';
            echo json_encode($response);
            exit;
        }
    
        if (move_uploaded_file($_FILES['excelFile']['tmp_name'], $targetFilePath)) {
        } else {
            $response['statusCode'] = 'error';
            $response['message'] = 'Failed to upload the file. Error code: ' . $_FILES['excelFile']['error'];
            echo json_encode($response);
            exit;
        }

        try {
            // Load the Excel file
            $spreadsheet = IOFactory::load($targetFilePath);
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray();

            foreach ($rows as $index => $row) {
                // Skip the header row
                if ($index == 0) continue;

                $company_name = isset($row[0]) ? $row[0] : '';
                $customer_type = isset($row[1]) ? $row[1] : '';
                $customer_name = isset($row[2]) ? $row[2] : '';
                $contact_person_name = isset($row[3]) ? $row[3] : '';
                $mobile = isset($row[4]) ? $row[4] : '';
                $whatsapp_no = isset($row[5]) ? $row[5] : '';
                $source_of_inquiry = isset($row[6]) ? $row[6] : '';
                $status = isset($row[7]) ? $row[7] : '';
                $requirement_details = isset($row[8]) ? $row[8] : '';
                $customer_address = isset($row[9]) ? $row[9] : '';
                $country = isset($row[10]) ? $row[10] : '';
                $state = isset($row[11]) ? $row[11] : '';
                $city = isset($row[12]) ? $row[12] : '';
                $route = isset($row[13]) ? $row[13] : '';
                $zone = isset($row[14]) ? $row[14] : '';
                $shipping_address = isset($row[15]) ? $row[15] : '';
                $billing_address = isset($row[16]) ? $row[16] : '';
                $pincode = isset($row[17]) ? $row[17] : '';
                $email = isset($row[18]) ? $row[18] : '';
                $inquiry_created_by = isset($row[19]) ? $row[19] : '';
                $inquiry_assigned_to = isset($row[20]) ? $row[20] : '';
                $priority = isset($row[21]) ? $row[21] : '';
                $type_of_industry = isset($row[22]) ? $row[22] : '';
                $gst_no = isset($row[23]) ? $row[23] : '';
                $customer_birthdate = isset($row[24]) ? $row[24] : '';
                $date_of_call = isset($row[25]) ? $row[25] : '';
                $inquiry_assigned_date = isset($row[26]) ? $row[26] : '';
                $others = isset($row[27]) ? $row[27] : '';

                // get company id
                $sqlCompany = "SELECT id FROM company WHERE company_name = '$company_name'";
                $rowCompany = $ai_db->aiGetQueryObj($sqlCompany);
                if (count($rowCompany) > 0) {
                    $company_id = $rowCompany[0]->id;
                } else {
                    $sqlInsertCompany = "INSERT INTO company SET 
                        company_name = '" . $company_name . "',
                        status = 'Active',
                        is_deleted = 'No',
                        created_at = '" . date('Y-m-d H:i:s') . "',
                        updated_at = '" . date('Y-m-d H:i:s') . "'
                    ";
                    $ai_db->aiQuery($sqlInsertCompany);
                    $company_id = $ai_db->aiLastInsert();
                }

                // get customer type
                $sqlCustomerType = "SELECT id FROM customer_type WHERE customer_type = '$customer_type'";
                $rowCustomerType = $ai_db->aiGetQueryObj($sqlCustomerType);
                if (count($rowCustomerType) > 0) {
                    $customer_type_id = $rowCustomerType[0]->id;
                } else {
                    $sqlInsertCustomerType = "INSERT INTO customer_type SET 
                        customer_type = '" . $customer_type . "',
                        status = 'Active',
                        is_deleted = 'No',
                        created_at = '" . date('Y-m-d H:i:s') . "',
                        last_update = '" . date('Y-m-d H:i:s') . "'
                    ";
                    $ai_db->aiQuery($sqlInsertCustomerType);
                    $customer_type_id = $ai_db->aiLastInsert();
                }

                // get source of inquiry
                $sqlSourceOfInquiry = "SELECT id FROM lead_source WHERE name = '$source_of_inquiry'";
                $rowSourceOfInquiry = $ai_db->aiGetQueryObj($sqlSourceOfInquiry);
                if (count($rowSourceOfInquiry) > 0) {
                    $source_of_inquiry_id = $rowSourceOfInquiry[0]->id;
                } else {
                    $sqlInsertSourceOfInquiry = "INSERT INTO lead_source SET 
                        name = '" . $source_of_inquiry . "',
                        is_deleted = 'No',
                        created_at = '" . date('Y-m-d H:i:s') . "',
                        last_update = '" . date('Y-m-d H:i:s') . "'
                    ";
                    $ai_db->aiQuery($sqlInsertSourceOfInquiry);
                    $source_of_inquiry_id = $ai_db->aiLastInsert();
                }

                // get status
                $sqlStatus = "SELECT id FROM status_master WHERE status_name = '$status'";
                $rowStatus = $ai_db->aiGetQueryObj($sqlStatus);
                if (count($rowStatus) > 0) {
                    $status_id = $rowStatus[0]->id;
                } else {
                    $sqlInsertStatus = "INSERT INTO status_master SET 
                        status_name = '" . $status . "',
                        is_deleted = 'No',
                        created_at = '" . date('Y-m-d H:i:s') . "',
                        updated_at = '" . date('Y-m-d H:i:s') . "'
                    ";
                    $ai_db->aiQuery($sqlInsertStatus);
                    $status_id = $ai_db->aiLastInsert();
                }

                // get country
                $sqlCountry = "SELECT id FROM country WHERE country_name = '$country'";
                $rowCountry = $ai_db->aiGetQueryObj($sqlCountry);
                if (count($rowCountry) > 0) {
                    $country_id = $rowCountry[0]->id;
                } else {
                    $sqlInsertCountry = "INSERT INTO country SET 
                        country_name = '" . $country . "',
                        is_deleted = 'No',
                        created_at = '" . date('Y-m-d H:i:s') . "',
                        last_update = '" . date('Y-m-d H:i:s') . "'
                    ";
                    $ai_db->aiQuery($sqlInsertCountry);
                    $country_id = $ai_db->aiLastInsert();
                }

                // get state
                $sqlState = "SELECT id FROM state WHERE state_name = '$state'";
                $rowState = $ai_db->aiGetQueryObj($sqlState);
                if (count($rowState) > 0) {
                    $state_id = $rowState[0]->id;
                } else {
                    $sqlInsertState = "INSERT INTO state SET 
                        state_name = '" . $state . "',
                        country_id = '" . $country_id . "',
                        is_deleted = 'No',
                        status = 'Active',
                        created_at = '" . date('Y-m-d H:i:s') . "',
                        last_update = '" . date('Y-m-d H:i:s') . "'
                    ";
                    $ai_db->aiQuery($sqlInsertState);
                    $state_id = $ai_db->aiLastInsert();
                }

                // get city
                $sqlCity = "SELECT id FROM city WHERE city_name = '$city'";
                $rowCity = $ai_db->aiGetQueryObj($sqlCity);
                if (count($rowCity) > 0) {
                    $city_id = $rowCity[0]->id;
                } else {
                    $sqlInsertCity = "INSERT INTO city SET 
                        city_name = '" . $city . "',
                        state_id = '" . $state_id . "',
                        country_id = '" . $country_id . "',
                        is_deleted = 'No',
                        status = 'Active',
                        last_update = '" . date('Y-m-d H:i:s') . "'
                    ";
                    $ai_db->aiQuery($sqlInsertCity);
                    $city_id = $ai_db->aiLastInsert();
                }

                // get route id
                $sqlRoute = "SELECT id FROM route WHERE route_name = '$route'";
                $rowRoute = $ai_db->aiGetQueryObj($sqlRoute);
                if (count($rowRoute) > 0) {
                    $route_id = $rowRoute[0]->id;
                } else {
                    $sqlInsertRoute = "INSERT INTO route SET 
                        route_name = '" . $route . "',
                        city_id = '" . $city_id . "',
                        state_id = '" . $state_id . "',
                        country_id = '" . $country_id . "',
                        is_deleted = 'No',
                        status = 'Active',
                        last_update = '" . date('Y-m-d H:i:s') . "'
                    ";
                    $ai_db->aiQuery($sqlInsertRoute);
                    $route_id = $ai_db->aiLastInsert();
                }

                // get zone id
                $sqlZone = "SELECT id FROM zone WHERE zone_name = '$zone'";
                $rowZone = $ai_db->aiGetQueryObj($sqlZone);
                if (count($rowZone) > 0) {
                    $zone_id = $rowZone[0]->id;
                } else {
                    $sqlInsertZone = "INSERT INTO zone SET 
                        zone_name = '" . $zone . "',
                        is_deleted = 'No',
                        status = 'Active',
                        last_update = '" . date('Y-m-d H:i:s') . "'
                    ";
                    $ai_db->aiQuery($sqlInsertZone);
                    $zone_id = $ai_db->aiLastInsert();
                }

                // get inquiry created by 
                $sqlInquiryCreatedBy = "SELECT id FROM team_person WHERE team_person_type_name = '$inquiry_created_by'";
                $rowInquiryCreatedBy = $ai_db->aiGetQueryObj($sqlInquiryCreatedBy);
                if (count($rowInquiryCreatedBy) > 0) {
                    $inquiry_created_by_id = $rowInquiryCreatedBy[0]->id;
                } else {
                    $sqlInsertInquiryCreatedBy = "INSERT INTO team_person SET 
                        team_person_type_name = '" . $inquiry_created_by . "',
                        company_id = '" . $company_id . "',
                        is_deleted = 'No',
                        status = 'Active',
                        created_at = '" . date('Y-m-d H:i:s') . "',
                        updated_at = '" . date('Y-m-d H:i:s') . "'
                    ";
                    $ai_db->aiQuery($sqlInsertInquiryCreatedBy);
                    $inquiry_created_by_id = $ai_db->aiLastInsert();
                }

                // get inquiry assigned to
                $sqlInquiryAssignedTo = "SELECT id FROM team_person WHERE team_person_type_name = '$inquiry_assigned_to'";
                $rowInquiryAssignedTo = $ai_db->aiGetQueryObj($sqlInquiryAssignedTo);
                if (count($rowInquiryAssignedTo) > 0) {
                    $inquiry_assigned_to_id = $rowInquiryAssignedTo[0]->id;
                } else {
                    $sqlInsertInquiryAssignedTo = "INSERT INTO team_person SET 
                        team_person_type_name = '" . $inquiry_assigned_to . "',
                        company_id = '" . $company_id . "',
                        is_deleted = 'No',
                        status = 'Active',
                        created_at = '" . date('Y-m-d H:i:s') . "',
                        updated_at = '" . date('Y-m-d H:i:s') . "'
                    ";
                    $ai_db->aiQuery($sqlInsertInquiryAssignedTo);
                    $inquiry_assigned_to_id = $ai_db->aiLastInsert();
                }

                // get type of industry
                $sqlTypeOfIndustry = "SELECT id FROM industry_type WHERE industry_name = '$type_of_industry'";
                $rowTypeOfIndustry = $ai_db->aiGetQueryObj($sqlTypeOfIndustry);
                if (count($rowTypeOfIndustry) > 0) {
                    $type_of_industry_id = $rowTypeOfIndustry[0]->id;
                } else {
                    $sqlInsertTypeOfIndustry = "INSERT INTO industry_type SET 
                        industry_name = '" . $type_of_industry . "',
                        is_deleted = 'No',
                        status = 'Active',
                        last_update = '" . date('Y-m-d H:i:s') . "'
                    ";
                    $ai_db->aiQuery($sqlInsertTypeOfIndustry);
                    $type_of_industry_id = $ai_db->aiLastInsert();
                }

                // get priority id
                // $sqlPriority = "SELECT id FROM inquiry_priority WHERE priority_name = '$priority'";
                // $rowPriority = $ai_db->aiGetQueryObj($sqlPriority);
                // if (count($rowPriority) > 0) {
                //     $priority_id = $rowPriority[0]->id;
                // } else {
                //     $sqlInsertPriority = "INSERT INTO inquiry_priority SET 
                //         priority_name = '" . $priority . "',
                //         is_deleted = 'No',
                //         status = 'Active',
                //         created_at = '" . date('Y-m-d H:i:s') . "',
                //         updated_at = '" . date('Y-m-d H:i:s') . "'
                //     ";
                //     $ai_db->aiQuery($sqlInsertPriority);
                //     $priority_id = $ai_db->aiLastInsert();
                // }

                $isValid = true;
                if(empty($company_id)) {
                    $response['statusCode'] = '400';
                    $response['message'] = 'required';
                    $response['error']['company_id'] = 'Company name is empty';
                    $isValid = false;
                }

                if(empty($customer_type_id)) {
                    $response['statusCode'] = '400';
                    $response['message'] = 'required';
                    $response['error']['customer_type'] = 'Customer type is empty';
                    $isValid = false;
                }

                if(empty($customer_name)) {
                    $response['statusCode'] = '400';
                    $response['message'] = 'required';
                    $response['error']['customer_name'] = 'Customer name is empty';
                    $isValid = false;
                }

                if(empty($mobile)) {
                    $response['statusCode'] = '400';
                    $response['message'] = 'required';
                    $response['error']['mobile'] = 'Mobile is empty';
                    $isValid = false;
                }

                if(empty($status_id)) {
                    $response['statusCode'] = '400';
                    $response['message'] = 'required';
                    $response['error']['status'] = 'Status is empty';
                    $isValid = false;
                }

                if(empty($inquiry_created_by_id)) {
                    $response['statusCode'] = '400';
                    $response['message'] = 'required';
                    $response['error']['inquiry_created_by'] = 'Inquiry created by is empty';
                    $isValid = false;
                }

                if(empty($inquiry_assigned_to_id)) {
                    $response['statusCode'] = '400';
                    $response['message'] = 'required';
                    $response['error']['inquiry_assigned_to'] = 'Inquiry assigned to is empty';
                    $isValid = false;
                }

                if(empty($type_of_industry_id)) {
                    $response['statusCode'] = '400';
                    $response['message'] = 'required';
                    $response['error']['type_of_industry'] = 'Type of industry is empty';
                    $isValid = false;
                }

                if($isValid == false) {
                    echo json_encode($response);
                    exit;
                }

                if ($isValid == true) {
                    $inquiryNo = $ai_core->aiNextInquiryNumber();
                    
                    $add_qry = "INSERT INTO inquiry SET 
                        customer_type_id = '".$customer_type_id."',
                        company_id = '".$company_id."',
                        inquiry_number = '".$inquiryNo."',
                        customer_name = '".$customer_name."',
                        person_name = '".$contact_person_name."',
                        mobile = '".$mobile."',
                        whatsapp_no = '".$whatsapp_no."',
                        source_of_inquiry_id = '".$source_of_inquiry_id."',
                        first_followup_status_id = '".$status_id."',
                        inquiry_status_id = '".$status_id."',
                        requirement_details = '".$requirement_details."',
                        customer_address = '".$customer_address."',
                        country_id = '".$country_id."',
                        state_id = '".$state_id."',
                        city_id = '".$city_id."',
                        route_id = '".$route_id."',
                        zone_id = '".$zone_id."',
                        shipping_address = '".$shipping_address."',
                        billing_address = '".$billing_address."',
                        pincode = '".$pincode."',
                        inquiry_created_by_id = '".$inquiry_created_by_id."',
                        inquiry_assigned_to_id = '".$inquiry_assigned_to_id."',
                        email = '".$email."',
                        priority_id = '".$priority_id."',
                        industry_type_id = '".$type_of_industry_id."',
                        gst_no = '".$gst_no."',
                        customer_birthdate = '".$customer_birthdate."',
                        date_of_call = '".$date_of_call."',
                        inquiry_assigned_date = '".$inquiry_assigned_date."',
                        others = '".$others."',
                        type = 'Inquiry',
                        created_from = 'Web',
                        created_by_id = '".$_SESSION['login_id']."',
                        created_by_type = '".$_SESSION['login_type']."',
                        is_deleted = 'No',
                        created_at = '".date('Y-m-d H:i:s')."',
                        updated_at = '".date('Y-m-d H:i:s')."'";
                    $ai_db->aiQuery($add_qry);
                    $product_id = $ai_db->aiLastInsert();
                }
            }

            $response['statusCode'] = '200';
            $response['message'] = 'Inquiry data imported successfully!';
            echo json_encode($response);
            exit;
        } catch (Exception $e) {
            $response['statusCode'] = '500';
            $response['message'] = 'Error loading file: ' . $e->getMessage();
            echo json_encode($response);
            exit;
        }
    } else {
        $response['statusCode'] = '500';
        $response['message'] = 'No file uploaded.';
        echo json_encode($response);
        exit;
    }
?>