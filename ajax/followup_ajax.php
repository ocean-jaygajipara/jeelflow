<?php
include('../root/config.php');
$action = $_REQUEST['action'];

// error_reporting(E_ALL);
// ini_set('display_errors', 1);


$main_menu_id = MAIN_MENU_MARKETING;
$sub_menu_id = FOLLOW_UP_SUB_MENU;

if ($action == 'paginate') {
    $response = array();

    try {
        $showAllData = false;
        (isset($_SESSION['IS_MASTER_ADMIN']) && $_SESSION['IS_MASTER_ADMIN'] == 'Yes') ? $showAllData = true : null;
        (isset($_SESSION['parent_type']) && $_SESSION['parent_type'] == 0) ? $showAllData = true : null;

        // Required for DataTables
        $draw = $_REQUEST['draw'] ?? null;
        $start = $_REQUEST['start'] ?? 0;
        $length = $_REQUEST['length'] ?? 10;

        // $searchValue = isset($_REQUEST['custom_search']) ? $_REQUEST['custom_search'] : '';
        $session_id = isset($_REQUEST['session_id']) ? $_REQUEST['session_id'] : '';
        $personNameId = isset($_REQUEST['person_name_id']) ? $_REQUEST['person_name_id'] : '';
        $assign_to_id = isset($_REQUEST['assign_to_id']) ? $_REQUEST['assign_to_id'] : '';
        $followupType = $_REQUEST['followup_type'] ?? '';
        $fromDate = $_REQUEST['from_date'] ?? '';
        $toDate = $_REQUEST['to_date'] ?? '';




        // Get total records
        $recordsTotal = 0;

        $getfollowupQuery = "SELECT f.*, i.customer_name, i.person_name,i.inquiry_number, 
        i.first_followup_status_id, fs.followup_status_name AS first_followup_status_name,
        c.customer_name AS customer_name_new, c.contact_person_name AS contact_person_name
        FROM `followup` f 
        LEFT JOIN `inquiry` i ON f.inquiry_id = i.id
        LEFT JOIN `customer` c ON f.customer_id = c.id
        LEFT JOIN `followup_status` fs ON f.status = fs.id";

        $where = " WHERE f.is_deleted = 'No'";





        // Add filter for person_name_id if provided
        if (!empty($personNameId)) {
            $where .= " AND assign_to_id = '$personNameId'";
        }

        switch ($followupType) {
            case 'today_pending':
                $where .= " AND DATE(f.followup_reminder_date) = CURDATE() AND f.response IS NULL";
                break;
            case 'today_all':
                $where .= " AND DATE(f.created_at) = CURDATE() ";
                break;
            case 'future_pending':
                $where .= " AND DATE(f.followup_reminder_date) > CURDATE() AND f.response IS NULL";
                break;
            case 'pending_all':
                $where .= " AND f.response IS NULL";
                break;
                // case 'all': do nothing, show all
        }

        // Add date range filter
        if (!empty($fromDate) && !empty($toDate)) {
            $where .= " AND DATE(f.followup_reminder_date) BETWEEN '$fromDate' AND '$toDate'";
        } elseif (!empty($fromDate)) {
            $where .= " AND DATE(f.followup_reminder_date) >= '$fromDate'";
        } elseif (!empty($toDate)) {
            $where .= " AND DATE(f.followup_reminder_date) <= '$toDate'";
        }

        if (!$showAllData) {
            $where .= " AND (f.assign_to_id = '" . LOGIN_ID . "' OR f.created_by_id = '" . LOGIN_ID . "')";
        }


        $getfollowupQuery .= $where;
        $filteredRow = $getfollowupQuery;
        $getfollowupQuery .= " ORDER BY id DESC LIMIT $start, $length ";
        $getFollowupResult = $ai_db->aiGetQueryObj($getfollowupQuery);

        $totalQuery = "SELECT COUNT(*) AS total 
        FROM followup f 
        LEFT JOIN inquiry i ON f.inquiry_id = i.id 
        LEFT JOIN followup_status fs ON i.first_followup_status_id = fs.id 
        " . $where;

        $totalRow = $ai_db->aiGetQueryObj($totalQuery);
        $recordsTotal = $totalRow[0]->total ?? 0;
        $followup__data = [];
        $filteredRow = $ai_db->aiGetQueryObj($filteredRow);

        if (count($getFollowupResult) > 0) {
            foreach ($getFollowupResult as $counter => $row) {
                $temp = [];
                $temp['checkbox'] = '<input class="form-check-input fs-base checkbox" type="checkbox" 
                                name="checked_id[]" 
                                value="' . $row->id . '">';

                if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) {
                    $temp['action'] = '
                        <a href="' . $pageurl . '?mode=delete&id=' . $row->id . '"
                            data-url="' . $pageurl . '?mode=delete&id=' . $row->id . '"
                            id="sa-warning"
                            class="btn btn-outline-danger btn-sm d-flex justify-content-center align-items-center"
                            title="Delete"
                            style="height: 100%; width: 100%;">
                            <i class="bi bi-trash-fill" aria-hidden="true"></i>
                            <span class="visually-hidden">Delete</span>
                        </a>';
                }

                $temp['sr no'] = ++$counter;
                $temp['description'] = "By {$row->followup_through}: {$row->remark}";
                $temp['team person name'] = $ai_core->aiGetValue("team_person", "team_person_type_name", "id", $row->assign_to_id);


                if (empty($row->response)) {
                    if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) {
                        $temp['response'] = '<button type="button" class="btn rounded-pill btn-dark btn-sm"
                            onclick="showResponseModal(\'' . $row->id . '\', \'' . $row->customer_id . '\', \'' . $row->inquiry_id . '\', \'' . $row->status . '\')">
                            Response
                        </button>';
                    } else {
                        $temp['response'] = '';
                    }
                } else {
                    $temp['response'] = $row->response . '<br/><small class="text-muted">' . formatDateTime($row->response_datetime) . '</small>';
                }

                $temp['reference no'] = '<a href="javascript:void(0);" class="open-followup-modal" data-inquiry-id="' . $row->inquiry_id . '">' . $row->inquiry_number . '</a>';
                $temp['customer detail'] = empty($row->customer_name) ? $row->customer_name_new : $row->customer_name;
                $temp['person name'] = empty($row->person_name) ? $row->contact_person_name : $row->person_name;
                $temp['created date'] = date('d-m-Y H:i:s', strtotime($row->created_at));

                $temp['followup date'] = date('d-m-Y', strtotime($row->followup_reminder_date));
                $temp['followup status'] = $row->first_followup_status_name;

                $followup__data[] = $temp;
            }

            $response['statusCode'] = "200";
            $response['data'] = $followup__data;

            if ($draw) {
                $response['draw'] = intval($draw);
                $response['recordsTotal'] = $recordsTotal;
                $response['recordsFiltered'] = count($filteredRow);
            }
        } else {
            $response['statusCode'] = "400";
            $response['message'] = "No Record Found";
        }
    } catch (Exception $e) {
        $response['statusCode'] = '500';
        $response['message'] = 'Internal Server Error: ' . $e->getMessage();
    }

    // Output response
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($response);
    exit();
}



