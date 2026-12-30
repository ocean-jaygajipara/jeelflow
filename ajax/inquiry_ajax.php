<?php
include('../root/config.php');

// error_reporting(E_ALL);
$action = $_REQUEST['action'] ?? '';
$pageurl = 'inquiry.php';

function inqEsc($value)
{
    global $ai_conn;
    if (is_array($value) || $value === null) {
        return '';
    }
    return mysqli_real_escape_string($ai_conn, trim((string) $value));
}

function inqReq($key)
{
    return inqEsc($_REQUEST[$key] ?? '');
}

function inqType($value)
{
    return in_array($value, ['Inquiry', 'Lead'], true) ? $value : 'Inquiry';
}

function inqJson($result)
{
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($result);
    exit;
}

function inqLookup($table, $field, $ids)
{
    global $ai_db;
    $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
    if (empty($ids)) {
        return [];
    }
    $map = [];
    $rows = $ai_db->aiGetQuery("SELECT id, `$field` AS name FROM `$table` WHERE id IN (" . implode(',', $ids) . ")");
    foreach ($rows as $row) {
        $map[$row['id']] = $row['name'];
    }
    return $map;
}

function inqHtml($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function inqCan($mainMenuId, $subMenuId, $flag)
{
    global $ai_core;
    if (empty($_SESSION['company_id']) && !empty($_SESSION['role_id'])) {
        return false;
    }
    try {
        return (bool) $ai_core->hasPermission($_SESSION['company_id'] ?? '', $_SESSION['role_id'] ?? '', $mainMenuId, $subMenuId, $flag);
    } catch (Throwable $e) {
        error_log('inquiry permission: ' . $e->getMessage());
        return false;
    }
}

function inqSubMenu($type)
{
    return $type == 'Lead' ? LEAD_SUB_MENU : INQUIRY_SUB_MENU;
}

function inqUploadImage($oldImage = '')
{
    if (!isset($_FILES['image']) || $_FILES['image']['error'] == UPLOAD_ERR_NO_FILE) {
        return $oldImage;
    }
    if ($_FILES['image']['error'] != UPLOAD_ERR_OK) {
        inqJson(['statusCode' => 400, 'message' => 'Image upload failed.']);
    }

    $uploadDir = '../uploads/inquiry/';
    $imageName = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', basename($_FILES['image']['name']));
    $imageFileType = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));

    if (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
        inqJson(['statusCode' => 400, 'message' => 'Invalid image format.']);
    }
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName)) {
        inqJson(['statusCode' => 400, 'message' => 'Image upload failed.']);
    }

    if (!empty($oldImage) && file_exists($uploadDir . $oldImage)) {
        unlink($uploadDir . $oldImage);
    }
    return $imageName;
}

function inqSaveProducts($inquiryId, $companyId, $type)
{
    global $ai_db;
    $categoryIds = $_REQUEST['product_category_id'] ?? [];
    if (!is_array($categoryIds)) {
        return;
    }
    $productIds = $_REQUEST['product_id'] ?? [];
    $priceIds = $_REQUEST['product_price_id'] ?? [];
    $quantities = $_REQUEST['quantity'] ?? [];
    $remarks = $_REQUEST['remark'] ?? [];

    foreach ($categoryIds as $key => $categoryId) {
        if ($categoryId === '' || empty($productIds[$key])) {
            continue;
        }
        $query = "insert into inquiry_products set
            inquiry_id = '" . (int) $inquiryId . "',
            company_id  = '" . inqEsc($companyId) . "',
            product_id = '" . inqEsc($productIds[$key] ?? '') . "',
            product_price_id = '" . inqEsc($priceIds[$key] ?? '') . "',
            product_category_id = '" . inqEsc($categoryId) . "',
            product_quantity = '" . inqEsc($quantities[$key] ?? '') . "',
            remark = '" . inqEsc($remarks[$key] ?? '') . "',
            type = '" . inqEsc($type) . "',
            created_at = '" . date('Y-m-d H:i:s') . "',
            updated_at = '" . date('Y-m-d H:i:s') . "'
        ";
        $ai_db->aiQuery($query);
    }
}

