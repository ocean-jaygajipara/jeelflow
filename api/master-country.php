<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

try {
    // Required for DataTables
    $draw = $_REQUEST['draw'] ?? null;
    $start = $_REQUEST['start'] ?? 0;
    $length = $_REQUEST['length'] ?? 10;

    // Get total records
    $recordsTotal = 0;

    $query = "SELECT * FROM `country` ";
    $where = " WHERE is_deleted = 'No' AND status = 'Active' ";
    $query .= $where;
    $query .= " ORDER BY country_name ASC";
    
    if ($draw) {
        $query .= " LIMIT $start, $length ";
    
        $totalQuery = "SELECT COUNT(*) AS total FROM country $where";
        $totalRow = $ai_db->aiGetQuery($totalQuery);
        $recordsTotal = $totalRow[0]['total'] ?? 0;
    }
    
    $row = $ai_db->aiGetQuery($query);

    $country_data = [];

    if (count($row) > 0) {
        foreach ($row as $mcrow) {

            $temp['id'] = $mcrow['id'];
            $temp['country_name'] = $mcrow['country_name'];
            
            $main_menu_id = MAIN_MENU_SUB_MASTER;
            $sub_menu_id = COUNTRY_SUB_MENU;

            if (isset($_REQUEST['callFrom']) && $_REQUEST['callFrom'] == 'web') {
                $temp['checkbox'] = '<input class="form-check-input fs-base checkbox" type="checkbox" name="checked_id[]" id="checked_id" value="' . $mcrow['status'] . '">';
                if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) {
                    if ($mcrow['status'] == 'Active') {
                        $temp['status'] = '<a href="' . $pageurl . '?mode=Deactive&id=' . $mcrow['id'] . '" 
                            class="badge bg-danger-subtle text-danger text-uppercase" 
                            style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                            Deactive
                        </a>';
                    } else {
                        $temp['status'] = '<a href="' . $pageurl . '?mode=Active&id=' . $mcrow['id'] . '" 
                            class="badge bg-success-subtle text-success text-uppercase" 
                            style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                            Active
                        </a>';
                    }
                } else {
                    $temp['status'] = $mcrow['status'];
                }
                $temp['last_update'] = $mcrow['last_update'];
                $temp['action'] = '
                <div class="dropdown d-inline-block">
                    <button class="btn btn-subtle-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="ri-more-fill align-middle"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">';

                if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) {
                    $temp['action'] .= '
                        <li>
                            <a href="' . $pageurl . '?mode=view&id=' . $mcrow['id'] . '" class="dropdown-item text-warning">
                                <i class="ri-eye-fill align-bottom me-2 text-warning"></i> View
                            </a>
                        </li>';
                }

                if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) {
                    $temp['action'] .= '
                        <li>
                            <a href="' . $pageurl . '?mode=edit&id=' . $mcrow['id'] . '" class="dropdown-item text-info edit-item-btn">
                                <i class="ri-pencil-fill align-bottom me-2 text-info"></i> Edit
                            </a>
                        </li>';
                }

                if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) {
                    $temp['action'] .= '
                        <li>
                            <a href="#" data-url="' . $pageurl . '?mode=delete&id=' . $mcrow['id'] . '" id="sa-warning" class="dropdown-item text-danger remove-item-btn">
                                <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i> Delete
                            </a>
                        </li>';
                }

                $temp['action'] .= '
                    </ul>
                </div>';
            }

            $country_data[] =  $temp;
        }
        $response['statusCode'] = "200";
        $response['data'] = $country_data;
        if ($draw) {
            $response['draw'] = intval($draw);
            $response['recordsTotal'] = $recordsTotal;
            $response['recordsFiltered'] = $recordsTotal;
        }
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No Record Founds";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}
gotoExit:
header('Content-Type: application/json; charset=utf-8');
echo json_encode($response);
exit();
