<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';
$response['message'] = 'Something went wrong';
$response['data'] = (object)array();

try {
    $company_id = trim($_REQUEST['company_id']);

    if (empty($company_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Company id is required';
        $response['data'] = (object)array();
        goto gotoExit;
    }

    if (isset($_REQUEST['return_type'])) {
        if ($_REQUEST['return_type'] == "terms_and_conditions") {
            $response['statusCode'] = "200";
            $response['data'] = "terms_and_conditions";
            goto gotoExit;
        } elseif ($_REQUEST['return_type'] == "privacy_policy") {
            $response['statusCode'] = "200";
            $response['data'] = "privacy_policy";
            goto gotoExit;
        } elseif ($_REQUEST['return_type'] == "contact_us") {
            $response['statusCode'] = "200";
            $response['data'] = (object)[
                'email' => 'jeelflowpipe@gmail.com',
                'phone' => '+919428446186',
                'website' => 'http://www.jeelflow.com/',
                'address' => 'Survey No. 463/464,<br> Opp. Nilkanth Paper Mill, <br> Village : Amreli, <br>Tal. : Paddhari, Dist. : Rajkot',
                // 'map' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3886.2856638338735!2d70.63504167304889!3d22.28620391525257!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3959ce0c03c97529%3A0x9098e07d199b6382!2sR.K.IRRIGATION%20SYSTEMS%20LIMITED!5e0!3m2!1sen!2sin!4v1753874944490!5m2!1sen!2sin" width="380" height="250" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>',
                'map' => 'https://www.google.com/maps/place/R.K.IRRIGATION+SYSTEMS+LIMITED/@22.288592,70.63991,15z/data=!4m6!3m5!1s0x3959ce0c03c97529:0x9098e07d199b6382!8m2!3d22.2885923!4d70.6399103!16s%2Fg%2F11g8g4h9rb?hl=en&entry=ttu&g_ep=EgoyMDI1MTAyOS4yIKXMDSoASAFQAw%3D%3D',
            ];
            goto gotoExit;
        } else {
            $response['statusCode'] = '400';
            $response['message'] = 'This return type not exist.';
            $response['data'] = (object)array();
            goto gotoExit;
        }
    } else {
        $response['statusCode'] = '400';
        $response['message'] = 'Return type is required';
        $response['data'] = (object)array();
        goto gotoExit;
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
    $response['data'] = (object)array();
}

gotoExit:
if (!isset($response['data'])) {
    $response['data'] = (object)array();
}
setHttpStatusCodeFromResponse($response);
header("Content-Type:application/json");
echo json_encode($response);
exit;