if ($action == 'paginate') {
    $draw = intval($_REQUEST['draw'] ?? 0);
    $response = [
        'draw' => $draw,
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => [],
    ];

    try {
        $showAllData = false;
        (isset($_SESSION['IS_MASTER_ADMIN']) && $_SESSION['IS_MASTER_ADMIN'] == 'Yes') ? $showAllData = true : null;
        (isset($_SESSION['parent_type']) && $_SESSION['parent_type'] == 0) ? $showAllData = true : null;

        $start = max(0, intval($_REQUEST['start'] ?? 0));
        $length = intval($_REQUEST['length'] ?? 100);
        if ($length < 1 || $length > 1000) {
            $length = 1000;
        }

        $type = inqType($_REQUEST['type'] ?? 'Inquiry');
        $followup_status_id = intval($_REQUEST['followup_status_id'] ?? 0);
        $lead_source_id = intval($_REQUEST['lead_source_id'] ?? 0);
        $team_person_id = intval($_REQUEST['team_person_id'] ?? 0);
        $inquiry_assigned_to = intval($_REQUEST['inquiry_assigned_to'] ?? 0);
        $country_id = intval($_REQUEST['country_id'] ?? 0);
        $state_id = intval($_REQUEST['state_id'] ?? 0);
        $city_id = intval($_REQUEST['city_id'] ?? 0);
        $selectedStartDate = inqReq('selectedStartDate');
        $selectedEndDate = inqReq('selectedEndDate');
        $filter_inquiry_no = inqReq('filter_inquiry_no');
        $filter_customer_name = inqReq('filter_customer_name');
        $filter_person_name = inqReq('filter_person_name');
        $filter_mobile_no = inqReq('filter_mobile_no');
        $filter_email = inqReq('filter_email');

        $main_menu_id = MAIN_MENU_MARKETING;
        $sub_menu_id = inqSubMenu($type);

        $baseWhere = " WHERE is_deleted = 'No' AND type = '" . $type . "' ";
        if (!$showAllData) {
            $loginId = intval(LOGIN_ID);
            $baseWhere .= " AND (inquiry_assigned_to_id = '" . $loginId . "' OR inquiry_created_by_id = '" . $loginId . "')";
        }

        $where = $baseWhere;
        if ($followup_status_id) {
            $where .= " AND first_followup_status_id = '" . $followup_status_id . "'";
        }
        if ($lead_source_id) {
            $where .= " AND source_of_inquiry_id = '" . $lead_source_id . "'";
        }
        if ($team_person_id) {
            $where .= " AND inquiry_created_by_id = '" . $team_person_id . "'";
        }
        if ($inquiry_assigned_to) {
            $where .= " AND inquiry_assigned_to_id = '" . $inquiry_assigned_to . "'";
        }
        if ($country_id) {
            $where .= " AND country_id = '" . $country_id . "'";
        }
        if ($state_id) {
            $where .= " AND state_id = '" . $state_id . "'";
        }
        if ($city_id) {
            $where .= " AND city_id = '" . $city_id . "'";
        }
        if (!empty($selectedStartDate) && !empty($selectedEndDate)) {
            $where .= " AND DATE(created_at) BETWEEN '" . $selectedStartDate . "' AND '" . $selectedEndDate . "'";
        }
        if (!empty($filter_inquiry_no)) {
            $where .= " AND inquiry_number LIKE '%" . $filter_inquiry_no . "%'";
        }
        if (!empty($filter_customer_name)) {
            $where .= " AND customer_name LIKE '%" . $filter_customer_name . "%'";
        }
        if (!empty($filter_person_name)) {
            $where .= " AND person_name LIKE '%" . $filter_person_name . "%'";
        }
        if (!empty($filter_mobile_no)) {
            $where .= " AND mobile LIKE '%" . $filter_mobile_no . "%'";
        }
        if (!empty($filter_email)) {
            $where .= " AND email LIKE '%" . $filter_email . "%'";
        }

        $totalRow = $ai_db->aiGetQuery("SELECT COUNT(*) AS total FROM inquiry " . $baseWhere);
        $filteredRow = $ai_db->aiGetQuery("SELECT COUNT(*) AS total FROM inquiry " . $where);
        $response['recordsTotal'] = intval($totalRow[0]['total'] ?? 0);
        $response['recordsFiltered'] = intval($filteredRow[0]['total'] ?? 0);

        $getInquiryResult = $ai_db->aiGetQueryObj("SELECT * FROM inquiry " . $where . " ORDER BY id DESC LIMIT $start, $length");

        $teamIds = array_merge(array_column($getInquiryResult, 'inquiry_created_by_id'), array_column($getInquiryResult, 'inquiry_assigned_to_id'));
        $followupStatusMap = inqLookup('followup_status', 'followup_status_name', array_column($getInquiryResult, 'first_followup_status_id'));
        $leadSourceMap = inqLookup('lead_source', 'name', array_column($getInquiryResult, 'source_of_inquiry_id'));
        $teamMap = inqLookup('team_person', 'team_person_type_name', $teamIds);
        $countryMap = inqLookup('country', 'country_name', array_column($getInquiryResult, 'country_id'));
        $stateMap = inqLookup('state', 'state_name', array_column($getInquiryResult, 'state_id'));
        $cityMap = inqLookup('city', 'city_name', array_column($getInquiryResult, 'city_id'));
        $routeMap = inqLookup('route', 'route_name', array_column($getInquiryResult, 'route_id'));

        $canEdit = inqCan($main_menu_id, $sub_menu_id, 'update_flag');
        $canDelete = inqCan($main_menu_id, $sub_menu_id, 'delete_flag');
        $canAddFollowup = inqCan($main_menu_id, FOLLOW_UP_SUB_MENU, 'insert_flag');
        $canAddQuotation = inqCan(MAIN_MENU_SALES_MANAGEMENT, QUOTATIONS_SUB_MENU, 'insert_flag');

        $inquiry_data = [];
        foreach ($getInquiryResult as $index => $row) {
            $temp = [];
            $temp['checkbox'] = '<input class="form-check-input fs-base checkbox" type="checkbox" name="checked_id[]" value="' . $row->id . '">';

            $actions = [
                [
                    'permission' => true,
                    'label' => 'View',
                    'icon' => 'ri-eye-fill',
                    'class' => 'text-warning',
                    'url' => $pageurl . '?mode=view&type=' . $type . '&id=' . $row->id,
                ],
                [
                    'permission' => $canEdit,
                    'label' => 'Edit',
                    'icon' => 'ri-pencil-fill',
                    'class' => 'text-info edit-item-btn',
                    'url' => $pageurl . '?mode=edit&type=' . $type . '&id=' . $row->id,
                ],
                [
                    'permission' => $canDelete,
                    'label' => 'Delete',
                    'icon' => 'ri-delete-bin-fill',
                    'class' => 'text-danger remove-item-btn delete-single',
                    'url' => $pageurl . '?mode=delete&type=' . $type . '&id=' . $row->id,
                    'data_url' => $pageurl . '?mode=delete&type=' . $type . '&id=' . $row->id,
                    'id' => 'sa-warning'
                ]
            ];

            $temp['action'] = '
                <div class="dropdown d-inline-block">
                    <button class="btn btn-subtle-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="ri-more-fill align-middle"></i></button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">';

            foreach ($actions as $item) {
                if ($item['permission']) {
                    $temp['action'] .= '<li>
                        <a href="' . $item['url'] . '"' .
                        (isset($item['data_url']) ? ' data-url="' . $item['data_url'] . '"' : '') .
                        (isset($item['id']) ? ' id="' . $item['id'] . '"' : '') .
                        ' class="dropdown-item ' . $item['class'] . '">
                            <i class="' . $item['icon'] . ' align-bottom me-2 ' . $item['class'] . '"></i> ' . $item['label'] . '
                        </a>
                    </li>';
                }
            }

            if ($canAddFollowup) {
                $temp['action'] .= '<li>
                    <a href="javascript:void(0)" onclick="addFollowup(' . $row->id . ')" class="dropdown-item text-info">
                        <i class="ri-add-box-line align-bottom me-2 text-info"></i> Add Followup
                    </a>
                </li>';
            }

            $temp['action'] .= '<li>
                <a href="javascript:void(0)" class="dropdown-item text-primary open-followup-modal" data-inquiry-id="' . $row->id . '">
                    <i class="ri-history-line align-bottom me-2 text-primary"></i> Follow-up History
                </a>
            </li>';

            if ($type == "Inquiry") {
                $temp['action'] .= '<li>
                    <a href="inquiry.php?mode=convert_to_lead&type=Lead&id=' . $row->id . '" class="dropdown-item text-info"> <i class="ri-refresh-line align-bottom me-2 text-info"></i> Convert to Lead</a>
                </li>';
            } else {
                $temp['action'] .= '<li>
                    <a href="customer_crud.php?mode=convert-to-customer&flag=customer&type_id=' . $row->customer_type_id . '&lead_id=' . $row->id . '" class="dropdown-item text-info"> <i class="ri-refresh-line align-bottom me-2 text-info"></i> Convert to Customer</a>
                </li>';
                if ($canAddQuotation) {
                    $temp['action'] .= '<li>
                        <a href="sales_management.php?type=Quotation&mode=convert-to-Quotation&type_id=' . $row->customer_type_id . '&lead_id=' . $row->id . '" class="dropdown-item text-secondary"> <i class="ri-refresh-line align-bottom me-2 text-secondary"></i> Convert to Quotation</a>
                    </li>';
                }
            }
            $temp['action'] .= '</ul></div>';

            $statusLabel = inqHtml($followupStatusMap[$row->first_followup_status_id] ?? '-');
            $temp['id'] = $start + $index + 1;
            $temp['inquiry_db_id'] = (int) $row->id;
            $temp['inquiry_no'] = inqHtml($row->inquiry_number);
            $temp['followup_status_id'] = (int) ($row->first_followup_status_id ?? 0);
            $temp['followup_status_name'] = '<a href="javascript:void(0)" class="open-followup-modal text-decoration-underline" data-inquiry-id="' . $row->id . '" title="View Follow-up History">' . $statusLabel . '</a>';
            $temp['source_of_inquiry_name'] = inqHtml($leadSourceMap[$row->source_of_inquiry_id] ?? '');
            $temp['inquiry_date'] = formatDateTime($row->created_at);
            $temp['customer_name'] = inqHtml($row->customer_name);
            $temp['team_person'] = inqHtml($row->person_name);
            $temp['mobile'] = inqHtml($row->mobile);
            $temp['requirement_details'] = nl2br(inqHtml($row->requirement_details));
            $temp['email'] = inqHtml($row->email);
            $temp['inquiry_created_by_id'] = inqHtml($teamMap[$row->inquiry_created_by_id] ?? '');
            $temp['inquiry_assigned_to_id'] = $row->inquiry_assigned_to_id;
            $temp['inquiry_assigned_to__name'] = inqHtml($teamMap[$row->inquiry_assigned_to_id] ?? '');
            $temp['country'] = inqHtml($countryMap[$row->country_id] ?? '');
            $temp['state'] = inqHtml($stateMap[$row->state_id] ?? '');
            $temp['city'] = inqHtml($cityMap[$row->city_id] ?? '');
            $temp['route'] = inqHtml($routeMap[$row->route_id] ?? '');

            $inquiry_data[] = $temp;
        }

        $response['statusCode'] = count($inquiry_data) > 0 ? "200" : "400";
        $response['message'] = count($inquiry_data) > 0 ? '' : 'No Record Founds';
        $response['data'] = $inquiry_data;
    } catch (Throwable $e) {
        error_log('inquiry paginate: ' . $e->getMessage());
        $response['statusCode'] = '500';
        $response['message'] = 'Internal Server Error: ' . $e->getMessage();
        $response['data'] = [];
    }

    inqJson($response);
}

