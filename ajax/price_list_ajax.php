<?php
    include('../root/config.php');
    $action = $_POST['action'];

    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    if($action == 'get_products') {
        $category_id = $_POST['category_id'];
        $subcategory_id = $_POST['subcategory_id'];
        $price_list_id = $_POST['price_list_id'];

        $sqlPriceList = "select * from pricelist where id = '" . $price_list_id . "'";
        $resultPriceList = $ai_db->aiGetQueryObj($sqlPriceList);
        $price_list_company_id = $resultPriceList[0]->company_id;

        $qry = "
            SELECT 
                p.*, 
                pp.product_code, 
                pp.price,
                pp.id as product_pricing_id,
                plp.discounted_selling_price,
                plp.discounted_amount,
                plp.discount_percentage_value     
            FROM product p 
            LEFT JOIN product_pricing pp ON pp.product_id = p.id
            LEFT JOIN price_list_products plp ON plp.product_pricing_id = pp.id AND plp.price_list_id = '" . $price_list_id . "' 
            WHERE p.category_id = '".$category_id."' 
            AND p.subcategory_id = '".$subcategory_id."' 
            AND p.is_deleted = 'No' 
            AND p.status = 'Active' 
            AND pp.is_deleted = 'No' 
            AND p.company_id = '" . $price_list_company_id . "'";
        $resultProducts = $ai_db->aiGetQueryObj($qry);

        $res = array('statusCode' => 200, 'message' => 'Products fetched successfully', 'data' => $resultProducts);
        echo json_encode($res);
        exit;
    }

    if($action == 'get_subcategory') {
        $category_id = $_POST['category_id'];
        $qry = "select * from product_subcategory where category_id = '" . $category_id . "'";
        $row = $ai_db->aiGetQueryObj($qry);
        $options = '';
        
        foreach($row as $r) {
            $options .= '<option value="' . $r->id . '">' . $r->subcategory_name . '</option>';
        }
        echo $options;
        exit;
    }

    if($action == 'delete_price_list') {
        $id = $_POST['id'];
        $qry = "update pricelist set is_deleted = 'Yes' where id = '" . $id . "'";
        $ai_db->aiQuery($qry);

        $res = array('statusCode' => 200, 'message' => 'Price list deleted successfully');
        echo json_encode($res);
        exit;
    }

    if($action == 'update_price_list') {
        $company_id = $_POST['company_id'];
        $price_list_name = $_POST['price_list_name'];
        $id = $_POST['id'];

        $isduplicate = "select * from pricelist where company_id = '" . $company_id . "' and price_list_name = '" . $price_list_name . "' and id != '" . $id . "'";
        $row = $ai_db->aiGetQueryObj($isduplicate);

        if (count($row) > 0) {
            if($row[0]->is_deleted == 'Yes') {
                $qry = "update pricelist set company_id = '" . $company_id . "', price_list_name = '" . $price_list_name . "', is_deleted = 'No' where id = '" . $row[0]->id . "'";
                $ai_db->aiQuery($qry);

                $res = array('statusCode' => 200, 'message' => 'Price list updated successfully');
                echo json_encode($res);
                exit;
            } else {
                $res = array('statusCode' => 400, 'message' => 'Price list already exists');
                echo json_encode($res);
                exit;
            }
        } else {
            $sql = "update pricelist set 
                company_id = '" . $company_id . "',
                price_list_name = '" . $price_list_name . "',
                modified_by = '" . $_SESSION['login_id'] . "',
                modified_by_type = '" . $_SESSION['login_type'] . "',
                modified_date = '" . date('Y-m-d H:i:s') . "' where id = '" . $id . "'
            ";
            $ai_db->aiQuery($sql);

            $res = array('statusCode' => 200, 'message' => 'Price list updated successfully');
            echo json_encode($res);
            exit;
        }
    }

    if($action == 'insert_price_list') {
        $company_id = $_POST['company_id'];
        $price_list_name = $_POST['price_list_name'];

        $isduplicate = "select * from pricelist where company_id = '" . $company_id . "' and price_list_name = '" . $price_list_name . "'";
        $row = $ai_db->aiGetQueryObj($isduplicate);

        if (count($row) > 0) {
            if($row[0]->is_deleted == 'Yes') {
                $qry = "update pricelist set company_id = '" . $company_id . "', price_list_name = '" . $price_list_name . "', is_deleted = 'No' where id = '" . $row[0]->id . "'";
                $ai_db->aiQuery($qry);

                $res = array('statusCode' => 200, 'message' => 'Price list added successfully');
                echo json_encode($res);
                exit;
            } else {
                $res = array('statusCode' => 400, 'message' => 'Price list already exists');
                echo json_encode($res);
                exit;
            }
        } else {
            $sql = "INSERT INTO pricelist SET 
                company_id = '" . $company_id . "',
                price_list_name = '" . $price_list_name . "',
                created_by = '".$_SESSION['login_id']."',
                created_by_type = '".$_SESSION['login_type']."',
                created_date = '".date('Y-m-d H:i:s')."',
                is_deleted = 'No',
                is_active = 'Active',
                entry_flag = 'Web'
            ";
            $ai_db->aiQuery($sql);

            $res = array('statusCode' => 200, 'message' => 'Price list added successfully');
            echo json_encode($res);
            exit;
        }
    }
?>