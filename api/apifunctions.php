<?php

// include('../root/config.php');

// Include helper functions if available (for point calculations)
if (file_exists(__DIR__ . '/../helpers/redeem_point_helper.php')) {
    include_once(__DIR__ . '/../helpers/redeem_point_helper.php');
}

if (file_exists(__DIR__ . '/.../root/ai_core/constants.php')) {
    include_once(__DIR__ . '/.../root/ai_core/constants.php');
}

function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

function uploadImage($uploadDir, $FILES, $path = '') {
    $fileName = time() . "_" . str_replace(' ', '', basename($FILES["image"]["name"]));
    $uploadPath = $uploadDir . $fileName; 
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    // if (!file_exists($uploadDir)) {
    //     mkdir($uploadDir, 0777, true);
    // }

    $imageFileType = strtolower(pathinfo($uploadPath, PATHINFO_EXTENSION));

    // if (move_uploaded_file($FILES["image"]["tmp_name"], $uploadPath)) {
    if (compressImage($FILES["image"]["tmp_name"], $uploadPath, $imageFileType, 70)) {
        return $path . $fileName;
    } else {
        return '';
    }
}

function dynamicUploadImage($uploadDir, $FILES, $path = '', $preFixName = '') {
    $fileName = time() . "_" . str_replace(' ', '', basename($FILES["name"]));
    if($preFixName){
        $fileName = str_replace(' ', '-', $preFixName).'-'.$fileName;
    }
    $uploadPath = $uploadDir . $fileName; 
    
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    // if (!file_exists($uploadDir)) {
    //     mkdir($uploadDir, 0777, true);
    // }

    $imageFileType = strtolower(pathinfo($uploadPath, PATHINFO_EXTENSION));

    // if (move_uploaded_file($FILES["tmp_name"], $uploadPath)) {
    if (compressImage($FILES["tmp_name"], $uploadPath, $imageFileType, 70)) {
        return $path . $fileName;
    } else {
        return '';
    }
}

function convertNullToEmptyString($data) {
    return array_map(function ($value) {
        if (is_array($value)) {
            return convertNullToEmptyString($value); // Recursive call for nested arrays
        }
        return is_null($value) ? "" : $value; // Convert NULL to ""
    }, $data);
}

function compressImage($source, $destination, $imageType, $quality) {
    switch ($imageType) {
        case 'jpg':
        case 'jpeg':
            $image = @imagecreatefromjpeg($source);
            return imagejpeg($image, $destination, $quality);
        case 'png':
            $image = @imagecreatefrompng($source);
            $quality = floor($quality / 10); // PNG compression is from 0-9
            return imagepng($image, $destination, $quality);
        case 'gif':
            $image = @imagecreatefromgif($source);
            return imagegif($image, $destination);
        default:
            return false;
    }
}

/**
 * Get formatted redeem user data for API response
 * This function can be used by any API to return consistent partner/redeem user response
 * 
 * @param object $ai_db Database object
 * @param int $company_id Company ID
 * @param string $mobile_no Mobile number (optional if user_id is provided)
 * @param int $user_id User ID (optional if mobile_no is provided)
 * @return array Formatted user data array or empty array if not found
 */