if ($action == 'convert_to_lead') {
    $id = intval($_REQUEST['id'] ?? 0);
    $ai_db->aiQuery("update inquiry set type = 'Lead' where id = '$id'");
    $ai_db->aiQuery("update inquiry_products set type = 'Lead' where inquiry_id = '$id'");

    inqJson([
        'statusCode' => 200,
        'message' => 'Inquiry converted to lead successfully',
        'type' => 'Lead',
    ]);
}

if ($action == 'convert_multiple_to_lead') {
    $checkbox_value = isset($_REQUEST['checkbox_value']) ? $_REQUEST['checkbox_value'] : [];

    if (empty($checkbox_value) || !is_array($checkbox_value)) {
        inqJson(['statusCode' => 400, 'message' => 'No inquiries selected']);
    }

    $successCount = 0;
    $failedCount = 0;
    $inquiryIds = array_map('intval', $checkbox_value);
    $inquiryIdsStr = implode(',', $inquiryIds);

    $query = "UPDATE inquiry SET type = 'Lead' WHERE id IN ($inquiryIdsStr) AND type = 'Inquiry' AND is_deleted = 'No'";
    $updateInquiry = $ai_db->aiQuery($query);

    if ($updateInquiry) {
        $ai_db->aiQuery("UPDATE inquiry_products SET type = 'Lead' WHERE inquiry_id IN ($inquiryIdsStr)");

        $checkResult = $ai_db->aiGetQuery("SELECT COUNT(*) as count FROM inquiry WHERE id IN ($inquiryIdsStr) AND type = 'Lead'");
        $successCount = isset($checkResult[0]['count']) ? (int) $checkResult[0]['count'] : 0;
        $failedCount = count($inquiryIds) - $successCount;
    }

    if ($successCount > 0) {
        $result['statusCode'] = 200;
        $result['message'] = $successCount . ' inquiry(ies) converted to lead(s) successfully' . ($failedCount > 0 ? '. ' . $failedCount . ' failed.' : '');
        $result['successCount'] = $successCount;
        $result['failedCount'] = $failedCount;
    } else {
        $result['statusCode'] = 400;
        $result['message'] = 'Failed to convert inquiries to leads';
    }

    inqJson($result);
}

