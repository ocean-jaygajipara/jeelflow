<?php
include('root/config.php');
$page_nm = "Sales Management";
$pageurl_dispatch_order = "dispatch_order";
$pageurl_purchase_order_to_inward = "purchase_order_to_inward";
$imageUrl = "image/quotation/";
//  123
$type = isset($_GET['type']) ? $_GET['type'] : 'Quotation';
if ($type != 'Quotation' && $type != 'Order' && $type != 'Purchase Order' && $type != 'Invoice') {
    $type = 'Quotation';
}

$page_nm = $type;
$pageUrl = "sales_management.php?type=" . $type;

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

if ($type == 'Invoice') {
    $main_menu_id = MAIN_MENU_ACCOUNT;
    $sub_menu_id = INVOICES_SUB_MENU;
}

if ($type == 'Quotation') {
    $main_menu_id = MAIN_MENU_SALES_MANAGEMENT;
    $sub_menu_id = QUOTATIONS_SUB_MENU;
}

if ($type == 'Order') {
    $main_menu_id = MAIN_MENU_SALES_MANAGEMENT;
    $sub_menu_id = ORDERS_SUB_MENU;
}

if ($type == 'Purchase Order') {
    $main_menu_id = MAIN_MENU_PURCHASE;
    $sub_menu_id = PURCHASE_ORDER_SUB_MENU;
}

if (!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == false && $_REQUEST['mode'] == 'add') {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == false && $_REQUEST['mode'] == 'edit') {
    $ai_core->aiGoPage("404.php");
}


if ($_GET['mode'] != '') {
    $id = isset($_REQUEST['id']) ? (int) $_REQUEST['id'] : '';

    if ($_GET['mode'] == "convert-to-Quotation") {

        $lead_id = $_REQUEST['lead_id'];
        $customer_type_id = $_REQUEST['type_id'];

        $qry_client = "SELECT client_code FROM customer WHERE client_code IS NOT NULL AND client_code != '' ORDER BY id DESC LIMIT 1";
        $client_rows = $ai_db->aiGetQueryObj($qry_client);

        if (count($client_rows) > 0) {
            $last_code = $client_rows[0]->client_code;
            preg_match('/\d+/', $last_code, $matches);
            $next_number = isset($matches[0]) ? intval($matches[0]) + 1 : 1;
        } else {
            $next_number = 1;
        }

        $generated_client_code = "CL-" . str_pad($next_number, 4, '0', STR_PAD_LEFT);

        $qryLead = "SELECT * FROM inquiry WHERE id = '$lead_id'";
        $row_edit = $ai_db->aiGetQueryObj($qryLead);

        $company_id = $row_edit[0]->company_id;
        $customer_type = $row_edit[0]->customer_type_id;
        $customer_name =  $row_edit[0]->customer_name;
        $contact_person =  $row_edit[0]->person_name;
        $mobile_no =  $row_edit[0]->mobile;
        $whatsapp_no =  $row_edit[0]->whatsapp_no;
        $address_line1 =  $row_edit[0]->customer_address;
        $country_id = $row_edit[0]->country_id;
        $state_id =  $row_edit[0]->state_id;
        $city_id =  $row_edit[0]->city_id;
        $route_id =  $row_edit[0]->route_id;
        $zone_id =  $row_edit[0]->zone_id;
        $client_code =  $generated_client_code;
        $shipping_address =  $row_edit[0]->shipping_address;
        $billing_address = $row_edit[0]->billing_address;
        $pincode = $row_edit[0]->pincode;
        $email =  $row_edit[0]->email;
        $gst_no =  $row_edit[0]->gst_no;
        $type_of_industry_id = $row_edit[0]->industry_type_id;
        $team_person_id =  $row_edit[0]->inquiry_created_by_id;
        $company_type =  $row_edit[0]->type_of_company_id;
        $birth_date =  $row_edit[0]->customer_birthdate;
        $latitude = $row_edit[0]->latitude;
        $longitude = $row_edit[0]->longitude;
        $flag = "customer";
        $status = '1';

        $duplicateCheckQuery = "SELECT * FROM customer 
                                WHERE customer_name = '$customer_name' 
                                AND company_id = '$company_id'
                                AND customer_type = '$customer_type'
                                AND is_deleted = 'No'";

        if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
            $duplicateCheckQuery .= " AND id != '$id'";
        }

        $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

        if (count($duplicateResult) > 0) {
            $duplicateError = "Customer Name already exists for this Company and Type!";
        } else {

            $query = "INSERT INTO customer SET 
                company_id = '$company_id',
                customer_type = '$customer_type',
                customer_name = '$customer_name',
                contact_person_name = '$contact_person',
                mobile_no = '$mobile_no',
                whatsapp_no = '$whatsapp_no',
                address_line1 = '$address_line1',
                country_id = '$country_id',
                state_id = '$state_id',
                city_id = '$city_id',
                route_id = '$route_id',
                client_code = '$client_code',
                shipping_address = '$shipping_address',
                billing_address = '$billing_address',
                zone_id = '$zone_id',
                pincode = '$pincode',
                email = '$email',
                gst_number = '$gst_no',
                type_of_industry_id = '$type_of_industry_id',
                team_person_id = '$team_person_id',
                company_type_id = '$company_type',
                birth_date = '$birth_date',
                latitude = '$latitude',
                longitude = '$longitude',
                image = '$image_path',
                flag = '$flag',
                status = '$status',
                created_by = '" . $_SESSION['login_id'] . "',
                created_by_type = '" . $_SESSION['login_type'] . "',
                inquiry_id = '" . $_REQUEST['lead_id'] . "',
                is_deleted = 'No'";

            $ai_db->aiQuery($query);
            $lastId = $ai_db->aiLastInsert(); // Last inserted dealer ID

            $sqlLead = "Update inquiry set 
                    customer_id = '$lastId',
                    updated_at = '" . date('Y-m-d H:i:s') . "'
                    where id = '" . $_REQUEST['lead_id'] . "'
                ";
            $ai_db->aiQuery($sqlLead);
        }
    }

    if ($_GET['mode'] == 'convert_to_sales_order' && $id != '') {
        $qry = "SELECT * FROM sales_management WHERE id=" . $id;
        $row_edit = $ai_db->aiGetQueryObj($qry);

        $qry = "SELECT pp.bag_qty_inner as bag_value, 
                        pp.box_qty_outer as box_value, 
                        qp.* FROM sales_management_items qp LEFT JOIN product_pricing pp ON pp.id = qp.product_price_id WHERE qp.is_deleted='No' AND qp.sales_management_id = " . $id;
        $rowProducts = $ai_db->aiGetQueryObj($qry);
    }

    if ($id != '' && $_GET['mode'] != 'convert_to_sales_order') {
        $qry = "SELECT * FROM sales_management WHERE id=" . $id;
        $row_edit = $ai_db->aiGetQueryObj($qry);

        $qry = "SELECT 
                    pp.bag_qty_inner as bag_value, 
                    pp.box_qty_outer as box_value, 
                    qp.* FROM sales_management_items qp LEFT JOIN product_pricing pp ON pp.id = qp.product_price_id WHERE qp.is_deleted='No' AND qp.sales_management_id = " . $id;
        $rowProducts = $ai_db->aiGetQueryObj($qry);
    }

    if ($_GET['mode'] == 'create-invoice') {

        $qry = "SELECT * FROM sales_dispatch WHERE id=" . $id;
        $row_edit = $ai_db->aiGetQueryObj($qry);

        // $rowProducts = [];


        // $NewinvoiceId = explode(',', $_GET['id']);
        // foreach ($NewinvoiceId as $invoiceId) {
        //     $invoiceId = intval($invoiceId);

        //     $qry = "SELECT 
        //         pp.bag_qty_inner as bag_value, 
        //         pp.box_qty_outer as box_value, 
        //         qp.* 
        //     FROM sales_dispatch_products qp 
        //     LEFT JOIN product_pricing pp 
        //     ON pp.id = qp.product_price_id 
        //     WHERE qp.sales_dispatch_id = $invoiceId";

        //     $rowProducts[$invoiceId] = $ai_db->aiGetQueryObj($qry);
        // }

        $rowProducts = [];

        $NewinvoiceId = explode(',', $_GET['id']);

        foreach ($NewinvoiceId as $invoiceId) {
            $invoiceId = intval($invoiceId);

            $qry = "SELECT 
                pp.bag_qty_inner as bag_value, 
                pp.box_qty_outer as box_value, 
                qp.* 
            FROM sales_dispatch_products qp 
            LEFT JOIN product_pricing pp 
            ON pp.id = qp.product_price_id 
            WHERE qp.sales_dispatch_id = $invoiceId AND qp.is_deleted='No'";

            $NewRowProducts = $ai_db->aiGetQueryObj($qry);

            // Convert each object to array and store directly in the flat array
            foreach ($NewRowProducts as $product) {
                $rowProducts[] = (array) $product; // Converts stdClass to associative array
            }
        }
    }

    if ($_GET['mode'] == "convert-to-Quotation") {
        $qryLead = "SELECT * FROM inquiry WHERE id = '$lead_id'";
        $row_edit = $ai_db->aiGetQueryObj($qryLead);
    }

    if ($_GET['mode'] == 'delete' && $id != '') {
        $qry = "SELECT * FROM sales_management WHERE id=" . $id;
        $row_edit = $ai_db->aiGetQueryObj($qry);

        $quotation_id = $row_edit[0]->quotation_id;
        $sales_order_id = $row_edit[0]->sales_order_id;

        $editqry3 = "UPDATE sales_management SET
                status='2'
            WHERE id=" . $quotation_id;
        $editresult =  $ai_db->aiQuery($editqry3);

        if ($editresult == true) {
            $editqry2 = "UPDATE sales_management SET
            is_deleted='Yes'
            WHERE id=" . $id;
            $ai_db->aiQuery($editqry2);
        }
        $ai_core->aiGoPage($pageUrl . "?msg=3");
    }
} else {
    if ($type == 'Quotation') {
        $status_display_order = 2;
    } else if ($type == 'Order') {
        $status_display_order = 3;
    } else if ($type == 'Purchase Order') {
        $status_display_order = 3;
    } else if ($type == 'Invoice') {
        $status_display_order = 2;
    }
    $selectedStatus = $_POST['status_id'] ?? '';
    $selectedDate = $_POST["selected_date"];
    $selectedTeamPersonId = $_POST['team_person_id'];

    if (isset($_SESSION['aid'])) {
        $logged_team_person_id = $_SESSION['aid'];
        $parent_type = $ai_core->aiGetValue("team_person", "parent_type", "id",  $logged_team_person_id);

        if ($parent_type == 0) {
            $created_by_id = "";
        } else {
            $created_by_id = "and created_by_id = '" . $logged_team_person_id . "'";
        }
    }

    // Base query
    // Check if any filter is applied
    $isFilterApplied = !empty($_REQUEST['filter'])
        || !empty($_POST['team_person_id'])
        || !empty($_POST['status_id'])
        || !empty($_POST['selected_date']);

    $qry = "SELECT sm.status_display_order, sm.status_name, q.*, 
(SELECT sm_next.status_name FROM status_master sm_next 
    WHERE sm_next.status_display_order > sm.status_display_order 
    AND sm_next.sales_module_type = sm.sales_module_type 
    AND sm_next.status_display_order <= " . $status_display_order . " 
    AND sm_next.is_deleted = 'No'
    ORDER BY sm_next.status_display_order ASC LIMIT 1) AS next_status_name,
(SELECT sm_next.id FROM status_master sm_next 
    WHERE sm_next.status_display_order > sm.status_display_order 
    AND sm_next.sales_module_type = sm.sales_module_type 
    AND sm_next.status_display_order <= " . $status_display_order . " 
    AND sm_next.is_deleted = 'No'
    ORDER BY sm_next.status_display_order ASC LIMIT 1) AS next_status_id
FROM sales_management q 
LEFT JOIN status_master sm ON sm.id = q.status 
WHERE q.is_deleted = 'No' AND q.sales_management_type = '" . $type . "'" . $created_by_id;



    // Apply status filter
    if (!empty($selectedStatus)) {
        $qry .= " AND q.status = '" . $selectedStatus . "'";
    }
    if (!empty($selectedTeamPersonId)) {
        $qry .= " AND q.created_by_id = '" . $selectedTeamPersonId . "'";
    }

    // Apply date filter
    if (!empty($_POST["selected_date"])) {

        $dateParts = explode(' - ', $selectedDate);
        if (count($dateParts) == 2) {
            // Date range (start_date - end_date)
            $startDate = date('Y-m-d', strtotime($dateParts[0]));
            $endDate = date('Y-m-d', strtotime($dateParts[1]));
            $qry .= " AND DATE(q.sales_management_date) BETWEEN '" . $startDate . "' AND '" . $endDate . "'";
        } else {
            // Single date
            $qry .= " AND DATE(q.sales_management_date) = '" . date('Y-m-d', strtotime($selectedDate)) . "'";
        }
    }

    $qry .= " ORDER BY q.id DESC";
    $result = $ai_db->aiGetQueryObj($qry);
}
?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-image="img-1" data-sidebar-size="lg"
    data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light" data-theme-color="0">