if ($action == 'add_followup_response') {
    $response = $_REQUEST['response'];
    $followup_id = $_REQUEST['followup_id'];
    $followup_action = $_REQUEST['followup_action'];
    $status = $_REQUEST['followup_status_id'];
    $inquiry_id = $_REQUEST['inquiry_id'];
    $customer_id = $_REQUEST['customer_id'];

    $sqlUpdate = "UPDATE followup SET status = '" . $status . "', response = '" . $response . "', followup_action = '" . $followup_action . "', response_datetime = '" . date('Y-m-d H:i:s') . "' WHERE followup.id = '" . $followup_id . "'";
    $ai_db->aiQuery($sqlUpdate);

    $queryInquiry = "UPDATE inquiry SET inquiry_status_id = '" . $status . "' WHERE id = '" . $inquiry_id . "'";
    $ai_db->aiQuery($queryInquiry);

    $res = array('statusCode' => 200, 'message' => 'Followup reason added successfully');
    echo json_encode($res);
    exit;
}

if ($action == 'add_customer_followup') {
    $company_id = $_REQUEST['company_id'];
    $customer_id = $_REQUEST['customer_id'];
    $followup_reminder_date = $_REQUEST['followup_reminder_date'];
    $followup_through = $_REQUEST['followup_through'];
    $remark = $_REQUEST['followup_remark'];
    $status = $_REQUEST['followup_status_id'];
    $follow_up_type = $_REQUEST['follow_up_type'];

    $followup_inquiry_assigned_to_id = $_REQUEST['followup_inquiry_assigned_to_id'];
    $checkbox_inquiry_assigned_to_id = $_REQUEST['checkbox_inquiry_assigned_to_id'];

    if (isset($checkbox_inquiry_assigned_to_id) && !empty($checkbox_inquiry_assigned_to_id)) {

        $checkbox_inquiry_assigned_to_id = $followup_inquiry_assigned_to_id;

        $assigInquiry = "UPDATE customer SET team_person_id = '" . $checkbox_inquiry_assigned_to_id . "' WHERE id = '" . $customer_id . "'";
        $ai_db->aiQuery($assigInquiry);
    }

    $query = "insert into followup set
        company_id = '" . $company_id . "',
        customer_id = '" . $customer_id . "',
        followup_reminder_date = '" . $followup_reminder_date . "',
        followup_through = '" . $followup_through . "',
        remark = '" . $remark . "',
        status = '" . $status . "',
        assign_to_id = '" . $followup_inquiry_assigned_to_id . "',
        follow_up_type= '" . $follow_up_type . "',
        created_from = 'Web',
        created_by_id = '" . $_SESSION['login_id'] . "',
        created_by = '" . $_SESSION['login_type'] . "',
        created_at = '" . date('Y-m-d H:i:s') . "',
        updated_at = '" . date('Y-m-d H:i:s') . "'
    ";
    $ai_db->aiQuery($query);

    $res = array('statusCode' => 200, 'message' => 'Followup added successfully');
    echo json_encode($res);
    exit;
}

