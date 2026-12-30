<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

try {

    $complain_no = $_POST['complain_no'];
    $source_of_complain = $_POST['source_of_complain'];
    $complain_category_id = $_POST['complain_category_id'];
    $complain_sub_category_id = $_POST['complain_sub_category_id'];
    $customer_type_id = $_POST['customer_type_id'];
    $company_id = $_POST['company_id'];
    $customer_id = $_POST['customer_id'];
    $address = $_POST['address'];
    $remark = $_POST['remark'];
    $complain_create_by_id = $_POST['complain_create_by_id'];
    $complain_assign_to_id = $_POST['complain_assign_to_id'];
    $date_of_complain = $_POST['date_of_complain'];
    $status = 'Active';
    $is_deleted = 'No';
    $last_update = date("Y-m-d H:i:s");

  

    $required_fields = [
        'complain_no',
        'source_of_complain',
        'complain_category_id',
        'complain_sub_category_id',
        'customer_type_id',
        'company_id',
        'customer_id',
        'address',
        'remark',
        'complain_create_by_id',
        'complain_assign_to_id',
        'date_of_complain'
    ];

    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            $response['statusCode'] = '400';
            $response['message'] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
            goto gotoExit;
           
        }
    }

    // Company existence check (optional but recommended)
    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company does not exist.';
        echo json_encode($response);
        exit;
    }

    $imageName = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $currentYear = date("Y");
        $currentMonth = strtolower(date("F"));
        $uploadDir = "../uploads/complain/{$currentYear}/{$currentMonth}/";
        $path = "{$currentYear}/{$currentMonth}/";
        $imageName = uploadImage($uploadDir, $_FILES, $path);
    }


    $query = "
        INSERT INTO complain SET
            complain_no = '$complain_no',
            source_of_complain = '$source_of_complain',
            complain_category_id = '$complain_category_id',
            complain_sub_category_id = '$complain_sub_category_id',
            customer_type_id = '$customer_type_id',
            company_id = '$company_id',
            customer_id = '$customer_id',
            address = '$address',
            remark = '$remark',
            complain_create_by_id = '$complain_create_by_id',
            complain_assign_to_id = '$complain_assign_to_id',
            date_of_complain = '$date_of_complain',
            image = '$imageName',
            status = '$status',
            is_deleted = '$is_deleted',
            last_update = '$last_update'
    ";
    $ai_db->aiQuery($query);

    $response['statusCode'] = "200";
    $response['message'] = "Complain record added successfully";
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
header("Content-Type:application/json");
echo json_encode($response);
exit;
