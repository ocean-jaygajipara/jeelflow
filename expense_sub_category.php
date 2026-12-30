<?php
include('root/config.php');
$page_nmadd = " Add Expense Sub Category";
$page_nmupdate = "Edit Expense Sub Category";
$page_nmview = "View Expense Sub Category";

$page_nm = "Expense Sub Category";
$pageUrl = "expense_sub_category.php";
$tableName = "expense_sub_category";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_HR_TEAM;
$sub_menu_id = EXPENSE_SUB_CATEGORY_SUB_MENU;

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
    $id = (int) $_REQUEST['id'];

    if (isset($_POST['btn_submit'])) {
        $company_id = $_POST['company_id'];
        $expense_category_id = $_POST['expense_category_id'];
        $expense_sub_category_name = trim($_POST['expense_sub_category_name']);
        $min_value = $_POST['min_value'];
        $max_value = $_POST['max_value'];
        $price = $_POST['price'];
        $km_value = $_POST['km_value'];
        $min_time = $_POST['min_time'];
        $max_time = $_POST['max_time'];
        $select_type = $_POST['select_type'];

        // Get selected sales executives
        $sales_executives = isset($_POST['sales_executive']) ? $_POST['sales_executive'] : [];

        $status = "Active";

        if ($_POST['mode'] == 'add') {
            // Insert the main record for expense sub category
            //     $query = "INSERT INTO $tableName (company_id, expense_category_id, expense_sub_category_name, min_value, max_value, price, km_value, min_time, max_time, select_type, status) 
            //   VALUES ('$company_id', '$expense_category_id', '$expense_sub_category_name', '$min_value', '$max_value', '$price', '$km_value', '$min_time', '$max_time', '$select_type', '$status')";
            //     $ai_db->aiQuery($query);

            // Get the last inserted ID using the standard SQL method
            $result = $ai_db->aiGetQueryObj("SELECT LAST_INSERT_ID() AS last_id");
            $last_insert_id = $result[0]->last_id;

            // Now, insert each selected sales executive with the same data but as a separate record
            foreach ($sales_executives as $sales_exec_id) {
                $exec_query = "INSERT INTO $tableName (company_id, expense_category_id, expense_sub_category_name, sales_executive, min_value, max_value, price, km_value, min_time, max_time, select_type, status,created_by_id) 
                   VALUES ('$company_id', '$expense_category_id', '$expense_sub_category_name', '$sales_exec_id', '$min_value', '$max_value', '$price', '$km_value', '$min_time', '$max_time', '$select_type', '$status','" . $_SESSION['aid'] . "')";
                $ai_db->aiQuery($exec_query);
            }

            // Redirect after successful insert
            $ai_core->aiGoPage($pageUrl . "?msg=1");
        }

        if ($_POST['mode'] == 'edit' && $id > 0) {
            // Update the main record
            $editqry = "UPDATE $tableName SET 
                        company_id = '$company_id',
                        expense_category_id = '$expense_category_id',
                        expense_sub_category_name = '$expense_sub_category_name',
                        min_value = '$min_value',
                        max_value = '$max_value',
                        price = '$price',
                        km_value = '$km_value',
                        min_time = '$min_time',
                        max_time = '$max_time',
                        select_type = '$select_type',
                        status = '$status' 
                        WHERE id = $id";
            $ai_db->aiQuery($editqry);

            $ai_core->aiGoPage($pageUrl . "?msg=2");
        }
    }

    // STATUS CHANGE
    if ($_GET['id'] != '' && ($_GET['mode'] == 'Active' || $_GET['mode'] == 'Deactive')) {
        $ai_db->aiQuery("UPDATE $tableName SET status = '{$_GET['mode']}' WHERE id = $id");
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }

    // DELETE
    if ($_GET['mode'] == 'delete' && $id != '') {
        $ai_db->aiQuery("DELETE FROM $tableName WHERE id = $id");
        $ai_core->aiGoPage($pageUrl . "?msg=3");
    }

    // FETCH FOR EDIT/VIEW
    if ($id != '') {
        $qry = "SELECT * FROM $tableName WHERE id = $id";
        $row_edit = $ai_db->aiGetQueryObj($qry);

        // Fetch the sales executives assigned to this sub-category
        $sales_exec_query = "SELECT * FROM $tableName WHERE expense_sub_category_name = '$id'";
        $assigned_sales_executives = $ai_db->aiGetQueryObj($sales_exec_query);
        $assigned_sales_executive_ids = array_column($assigned_sales_executives, 'sales_executive_id');
    }
} else {
    // LISTING

    $isFilterApplied = !empty($_REQUEST['filter']) || !empty($_POST['expense_category_id']);
    $selectedExpenseCategory = $_POST["expense_category_id"] ?? '';

    $qry = "SELECT * FROM expense_sub_category";
    $qry .= " WHERE is_deleted = '" . IS_DELETED_NO . "'";
    if (!empty($selectedExpenseCategory)) {
        $qry .= " AND expense_category_id = " . intval($selectedExpenseCategory);
    }

    $all_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'all_data_flag');
    $personal_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'personal_data_flag');

    if ($all_data == 1) {
        $qry .= "";
    } else if ($personal_data == 1) {
        $qry .= " AND created_by_id='" . $_SESSION['aid'] . "'";
    }

    $qry .= " ORDER BY id ASC";

    $result = $ai_db->aiGetQueryObj($qry);
}

