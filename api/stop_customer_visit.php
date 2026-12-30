<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';


try {
    $id    = trim($_POST['id']);
    $remark = trim($_POST['remark']);
    $latitude = trim($_POST['latitude']);
    // $date_of_visit    = trim($_POST['date_of_visit']);
    $longitude = trim($_POST['longitude']);
    $ip_address = trim($_POST['ip_address']);
    $visit_location = trim($_POST['visit_location']);
    $visit_status = trim($_POST['visit_status']);



    if (empty($id)) {
        $response['message'] = 'Id is required';
        goto gotoExit;
    }

    if (empty($latitude)) {
        $response['message'] = 'Latitude is required';
        goto gotoExit;
    }

    if (empty($longitude)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Longitude is required';
        goto gotoExit;
    }

    if (empty($ip_address)) {
        $response['statusCode'] = '400';
        $response['message'] = 'IP address is required';
        goto gotoExit;
    }

    if (empty($visit_location)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Visit location is required';
        goto gotoExit;
    }

    if (empty($visit_status)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Visit status is required';
        goto gotoExit;
    }


    $visit_no = '';

    $imageName = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $currentYear = date("Y");
        $currentMonth = strtolower(date("F"));
        $uploadDir = "../uploads/customer_visit/{$currentYear}/{$currentMonth}/";
        $path = "{$currentYear}/{$currentMonth}/";
        $imageName = uploadImage($uploadDir, $_FILES, $path);
    }


    $queryToken = "SELECT visit_no FROM customer_visit ORDER BY id DESC LIMIT 1";
    $rowToken = $ai_db->aiGetQueryObj($queryToken);

    if (count($rowToken) > 0) {
        $lastCode = $rowToken[0]->visit_no;
        $num = intval(substr($lastCode, 5));
        $num++;
    } else {
        $num = 1;
    }
    $visit_no = "VISIT" . str_pad($num, 2, "0", STR_PAD_LEFT);

    $query = "UPDATE customer_visit SET 
            remark='" . $remark . "'";
            if ($imageName != '') {
                $query .=  ",exit_image='" . $imageName . "'";
            }
            $query .= ", 
            exit_latitude='" . $latitude . "',
            exit_longitude='" . $longitude . "',
            exit_location='" . $visit_location . "',
            visit_status='" . $visit_status . "',
            exit_ip_address='" . $ip_address . "' WHERE id = '" . $id . "'";
    $ai_db->aiQuery($query);

    $response['statusCode'] = "200";
    $response['message'] = "Customer visit updated successfully";
    goto gotoExit;
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
header("Content-Type:application/json");
echo json_encode($response);
exit;
