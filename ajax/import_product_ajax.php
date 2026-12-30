<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../root/config.php");
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$uploadDir = "../assets/uploads/products/";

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
            $category_name = isset($row[0]) ? $row[0] : '';
            $sub_category_name = isset($row[1]) ? $row[1] : '';
            $product_name = isset($row[2]) ? $row[2] : '';
            $unit = isset($row[3]) ? $row[3] : '';
            $display_unit = isset($row[4]) ? $row[4] : '';
            $tax = isset($row[5]) ? $row[5] : '';
            $hsn = isset($row[6]) ? $row[6] : '';
            $description = isset($row[7]) ? $row[7] : '';
            $product_variant = isset($row[8]) ? $row[8] : '';
            $mrp = isset($row[9]) ? $row[9] : '';
            $item_code = isset($row[10]) ? $row[10] : '';
            $inner = isset($row[11]) ? $row[11] : '';
            $outer = isset($row[12]) ? $row[12] : '';
            $minimum_stock = isset($row[13]) ? $row[13] : '';
            $maximum_stock = isset($row[14]) ? $row[14] : '';
            $product_weight = isset($row[15]) ? $row[15] : '';
            $company_name = isset($row[16]) ? $row[16] : '';

            $isExists = "Select * FROM product_pricing WHERE product_code = '$item_code'";
            $rowExists = $ai_db->aiGetQueryObj($isExists);
            if (count($rowExists) > 0) {
                // $response['statusCode'] = '500';
                // $response['message'] = 'Product already exists!';
                // echo json_encode($response);
                continue;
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

            // unit
            $sqlUnit = "SELECT id FROM unit WHERE unit_name = '$unit'";
            $rowUnit = $ai_db->aiGetQueryObj($sqlUnit);
            if (count($rowUnit) > 0) {
                $unit_id = $rowUnit[0]->id;
            } else {
                $sqlInsertUnit = "INSERT INTO unit SET 
                        unit_name = '" . $unit . "',
                        company_id = '" . $company_id . "',
                        status = 'Active',
                        last_update = '" . date('Y-m-d H:i:s') . "'";
                $ai_db->aiQuery($sqlInsertUnit);
                $unit_id = $ai_db->aiLastInsert();
            }

            // get display unit id
            $sqlDisplayUnit = "SELECT id FROM unit WHERE unit_name = '$display_unit'";
            $rowDisplayUnit = $ai_db->aiGetQueryObj($sqlDisplayUnit);
            if (count($rowDisplayUnit) > 0) {
                $display_unit_id = $rowDisplayUnit[0]->id;
            } else {
                $sqlInsertDisplayUnit = "INSERT INTO unit SET 
                        unit_name = '" . $display_unit . "',
                        company_id = '" . $company_id . "',
                        status = 'Active',
                        last_update = '" . date('Y-m-d H:i:s') . "'";
                $ai_db->aiQuery($sqlInsertDisplayUnit);
                $display_unit_id = $ai_db->aiLastInsert();
            }

            // get product category id
            $sqlCategory = "SELECT id FROM product_category WHERE category_name = '" . $category_name . "'";
            $rowCategory = $ai_db->aiGetQueryObj($sqlCategory);
            if (count($rowCategory) > 0) {
                $product_category_id = $rowCategory[0]->id;
            } else {
                $sqlInsertCategory = "INSERT INTO product_category SET 
                        category_name = '" . $category_name . "',
                        company_id = '" . $company_id . "',
                        status = 'Active',
                        is_deleted = 'No',
                        last_update = '" . date('Y-m-d H:i:s') . "'";
                $ai_db->aiQuery($sqlInsertCategory);
                $product_category_id = $ai_db->aiLastInsert();
            }

            // get sub category id
            $sqlSubCategory = "SELECT id FROM product_subcategory WHERE subcategory_name = '" . $sub_category_name . "'";
            $rowSubCategory = $ai_db->aiGetQueryObj($sqlSubCategory);
            if (count($rowSubCategory) > 0) {
                $sub_category_id = $rowSubCategory[0]->id;
            } else {
                $sqlInsertSubCategory = "INSERT INTO product_subcategory SET 
                        subcategory_name = '" . $sub_category_name . "',
                        category_id = '" . $product_category_id . "',
                        company_id = '" . $company_id . "',
                        status = 'Active',
                        is_deleted = 'No',
                        last_update = '" . date('Y-m-d H:i:s') . "'";
                $ai_db->aiQuery($sqlInsertSubCategory);
                $sub_category_id = $ai_db->aiLastInsert();
            }

            // get product variant id
            if ($product_variant == 'Without Variant') {
                $product_variant_id = 0;
            } else {
                $sqlVariant = "SELECT id FROM product_variant WHERE variant_name = '$product_variant'";
                $rowVariant = $ai_db->aiGetQueryObj($sqlVariant);
                if (count($rowVariant) > 0) {
                    $product_variant_id = $rowVariant[0]->id;
                } else {
                    $sqlInsertVariant = "INSERT INTO product_variant SET 
                            variant_name = '" . $product_variant . "',
                            company_id = '" . $company_id . "',
                            status = 'Active',
                            is_deleted = 'No',
                            last_update = '" . date('Y-m-d H:i:s') . "'";
                    $ai_db->aiQuery($sqlInsertVariant);
                    $product_variant_id = $ai_db->aiLastInsert();
                }
            }

            $isValid = true;
            if (empty($product_category_id)) {
                $response['statusCode'] = '400';
                $response['message'] = 'required';
                $response['error']['product_category'] = 'Product category is empty';
                $isValid = false;
            }

            if (empty($sub_category_id)) {
                $response['statusCode'] = '400';
                $response['message'] = 'required';
                $response['error']['product_subcategory'] = 'Product subcategory is empty';
                $isValid = false;
            }

            if (empty($product_name)) {
                $response['statusCode'] = '400';
                $response['message'] = 'required';
                $response['error']['product_name'] = 'Product name is empty';
                $isValid = false;
            }

            if (empty($unit_id)) {
                $response['statusCode'] = '400';
                $response['message'] = 'required';
                $response['error']['unit'] = 'Unit is empty';
                $isValid = false;
            }

            if (empty($mrp)) {
                $response['statusCode'] = '400';
                $response['message'] = 'required';
                $response['error']['mrp'] = 'MRP is empty';
                $isValid = false;
            }

            if (empty($item_code)) {
                $response['statusCode'] = '400';
                $response['message'] = 'required';
                $response['error']['item_code'] = 'Item code is empty';
                $isValid = false;
            }

            if (empty($company_id)) {
                $response['statusCode'] = '400';
                $response['message'] = 'required';
                $response['error']['company_name'] = 'Company name is empty';
                $isValid = false;
            }

            if ($isValid == false) {
                echo json_encode($response);
                exit;
            }

            if ($isValid == true) {
                $productSql = "select * from product where category_id = '" . $product_category_id . "' and subcategory_id = '" . $sub_category_id . "' and product_name = '" . mysqli_real_escape_string($ai_conn, $product_name) . "' limit 1";
                $productRow = $ai_db->aiGetQueryObj($productSql);

                if (count($productRow) == 0) {
                    $add_qry = "INSERT INTO product SET 
                            company_id = '" . $company_id . "',	   
                            category_id ='" . $product_category_id . "',
                            subcategory_id ='" . $sub_category_id . "',
                            product_name ='" . mysqli_real_escape_string($ai_conn, $product_name) . "',
                            gst ='" . $tax . "',
                            order_unit ='" . $unit_id . "',
                            display_unit ='" . $display_unit_id . "',
                            hsn ='" . $hsn . "',
                            description = '" . $description . "',
                            is_excel_imported = 'Yes',
                            is_deleted = 'No',
                            last_update = '" . date('Y-m-d H:i:s') . "',
                            status ='Active'";
                    $ai_db->aiQuery($add_qry);
                    $product_id = $ai_db->aiLastInsert();
                } else {
                    $product_id = $productRow[0]->id;
                }

                $addQuery = "
                        INSERT INTO product_pricing SET 
                            product_id = '" . $product_id . "',
                            variant_id = '" . $product_variant_id . "',
                            product_code = '" . $item_code . "',
                            product_weight = '" . $product_weight . "',
                            price = '" . $mrp . "',
                            bag_qty_inner = '" . $inner . "',
                            box_qty_outer = '" . $outer . "',
                            min_stock = '" . $minimum_stock . "',
                            max_stock = '" . $maximum_stock . "',
                            is_deleted = 'No',
                            including_gst = '0',
                            last_update = '" . date('Y-m-d H:i:s') . "'
                    ";
                $ai_db->aiQuery($addQuery);
            }
        }

        $response['statusCode'] = '200';
        $response['message'] = 'Product data imported successfully!';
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
