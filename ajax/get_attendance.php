<?php

include('../root/config.php');
$action = $_POST['action'];

if ($action == 'paginate') {
    $response = array();

    $main_menu_id = MAIN_MENU_HR_TEAM;
    $sub_menu_id = TEAM_ATTENDANCE_SUB_MENU;

    try {
        $showAllData = false;
        (isset($_SESSION['IS_MASTER_ADMIN']) && $_SESSION['IS_MASTER_ADMIN'] == 'Yes') ? $showAllData = true : null;
        (isset($_SESSION['parent_type']) && $_SESSION['parent_type'] == 0) ? $showAllData = true : null;

        // Required for DataTables
        $draw = $_REQUEST['draw'] ?? null;
        $start = $_REQUEST['start'] ?? 0;
        $length = $_REQUEST['length'] ?? 10;
        $inout_status = $_REQUEST['inout_status'] ?? '';
        $team_person_type_id = isset($_REQUEST['team_person_type_id']) ? $_REQUEST['team_person_type_id'] : '';
        $searchValue = isset($_REQUEST['custom_search']) ? $_REQUEST['custom_search'] : '';
        $from_date = $_REQUEST['from_date'] ?? '';
        $to_date = $_REQUEST['to_date'] ?? '';

        // Get total records
        $recordsTotal = 0;

        $getattendanceQuery = "SELECT * FROM `attendance` ";


        $all_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'all_data_flag');
        $personal_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'personal_data_flag');

        if ($all_data == 1) {
            $where_view = '';
        } else if ($personal_data == 1) {
            $where_view = " AND created_by = '" . $_SESSION['aid'] . "'";
        }

        $where = " WHERE is_deleted = 'No' $where_view";

        if (!empty($team_person_type_id)) {
            $where .= " AND team_id = '" . $team_person_type_id . "'";
        }

        if (!empty($from_date) && !empty($to_date)) {
            $where .= " AND date BETWEEN '$from_date' AND '$to_date'";
        }
        if (!empty($inout_status)) {
            $where .= " AND inout_status = '$inout_status'";
        }

        




        $getattendanceQuery .= $where;
        $filteredRow = $getattendanceQuery;
        $getattendanceQuery .= " ORDER BY id DESC LIMIT $start, $length";
        $getAttendanceResult = $ai_db->aiGetQueryObj($getattendanceQuery);



        $totalQuery = "SELECT COUNT(*) AS total FROM attendance " . $where;
        $totalRow = $ai_db->aiGetQueryObj($totalQuery);
        $recordsTotal = $totalRow[0]->total ?? 0;
        $team_attandance_data = [];
        $filteredRow = $ai_db->aiGetQueryObj($filteredRow);

        if (count($getAttendanceResult) > 0) {
            foreach ($getAttendanceResult as $counter => $row) {
                $temp['sr no'] = $start + $counter + 1;
                $temp['company name'] = $ai_core->aiGetValue("company", "company_name", "id", $row->company_id);
                $temp['team person name'] = $ai_core->aiGetValue("team_person", "team_person_type_name", "id", $row->team_id);
                $temp['mobile no'] = $ai_core->aiGetValue("team_person", "mobile_no", "id", $row->team_id);
                // $temp['date'] = $row->date . ' ' . $row->time;
                $temp['date'] = date('d-m-Y h:i A', strtotime($row->date . ' ' . $row->time));
                $temp['In Out'] = $row->inout_status;
                $temp['image_path'] = '<img src="uploads/attendance/' . $row->image_path . '" alt="Thumbnail" class="img-thumbnail attendance-img" style="height:50px; cursor:pointer;" data-bs-toggle="modal" data-bs-target="#imageModal" data-src="uploads/attendance/' . $row->image_path . '">';
                $temp['address'] = $row->address;

                $team_attandance_data[] = $temp;
            }

            $response['statusCode'] = "200";
            $response['data'] = $team_attandance_data;

            if ($draw) {
                $response['draw'] = intval($draw);
                $response['recordsTotal'] = $recordsTotal;
                $response['recordsFiltered'] = count($filteredRow);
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
}