if ($action == 'get_products') {
    $productCategoryId = intval($_REQUEST['product_category_id'] ?? 0);
    $qryProduct = "SELECT pp.id as product_pricing_id, pp.*, p.* FROM product p left join product_pricing pp on p.id = pp.product_id where p.category_id = $productCategoryId and p.status = 'Active' AND p.is_deleted = 'No' ORDER BY p.id DESC";
    $rowProduct = $ai_db->aiGetQueryObj($qryProduct);
    $variantMap = inqLookup('product_variant', 'variant_name', array_column($rowProduct, 'variant_id'));

    $options = '<option value="">Select Products Name </option>';
    foreach ($rowProduct as $product) {
        $label = ($variantMap[$product->variant_id] ?? '') . ' - ' . $product->product_code . ' - ' . $product->product_name;
        $options .= '<option data-product_id="' . $product->product_id . '" value="' . $product->product_pricing_id . '">' . inqHtml($label) . '</option>';
    }
    echo $options;
    exit;
}

if ($action === 'edit_inquiry') {
    $id = intval($_REQUEST['id'] ?? 0);
    $type = inqType($_REQUEST['type'] ?? 'Inquiry');

    if (!inqCan(MAIN_MENU_MARKETING, inqSubMenu($type), 'update_flag')) {
        inqJson(['statusCode' => 403, 'message' => 'You do not have permission to update ' . $type]);
    }

    $existing = $ai_db->aiGetQueryObj("SELECT * FROM inquiry WHERE id = '" . $id . "' AND is_deleted = 'No'");
    if (empty($existing)) {
        inqJson(['statusCode' => 404, 'message' => $type . ' not found']);
    }
    $row_edit = $existing[0];

    $company_id = inqReq('company_id');
    $imageName = inqUploadImage($row_edit->image);

    try {
        $ai_db->aiQuery("START TRANSACTION");

        $query = "update inquiry set
            customer_type_id = '" . inqReq('customer_type_id') . "',
            company_id = '" . $company_id . "',
            customer_name = '" . inqReq('customer_id') . "',
            person_name = '" . inqReq('person_name') . "',
            mobile = '" . inqReq('mobile') . "',
            whatsapp_no = '" . inqReq('whatsapp_no') . "',
            source_of_inquiry_id = '" . inqReq('source_of_inquiry_id') . "',
            first_followup_status_id = '" . inqReq('first_followup_status_id') . "',
            first_followup_date = '" . inqReq('first_followup_date') . "',
            first_followup_details = '" . inqReq('first_followup_details') . "',
            requirement_details = '" . inqReq('requirement_details') . "',
            image = '" . inqEsc($imageName) . "',
            customer_address = '" . inqReq('customer_address') . "',
            country_id = '" . inqReq('country_id') . "',
            state_id = '" . inqReq('state_id') . "',
            city_id = '" . inqReq('city_id') . "',
            route_id = '" . inqReq('route_id') . "',
            zone_id = '" . inqReq('zone_id') . "',
            shipping_address = '" . inqReq('shipping_address') . "',
            billing_address = '" . inqReq('billing_address') . "',
            pincode = '" . inqReq('pincode') . "',
            email = '" . inqReq('email') . "',
            inquiry_created_by_id = '" . inqReq('inquiry_created_by_id') . "',
            inquiry_assigned_to_id = '" . inqReq('inquiry_assigned_to_id') . "',
            priority_id = '" . inqReq('priority_id') . "',
            industry_type_id = '" . inqReq('industry_type_id') . "',
            gst_no = '" . inqReq('gst_no') . "',
            customer_birthdate = '" . inqReq('customer_birthdate') . "',
            date_of_call = '" . inqReq('date_of_call') . "',
            inquiry_assigned_date = '" . inqReq('inquiry_assigned_date') . "',
            others = '" . inqReq('others') . "',
            type = '" . $type . "',
            updated_at = '" . date('Y-m-d H:i:s') . "'
            where id = '" . $id . "'
        ";
        $ai_db->aiQuery($query);

        $ai_db->aiQuery("delete from inquiry_products where inquiry_id = '" . $id . "'");
        inqSaveProducts($id, $company_id, $type);

        $ai_db->aiQuery("COMMIT");
    } catch (Throwable $e) {
        $ai_db->aiQuery("ROLLBACK");
        error_log('inquiry edit: ' . $e->getMessage());
        inqJson(['statusCode' => 500, 'message' => 'Unable to update ' . $type . ': ' . $e->getMessage()]);
    }

    inqJson([
        'statusCode' => 200,
        'message' => $type . ' updated successfully',
        'type' => $type,
    ]);
}

