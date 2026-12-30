<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';

try {

    $query = "SELECT * FROM settings WHERE `key` = 'app-version' ORDER BY `id` DESC";
    $row = $ai_db->aiGetQueryObj($query);

    if (count($row) > 0 && isset($row[0])) {

        $row = $row[0];
        $response['statusCode'] = "200";
        // $response['data'] = json_decode($row?->values);
        $settingAppVersion = "";
        if (isset($row?->values)) {
            $settingAppVersion = json_decode($row?->values);

            if (isset($settingAppVersion?->app_file)) {
                $settingAppVersion->app_file_url =  SITE_URL . $settingAppVersion?->app_file;
            }
        }
        $response['data'] = $settingAppVersion;
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No record available";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
echo json_encode($response);
exit;
