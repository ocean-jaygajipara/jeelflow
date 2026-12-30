<?php
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);
include('root/config.php');
$page_nmadd = "Add Complain";
$page_nmupdate = "Edit Complain";
$page_nmview = "View Complain";


$page_nm = "Complain";
$pageUrl = "complain_crud.php";

$imageUrl1 = "image/complain/";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_CUSTOMER;
$sub_menu_id = COMPLAIN_SUB_MENU;

if (!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == false && $_REQUEST['mode'] == 'add') {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == false && $_REQUEST['mode'] == 'edit') {
    $ai_core->aiGoPage("404.php");
}

$tbl_name = "complain";

$generated_complain_no = '';

if ($_REQUEST['mode'] == 'add') {
    $qry_complain = "SELECT complain_no 
                 FROM $tbl_name 
                 WHERE complain_no IS NOT NULL 
                   AND complain_no != '' 
                 ORDER BY id DESC 
                 LIMIT 1";
    $complain_rows = $ai_db->aiGetQueryObj($qry_complain);

    if (count($complain_rows) > 0) {
        $last_complain = $complain_rows[0]->complain_no;
        preg_match('/\d+/', $last_complain, $matches);
        $next_number = isset($matches[0]) ? intval($matches[0]) + 1 : 1;
    } else {
        $next_number = 1;
    }

    $generated_complain_no = "CMP-" . str_pad($next_number, 4, '0', STR_PAD_LEFT);
} else {
    $generated_complain_no = @$row_edit[0]->complain_no;
} // Table Name

if ($_GET['mode'] != '') {

    $id = (int) $_REQUEST['id'];

    if (isset($_POST['btn_submit'])) {

        $company_id               = $_POST['company_id'];
        $complain_date            = $_POST['complain_date'];
        $complain_no            = $_POST['complain_no'];
        $source_of_complain       = $_POST['source_of_complain'];
        $complain_category_id     = $_POST['complain_category_id'];
        $complain_sub_category_id = $_POST['complain_sub_category_id'];
        $customer_type_id         = $_POST['customer_type_id'];
        $customer_id              = $_POST['customer_id'];
        $remark                   = $_POST['remark'];
        $complain_created_by      = $_POST['complain_created_by'];
        $complain_assigned_to     = $_POST['complain_assigned_to'];

        $image_path = $ai_core->aiUpload($_FILES['cover_image'], $imageUrl1, 'image', $_POST['old_file_name']);

        $status = "Active";



        // ADD RECORD
        if ($_POST['id'] == '' && $_POST['mode'] == 'add') {






            $query = "INSERT INTO $tbl_name SET 
                company_id = '$company_id',
                complain_no = '$complain_no',
                date_of_complain = '$complain_date',
                source_of_complain = '$source_of_complain',
                complain_category_id = '$complain_category_id',
                complain_sub_category_id = '$complain_sub_category_id',
                customer_type_id = '$customer_type_id',
                customer_id = '$customer_id',
                remark = '$remark',
                complain_create_by_id = '$complain_created_by',
                complain_assign_to_id = '$complain_assigned_to',
                image = '$image_path',
                status = '$status'";



            $ai_db->aiQuery($query);

            $ai_core->aiGoPage($pageUrl . "?msg=1");
        }

        // EDIT RECORD
        if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {



            $editqry = "UPDATE $tbl_name SET 
                company_id = '$company_id',
                complain_no = '$complain_no',
                date_of_complain = '$complain_date',
                source_of_complain = '$source_of_complain',
                complain_category_id = '$complain_category_id',
                complain_sub_category_id = '$complain_sub_category_id',
                customer_type_id = '$customer_type_id',
                customer_id = '$customer_id',
                remark = '$remark',
                complain_create_by_id = '$complain_created_by',
                complain_assign_to_id = '$complain_assigned_to',
                image = '$image_path',
                status = '$status'
                WHERE id = $id";

            $ai_db->aiQuery($editqry);

            $ai_core->aiGoPage($pageUrl . "?msg=2");
        }
    }

    // STATUS ACTIVE
    if ($_GET['id'] != '' && $_GET['mode'] == 'Active') {

        $editqry2 = "UPDATE $tbl_name SET 
        status='Active'
        WHERE id=" . $id;

        $ai_db->aiQuery($editqry2);
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }

    // STATUS DEACTIVE
    if ($_GET['id'] != '' && $_GET['mode'] == 'Deactive') {

        $editqry2 = "UPDATE $tbl_name SET 
        status='Inactive'
        WHERE id=" . $id;

        $ai_db->aiQuery($editqry2);
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }

    // DELETE RECORD (SOFT DELETE)
    if ($_GET['mode'] == 'delete' && $id != '') {

        $qry_del = "UPDATE $tbl_name SET is_deleted = '1' WHERE id=" . $id;
        $ai_db->aiQuery($qry_del);

        $ai_core->aiGoPage($pageUrl . "?msg=3");
    }

    // FETCH RECORD FOR EDIT/VIEW
    if ($id != '') {

        $qry = "SELECT * FROM $tbl_name WHERE id=" . $id;
        $row_edit = $ai_db->aiGetQueryObj($qry);
    }
} else {

    // FETCH ALL RECORDS FOR LISTING (EXCLUDE SOFT DELETED)

    $isFilterApplied = !empty($_REQUEST['filter'])
        ||   !empty($_POST['customer_type_id'])
        || !empty($_POST['lead_source_id'])
        || !empty($_POST['complain_create_by_id'])
        || !empty($_POST['complain_assign_to_id'])
        || !empty($_POST['date_of_complain']);


    $customerType = $_POST['customer_type_id'];
    $leadSource = $_POST['lead_source_id'];
    $complainCreatedBy = $_POST['complain_create_by_id'];
    $complainAssignedTo = $_POST['complain_assign_to_id'];
    $complainDate = $_POST['date_of_complain'];




    $qry = "SELECT * FROM $tbl_name WHERE is_deleted != 'Yes'";

    if (!empty($customerType)) {
        $qry .= " AND customer_type_id = '$customerType'";
    }
    if (!empty($leadSource)) {
        $qry .= " AND id = '$leadSource'";
    }
    if (!empty($complainCreatedBy)) {
        $qry .= " AND complain_create_by_id = '$complainCreatedBy'";
    }
    if (!empty($complainAssignedTo)) {
        $qry .= " AND complain_assign_to_id = '$complainAssignedTo'";
    }
    if (!empty($complainDate)) {
        $dateParts = explode(' - ', $complainDate);
        if (count($dateParts) == 2) {
            // Date range (start_date - end_date)
            $startDate = date('Y-m-d', strtotime($dateParts[0]));
            $endDate = date('Y-m-d', strtotime($dateParts[1]));
            $qry .= " AND DATE(date_of_complain) BETWEEN '$startDate' AND '$endDate'";
        } else {
            // Single date
            $qry .= " AND DATE(date_of_complain) = '" . date('Y-m-d', strtotime($complainDate)) . "'";
        }
    }




    $qry .= " ORDER BY id ASC";

    $result = $ai_db->aiGetQueryObj($qry);
}

