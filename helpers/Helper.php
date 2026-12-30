<?php

class Helper 
{
    
    // Function to custom log (stores in root/log)
    public static function custom_log($message,$logFile)
    {
        $logDir = __DIR__ . '/../log';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }
        $path = $logDir . '/' . $logFile;
        error_log($message . PHP_EOL, 3, $path);
    }

    public static function add_sale_executive_tracking($ai_db,$data)
    {
        $now = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
        $created_at = $now->format('Y-m-d H:i:s');

        $type = (isset($data['type']) && !empty($data['type'])) ? $data['type'] : null;
        $type_reference_id = (isset($data['type_reference_id']) && !empty($data['type_reference_id'])) ? $data['type_reference_id'] : null;
        $latitude = (isset($data['latitude']) && !empty($data['latitude'])) ? $data['latitude'] : null;
        $longitude = (isset($data['longitude']) && !empty($data['longitude'])) ? $data['longitude'] : null;
        $app_address = (isset($data['address']) && !empty($data['address'])) ? $data['address'] : null;
        $app_address = (!$app_address && isset($data['app_address']) && !empty($data['app_address'])) ? $data['app_address'] : null;
        $current_datetime_app = (isset($data['current_datetime']) && !empty($data['current_datetime'])) ? $data['current_datetime'] : null;
        $created_by_id = (isset($data['created_by_id']) && !empty($data['created_by_id'])) ? $data['created_by_id'] : null;

        $current_datetime_db = $created_at;
        if(isset($current_datetime_app) && !empty($current_datetime_app))
        {
            $current_datetime_db = date('Y-m-d H:i:s', strtotime($current_datetime_app));
        }

        $query = "INSERT INTO sale_executive_tracking (
            type, 
            type_reference_id, 
            latitude, 
            longitude, 
            app_address,
            current_datetime,
            created_by_id,
            created_by_type,
            created_at
            
            ) 
        VALUES (
            '" . $type . "', 
            '" . $type_reference_id . "',
            '" . $latitude . "', 
            '" . $longitude . "', 
            '" . $app_address . "',
            '" . $current_datetime_db . "',
            '" . $created_by_id . "',
            'TEAM',
            '" . $created_at . "'
            )";
    
        $result = $ai_db->aiQuery($query);

        return true;
    }
    
}