<head>
    <meta charset="utf-8">
    <title>Ocean | <?php echo $page_nm; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content=" " name="description">
    <meta content="" name="author">
    <link rel="shortcut icon" href="image/ring.png">

    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link id="fontsLink"
        href="https://fonts.googleapis.com/css2?family=Carlito:ital,wght@0,400;0,700;1,400;1,700&amp;display=swap"
        rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- Daterangepicker CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">

    <?php include("include/css.php"); ?>

    <style>
        .table-scrollable {
            width: 100%;
            /* Full width */
            overflow-x: auto;
            /* Horizontal scrolling */
            white-space: nowrap;
            /* Prevent wrapping */
        }

        .input-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .select2-container {
            flex: 1;
        }

        .select2-selection {
            border-radius: 4px;
        }

        #addRowBtn {
            height: 38px;
        }

        input.form-control[name="product_name[]"][disabled] {
            min-width: 250px !important;
        }

        #productBody input:not([name="product_name[]"]) {
            min-width: 100px !important;
        }
    </style>
</head>

<body>
    <div id="layout-wrapper">
        <div class="app-menu navbar-menu">
            <div class="navbar-brand-box">
                <?php include("include/logo.php"); ?>
                <button type="button" class="btn btn-sm p-0 fs-3xl header-item float-end btn-vertical-sm-hover"
                    id="vertical-hover">
                    <i class="ri-record-circle-line"></i>
                </button>
                <div class="vertical-menu-btn-wrapper header-item vertical-icon">
                    <button type="button"
                        class="btn btn-sm px-0 fs-xl vertical-menu-btn topnav-hamburger shadow hamburger-icon"
                        id="topnav-hamburger-icon">
                        <i class="bx bx-chevrons-right"></i>
                        <i class="bx bx-chevrons-left"></i>
                    </button>
                </div>
            </div>

            <?php include("include/sidebar.php"); ?>
        </div>
    </div>

    <div class="vertical-overlay"></div>

    <div class="topbar-wrapper shadow">
        <div class="topbar-wrapper shadow">
            <header id="page-topbar">
                <div class="layout-width">
                    <div class="navbar-header">
                        <div class="d-flex">
                            <div class="navbar-brand-box horizontal-logo">
                                <?php include("include/logo.php"); ?>
                            </div>
                            <div class="header-item flex-shrink-0 me-3 vertical-btn-wrapper">
                                <button type="button"
                                    class="btn btn-sm px-0 fs-xl vertical-menu-btn topnav-hamburger border hamburger-icon"
                                    id="topnav-hamburger-icon">
                                    <i class='bx bx-chevrons-right arrow-right'></i>
                                    <i class='bx bx-chevrons-left arrow-left'></i>
                                </button>
                            </div>
                            <h4 class="mb-sm-0 header-item page-title lh-base"><?php echo $page_nm; ?></h4>
                        </div>
                        <?php include("include/header.php"); ?>
                    </div>
                </div>
            </header>
        </div>
    </div>
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0)">Sales Management</a></li>
                                    <li class="breadcrumb-item"><a href="sales_management.php?type=<?php echo $type; ?>"><?= $type ?></a></li>
                                    <?php
                                    if ($_GET['mode'] == 'add') {
                                    ?>
                                        <li class="breadcrumb-item active">Add <?php echo $page_nm; ?></li>
                                    <?php } ?>
                                    <?php
                                    if ($_GET['mode'] == 'edit') {
                                    ?>
                                        <li class="breadcrumb-item active">Edit <?php echo $page_nm; ?></li>
                                    <?php } ?>
                                    <?php
                                    if ($_GET['mode'] == 'view') {
                                    ?>
                                        <li class="breadcrumb-item active"><?php echo $page_nm; ?></li>
                                    <?php } ?>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <?php if ($_REQUEST['mode'] != '') { ?>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body form-steps">
                                    <form id="validationForm" class="validation-wizard row g-3 needs-validation" novalidate method="POST" enctype="multipart/form-data">
                                        <input type="hidden" name="mode" id="mode" value="<?php echo $_REQUEST['mode']; ?>" />
                                        <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>" />
                                        <input type="hidden" name="type" id="type" value="<?php echo $type; ?>" />
                                        <input type="hidden" name="flag" id="flag" value="<?php echo $_REQUEST['flag']; ?>" />

                                        <div class="step-arrow-nav mb-4">
                                            <ul class="nav nav-pills custom-nav nav-justified" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active" id="steparrow-customer-info-tab"
                                                        data-bs-toggle="pill" data-bs-target="#steparrow-customer-info"
                                                        type="button" role="tab" aria-controls="steparrow-customer-info"
                                                        aria-selected="true">Customer Details</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="steparrow-order-info-tab"
                                                        data-bs-toggle="pill" data-bs-target="#steparrow-order-info"
                                                        type="button" role="tab" aria-controls="steparrow-order-info"
                                                        aria-selected="false"><?= $type ?> Details</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="steparrow-Quot-item-info-tab"
                                                        data-bs-toggle="pill" data-bs-target="#steparrow-Quot-item-info"
                                                        type="button" role="tab" aria-controls="steparrow-Quot-item-info"
                                                        aria-selected="false">Item Details</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="steparrow-remark-info-tab"
                                                        data-bs-toggle="pill" data-bs-target="#steparrow-remark-info"
                                                        type="button" role="tab" aria-controls="steparrow-remark-info"
                                                        aria-selected="false">Remarks</button>
                                                </li>
                                            </ul>
                                        </div>

                                        <div class="tab-content">
                                            <div class="tab-pane fade show active" id="steparrow-customer-info" role="tabpanel" aria-labelledby="steparrow-customer-info-tab">
                                                <div class="card-body">
                                                    <div class="row g-3 needs-validation">
                                                        <div class="col-md-3">
                                                            <label class="form-label">Company <span style="color: red;">*</span></label>
                                                            <?php
                                                            $qrys = "SELECT * FROM company ORDER BY id ASC";
                                                            $rows = $ai_db->aiGetQueryObj($qrys);
                                                            $singleCompany = (count($rows) === 1) ? $rows[0] : null;
                                                            $selectedCompanyID = isset($row_edit[0]->company_id) ? $row_edit[0]->company_id : '';
                                                            $isDisabled = ($_REQUEST['mode'] == "view" || $singleCompany) ? 'disabled' : '';
                                                            ?>
                                                            <select class="form-select" id="company_id" name="company_id" required <?= $isDisabled; ?>>
                                                                <option value="">Select Company</option>
                                                                <?php foreach ($rows as $mcrow) {
                                                                    $selected = ($selectedCompanyID == $mcrow->id || ($singleCompany && $singleCompany->id == $mcrow->id)) ? 'selected' : '';
                                                                ?>
                                                                    <option value="<?= $mcrow->id; ?>" <?= $selected; ?>><?= $mcrow->company_name; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                            <div class="invalid-feedback">Please select a Company</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="customer_id" class="form-label">Select <?php if ($type == 'Purchase Order') echo 'Vendor';
                                                                                                                else echo 'Customer'; ?> <span style="color: red;">*</span></label>
                                                            <select onchange="customer_change()" class="form-select" id="customer_id" name="customer_id" required <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                                <option value="0" selected disabled>Select <?php if ($type == 'Purchase Order') echo 'Vendor';
                                                                                                            else echo 'Customer'; ?></option>
                                                                <?php
                                                                $sqlCustomer = "SELECT * FROM customer WHERE company_id = '$selectedCompanyID' AND flag = 'Customer' AND status = '1' AND is_deleted = 'No' ORDER BY id DESC";
                                                                $rowsCustomer = $ai_db->aiGetQueryObj($sqlCustomer);
                                                                $selectedCustomerID = isset($row_edit[0]->customer_id) ? $row_edit[0]->customer_id : $row_edit[0]->customer_name_id;

                                                                foreach ($rowsCustomer as $crow) {
                                                                    $selected = ($selectedCustomerID == $crow->id) ? 'selected' : '';
                                                                ?>
                                                                    <option value="<?= $crow->id; ?>" <?= $selected; ?>><?= $crow->customer_name; ?></option>
                                                                <?php }
                                                                ?>
                                                            </select>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="term_condition_id" class="form-label">Select T&C </label>
                                                            <select class="form-select" id="term_condition_id" name="term_condition_id" required <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                                <option value="">Select Terms and Condition</option>
                                                            </select>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <input type="hidden" id="price_list_id" name="price_list_id" value="<?= isset($row_edit[0]->price_list_id) ? $row_edit[0]->price_list_id : ''; ?>" />
                                                            <label for="price_list_name" class="form-label">Price List</label>
                                                            <input disabled type="text" class="form-control" id="price_list_name" name="price_list_name" placeholder="Enter Price List Name"
                                                                value="<?= isset($row_edit[0]->price_list_name) ? $row_edit[0]->price_list_name : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="person_name" class="form-label">Company Name (Person Name) <span style="color: red;">*</span></label>
                                                            <input disabled type="text" class="form-control" id="person_name" name="person_name" placeholder="Enter company name"
                                                                value="<?= isset($row_edit[0]->person_name) ? $row_edit[0]->person_name : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="phone" class="form-label">Phone</label>
                                                            <input disabled type="number" class="form-control" id="phone" name="phone" placeholder="Enter Phone Number"
                                                                value="<?= isset($row_edit[0]->phone) ? $row_edit[0]->phone : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                        </div>

                                                        <input type="hidden" id="state_id" name="state_id">
                                                        <div class="col-md-3">
                                                            <label for="state" class="form-label">State</label>
                                                            <input disabled type="text" class="form-control" id="state" name="state" placeholder="Enter State"
                                                                value="<?= isset($row_edit[0]->state) ? $row_edit[0]->state : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="gst_no" class="form-label">GST No</label>
                                                            <input type="text" class="form-control" id="gst_no" name="gst_no" placeholder="Enter GST NO"
                                                                value="<?= isset($row_edit[0]->gst_no) ? $row_edit[0]->gst_no : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                        </div>
                                                    </div>

                                                    <div class="row g-3 needs-validation mt-2">
                                                        <div class="col-md-4">
                                                            <label for="address" class="form-label">Address</label>
                                                            <textarea disabled class="form-control" id="address" name="address" placeholder="Enter address" rows="5" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>><?= isset($row_edit[0]->address) ? $row_edit[0]->address : ''; ?></textarea>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label for="shipping_address" class="form-label">Shipping Address</label>
                                                            <textarea class="form-control" id="shipping_address" name="shipping_address" placeholder="Enter address" rows="5" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>><?= isset($row_edit[0]->shipping_address) ? $row_edit[0]->shipping_address : ''; ?></textarea>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label for="billing_address" class="form-label">Billing Address</label>
                                                            <textarea class="form-control" id="billing_address" name="billing_address" placeholder="Enter address" rows="5" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>><?= isset($row_edit[0]->billing_address) ? $row_edit[0]->billing_address : ''; ?></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-start gap-3 mt-4">
                                                    <button type="button"
                                                        class="btn btn-success btn-label right ms-auto nexttab1 nexttab2"
                                                        data-nexttab="steparrow-order-info-tab"><i class="ri-arrow-right-line label-icon align-middle fs-lg ms-2"></i>Go to <?= $type ?> Details
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="steparrow-order-info" role="tabpanel"
                                                aria-labelledby="steparrow-order-info-tab">
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <div class="card-body">
                                                            <div class="row g-3 needs-validation">
                                                                <div class="col-md-3">
                                                                    <label for="sales_management_date" class="form-label"><?= $type ?> Date <span style="color: red"> * </span></label>
                                                                    <input type="date" class="form-control" id="sales_management_date"
                                                                        name="sales_management_date" placeholder="Enter <?= $type ?> Date"
                                                                        value="<?php echo isset($row[0]->sales_management_date) ? $row[0]->sales_management_date : date('Y-m-d'); ?>"
                                                                        <?php if ($_REQUEST['mode'] == "view") { ?> disabled
                                                                        <?php } ?>>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <?php
                                                                    $sql = "SELECT count(*) as total FROM sales_management where sales_management_type = '" . $type . "' ORDER BY id DESC LIMIT 1";
                                                                    $resultManagement = $ai_db->aiGetQuery($sql);

                                                                    if (count($resultManagement) > 0) {
                                                                        $lastManagementNo = $resultManagement[0]['total'];
                                                                        $nextNumber = intval($lastManagementNo) + 1;
                                                                    } else {
                                                                        $nextNumber = 1;
                                                                    }

                                                                    if ($type == 'Quotation') {
                                                                        $quotationNo = "QUO-" . date("Ymd") . "-" . str_pad($nextNumber, 3, "0", STR_PAD_LEFT);
                                                                    } else if ($type == 'Purchase Order') {
                                                                        $quotationNo = "PO-" . date("Ymd") . "-" . str_pad($nextNumber, 3, "0", STR_PAD_LEFT);
                                                                    } else if ($type == 'Invoice') {
                                                                        // $quotationNo = "IN-" . date("Ymd") . "-" . str_pad($nextNumber, 3, "0", STR_PAD_LEFT);
                                                                        $quotationNo = "IN-XXX-XXX";
                                                                    } else {
                                                                        $quotationNo = "ORD-" . date("Ymd") . "-" . str_pad($nextNumber, 3, "0", STR_PAD_LEFT);
                                                                    }
                                                                    ?>

                                                                    <label for="sales_management_no" class="form-label"><?= $type ?> No. <span style="color: red"> * </span></label>
                                                                    <input type="text" class="form-control" id="sales_management_no" disabled
                                                                        name="sales_management_no" placeholder="Enter <?= $type ?> Number"
                                                                        value="<?php echo isset($row_edit[0]->sales_management_no) && $_GET['mode'] != 'convert_to_sales_order' && $_GET['mode'] != 'dispatch-to-invoice' ? $row_edit[0]->sales_management_no : $quotationNo; ?>"
                                                                        <?php if ($_REQUEST['mode'] == "view") { ?> disabled
                                                                        <?php } ?>>
                                                                </div>

                                                                <div class="col-md-3">
                                                                    <label for="transport_by" class="form-label">Transport By</label>
                                                                    <select class="form-select" id="transport_by"
                                                                        name="transport_by" data-parsley-required="true"
                                                                        <?php if ($_REQUEST['mode'] == "view") { ?> disabled
                                                                        <?php } ?>>
                                                                    </select>
                                                                </div>

                                                                <div class="col-md-3">
                                                                    <label for="transport_detail" class="form-label">Transport Details</label>
                                                                    <select class="form-select" id="transport_detail"
                                                                        name="transport_detail" data-parsley-required="true"
                                                                        <?php if ($_REQUEST['mode'] == "view") { ?> disabled
                                                                        <?php } ?>>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <label for="expected_dispatch_date"
                                                                        class="form-label">Expected Dispatch Date</label>
                                                                    <input type="date" class="form-control"
                                                                        id="expected_dispatch_date" name="expected_dispatch_date"
                                                                        value="<?php echo isset($row_edit[0]->expected_dispatch_date) ? $row_edit[0]->expected_dispatch_date : date('Y-m-d'); ?>"
                                                                        <?php if ($_REQUEST['mode'] == "view") { ?> disabled
                                                                        <?php } ?>>
                                                                </div>
                                                            </div>

                                                            <div class="d-flex align-items-start gap-3 mt-4">
                                                                <button type="button" class="btn btn-light btn-label previestab"
                                                                    data-previous="steparrow-customer-info-tab">
                                                                    <i class="ri-arrow-left-line label-icon align-middle fs-lg me-2"></i>
                                                                    Back to Customer Detail</button>
                                                                <button type="button"
                                                                    class="btn btn-success btn-label right ms-auto nexttab3 nexttab4"
                                                                    data-nexttab="steparrow-Quot-item-info-tab">
                                                                    <i class="ri-arrow-right-line label-icon align-middle fs-lg ms-2"></i>Go to Item Details</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="steparrow-Quot-item-info" role="tabpanel"
                                                aria-labelledby="steparrow-Quot-item-info">
                                                <div class="col-md-3">
                                                    <?php
                                                    $sqlProduct = "SELECT pp.id as product_price_id, concat(pp.product_code,' - ',p.product_name,' - ',pv.variant_name) as final_name, p.* FROM product p LEFT JOIN product_pricing pp ON pp.product_id = p.id LEFT JOIN product_variant pv ON pv.id = pp.variant_id WHERE p.status = 'Active';";
                                                    $resultProduct = $ai_db->aiGetQueryObj($sqlProduct);
                                                    ?>
                                                    <label for="product_id" class="form-label">Select Product</label>
                                                    <div class="input-group">
                                                        <select class="form-control " name="product_id" id="product_id" <?php if ($_REQUEST['mode'] == "view") {
                                                                                                                            echo 'disabled';
                                                                                                                        } ?>>
                                                            <option value="">Select Product</option>
                                                            <?php foreach ($resultProduct as $product) { ?>
                                                                <option value="<?= $product->product_price_id; ?>" <?php if ($row[0]->select_item == $product->product_price_id) {
                                                                                                                        echo "selected";
                                                                                                                    } ?>><?= $product->final_name; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                        <button type="button" class="btn btn-success ms-2" id="addRowBtn" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                                                                echo 'disabled';
                                                                                                                            } ?>>Add Row</button>
                                                    </div>
                                                </div>
                                                <div class="table-responsive table-nowrap mt-4 ">
                                                    <table class="align-middle table table-bordered table-hover">
                                                        <thead class="thead-light">
                                                            <tr>
                                                                <th scope="col">Delete</th>
                                                                <th scope="col">Display Order</th>
                                                                <th scope="col">Product Name</th>
                                                                <th scope="col">Product Description</th>
                                                                <th scope="col">HSN Code</th>
                                                                <th scope="col">Box</th>
                                                                <th scope="col">Bag</th>
                                                                <th scope="col">Loose</th>
                                                                <th scope="col">Unit</th>
                                                                <th scope="col">Qty </th>
                                                                <th scope="col">Price (in INR)</th>
                                                                <th scope="col">Dis (Flat)</th>
                                                                <th scope="col">Dis (%)</th>
                                                                <th scope="col">Rate (in INR)</th>
                                                                <th scope="col">Amount</th>
                                                                <th scope="col">Taxable Amount</th>
                                                                <th scope="col">GST(%)</th>
                                                                <th scope="col">GST Amount</th>
                                                                <th scope="col">Sub Total</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="productBody">
                                                            <?php
                                                            // echo "<pre>";
                                                            // print_r($rowProducts);
                                                            foreach ($rowProducts as $product) {
                                                            ?>
                                                                <tr>
                                                                    <input type="hidden" class="form-control" name="item_id[]" value="<?php echo $product->id; ?>">
                                                                    <input type="hidden" class="form-control" name="product_id[]" value="<?php echo $product->product_id; ?>">
                                                                    <input type="hidden" class="form-control" name="product_price_id[]" value="<?php echo $product->product_price_id; ?>">
                                                                    <input type="hidden" class="form-control box_value" name="box_value[]" value="<?php echo $product->box_value; ?>">
                                                                    <input type="hidden" class="form-control bag_value" name="bag_value[]" value="<?php echo $product->bag_value; ?>">

                                                                    <?php
                                                                    $final_name = $product->product_code . ' - ' . $product->product_name . ' - ' . $product->varient_name;
                                                                    ?>
                                                                    <td class="text-center"><button <?php if ($_REQUEST['mode'] == 'view') {
                                                                                                        echo 'disabled';
                                                                                                    } ?> type="button" class="btn btn-danger btn-sm deleteRow">X</button></td>
                                                                    <td><input type="number" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                                    echo 'disabled';
                                                                                                } ?> class="form-control" name="display_order[]" value="<?php echo ($_GET['mode'] == "create-invoice") ? $product['display_order'] : $product->display_order; ?>"></td>
                                                                    <td><input type="text" disabled class="form-control" name="product_name[]" value="<?php
                                                                                                                                                        echo htmlspecialchars(
                                                                                                                                                            ($_GET['mode'] == "create-invoice")
                                                                                                                                                                ? $product['product_name']
                                                                                                                                                                : $product->product_name ?? '',
                                                                                                                                                            ENT_QUOTES,
                                                                                                                                                            'UTF-8'
                                                                                                                                                        ); ?>"></td>
                                                                    <td><input type="text" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                                echo 'disabled';
                                                                                            } ?> class="form-control" name="product_description[]" value="<?php echo strip_tags(($_GET['mode'] == "create-invoice") ? $product['new_product_description'] : $product->product_description); ?>"></td>
                                                                    <td><input type="text" disabled class="form-control" name="hsn_code[]" value="<?php echo ($_GET['mode'] == "create-invoice") ? $product['hsn_code'] : $product->hsn_code; ?>"></td>
                                                                    <td><input type="text" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                                echo 'disabled';
                                                                                            } ?> class="form-control box" name="box[]" onchange="changeQty(this, 1)" value="<?php echo ($_GET['mode'] == "create-invoice") ? $product['box'] : $product->box; ?>"></td>
                                                                    <td><input type="text" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                                echo 'disabled';
                                                                                            } ?> class="form-control bag" name="bag[]" onchange="changeQty(this, 2)" value="<?php echo ($_GET['mode'] == "create-invoice") ? $product['bag'] : $product->bag; ?>"></td>
                                                                    <td><input type="text" class="form-control loose" name="loose[]" value="<?php echo ($_GET['mode'] == "create-invoice") ? $product['loose'] : $product->loose; ?>" disabled></td>
                                                                    <td><input type="text" class="form-control" name="unit[]" value="<?php echo ($_GET['mode'] == "create-invoice") ? $product['unit'] : $product->unit; ?>" disabled></td>
                                                                    <td><input type="number" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                                    echo 'disabled';
                                                                                                } ?> class="form-control qty" onchange="updateBoxAndBagFromQty(this)" name="qty[]" value="<?php if ($_GET['mode'] == 'create-invoice' && $_GET['type'] == 'Invoice') {
                                                                                                                                                                                                echo $product['dispach_qty'];
                                                                                                                                                                                            } else {
                                                                                                                                                                                                echo $product->quantity;
                                                                                                                                                                                            } ?>"></td>
                                                                    <td><input type="number" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                                    echo 'disabled';
                                                                                                } ?> class="form-control price" onchange="recalculateRow(this)" name="price[]" value="<?php echo ($_GET['mode'] == "create-invoice") ? $product['price_in_amount'] : $product->price_in_amount; ?>"></td>
                                                                    <td><input type="number" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                                    echo 'disabled';
                                                                                                } ?> class="form-control discount_flat" onchange="recalculateRow(this,1)" name="discount_flat[]" value="<?php echo ($_GET['mode'] == "create-invoice") ? $product['discount_flat'] : $product->discount_flat; ?>"></td>
                                                                    <td><input type="number" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                                    echo 'disabled';
                                                                                                } ?> class="form-control discount_percentage" onchange="recalculateRow(this,2)" name="discount_percentage[]" value="<?php echo ($_GET['mode'] == "create-invoice") ? $product['discount_percentage'] : $product->discount_percentage; ?>"></td>
                                                                    <td><input type="number" class="form-control rate_in_amount" name="rate_in_amount[]" value="<?php echo ($_GET['mode'] == "create-invoice") ? $product['rate_in_amount'] : $product->rate_in_amount; ?>" disabled></td>
                                                                    <td><input type="number" class="form-control amount" name="amount[]" value="<?php echo ($_GET['mode'] == "create-invoice") ? $product['amount'] : $product->amount; ?>" disabled></td>
                                                                    <td><input type="number" class="form-control taxable_amount" name="taxable_amount[]" value="<?php echo ($_GET['mode'] == "create-invoice") ? $product['taxable_amount'] : $product->taxable_amount; ?>" disabled></td>
                                                                    <td><input type="number" disabled class="form-control gst_in_percentage" name="gst_in_percentage[]" value="<?php echo ($_GET['mode'] == "create-invoice") ? $product['gst_in_percentage'] : $product->gst_in_percentage; ?>" disabled></td>
                                                                    <td><input type="number" class="form-control gst_amount" name="gst_amount[]" value="<?php echo ($_GET['mode'] == "create-invoice") ? $product['gst_amount'] : $product->gst_amount; ?>" disabled></td>
                                                                    <td><input type="number" class="form-control subtotal" name="subtotal[]" value="<?php echo ($_GET['mode'] == "create-invoice") ? $product['sub_total'] : $product->sub_total; ?>" disabled></td>
                                                                </tr>
                                                            <?php
                                                            }
                                                            ?>
                                                        </tbody>
                                                        <tr>
                                                            <td class="text-center"></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td><input type="number" class="form-control" disabled id="master_quantity" name="master_quantity" value="<?php echo $row_edit[0]->master_quantity; ?>"></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td><input type="number" class="form-control" disabled name="master_amount" id="master_amount" value="<?php echo $row_edit[0]->master_amount; ?>"></td>
                                                            <td><input type="number" class="form-control" disabled name="master_taxable_amount" id="master_taxable_amount" value="<?php echo $row_edit[0]->master_taxable_amount; ?>"></td>
                                                            <td></td>
                                                            <td><input type="number" class="form-control" disabled name="master_gst_amount" id="master_gst_amount" value="<?php echo $row_edit[0]->master_gst_amount; ?>"></td>
                                                            <td><input type="number" class="form-control" disabled name="master_sub_total" id="master_sub_total" value="<?php echo $row_edit[0]->master_sub_total; ?>"></td>
                                                        </tr>
                                                    </table>
                                                    <!--end table-->
                                                </div>

                                                <table class="table mt-3">
                                                    <tbody>
                                                        <tr>
                                                            <td>Cash Discount (%)</td>
                                                            <td><input type="text" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                        echo 'disabled';
                                                                                    } ?> onchange="recalculateRow(this)" id="cash_discount_percentage" value="<?php echo isset($row_edit[0]->cash_discount_percentage) && $row_edit[0]->cash_discount_percentage != 0 ? $row_edit[0]->cash_discount_percentage : ''; ?>" id="cash_discount_percentage" name="cash_discount_percentage" class="form-control form-control-sm" oninput="checkMax(this)"></td>
                                                            <td><input type="text" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                        echo 'disabled';
                                                                                    } ?> onchange="recalculateRow(this)" value="<?php echo isset($row_edit[0]->cash_discount_amount) ? $row_edit[0]->cash_discount_amount : ''; ?>" id="cash_discount_amount" name="cash_discount_amount" class="form-control form-control-sm"></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Additional Discount (%)</td>
                                                            <td><input type="text" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                        echo 'disabled';
                                                                                    } ?> onchange="recalculateRow(this)" id="additional_discount_percentage" value="<?php echo isset($row_edit[0]->additional_discount_percentage) && $row_edit[0]->additional_discount_percentage != 0 ? $row_edit[0]->additional_discount_percentage : ''; ?>" id="additional_discount_percentage" name="additional_discount_percentage" class="form-control form-control-sm" oninput="checkMax(this)"></td>
                                                            <td><input type="text" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                        echo 'disabled';
                                                                                    } ?> onchange="recalculateRow(this)" value="<?php echo isset($row_edit[0]->additional_discount_amount) ? $row_edit[0]->additional_discount_amount : ''; ?>" id="additional_discount_amount" name="additional_discount_amount" class="form-control form-control-sm"></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Packing & Forwarding Charge</td>
                                                            <td><input type="text" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                        echo 'disabled';
                                                                                    } ?> onchange="recalculateRow(this)" value="<?php echo isset($row_edit[0]->packing_forwarding_charge) ? $row_edit[0]->packing_forwarding_charge : ''; ?>" id="packing_forwarding_charge" name="packing_forwarding_charge" class="form-control form-control-sm"></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Transport</td>
                                                            <td><input type="text" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                        echo 'disabled';
                                                                                    } ?> onchange="recalculateRow(this)" value="<?php echo isset($row_edit[0]->transport) ? $row_edit[0]->transport : ''; ?>" id="transport" name="transport" class="form-control form-control-sm"></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Total Taxable</td>
                                                            <td><input type="text" disabled value="<?php echo isset($row_edit[0]->total_taxable) ? $row_edit[0]->total_taxable : '0.0000'; ?>" id="total_taxable" name="total_taxable" class="form-control form-control-sm" value="0.0000" readonly>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>GST On Off Switch</td>
                                                            <td><input type="checkbox" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                            echo 'disabled';
                                                                                        } ?> id="gst_on_off_switch" name="gst_on_off_switch" <?php if ($row_edit[0]->is_gst_applicable == 'Yes') { ?> checked <?php } else { ?> checked <?php } ?>></td>
                                                        </tr>
                                                        <tr>
                                                            <td>GST Amount</td>
                                                            <td><input type="text" disabled value="<?php echo isset($row_edit[0]->gst_amount) ? $row_edit[0]->gst_amount : '0.0000'; ?>" id="gst_amount" name="gst_amount" class="form-control form-control-sm" value="0.0000" readonly>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>TCS On Off Switch</td>
                                                            <td>
                                                                <input type="checkbox" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                            echo 'disabled';
                                                                                        } ?> id="is_tcs_applicable" name="is_tcs_applicable" <?php if ($row_edit[0]->is_tcs_applicable == 'Yes') { ?> checked <?php } ?>>
                                                                <input type="text" disabled value="<?php echo isset($row_edit[0]->tcs_amount) ? $row_edit[0]->tcs_amount : '0.0000'; ?>" id="tcs_amount" name="tcs_amount" class="form-control form-control-sm" value="0.0000" readonly>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Round Off</td>
                                                            <td><input type="text" disabled value="<?php echo isset($row_edit[0]->round_off) ? $row_edit[0]->round_off : '0.0000'; ?>" id="round_off" name="round_off" class="form-control form-control-sm" value="0.0000" readonly>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Grand Total</td>
                                                            <td><input type="text" disabled value="<?php echo isset($row_edit[0]->grand_total) ? $row_edit[0]->grand_total : '0.0000'; ?>" id="grand_total" name="grand_total" class="form-control form-control-sm" value="0.0000" readonly>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <div class="d-flex align-items-start gap-3 mt-4">
                                                    <button type="button" class="btn btn-light btn-label previestab"
                                                        data-previous="steparrow-order-info-tab"><i
                                                            class="ri-arrow-left-line label-icon align-middle fs-lg me-2"></i> Back to Quotation Detail</button>
                                                    <button type="button" class="btn btn-success btn-label right ms-auto nexttab5 nexttab6"
                                                        data-nexttab="steparrow-remark-info-tab"><i
                                                            class="ri-arrow-right-line label-icon align-middle fs-lg ms-2"></i>Go to Remark Details</button>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="steparrow-remark-info" role="tabpanel"
                                                aria-labelledby="steparrow-remark-info">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <label for="term_and_condition" class="form-label">Term and Condition</label>
                                                        <textarea name="term_and_condition" id="term_and_condition"><?php echo isset($row_edit[0]->term_and_condition) ? $row_edit[0]->term_and_condition : ''; ?></textarea>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <?php
                                                        $regards = $_SESSION['login_name'] . (!empty($_SESSION['login_mobile']) ? ' - ' . $_SESSION['login_mobile'] : '');
                                                        ?>
                                                        <label for="regards" class="form-label">Regards</label>
                                                        <textarea name="regards" id="regards"
                                                            <?php if ($_REQUEST['mode'] == 'view') {
                                                                echo 'disabled';
                                                            } ?>>
                                                            <?php
                                                            if (!empty($row_edit[0]->regards)) {
                                                                echo $row_edit[0]->regards;
                                                            } elseif (isset($_SESSION['login_type'])) {
                                                                $user_name = $_SESSION['login_name'];
                                                                $user_phone = $_SESSION['mobile_no'];

                                                                echo nl2br(htmlspecialchars($user_name . "\n"  . $user_phone));
                                                            }
                                                            ?></textarea>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <label for="notes" class="form-label">Note</label>
                                                        <textarea name="notes" id="notes"
                                                            <?php if ($_REQUEST['mode'] == 'view') {
                                                                echo 'disabled';
                                                            } ?>><?php echo isset($row_edit[0]->notes) ? $row_edit[0]->notes : ''; ?></textarea>
                                                    </div>

                                                    <div class="d-flex align-items-start gap-3 mt-4">
                                                        <button type="button" class="btn btn-light btn-label previestab"
                                                            data-previous="steparrow-Quot-item-info-tab"><i
                                                                class="ri-arrow-left-line label-icon align-middle fs-lg me-2"></i> Back to Item Detail</button>
                                                        <button type="button" class="btn btn-success btn-label right ms-auto" <?php if ($_REQUEST['mode'] == "view") { ?>disabled
                                                            <?php } ?>
                                                            name="btn_submit" id="form_submit">
                                                            <i class="ri-arrow-right-line label-icon align-middle fs-lg ms-2"></i>Submit</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } else { ?>
                    <div class="card">
                        <?php
                        $type = $_GET['type'] ?? '';


                        $showQuotationFields = ($type === "Quotation");
                        $showOrderFields = ($type === "Order");
                        ?>

                        <div class="card-header d-flex align-items-center justify-content-between" style="padding: 10px 15px;">
                            <h6 class="card-title mb-0"> <?php echo $page_nm; ?> Filter </h6>
                            <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="<?php echo $isFilterApplied ? 'true' : 'false'; ?>" aria-controls="filterCollapse">
                                <i class="fa-solid fa-filter"></i>
                            </button>
                        </div>

                        <!-- Expand only if filters are applied -->
                        <div class="collapse <?php echo $isFilterApplied ? 'show' : ''; ?>" id="filterCollapse">
                            <div class="card-body">
                                <form method="POST" class="mb-3">
                                    <div class="row align-items-end g-2">

                                        <!-- Team Person -->
                                        <div class="col-md-3">
                                            <label for="team_person_id" class="form-label fw-bold">Select Team Person</label>
                                            <select name="team_person_id" id="team_person_id" class="form-select">
                                                <option value="">Select Team Person</option>
                                                <?php
                                                $selectedTeamPerson = $_POST["team_person_id"] ?? '';
                                                $teamPersonQuery = "SELECT id, team_person_type_name FROM team_person";
                                                $teamPersonResult = $ai_db->aiGetQueryObj($teamPersonQuery);
                                                foreach ($teamPersonResult as $person) {
                                                    $selected = ($selectedTeamPerson == $person->id) ? "selected" : "";
                                                    echo "<option value='{$person->id}' {$selected}>{$person->team_person_type_name}</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <!-- Status -->
                                        <div class="col-md-3">
                                            <label for="status_id" class="form-label fw-bold">Select Status</label>
                                            <select name="status_id" id="status_id" class="form-select">
                                                <option value="">Select Status</option>
                                                <?php


                                                $selectedStatus = $_POST["status_id"] ?? '';
                                                $statusQuery = "SELECT * FROM status_master";
                                                if ($_REQUEST['type'] == "Quotation") {
                                                    $statusQuery .= " WHERE sales_module_type='Quotation'";
                                                } else if ($_REQUEST['type'] == "Order") {
                                                    $statusQuery .= " WHERE sales_module_type='Sales Order'";
                                                }
                                                $statusResult = $ai_db->aiGetQueryObj($statusQuery);
                                                foreach ($statusResult as $status) {
                                                    $selected = ($selectedStatus == $status->id) ? "selected" : "";
                                                    echo "<option value='{$status->id}' {$selected}>{$status->status_name}</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <?php if ($showQuotationFields) : ?>
                                            <!-- Quotation Date -->
                                            <div class="col-md-3">
                                                <label for="selected_date" class="form-label fw-bold">Select Quotation Date</label>
                                                <input type="text" name="selected_date" id="selected_date" class="form-control"
                                                    value="<?php echo $_POST['selected_date'] ?? ''; ?>" placeholder="Select Quotation Date">
                                            </div>
                                        <?php endif; ?>

                                        <?php if ($showOrderFields) : ?>
                                            <!-- Order Date -->
                                            <div class="col-md-3">
                                                <label for="selected_date" class="form-label fw-bold">Select Order Date</label>
                                                <input type="text" name="selected_date" id="selected_date" class="form-control"
                                                    value="<?php echo $_POST['selected_date'] ?? ''; ?>" placeholder="Select Order Date">
                                            </div>
                                        <?php endif; ?>

                                        <!-- Buttons -->
                                        <div class="col-md-auto d-flex gap-2">
                                            <button type="submit" name="filter" class="btn btn-primary">
                                                <i class="fas fa-filter"></i> Filter
                                            </button>

                                            <a href="<?php echo SITE_URL . $pageUrl . '&filter=open'; ?>" class="btn btn-secondary">
                                                <i class="fa-solid fa-arrows-rotate"></i>
                                            </a>
                                        </div>

                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header d-flex align-items-center justify-content-between">
                                    <!-- <div class="mt-1 "> -->
                                    <h1 class="card-title mb-6 fw-bold" style="font-size: 25px;"><?php echo $type; ?> Details</h1>
                                    <?php if (@$_REQUEST['mode'] != 'add' && $_REQUEST['type'] != 'Invoice') { ?>
                                        <div class="d-flex justify-content-end">
                                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                <a id="delete_all" class="btn btn-danger m-1 d-none">
                                                    <i class="mdi mdi-trash-can"></i>
                                                </a>
                                            <?php } ?>
                                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag')) { ?>
                                                <a href="<?php echo $pageurl . '?mode=add&type=' . $type; ?>" class="btn btn-success m-1" title="Add New">
                                                    <i class="mdi mdi-account-plus"></i> Add New
                                                </a>
                                            <?php } ?>
                                        </div>
                                    <?php } ?>
                                    <!-- </div> -->
                                </div>

                                <div class="card-body table-scrollable">
                                    <table id="example"
                                        class="table table-bordered nowrap align-middle mdl-data-table w-100">
                                        <thead>
                                            <tr>
                                                <th scope="col" style="width: 17.4px;" class="sorting sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending">
                                                    <div class="form-check">
                                                        <input class="form-check-input fs-base" type="checkbox" id="select_all" value="">
                                                    </div>
                                                </th>
                                                <th>Sr no.</th>
                                                <th><?php echo $type; ?> No.</th>
                                                <th><?php echo $type; ?> Date</th>
                                                <th>Status</th>
                                                <th>Company Name</th>
                                                <th>Customer Name</th>
                                                <th>Team Person Name</th>
                                                <th>Total Amount</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $counter = 1;
                                            if (!empty($result)) {
                                                foreach ($result as $row) {
                                            ?>
                                                    <tr>
                                                        <td>
                                                            <input class="form-check-input fs-base checkbox" type="checkbox" name="checked_id[]" value="<?php echo $row->id; ?>">
                                                        </td>
                                                        <td><?php echo $counter++; ?></td>
                                                        <td>
                                                            <a href="quotaion_pdf.php" target="_blank" style="color: #000000;">
                                                                <?php echo $row->sales_management_no; ?>
                                                            </a>
                                                        </td>
                                                        <td><?php echo formatDate($row->sales_management_date); ?></td>
                                                        <td><?php echo $row->status_name; ?></td>
                                                        <td><?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?></td>
                                                        <td><?php echo $ai_core->aiGetValue("customer", "customer_name", "id", $row->customer_id); ?>
                                                            - <?php echo $row->person_name; ?>
                                                        </td>
                                                        <td><?php echo $row->regards; ?></td>
                                                        <td style="text-align: right;"><?php echo $row->grand_total; ?></td>
                                                        <td>
                                                            <div class="dropdown">
                                                                <button class="btn btn-subtle-secondary btn-sm dropdown-toggle" type="button"
                                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                                    <i class="ri-more-fill align-middle"></i>
                                                                </button>
                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) { ?>
                                                                        <li>
                                                                            <a href="<?php echo $pageurl . '?type=' . $type . '&mode=view&id=' . $row->id; ?>"
                                                                                class="dropdown-item text-warning">
                                                                                <i class="ri-eye-fill align-bottom me-2 text-warning"></i> View
                                                                            </a>
                                                                        </li>
                                                                    <?php } ?>
                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') && $row->status_name != "Order Created") { ?>
                                                                        <li>
                                                                            <a href="<?php echo $pageurl . '?type=' . $type . '&mode=edit&id=' . $row->id; ?>"
                                                                                class="dropdown-item text-info">
                                                                                <i class="ri-pencil-fill align-bottom me-2 text-info"></i> Edit
                                                                            </a>
                                                                        </li>
                                                                    <?php } ?>
                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                                        <li>
                                                                            <a onclick="deleteRecord(<?php echo $row->id; ?>)" href="javascript:void(0)"
                                                                                class="dropdown-item text-danger">
                                                                                <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i> Delete
                                                                            </a>
                                                                        </li>
                                                                    <?php } ?>
                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'print_flag')) { ?>
                                                                        <li>
                                                                            <a href="view_sales_management.php?type=<?php echo $type; ?>&mode=view&id=<?php echo $row->id; ?>"
                                                                                class="dropdown-item " style="color:rgb(1, 34, 255);" target="_blank">
                                                                                <i class="ri-file-pdf-fill align-bottom me-2" style="color:rgb(1, 34, 255);"></i>
                                                                                View Pdf
                                                                            </a>
                                                                        </li>
                                                                    <?php } ?>
                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
                                                                        <?php if (empty($row->sales_order_id) && $type == 'Quotation' && $row->status == '2') { ?>
                                                                            <li class="dropdown-divider"></li>
                                                                            <li>
                                                                                <a href="<?php echo $pageurl . '?type=Order&mode=convert_to_sales_order&id=' . $row->id; ?>"
                                                                                    class="dropdown-item text-info">
                                                                                    <i class="ri-refresh-line align-bottom me-2 text-info"></i> Convert to Sales Order
                                                                                </a>
                                                                            </li>
                                                                        <?php } else if ($type == 'Purchase Order' && ($row->status == '19' || $row->status == '21')) { ?>
                                                                            <li class="dropdown-divider"></li>
                                                                            <li>
                                                                                <a href="<?php echo $pageurl_purchase_order_to_inward . '?mode=po_to_inward&id=' . $row->id; ?>"
                                                                                    class="dropdown-item text-info">
                                                                                    <i class="ri-refresh-line align-bottom me-2 text-info"></i> Convert to Inward
                                                                                </a>
                                                                            </li>
                                                                        <?php } else if (!empty($row->next_status_name)) { ?>
                                                                            <li class="dropdown-divider"></li>
                                                                            <li>
                                                                                <a href="javascript:void(0)" class="dropdown-item text-info" onclick="changeStatus('<?= $row->id ?>', '<?= $row->next_status_id ?>')">
                                                                                    <i class="ri-refresh-line align-bottom me-2 text-info"></i> Change to <?= $row->next_status_name ?>
                                                                                </a>
                                                                            </li>
                                                                        <?php } else if (!empty($row->status)  && $type == 'Order' && ($row->status == '8' || $row->status == '10')) { ?>
                                                                            <li class="dropdown-divider"></li>
                                                                            <li>
                                                                                <a href="<?php echo $pageurl_dispatch_order . '?mode=convert-to-dispatch&id=' . $row->id; ?>" class="dropdown-item text-info">
                                                                                    <i class="ri-refresh-line align-bottom me-2 text-info"></i> Convert to Dispatch
                                                                                </a>
                                                                            </li>
                                                                        <?php }

                                                                        // else if ($row->status == '11') { 
                                                                        ?>
                                                                        <!-- <li class="dropdown-divider"></li>
                                                                            <li>
                                                                                <a href="sales_management.php?type=Invoice&mode=create-invoice&id=<?php // echo $row->id; 
                                                                                                                                                    ?>" class="dropdown-item text-info">
                                                                                    <i class="ri-refresh-line align-bottom me-2 text-info"></i> Create Invoice
                                                                                </a>
                                                                            </li> -->
                                                                        <?php // } 
                                                                        ?>
                                                                    <?php } ?>
                                                                </ul>
                                                            </div>
                                                        </td>
                                                    </tr>
                                            <?php }
                                            } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <?php include("include/footer.php"); ?>
    </div>

    <div class="rightbar-overlay"></div>
    <?php include("include/js.php"); ?>

    <script src="assets/js/pages/form-wizard.init.js"></script>
    <script src="assets/js/pages/invoice-create.init.js"></script>
    <script src="assets/js/custom.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize all select2 dropdowns
            $('select').select2({
                dropdownAutoWidth: true,
                allowClear: true,
                width: '100%'
            });

            // Auto-focus search box when dropdown opens
            $('select').on('select2:open', function() {
                let selectId = $(this).attr('id');
                setTimeout(() => {
                    let searchField = document.querySelector(`.select2-container--open input.select2-search__field`);
                    if (searchField) {
                        searchField.focus();
                    }
                }, 100); // Delay ensures dropdown is fully rendered
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#productBody tr .price').each(function() {
                recalculateRow(this);
            });
        });
    </script>


    <script>
        $(document).ready(function() {
            $('#transport_by').change();
            $('#delete_all').click(function() {
                var checkbox = $('.checkbox:checked');
                if (checkbox.length > 0) {
                    Swal.fire({
                        title: "Are you sure?",
                        text: "You won't be able to revert this!",
                        icon: "warning",
                        showCancelButton: true,
                        customClass: {
                            confirmButton: 'btn btn-primary w-xs me-2 mt-2',
                            cancelButton: 'btn btn-danger w-xs mt-2',
                        },
                        confirmButtonText: "Yes, delete it!",
                        buttonsStyling: false,
                        showCloseButton: true
                    }).then(function(result) {
                        if (result.isConfirmed) {
                            var checkbox_value = [];
                            $(checkbox).each(function() {
                                checkbox_value.push($(this).val());
                            });

                            $.ajax({
                                url: "ajax_all_delete.php",
                                method: "POST",
                                data: {
                                    action_quatation: 'sales_management_delete',
                                    checkbox_value: checkbox_value
                                },
                                success: function(response) {
                                    Swal.fire({
                                        title: "Deleted!",
                                        text: "Record Deleted Successfully!",
                                        icon: 'success',
                                        showCancelButton: false,
                                        customClass: {
                                            confirmButton: 'btn btn-success w-xs me-2 mt-2',
                                        },
                                        buttonsStyling: false,
                                        showCloseButton: false
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href = "<?php echo $pageUrl; ?>";
                                        }
                                    });
                                }
                            });
                        } else {
                            window.location.href = "<?php echo $pageUrl; ?>";
                        }
                    });
                } else {
                    Swal.fire({
                        title: "Please!",
                        text: "Select Atleast One Records!",
                        icon: 'warning',
                        showCancelButton: false,
                        customClass: {
                            confirmButton: 'btn btn-danger w-xs me-2 mt-2',
                        },
                        buttonsStyling: false,
                        showCloseButton: false
                    })
                }
            });
        });
    </script>

    <script>
        function checkMax(input) {
            if (input.value > 100) {
                input.value = '';
                toastr.error("Discount percentage cannot be more than 100!");
            }
        }

        function validateAndRecalculate(input, row) {
            validateFlatDiscount(input);
            recalculateRow(input, row);
        }

        function validateFlatDiscount(input) {
            var price = $(input).closest('tr').find('.price').val();
            var discount = parseFloat(input.value);

            if (discount > parseFloat(price)) {
                toastr.error("Discount (Flat) cannot be more than Price (in INR)!");
                input.value = '';
            }
        }

        document.getElementById("addRowBtn").addEventListener("click", function() {
            let tableBody = document.getElementById("productBody");
            let newRow = document.createElement("tr");
            let product_id = $('#product_id').val();

            if (product_id == '') {
                toastr.error("Please select product!");
                return;
            }
        });
    </script>

    <script>
        document.getElementById("addRowBtn").addEventListener("click", function() {
            let tableBody = document.getElementById("productBody");
            let newRow = document.createElement("tr");
            let product_id = $('#product_id').val();
            let customer_id = $('#customer_id').val();

            if (product_id == '') {
                toastr.error("Please select product!");
                return;
            }

            if (customer_id == '') {
                toastr.error("Please select customer!");
                return;
            }

            newRow.innerHTML = `
            <input type="hidden" class="form-control" name="item_id[]" value="0">
            <input type="hidden" class="form-control" name="product_id[]">
            <input type="hidden" class="form-control" name="product_price_id[]">
            <input type="hidden" class="form-control box_value" name="box_value[]">
            <input type="hidden" class="form-control bag_value" name="bag_value[]">
            <input type="hidden" class="form-control price_list_product_id" name="price_list_product_id[]">

            <td class="text-center"><button type="button" class="btn btn-danger btn-sm deleteRow">X</button></td>
            <td><input type="number" class="form-control" name="display_order[]"></td>
            <td><input type="text" class="form-control" name="product_name[]" disabled></td>
            <td><input type="text" class="form-control" name="product_description[]"></td>
            <td><input type="text" class="form-control" name="hsn_code[]" disabled></td>
            <td><input type="text" class="form-control box" name="box[]" onchange="changeQty(this, 1)"></td>
            <td><input type="text" class="form-control bag" name="bag[]" onchange="changeQty(this, 2)"></td>
            <td><input type="text" class="form-control loose" name="loose[]" disabled></td>
            <td><input type="text" class="form-control" name="unit[]" disabled></td>
            <td><input type="number" class="form-control qty" onchange="updateBoxAndBagFromQty(this)" name="qty[]" value="1"></td>
            <td><input type="number" class="form-control price" onchange="recalculateRow(this)" name="price[]" value="0"></td>
            <td><input type="number" class="form-control discount_flat" onchange="validateAndRecalculate(this, 1)" name="discount_flat[]" value="0"></td>
            <td><input type="number" class="form-control discount_percentage" onchange="recalculateRow(this, 2)" name="discount_percentage[]" oninput="checkMax(this)" value="0" max="100"></td>
            <td><input type="number" class="form-control rate_in_amount" name="rate_in_amount[]" value="0" disabled></td>
            <td><input type="number" class="form-control amount" name="amount[]" value="0" disabled></td>
            <td><input type="number" class="form-control taxable_amount" name="taxable_amount[]" value="0" disabled></td>
            <td><input type="number" disabled class="form-control gst_in_percentage" name="gst_in_percentage[]" disabled></td>
            <td><input type="number" class="form-control gst_amount" name="gst_amount[]" value="0" disabled></td>
            <td><input type="number" class="form-control subtotal" name="subtotal[]" value="0" disabled></td>
        `;
            tableBody.appendChild(newRow);

            $.ajax({
                url: "ajax/sales_management_ajax.php",
                type: "POST",
                dataType: "Json",
                data: {
                    action: 'get_product',
                    product_id: product_id,
                    customer_id: customer_id
                },
                success: function(response) {
                    $("#productBody tr:last").find('input[name="display_order[]"]').val($("#productBody tr").length);
                    // $("#productBody tr:last").find('input[name="product_name[]"]').val(response.final_name);
                    $("#productBody tr:last").find('input[name="product_name[]"]').val($("<textarea/>").html(response.final_name).text());
                    $("#productBody tr:last").find('input[name="product_id[]"]').val(response.id);
                    $("#productBody tr:last").find('input[name="product_price_id[]"]').val(response.product_price_id);
                    $("#productBody tr:last").find('input[name="product_description[]"]').val(response.description);
                    $("#productBody tr:last").find('input[name="hsn_code[]"]').val(response.hsn);
                    $("#productBody tr:last").find('input[name="unit[]"]').val(response.display_unit_name);
                    $("#productBody tr:last").find('input[name="price[]"]').val(response.price);
                    $("#productBody tr:last").find('input[name="box_value[]"]').val(response.box_qty_outer);
                    $("#productBody tr:last").find('input[name="bag_value[]"]').val(response.bag_qty_inner);
                    $("#productBody tr:last").find('input[name="price_list_product_id[]"]').val(response.price_list_product_id);
                    $("#productBody tr:last").find('input[name="gst_in_percentage[]"]').val(parseFloat(response.gst));
                    $("#productBody tr:last").find('input[name="discount_percentage[]"]').val(response.discount);
                    $("#productBody tr:last").find('input[name="price[]"]').change();
                    $('#product_id').val('').trigger('change');
                },
                error: function(xhr, status, error) {
                    console.error("Error: ", error);
                }
            });
        });

        document.addEventListener("click", function(e) {
            if (e.target.classList.contains("deleteRow")) {
                e.target.closest("tr").remove();
                recalculateRow(e.target);
            }
        });
    </script>

    <script>
        $('#product_id').change(function() {
            var selectItem = document.getElementById('product_id');
            var addRowBtn = document.getElementById('addRowBtn');

            if (selectItem.value) {
                addRowBtn.style.display = 'inline-block';
            } else {
                addRowBtn.style.display = 'none';
            }
        });
        document.addEventListener('DOMContentLoaded', function() {
            var selectItem = document.getElementById('product_id');
            var addRowBtn = document.getElementById('addRowBtn');

            function toggleButton() {
                if (selectItem.value) {
                    // addRowBtn.style.display = 'inline-block';
                } else {
                    // addRowBtn.style.display = 'none';
                }
            }
            toggleButton();

            // selectItem.addEventListener('change', toggleButton);
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/jquery.validation/1.19.5/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        function customer_change() {
            var customer_id = $('#customer_id').val();
            $.ajax({
                url: "ajax/sales_management_ajax.php",
                type: "POST",
                dataType: "json",
                data: {
                    action: 'get_customer',
                    customer_id: customer_id
                },
                success: function(data) {
                    $('#person_name').val(data.contact_person_name);
                    $('#phone').val(data.mobile_no);
                    $('#state').val(data.state_name);
                    $('#state_id').val(data.state_id);
                    $('#address').val(data.address_line1);
                    $('#gst_no').val(data.gst_number);
                    $('#shipping_address').val(data.shipping_address);
                    $('#billing_address').val(data.billing_address);
                    $('#price_list_id').val(data.price_list_id);
                    $('#price_list_name').val(data.price_list_name);
                }
            });
        }
        <?php if ($_GET['mode'] == "convert-to-Quotation") { ?>
            var customer_id = $('#customer_id').val();
            if (customer_id != "") {
                customer_change()
            }
        <?php } ?>

        // Initialize each editor by selecting its unique ID
        var editors = {};
        var editors_regards = {};
        var editors_notes = {};

        ClassicEditor.create(document.querySelector('#term_and_condition'))
            .then(editor => {
                editors['term_and_condition'] = editor;
                <?php if ($_REQUEST['mode'] == 'view') { ?>
                    editor.enableReadOnlyMode('term_and_condition');
                <?php } ?>
            })
            .catch(error => console.error('Editor terms and condition Error:', error));

        ClassicEditor.create(document.querySelector('#regards'))
            .then(editor => {
                editors_regards['regards'] = editor;
                <?php if ($_REQUEST['mode'] == 'view') { ?>
                    editor.enableReadOnlyMode('regards');
                <?php } ?>
            })
            .catch(error => console.error('Editor regards Error:', error));

        ClassicEditor.create(document.querySelector('#notes'))
            .then(editor => {
                editors_notes['notes'] = editor;
                <?php if ($_REQUEST['mode'] == 'view') { ?>
                    editor.enableReadOnlyMode('notes');
                <?php } ?>
            })
            .catch(error => console.error('Editor notes Error:', error));

        $(document).ready(function() {
            $('#company_id').change(function() {
                var company_id = $(this).val().trim();
                var type = "<?php echo $type; ?>";

                if (company_id == '') {
                    toastr.error("Please select company!");
                    return;
                }

                $.ajax({
                    url: "ajax/sales_management_ajax.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        action: 'get_company_wise_data',
                        company_id: company_id,
                        type: type
                    },
                    success: function(data) {
                        // $('#customer_id').html('');
                        $('#term_condition_id').html('');
                        $('#transport_by').html('');
                        $('#product_id').html('');

                        // $('#customer_id').append('<option value="">Select <?php if ($type == 'Purchase Order') echo 'Vendor';
                                                                                else echo 'Customer'; ?></option>');
                        $('#term_condition_id').append('<option value="" selected>Select Terms and Condition</option>');
                        $('#transport_by').append('<option value="" selected>Select Transport</option>');
                        $('#product_id').append('<option value="" selected>Select Product</option>');

                        var customer_val = "<?= isset($row_edit[0]->customer_id) ? $row_edit[0]->customer_id : ''; ?>";
                        var term_condition_val = "<?= isset($row_edit[0]->term_condition_id) ? $row_edit[0]->term_condition_id : ''; ?>";
                        var transport_val = "<?= isset($row_edit[0]->transport_by) ? $row_edit[0]->transport_by : ''; ?>";

                        // $.each(data.customer, function(index, value) {
                        // $('#customer_id').append('<option value="'+value.id+'">'+value.customer_name+'</option>');
                        // });

                        $.each(data.customer, function(index, value) {
                            $('#customer_id').append('<option value="' + value.id + '">' + value.customer_name + ' || ' + value.mobile_no + '</option>');
                        });

                        $.each(data.terms, function(index, value) {
                            $('#term_condition_id').append('<option value="' + value.id + '">' + value.name + '</option>');
                        });

                        $.each(data.transport, function(index, value) {
                            $('#transport_by').append('<option value="' + value.id + '">' + value.transport_name + '</option>');
                        });

                        $.each(data.product, function(index, value) {
                            $('#product_id').append('<option value="' + value.product_price_id + '">' + value.final_name + '</option>');
                        });

                        // $('#customer_id').val(customer_val).trigger('change');
                        if (term_condition_val !== '') {
                            $('#term_condition_id').val(term_condition_val).trigger('change');
                        } else {
                            $('#term_condition_id').val('').trigger('change');
                        }

                        if (transport_val != '') {
                            $('#transport_by').val(transport_val).trigger('change');
                        } else {
                            $('#transport_by').val('').trigger('change');
                        }
                    }
                });
            });
            $('#company_id').change();

            $('#product_id').select2({
                width: '100% !important'
            });

            $('.nexttab3').click(function(e) {
                e.preventDefault();
                var currentStepValid = true;

                var sales_management_date = $('#sales_management_date').val().trim();
                var sales_management_no = $('#sales_management_no').val().trim();

                if (sales_management_date == '') {
                    currentStepValid = false;
                    toastr.error("Please select quotaion date!");
                }

                if (sales_management_no == '') {
                    currentStepValid = false;
                    toastr.error("Please fill quotaion number!");
                }

                if (currentStepValid) {
                    var nextTab = $(this).data("nexttab");
                    $("#" + nextTab).tab("show");
                }
            });

            $('.nexttab5').click(function(e) {
                e.preventDefault();
                var currentStepValid = true;
                var tr_count = $('#productBody tr').length;

                if (tr_count == '0') {
                    currentStepValid = false;
                    toastr.error("Please add products!");
                }

                if (currentStepValid) {
                    var nextTab = $(this).data("nexttab");
                    $("#" + nextTab).tab("show");
                }
            });

            $('#form_submit').click(function(e) {
                e.preventDefault();
                var isValid = true;

                var company_id = $('#company_id').val().trim();
                var customer_id = $('#customer_id').val().trim();
                var person_name = $('#person_name').val().trim();
                var sales_management_date = $('#sales_management_date').val().trim();
                var sales_management_no = $('#sales_management_no').val().trim();
                var tr_count = $('#productBody tr').length;
                var edit_id = $('#id').val().trim();
                var term_and_condition = editors['term_and_condition'].getData();
                var regards = editors_regards['regards'].getData();
                var notes = editors_notes['notes'].getData();
                var mode = $('#mode').val().trim();
                var flag = $('#flag').val().trim();

                if (sales_management_date == '') {
                    isValid = false;
                    toastr.error("Please select <?= $type ?> date!");
                }

                if (sales_management_no == '') {
                    isValid = false;
                    toastr.error("Please fill quotaion number!");
                }

                if (company_id == '') {
                    isValid = false;
                    toastr.error("Please select company name!");
                }

                if (customer_id == '') {
                    isValid = false;
                    toastr.error("Please fill customer name!");
                }

                if (person_name == '') {
                    isValid = false;
                    toastr.error("Please fill person name!");
                }

                if (tr_count == '0') {
                    isValid = false;
                    toastr.error("Please add products!");
                }

                var formData = new FormData($('#validationForm')[0]);

                if (mode == 'convert_to_sales_order') {
                    formData.append('action', 'convert_to_sales_order');
                } else if (mode == 'create-invoice') {
                    formData.append('action', 'create_invoice');
                } else if (edit_id != '') {
                    formData.append('action', 'edit');
                } else {
                    formData.append('action', 'add');
                }

                if (flag == 'dispatch-to-invoice') {
                    formData.append('action', 'add');
                }

                formData.append('term_and_condition', editors['term_and_condition'].getData());
                formData.append('regards', editors_regards['regards'].getData());
                formData.append('notes', editors_notes['notes'].getData());

                $('#validationForm').find(':input:disabled').each(function() {
                    $(this).prop('disabled', false);
                    formData.append($(this).attr('name'), $(this).val());
                    $(this).prop('disabled', true);
                });

                $('#validationForm').find('select:disabled').each(function() {
                    $(this).prop('disabled', false);
                    formData.append($(this).attr('name'), $(this).val());
                    $(this).prop('disabled', true);
                });

                if (isValid) {
                    $('#form_submit').prop('disabled', true);
                    $.ajax({
                        url: "ajax/sales_management_ajax.php",
                        type: "POST",
                        dataType: "json",
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(data) {
                            if (data.status == 'success') {
                                toastr.success(data.message);
                                // $('#form_submit').tab("show");
                                setTimeout(function() {
                                    window.location.href = "<?php echo $pageUrl; ?>";
                                }, 1000);
                            } else {
                                $('#form_submit').prop('disabled', false);
                                toastr.error(data.message);
                            }
                        }
                    });
                }
            });

            $('#term_condition_id').change(function() {
                var term_condition_id = $(this).val();

                $.ajax({
                    url: "ajax/sales_management_ajax.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        action: 'get_term_condition',
                        term_condition_id: term_condition_id
                    },
                    success: function(data) {
                        editors['term_and_condition'].setData(data.tr_con);
                    }
                });
            });
        });

        function changeStatus(id, next_status_id) {
            $.ajax({
                url: "ajax/sales_management_ajax.php",
                type: "POST",
                dataType: "json",
                data: {
                    action: 'change_status',
                    id: id,
                    next_status_id: next_status_id
                },
                success: function(data) {
                    toastr.success(data.message);
                    setTimeout(function() {
                        window.location.href = "<?php echo $pageUrl; ?>";
                    }, 1000);
                }
            });
        }

        function deleteRecord(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "ajax/sales_management_ajax.php",
                        type: "POST",
                        dataType: "json",
                        data: {
                            action: 'delete',
                            id: id
                        },
                        success: function(data) {
                            toastr.success(data.message);
                            setTimeout(function() {
                                window.location.href = "<?php echo $pageUrl; ?>";
                            }, 1000);
                        }
                    });
                }
            });
        }

        $(".nexttab1").click(function(e) {
            e.preventDefault();
            var currentStepValid = true;

            var company_id = $('#company_id').val().trim();
            var customer_id = $('#customer_id').val().trim();
            var person_name = $('#person_name').val().trim();

            if (company_id == '') {
                currentStepValid = false;
                toastr.error("Please select company name!");
            }

            if (customer_id == '') {
                currentStepValid = false;
                toastr.error("Please fill customer name!");
            }

            if (person_name == '') {
                currentStepValid = false;
                toastr.error("Please fill person name!");
            }

            if (currentStepValid) {
                var nextTab = $(this).data("nexttab");
                $("#" + nextTab).tab("show");
            }
        });

        $('#transport_by').change(function() {
            var transport_by = $(this).val();
            var company_id = $('#company_id').val().trim();

            $.ajax({
                url: "ajax/sales_management_ajax.php",
                type: "POST",
                data: {
                    action: 'get_transport_details',
                    transport_by: transport_by,
                    company_id: company_id
                },
                success: function(data) {
                    var db_transport_detail = "<?= isset($row_edit[0]->transport_detail) ? $row_edit[0]->transport_detail : ''; ?>";
                    $('#transport_detail').html(data);

                    if (db_transport_detail != '') {
                        $('#transport_detail').val(db_transport_detail);
                    }
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            let selectedDate = "<?php echo $_POST['selected_date'] ?? ''; ?>";

            $('#selected_date').daterangepicker({
                locale: {
                    format: 'DD-MM-YYYY'
                },
                autoApply: true,
                showDropdowns: true,
                minDate: moment().subtract(1, 'years'),
                maxDate: moment().add(1, 'years'),
                alwaysShowCalendars: true,
                autoUpdateInput: false,
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                }
            });

            if (selectedDate !== '') {
                $('#selected_date').val(selectedDate);
            }

            $('#selected_date').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD-MM-YYYY') + ' - ' + picker.endDate.format('DD-MM-YYYY'));
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
</body>

</html>