if ($action === 'delete_inquiry') {
    $inquiry_id = intval($_REQUEST['inquiry_id'] ?? 0);
    $type = inqType($_REQUEST['type'] ?? 'Inquiry');
    $ai_db->aiQuery("UPDATE inquiry SET is_deleted = 'Yes' WHERE id = $inquiry_id");

    inqJson(['statusCode' => 200, 'message' => $type . ' deleted successfully']);
}

if ($action === 'add_inquiry') {
    $type = inqType($_REQUEST['type'] ?? 'Inquiry');

    if (!inqCan(MAIN_MENU_MARKETING, inqSubMenu($type), 'insert_flag')) {
        inqJson(['statusCode' => 403, 'message' => 'You do not have permission to add ' . $type]);
    }

    $company_id = inqReq('company_id');
    $first_followup_status_id = inqReq('first_followup_status_id');
    $first_followup_date = inqReq('first_followup_date');
    $first_followup_details = inqReq('first_followup_details');
    $imageName = inqUploadImage();

    try {
        $ai_db->aiQuery("START TRANSACTION");

        $inquiryNo = $type == 'Inquiry' ? $ai_core->aiNextInquiryNumber() : '';

        $query = "insert into inquiry set
            customer_type_id = '" . inqReq('customer_type_id') . "',
            company_id = '" . $company_id . "',
            customer_name = '" . inqReq('customer_id') . "',
            person_name = '" . inqReq('person_name') . "',
            mobile = '" . inqReq('mobile') . "',
            whatsapp_no = '" . inqReq('whatsapp_no') . "',
            source_of_inquiry_id = '" . inqReq('source_of_inquiry_id') . "',
            first_followup_status_id = '" . $first_followup_status_id . "',
            first_followup_date = '" . $first_followup_date . "',
            first_followup_details = '" . $first_followup_details . "',
            requirement_details = '" . inqReq('requirement_details') . "',
            image = '" . inqEsc($imageName) . "',
            inquiry_number = '" . $inquiryNo . "',
            customer_address = '" . inqReq('customer_address') . "',
            country_id = '" . inqReq('country_id') . "',
            state_id = '" . inqReq('state_id') . "',
            city_id = '" . inqReq('city_id') . "',
            route_id = '" . inqReq('route_id') . "',
            zone_id = '" . inqReq('zone_id') . "',
            shipping_address = '" . inqReq('shipping_address') . "',
            billing_address = '" . inqReq('billing_address') . "',
            pincode = '" . inqReq('pincode') . "',
            email = '" . inqReq('email') . "',
            inquiry_created_by_id = '" . inqReq('inquiry_created_by_id') . "',
            inquiry_assigned_to_id = '" . inqReq('inquiry_assigned_to_id') . "',
            priority_id = '" . inqReq('priority_id') . "',
            industry_type_id = '" . inqReq('industry_type_id') . "',
            gst_no = '" . inqReq('gst_no') . "',
            customer_birthdate = '" . inqReq('customer_birthdate') . "',
            date_of_call = '" . inqReq('date_of_call') . "',
            inquiry_assigned_date = '" . inqReq('inquiry_assigned_date') . "',
            others = '" . inqReq('others') . "',
            type = '" . $type . "',
            inquiry_status_id = '1',
            created_from = 'Web',
            created_by_id = '" . inqEsc($_SESSION['login_id'] ?? '') . "',
            created_by_type = '" . inqEsc($_SESSION['login_type'] ?? '') . "',
            created_at = '" . date('Y-m-d H:i:s') . "',
            updated_at = '" . date('Y-m-d H:i:s') . "'
        ";
        $ai_db->aiQuery($query);
        $lastId = $ai_db->aiLastInsert();

        if (empty($lastId)) {
            throw new Exception($type . ' could not be saved');
        }

        $query = "insert into followup set
            company_id = '" . $company_id . "',
            inquiry_id = '" . $lastId . "',
            followup_reminder_date = '" . $first_followup_date . "',
            followup_through = '',
            remark = '" . $first_followup_details . "',
            status = '" . $first_followup_status_id . "',
            created_from = 'Web',
            created_by_id = '" . inqEsc($_SESSION['login_id'] ?? '') . "',
            created_by = '" . inqEsc($_SESSION['login_type'] ?? '') . "',
            created_at = '" . date('Y-m-d H:i:s') . "',
            updated_at = '" . date('Y-m-d H:i:s') . "'
        ";
        $ai_db->aiQuery($query);

        inqSaveProducts($lastId, $company_id, $type);

        $ai_db->aiQuery("COMMIT");
    } catch (Throwable $e) {
        $ai_db->aiQuery("ROLLBACK");
        error_log('inquiry add: ' . $e->getMessage());
        inqJson(['statusCode' => 500, 'message' => 'Unable to save ' . $type . ': ' . $e->getMessage()]);
    }

    inqJson([
        'statusCode' => 200,
        'message' => $type . " added successfully",
        'type' => $type,
    ]);
}

