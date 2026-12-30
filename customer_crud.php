<?php
include('root/config.php');

$page_nmadd = " Add Customer";
$page_nmupdate = " Edit Customer";
$page_nmview = " View Customer";

$tableName = "customer";
$imageUrl1 = "uploads/customers/";

$flag = isset($_REQUEST['flag']) ? ucwords(trim($_REQUEST['flag'])) : 'Customer';

// echo "<Pre>"; print_r($customerTypes);
$login_id = ($_SESSION['login_type'] == 'TEAM') ? $_SESSION['login_id'] : null;
$parent_type = ($_SESSION['parent_type'] == 'TEAM') ? $_SESSION['parent_type'] : null;
// echo LOGIN_ID; print_r($_SESSION); echo $login_id; exit;

// Customer Type
$qry = "SELECT * FROM customer_type WHERE status = 'Active' AND is_deleted = 'No' ORDER BY id ASC";
$customerTypes = $ai_db->aiGetQueryObj($qry);

// Fetch team person types from team_person table
$teamPersonTypeQuery = "SELECT id, team_person_type_name FROM team_person";
$teamPersonTypeResult = $ai_db->aiGetQueryObj($teamPersonTypeQuery);


// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

if ($flag == 'Vendor') {
    $main_menu_id = MAIN_MENU_PURCHASE;
    $sub_menu_id = VENDOR_SUB_MENU;
}

if ($flag == 'Customer') {
    $main_menu_id = MAIN_MENU_CUSTOMER;
    $sub_menu_id = CUSTOMER_SUB_MENU;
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

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == false && $_REQUEST['mode'] == 'convert-to-customer') {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag') == false && $_GET['mode'] == 'delete') {
    $ai_core->aiGoPage("404.php");
}

$id = isset($_REQUEST['id']) ? (int) $_REQUEST['id'] : '';
$customer_type_slug = isset($_GET['type_id']) ? trim($_GET['type_id']) : '';
$flag = isset($_GET['flag']) ? trim($_GET['flag']) : 'customer';
$page_nm = ($flag == 'vendor') ? "vendor" : "customer";
$pageUrl = "customer_crud.php?flag=$flag";
$delUrl = "customer_crud.php";
// Capture flag from URL (vendor or customer)

// Generate Auto Client Code
$generated_client_code = ''; // Default empty

if ($_GET['mode'] === 'delete' && !empty($_GET['id'])) {
    $id = (int) $_GET['id'];
    $qry_del = "UPDATE $tableName SET is_deleted = 'Yes' WHERE id = $id";
    $ai_db->aiQuery($qry_del);
    $ai_core->aiGoPage($delUrl . "?msg=3");
}



if ($_REQUEST['mode'] == 'convert-to-customer') {
    $lead_id = $_REQUEST['lead_id'];
    $customer_type_id = $_REQUEST['type_id'];

    $qry_client = "SELECT client_code FROM $tableName WHERE client_code IS NOT NULL AND client_code != '' ORDER BY id DESC LIMIT 1";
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
}

if ($_REQUEST['mode'] == 'add') {

    $qry_client = "SELECT client_code FROM $tableName WHERE client_code IS NOT NULL AND client_code != '' ORDER BY id DESC LIMIT 1";
    $client_rows = $ai_db->aiGetQueryObj($qry_client);

    if (count($client_rows) > 0) {
        $last_code = $client_rows[0]->client_code;
        preg_match('/\d+/', $last_code, $matches);
        $next_number = isset($matches[0]) ? intval($matches[0]) + 1 : 1;
    } else {
        $next_number = 1;
    }

    $generated_client_code = "CL-" . str_pad($next_number, 4, '0', STR_PAD_LEFT);
} elseif ($_REQUEST['mode'] == 'edit' || $_REQUEST['mode'] == 'view') {
    $generated_client_code = @$row_edit[0]->client_code;
}

if ($_REQUEST['mode'] != '') {

    if (isset($_POST['btn_submit'])) {
        // echo "<Pre>";
        // print_r($_POST);
        // exit;
        //$flag = isset($_POST['flag']) ? trim($_POST['flag']) : '';

        $company_id = trim($_POST['company_id']);
        $customer_type = $_POST['customer_type_input_id'];
        $customer_name = trim($_POST['customer_name']);
        $super_stockiest_id = trim($_POST['super_stockiest_id']);
        $distributor_id = trim($_POST['distributor_id']);
        $contact_person = trim($_POST['contact_person_name']);
        $mobile_no = trim($_POST['mobile_no']);
        $whatsapp_no = trim($_POST['whatsapp_no']);
        $address_line1 = trim($_POST['address_line1']);
        $country_id = trim($_POST['country_id']);
        $state_id = trim($_POST['state_id']) ?? null;
        $city_id = trim($_POST['city_id']) ?? null;
        $route_id = trim($_POST['route_id']) ?? null;
        $client_code = trim($_POST['client_code']);

        $shipping_address = trim($_POST['shipping_address']);
        $billing_address = trim($_POST['billing_address']);
        $zone_id = trim($_POST['zone_id']);
        $pincode = trim($_POST['pincode']);
        $email = trim($_POST['email']);
        $cc_email = trim($_POST['cc_email']);
        $gst_no = trim($_POST['gst_no']);
        $price_list_id = trim($_POST['price_list_id']);

        $type_of_industry_id = trim($_POST['type_of_industry_id']);
        $team_person_id = $_POST['team_person_id'];
        $company_type = trim($_POST['company_type_id']);
        $pan_number = trim($_POST['pan_number']);
        $cash_discount = trim($_POST['cash_discount']);
        $additional_discount = trim($_POST['additional_discount']);
        $birth_date = trim($_POST['birth_date']);
        $latitude = trim($_POST['latitude']);
        $longitude = trim($_POST['longitude']);
        $other = trim($_POST['other']);
        $status = '1';

        $image_path = $ai_core->aiUpload($_FILES['cover_image'], $imageUrl1, 'image', $_POST['old_file_name']);

        $duplicateCheckQuery = "SELECT * FROM $tableName 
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
            if (($_POST['id'] == '' && $_POST['mode'] == 'add') || $_POST['mode'] == 'convert-to-customer') {
                $query = "INSERT INTO $tableName SET 
                company_id = '$company_id',
                customer_type = '$customer_type',
                customer_name = '$customer_name',
                super_stockiest_id = '$super_stockiest_id',
                distributor_id = '$distributor_id',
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
                cc_email = '$cc_email',
                gst_number = '$gst_no',
                pricelist_id = '$price_list_id',
                type_of_industry_id = '$type_of_industry_id',
                team_person_id = '$team_person_id',
                company_type_id = '$company_type',
                pan_number = '$pan_number',
                cash_discount = '$cash_discount',
                additional_discount = '$additional_discount',
                birth_date = '$birth_date',
                latitude = '$latitude',
                longitude = '$longitude',
                other = '$other',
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

                // Function to check if area already exists for an employee
                function checkAndInsertArea($empId, $countryId, $stateId, $cityId, $routeId, $ai_db)
                {
                    if (!empty($empId)) {
                        $existingAssignmentQuery = "SELECT customer_id FROM area_assign 
                                        WHERE customer_id = '$empId' 
                                        AND country_id = '$countryId' 
                                        AND state_id = '$stateId' 
                                        AND city_id = '$cityId' 
                                        AND route_id = '$routeId' 
                                        AND is_deleted = 'No' 
                                        LIMIT 1";

                        $existingResult = $ai_db->aiQuery($existingAssignmentQuery);

                        if (mysqli_num_rows($existingResult) == 0) {
                            // Insert area assignment if not exists
                            $insertAreaQuery = "INSERT IGNORE INTO area_assign SET 
                                    customer_id = '$empId',
                                    country_id = '$countryId',
                                    state_id = '$stateId',
                                    city_id = '$cityId',
                                    route_id = '$routeId',
                                    is_deleted = 'No'";
                            $ai_db->aiQuery($insertAreaQuery);
                        }
                    }
                }

                // Step 1: Assign area to the new dealer
                checkAndInsertArea($lastId, $country_id, $state_id, $city_id, $route_id, $ai_db);

                // Step 2: If the area is not assigned to super stockiest, add it
                checkAndInsertArea($super_stockiest_id, $country_id, $state_id, $city_id, $route_id, $ai_db);

                // Step 3: If the area is not assigned to distributor, add it
                checkAndInsertArea($distributor_id, $country_id, $state_id, $city_id, $route_id, $ai_db);



                $qryAccount = "SELECT count(*) as total FROM account ORDER BY id DESC LIMIT 1";
                $resultAccount = $ai_db->aiGetQuery($qryAccount);

                if (count($resultAccount) > 0) {
                    $lastAccountNo = $resultAccount[0]['total'];
                    $nextNumber = intval($lastAccountNo) + 1;
                } else {
                    $nextNumber = 1;
                }
                $account_number = "ACC-" . date("Ymd") . "-" . str_pad($nextNumber, 3, "0", STR_PAD_LEFT);

                $queryAccount = "INSERT INTO account SET
                    company_id = '$company_id',
                    account_name = '$customer_name',
                    customer_type_id = '$customer_type',
                    customer_id = '$lastId',
                    account_number = '$account_number',
                    credit_limit = '0',
                    created_at = '" . date('Y-m-d H:i:s') . "',
                    updated_at = '" . date('Y-m-d H:i:s') . "'
                ";
                $ai_db->aiQuery($queryAccount);


                $ai_core->aiGoPage(url: $pageUrl . "&msg=1");
            }

            // EDIT RECORD
            if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {

                $editqry = "UPDATE $tableName SET 
                    company_id = '$company_id',
                    customer_type = '$customer_type',
                    customer_name = '$customer_name',
                    super_stockiest_id = '$super_stockiest_id',
                    distributor_id = '$distributor_id',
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
                    cc_email = '$cc_email',
                    gst_number = '$gst_no',
                    pricelist_id = '$price_list_id',
                    type_of_industry_id = '$type_of_industry_id',
                    team_person_id = '$team_person_id',
                    company_type_id = '$company_type',
                    pan_number = '$pan_number',
                    cash_discount = '$cash_discount',
                    additional_discount = '$additional_discount',
                    birth_date = '$birth_date',
                    latitude = '$latitude',
                    longitude = '$longitude',
                    other = '$other',
                    image = '$image_path',
                    flag = '$flag',
                    status = '$status'
                    WHERE id = $id";

                $ai_db->aiQuery($editqry);

                $ai_core->aiGoPage($pageUrl . "&msg=2");
            }
        }
    }

    // STATUS ACTIVE
    if ($_GET['id'] != '' && $_GET['mode'] == 'Active') {
        $editqry2 = "UPDATE $tableName SET status='1' WHERE id=" . $id;
        $ai_db->aiQuery($editqry2);
        $ai_core->aiGoPage($pageUrl . "&msg=2");
    }

    // STATUS DEACTIVE
    if ($_GET['id'] != '' && $_GET['mode'] == 'Deactive') {
        $editqry2 = "UPDATE $tableName SET status='0' WHERE id=" . $id;
        $ai_db->aiQuery($editqry2);
        $ai_core->aiGoPage($pageUrl . "&msg=2");
    }

    // DELETE RECORD (SOFT DELETE)
    if ($_GET['mode'] == 'delete' && $id != '') {
        $qry_del = "UPDATE $tableName SET is_deleted = 'Yes' WHERE id=" . $id;
        $ai_db->aiQuery($qry_del);
        $ai_core->aiGoPage($pageUrl . "&msg=3");
    }

    // FETCH RECORD FOR EDIT/VIEW
    if ($id != '') {
        $qry = "SELECT * FROM $tableName WHERE id=" . $id;
        $row_edit = $ai_db->aiGetQueryObj($qry);

        $generated_client_code = @$row_edit[0]->client_code;
    }
} else {
    // Get selected company_id if set

    $selectedCustomerTypeId = $_POST["customer_type_id"];
    $selectedTeamPersonTypeId = $_POST["team_person_type_id"];
    $selectedCountryId = $_POST["country_id"];
    $selectedStateId = $_POST["state_id"];
    $selectedCityId = $_POST["city_id"];
    $selectedRouteId = $_POST["route_id"];





    $isFilterApplied = !empty($_REQUEST['filter'])
        || !empty($_POST['customer_type_id'])
        || !empty($_POST['team_person_type_id'])
        || !empty($_POST['country_id'])
        || !empty($_POST['state_id'])
        || !empty($_POST['city_id'])
        || !empty($_POST['route_id']);




    // Construct base query
    $qry = "SELECT * FROM customer WHERE is_deleted != 'Yes' AND flag = '$flag'";
    // echo $qry;
    // exit;
    // Apply filter only if a company is selected
    if (!empty($selectedCompanyId)) {
        $qry .= " AND company_id = '" . ($selectedCompanyId) . "'";
    }

    // Apply filter if a customer type is selected
    if (!empty($selectedCustomerTypeId)) {
        $qry .= " AND customer_type = '" . ($selectedCustomerTypeId) . "'";
    }
    if (!empty($selectedTeamPersonTypeId)) {
        $qry .= " AND team_person_id = '" . ($selectedTeamPersonTypeId) . "'";
    }
    if (!empty($selectedCountryId)) {
        $qry .= " AND country_id = '" . ($selectedCountryId) . "'";
    }
    if (!empty($selectedStateId)) {
        $qry .= " AND state_id = '" . ($selectedStateId) . "'";
    }
    if (!empty($selectedCityId)) {
        $qry .= " AND city_id = '" . ($selectedCityId) . "'";
    }
    if (!empty($selectedRouteId)) {
        $qry .= " AND route_id = '" . ($selectedRouteId) . "'";
    }


    // Append ORDER BY
    $qry .= " ORDER BY id DESC";

    // Fetch results
    $result = $ai_db->aiGetQueryObj($qry);
}

