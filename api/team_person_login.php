<?php
include('../root/config.php');
include('apifunctions.php');
$response['statusCode'] = '400';

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$response = array();

try {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $url = $_POST['url'];

    if (empty($url)) {
        $response['message'] = 'URL is required';
        goto gotoExit;
    }

    if (empty($username)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Username is required';
        goto gotoExit;
    }

    if (empty($password)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Password is required';
        goto gotoExit;
    }

    $urlQuery = "select * from company where app_main_url = '" . $url . "'";
    $urlResult = $ai_db->aiGetQueryObj($urlQuery);
    if (count($urlResult) == 0) {
        $response['statusCode'] = '401';
        $response['message'] = 'Invalid URL';
        goto gotoExit;
    }

    $query = "SELECT * FROM team_person WHERE username='" . $username . "' AND password='" . md5($password) . "' AND is_deleted='No'";
    $row = $ai_db->aiGetQuery($query);

    $new_company_id = $ai_core->aiGetValue("company", "id", "id", $row[0]['company_id']);

    if (count($row) > 0) {
        if ($new_company_id == $row[0]['company_id']) {
            if ($row[0]['status'] == "Active") {
                $response = [
                    'statusCode' => '200',
                    'message' => 'Login successful',
                    // 'team_person_id' => $row[0]['id'],
                    'login_id' => $row[0]['id'],
                    'company_id' => $row[0]['company_id'],
                    'username' => $row[0]['username'],
                    'team_person_type_name' => $row[0]['team_person_type_name'],
                    'mobile_no' => $row[0]['mobile_no'],
                    'min_working_start_time' => $row[0]['min_working_start_time'],
                    'max_working_start_time' => $row[0]['max_working_start_time'],
                    'working_end_time' => $row[0]['working_end_time'],
                ];
            } else {
                $response['status'] = "Error";
                $response['message'] = "Sorry you are Blocked";
            }
        } else {
            $response['statusCode'] = '400';
            $response['message'] = 'This company not exist.';
        }
    } else {
        $response['statusCode'] = '400';
        $response['message'] = 'User Not Available';
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
header("Content-Type:application/json");
echo json_encode($response);
exit;