if ($action == 'get_company_wise_data') {
    $company_id = intval($_REQUEST['company_id'] ?? 0);

    $response['lead_source'] = $ai_db->aiGetQueryObj("SELECT * FROM lead_source where is_deleted = 'No' and company_id = '" . $company_id . "' ORDER BY id DESC");
    $response['team'] = $ai_db->aiGetQueryObj("SELECT * FROM team_person where status = 'Active' and company_id = '" . $company_id . "' ORDER BY id ASC");
    $response['product'] = $ai_db->aiGetQuery("SELECT pp.id as product_price_id, concat(pp.product_code,' - ',p.product_name,' - ',pv.variant_name) as final_name, p.* FROM product p LEFT JOIN product_pricing pp ON pp.product_id = p.id LEFT JOIN product_variant pv ON pv.id = pp.variant_id WHERE p.status = 'Active' AND p.company_id = '" . $company_id . "'");
    $response['industry_type'] = $ai_db->aiGetQuery("SELECT * FROM industry_type where status = 'Active' and is_deleted = 'No' AND company_id = '" . $company_id . "' ORDER BY id ASC");
    $response['product_category'] = $ai_db->aiGetQueryObj("SELECT * FROM product_category where status = 'Active' and company_id = '" . $company_id . "' AND is_deleted='No' ORDER BY id ASC");
    inqJson($response);
}