if ($action == 'add_followup') {
    $company_id = $_REQUEST['company_id'];
    $inquiry_id = $_REQUEST['inquiry_id'];
    $followup_reminder_date = $_REQUEST['followup_reminder_date'];
    $followup_through = $_REQUEST['followup_through'];
    $remark = $_REQUEST['followup_remark'];
    $status = $_REQUEST['followup_status_id'];
    $follow_up_type = $_REQUEST['follow_up_type'];

    $followup_inquiry_assigned_to_id = $_REQUEST['followup_inquiry_assigned_to_id'];
    $checkbox_inquiry_assigned_to_id = $_REQUEST['checkbox_inquiry_assigned_to_id'];

    if (isset($checkbox_inquiry_assigned_to_id) && !empty($checkbox_inquiry_assigned_to_id)) {

        $checkbox_inquiry_assigned_to_id = $followup_inquiry_assigned_to_id;

        $assigInquiry = "UPDATE inquiry SET inquiry_assigned_to_id = '" . $checkbox_inquiry_assigned_to_id . "' WHERE id = '" . $inquiry_id . "'";
        $ai_db->aiQuery($assigInquiry);
    }



    $query = "insert into followup set
        company_id = '" . $company_id . "',
        inquiry_id = '" . $inquiry_id . "',
        followup_reminder_date = '" . $followup_reminder_date . "',
        followup_through = '" . $followup_through . "',
        remark = '" . $remark . "',
        status = '" . $status . "',
        assign_to_id = '" . $followup_inquiry_assigned_to_id . "',
        follow_up_type= '" . $follow_up_type . "',
        created_from = 'Web',
        created_by_id = '" . $_SESSION['login_id'] . "',
        created_by = '" . $_SESSION['login_type'] . "',
        created_at = '" . date('Y-m-d H:i:s') . "',
        updated_at = '" . date('Y-m-d H:i:s') . "'
    ";
    $ai_db->aiQuery($query);

    $queryInquiry = "UPDATE inquiry SET inquiry_status_id = '" . $status . "' WHERE id = '" . $inquiry_id . "'";
    $ai_db->aiQuery($queryInquiry);

    $res = array('statusCode' => 200, 'message' => 'Followup added successfully');
    echo json_encode($res);
    exit;
}
