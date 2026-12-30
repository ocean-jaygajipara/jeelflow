<?php
    include('../root/config.php');
    $action = $_POST['action'];

    header('Content-Type: application/json');
    $response = array();
    $response['statusCode'] = "400";
    $response['message'] = "Invalid request";
   
    try {
            if($_SERVER['REQUEST_METHOD'] != 'POST')
            {
                $response['statusCode'] = "400";
                $response['message'] = "Invalid request method";
                goto returnResponse;
            }

        $company_id = $_POST['company_id'];
        $price_list_id = $_POST['price_list_id'];
        $category_id = $_POST['category_id'];
        $subcategory_id = $_POST['subcategory_id'];
        $product_id = $_POST['product_id'];
        $product_pricing_id = $_POST['product_pricing_id'];
        $price = $_POST['price'];
        $discounted_selling_price = $_POST['discounted_selling_price'];
        $discounted_amount = $_POST['discounted_amount'];
        $discount_percentage_value = $_POST['discount_percentage_value'];
        $login_user_id = $_SESSION['login_id'];
        $login_type = $_SESSION['login_type'];

        $total_product = count($product_id);

            for($i = 0; $i < $total_product; $i++) {
                $product_id_row = $product_id[$i];
                $product_pricing_id_row = $product_pricing_id[$i];
                $price_row = $price[$i];
                $discounted_selling_price_row = $discounted_selling_price[$i];
                $discounted_amount_row = $discounted_amount[$i];
                $discount_percentage_value_row = $discount_percentage_value[$i];

                $checkQry = "SELECT * FROM price_list_products WHERE company_id = '" . $company_id . "' AND category_id = '" . $category_id . "' AND subcategory_id = '" . $subcategory_id . "' AND product_id = '" . $product_id_row . "' AND product_pricing_id = '" . $product_pricing_id_row . "' and price_list_id = '" . $price_list_id . "'";
                $checkResult = $ai_db->aiGetQueryObj($checkQry);

                if (count($checkResult)) {
                    $qry = "UPDATE price_list_products 
                    SET 
                        price = '" . $price_row . "', 
                        discounted_selling_price = '" . $discounted_selling_price_row . "', 
                        discounted_amount = '" . $discounted_amount_row . "', 
                        discount_percentage_value = '" . $discount_percentage_value_row . "' 
                        WHERE id = '" . $checkResult[0]->id . "'";
                    $result = $ai_db->aiQuery($qry);
                }
                else 
                {
                    $qry = "INSERT INTO price_list_products (
                        company_id, 
                        category_id, 
                        subcategory_id, 
                        price_list_id, 
                        product_id, 
                        product_pricing_id, 
                        price, 
                        discounted_selling_price, 
                        discounted_amount, 
                        discount_percentage_value,
                        created_by,
                        created_by_type 
                        )
                    VALUES (
                    '" . $company_id . "', 
                    '" . $category_id . "', 
                    '" . $subcategory_id . "', 
                    '" . $price_list_id . "', 
                    '" . $product_id_row . "', 
                    '" . $product_pricing_id_row . "', 
                    '" . $price_row . "', 
                    '" . $discounted_selling_price_row . "', 
                    '" . $discounted_amount_row . "', 
                    '" . $discount_percentage_value_row . "',
                    '" . $login_user_id . "',
                    '" . $login_type . "'
                    )";
                    $result = $ai_db->aiQuery($qry);
                }
            }

        $response['statusCode'] = "200";
        $response['message'] = "Price list products updated successfully";
        goto returnResponse;

    } catch (Exception $e) {
        $response['statusCode'] = '500';
        $response['message'] = 'Internal Server Error: ' . $e->getMessage();
    }

    returnResponse:
    echo json_encode($response);
    exit();
 
?>