if ($action == "mobileSuggestion") {
    $query = inqReq('query');

    $result_mobile_suggestion = $ai_db->aiGetQueryObj("SELECT DISTINCT mobile FROM `inquiry` WHERE is_deleted = 'No' AND `mobile` LIKE '%" . $query . "%' LIMIT 20");

    foreach ($result_mobile_suggestion as $row) {
        echo '<a href="#" data-mobile="' . inqHtml($row->mobile) . '" class="list-group-item list-group-item-action suggestion-item">' . inqHtml($row->mobile) . '</a>';
    }
    exit;
}

if ($action == "mobileToData") {
    $mobile = inqReq('mobile');

    $result_mobile_data = $ai_db->aiGetQueryObj("SELECT * FROM `inquiry` WHERE is_deleted = 'No' AND `mobile` = '" . $mobile . "' ORDER BY id DESC LIMIT 1");

    inqJson($result_mobile_data);
}

if ($action == 'kanban') {
    $response = [
        'statusCode' => '400',
        'message' => 'No Record Found',
        'columns' => [],
        'data' => [],
    ];

    try {
        $showAllData = false;
        (isset($_SESSION['IS_MASTER_ADMIN']) && $_SESSION['IS_MASTER_ADMIN'] == 'Yes') ? $showAllData = true : null;
        (isset($_SESSION['parent_type']) && $_SESSION['parent_type'] == 0) ? $showAllData = true : null;

        $type = inqType($_REQUEST['type'] ?? 'Inquiry');
        $followup_status_id = intval($_REQUEST['followup_status_id'] ?? 0);
        $lead_source_id = intval($_REQUEST['lead_source_id'] ?? 0);
        $team_person_id = intval($_REQUEST['team_person_id'] ?? 0);
        $inquiry_assigned_to = intval($_REQUEST['inquiry_assigned_to'] ?? 0);
        $country_id = intval($_REQUEST['country_id'] ?? 0);
        $state_id = intval($_REQUEST['state_id'] ?? 0);
        $city_id = intval($_REQUEST['city_id'] ?? 0);
        $selectedStartDate = inqReq('selectedStartDate');
        $selectedEndDate = inqReq('selectedEndDate');
        $filter_inquiry_no = inqReq('filter_inquiry_no');
        $filter_customer_name = inqReq('filter_customer_name');
        $filter_person_name = inqReq('filter_person_name');
        $filter_mobile_no = inqReq('filter_mobile_no');
        $filter_email = inqReq('filter_email');

        $baseWhere = " WHERE is_deleted = 'No' AND type = '" . $type . "' ";
        if (!$showAllData) {
            $loginId = intval(LOGIN_ID);
            $baseWhere .= " AND (inquiry_assigned_to_id = '" . $loginId . "' OR inquiry_created_by_id = '" . $loginId . "')";
        }

        $where = $baseWhere;
        if ($followup_status_id) {
            $where .= " AND first_followup_status_id = '" . $followup_status_id . "'";
        }
        if ($lead_source_id) {
            $where .= " AND source_of_inquiry_id = '" . $lead_source_id . "'";
        }
        if ($team_person_id) {
            $where .= " AND inquiry_created_by_id = '" . $team_person_id . "'";
        }
        if ($inquiry_assigned_to) {
            $where .= " AND inquiry_assigned_to_id = '" . $inquiry_assigned_to . "'";
        }
        if ($country_id) {
            $where .= " AND country_id = '" . $country_id . "'";
        }
        if ($state_id) {
            $where .= " AND state_id = '" . $state_id . "'";
        }
        if ($city_id) {
            $where .= " AND city_id = '" . $city_id . "'";
        }
        if (!empty($selectedStartDate) && !empty($selectedEndDate)) {
            $where .= " AND DATE(created_at) BETWEEN '" . $selectedStartDate . "' AND '" . $selectedEndDate . "'";
        }
        if (!empty($filter_inquiry_no)) {
            $where .= " AND inquiry_number LIKE '%" . $filter_inquiry_no . "%'";
        }
        if (!empty($filter_customer_name)) {
            $where .= " AND customer_name LIKE '%" . $filter_customer_name . "%'";
        }
        if (!empty($filter_person_name)) {
            $where .= " AND person_name LIKE '%" . $filter_person_name . "%'";
        }
        if (!empty($filter_mobile_no)) {
            $where .= " AND mobile LIKE '%" . $filter_mobile_no . "%'";
        }
        if (!empty($filter_email)) {
            $where .= " AND email LIKE '%" . $filter_email . "%'";
        }

        $fallbackColors = ['#6366f1', '#0ea5e9', '#f97316', '#64748b', '#22c55e', '#ef4444', '#a855f7', '#14b8a6'];
        $statusRows = $ai_db->aiGetQueryObj("SELECT id, followup_status_name, followup_status_color, display_record FROM followup_status WHERE is_deleted = 'No' AND status = 'Active' ORDER BY COALESCE(display_record, id) ASC");
        $columns = [];
        foreach ($statusRows as $idx => $status) {
            $color = trim((string) ($status->followup_status_color ?? ''));
            if ($color === '' || strtolower($color) === '#000000' || strtolower($color) === '#000') {
                $color = $fallbackColors[$idx % count($fallbackColors)];
            }
            $columns[] = [
                'id' => (int) $status->id,
                'name' => $status->followup_status_name,
                'color' => $color,
            ];
        }

        $rows = $ai_db->aiGetQueryObj("SELECT id, inquiry_number, customer_name, person_name, mobile, first_followup_status_id, inquiry_assigned_to_id, created_at, requirement_details FROM inquiry " . $where . " ORDER BY id DESC LIMIT 500");
        $teamMap = inqLookup('team_person', 'team_person_type_name', array_column($rows, 'inquiry_assigned_to_id'));

        $cards = [];
        foreach ($rows as $row) {
            $cards[] = [
                'id' => (int) $row->id,
                'status_id' => (int) ($row->first_followup_status_id ?? 0),
                'inquiry_no' => inqHtml($row->inquiry_number),
                'customer_name' => inqHtml($row->customer_name),
                'person_name' => inqHtml($row->person_name),
                'mobile' => inqHtml($row->mobile),
                'assigned_to' => inqHtml($teamMap[$row->inquiry_assigned_to_id] ?? '-'),
                'inquiry_date' => formatDateTime($row->created_at),
                'requirement' => inqHtml(mb_substr((string) $row->requirement_details, 0, 80)),
            ];
        }

        $response['statusCode'] = '200';
        $response['message'] = '';
        $response['columns'] = $columns;
        $response['data'] = $cards;
    } catch (Throwable $e) {
        error_log('inquiry kanban: ' . $e->getMessage());
        $response['statusCode'] = '500';
        $response['message'] = 'Internal Server Error: ' . $e->getMessage();
    }

    inqJson($response);
}
