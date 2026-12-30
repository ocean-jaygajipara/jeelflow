<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    include("../root/config.php");
    require '../vendor/autoload.php';

    use PhpOffice\PhpSpreadsheet\IOFactory;
    $uploadDir = "../assets/uploads/customers/";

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

        if (!is_dir($uploadDir) || !is_writable($uploadDir)) {
            $response['statusCode'] = 'error';
            $response['message'] = 'Upload directory does not exist or is not writable.';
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

                // Extract data from the row
                $company_name = isset($row[0]) ? $row[0] : '';
                $customer_type = isset($row[1]) ? $row[1] : '';
                $super_stockiest_name = isset($row[2]) ? htmlspecialchars($row[2], ENT_QUOTES) : '';
                $distributor_name = isset($row[3]) ? htmlspecialchars($row[3], ENT_QUOTES) : '';
                $customer_name = isset($row[4]) ? htmlspecialchars($row[4], ENT_QUOTES) : '';
                $contact_person_name = isset($row[5]) ? htmlspecialchars($row[5], ENT_QUOTES) : '';
                $mobile_no = isset($row[6]) ? $row[6] : '';
                $whatsapp_number = isset($row[7]) ? $row[7] : '';
                $price_list_name = isset($row[8]) ? $row[8] : '';
                $address = isset($row[9]) ? htmlspecialchars($row[9], ENT_QUOTES) : '';
                $gst = isset($row[10]) ? $row[10] : '';
                $country_name = isset($row[11]) ? $row[11] : '';
                $state_name = isset($row[12]) ? $row[12] : '';
                $city_name = isset($row[13]) ? $row[13] : '';
                $route_name = isset($row[14]) ? $row[14] : '';
                $zone_name = isset($row[15]) ? $row[15] : '';
                $email = isset($row[16]) ? $row[16] : '';
                $cc_emails = isset($row[17]) ? $row[17] : '';
                $pincode = isset($row[18]) ? $row[18] : '';
                $client_code = isset($row[19]) ? $row[19] : '';
                $type_of_industry = isset($row[20]) ? htmlspecialchars($row[20], ENT_QUOTES) : '';
                $shipping_address = isset($row[21]) ? htmlspecialchars($row[21], ENT_QUOTES) : '';
                $billing_address = isset($row[22]) ? htmlspecialchars($row[22], ENT_QUOTES) : '';
                $team_person = isset($row[23]) ? $row[23] : '';
                $company_type = isset($row[24]) ? htmlspecialchars($row[24], ENT_QUOTES) : '';
                $pan_number = isset($row[25]) ? $row[25] : '';
                $cash_discount = isset($row[26]) ? $row[26] : '';
                $additional_discount = isset($row[27]) ? $row[27] : '';
                $birth_date = isset($row[28]) ? $row[28] : '';
                $latitude = isset($row[29]) ? $row[29] : '';
                $longitude = isset($row[30]) ? $row[30] : '';
                $remark = isset($row[31]) ? htmlspecialchars($row[31], ENT_QUOTES) : '';

                $isExists = "Select * FROM customer WHERE mobile_no = '$mobile_no'";
                $rowExists = $ai_db->aiGetQueryObj($isExists);
                if (count($rowExists) > 0) {
                    $response['statusCode'] = '500';
                    $response['message'] = 'Customer already exists!';
                    echo json_encode($response);
                    exit;
                }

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

                // get customer type id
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

                // get super stockiest id
                $sqlSuperStockiest = "SELECT id FROM customer WHERE customer_name = '$super_stockiest_name' AND customer_type = '1'";
                $rowSuperStockiest = $ai_db->aiGetQueryObj($sqlSuperStockiest);
                if (count($rowSuperStockiest) > 0) {
                    $super_stockiest_id = $rowSuperStockiest[0]->id;
                } else {
                    $sqlInsertSuperStockiest = "INSERT INTO customer SET 
                        customer_name = '" . $super_stockiest_name . "',
                        customer_type = '1',
                        status = '1',
                        is_deleted = 'No',
                        created_at = '" . date('Y-m-d H:i:s') . "',
                        updated_at = '" . date('Y-m-d H:i:s') . "'
                    ";
                    $ai_db->aiQuery($sqlInsertSuperStockiest);
                    $super_stockiest_id = $ai_db->aiLastInsert();
                }

                // get distributor id
                $sqlDistributor = "SELECT id FROM customer WHERE customer_name = '$distributor_name' AND customer_type = '2'";
                $rowDistributor = $ai_db->aiGetQueryObj($sqlDistributor);
                if (count($rowDistributor) > 0) {
                    $distributor_id = $rowDistributor[0]->id;
                } else {
                    $sqlInsertDistributor = "INSERT INTO customer SET 
                        customer_name = '" . $distributor_name . "',
                        customer_type = '2',
                        status = '1',
                        is_deleted = 'No',
                        created_at = '" . date('Y-m-d H:i:s') . "',
                        updated_at = '" . date('Y-m-d H:i:s') . "'
                    ";
                    $ai_db->aiQuery($sqlInsertDistributor);
                    $distributor_id = $ai_db->aiLastInsert();
                }

                // get price list id
                $sqlPriceList = "SELECT id FROM pricelist WHERE price_list_name = '$price_list_name'";
                $rowPriceList = $ai_db->aiGetQueryObj($sqlPriceList);
                if (count($rowPriceList) > 0) {
                    $price_list_id = $rowPriceList[0]->id;
                } else {
                    $sqlInsertPriceList = "INSERT INTO pricelist SET 
                        price_list_name = '" . $price_list_name . "',
                        company_name = '".$company_id."'
                    ";
                    $ai_db->aiQuery($sqlInsertPriceList);
                    $price_list_id = $ai_db->aiLastInsert();
                }
                
                // get country id
                $sqlCountry = "SELECT id FROM country WHERE country_name = '$country_name'";
                $rowCountry = $ai_db->aiGetQueryObj($sqlCountry);
                if (count($rowCountry) > 0) {
                    $country_id = $rowCountry[0]->id;
                } else {
                    $sqlInsertCountry = "INSERT INTO country SET 
                        country_name = '" . $country_name . "',
                        status = 'Active',
                        created_at = '" . date('Y-m-d H:i:s') . "',
                        last_update = '" . date('Y-m-d H:i:s') . "'
                    ";
                    $ai_db->aiQuery($sqlInsertCountry);
                    $country_id = $ai_db->aiLastInsert();
                }

                // get state id 
                $sqlState = "SELECT id FROM state WHERE state_name = '$state_name'";
                $rowState = $ai_db->aiGetQueryObj($sqlState);
                if (count($rowState) > 0) {
                    $state_id = $rowState[0]->id;
                } else {
                    $sqlInsertState = "INSERT INTO state SET 
                        state_name = '" . $state_name . "',
                        country_id = '" . $country_id . "',
                        status = 'Active',
                        created_at = '" . date('Y-m-d H:i:s') . "',
                        last_update = '" . date('Y-m-d H:i:s') . "'
                    ";
                    $ai_db->aiQuery($sqlInsertState);
                    $state_id = $ai_db->aiLastInsert();
                }

                // get city id
                $sqlCity = "SELECT id FROM city WHERE city_name = '$city_name'";
                $rowCity = $ai_db->aiGetQueryObj($sqlCity);
                if (count($rowCity) > 0) {
                    $city_id = $rowCity[0]->id;
                } else {
                    $sqlInsertCity = "INSERT INTO city SET 
                        city_name = '" . $city_name . "',
                        country_id = '" . $country_id . "',
                        state_id = '" . $state_id . "',
                        status = 'Active',
                        last_update = '" . date('Y-m-d H:i:s') . "'
                    ";
                    $ai_db->aiQuery($sqlInsertRoute);
                    $city_id = $ai_db->aiLastInsert();
                }

                // get route id
                $sqlRoute = "SELECT id FROM route WHERE route_name = '$route_name'";
                $rowRoute = $ai_db->aiGetQueryObj($sqlRoute);
                if (count($rowRoute) > 0) {
                    $route_id = $rowRoute[0]->id;
                } else {
                    $sqlInsertRoute = "INSERT INTO route SET 
                        route_name = '" . $route_name . "',
                        company_id = '" . $company_id . "',
                        country_id = '" . $country_id . "',
                        state_id = '" . $state_id . "',
                        city_id = '" . $city_id . "',
                        status = 'Active',
                        last_update = '" . date('Y-m-d H:i:s') . "'
                    ";
                    $ai_db->aiQuery($sqlInsertRoute);
                    $route_id = $ai_db->aiLastInsert();
                }

                // get zone id
                $sqlZone = "SELECT id FROM zone WHERE zone_name = '$zone_name'";
                $rowZone = $ai_db->aiGetQueryObj($sqlZone);
                if (count($rowZone) > 0) {
                    $zone_id = $rowZone[0]->id;
                } else {
                    $sqlInsertZone = "INSERT INTO zone SET 
                        zone_name = '" . $zone_name . "',
                        status = 'Active',
                        last_update = '" . date('Y-m-d H:i:s') . "'
                    ";
                    $ai_db->aiQuery($sqlInsertZone);
                    $zone_id = $ai_db->aiLastInsert();
                }

                // get type of industry
                $sqlIndustryType = "SELECT id FROM type_of_industry WHERE type = '$type_of_industry'";
                $rowIndustryType = $ai_db->aiGetQueryObj($sqlIndustryType);
                if (count($rowIndustryType) > 0) {
                    $type_of_industry_id = $rowIndustryType[0]->id;
                } else {
                    $sqlInsertIndustryType = "INSERT INTO type_of_industry SET 
                        type = '" . $type_of_industry . "',
                        is_deleted = 'No',
                        updated_at = '" . date('Y-m-d H:i:s') . "',
                        created_at = '" . date('Y-m-d H:i:s') . "'
                    ";
                    $ai_db->aiQuery($sqlInsertIndustryType);
                    $type_of_industry_id = $ai_db->aiLastInsert();
                }

                // get team person id
                $sqlTeam = "SELECT id FROM team_person WHERE team_person_type_name = '$team_person'";
                $resultTeam = $ai_db->aiGetQueryObj($sqlTeam);
                if (count($resultTeam) > 0) {
                    $team_person_id = $resultTeam[0]->id;
                } else {
                    $sqlInsertTeam = "INSERT INTO team_person SET 
                        team_person_type_name = '" . $team_person . "',
                        company_id = '" . $company_id . "',
                        is_deleted = 'No',
                        status = 'Active',
                        updated_at = '" . date('Y-m-d H:i:s') . "',
                        created_at = '" . date('Y-m-d H:i:s') . "'
                    ";
                    $ai_db->aiQuery($sqlInsertTeam);
                    $team_person_id = $ai_db->aiLastInsert();
                }

                // get company type id
                $sqlCompanyType = "SELECT id FROM company_type_mst WHERE company_type_name = '$company_type'";
                $resultCompanyType = $ai_db->aiGetQueryObj($sqlCompanyType);
                if (count($resultCompanyType) > 0) {
                    $company_type_id = $resultCompanyType[0]->id;
                } else {
                    $sqlInsertCompanyType = "INSERT INTO company_type_mst SET 
                        company_type_name = '" . $company_type . "',
                        company_id = '" . $company_id . "',
                        is_deleted = 'No',
                        status = 'Active',
                        last_update = '" . date('Y-m-d H:i:s') . "'
                    ";
                    $ai_db->aiQuery($sqlInsertCompanyType);
                    $company_type_id = $ai_db->aiLastInsert();
                }

                $isValid = true;
                if(empty($company_id)) {
                    $response['statusCode'] = '400';
                    $response['message'] = 'required';
                    $response['error']['company_id'] = 'Company is empty';
                    $isValid = false;
                }

                if(empty($customer_type_id)) {
                    $response['statusCode'] = '400';
                    $response['message'] = 'required';
                    $response['error']['customer_type_id'] = 'Customer type is empty';
                    $isValid = false;
                }

                if(empty($contact_person_name)) {
                    $response['statusCode'] = '400';
                    $response['message'] = 'required';
                    $response['error']['contact_person_name'] = 'Contact person name is empty';
                    $isValid = false;
                }

                if(empty($mobile_no)) {
                    $response['statusCode'] = '400';
                    $response['message'] = 'required';
                    $response['error']['mobile_no'] = 'Mobile no is empty';
                    $isValid = false;
                }

                if (!preg_match('/^[0-9]{10}$/', $mobile_no)) {
                    $response['statusCode'] = '400';
                    $response['message'] = 'required';
                    $response['error']['mobile_no_format'] = 'Invalid mobile number!';
                    $isValid = false;
                }

                if(empty($address)) {
                    $response['statusCode'] = '400';
                    $response['message'] = 'required';
                    $response['error']['address'] = 'Address is empty';
                    $isValid = false;
                }

                if(empty($country_id)) {
                    $response['statusCode'] = '400';
                    $response['message'] = 'required';
                    $response['error']['country_name'] = 'Country name is empty';
                    $isValid = false;
                }

                if(empty($state_id)) {
                    $response['statusCode'] = '400';
                    $response['message'] = 'required';
                    $response['error']['state_name'] = 'State name is empty';
                    $isValid = false;
                }

                if(empty($city_id)) {
                    $response['statusCode'] = '400';
                    $response['message'] = 'required';
                    $response['error']['city_name'] = 'City name is empty';
                    $isValid = false;
                }
 
                if(empty($route_id)) {
                    $response['statusCode'] = '400';
                    $response['message'] = 'required';
                    $response['error']['route_name'] = 'Route name is empty';
                    $isValid = false;
                }

                if(empty($client_code)) {
                    $response['statusCode'] = '400';
                    $response['message'] = 'required';
                    $response['error']['client_code'] = 'Client code is empty';
                    $isValid = false;
                }

                if(!empty($email)) {
                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $response['statusCode'] = '400';
                        $response['message'] = 'required';
                        $response['error']['email'] = 'Invalid email address!';
                        $isValid = false;
                    }
                } 

                if($isValid == false) {
                    echo json_encode($response);
                    exit;
                }

                $is_whatsapp_same_as_mobile = 'No';
                if($mobile_no == $whatsapp_number) {
                    $is_whatsapp_same_as_mobile = 'Yes';
                }

                if ($isValid == true) {
                    $query = "insert into customer set
                        customer_type = '".$customer_type_id."',
                        customer_name = '".$customer_name."',
                        super_stockiest_id = '".$super_stockiest_id."',
                        distributor_id = '".$distributor_id."',
                        contact_person_name = '".$contact_person_name."',
                        mobile_no = '".$mobile_no."',
                        whatsapp_no = '".$whatsapp_number."',
                        is_whatsapp_same_as_mobile = '".$is_whatsapp_same_as_mobile."',
                        address_line1 = '".$address."',
                        client_code = '".$client_code."',
                        country_id = '".$country_id."',
                        state_id = '".$state_id."',
                        city_id = '".$city_id."',
                        route_id = '".$route_id."',
                        shipping_address = '".$shipping_address."',
                        billing_address = '".$billing_address."',
                        zone_id = '".$zone_id."',
                        pincode = '".$pincode."',
                        email = '".$email."',
                        cc_email = '".$cc_emails."',
                        gst_number = '".$gst."',
                        pricelist_id = '".$price_list_id."',
                        company_id = '".$company_id."',
                        type_of_industry_id = '".$type_of_industry_id."',
                        team_person_id = '".$team_person_id."',
                        company_type_id = '".$company_type_id."',
                        pan_number = '".$pan_number."',
                        cash_discount = '".$cash_discount."',
                        additional_discount = '".$additional_discount."',
                        birth_date = '".$birth_date."',
                        latitude = '".$latitude."',
                        longitude = '".$longitude."',
                        other = '".$remark."',
                        flag = 'customer',
                        status = '1',
                        created_by = '".date('Y-m-d H:i:s')."',
                        created_at = '".date('Y-m-d H:i:s')."',
                        is_deleted = 'No',
                        updated_by = '".date('Y-m-d H:i:s')."',
                        updated_at = '".date('Y-m-d H:i:s')."'
                    ";
                    $ai_db->aiQuery($query);
                    $lastId = $ai_db->aiLastInsert();

                    $qryAccount = "SELECT count(*) as total FROM account ORDER BY id DESC LIMIT 1";
                    $resultAccount = $ai_db->aiGetQuery($qryAccount);

                    if (count($resultAccount) > 0) {
                        $lastAccountNo = $resultAccount[0]['total'];
                        $nextNumber = intval($lastAccountNo) + 1;
                    } else {
                        $nextNumber = 1;
                    }
                    $account_number = "ACC-" . date("Ymd") . "-" . str_pad($nextNumber, 3, "0", STR_PAD_LEFT);
                    
                    $queryAccount = "INSERT INTO account SET
                        company_id = '$company_id',
                        account_name = '$customer_name',
                        customer_type_id = '$customer_type',
                        customer_id = '$lastId',
                        account_number = '$account_number',
                        credit_limit = '0',
                        created_at = '".date('Y-m-d H:i:s')."',
                        updated_at = '".date('Y-m-d H:i:s')."'
                    ";
                    $ai_db->aiQuery($queryAccount);
                }
            }

            $response['statusCode'] = '200';
            $response['message'] = 'Customer data imported successfully!';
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