if ($id != '') {
    // Only load from DB when there’s NO error in submission
    $qry1 = "SELECT * FROM $tableName WHERE id = $id";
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

    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>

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
                                            <a class="" href="#HRTeam" data-bs-toggle="collapse" role="button"
                                                aria-expanded="false" aria-controls="HRTeam">
                                                <span>HR / Team</span>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active"><a href="<?php echo $pageUrl; ?>"><?php echo $page_nm; ?></a></li>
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
                                </div><!-- end card header -->
                                <div class="card-body">
                                    <form id="validationForm" class="row g-3 needs-validation" novalidate method="POST" enctype="multipart/form-data">
                                        <input type="hidden" name="mode" id="mode" value="<?php echo $_REQUEST['mode']; ?>" />
                                        <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>" />

                                        <!-- Company Name -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label class="label">Company <span class="text-danger">*</span></label>
                                                <select class="form-select" id="company_id" name="company_id" required <?= ($_REQUEST['mode'] == "view") ? 'disabled' : '' ?>>
                                                    <option value="">Select Company</option>
                                                    <?php
                                                    $companies = $ai_db->aiGetQueryObj("SELECT * FROM company ORDER BY id ASC");
                                                    foreach ($companies as $c) {
                                                        $selected = ($row_edit[0]->company_id == $c->id) ? "selected" : "";
                                                        echo "<option value='{$c->id}' {$selected}>{$c->company_name}</option>";
                                                    }
                                                    ?>
                                                </select>
                                                <div class="invalid-feedback">Please select the Company Name</div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label class="label">Expense Category <span class="text-danger">*</span></label>
                                                <select class="form-select" id="expense_category_id" name="expense_category_id" required <?= ($_REQUEST['mode'] == "view") ? 'disabled' : '' ?>>
                                                    <option value="">Select Expense Category</option>
                                                    <!-- Options will be loaded by JS -->
                                                </select>
                                                <div class="invalid-feedback">Please select the Expense Category</div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="label">Expense Sub Category Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="expense_sub_category_name" name="expense_sub_category_name"
                                                value="<?= isset($row_edit[0]->expense_sub_category_name) ? $row_edit[0]->expense_sub_category_name : ''; ?>"
                                                placeholder="Enter Expense Sub Category Name"
                                                <?= ($_REQUEST['mode'] == "view") ? 'disabled' : '' ?> required>
                                            <div class="invalid-feedback">Please enter the Expense Sub Category Name</div>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="sales_executive" class="col-form-label">
                                                Select Sales Executive
                                            </label>

                                            <select class="form-select select2" id="sales_executive" name="sales_executive[]" multiple data-parsley-required="true"
                                                <?php if ($_REQUEST['mode'] == "view") { ?> disabled <?php } ?> required>
                                                <?php
                                                // Fetch all sales executives from the database
                                                $qrys = "SELECT * FROM team_person ORDER BY id ASC";
                                                $rows = $ai_db->aiGetQueryObj($qrys);

                                                // Fetch selected values for the edit mode (stored as a comma-separated string)
                                                $selectedExecutives = isset($row_edit[0]->sales_executive) ? explode(',', $row_edit[0]->sales_executive) : [];

                                                foreach ($rows as $mcrow) {
                                                ?>
                                                    <option value="<?php echo $mcrow->id; ?>"
                                                        <?php if (in_array($mcrow->id, $selectedExecutives)) { ?> selected <?php } ?>>
                                                        <?php echo $mcrow->team_person_type_name; ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                            <div class="invalid-feedback">Select at least one Sales Executive.</div>
                                        </div>



                                        <div class="col-md-4">
                                            <label for="select_type" class="col-form-label">Select Type</label>
                                            <select id="select_type" class="form-select" name="select_type" required
                                                <?php if ($_REQUEST['mode'] == "view") { ?> disabled <?php } ?> onchange="toggleInputs()">
                                                <option value="" <?php echo ($select_type == '') ? 'selected' : ''; ?>>Select Type</option>
                                                <option value="general" <?php if ($row_edit[0]->select_type == 'general') { ?> selected="selected" <?php } ?>>General</option>
                                                <option value="kilometer" <?php if ($row_edit[0]->select_type == 'kilometer') { ?> selected="selected" <?php } ?>>Kilometer</option>
                                                <option value="food" <?php if ($row_edit[0]->select_type == 'food') { ?> selected="selected" <?php } ?>>Food</option>
                                            </select>
                                            <div class="invalid-feedback">Select a Valid Company.</div>
                                        </div>
                                        <div class="col-12 mt-5">
                                            <div class="row">
                                                <!-- Min Input -->
                                                <div class="col-md-4" id="min_input" style="display: none;">
                                                    <label for="min_value" class="col-form-label">Min Amount Value</label>
                                                    <input type="number" id="min_value" class="form-control" name="min_value"
                                                        value="<?php echo isset($mc_row[0]->min_value) ? htmlspecialchars($mc_row[0]->min_value, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                                </div>

                                                <!-- Max Input -->
                                                <div class="col-md-4" id="max_input" style="display: none;">
                                                    <label for="max_value" class="col-form-label">Max Amount Value</label>
                                                    <input type="number" id="max_value" class="form-control" name="max_value"
                                                        value="<?php echo isset($mc_row[0]->max_value) ? htmlspecialchars($mc_row[0]->max_value, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                                </div>

                                                <!-- Price Input -->
                                                <div class="col-md-4" id="price_input" style="display: none;">
                                                    <label for="price" class="col-form-label">Price</label>
                                                    <input type="number" id="price" class="form-control" name="price"
                                                        value="<?php echo isset($mc_row[0]->price) ? htmlspecialchars($mc_row[0]->price, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                                </div>

                                                <!-- KM Input (for Kilometer selection) -->
                                                <div class="col-md-4" id="km_input" style="display: none;">
                                                    <label for="km_value" class="col-form-label">Per Kilometer Price</label>
                                                    <input type="number" id="km_value" class="form-control" name="km_value"
                                                        value="<?php echo isset($mc_row[0]->km_value) ? htmlspecialchars($mc_row[0]->km_value, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                                </div>

                                                <!-- Min Time Input (for Food selection) -->
                                                <div class="col-md-2" id="min_time_input" style="display: none;">
                                                    <label for="min_time" class="col-form-label">Min Time</label>
                                                    <input type="time" id="min_time" class="form-control" name="min_time"
                                                        value="<?php echo isset($mc_row[0]->min_time) ? htmlspecialchars($mc_row[0]->min_time, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                                </div>

                                                <!-- Max Time Input -->
                                                <div class="col-md-2" id="max_time_input" style="display: none;">
                                                    <label for="max_time" class="col-form-label">Max Time</label>
                                                    <input type="time" id="max_time" class="form-control" name="max_time"
                                                        value="<?php echo isset($mc_row[0]->max_time) ? htmlspecialchars($mc_row[0]->max_time, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                                </div>
                                            </div>
                                        </div>



                                        <!-- Submit Buttons -->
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
                                <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="<?php echo $isFilterApplied ? 'true' : 'false'; ?>" aria-controls="filterCollapse">
                                    <i class="fa-solid fa-filter"></i>
                                </button>
                            </div>
                            <div class="collapse <?php echo $isFilterApplied ? 'show' : ''; ?>" id="filterCollapse">
                                <div class="card-body">
                                    <form method="POST" class="mb-3">
                                        <div class="row align-items-end g-2">

                                            <!-- Expense Category -->
                                            <div class="col-md-3">
                                                <label for="expense_category_id" class="form-label fw-bold">Select Expense Category</label>
                                                <select name="expense_category_id" id="expense_category_id" class="form-select">
                                                    <option value="">Select Expense Category</option>
                                                    <?php
                                                    $selectedExpenseCategory = $_POST["expense_category_id"] ?? '';
                                                    $expenseCategoryQuery = "SELECT id, expense_category_name FROM expence_category";
                                                    $expenseCategoryResult = $ai_db->aiGetQueryObj($expenseCategoryQuery);

                                                    foreach ($expenseCategoryResult as $category) {
                                                        $selected = ($selectedExpenseCategory == $category->id) ? "selected" : "";
                                                        echo "<option value='{$category->id}' {$selected}>{$category->expense_category_name}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>



                                            <!-- Filter and Reset Buttons -->
                                            <div class="col-md-auto d-flex gap-2">
                                                <button type="submit" name="filter" class="btn btn-primary">
                                                    <i class="fas fa-filter"></i> Filter
                                                </button>
                                                <a href="<?php echo SITE_URL . $pageUrl . '?filter=open'; ?>
" class="btn btn-secondary" id="resetButton">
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
                                                                <th>Company Name</th>
                                                                <th>Expence Category</th>
                                                                <th>Expence Sub Category Name </th>
                                                                <th>Sales Executive </th>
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
                                                                    // Fetch sales executive names from team_person table
                                                                    $salesExecutives = [];
                                                                    if (!empty($row->sales_executive)) {
                                                                        $salesExecutiveIds = explode(',', $row->sales_executive);
                                                                        foreach ($salesExecutiveIds as $execId) {
                                                                            $execName = $ai_core->aiGetValue("team_person", "team_person_type_name", "id", $execId);
                                                                            if ($execName) {
                                                                                $salesExecutives[] = $execName;
                                                                            }
                                                                        }
                                                                    }

                                                                    // Loop through each sales executive and create a new row for each
                                                                    foreach ($salesExecutives as $salesExecutiveName) {
                                                            ?>
                                                                        <tr>
                                                                            <td><input class="form-check-input fs-base checkbox" type="checkbox" name="checked_id[]" id="checked_id" value="<?php echo $row->id; ?>"></td>
                                                                            <td><?php echo $counter++; ?></td>
                                                                            <td><?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?></td>
                                                                            <td><?php echo $ai_core->aiGetValue("expence_category", "expense_category_name", "id", $row->expense_category_id); ?></td>
                                                                            <td><?php echo $row->expense_sub_category_name; ?></td>
                                                                            <td><?php echo $salesExecutiveName; ?></td> <!-- Sales Executive in each row -->
                                                                            <td>
                                                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
                                                                                    <?php if ($row->status == 'Active') { ?>
                                                                                        <a href="<?php echo $pageurl . "?mode=Deactive&id=" . $row->id; ?>" class="badge bg-danger-subtle text-danger text-uppercase" style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                                                                                            Deactive
                                                                                        </a>
                                                                                    <?php } else { ?>
                                                                                        <a href="<?php echo $pageurl . "?mode=Active&id=" . $row->id; ?>" class="badge bg-success-subtle text-success text-uppercase" style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                                                                                            Active
                                                                                        </a>
                                                                                    <?php } ?>
                                                                                <?php } else {
                                                                                    echo $row->status;
                                                                                }  ?>
                                                                            </td>
                                                                            <td><?php echo formatDateTime($row->last_update); ?></td>
                                                                            <td>
                                                                                <div class="dropdown d-inline-block">
                                                                                    <button class="btn btn-subtle-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                                                        <i class="ri-more-fill align-middle"></i>
                                                                                    </button>
                                                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                                                        <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) { ?>
                                                                                            <li><a href="<?php echo $pageurl . '?mode=view&id=' . $row->id; ?>" class="dropdown-item text-warning"><i class="ri-eye-fill align-bottom me-2 text-warning"></i> View</a></li>
                                                                                        <?php } ?>
                                                                                        <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
                                                                                            <li><a href="<?php echo $pageurl . '?mode=edit&id=' . $row->id; ?>" class="dropdown-item text-info edit-item-btn"><i class="ri-pencil-fill align-bottom me-2 text-info"></i> Edit</a></li>
                                                                                        <?php } ?>
                                                                                        <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                                                            <li><a href="#" data-url="<?php echo $pageurl . '?mode=delete&id=' . $row->id; ?>" id="sa-warning" class="dropdown-item text-danger remove-item-btn">
                                                                                                    <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i> Delete
                                                                                                </a></li>
                                                                                        <?php } ?>
                                                                                    </ul>
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                            <?php
                                                                    } // End foreach salesExecutives
                                                                } // End foreach result
                                                            } // End if COUNT($result) > 0
                                                            ?>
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
        document.querySelector("form").addEventListener("submit", function() {
            document.getElementById("company_id").disabled = false;
        });
    </script>

    <script>
        $(document).ready(function() {
            // Initial load if editing
            const selectedCompanyID = '<?= isset($row_edit[0]->company_id) ? $row_edit[0]->company_id : ''; ?>';
            const selectedCategoryID = '<?= isset($row_edit[0]->expense_category_id) ? $row_edit[0]->expense_category_id : ''; ?>';

            if (selectedCompanyID !== '') {
                loadExpenseCategories(selectedCompanyID, selectedCategoryID);
            }

            $('#company_id').on('change', function() {
                const companyID = $(this).val();
                if (companyID !== '') {
                    loadExpenseCategories(companyID, '');
                } else {
                    $('#expense_category_id').html('<option value="">Select Expense Category</option>');
                }
            });

            function loadExpenseCategories(companyID, selectedID = '') {
                $.ajax({
                    type: 'POST',
                    url: 'get_expense_category_by_company.php',
                    data: {
                        company_id: companyID,
                        selected_id: selectedID
                    },
                    success: function(response) {
                        $('#expense_category_id').html(response);
                    }
                });
            }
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
            });
        </script>
    <?php } ?>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById('validationForm');
            const companySelect = document.getElementById('company_id');
            const expense_category_idSelect = document.getElementById('expense_category_id');
            const stateInput = document.getElementById('expense_sub_category_name');

            form.addEventListener('submit', function(e) {
                let isValid = true;

                // Validate Company (skip if disabled)
                if (!companySelect.disabled && companySelect.value.trim() === '') {
                    e.preventDefault(); // Prevent form submission
                    toastr.error('Please select the Company Name', 'Validation');
                    companySelect.focus();
                    isValid = false;
                    return; // Stop further validation if failed
                }

                // Validate Country (skip if disabled)
                if (!expense_category_idSelect.disabled && expense_category_idSelect.value.trim() === '') {
                    e.preventDefault();
                    toastr.error('Please select the  Expense Category Name', 'Validation');
                    expense_category_idSelect.focus();
                    isValid = false;
                    return;
                }

                // Validate State (skip if disabled)
                if (!stateInput.disabled && stateInput.value.trim() === '') {
                    e.preventDefault();
                    toastr.error('Please enter the Expence Sub Category Name', 'Validation');
                    stateInput.focus();
                    isValid = false;
                    return;
                }

                // If all validations pass
                if (isValid) {
                    // Optionally, disable the submit button or show a loader
                    // Example:
                    // document.querySelector("button[name='btn_submit']").disabled = true;
                    // document.querySelector("button[name='btn_submit']").innerText = 'Submitting...';
                }
            });
        });
    </script>

    <script>
        function toggleInputs() {
            var selectType = document.getElementById("select_type").value;
            var minInput = document.getElementById("min_input");
            var maxInput = document.getElementById("max_input");
            var priceInput = document.getElementById("price_input");
            var kmInput = document.getElementById("km_input");
            var minTimeInput = document.getElementById("min_time_input"); // Min Time
            var maxTimeInput = document.getElementById("max_time_input"); // Max Time

            if (selectType === "general") {
                minInput.style.display = "block";
                maxInput.style.display = "block";
                priceInput.style.display = "none";
                kmInput.style.display = "none";
                minTimeInput.style.display = "none";
                maxTimeInput.style.display = "none";
            } else if (selectType === "kilometer") {
                minInput.style.display = "none";
                maxInput.style.display = "none";
                priceInput.style.display = "none";
                kmInput.style.display = "block";
                minTimeInput.style.display = "none";
                maxTimeInput.style.display = "none";
            } else if (selectType === "food") {
                minInput.style.display = "none";
                maxInput.style.display = "none";
                priceInput.style.display = "block"; // Show Price input
                kmInput.style.display = "none";
                minTimeInput.style.display = "block"; // Show Min Time input
                maxTimeInput.style.display = "block"; // Show Max Time input
            } else {
                // Default case: Hide everything except the select box
                minInput.style.display = "none";
                maxInput.style.display = "none";
                priceInput.style.display = "none";
                kmInput.style.display = "none";
                minTimeInput.style.display = "none";
                maxTimeInput.style.display = "none";
            }
        }

        // Run function on page load in case an option is already selected
        document.addEventListener("DOMContentLoaded", function() {
            toggleInputs();
        });

        // Ensure the function runs on change event
        document.getElementById("select_type").addEventListener("change", toggleInputs);
    </script>



</body>

</html>