if ($id != '' && empty($duplicateError)) {
    $qry1 = "SELECT * FROM $tableName WHERE id = '" . $id . "'";
    $mc_row = $ai_db->aiGetQueryObj($qry1);
}

if (!empty($duplicateError)) {
    $mc_row[0] = (object)[
        'company_id' => $company_id,
        'customer_type' => $customer_type,
        'customer_name' => $customer_name,
        'contact_person' => $contact_person,
        'mobile_no' => $mobile_no,
        'whatsapp_no' => $whatsapp_no,
        'address_line1' => $address_line1,
        'country_id' => $country_id,
        'state_id' => $state_id,
        'city_id' => $city_id,
        'route_id' => $route_id,
        'client_code' => $client_code,
        'shipping_address' => $shipping_address,
        'billing_address' => $billing_address,
        'zone_id' => $zone_id,
        'pincode' => $pincode,
        'email' => $email,
        'cc_email' => $cc_email,
        'gst_no' => $gst_no,
        'price_list_id' => $price_list_id,
        'type_of_industry_id' => $type_of_industry_id,
        'team_person_id' => $team_person_id,
        'company_type' => $company_type,
        'pan_number' => $pan_number,
        'cash_discount' => $cash_discount,
        'additional_discount' => $additional_discount,
        'birth_date' => $birth_date,
        'latitude' => $latitude,
        'longitude' => $longitude,
        'other' => $other,
        'image' => $image
    ];
}

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-image="img-1" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light" data-theme-color="0">

<head>

    <meta charset="utf-8">
    <title>Ocean | <?php echo $flag; ?></title>
    <meta name="" content="width=device-width, initial-scale=1.0">
    <meta content="  " name="">
    <meta content="" name="">
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?php echo SITE_URL; ?>image/ring.png">
    <link rel="icon" type="image/x-icon" href="<?php echo SITE_URL; ?>image/ring.png">
    <link rel="icon" type="image/png" href="<?php echo SITE_URL; ?>image/ring.png" />
    <link rel="icon" type="image/png" href="<?php echo SITE_URL; ?>image/ring.png" />

    <!-- Fonts css load -->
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

    <!-- jsvectormap css -->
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
    </style>
