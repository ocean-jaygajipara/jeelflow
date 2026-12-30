<?php
include('../root/config.php');
$action = $_POST['action'];

// error_reporting(E_ALL);
$action = $_REQUEST['action'];

if ($action == 'delete_source_of_inquiry') {
    $id = $_POST['id'];
    $query = "UPDATE lead_source SET is_deleted = 'Yes' WHERE id = $id";
    $ai_db->aiQuery($query);

    $response['statusCode'] = 200;
    $response['message'] = "Source of inquiry deleted successfully!";
    echo json_encode($response);
    exit;
}

if ($action == 'edit_source_of_inquiry') {
    $id = $_POST['id'];
    $company_id = $_POST['company_id'];
    $name = $_POST['name'];
    $response = [];

    $duplicateCheckQuery = "SELECT * FROM lead_source WHERE company_id = '$company_id' AND name = '$name' AND id != '$id' AND is_deleted = 'No'";
    $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

    if (count($duplicateResult) > 0) {
        $response['statusCode'] = 500;
        $response['message'] = "Source of inquiry already exists for the selected company!";

        echo json_encode($response);
        exit;
    }

    $query = "UPDATE lead_source SET  
        company_id = '" . $company_id . "',
        name = '" . $name . "',
        last_update = '" . date('Y-m-d H:i:s') . "' WHERE id = '" . $id . "'";
    $ai_db->aiQuery($query);

    $response['statusCode'] = 200;
    $response['message'] = "Source of inquiry updated successfully!";
    echo json_encode($response);
    exit;
}

if ($action == 'add_source_of_inquiry') {
    $company_id = $_POST['company_id'];
    $name = $_POST['name'];
    $response = [];

    $duplicateCheckQuery = "SELECT * FROM lead_source WHERE company_id = '$company_id' AND name = '$name' AND is_deleted = 'No'";
    $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

    if (count($duplicateResult) > 0) {
        $response['statusCode'] = 500;
        $response['message'] = "Source of inquiry already exists for the selected company!";

        echo json_encode($response);
        exit;
    }

    $query = "INSERT INTO lead_source SET  
        company_id = '" . $company_id . "',
        name = '" . $name . "',
        is_deleted = 'No',
        created_by_id='" . $_SESSION['aid'] . "',
        created_at = '" . date('Y-m-d H:i:s') . "',
        last_update = '" . date('Y-m-d H:i:s') . "'";
    $ai_db->aiQuery($query);

    $response['statusCode'] = 200;
    $response['message'] = "Source of inquiry added successfully!";
    echo json_encode($response);
    exit;
}
