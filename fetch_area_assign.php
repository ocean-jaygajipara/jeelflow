<?php
include('root/config.php'); // Database connection

$emp_id = isset($_GET['emp_id']) ? trim($_GET['emp_id']) : '';
$query = "SELECT aa.id, aa.country_id,aa.state_id, aa.city_id, aa.route_id, 
                 co.country_name, 
                 s.state_name, 
                 c.city_name, 
                 r.route_name
          FROM area_assign aa
           LEFT JOIN country co ON aa.country_id = co.id
          LEFT JOIN state s ON aa.state_id = s.id
          LEFT JOIN city c ON aa.city_id = c.id
          LEFT JOIN route r ON aa.route_id = r.id
          WHERE aa.emp_id = '$emp_id'
          ORDER BY aa.id DESC";

$result = $ai_db->aiGetQueryObj($query);
$data = [];
$sr_no = 1;
foreach ($result as $row) {
    $data[] = [
        'sr_no' => $sr_no++,
        'country' => $row->country_name,
        'state' => $row->state_name,
        'city' => $row->city_name,
        'route' => $row->route_name,
        'id' => $row->id
    ];
    
}

echo json_encode(['status' => true, 'data' => $data]);