// FETCH RECORD AFTER SUBMIT
if ($id != '') {
    $qry1 = "SELECT * FROM $tbl_name WHERE id = $id";
    $mc_row = $ai_db->aiGetQueryObj($qry1);
}

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-image="img-1" data-sidebar-size="lg"
    data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light" data-theme-color="0">

<head>

    <meta charset="utf-8">
    <title>Ocean | <?php echo $page_nm; ?></title>
    <meta name="" content="width=device-width, initial-scale=1.0">
    <meta content="  " name="">
    <meta content="" name="">
    <!-- App favicon -->
    <link rel="shortcut icon" href="image/ring.png">

    <!-- Fonts css load -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link id="fontsLink"
        href="https://fonts.googleapis.com/css2?family=Carlito:ital,wght@0,400;0,700;1,400;1,700&amp;display=swap"
        rel="stylesheet">
    <!-- Daterangepicker CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">


    <!-- jsvectormap css -->
    <?php include("include/css.php"); ?>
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

                                    <h4 class="mb-sm-0 header-item page-title lh-base"><?php echo $page_nm; ?></h4>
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
                                            <a class="" href="#Customer" data-bs-toggle="collapse" role="button"
                                                aria-expanded="false" aria-controls="MST">
                                                <span>Customer</span>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active"><a href="complain_crud"><?php echo $page_nm; ?></a></li>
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
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Add <?php echo $page_nm; ?> </h4>
                                </div>
                                <div class="card-body">
                                    <form id="validationForm" class="row g-3 needs-validation" novalidate method="POST" enctype="multipart/form-data">
                                        <input type="hidden" name="mode" id="mode" value="<?php echo $_REQUEST['mode']; ?>" />
                                        <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>" />

                                        <!-- Select Type Of Company -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label for="company_id" class="form-label">Select Type Of Company <span class="text-danger">*</span></label>
                                                <?php
                                                // Fetch companies
                                                $qrys = "SELECT * FROM company ORDER BY id ASC";
                                                $rows = $ai_db->aiGetQueryObj($qrys);

                                                // Check if only one company exists
                                                $singleCompany = (count($rows) === 1) ? $rows[0] : null;

                                                // Get selected company ID (if editing)
                                                $selectedCompanyID = isset($mc_row[0]->company_id) ? $mc_row[0]->company_id : '';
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
                                                <div class="invalid-feedback">Please select the Company</div>
                                            </div>
                                        </div>
                                        <?php
                                        // Set complain date value (existing or today's date)
                                        $complainDate = !empty($mc_row[0]->date_of_complain) ? $mc_row[0]->date_of_complain : date('Y-m-d');

                                        // Set max date to today
                                        $maxDate = date('Y-m-d');
                                        ?>


                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label for="complain_no" class="form-label">Complain Number <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="complain_no" name="complain_no"
                                                    value="<?php echo $generated_complain_no; ?>"
                                                    required <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>

                                                <div class="invalid-feedback">Complain number is required</div>
                                            </div>
                                        </div>

                                        <!-- Complain Date -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label for="complain_date" class="form-label">Complain Date <span class="text-danger">*</span></label>
                                                <input type="date" class="form-control" id="complain_date" name="complain_date"
                                                    value="<?php echo $complainDate; ?>"
                                                    max="<?php echo $maxDate; ?>"
                                                    required <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                                <div class="invalid-feedback">Please select the complain date</div>
                                            </div>
                                        </div>

                                        <!-- Source of Complain -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label for="source_of_complain" class="form-label">Source of Complain <span class="text-danger">*</span></label>
                                                <?php
                                                $sourceQuery = "SELECT * FROM lead_source ORDER BY id ASC";
                                                $sourceRows = $ai_db->aiGetQueryObj($sourceQuery);
                                                $selectedSourceID = isset($mc_row[0]->source_of_complain) ? $mc_row[0]->source_of_complain : '';
                                                ?>
                                                <select class="form-select" id="source_of_complain" name="source_of_complain" required
                                                    <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                                    <option value="">Select Source of Complain</option>
                                                    <?php foreach ($sourceRows as $sourceRow) {
                                                        $selected = ($selectedSourceID == $sourceRow->name) ? 'selected' : '';
                                                    ?>
                                                        <option value="<?php echo $sourceRow->name; ?>" <?php echo $selected; ?>>
                                                            <?php echo $sourceRow->name; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                                <div class="invalid-feedback">Please select Source of Complain</div>
                                            </div>
                                        </div>


                                        <!-- Complain Category -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label for="complain_category_id" class="form-label">Complain Category <span class="text-danger">*</span></label>
                                                <?php
                                                $categoryQuery = "SELECT * FROM complain_category ORDER BY id ASC";
                                                $categoryRows = $ai_db->aiGetQueryObj($categoryQuery);
                                                $selectedCategoryID = isset($mc_row[0]->complain_category_id) ? $mc_row[0]->complain_category_id : '';
                                                ?>
                                                <select class="form-select" id="complain_category_id" name="complain_category_id" required
                                                    <?php if ($_REQUEST['mode'] == "view") {
                                                        echo 'disabled';
                                                    } ?>>
                                                    <option value="">Select Category</option>
                                                    <?php foreach ($categoryRows as $catRow) {
                                                        $selected = ($selectedCategoryID == $catRow->id) ? 'selected' : '';
                                                    ?>
                                                        <option value="<?php echo $catRow->id; ?>" <?php echo $selected; ?>>
                                                            <?php echo $catRow->complain_category_name; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                                <div class="invalid-feedback">Please select the Complain Category</div>
                                            </div>
                                        </div>

                                        <!-- Complain Sub Category -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label for="complain_sub_category_id" class="form-label">Complain Sub Category <span class="text-danger">*</span></label>
                                                <select class="form-select" id="complain_sub_category_id" name="complain_sub_category_id" required
                                                    <?php if ($_REQUEST['mode'] == "view") {
                                                        echo 'disabled';
                                                    } ?>>
                                                    <option value="">Select Complain Sub Category</option>

                                                    <?php
                                                    // Get selected category id (parent)
                                                    $selectedCategoryID = isset($mc_row[0]->complain_category_id) ? $mc_row[0]->complain_category_id : '';

                                                    // Get selected subcategory id (child)
                                                    $selectedSubCategoryID = isset($mc_row[0]->complain_sub_category_id) ? $mc_row[0]->complain_sub_category_id : '';

                                                    // Pre-fill subcategories if there is a selected category
                                                    if (!empty($selectedCategoryID)) {
                                                        $subCategoryQuery = "SELECT * FROM complain_sub_category WHERE complain_category_id = '$selectedCategoryID' ORDER BY id ASC";
                                                        $subCategoryRows = $ai_db->aiGetQueryObj($subCategoryQuery);

                                                        foreach ($subCategoryRows as $subCatRow) {
                                                            $selected = ($selectedSubCategoryID == $subCatRow->id) ? 'selected' : '';
                                                    ?>
                                                            <option value="<?php echo $subCatRow->id; ?>" <?php echo $selected; ?>>
                                                                <?php echo $subCatRow->complain_sub_category_name; ?>
                                                            </option>
                                                    <?php
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                                <div class="invalid-feedback">Please select the Complain Sub Category</div>
                                            </div>
                                        </div>


                                        <!-- Customer Type -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label for="customer_type_id" class="form-label">Customer Type <span class="text-danger">*</span></label>
                                                <?php
                                                $customerTypeQuery = "SELECT * FROM customer_type WHERE is_deleted = 'No' ORDER BY id ASC";
                                                $customerTypeRows = $ai_db->aiGetQueryObj($customerTypeQuery);
                                                $selectedCustomerTypeID = isset($mc_row[0]->customer_type_id) ? $mc_row[0]->customer_type_id : '';
                                                ?>
                                                <select class="form-select" id="customer_type_id" name="customer_type_id" required
                                                    <?php if ($_REQUEST['mode'] == "view") {
                                                        echo 'disabled';
                                                    } ?>>
                                                    <option value="">Select Customer Type</option>
                                                    <?php foreach ($customerTypeRows as $typeRow) {
                                                        $selected = ($selectedCustomerTypeID == $typeRow->id) ? 'selected' : '';
                                                    ?>
                                                        <option value="<?php echo $typeRow->id; ?>" <?php echo $selected; ?>>
                                                            <?php echo $typeRow->customer_type; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                                <div class="invalid-feedback">Please select Customer Type</div>
                                            </div>
                                        </div>

                                        <!-- Customer -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label for="customer_id" class="form-label">Customer <span class="text-danger">*</span></label>
                                                <select class="form-select" id="customer_id" name="customer_id" required
                                                    <?php if ($_REQUEST['mode'] == "view") {
                                                        echo 'disabled';
                                                    } ?>>
                                                    <option value="">Select Customer</option>
                                                    <?php
                                                    // Optional: Pre-fill customers if editing/viewing an existing record
                                                    if (!empty($selectedCustomerTypeID)) {
                                                        $customerQuery = "SELECT * FROM customer WHERE customer_type = '$selectedCustomerTypeID' ORDER BY customer_name ASC";
                                                        $customerRows = $ai_db->aiGetQueryObj($customerQuery);

                                                        $selectedCustomerID = isset($mc_row[0]->customer_id) ? $mc_row[0]->customer_id : '';

                                                        foreach ($customerRows as $custRow) {
                                                            $selected = ($selectedCustomerID == $custRow->id) ? 'selected' : '';
                                                    ?>
                                                            <option value="<?php echo $custRow->id; ?>" <?php echo $selected; ?>>
                                                                <?php echo $custRow->customer_name; ?>
                                                            </option>
                                                    <?php
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                                <div class="invalid-feedback">Please select Customer</div>
                                            </div>
                                        </div>



                                        <!-- Remark -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label for="remark" class="form-label">Remark</label>
                                                <textarea class="form-control" id="remark" name="remark" rows="3" placeholder="Enter remark" <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>><?php echo @$mc_row[0]->remark; ?></textarea>
                                            </div>
                                        </div>

                                        <!-- Complain Created By -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label for="complain_created_by" class="form-label">Complain Created By <span class="text-danger">*</span></label>
                                                <?php
                                                // Fetch all team_person entries which are not deleted or inactive
                                                $creatorQuery = "SELECT * FROM team_person WHERE is_deleted = 'No' ORDER BY team_person_type_name ASC";
                                                $creatorRows = $ai_db->aiGetQueryObj($creatorQuery);

                                                // Get the selected creator ID if editing or viewing
                                                $selectedCreatorID = isset($mc_row[0]->complain_create_by_id) ? $mc_row[0]->complain_create_by_id : '';
                                                ?>
                                                <select class="form-select" id="complain_created_by" name="complain_created_by" required <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                                    <option value="">Select Creator</option>
                                                    <?php
                                                    if (!empty($creatorRows)) {
                                                        foreach ($creatorRows as $creator) {
                                                            $selected = ($selectedCreatorID == $creator->id) ? 'selected' : '';
                                                            echo '<option value="' . $creator->id . '" ' . $selected . '>' . $creator->team_person_type_name . '</option>';
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                                <div class="invalid-feedback">Please select who created the complaint</div>
                                            </div>
                                        </div>

                                        <!-- Complain Assigned To -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label for="complain_assigned_to" class="form-label">Complain Assigned To <span class="text-danger">*</span></label>
                                                <?php
                                                // Fetch all team_person entries which are not deleted or inactive
                                                $creatorQuery = "SELECT * FROM team_person WHERE is_deleted = 'No' ORDER BY team_person_type_name ASC";
                                                $creatorRows = $ai_db->aiGetQueryObj($creatorQuery);

                                                // Get the selected creator ID if editing or viewing
                                                $selectedCreatorID = isset($mc_row[0]->complain_assign_to_id) ? $mc_row[0]->complain_assign_to_id : '';
                                                ?>
                                                <select class="form-select" id="complain_assigned_to" name="complain_assigned_to" required <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                                    <option value="">Select Creator</option>
                                                    <?php
                                                    if (!empty($creatorRows)) {
                                                        foreach ($creatorRows as $creator) {
                                                            $selected = ($selectedCreatorID == $creator->id) ? 'selected' : '';
                                                            echo '<option value="' . $creator->id . '" ' . $selected . '>' . $creator->team_person_type_name . '</option>';
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                                <div class="invalid-feedback">Please select who to assign the complaint</div>
                                            </div>
                                        </div>

                                        <!-- Image Upload -->
                                        <div class="col-md-4">
                                            <label for="cover_image" class="form-label">Select Image </label>

                                            <?php
                                            $mode = $_GET['mode'];
                                            $existingImage = !empty($row_edit[0]->image);
                                            $isRequired = ($mode == 'add' || ($mode == 'edit' && !$existingImage)) ? '' : '';
                                            ?>

                                            <input type="file" name="cover_image" id="cover_image" class="form-control" <?php echo $isRequired; ?> />

                                            <?php if ($existingImage) { ?>
                                                <img src="<?php echo $imageUrl1 . $row_edit[0]->image ?>" width="200" class="mt-2" />
                                            <?php } ?>

                                            <input type="hidden" name="old_file_name" id="old_file_name" value="<?php echo $row_edit[0]->image ?>" />

                                            <div class="invalid-feedback">Please select an image.</div>
                                        </div>

                                        <!-- Buttons -->
                                        <div class="col-12">
                                            <?php if ($_REQUEST['mode'] == 'view') { ?>
                                                <a href="<?php echo $pageUrl; ?>" class="btn btn-danger">Back</a>
                                            <?php } else { ?>
                                                <button class="btn btn-primary" type="submit" name="btn_submit">Submit</button>
                                                <a href="<?php echo $pageUrl; ?>" class="btn btn-danger">Back</a>
                                            <?php } ?>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php } else { ?>

                        <div class="card">
                            <div class="card-header d-flex align-items-center justify-content-between" style="padding: 10px 15px;">
                                <h6 class="card-title mb-0"> <?php echo $page_nm; ?> Filter </h6>
                                <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-controls="filterCollapse">
                                    <i class="fa-solid fa-filter"></i>
                                </button>
                            </div>
                            <div class="collapse <?php echo $isFilterApplied ? 'show' : ''; ?>" id="filterCollapse">
                                <div class="card-body">
                                    <form method="POST" class="mb-3">
                                        <div class="row align-items-end g-2">
                                            <!-- Follow-up Status Filter -->
                                            <div class="col-md-3">
                                                <label for="customer_type_id" class="form-label fw-bold">Select Customer Type</label>
                                                <select name="customer_type_id" id="customer_type_id" class="form-select">
                                                    <option value="">Select Customer Type</option>
                                                    <?php
                                                    $selectedCustomerType = $_POST["customer_type_id"];
                                                    $customerTypeQuery = "SELECT id, customer_type FROM customer_type";
                                                    $customerTypeResult = $ai_db->aiGetQueryObj($customerTypeQuery);
                                                    foreach ($customerTypeResult as $type) {
                                                        $selected = ($selectedCustomerType == $type->id) ? "selected" : "";
                                                        echo "<option value='{$type->id}' {$selected}>{$type->customer_type}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>


                                            <!-- Source of Complain Filter -->
                                            <div class="col-md-3">
                                                <label for="lead_source_id" class="form-label fw-bold">Select Source Of Complain</label>
                                                <select name="lead_source_id" id="lead_source_id" class="form-select">
                                                    <option value="">Select Source Of Complain</option>
                                                    <?php
                                                    $selectedLeadSource = $_POST["lead_source_id"];
                                                    $leadSourceQuery = "SELECT id, name FROM lead_source";
                                                    $leadSourceResult = $ai_db->aiGetQueryObj($leadSourceQuery);
                                                    foreach ($leadSourceResult as $source) {
                                                        $selected = ($selectedLeadSource == $source->id) ? "selected" : "";
                                                        echo "<option value='{$source->id}' {$selected}>{$source->name}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <!-- Complain Created By -->
                                            <div class="col-md-3">
                                                <label for="complain_create_by_id" class="form-label fw-bold">Select Complain Created By</label>
                                                <select name="complain_create_by_id" id="complain_create_by_id" class="form-select">
                                                    <option value="">Select Complain Created By</option>
                                                    <?php
                                                    $selectedComplainCreatedBy = $_POST["complain_create_by_id"] ?? '';
                                                    $teamPersonQuery = "SELECT id, team_person_type_name FROM team_person";
                                                    $teamPersonResult = $ai_db->aiGetQueryObj($teamPersonQuery);
                                                    foreach ($teamPersonResult as $person) {
                                                        $selected = ($selectedComplainCreatedBy == $person->id) ? "selected" : "";
                                                        echo "<option value='{$person->id}' {$selected}>{$person->team_person_type_name}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <!-- Complain Assigned To -->
                                            <div class="col-md-3">
                                                <label for="complain_assign_to_id" class="form-label fw-bold">Select Complain Assigned To</label>
                                                <select name="complain_assign_to_id" id="complain_assign_to_id" class="form-select">
                                                    <option value="">Select Complain Assigned To</option>
                                                    <?php
                                                    $selectedComplainAssignedTo = $_POST["complain_assign_to_id"] ?? '';
                                                    $teamPersonQuery = "SELECT id, team_person_type_name FROM team_person";
                                                    $teamPersonResult = $ai_db->aiGetQueryObj($teamPersonQuery);
                                                    foreach ($teamPersonResult as $person) {
                                                        $selected = ($selectedComplainAssignedTo == $person->id) ? "selected" : "";
                                                        echo "<option value='{$person->id}' {$selected}>{$person->team_person_type_name}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>


                                            <div class="col-md-3">
                                                <label for="date_of_complain" class="form-label fw-bold">Select Complain Date</label>
                                                <input type="text" name="date_of_complain" id="date_of_complain" class="form-control"
                                                    value="<?php echo $_POST['date_of_complain'] ?? ''; ?>" placeholder="Select Complain Date">
                                            </div>

                                            <!-- Filter and Reset Buttons -->
                                            <div class="col-md-auto d-flex gap-2">
                                                <button type="submit" name="filter" class="btn btn-primary">
                                                    <i class="fas fa-filter"></i> Filter
                                                </button>
                                                <a href="<?php echo SITE_URL . $pageUrl . '?filter=open'; ?>" class="btn btn-secondary" id="resetButton">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                </a>
                                            </div>
                                            <script>

                                            </script>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="card-title mb-0"> <?php echo $page_nm; ?> </h5>
                                        <?php if (@$_REQUEST['mode'] != 'add') { ?>
                                            <div class="d-flex justify-content-end ">
                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                    <a id="delete_all" class="btn btn-danger m-1 d-none">
                                                        <i class="mdi mdi-trash-can"></i>
                                                    </a>
                                                <?php } ?>

                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag')) { ?>
                                                    <a href="<?php echo $pageurl . '?mode=add'; ?>" class="btn btn-success m-1" title="Add New">
                                                        <i class="mdi mdi-account-plus"></i> Add New
                                                    </a>
                                                <?php } ?>
                                            </div>
                                        <?php } ?>
                                    </div>


                                    <div class="card-body">
                                        <div id="example_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                                            <div class="row">
                                                <div class="col-sm-12 col-md-6">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-12 table-responsive">
                                                    <table id="example"
                                                        class="table table-bordered  nowrap table-striped align-middle dataTable no-footer dtr-inline"
                                                        style="width: 100%;" aria-describedby="example_info">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col" style="width: 17.4px;" class="sorting sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending" aria-label="
                                                                 : activate to sort column descending">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input fs-base" type="checkbox" id="select_all" value="">
                                                                    </div>
                                                                </th>
                                                                <th>Sr No.</th>
                                                                <th>Complain No.</th>
                                                                <th>Complain Date</th>
                                                                <th>Source of Complain</th>
                                                                <th>Complain Category</th>
                                                                <th>Complain Sub Category</th>
                                                                <th>Customer Type</th>
                                                                <th>Customer Name</th>
                                                                <th>Remarks</th>
                                                                <th>Complain Created By</th>
                                                                <th>Complain Assign To</th>
                                                                <th>Company Name</th>
                                                                <th>Image</th>
                                                                <th>Status</th>
                                                                <th>Last Update</th>
                                                                <th>Action</th>

                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $counter = 1;
                                                            if (COUNT($result) > 0) {
                                                                foreach ($result as $row) {
                                                            ?>
                                                                    <tr>
                                                                        <td><input class="form-check-input fs-base checkbox" type="checkbox" name="checked_id[]" id="checked_id" value="<?php echo $row->id; ?>"></td>
                                                                        <td><?php echo $counter++; ?></td>
                                                                        <td>
                                                                            <?php echo $row->complain_no; ?>
                                                                            <br />
                                                                            <a href="service_crud.php?complain_id=<?php echo $row->id; ?>"
                                                                                class="btn btn-info"
                                                                                style="font-size: 16px;padding: 14px 12px;line-height: 0.2;">
                                                                                Service Form
                                                                            </a>
                                                                        </td>
                                                                        <td><?php echo date('d-m-Y', strtotime($row->date_of_complain)); ?></td>

                                                                        <td><?php echo $ai_core->aiGetValue("lead_source", "name", "id", $row->source_of_complain); ?></td>

                                                                        <td><?php echo $ai_core->aiGetValue("complain_category", "complain_category_name", "id", $row->complain_category_id); ?>
                                                                        </td>
                                                                        <td><?php echo $ai_core->aiGetValue("complain_sub_category", "complain_sub_category_name", "id", $row->complain_sub_category_id); ?>
                                                                        </td>
                                                                        <td><?php echo $ai_core->aiGetValue("customer_type", "customer_type", "id", $row->customer_type_id); ?>
                                                                        </td>
                                                                        <td><?php echo $ai_core->aiGetValue("customer", "customer_name", "id", $row->customer_id); ?>
                                                                        </td>
                                                                        <td><?php echo ($row->remark); ?></td>
                                                                        <td><?php echo $ai_core->aiGetValue("team_person", "team_person_type_name", "id", $row->complain_create_by_id); ?>
                                                                        </td>
                                                                        <td><?php echo $ai_core->aiGetValue("team_person", "team_person_type_name", "id", $row->complain_assign_to_id); ?>
                                                                        </td>
                                                                        <td><?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?>
                                                                        </td>
                                                                        <td>
                                                                            <?php if (!empty($row->image)) { ?>
                                                                                <img src="<?php echo $imageUrl1 . $row->image; ?>" style="width:150px;" />
                                                                            <?php } else { ?>
                                                                                <span style="color: red;">Image not added</span>
                                                                            <?php } ?>
                                                                        </td>

                                                                        <td>
                                                                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
                                                                                <?php if ($row->status == 'Active') { ?>
                                                                                    <a href="<?php echo $pageurl . "?mode=Deactive&id=" . $row->id; ?>"
                                                                                        class="badge bg-danger-subtle text-danger text-uppercase"
                                                                                        style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                                                                                        Deactive
                                                                                    </a>
                                                                                <?php } else { ?>
                                                                                    <a href="<?php echo $pageurl . "?mode=Active&id=" . $row->id; ?>"
                                                                                        class="badge bg-success-subtle text-success text-uppercase"
                                                                                        style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                                                                                        Active
                                                                                    </a>
                                                                                <?php } ?>
                                                                            <?php } else {
                                                                                echo $row->status;
                                                                            } ?>
                                                                        </td>
                                                                        <td><?php echo formatDateTime($row->last_update); ?></td>
                                                                        </td>
                                                                        <td>
                                                                            <div class="dropdown d-inline-block">
                                                                                <button
                                                                                    class="btn btn-subtle-secondary btn-sm dropdown"
                                                                                    type="button" data-bs-toggle="dropdown"
                                                                                    aria-expanded="false"><i
                                                                                        class="ri-more-fill align-middle"></i></button>
                                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) { ?>
                                                                                        <li><a href="<?php echo $pageurl . '?mode=view&id=' . $row->id; ?>"
                                                                                                class="dropdown-item text-warning"><i
                                                                                                    class="ri-eye-fill align-bottom me-2 text-warning"></i>
                                                                                                View</a></li>
                                                                                    <?php } ?>
                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
                                                                                        <li><a href="<?php echo $pageurl . '?mode=edit&id=' . $row->id; ?>"
                                                                                                class=" dropdown-item text-info edit-item-btn"><i
                                                                                                    class="ri-pencil-fill align-bottom me-2 text-info"></i>
                                                                                                Edit</a></li>
                                                                                    <?php } ?>
                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                                                        <li><a href="#"
                                                                                                data-url="<?php echo $pageurl . '?mode=delete&id=' . $row->id; ?>"
                                                                                                id="sa-warning"
                                                                                                class="dropdown-item text-danger remove-item-btn">
                                                                                                <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i> Delete
                                                                                            </a></li>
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
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->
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
    <!-- JAVASCRIPT -->
    <?php include("include/js.php"); ?>
    <script>
        document.querySelector("form").addEventListener("submit", function() {
            document.getElementById("company_id").disabled = false;
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById('validationForm');

            const companySelect = document.getElementById('company_id');
            const complainDateInput = document.getElementById('complain_date');
            const sourceOfComplainSelect = document.getElementById('source_of_complain');
            const complainCategorySelect = document.getElementById('complain_category_id');
            const complainSubCategorySelect = document.getElementById('complain_sub_category_id');
            const customerTypeSelect = document.getElementById('customer_type_id');
            const customerSelect = document.getElementById('customer_id');
            const complainCreatedBySelect = document.getElementById('complain_created_by');
            const complainAssignedToSelect = document.getElementById('complain_assigned_to');

            form.addEventListener('submit', function(e) {
                let error = false;
                let firstInvalidField = null;

                // Company validation
                if (companySelect && companySelect.value === '') {
                    error = true;
                    if (!firstInvalidField) firstInvalidField = companySelect;
                }

                // Complain Date validation
                if (complainDateInput && complainDateInput.value === '') {
                    error = true;
                    if (!firstInvalidField) firstInvalidField = complainDateInput;
                }

                // Source of Complain validation
                if (sourceOfComplainSelect && sourceOfComplainSelect.value === '') {
                    error = true;
                    if (!firstInvalidField) firstInvalidField = sourceOfComplainSelect;
                }

                // Complain Category validation
                if (complainCategorySelect && complainCategorySelect.value === '') {
                    error = true;
                    if (!firstInvalidField) firstInvalidField = complainCategorySelect;
                }

                // Complain Sub Category validation
                if (complainSubCategorySelect && complainSubCategorySelect.value === '') {
                    error = true;
                    if (!firstInvalidField) firstInvalidField = complainSubCategorySelect;
                }

                // Customer Type validation
                if (customerTypeSelect && customerTypeSelect.value === '') {
                    error = true;
                    if (!firstInvalidField) firstInvalidField = customerTypeSelect;
                }

                // Customer validation
                if (customerSelect && customerSelect.value === '') {
                    error = true;
                    if (!firstInvalidField) firstInvalidField = customerSelect;
                }

                // Complain Created By validation
                if (complainCreatedBySelect && complainCreatedBySelect.value === '') {
                    error = true;
                    if (!firstInvalidField) firstInvalidField = complainCreatedBySelect;
                }

                // Complain Assigned To validation
                if (complainAssignedToSelect && complainAssignedToSelect.value === '') {
                    error = true;
                    if (!firstInvalidField) firstInvalidField = complainAssignedToSelect;
                }

                // If there is an error, show a single toastr message and focus the first invalid field
                if (error) {
                    e.preventDefault();
                    toastr.error('Please fill all required fields', 'Validation');
                    if (firstInvalidField) {
                        firstInvalidField.focus();
                    }
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#complain_category_id').on('change', function() {
                var categoryID = $(this).val();

                $('#complain_sub_category_id').html('<option value="">Select Complain Sub Category</option>');

                if (categoryID !== '') {
                    $.ajax({
                        url: 'get_subcategories.php',
                        type: 'POST',
                        data: {
                            mode: 'get_sub_categories',
                            category_id: categoryID
                        },
                        success: function(response) {
                            // Directly append the returned <option> elements
                            $('#complain_sub_category_id').html(response);
                        },
                        error: function() {
                            alert('Something went wrong. Please try again.');
                        }
                    });
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {

            $('#customer_type_id').on('change', function() {
                var customerTypeID = $(this).val();
                console.log(customerTypeID);
                if (customerTypeID != '') {
                    $.ajax({
                        url: 'get_customers_by_type.php',
                        type: 'POST',
                        data: {
                            customer_type_id: customerTypeID
                        },
                        success: function(response) {
                            $('#customer_id').html(response);
                        }
                    });
                } else {
                    $('#customer_id').html('<option value="">Select Customer</option>');
                }
            });

        });
    </script>

    <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>

    <!-- Daterangepicker JS -->
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <script>
        $(document).ready(function() {
            let selectedDate = "<?php echo $_POST['date_of_complain'] ?? ''; ?>"; // Get selected date from PHP

            $('#date_of_complain').daterangepicker({
                locale: {
                    format: 'DD-MM-YYYY'
                },
                autoApply: true,
                showDropdowns: true,
                minDate: moment().subtract(1, 'years'),
                maxDate: moment().add(1, 'years'),
                alwaysShowCalendars: true,
                autoUpdateInput: false, // Prevent auto-filling unless a date is selected
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                }
            });

            // If a date is already selected, set it in the input field
            if (selectedDate !== '') {
                $('#date_of_complain').val(selectedDate);
            }

            // Update the input field when a date is selected
            $('#date_of_complain').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD-MM-YYYY') + ' - ' + picker.endDate.format('DD-MM-YYYY'));
            });
        });
    </script>





</body>

</html>