function getFormattedRedeemUserData($ai_db, $company_id, $mobile_no = null, $user_id = null) {
    // Build query based on provided parameters
    $query = "SELECT * FROM `redeem_user` WHERE company_id = '" . $company_id . "' AND is_deleted = 'No' ";
    
    if ($user_id) {
        $query .= " AND id = '" . $user_id . "' ";
    } elseif ($mobile_no) {
        $query .= " AND mobile_no = '" . $mobile_no . "' ";
    } else {
        return array(); // No valid identifier provided
    }
    
    $query .= " LIMIT 1";
    
    $redeemUserGet = $ai_db->aiGetQueryObj($query);
    
    if (!$redeemUserGet || count($redeemUserGet) == 0 || !isset($redeemUserGet['0'])) {
        return array();
    }
    
    $redeemUserGetSignle = (array)$redeemUserGet['0'];
    
    // Format image URLs with SITE_URL
    $redeemUserGetSignle['aadhar_image_1'] = (isset($redeemUserGetSignle['aadhar_image_1']) && !empty($redeemUserGetSignle['aadhar_image_1'])) ? SITE_URL . $redeemUserGetSignle['aadhar_image_1'] : "";
    $redeemUserGetSignle['aadhar_image_2'] = (isset($redeemUserGetSignle['aadhar_image_2']) && !empty($redeemUserGetSignle['aadhar_image_2'])) ? SITE_URL . $redeemUserGetSignle['aadhar_image_2'] : "";
    $redeemUserGetSignle['profile_photo'] = (isset($redeemUserGetSignle['profile_photo']) && !empty($redeemUserGetSignle['profile_photo'])) ? SITE_URL . $redeemUserGetSignle['profile_photo'] : "";
    
    // Remove unwanted fields
    $unsetVariables = ['is_deleted', 'created_by_id', 'created_at', 'updated_at'];
    foreach ($unsetVariables as $key => $value) {
        if (isset($value) && isset($redeemUserGetSignle[$value])) {
            unset($redeemUserGetSignle[$value]);
        }
    }
    // Check and convert country_id, state_id, city_id if they are 0
    foreach (['country_id', 'state_id', 'city_id'] as $locationField) {
        if (isset($redeemUserGetSignle[$locationField])) {
            if ($redeemUserGetSignle[$locationField] === 0 || $redeemUserGetSignle[$locationField] === '0') {
                // You can set to '' (empty string) or null based on API requirement, here using empty string
                $redeemUserGetSignle[$locationField] = '';
            }
        }
    }
    // Ensure current_point is not zero
    $redeemUserGetSignle['current_point'] = (int)$redeemUserGetSignle['current_point'] == 0 ? $redeemUserGetSignle['current_point'] : (int)$redeemUserGetSignle['current_point'];
    $redeemUserGetSignle['current_point'] = $redeemUserGetSignle['current_point']."";

    // Use helper function to calculate point summary (if helper is available)
    $pointSummary = array();
    if (function_exists('calculatePointSummary')) {
        $pointSummary = calculatePointSummary($ai_db, $company_id, $redeemUserGetSignle['id']);
        $redeemUserGetSignle['available_points'] = (string)$pointSummary['available_points'];
        $redeemUserGetSignle['expired_points'] = (string)$pointSummary['expired_points'];
        $redeemUserGetSignle['total_points'] = (string)$pointSummary['total_points'];
        $redeemUserGetSignle['used_points'] = (string)$pointSummary['used_points'];
    } else {
        // Fallback to old calculation if helper not available
        $redeemUserGetSignle['available_points'] = "0";
        $redeemUserGetSignle['expired_points'] = "0";
        $redeemUserGetSignle['total_points'] = "0";
        $redeemUserGetSignle['used_points'] = "0";
    }

    // Initialize point fields
    $redeemUserGetSignle['total_earning_point'] = "0";
    $redeemUserGetSignle['total_earning_point_year'] = "0";
    $redeemUserGetSignle['total_gifted_point'] = "0";
    $redeemUserGetSignle['total_gifted_point_year'] = "0";
    $redeemUserGetSignle['total_requested_pending_point'] = "0";
    $redeemUserGetSignle['total_requested_pending_point_year'] = "0";
    
    // Calculate total earning points (from gift requests)
    $total_earning_pointQuery = 'SELECT SUM(CAST(product_point AS DECIMAL(10,2))) AS total_points FROM redeem_user_request_for_gift WHERE request_user_id=' . $redeemUserGetSignle['id'] . " AND company_id ='" . $company_id . "'";
    $total_earning_pointData = $ai_db->aiGetQueryObj($total_earning_pointQuery);
    if (isset($total_earning_pointData['0']) && isset($total_earning_pointData['0']->total_points)) {
        $redeemUserGetSignle['total_earning_point'] = $total_earning_pointData['0']->total_points;
    }
    
    // Calculate total earning points for current year
    $total_earning_point_yearData = $ai_db->aiGetQueryObj($total_earning_pointQuery . " AND YEAR(created_at) = YEAR(CURDATE())");
    if (isset($total_earning_point_yearData['0']) && isset($total_earning_point_yearData['0']->total_points)) {
        $redeemUserGetSignle['total_earning_point_year'] = $total_earning_point_yearData['0']->total_points;
    }
    
    // Calculate total gifted points (dispatched)
    $total_gifted_pointQuery = $total_earning_pointQuery . " AND status = 'dispatch'";
    $total_gifted_pointData = $ai_db->aiGetQueryObj($total_gifted_pointQuery);
    if (isset($total_gifted_pointData['0']) && isset($total_gifted_pointData['0']->total_points)) {
        $redeemUserGetSignle['total_gifted_point'] = $total_gifted_pointData['0']->total_points;
    }
    
    // Calculate total gifted points for current year
    $total_gifted_point_yearData = $ai_db->aiGetQueryObj($total_gifted_pointQuery . " AND YEAR(created_at) = YEAR(CURDATE())");
    if (isset($total_gifted_point_yearData['0']) && isset($total_gifted_point_yearData['0']->total_points)) {
        $redeemUserGetSignle['total_gifted_point_year'] = $total_gifted_point_yearData['0']->total_points;
    }

    // Calculate total requested pending points
    $total_requested_pending_pointQuery = $total_earning_pointQuery . " AND status = 'requested'";
    $total_requested_pending_pointData = $ai_db->aiGetQueryObj($total_requested_pending_pointQuery);
    if (isset($total_requested_pending_pointData['0']) && isset($total_requested_pending_pointData['0']->total_points)) {
        $redeemUserGetSignle['total_requested_pending_point'] = $total_requested_pending_pointData['0']->total_points;
    }
    
    // Calculate total requested pending points for current year
    $total_requested_pending_point_yearData = $ai_db->aiGetQueryObj($total_requested_pending_pointQuery . " AND YEAR(created_at) = YEAR(CURDATE())");
    if (isset($total_requested_pending_point_yearData['0']) && isset($total_requested_pending_point_yearData['0']->total_points)) {
        $redeemUserGetSignle['total_requested_pending_point_year'] = $total_requested_pending_point_yearData['0']->total_points;
    }

    // Get role type from redeem_roles table
    $roleType = "partner"; // Default
    if (isset($redeemUserGetSignle['redeem_role_id']) && !empty($redeemUserGetSignle['redeem_role_id'])) {
        $roleName = $ai_db->aiGetDirectValue("redeem_roles", "name", " company_id = '" . $company_id . "' AND id = '" . $redeemUserGetSignle['redeem_role_id'] . "'", false);
        if ($roleName) {
            // Convert role name to lowercase for role_type
            $roleType = strtolower($roleName);
        }
    }
    $redeemUserGetSignle['role_type'] = $roleType;

    // $redeemUserGetSignle['current_point1'] = ((int)$redeemUserGetSignle['total_gifted_point_year']) + ((int)$redeemUserGetSignle['total_requested_pending_point_year']) . "";
    // $redeemUserGetSignle['current_point'] = $redeemUserGetSignle['current_point'] - ((int)$redeemUserGetSignle['total_gifted_point_year']) + ((int)$redeemUserGetSignle['total_requested_pending_point_year']) . "";
    $redeemUserGetSignle['available_points'] = $redeemUserGetSignle['available_points'] - ((int)$redeemUserGetSignle['total_requested_pending_point_year']) . "";

    return $redeemUserGetSignle;
}