</head>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <!-- ========== App Menu ========== -->
        <div class="app-menu navbar-menu">
            <!-- LOGO -->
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
                        <i class='bx bx-chevrons-right'></i>
                        <i class='bx bx-chevrons-left'></i>
                    </button>
                </div>
            </div>
            <?php include("include/sidebar.php"); ?>

            <div class="sidebar-background"></div>
        </div>
        <!-- Left Sidebar End -->
        <!-- Vertical Overlay-->
        <div class="vertical-overlay"></div>

        <div class="topbar-wrapper shadow">
            <div class="topbar-wrapper shadow">
                <div class="topbar-wrapper shadow">
                    <header id="page-topbar">
                        <div class="layout-width">
                            <div class="navbar-header">
                                <div class="d-flex">
                                    <!-- LOGO -->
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


                                    <h4 class="mb-sm-0 header-item page-title lh-base"><?php echo $flag; ?></h4>

                                </div>
                                <?php include("include/header.php"); ?>
                            </div>
                        </div>
                    </header>
                </div>
            </div>
            <?php include("include/menu.php"); ?>
        </div>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                        <li class="breadcrumb-item">
                                            <a class="" href="#<?php echo ($flag == 'vendor') ? 'Purchase' : 'Customer'; ?>"
                                                data-bs-toggle="collapse" role="button"
                                                aria-expanded="false"
                                                aria-controls="<?php echo ($flag == 'vendor') ? 'Purchase' : 'Customer'; ?>">
                                                <span><?php echo ($flag == 'vendor') ? 'Purchase' : 'Customer'; ?></span>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active">
                                            <a href="customer_crud.php?flag=<?php echo ($flag == 'vendor') ? 'vendor' : 'customer'; ?>">
                                                <?php echo $flag; ?>
                                            </a>
                                        </li>
                                        <?php
                                        if (isset($_GET['mode']) && $_GET['mode'] === 'add') {
                                        ?>
                                            <li class="breadcrumb-item active"><?php echo $page_nmadd; ?></li>
                                        <?php } ?>
                                        <?php
                                        if (isset($_GET['mode']) && $_GET['mode'] === 'edit') {
                                        ?>
                                            <li class="breadcrumb-item active"><?php echo $page_nmupdate; ?></li>
                                        <?php } ?>
                                        <?php
                                        if (isset($_GET['mode']) && $_GET['mode'] === 'view') {
                                        ?>
                                            <li class="breadcrumb-item active"><?php echo $page_nmview; ?></li>
                                        <?php } ?>

                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if ($_REQUEST['mode'] != '') { ?>
                        <div class="col-lg-12">
                            <div class="card">

                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag')) { ?>
                                    <div class="card-header">
                                        <h4 class="card-title mb-0">Add <?php echo $flag; ?> </h4>
                                    </div>
                                <?php } ?>
                                <!-- end card header -->
                                <div class="card-body">
                                    <form id="customerForm" class="needs-validation" novalidate method="POST"
                                        enctype="multipart/form-data">
                                        <input type="hidden" name="mode" id="mode" value="<?php echo $_REQUEST['mode']; ?>" />
                                        <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>" />
                                        <input type="hidden" name="customer_type_input_id" id="customer_type_input_id" value="<?php echo $_GET['type_id'] ?? ''; ?>">
                                        <input type="hidden" name="customer_type_input" id="customer_type_input" value="<?php echo $_GET['type'] ?? ''; ?>">
                                        <input type="hidden" name="lead_id" id="lead_id" value="<?php echo $_GET['lead_id'] ?? ''; ?>">
                                        <input type="hidden" name="flag" value="<?php echo $page_nm; ?>">

                                        <!-- Product General Information -->
                                        <div class="card mb-4">
                                            <?php
                                            $flag = isset($_GET['flag']) ? $_GET['flag'] : '';
                                            $title = ($flag == 'vendor') ? 'Vendor Required Details:' : 'Customer Required Details:';
                                            ?>

                                            <div class="card-header bg-light d-flex align-items-center"
                                                style="background-color: #d1d5da; padding: 10px 15px; border-bottom: 1px solid #ccc;">
                                                <h6 class="mb-0" style="margin: 0; font-size: 16px;">
                                                    <?php echo $flag; ?>
                                                </h6>
                                            </div>

                                            <div class="card-body">
                                                <div class="row">
                                                    <!-- Super Stockiest Field -->
                                                    <!--
                                                    <div class="col-md-3" id="super_stockiest_field" style="display: none;">
                                                        <div class="mb-4">
                                                            <label class="form-label">Super Stockiest <span class="text-danger">*</span></label>

                                                            <?php
                                                            // Fetching Super Stockiest list
                                                            $qry_superstockiest = "SELECT * FROM customer WHERE customer_type = '1' AND status = 'Active'";
                                                            if (!empty($selectedCompanyID)) {
                                                                $qry_superstockiest .= " AND company_id = '$selectedCompanyID'";
                                                            }
                                                            $qry_superstockiest .= " ORDER BY id ASC";
                                                            // echo $qry_superstockiest;
                                                            $superstockiest_rows = $ai_db->aiGetQueryObj($qry_superstockiest);

                                                            // Pre-select if editing
                                                            $selectedSuperStockiestID = isset($mc_row[0]->super_stockiest_id) ? $mc_row[0]->super_stockiest_id : '';
                                                            ?>

                                                            <div class="input-group">
                                                                <select class="form-select select2" id="super_stockiest_id" name="super_stockiest_id"
                                                                    <?php if ($_REQUEST['mode'] == "view") {
                                                                        echo 'disabled';
                                                                    } ?>>
                                                                    <option value="">Select Super Stockiest</option>
                                                                    <?php foreach ($superstockiest_rows as $s_row) {
                                                                        $selected = ($selectedSuperStockiestID == $s_row->id) ? 'selected' : '';
                                                                    ?>
                                                                        <option value="<?php echo $s_row->id; ?>" <?php echo ($selectedSuperStockiestID == $s_row->id) ? 'selected' : ''; ?>>
                                                                            <?php echo $ai_core->aiGetValue("company", "company_name", "id", $s_row->company_id); ?> -> <?php echo ($s_row->customer_name); ?>
                                                                        </option>

                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    -->

                                                    <!-- Distributor Field -->
                                                    <div class="col-md-3" id="distributor_field" style="display: none;">
                                                        <div class="mb-4">
                                                            <label class="form-label">Distributor <span class="text-danger">*</span></label>

                                                            <?php
                                                            // Fetching Distributor list
                                                            $qry_distributor = "SELECT * FROM customer WHERE customer_type = '2' AND status = 'Active'";
                                                            if (!empty($selectedCompanyID)) {
                                                                $qry_distributor .= " AND company_id = '$selectedCompanyID'";
                                                            }
                                                            $qry_distributor .= " ORDER BY id ASC";

                                                            $distributor_rows = $ai_db->aiGetQueryObj($qry_distributor);

                                                            // Pre-select if editing
                                                            $selectedDistributorID = isset($mc_row[0]->distributor_id) ? $mc_row[0]->distributor_id : '';
                                                            ?>

                                                            <div class="input-group">
                                                                <select class="form-select select2" id="distributor_id" name="distributor_id"
                                                                    <?php if ($_REQUEST['mode'] == "view") {
                                                                        echo 'disabled';
                                                                    } ?>>
                                                                    <option value="">Select Distributor</option>
                                                                    <?php foreach ($distributor_rows as $d_row) {
                                                                        $selected = ($selectedDistributorID == $d_row->id) ? 'selected' : '';
                                                                    ?>
                                                                        <option value="<?php echo $d_row->id; ?>" <?php echo $selected; ?>>
                                                                            <?php echo $ai_core->aiGetValue("company", "company_name", "id", $d_row->company_id); ?> -> <?php echo ($d_row->customer_name); ?>
                                                                        </option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <?php
                                                    $flag = isset($_GET['flag']) ? $_GET['flag'] : '';
                                                    ?>

                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">
                                                                <?php echo ($flag == 'vendor') ? 'Firm Name' : 'Customer Name'; ?> <span class="text-danger">*</span>
                                                            </label>

                                                            <input type="text" class="form-control" name="customer_name"
                                                                placeholder="Enter <?php echo ($flag == 'vendor') ? 'Firm Name' : 'Customer Name'; ?>"
                                                                required
                                                                value="<?php echo $_POST['customer_name'] ?? ($row_edit[0]?->customer_name ?? ''); ?>"
                                                                <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>>

                                                            <small class="text-muted">
                                                                <?php
                                                                if ($flag == 'vendor') {
                                                                    echo 'Firm Name = Company Name if company | Person Name if individual';
                                                                } else {
                                                                    echo 'Customer Name = Company Name if company | Person Name if individual';
                                                                }
                                                                ?>
                                                            </small>
                                                        </div>
                                                    </div>

                                                    <?php
                                                    $flag = isset($_GET['flag']) ? $_GET['flag'] : '';
                                                    ?>

                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">
                                                                <?php echo ($flag == 'vendor') ? 'Person Name' : 'Contact Person Name'; ?> <span class="text-danger">*</span>
                                                            </label>

                                                            <input type="text" class="form-control"
                                                                name="contact_person_name"
                                                                value="<?php echo $_POST['contact_person_name'] ?? @$row_edit[0]?->contact_person_name ?? $row_edit[0]?->person_name; ?>"
                                                                placeholder="Enter <?php echo ($flag == 'vendor') ? 'Person Name' : 'Contact Person Name'; ?>"
                                                                required
                                                                <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>>
                                                        </div>
                                                    </div>

                                                    <?php
                                                    $company_id = isset($row_edit[0]->company_id) ? $row_edit[0]->company_id : $_SESSION['company_id'];
                                                    $minMobileLength = 0;
                                                    $maxMobileLength = 0;

                                                    if ($company_id > 0) {
                                                        $mobileQry = "SELECT mobile_no_min_length, mobile_no_max_length FROM company WHERE id = '$company_id'";

                                                        $mobileConfig = $ai_db->aiGetQueryObj($mobileQry);
                                                        if (!empty($mobileConfig)) {
                                                            $minMobileLength = $mobileConfig[0]->mobile_no_min_length ?? 10;
                                                            $maxMobileLength = $mobileConfig[0]->mobile_no_max_length ?? 10;
                                                        }
                                                    }
                                                    ?>

                                                    <!-- Mobile No -->
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Mobile No <span class="text-danger">*</span></label>
                                                            <input type="text"
                                                                class="form-control"
                                                                name="mobile_no"
                                                                value="<?php echo $_POST['mobile_no'] ?? @$row_edit[0]->mobile_no ?? $row_edit[0]->mobile; ?>"
                                                                placeholder="Enter Mobile No"
                                                                required
                                                                minlength="<?php echo $minMobileLength; ?>"
                                                                maxlength="<?php echo $maxMobileLength; ?>"
                                                                pattern="\d{<?php echo $minMobileLength; ?>,<?php echo $maxMobileLength; ?>}"
                                                                <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>>
                                                            <div class="invalid-feedback">
                                                                Please enter a valid mobile number between <?php echo $minMobileLength; ?> and <?php echo $maxMobileLength; ?> digits.
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <!-- Whatsapp No -->
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Whatsapp</label>
                                                            <div class="input-group">
                                                                <input type="text" class="form-control" name="whatsapp_no" value="<?php echo $_POST['whatsapp_no'] ?? ($row_edit[0]->whatsapp_no ?? ''); ?>"
                                                                    placeholder="Enter Whatsapp No"
                                                                    minlength="<?php echo $minMobileLength; ?>"
                                                                    maxlength="<?php echo $maxMobileLength; ?>"
                                                                    pattern="\d{<?php echo $minMobileLength; ?>,<?php echo $maxMobileLength; ?>}"
                                                                    <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>>
                                                                <div class="input-group-text">
                                                                    <input class="form-check-input mt-0" type="checkbox" id="same_as_mobile" name="same_as_mobile">
                                                                    <label for="same_as_mobile" class="ms-2 mb-0">Same As Mobile No.</label>
                                                                </div>
                                                                <div class="invalid-feedback">
                                                                    Please enter a valid Whatsapp number between <?php echo $minMobileLength; ?> and <?php echo $maxMobileLength; ?> digits.
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Address Line 1 <span
                                                                    class="text-danger">*</span></label>
                                                            <textarea class="form-control" name="address_line1"
                                                                placeholder="Enter Address Line" rows="2" required
                                                                <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>><?php echo $_POST['address_line1'] ?? $row_edit[0]->address_line1 ?? $row_edit[0]->customer_address; ?></textarea>

                                                        </div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label class="form-label">Client Code <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="client_code"
                                                            value="<?php echo $_POST['client_code'] ?? ($generated_client_code ?? ""); ?>" required
                                                            <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>>
                                                    </div>

                                                    <!-- Country Name -->
                                                    <!-- Country Name -->
                                                    <div class="col-md-3">
                                                        <div class="mb-4">
                                                            <label class="form-label">Country</label>
                                                            <?php
                                                            $qry_country = "SELECT * FROM country WHERE 1";
                                                            if (!empty($selectedCompanyID)) {
                                                                $qry_country .= " AND company_id = '$selectedCompanyID'";
                                                            }
                                                            $qry_country .= " ORDER BY id ASC";
                                                            $country_rows = $ai_db->aiGetQueryObj($qry_country);
                                                            if ($row_edit[0]->country_id == "") {
                                                                $selectedCountryID = ($_POST['country_id'] ?? "");
                                                            } else {
                                                                $selectedCountryID = ($row_edit[0]->country_id ?? "");
                                                            }
                                                            ?>

                                                            <div class="input-group">
                                                                <select class="form-select select2" id="country_id" name="country_id"
                                                                    <?php if ($_REQUEST['mode'] == "view") {
                                                                        echo 'disabled';
                                                                    } ?>>
                                                                    <option value="">Select Country</option>
                                                                    <?php foreach ($country_rows as $c_row) {
                                                                        $selected = ($selectedCountryID == $c_row->id) ? 'selected' : '';
                                                                    ?>
                                                                        <option value="<?php echo $c_row->id; ?>" <?php echo $selected; ?>>
                                                                            <?php echo $c_row->country_name; ?>
                                                                        </option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- State Name -->


                                                    <div class="col-md-3">
                                                        <div class="mb-4">
                                                            <label class="form-label">State</label>
                                                            <?php

                                                            if ($_REQUEST['mode'] == 'edit' || $_REQUEST['mode'] == 'view' || $_REQUEST['mode'] == 'convert-to-customer') {
                                                                $selectedStateID = $row_edit[0]->state_id ?? '';
                                                                $is_state_disabled = (empty($selectedStateID) || $_REQUEST['mode'] == "view") ? 'disabled' : '';
                                                                $sqlState = "Select * from state where country_id = " . $selectedCountryID;
                                                                $resultState = $ai_db->aiGetQueryObj($sqlState);
                                                            }
                                                            ?>

                                                            <div class="input-group">
                                                                <select class="form-select select2 state_id" id="state_id" name="state_id" data-selected="<?php echo ($_POST['state_id'] ?? "") ?? ($selectedStateID ?? ""); ?>" <?php echo $is_state_disabled; ?>>
                                                                    <option value="">Select State</option>
                                                                    <?php if ($_REQUEST['mode'] == 'edit' || $_REQUEST['mode'] == 'view' || $_REQUEST['mode'] == 'convert-to-customer') { ?>
                                                                        <?php
                                                                        foreach ($resultState as $rState) {
                                                                        ?>
                                                                            <option value="<?php echo $rState->id; ?>" <?php echo $selectedStateID == $rState->id ? 'selected' : ''; ?>>
                                                                                <?php echo $rState->state_name; ?>
                                                                            </option>
                                                                        <?php } ?>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <div class="mb-4">
                                                            <label class="form-label">City</label>
                                                            <?php
                                                            if ($_REQUEST['mode'] == 'edit' || $_REQUEST['mode'] == 'view' || $_REQUEST['mode'] == 'convert-to-customer') {
                                                                $selectedCityID = $row_edit[0]->city_id ?? '';
                                                                $is_city_disabled = (empty($selectedStateID) || $_REQUEST['mode'] == "view") ? 'disabled' : '';
                                                                $sqlCity = "Select * from city where state_id = " . $selectedStateID . " ORDER BY id ASC";
                                                                $resultCity = $ai_db->aiGetQueryObj($sqlCity);
                                                            }
                                                            ?>

                                                            <div class="input-group">
                                                                <select class="form-select select2" id="city_id" name="city_id" data-selected="<?php echo ($_POST['city_id'] ?? "") ?? ($selectedCityID ?? ""); ?>" <?php echo $is_city_disabled; ?>>
                                                                    <option value="">Select City</option>
                                                                    <?php if ($_REQUEST['mode'] == 'edit' || $_REQUEST['mode'] == 'view' || $_REQUEST['mode'] == 'convert-to-customer') { ?>
                                                                        <?php foreach ($resultCity as $rCity) { ?>
                                                                            <option value="<?php echo $rCity->id; ?>" <?php echo $selectedCityID == $rCity->id ? 'selected' : ''; ?>>
                                                                                <?php echo $rCity->city_name; ?>
                                                                            </option>
                                                                        <?php } ?>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <div class="mb-4">
                                                            <label class="form-label">Route</label>
                                                            <?php
                                                            if ($_REQUEST['mode'] == 'edit' || $_REQUEST['mode'] == 'view' || $_REQUEST['mode'] == 'convert-to-customer') {

                                                                $selectedRouteID = $row_edit[0]->route_id ?? '';
                                                                $is_route_disabled = ($_REQUEST['mode'] == "view") ? 'disabled' : '';
                                                                $resultRoute = [];
                                                                if (!empty($selectedCityID)) {
                                                                    $sqlRoute = "Select * from route where city_id = " . $selectedCityID . " ORDER BY id ASC";
                                                                    $resultRoute = $ai_db->aiGetQueryObj($sqlRoute);
                                                                }
                                                            }
                                                            ?>

                                                            <div class="input-group">
                                                                <select class="form-select select2" id="route_id" name="route_id" data-selected="<?php echo ($_POST['route_id'] ?? "") ?? ($selectedRouteID ?? ""); ?>" <?php echo $is_route_disabled; ?>>
                                                                    <option value="">Select Route</option>
                                                                    <?php if ($_REQUEST['mode'] == 'edit' || $_REQUEST['mode'] == 'view' || $_REQUEST['mode'] == 'convert-to-customer') { ?>
                                                                        <?php foreach ($resultRoute as $rRoute) { ?>
                                                                            <option value="<?php echo $rRoute->id; ?>" <?php echo $selectedRouteID == $rRoute->id ? 'selected' : ''; ?>>
                                                                                <?php echo $rRoute->route_name; ?>
                                                                            </option>
                                                                        <?php } ?>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Product Image & Attachment -->
                                        <div class="card mb-4">

                                            <div class="card-header bg-light d-flex align-items-center"
                                                style="background-color: #d1d5da; padding: 10px 15px; border-bottom: 1px solid #ccc;">
                                                <h6 class="mb-0" style="margin: 0; font-size: 16px;">Contact Details:
                                                </h6>
                                            </div>

                                            <div class="card-body">
                                                <div class="row">

                                                    <!-- Shipping Address -->
                                                    <div class="col-md-3">
                                                        <label class="form-label">Shipping Address</label>
                                                        <textarea class="form-control" name="shipping_address" rows="2"
                                                            <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>><?php echo $_POST['shipping_address'] ?? ($row_edit[0]->shipping_address ?? ""); ?></textarea>
                                                    </div>

                                                    <!-- Billing Address -->
                                                    <div class="col-md-3">
                                                        <label class="form-label">Billing Address</label>
                                                        <textarea class="form-control" name="billing_address" rows="2"
                                                            <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>><?php echo $_POST['billing_address'] ??  ($row_edit[0]->billing_address ?? ""); ?></textarea>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <div class="mb-4">
                                                            <label class="form-label">Zone</label>

                                                            <?php
                                                            // Pre-select Zone ID if editing
                                                            $selectedZoneID = $_POST['zone_id'] ?? ($row_edit[0]->zone_id ?? '');

                                                            // Build the query for zones
                                                            $qry_zone = "SELECT * FROM zone WHERE 1";

                                                            // Optional filters (uncomment/add more if needed)
                                                            // if (!empty($selectedCompanyID)) {
                                                            //     $qry_zone .= " AND company_id = '$selectedCompanyID'";
                                                            // }

                                                            $qry_zone .= " ORDER BY id ASC";

                                                            // Execute query
                                                            $zone_rows = $ai_db->aiGetQueryObj($qry_zone);

                                                            // Disable dropdown if in view mode
                                                            $is_zone_disabled = ($_REQUEST['mode'] == "view") ? 'disabled' : '';
                                                            ?>

                                                            <div class="input-group">
                                                                <select class="form-select" id="zone_id" name="zone_id" <?php echo $is_zone_disabled; ?>>
                                                                    <option value="">Select Zone</option>
                                                                    <?php foreach ($zone_rows as $zone_row) {
                                                                        $selected = ($selectedZoneID == $zone_row->id) ? 'selected' : '';
                                                                    ?>
                                                                        <option value="<?php echo $zone_row->id; ?>" <?php echo $selected; ?>>
                                                                            <?php echo $zone_row->zone_name; ?>
                                                                        </option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <!-- Pincode -->
                                                    <div class="col-md-3">
                                                        <label class="form-label">Pincode</label>
                                                        <input type="text" class="form-control" name="pincode" value="<?php echo $_POST['pincode'] ?? ($row_edit[0]->pincode ?? ""); ?>"
                                                            placeholder="Enter Pincode"
                                                            minlength="6" maxlength="6"
                                                            pattern="[1-9][0-9]{5}"
                                                            title="Please enter a valid 6-digit pincode"
                                                            <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>>
                                                        <div class="invalid-feedback">
                                                            Please enter a valid 6-digit pincode.
                                                        </div>
                                                    </div>

                                                    <!-- Email -->
                                                    <div class="col-md-3">
                                                        <label class="form-label">Email</label>
                                                        <input type="email" class="form-control" name="email" value="<?php echo $_POST['email'] ?? ($row_edit[0]->email ?? ""); ?>"
                                                            placeholder="Enter Email"
                                                            <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>>
                                                    </div>

                                                    <!-- CC Email -->
                                                    <div class="col-md-3">
                                                        <label class="form-label">CC Email</label>
                                                        <input type="email" class="form-control" name="cc_email" value="<?php echo $_POST['cc_email'] ?? ($row_edit[0]->cc_email ?? ''); ?>"
                                                            placeholder="Enter CC Email"
                                                            <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>>
                                                    </div>

                                                    <!-- GST Number -->
                                                    <div class="col-md-3">
                                                        <label class="form-label">GST Number</label>
                                                        <input type="text" class="form-control" name="gst_no" value="<?php echo $_POST['gst_no'] ?? ($row_edit[0]->gst_no ?? ""); ?>"
                                                            placeholder="Enter GST Number" maxlength="15"
                                                            pattern="^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$"
                                                            <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>>
                                                        <div class="invalid-feedback">
                                                            Please enter a valid 15-character GST number.
                                                        </div>
                                                    </div>

                                                    <!-- Select Price List -->
                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Select Price List</label>

                                                            <?php
                                                            $selectedPriceListID = $_POST['price_list_id'] ?? ($row_edit[0]->pricelist_id ?? '');
                                                            $is_price_list_disabled = ($_REQUEST['mode'] == "view") ? 'disabled' : '';

                                                            $sqlPriceList = "SELECT * FROM pricelist where is_deleted = 'No' and is_active = 'Active' order by id desc";
                                                            $resultPriceList = $ai_db->aiGetQueryObj($sqlPriceList);
                                                            ?>

                                                            <select class="form-select" name="price_list_id" <?php echo $is_price_list_disabled; ?>>
                                                                <option value="">Select Price List</option>
                                                                <?php foreach ($resultPriceList as $rowPriceList) { ?>
                                                                    <option value="<?php echo $rowPriceList->id; ?>" <?php echo ($selectedPriceListID == $rowPriceList->id) ? 'selected' : ''; ?>>
                                                                        <?php echo $rowPriceList->price_list_name; ?>
                                                                    </option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ******************* -->
                                        <div class="card mb-4">
                                            <div class="card-header bg-light d-flex align-items-center"
                                                style="background-color: #d1d5da; padding: 10px 15px; border-bottom: 1px solid #ccc;">
                                                <h6 class="mb-0" style="margin: 0; font-size: 16px;">Extra
                                                    Information</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row g-3">
                                                    <!-- Select Company -->
                                                    <div class="col-md-3">
                                                        <div class="mb-4">
                                                            <label class="form-label">Company</label>
                                                            <span class="text-danger">*</span>
                                                            <?php
                                                            // Fetch companies
                                                            $qrys = "SELECT * FROM company ORDER BY id ASC";
                                                            $rows = $ai_db->aiGetQueryObj($qrys);

                                                            // Check if only one company exists
                                                            $singleCompany = (count($rows) === 1) ? $rows[0] : null;

                                                            // Get selected company ID (if editing)
                                                            $selectedCompanyID = $_POST['company_id'] ?? ($row_edit[0]->company_id ?? '');
                                                            ?>

                                                            <select class="form-select" id="company_id" name="company_id" data-parsley-required="true" required
                                                                <?php if ($_REQUEST['mode'] == "view" || $singleCompany) {
                                                                    echo 'disabled';
                                                                } ?>>

                                                                <option value="">Select Company</option>
                                                                <?php foreach ($rows as $mcrow) {
                                                                    $selected = ($selectedCompanyID == $mcrow->id || ($singleCompany && $singleCompany->id == $mcrow->id)) ? 'selected' : '';
                                                                ?>
                                                                    <option value="<?php echo $mcrow->id; ?>" <?php echo $selected; ?>>
                                                                        <?php echo $mcrow->company_name; ?>
                                                                    </option>
                                                                <?php } ?>
                                                            </select>

                                                            <div class="invalid-feedback">Please select the Company Name</div>
                                                        </div>
                                                    </div>

                                                    <?php
                                                    // Get selected team person ID (for edit mode)
                                                    $selectedIndustryTypeID = $_POST['type_of_industry_id'] ?? ($row_edit[0]->type_of_industry_id ?? '');
                                                    ?>
                                                    <div class="col-md-3">
                                                        <div class="mb-4">
                                                            <label class="form-label">Type of Industry</label>
                                                            <div class="input-group">
                                                                <select class="form-select" id="type_of_industry_id" name="type_of_industry_id" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                                    <option value="">Select Industry</option>
                                                                    <!-- Industry options will be loaded via AJAX -->
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Select Team Person -->
                                                    <?php
                                                    // Get selected team person ID (for edit mode)
                                                    $selectedTeamPersonID = $_POST['team_person_id'] ?? ($row_edit[0]->team_person_id ?? '');
                                                    ?>

                                                    <div class="col-md-3">
                                                        <div class="mb-3">
                                                            <label class="form-label">Select Team Person</label>
                                                            <select class="form-select" name="team_person_id" id="team_person_id">
                                                                <option value="">Select Team Person</option>
                                                            </select>
                                                        </div>
                                                    </div>


                                                    <div class="col-md-3">
                                                        <div class="mb-4">
                                                            <label class="form-label">Company Type</label>

                                                            <?php
                                                            // Get the selected company_type_id if available
                                                            $selectedCompanyTypeID = !empty($_POST['company_type_id'])
                                                                ? $_POST['company_type_id']
                                                                : (!empty($row_edit[0]->company_type_id)
                                                                    ? $row_edit[0]->company_type_id
                                                                    : $row_edit[0]->type_of_company_id);

                                                            // Disable dropdown if mode is view
                                                            $is_company_type_disabled = ($_REQUEST['mode'] == "view") ? 'disabled' : '';
                                                            ?>

                                                            <div class="input-group">
                                                                <select class="form-select" id="company_type_id" name="company_type_id" <?php echo $is_company_type_disabled; ?>>
                                                                    <option value="">Select Company Type</option>
                                                                    <!-- Options will be populated via AJAX -->
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>


                                                    <!-- PAN Number -->
                                                    <div class="col-md-3">
                                                        <label class="form-label">PAN Number</label>
                                                        <input type="text" class="form-control" name="pan_number" value="<?php echo $_POST['pan_number'] ?? ($row_edit[0]->pan_number ?? ""); ?>"
                                                            <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>>
                                                    </div>

                                                    <!-- Cash Discount -->
                                                    <div class="col-md-3">
                                                        <label class="form-label">Cash Discount (in %)</label>
                                                        <input type="number"
                                                            class="form-control"
                                                            name="cash_discount"
                                                            value="<?php echo  $_POST['cash_discount'] ?? ($row_edit[0]->cash_discount ?? ""); ?>"
                                                            min="0"
                                                            max="100"
                                                            step="0.01"
                                                            <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>>
                                                    </div>

                                                    <!-- Additional Discount -->
                                                    <div class="col-md-3">
                                                        <label class="form-label">Additional Discount (in %)</label>
                                                        <input type="number"
                                                            class="form-control"
                                                            name="additional_discount"
                                                            value="<?php echo $_POST['additional_discount'] ?? ($row_edit[0]->additional_discount ?? ""); ?>"
                                                            min="0"
                                                            max="100"
                                                            step="0.01"
                                                            <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>>
                                                    </div>

                                                    <!-- Birth Date -->
                                                    <div class="col-md-3">
                                                        <label class="form-label">Birth Date</label>
                                                        <input type="date"
                                                            class="form-control"
                                                            name="birth_date"
                                                            value="<?php echo !empty($_POST['birth_date'])
                                                                        ? $_POST['birth_date']
                                                                        : (!empty($row_edit[0]->birth_date)
                                                                            ? $row_edit[0]->birth_date
                                                                            : $row_edit[0]->customer_birthdate); ?>"
                                                            max="<?php echo date('Y-m-d'); ?>"
                                                            <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>>
                                                    </div>


                                                    <!-- Latitude -->
                                                    <div class="col-md-3">
                                                        <label class="form-label">Latitude</label>
                                                        <input type="text" class="form-control" name="latitude" value="<?php echo $_POST['latitude'] ?? ($row_edit[0]->latitude ?? ""); ?>"
                                                            placeholder="Enter Latitude"
                                                            <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>>
                                                    </div>

                                                    <!-- Longitude -->
                                                    <div class="col-md-3">
                                                        <label class="form-label">Longitude</label>
                                                        <input type="text" class="form-control" name="longitude" value="<?php echo $_POST['longitude'] ?? ($row_edit[0]->longitude ?? ""); ?>"
                                                            placeholder="Enter Longitude"
                                                            <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>>
                                                    </div>

                                                    <div class="col-md-3">
                                                        <label class="form-label">Remarks</label>
                                                        <input type="text" class="form-control" name="other" value="<?php echo $_POST['other'] ?? ($row_edit[0]->other ?? ""); ?>"
                                                            placeholder="Enter Remarks"
                                                            <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>>
                                                    </div>

                                                    <!-- Image Upload -->
                                                    <div class="col-md-3">
                                                        <label for="cover_image" class="form-label">Select Image </label>

                                                        <?php
                                                        $mode = $_GET['mode'];
                                                        $existingImage = !empty($row_edit[0]->image);
                                                        $isRequired = ($mode == 'add' || ($mode == 'edit' && !$existingImage)) ? 'required data-parsley-required="true"' : '';
                                                        ?>

                                                        <input type="file" name="cover_image" id="cover_image" value="<?php echo $_POST['cover_image']; ?>" class="form-control">


                                                        <?php if ($existingImage) { ?>
                                                            <img src="<?php echo $imageUrl1 . $row_edit[0]->image; ?>" width="200" class="mt-2">
                                                        <?php } ?>

                                                        <input type="hidden" name="old_file_name" id="old_file_name" value="<?php echo $row_edit[0]->image ?>" />

                                                        <div class="invalid-feedback">Please select an image.</div>
                                                    </div>

                                                    <!-- Submit and Back Buttons -->
                                                    <div class="col-md-12 text-end">
                                                        <?php if ($_REQUEST['mode'] == 'view') { ?>
                                                            <a href="<?php echo $pageUrl; ?>"
                                                                class="btn btn-danger">Back</a>
                                                        <?php } else { ?>
                                                            <button class="btn btn-primary" type="submit"
                                                                name="btn_submit">Submit</button>
                                                            <a href="<?php echo $pageUrl; ?>"
                                                                class="btn btn-danger">Back</a>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php } else { ?>
                        <div class="card">
                            <div class="card-header d-flex align-items-center justify-content-between" style="padding: 10px 15px;">
                                <h6 class="card-title mb-0"> <?php echo $page_nm; ?> Filter </h6>
                                <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="<?php echo $isFilterApplied ? 'true' : 'false'; ?>" aria-controls="filterCollapse">
                                    <i class="fa-solid fa-filter"></i>
                                </button>
                            </div>

                            <div class="collapse <?php echo $isFilterApplied ? 'show' : ''; ?>" id="filterCollapse">
                                <div class="card-body">
                                    <form method="POST" class="mb-3">
                                        <div class="row align-items-end g-2">

                                            <div class="col-md-3">
                                                <label for="customer_type_id" class="form-label fw-bold">Select Customer Type</label>
                                                <select name="customer_type_id" id="customer_type_id" class="form-select select2 table_filter">
                                                    <option value="">Select Customer Type</option>
                                                    <?php
                                                    $selectedCustomerTypeId = $_POST["customer_type_id"] ?? '';

                                                    foreach ($customerTypes as $type) {
                                                        $selected = ($selectedCustomerTypeId == $type->id) ? "selected" : "";
                                                        echo "<option value='{$type->id}' {$selected}>{$type->customer_type}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <div class="col-md-3">
                                                <label for="team_person_type_id" class="form-label fw-bold">Select Team Person Name</label>
                                                <select name="team_person_type_id" id="team_person_type_id" class="form-select select2 table_filter">
                                                    <option value="">Select Team Person Name</option>
                                                    <?php
                                                    $selectedTeamPersonTypeId = $_POST["team_person_type_id"] ?? '';

                                                    foreach ($teamPersonTypeResult as $type) {
                                                        $selected = ($selectedTeamPersonTypeId == $type->id) ? "selected" : "";
                                                        echo "<option value='{$type->id}' {$selected}>{$type->team_person_type_name}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <!-- Country Filter -->
                                            <div class="col-md-3">
                                                <label for="country_id" class="form-label fw-bold">Select Country</label>
                                                <select name="country_id" id="country_id" class="form-select select2 table_filter">
                                                    <option value="0">Select Country</option>
                                                    <?php
                                                    $selectedCountry = $_POST["country_id"];
                                                    $countryQuery = "SELECT id, country_name FROM country";
                                                    $countryResult = $ai_db->aiGetQueryObj($countryQuery);
                                                    foreach ($countryResult as $country) {
                                                        $selected = ($selectedCountry == $country->id) ? "selected" : "";
                                                        echo "<option value='{$country->id}' {$selected}>{$country->country_name}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <!-- State Filter -->
                                            <div class="col-md-3">
                                                <label for="state_id" class="form-label fw-bold">Select State</label>
                                                <select name="state_id" id="state_id" class="form-select select2 table_filter" disabled>
                                                    <option value="">Select State</option>
                                                </select>
                                            </div>

                                            <!-- City Filter -->
                                            <div class="col-md-3">
                                                <label for="city_id" class="form-label fw-bold">Select City</label>
                                                <select name="city_id" id="city_id" class="form-select select2 table_filter" disabled>
                                                    <option value="">Select City</option>
                                                </select>
                                            </div>

                                            <!-- Route Filter -->
                                            <div class="col-md-3">
                                                <label for="route_id" class="form-label fw-bold">Select Route</label>
                                                <select name="route_id" id="route_id" class="form-select select2 table_filter" disabled>
                                                    <option value="">Select Route</option>
                                                </select>
                                            </div>



                                            <!-- Filter and Reset Buttons -->
                                            <div class="col-md-auto d-flex gap-2">
                                                <!-- <button type="submit" name="filter" class="btn btn-primary">
                                                    <i class="fas fa-filter"></i> Filter
                                                </button> -->
                                                <a href="customer_crud.php?filter=open" class="btn btn-secondary">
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
                                        <h5 class="card-title mb-0"><?php echo $page_nm; ?></h5>

                                        <?php if (@$_REQUEST['mode'] != 'add') { ?>
                                            <div class="d-flex justify-content-end ">

                                                <div class="mb-0 m-1">
                                                    <input type="text" id="search-box" class="form-control" placeholder="Search...">
                                                </div>

                                                <!-- Start - Action's -->
                                                <button type="button" class="btn btn-success m-1 dropdown-toggle" id="dropdownActions" data-bs-toggle="dropdown" aria-expanded="false" style="display: none;"> <i class="mdi mdi-cog"></i> Action's </button>
                                                <div class="dropdown-menu" data-popper-placement="bottom-start" style="position: absolute; inset: 0px auto auto 0px; margin: 0px; transform: translate3d(0px, 41.6px, 0px);" aria-labelledby="dropdownActions">
                                                    <a class="dropdown-item" href="#" onclick="return assignToModal();">Assign to Team</a>
                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                        <a id="delete_all" class="dropdown-item" href="#">Delete All</a>
                                                    <?php } ?>
                                                </div>
                                                <!-- End - Action's -->

                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                    <!-- <a id="delete_all" class="btn btn-danger m-1 d-none">
                                                        <i class="mdi mdi-trash-can"></i>
                                                    </a> -->
                                                <?php } ?>

                                                <?php if ($flag == 'vendor') { ?>
                                                    <!-- ✅ New Button for Vendor -->
                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag')) { ?>
                                                        <button type="button" class="btn btn-success m-1"
                                                            onclick="window.location.href='customer_crud.php?mode=add&flag=vendor';">
                                                            <i class="mdi mdi-account-plus"></i> Add Vendor
                                                        </button>
                                                    <?php } ?>

                                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <?php
                                                } else { ?>
                                                        <!-- ✅ Existing Button for Customer (No Change) -->
                                                        <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag')) { ?>
                                                            <button type="button" class="btn btn-success m-1 dropdown-toggle"
                                                                id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="mdi mdi-account-plus"></i> Add New
                                                            </button>
                                                        <?php } ?>

                                                        <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag')) { ?>
                                                            <a href="import_customer.php" class="btn btn-success m-1">
                                                                <i class="mdi mdi-download"></i> Import Customer
                                                            </a>
                                                        <?php } ?>

                                                        <script>
                                                            <?php /* document.getElementById("filterButton").addEventListener("click", function() {
                                                                var filterForm = document.getElementById("filterFormContainer");
                                                                if (filterForm.style.display === "none" || filterForm.style.display === "") {
                                                                    filterForm.style.display = "block"; // Show form
                                                                } else {
                                                                    filterForm.style.display = "none"; // Hide form
                                                                }
                                                            }); */ ?>
                                                        </script>

                                                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                            <?php
                                                            $qry = "SELECT * FROM customer_type WHERE status = 'Active' AND is_deleted = 'No' ORDER BY id ASC";
                                                            $customerTypes = $ai_db->aiGetQueryObj($qry);

                                                            if (!empty($customerTypes)) {
                                                                foreach ($customerTypes as $type) {
                                                                    $slug = strtolower(str_replace(' ', '', $type->customer_type));
                                                                    $slug_id = strtolower(str_replace(' ', '', $type->id));
                                                            ?>
                                                                    <li>
                                                                        <a href="customer_crud.php?mode=add&type=<?php echo $slug; ?>&type_id=<?php echo $slug_id; ?>"
                                                                            class="dropdown-item customer_type_option"
                                                                            data-type="<?php echo $slug; ?>">
                                                                            Add <?php echo $type->customer_type; ?>
                                                                        </a>
                                                                    </li>
                                                            <?php
                                                                }
                                                            } else {
                                                                echo '<li><a class="dropdown-item text-danger">No Customer Types Found</a></li>';
                                                            }
                                                            ?>
                                                        </ul>
                                                    <?php } ?>
                                            </div>
                                        <?php } ?>
                                    </div>


                                    <div class="card-body">
                                        <div id="example_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                                            <div class="row">
                                                <div class="col-sm-12 col-md-6"></div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-12 table-responsive">
                                                    <table id="customer_table" class="table table-bordered nowrap table-striped align-middle dataTable no-footer dtr-inline" style="width: 100%;">
                                                        <thead>
                                                            <tr style="background-color: #f9f9f9;">
                                                                <th style="width: 20px; text-align: center;">
                                                                    <div class="form-check" style="margin: 0; display: flex; justify-content: center;">
                                                                        <input class="form-check-input fs-base" type="checkbox" id="select_all" value="" style="cursor: pointer;">
                                                                    </div>
                                                                </th>
                                                                <th style="text-align: center; font-weight: bold;">Action</th>

                                                                <th style="text-align: center; font-weight: bold;">Sr No.</th>
                                                                <!-- <th style="text-align: center; font-weight: bold;">Company Name</th> -->
                                                                <th style="text-align: center; font-weight: bold;">Customer Type</th>
                                                                <th style="text-align: center; font-weight: bold;">Customer Details</th>
                                                                <th style="text-align: center; font-weight: bold;">Price List</th>
                                                                <th style="text-align: center; font-weight: bold;">Team Person Name</th>
                                                                <th style="text-align: center; font-weight: bold;">Client Code</th>
                                                                <th style="text-align: center; font-weight: bold;">Mobile No.</th>
                                                                <th style="text-align: center; font-weight: bold;">Country</th>
                                                                <th style="text-align: center; font-weight: bold;">State</th>
                                                                <th style="text-align: center; font-weight: bold;">City</th>
                                                                <th style="text-align: center; font-weight: bold;">Route</th>
                                                                <th style="text-align: center; font-weight: bold;">Pincode</th>
                                                                <th style="text-align: center; font-weight: bold;">Customer Create Date</th>
                                                                <th style="text-align: center; font-weight: bold;">Status</th>

                                                            </tr>
                                                        </thead>
                                                        <tbody></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <!--end col-->
                        </div>
                        <!--end row-->
                    <?php } ?>
                </div>
                <!-- container-fluid -->
            </div>
            <!-- main-content -->
            <!-- End Page-content -->
            <?php include("include/footer.php"); ?>
        </div>
        <!-- end main content-->
    </div>

    <div class="modal fade" id="assignToModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Assign To Team</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <form id="assignToForm">
                        <input type="hidden" name="customer_ids" id="customer_ids">
                        <div class="row">
                            <!-- Company Name -->
                            <div class="mb-3 col-6">
                                <label class="form-label">Select Team Person</label>
                                <select class="form-select" id="assign_team_person_id" name="assign_team_person_id" required <?= $isDisabled; ?>>
                                    <option value="">Select Team Person</option>
                                    <?php foreach ($teamPersonTypeResult as $teamPerson) {
                                        $selected = ($selectedCompanyID == $teamPerson->id || ($singleCompany && $singleCompany->id == $teamPerson->id)) ? 'selected' : '';
                                    ?>
                                        <option value="<?= $teamPerson->id; ?>" <?= $selected; ?>><?= $teamPerson->team_person_type_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="add_assign">Assign to</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addFollowupModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Add Followup</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <form id="followupForm">
                        <input type="hidden" name="customer_id" id="customer_id">
                        <input type="hidden" name="follow_up_type" id="follow_up_type" value="customer">

                        <div class="row">
                            <!-- Company Name -->

                            <?php
                            $qryCompany = "SELECT * FROM company ORDER BY id ASC";
                            $rowCompany = $ai_db->aiGetQueryObj($qryCompany);
                            ?>

                            <input type="hidden" name="company_id" id="company_id" value="<?php echo $rowCompany[0]->id ?>">

                            <!-- Follow-up Reminder Date -->
                            <div class="mb-3 col-6">
                                <label class="form-label">Follow-up Reminder Date <span class="text-danger">*</span></label>
                                <input value="<?= date('Y-m-d H:i'); ?>" type="datetime-local" class="form-control" name="followup_reminder_date" id="followup_reminder_date" min="<?= date('Y-m-d'); ?>">
                            </div>

                            <!-- Follow-up Remark -->
                            <div class="mb-3 col-6">
                                <label class="form-label">Follow-up Remark <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="followup_remark" id="followup_remark"></textarea>
                            </div>

                            <!-- Follow-up Through -->
                            <div class="mb-3 col-6">
                                <label class="form-label">Follow-up Through <span class="text-danger">*</span></label>
                                <select class="form-select" name="followup_through" id="followup_through">
                                    <option value="">Select Follow-up Through</option>
                                    <option value="Call">Call</option>
                                    <option value="SMS">SMS</option>
                                    <option value="Email">Email</option>
                                </select>
                            </div>

                            <!-- Follow-up Status -->
                            <div class="mb-3 col-6">
                                <label class="form-label">Follow-up Status <span class="text-danger">*</span></label>
                                <select class="form-select followup_status_id" name="followup_status_id" id="followup_status_id">
                                    <option value="">Select Follow-up Status</option>
                                    <?php
                                    $qryFollowupStatus = "SELECT * FROM followup_status WHERE is_deleted = 'No' and status = 'Active'";
                                    $rowFollowupStatus = $ai_db->aiGetQueryObj($qryFollowupStatus);
                                    foreach ($rowFollowupStatus as $followupStatus) {
                                    ?>
                                        <option value="<?php echo $followupStatus->id; ?>"><?php echo $followupStatus->followup_status_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="mb-3 col-6">
                                <label class="form-label">Select Team Person</label>
                                <select class="form-select followup_inquiry_assigned_to_id" id="followup_inquiry_assigned_to_id" name="followup_inquiry_assigned_to_id">
                                    <option value="">Select Team Person</option>
                                    <?php
                                    $teamPersonTypeQuery = "SELECT id, team_person_type_name FROM team_person";
                                    $teamPersonTypeResult = $ai_db->aiGetQueryObj($teamPersonTypeQuery);
                                    foreach ($teamPersonTypeResult as $teamPerson) {
                                    ?>
                                        <option value="<?= $teamPerson->id; ?>"><?= $teamPerson->team_person_type_name; ?></option>
                                    <?php } ?>
                                </select>
                                <div class="mt-3">
                                    <input class="form-check-input fs-base" type="checkbox" id="checkbox_inquiry_assigned_to_id" name="checkbox_inquiry_assigned_to_id" value="1" style="cursor: pointer;">
                                    <label for="checkbox_inquiry_assigned_to_id" class="form-label">follow up with Customer assign for team person</label>
                                </div>

                            </div>

                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="add_followup">Add Followup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <?php include("include/js.php"); ?>
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>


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

            $('#assignToModal').on('shown.bs.modal', function() {
                $('#assign_team_person_id').select2({
                    dropdownParent: $('#assignToModal'),
                    width: '100%'
                });
            });

            $('#addFollowupModal').on('shown.bs.modal', function() {
                $('#followup_through').select2({
                    dropdownParent: $('#addFollowupModal'),
                    width: '100%'
                });

                $('.followup_status_id').select2({
                    dropdownParent: $('#addFollowupModal'),
                    width: '100%'
                });

                $('.followup_inquiry_assigned_to_id').select2({
                    dropdownParent: $('#addFollowupModal'),
                    width: '100%'
                });
            });


        });
    </script>

    <!-- <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script> -->
    <script>
        $(document).ready(function() {
            $('#whatsapp_no').on('input blur', function() {
                const $input = $(this);
                const value = $input.val().trim();
                const minLength = '<?php echo $minMobileLength; ?>';
                const maxLength = '<?php echo $maxMobileLength; ?>';
                const isReadonly = $input.prop('readonly');
                const $feedback = $input.closest('.input-group').find('.invalid-feedback');

                if (isReadonly) {
                    $input.removeClass('is-invalid is-valid');
                    $feedback.text('');
                    return;
                }

                // Validation logic
                if (!/^\d+$/.test(value)) {
                    $input.addClass('is-invalid').removeClass('is-valid');
                    $feedback.text('Only numeric digits are allowed.');
                } else if (value.length < minLength) {
                    $input.addClass('is-invalid').removeClass('is-valid');
                    $feedback.text(`Number must be at least ${minLength} digits.`);
                } else if (value.length > maxLength) {
                    $input.addClass('is-invalid').removeClass('is-valid');
                    $feedback.text(`Number must not exceed ${maxLength} digits.`);
                } else {
                    $input.removeClass('is-invalid').addClass('is-valid');
                    $feedback.text('');
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            let company_id = "<?php echo COMPANY_ID; ?>";

            var table = $('#customer_table').DataTable({
                "serverSide": true,
                "processing": true,
                "searching": false,
                ajax: {
                    url: site_url + 'ajax/customer_ajax.php',
                    type: 'POST',
                    data: function(d) {
                        d.callFrom = 'web';
                        d.company_id = company_id;
                        d.team_person_type_id = $("#team_person_type_id").val();
                        d.customer_type_id = $("#customer_type_id").val();
                        d.country_id = $("#country_id").val();
                        d.state_id = $("#state_id").val();
                        d.city_id = $("#city_id").val();
                        d.route_id = $("#route_id").val();
                        d.action = 'paginate';
                        d.custom_search = $('#search-box').val();
                    },
                },
                columns: [{
                        data: 'checkbox'
                    },
                    {
                        data: 'action'
                    },
                    {
                        data: 'id'
                    },
                    // {
                    //     data: 'company_name'
                    // },
                    {
                        data: 'customer_type'
                    },
                    {
                        data: 'customer_details'
                    },
                    {
                        data: 'price_list'
                    },
                    {
                        data: 'team_person_name'
                    },
                    {
                        data: 'client_code'
                    },
                    {
                        data: 'mobile_no'
                    },
                    {
                        data: 'country'
                    },
                    {
                        data: 'state'
                    },
                    {
                        data: 'city'
                    },
                    {
                        data: 'route'
                    },
                    {
                        data: 'pincode'
                    },
                    {
                        data: 'created_date'
                    },
                    {
                        data: 'status'
                    },
                ],
                "pageLength": 10,
                "ordering": false,
                "dom": '<"top"rt<"bottom"<"row"<"col-sm-6"l><"col-sm-6"p>><"clear">><"info-row"i>>',
            });

            $('#search-box').on('keyup', function() {
                table.search(this.value).draw();
            });

            // jQuery(document).on('change', 'select', function(event) {
            //     console.log("on change");
            //     event.preventDefault();
            //     table.draw();
            // });
            jQuery(document).on('change', '.table_filter', function(e) {
                e.preventDefault();
                console.log("Filter changed");

                // Make sure your DataTable instance is properly referenced
                if (typeof table !== 'undefined') {
                    table.draw();
                } else {
                    console.warn('DataTable instance "table" not found.');
                }
            });


            $(document).on('change', '#select_all, input[name="checked_id[]"]', function() {
                let checkedValues = $('input[name="checked_id[]"]:checked').map(function() {
                    return $(this).val();
                }).get(); // Get array of values

                // Check if any checkbox is checked
                if (checkedValues.length > 0) {
                    $('#dropdownActions').show(); // or use .removeClass('d-none') if it's hidden with Bootstrap
                } else {
                    $('#dropdownActions').hide(); // or use .addClass('d-none')
                }

                // Set the values into the modal's hidden input
                $('#checked_ids').val(checkedValues.join(',')); // comma-separated
            });

            /** Assign Team Person to Customer - Start */
            $('#add_assign').click(function() {
                // Proceed with your AJAX or form submission here
                let formData = $('#assignToForm').serialize();

                $.ajax({
                    url: '<?php echo SITE_URL; ?>api/assign_team_person.php', // Change this to your actual PHP route
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        console.log("response 1831", response);
                        if (response && response?.message) {
                            // alert(response?.message);
                            if (response?.statusCode == "200") {
                                toastr.success(response?.message, "Update");
                            } else {
                                toastr.error(response?.message, "Error");
                            }
                        }
                        // Full reset version
                        $('#assignToForm')[0].reset();
                        $('#assignToModal').modal('hide');
                        // Optionally reload or update your table/list
                        table.draw();
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        // alert('Something went wrong. Please try again.');
                        table.draw();
                    }
                });
            });
            /** Assign Team Person to Customer - End*/
        });
    </script>


    <script>
        document.querySelector("form").addEventListener("submit", function() {
            document.getElementById("company_id").disabled = false;
        });
    </script>

    <script>
        $(document).ready(function() {

            function loadTeamPersons(company_id = '') {
                $.ajax({
                    url: 'fetch_team_persons.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        company_id: company_id
                    },
                    success: function(response) {
                        let selectedId = "<?php echo $selectedTeamPersonID ?? ''; ?>";
                        $('#team_person_id').html('<option value="">Select Team Person</option>');
                        $.each(response, function(index, person) {
                            let selected = (person.id == selectedId) ? 'selected' : '';
                            $('#team_person_id').append('<option value="' + person.id + '" ' + selected + '>' + person.team_person_type_name + '</option>');
                        });
                    }
                });
            }

            function loadIndustryTypes(company_id = '') {
                $.ajax({
                    url: 'fetch_industry_types.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        company_id: company_id
                    },
                    success: function(response) {
                        let selectedId = "<?php echo $selectedIndustryTypeID ?? ''; ?>";
                        $('#type_of_industry_id').html('<option value="">Select Industry</option>');
                        $.each(response, function(index, item) {
                            let selected = (item.id == selectedId) ? 'selected' : '';
                            $('#type_of_industry_id').append('<option value="' + item.id + '" ' + selected + '>' + item.industry_name + '</option>');
                        });
                    }
                });
            }

            function loadCompanyTypes(company_id = '') {
                $.ajax({
                    url: 'fetch_company_types.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        company_id: company_id
                    },
                    success: function(response) {
                        let selectedId = "<?php echo $selectedCompanyTypeID ?? ''; ?>";
                        $('#company_type_id').html('<option value="">Select Company Type</option>');
                        $.each(response, function(index, type) {
                            let selected = (type.id == selectedId) ? 'selected' : '';
                            $('#company_type_id').append('<option value="' + type.id + '" ' + selected + '>' + type.company_type_name + '</option>');
                        });
                    }
                });
            }

            // Initial load
            let selectedCompanyId = $('#company_id').val();
            loadTeamPersons(selectedCompanyId);
            loadIndustryTypes(selectedCompanyId);
            loadCompanyTypes(selectedCompanyId);

            // On company change
            $('#company_id').change(function() {
                let newCompanyId = $(this).val();
                loadTeamPersons(newCompanyId);
                loadIndustryTypes(newCompanyId);
                loadCompanyTypes(newCompanyId);
            });
        });
    </script>

    <?php if (!empty($duplicateError)) { ?>
        <script type="text/javascript">
            $(document).ready(function() {
                toastr.options = {
                    "closeButton": true,
                    "progressBar": true,
                    "positionClass": "toast-top-right"
                };
                toastr.error('<?php echo $duplicateError; ?>', 'Error');
                setTimeout(function() {
                    // window.history.back();
                }, 3000);
            });
        </script>
    <?php } ?>
    <?php
    if ($_GET['mode'] == "add") {
        include("ajax/ajax_country_state_city.php");
    }
    ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const form = document.getElementById('customerForm');

            const customerNameInput = document.querySelector('input[name="customer_name"]');
            const contactPersonInput = document.querySelector('input[name="contact_person_name"]');
            const mobileNoInput = document.querySelector('input[name="mobile_no"]');
            const whatsappNoInput = document.querySelector('input[name="whatsapp_no"]');
            const addressLine1Input = document.querySelector('textarea[name="address_line1"]');
            const clientCodeInput = document.querySelector('input[name="client_code"]');

            form.addEventListener('submit', function(e) {

                // Trim and validate values
                const customerName = customerNameInput.value.trim();
                const contactPerson = contactPersonInput.value.trim();
                const mobileNo = mobileNoInput.value.trim();
                const whatsappNo = whatsappNoInput.value.trim();
                const addressLine1 = addressLine1Input.value.trim();
                const clientCode = clientCodeInput.value.trim();

                // 1. Validate Customer Name
                if (customerName === '') {
                    e.preventDefault();
                    toastr.error('Please enter the Customer Name', 'Validation');
                    customerNameInput.focus();
                    return;
                }

                // 2. Validate Contact Person Name
                if (contactPerson === '') {
                    e.preventDefault();
                    toastr.error('Please enter the Contact Person Name', 'Validation');
                    contactPersonInput.focus();
                    return;
                }

                // 3. Validate Mobile No
                if (mobileNo === '') {
                    e.preventDefault();
                    toastr.error('Please enter the Mobile Number', 'Validation');
                    mobileNoInput.focus();
                    return;
                }


                // 4. Validate Whatsapp No (optional)
                if (whatsappNo !== '' && !/^[0-9]{10}$/.test(whatsappNo)) {
                    e.preventDefault();
                    toastr.error('Please enter a valid 10-digit Whatsapp Number', 'Validation');
                    whatsappNoInput.focus();
                    return;
                }

                // 5. Validate Address Line 1
                if (addressLine1 === '') {
                    e.preventDefault();
                    toastr.error('Please enter Address Line 1', 'Validation');
                    addressLine1Input.focus();
                    return;
                }

                // 6. Validate Client Code
                if (clientCode === '') {
                    e.preventDefault();
                    toastr.error('Please enter Client Code', 'Validation');
                    clientCodeInput.focus();
                    return;
                }

            });
        });
    </script>


    <script>
        $(document).ready(function() {

            // Fetch customer type from hidden input on page load
            var customerType = $('#customer_type_input_id').val();
            toggleFields(customerType);

            // Optional: if customer type changes dynamically (if you have a select box in add/edit form)
            $('#customer_type_input_id').on('change', function() {
                var type = $(this).val();
                toggleFields(type);
            });

            // Function to toggle fields based on customer type
            function toggleFields(type) {
                // Hide both fields initially
                $('#super_stockiest_field').hide();
                $('#distributor_field').hide();

                if (type === '2') {
                    // Distributor belongs to a Super Stockiest, so show Super Stockiest field
                    $('#super_stockiest_field').show();

                } else if (type === '3') {
                    // Dealer belongs to a Distributor and Super Stockiest
                    $('#super_stockiest_field').show();
                    $('#distributor_field').show();

                } else if (type === '1') {
                    // Super Stockiest doesn't need either field
                    $('#super_stockiest_field').hide();
                    $('#distributor_field').hide();
                } else {
                    // In case no type is found (extra fallback)
                    $('#super_stockiest_field').hide();
                    $('#distributor_field').hide();
                }
            }

        });
    </script>


    <script>
        const mobileInput = document.querySelector('input[name="mobile_no"]');
        const whatsappInput = document.querySelector('input[name="whatsapp_no"]');
        const sameAsMobileCheckbox = document.getElementById('same_as_mobile');
        $(document).on("change", 'input[name="mobile_no"]', function() {
            if (sameAsMobileCheckbox.checked) {
                syncMobileToWhatsapp();
            }
        });

        function syncMobileToWhatsapp() {
            whatsappInput.value = mobileInput.value;
        }
        document.addEventListener("DOMContentLoaded", function() {

            const mobileInput = document.querySelector('input[name="mobile_no"]');
            const whatsappInput = document.querySelector('input[name="whatsapp_no"]');
            const sameAsMobileCheckbox = document.getElementById('same_as_mobile');

            sameAsMobileCheckbox.addEventListener('change', function() {

                if (this.checked) {
                    // Copy mobile no to whatsapp no
                    whatsappInput.value = mobileInput.value;
                    whatsappInput.setAttribute('readonly', true);

                    // Optional: if mobile number changes after checked, update whatsapp no automatically
                    mobileInput.addEventListener('input', syncMobileToWhatsapp);
                } else {
                    // Allow manual input again
                    whatsappInput.removeAttribute('readonly');
                    mobileInput.removeEventListener('input', syncMobileToWhatsapp);
                }

            });

            function syncMobileToWhatsapp() {
                whatsappInput.value = mobileInput.value;
            }

        });
    </script>

    <script>
        $(document).ready(function() {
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
                                    company_type: 'company_type',
                                    checkbox_value: checkbox_value
                                },
                                success: function(response) {
                                    toastr.success("Record Deleted Successfully!", "Deleted");

                                    setTimeout(function() {
                                        window.location.href = "<?php echo $pageUrl; ?>";
                                    }, 1500);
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

    <script type="text/javascript">
        function addFollowup(customer_id) {
            $('#addFollowupModal').modal('show');
            $('#customer_id').val(customer_id);
        }

        function assignToModal() {
            let checkedValues = $('input[name="checked_id[]"]:checked').map(function() {
                return $(this).val();
            }).get(); // Get array of values
            if (checkedValues.length <= 0) {
                alert("Customer Not Selected");
                return;
            }
            $('#customer_ids').val(checkedValues);
            $('#assignToModal').modal('show');
        }

        $('#add_followup').click(function() {
            var company_id = $('#company_id').val();
            var followup_reminder_date = $('#followup_reminder_date').val();
            var followup_remark = $('#followup_remark').val();
            var followup_through = $('#followup_through').val();
            var followup_status_id = $('#followup_status_id').val();
            var isValid = true;

            if (company_id == '') {
                toastr.error('Company is required!');
                isValid = false;
            }

            if (followup_reminder_date == '') {
                toastr.error('Follow-up Reminder Date is required!');
                isValid = false;
            }

            if (followup_remark == '') {
                toastr.error('Follow-up Remark is required!');
                isValid = false;
            }

            if (followup_through == '') {
                toastr.error('Follow-up Through is required!');
                isValid = false;
            }

            if (followup_status_id == '') {
                toastr.error('Follow-up Status is required!');
                isValid = false;
            }

            if (isValid == true) {
                $('#add_followup').prop('disabled', true);
                var formdata = new FormData($('#followupForm')[0]);
                var mode = $('#mode').val();
                formdata.append('action', 'add_customer_followup');

                $('#followupForm').find(':disabled').each(function() {
                    $(this).prop('disabled', false);
                    formdata.append($(this).attr('name'), $(this).val());
                    $(this).prop('disabled', true);
                });

                $.ajax({
                    url: 'ajax/followup_ajax.php',
                    type: 'POST',
                    data: formdata,
                    dataType: 'json',
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.statusCode == 200) {
                            toastr.success(response.message);
                        } else {
                            toastr.error(response.message);
                        }
                        setTimeout(function() {
                            window.location.href = "<?php echo $pageUrl; ?>";
                        }, 1000);
                    }
                });
            }
        });
        $(document).on('click', '.delete-single', function(e) {
            e.preventDefault(); // prevent link from navigating

            var deleteUrl = $(this).data('url');

            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel",
                customClass: {
                    confirmButton: 'btn btn-primary w-xs me-2 mt-2',
                    cancelButton: 'btn btn-danger w-xs mt-2',
                },
                buttonsStyling: false,
                showCloseButton: true
            }).then(function(result) {
                if (result.isConfirmed) {
                    window.location.href = deleteUrl;
                }
            });
        });
    </script>
</body>

</html>