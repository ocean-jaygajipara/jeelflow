<?php

include('../root/config.php');
$action = $_POST['action'];

if ($action == 'paginate') {
    $response = array();

    $main_menu_id = MAIN_MENU_CUSTOMER;
    $sub_menu_id = CUSTOMER_SUB_MENU;

    try {
        $showAllData = false;
        (isset($_SESSION['IS_MASTER_ADMIN']) && $_SESSION['IS_MASTER_ADMIN'] == 'Yes') ? $showAllData = true : null;
        (isset($_SESSION['parent_type']) && $_SESSION['parent_type'] == 0) ? $showAllData = true : null;

        // Required for DataTables
        $draw = $_REQUEST['draw'] ?? null;
        $start = $_REQUEST['start'] ?? 0;
        $length = $_REQUEST['length'] ?? 10;
        $customer_type_id = isset($_REQUEST['customer_type_id']) ? $_REQUEST['customer_type_id'] : '';
        $country_id = isset($_REQUEST['country_id']) ? $_REQUEST['country_id'] : '';
        $state_id = isset($_REQUEST['state_id']) ? $_REQUEST['state_id'] : '';
        $city_id = isset($_REQUEST['city_id']) ? $_REQUEST['city_id'] : '';
        $route_id = isset($_REQUEST['route_id']) ? $_REQUEST['route_id'] : '';
        $team_person_type_id = isset($_REQUEST['team_person_type_id']) ? $_REQUEST['team_person_type_id'] : '';
        $searchValue = isset($_REQUEST['custom_search']) ? $_REQUEST['custom_search'] : '';

        // Get total records
        $recordsTotal = 0;

        $getcustomerQuery = "SELECT * FROM `customer` ";
        $where = " WHERE is_deleted = 'No' AND status = '1' and flag = 'customer' ";

        if (!empty($searchValue)) {
            $searchValue = addslashes($searchValue);
            $where .= " AND (
                client_code LIKE '%$searchValue%' OR
                mobile_no LIKE '%$searchValue%' OR
                pincode LIKE '%$searchValue%' OR
                customer_name LIKE '%$searchValue%'
            )";
        }

        if (!empty($customer_type_id)) {
            $where .= " AND customer_type = '" . $customer_type_id . "'";
        }
        if (!$showAllData) {
            $where .= " AND team_person_id = '" . LOGIN_ID . "'";
        }
        if (!empty($team_person_type_id)) {
            $where .= " AND team_person_id = '" . $team_person_type_id . "'";
        }
        if (!empty($country_id)) {
            $where .= " AND country_id = '" . $country_id . "'";
        }
        if (!empty($state_id)) {
            $where .= " AND state_id = '" . $state_id . "'";
        }
        if (!empty($city_id)) {
            $where .= " AND city_id = '" . $city_id . "'";
        }
        if (!empty($route_id)) {
            $where .= " AND route_id = '" . $route_id . "'";
        }

        $getcustomerQuery .= $where;
        $filteredRow = $getcustomerQuery;
        $getcustomerQuery .= " ORDER BY id DESC LIMIT $start, $length ";
        $getCustomerResult = $ai_db->aiGetQueryObj($getcustomerQuery);

        // if ($draw) {
        //     $query .= " LIMIT $start, $length ";
        //     $totalQuery = "SELECT COUNT(*) AS total FROM customer $where";
        //     $totalRow = $ai_db->aiGetQuery($totalQuery);
        //     $recordsTotal = $totalRow[0]['total'] ?? 0;
        // }

        $totalQuery = "SELECT COUNT(*) AS total FROM customer " . $where;
        $totalRow = $ai_db->aiGetQueryObj($totalQuery);
        $recordsTotal = $totalRow[0]->total ?? 0;
        $customer_data = [];
        $filteredRow = $ai_db->aiGetQueryObj($filteredRow);

        if (count($getCustomerResult) > 0) {
            foreach ($getCustomerResult as $counter => $row) {
                $temp['id'] = ++$counter;
                $temp['company_name'] = $ai_core->aiGetValue("company", "company_name", "id", $row->company_id);;
                $temp['customer_type'] = $ai_core->aiGetValue("customer_type", "customer_type", "id", $row->customer_type);;
                $temp['price_list'] = $ai_core->aiGetValue("pricelist", "price_list_name", "id", $row->pricelist_id);
                $temp['team_person_name'] = $ai_core->aiGetValue("team_person", "team_person_type_name", "id", $row->team_person_id);
                $temp['client_code'] = $row->client_code;
                // $temp['customer_details'] = '<b>'.$ai_core->aiGetValue("company", "company_name", "id", $row->company_id). '</b> -> '.$row->customer_name;
                $temp['customer_details'] = $row->customer_name;
                $temp['mobile_no'] = $row->mobile_no;
                $temp['country'] = $ai_core->aiGetValue("country", "country_name", "id", $row->country_id);
                $temp['state'] = $ai_core->aiGetValue("state", "state_name", "id", $row->state_id);
                $temp['city'] = $ai_core->aiGetValue("city", "city_name", "id", $row->city_id);
                $temp['route'] = $ai_core->aiGetValue("route", "route_name", "id", $row->route_id);
                $temp['pincode'] = $row->pincode;
                $temp['created_date'] = formatDateTime($row->created_at);

                $temp['checkbox'] = '<input class="form-check-input fs-base checkbox" type="checkbox" name="checked_id[]" id="checked_id" value="' . $row?->id . '">';

                if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) {
                    if ($row?->status == '1') {
                        $temp['status'] = '<a href="' . $pageurl . '?mode=Deactive&id=' . $row?->id . '" 
                            class="badge bg-danger-subtle text-danger text-uppercase" 
                            style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                            Deactive
                        </a>';
                    } else {
                        $temp['status'] = '<a href="' . $pageurl . '?mode=Active&id=' . $row?->id . '" 
                            class="badge bg-success-subtle text-success text-uppercase" 
                            style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                            Active
                        </a>';
                    }
                } else {
                    $temp['status'] = $mcrow['status'];
                }

                $temp['action'] = '
                    <div class="dropdown d-inline-block">
                        <button
                            class="btn btn-subtle-secondary btn-sm dropdown"
                            type="button" data-bs-toggle="dropdown"
                            aria-expanded="false"><i
                                class="ri-more-fill align-middle"></i></button>
                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">';

                $actions = [
                    [
                        'permission' => '1',
                        'label' => 'View',
                        'icon' => 'ri-eye-fill',
                        'class' => 'text-warning',
                        'url' => $pageurl . '?mode=view&id=' . $row->id . '&type_id=' . $row->customer_type
                    ],
                    [
                        'permission' => $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag'),
                        'label' => 'Edit',
                        'icon' => 'ri-pencil-fill',
                        'class' => 'text-info edit-item-btn',
                        'url' => $pageurl . '?mode=edit&flag=customer&id=' . $row->id . '&type_id=' . $row->customer_type
                    ],
                    [
                        'permission' => $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag'),
                        'label' => 'Delete',
                        'icon' => 'ri-delete-bin-fill',
                        'class' => 'text-danger remove-item-btn delete-single',
                        'url' =>  $pageurl . '?mode=delete&type=' . $type . '&id=' . $row->id, // <-- COMMA ADDED
                        'data_url' => $pageurl . '?mode=delete&flag=customer&id=' . $row->id,
                        'id' => 'sa-warning'
                    ]

                ];

                foreach ($actions as $action) {
                    if ($action['permission'] == 1) {
                        $temp['action'] .= '<li>
                                    <a href="' . $action['url'] . '"
                                        ' . (isset($action['data_url']) ? ' data-url="' . $action['data_url'] . '"' : '') .
                            (isset($action['id']) ? ' id="' . $action['id'] . '"' : '') .
                            ' class="dropdown-item ' . $action['class'] . '">
                                        <i class="' . $action['icon'] . ' align-bottom me-2 ' . $action['class'] . '"></i>
                                        ' . $action['label'] . "
                                    </a>
                                </li>";
                    }
                }

                $temp['action'] .= '<li>
                                <a href="javascript:void(0)" onclick="addFollowup(' . $row->id . ')" class="dropdown-item text-info">
                                    <i class="ri-add-box-line align-bottom me-2 text-info"></i> Add Followup
                                </a>
                            </li>
                            <li>
                                <a href="area_crud.php?id=' . $row->id . '" class="dropdown-item text-info">
                                    <i class="ri-map-pin-line align-bottom me-2 text-info"></i> Add Area
                                </a>
                            </li>';

                /** Check the Permission and access */
                $redeemUserPermissionView = ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_JEEL_LOYALITY, SUB_MENU_REDEEM_APP_USER, 'view_flag') == true) ? true : false;
                $redeemUserpermissionAdd = ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_JEEL_LOYALITY, SUB_MENU_REDEEM_APP_USER, 'insert_flag') == true) ? true : false;
                if ($redeemUserPermissionView || $redeemUserpermissionAdd) {
                    $temp['action'] .= '<li><hr></li>';
                    if ($row->redeem_user_id && $redeemUserPermissionView) {
                        $temp['action'] .= '<li>
                                <a href="redeem_app_user-form?mode=view&eId=' . $row->redeem_user_id . '" class="dropdown-item text-warning" target="_blank">
                                    Show on Partner Detail 
                                </a>
                            </li>';
                    } else if(!$row->redeem_user_id && $redeemUserpermissionAdd) {
                        $temp['action'] .= '<li>
                                <a href="convert_to_partner_app.php?id=' . $row->id . '" class="dropdown-item text-warning">
                                    Convert to Partner App 
                                </a>
                            </li>';
                    }
                }

                $temp['action'] .= '</ul>
                    </div>
                ';
                $customer_data[] =  $temp;
            }
            $response['statusCode'] = "200";
            $response['data'] = $customer_data;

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