/**
 * Set HTTP response code based on statusCode in response array
 * This function should be called before sending JSON response
 * 
 * @param array $response Response array with statusCode field
 * @return void
 */
function setHttpStatusCodeFromResponse($response) {
    $httpStatusCode = 200; // Default
    if (isset($response['statusCode'])) {
        $statusCode = (string)$response['statusCode'];
        switch ($statusCode) {
            case '200':
                $httpStatusCode = 200;
                break;
            case '400':
                $httpStatusCode = 400;
                break;
            case '401':
                $httpStatusCode = 401;
                break;
            case '403':
                $httpStatusCode = 403;
                break;
            case '404':
                $httpStatusCode = 404;
                break;
            case '500':
                $httpStatusCode = 500;
                break;
            default:
                $httpStatusCode = 400; // Default to 400 for unknown status codes
                break;
        }
    }
    http_response_code($httpStatusCode);
}

/**
 * Get redeem settings for a company
 * Returns all settings as key-value pairs
 * 
 * @param object $ai_db Database object
 * @param int $company_id Company ID
 * @return array Associative array with setting keys as array keys and values as array values
 */
function getRedeemSettings($ai_db, $company_id) {
    $settings = array();
    
    // Get all settings for the company
    $query = "SELECT `_key`, `_value` FROM `redeem_settings` WHERE company_id = '" . $company_id . "' AND is_deleted = 'No'";
    $settingsData = $ai_db->aiGetQueryObj($query);
    
    if ($settingsData && count($settingsData) > 0) {
        foreach ($settingsData as $setting) {
            $key = isset($setting->_key) ? $setting->_key : (isset($setting['_key']) ? $setting['_key'] : '');
            $value = isset($setting->_value) ? $setting->_value : (isset($setting['_value']) ? $setting['_value'] : '');
            if (!empty($key)) {
                $settings[$key] = $value . ""; // Convert to string
            }
        }
    }
    
    // Ensure all expected settings exist with default values
    $defaultSettings = array(
        'chain_point_expire_day' => '0',
        'chain_user_share_maximum_points' => '0',
        'partner_point_expire_day' => '0'
    );
    
    foreach ($defaultSettings as $key => $defaultValue) {
        if (!isset($settings[$key])) {
            $settings[$key] = $defaultValue;
        }
    }
    
    return $settings;
}