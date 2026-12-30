<?php
include('root/config.php');

$page_nmadd = " Add Team Expense ";
$page_nmupdate = " Edit Team Expense ";
$page_nmview = " View Team Expense ";

$page_nm = "Team Expense ";
$pageUrl = "team_expense";
$tableName = "team_expense";
$imageURL = "image/team_expense/";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_HR_TEAM;
$sub_menu_id = TEAM_EXPENSE_SUB_MENU;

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
        $company_name = $_POST['company_name'];
        $sales_person = trim($_POST['sales_person']);
        $exp_category = trim($_POST['exp_category']);
        $exp_sub_category = trim($_POST['exp_sub_category']);
        $amount = trim($_POST['amount']);
        $remark = trim($_POST['remark']);
        $exp_date = $_POST['exp_date'];

        $uploadDir = $imageURL;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $image_path = $ai_core->aiUpload($_FILES['cover_image'], $imageURL, 'image', $_POST['old_file_name']);
        $status = "Active";

        if ($_POST['id'] == '' && $_POST['mode'] == 'add') {
            $query = "INSERT INTO $tableName SET 
                company_name = '$company_name',
                sales_person = '$sales_person',
                exp_category = '$exp_category',
                exp_sub_category = '$exp_sub_category',
                amount = '$amount',
                remark = '$remark',
                exp_date = '$exp_date',
                image='" . $image_path . "',


                status = '$status'";
            $ai_db->aiQuery($query);
            $ai_core->aiGoPage($pageUrl . "?msg=1");
        }

        // EDIT
        if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
            $editqry = "UPDATE $tableName SET 
                company_name = '$company_name',
                sales_person = '$sales_person',
                exp_category = '$exp_category',
                exp_sub_category = '$exp_sub_category',
                amount = '$amount',
                exp_date = '$exp_date',
                image='" . $image_path . "',
                remark = '$remark'
                WHERE id = $id";
            $ai_db->aiQuery($editqry);
            $ai_core->aiGoPage($pageUrl . "?msg=2");
        }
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
} else {
    // LISTING

    $isFilterApplied = !empty($_REQUEST['filter']) || !empty($_POST['team_person_id']);

    $qry = "SELECT * FROM $tableName WHERE 1"; // 'WHERE 1' allows easy appending of conditions

    if (!empty($_POST["team_person_id"])) {
        $selectedTeamPersonId = (int)$_POST["team_person_id"];
        $qry .= " AND sales_person = $selectedTeamPersonId";
    }

    $qry .= " ORDER BY id ASC";

    $result = $ai_db->aiGetQueryObj($qry);
}

if ($id != '' && empty($duplicateError)) {
    // Only load from DB when there’s NO error in submission
    $qry1 = "SELECT * FROM $tableName WHERE id = $id";
    $mc_row = $ai_db->aiGetQueryObj($qry1);
}

// If there's an error (duplicate), repopulate with POST values
if (!empty($duplicateError)) {
    $mc_row[0] = (object)[
        'expense_category_name' => $expense_category_name,
        'company_name' => $company_name
    ];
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
                <button type="button" class="btn btn-sm p-0 fs-3xl header-item float-end btn-vertical-sm-hover" id="vertical-hover">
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
                                        <!-- <li class="breadcrumb-item active">Sales</li> -->
                                        <li class="breadcrumb-item active"><?php echo $page_nm; ?></li>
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

                                        <!-- Hidden Fields for Mode and ID -->
                                        <input type="hidden" name="mode" id="mode" value="<?php echo $_REQUEST['mode']; ?>" />
                                        <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>" />

                                        <!-- Company Name Field -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label class="label">Company</label>
                                                <span class="text-danger">*</span>
                                                <?php
                                                // Fetch companies
                                                $qrys = "SELECT * FROM company ORDER BY id ASC";
                                                $rows = $ai_db->aiGetQueryObj($qrys);

                                                // Check if only one company exists
                                                $singleCompany = (count($rows) === 1) ? $rows[0] : null;

                                                // Get selected company ID (if editing)
                                                $selectedCompanyID = isset($row_edit[0]->company_name) ? $row_edit[0]->company_name : '';
                                                ?>

                                                <select class="form-select" id="company_name" name="company_name" data-parsley-required="true" required
                                                    onchange="fetchExpenseCategories(this.value)"
                                                    <?php if ($_REQUEST['mode'] == "view") {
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

                                        <!-- team person neme -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label class="label">Person Name</label>
                                                <span class="text-danger">*</span>
                                                <?php
                                                // Fetch team persons based on company selection
                                                $qry_person = "SELECT * FROM team_person WHERE 1";
                                                if (!empty($selectedCompanyID)) {
                                                    $qry_person .= " AND company_name = '$selectedCompanyID'";
                                                }
                                                $qry_person .= " ORDER BY id ASC";
                                                $person_rows = $ai_db->aiGetQueryObj($qry_person);

                                                $selectedPersonID = isset($mc_row[0]->sales_person) ? $mc_row[0]->sales_person : '';
                                                ?>

                                                <div class="input-group">
                                                    <select class="form-select" id="sales_person" name="sales_person" required
                                                        <?php if ($_REQUEST['mode'] == "view") {
                                                            echo 'disabled';
                                                        } ?>>
                                                        <option value="">Select Person Name</option>
                                                        <?php foreach ($person_rows as $p_row) {
                                                            $selected = ($selectedPersonID == $p_row->id) ? 'selected' : '';
                                                        ?>
                                                            <option value="<?php echo $p_row->id; ?>" <?php echo $selected; ?>>
                                                                <?php echo $p_row->team_person_type_name; ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                    <div class="invalid-feedback">Please select the Person Name</div>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label class="label">Expense Category</label>
                                                <span class="text-danger">*</span>
                                                <select class="form-select" id="exp_category" name="exp_category" data-parsley-required="true" required>
                                                    <option value="">Select Expense Category</option>
                                                </select>
                                                <div class="invalid-feedback">Please select the Expense Category</div>
                                            </div>
                                        </div>


                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label class="label">Expense Sub Category</label>
                                                <span class="text-danger">*</span>
                                                <?php
                                                // Fetch Expense Sub Categories based on the selected company
                                                $qry_expense_sub_category = "SELECT * FROM expense_sub_category";
                                                if (!empty($selectedCompanyID)) {
                                                    $qry_expense_sub_category .= " WHERE company_name = '$selectedCompanyID'";
                                                }
                                                $qry_expense_sub_category .= " ORDER BY id ASC";
                                                $expense_sub_category_rows = $ai_db->aiGetQueryObj($qry_expense_sub_category);

                                                // Get the selected Expense Sub Category from the database for editing
                                                $selectedExpenseSubCategoryID = isset($mc_row[0]->exp_sub_category) ? $mc_row[0]->exp_sub_category : '';
                                                ?>

                                                <select class="form-select" id="exp_sub_category" name="exp_sub_category" data-parsley-required="true" required
                                                    <?php if ($_REQUEST['mode'] == "view") {
                                                        echo 'disabled';
                                                    } ?>>
                                                    <option value="">Select Expense Sub Category</option>
                                                    <?php foreach ($expense_sub_category_rows as $esc_row) {
                                                        $selected = ($selectedExpenseSubCategoryID == $esc_row->id) ? 'selected' : '';
                                                    ?>
                                                        <option value="<?php echo $esc_row->id; ?>" <?php echo $selected; ?>>
                                                            <?php echo $esc_row->expense_sub_category_name; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>

                                                <div class="invalid-feedback">Please select the Expense Sub Category</div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="amount">Amount</label>
                                            <input type="number" class="form-control" id="amount" name="amount" placeholder="Enter Amount"
                                                required readonly <?php if ($_REQUEST['mode'] == "view") {
                                                                        echo 'disabled';
                                                                    } ?>>

                                        </div>

                                        <!-- Expense Date -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label class="label">Expense Date</label>
                                                <span class="text-danger">*</span>
                                                <?php
                                                $currentDate = date('Y-m-d'); // Get the current date
                                                $selectedDate = isset($row_edit[0]->exp_date) ? $row_edit[0]->exp_date : $currentDate; // Use the existing date if available, otherwise set to current date
                                                $disabled = ($_REQUEST['mode'] == "view") ? 'disabled' : '';
                                                ?>
                                                <input type="date" class="form-control" id="exp_date" name="exp_date"
                                                    value="<?php echo $selectedDate; ?>"
                                                    max="<?php echo $currentDate; ?>" required <?php echo $disabled; ?>>
                                                <div class="invalid-feedback">Please select the expense date</div>
                                            </div>
                                        </div>



                                        <!-- Remark Textarea -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label class="label">Remark</label>
                                                <textarea class="form-control" id="remark" name="remark" placeholder="Enter remarks" rows="3"
                                                    <?php if ($_REQUEST['mode'] == "view") {
                                                        echo 'disabled';
                                                    } ?>><?php echo isset($mc_row[0]->remark) ? htmlspecialchars($mc_row[0]->remark) : ''; ?></textarea>
                                            </div>
                                        </div>

                                        <!-- image -->
                                        <div class="col-md-6">
                                            <label for="cover_image" class="form-label">image (Size: 528 × 472 px)</label>
                                            <?php if ($_REQUEST['mode'] != "view") { ?>
                                                <input type="file" name="cover_image" id="cover_image" class="form-control">
                                            <?php } ?>
                                            <?php if ($mc_row[0]->image != '') { ?>
                                                <img src="<?php echo $image . $mc_row[0]->image ?>" class="mt-2" width="200" />
                                            <?php } ?>
                                            <input type="hidden" name="old_file_name" id="old_file_name" value="<?php echo $mc_row[0]->image ?>" />
                                        </div>

                                        <!-- Form Submit and Back Buttons -->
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
                                            <!-- Follow-up Status Filter -->
                                            <div class="col-md-3">
                                                <label for="team_person_id" class="form-label fw-bold">Select Team Person Type</label>
                                                <select name="team_person_id" id="team_person_id" class="form-select">
                                                    <option value="">Select Team Person Type</option>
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

                                            <div class="col-md-3">
                                                <label for="month" class="form-label fw-bold">Select Month</label>
                                                <select name="month" id="month" class="form-select">
                                                    <option value="">Select Month</option>
                                                    <?php
                                                    $selectedMonth = $_POST['month'] ?? date('m');
                                                    for ($m = 1; $m <= 12; $m++) {
                                                        $monthValue = str_pad($m, 2, '0', STR_PAD_LEFT);
                                                        $monthName = date('F', mktime(0, 0, 0, $m, 10));
                                                        $selected = ($selectedMonth == $monthValue) ? 'selected' : '';
                                                        echo "<option value='$monthValue' $selected>$monthName</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>




                                            <!-- Filter and Reset Buttons -->
                                            <div class="col-md-auto d-flex gap-2">
                                                <button type="submit" name="filter" class="btn btn-primary">
                                                    <i class="fas fa-filter"></i> Filter
                                                </button>

                                                <a href="<?php echo SITE_URL . $pageUrl . '?filter=open'; ?>" class="btn btn-secondary">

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
                                        <h5 class="card-title mb-0">List Of <?php echo $page_nm; ?> </h5>
                                        <?php if (@$_REQUEST['mode'] != 'add') { ?>
                                            <div class="d-flex justify-content-end">
                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                    <a id="delete_all" class="btn btn-danger m-1 d-none">
                                                        <i class="mdi mdi-trash-can"></i>
                                                    </a>
                                                <?php } ?>
                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag')) { ?>
                                                    <a href="<?php echo $pageurl . '?mode=add'; ?>" class="btn btn-success m-1"
                                                        title="Add New"><i class="mdi mdi-account-plus"></i> Add New
                                                    </a>
                                                <?php } ?>
                                            </div>
                                        <?php } ?>
                                    </div>
                                    <?php
                                    $isFilterApplied = !empty($_POST['filter']) || !empty($_POST['team_person_id']) || !empty($_POST['month']);


                                    $where = ' WHERE 1 ';
                                    if (isset($_SESSION['e_id'])) {
                                        $where .= " AND te.sales_person = '" . $_SESSION['e_id'] . "'";
                                    }

                                    if (!empty($_POST['team_person_id'])) {
                                        $selectedTeamPerson = $_POST['team_person_id'];
                                        $where .= " AND te.sales_person = '" . $selectedTeamPerson . "'";
                                    }
                                    if (!empty($_POST['month'])) {
                                        $selectedMonth = $_POST['month'];
                                        $where .= " AND MONTH(te.exp_date) = '" . $selectedMonth . "'";
                                    }

                                    $all_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'all_data_flag');
                                    $personal_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'personal_data_flag');

                                    if ($all_data == 1) {
                                        $where .= "";
                                    } else if ($personal_data == 1) {
                                        $where .= " AND te.sales_person='" . $_SESSION['aid'] . "'";
                                    }

                                    // Fetch all salespersons who have recorded expenses
                                    $salespersonsQry = "SELECT c.company_name, tp.team_person_type_name AS person_name, tp.id, tp.employee_code
                                    FROM team_person tp
                                    LEFT JOIN company c ON c.id = tp.company_id
                                    WHERE tp.id IN (
                                        SELECT DISTINCT sales_person 
                                        FROM team_expense te
                                        $where
                                    )";

                                    $salespersons = $ai_db->aiGetQueryObj($salespersonsQry);
                                    $selectedMonth = $_POST['month'] ?? date('m'); // selected or current month
                                    $currentYear = date('Y');
                                    $daysInMonth = cal_days_in_month(CAL_GREGORIAN, (int)$selectedMonth, $currentYear);

                                    ?>

                                    <div class="card-body">
                                        <div id="example_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <h4 class="text-center fw-bold">
                                                        EXPENSE REPORT - <?= date("F", mktime(0, 0, 0, $selectedMonth, 10)) . " $currentYear"; ?>
                                                    </h4>


                                                    <div class="table-responsive" style="max-height: 500px; overflow-x: auto;">
                                                        <table class="table table-bordered text-center">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th rowspan="2">Sales Person & Employee Code</th>
                                                                    <th colspan="<?= $daysInMonth ?>">Days</th>
                                                                    <th rowspan="2">Total (₹)</th>
                                                                </tr>
                                                                <tr>
                                                                    <?php for ($i = 1; $i <= $daysInMonth; $i++) echo "<th>$i</th>"; ?>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                $grandTotalPass = 0;
                                                                $grandTotalReject = 0;

                                                                foreach ($salespersons as $row) {
                                                                    echo "<tr class='expense-row' data-id='{$row->id}' data-name='{$row->person_name}'>";
                                                                    echo "<td>{$row->person_name} - {$row->employee_code}</td>";

                                                                    $totalPass = 0;
                                                                    $totalReject = 0;

                                                                    for ($i = 1; $i <= $daysInMonth; $i++) {
                                                                        $searchDate = "$currentYear-$selectedMonth-" . str_pad($i, 2, '0', STR_PAD_LEFT);

                                                                        $query = "SELECT id, exp_date, SUM(amount) AS reject_amount, SUM(pass_amount) AS pass_amount 
                                                                        FROM team_expense 
                                                                        WHERE sales_person = '{$row->id}' 
                                                                        AND DATE(exp_date) = '$searchDate' 
                                                                        GROUP BY DATE(exp_date)";



                                                                        $result = $ai_db->aiGetQueryObj($query);
                                                                        $rejectAmount = $result[0]->reject_amount ?: 0;
                                                                        $passAmount = $result[0]->pass_amount ?: 0;
                                                                        $expense_id = $result[0]->id ?? '';

                                                                        // Construct display format
                                                                        $expenseDisplay = "-";
                                                                        if ($rejectAmount > 0 || $passAmount > 0) {
                                                                            $expenseDisplay = "<div style='text-align: center;'>";
                                                                            if ($rejectAmount > 0) {
                                                                                $expenseDisplay .= "<div><a href='#' class='clickable-expense' 
                                            data-expense-id='{$expense_id}' 
                                            data-sales-person-id='{$row->id}' 
                                            data-date='{$searchDate}' 
                                            data-toggle='modal' 
                                            data-target='#expenseModal'>R ₹" . number_format($rejectAmount, 2) . "</a></div>";
                                                                            }
                                                                            if ($passAmount > 0) {
                                                                                $expenseDisplay .= "<div><a href='#' class='clickable-expense' 
                                            data-expense-id='{$expense_id}' 
                                            data-sales-person-id='{$row->id}' 
                                            data-date='{$searchDate}' 
                                            data-toggle='modal' 
                                            data-target='#expenseModal'>P ₹" . number_format($passAmount, 2) . "</a></div>";
                                                                            }
                                                                            $expenseDisplay .= "</div>";
                                                                        }

                                                                        echo "<td>{$expenseDisplay}</td>";
                                                                        $totalPass += $passAmount;
                                                                        $totalReject += $rejectAmount;
                                                                    }

                                                                    echo "<td>
                                    <div style='text-align: center;'>
                                        <div>R ₹" . number_format($totalReject, 2) . "</div>
                                        <div>P ₹" . number_format($totalPass, 2) . "</div>
                                    </div>
                                  </td>
                                  </tr>";

                                                                    $grandTotalPass += $totalPass;
                                                                    $grandTotalReject += $totalReject;
                                                                }
                                                                ?>
                                                                <tr class="table-light fw-bold">
                                                                    <td>Grand Total</td>
                                                                    <?php
                                                                    for ($i = 1; $i <= $daysInMonth; $i++) {
                                                                        $query = "SELECT SUM(amount) AS reject_amount, SUM(pass_amount) AS pass_amount 
                                                                        FROM team_expense 
                                                                        WHERE DAY(exp_date) = '$i' 
                                                                        AND MONTH(exp_date) = '$selectedMonth' 
                                                                        AND YEAR(exp_date) = '$currentYear'";



                                                                        if (!empty($_POST['team_person_id'])) {
                                                                            $query .= " AND sales_person = '" . $_POST['team_person_id'] . "'";
                                                                        }



                                                                        $result = $ai_db->aiGetQueryObj($query);
                                                                        $rejectAmount = $result[0]->reject_amount ?: 0;
                                                                        $passAmount = $result[0]->pass_amount ?: 0;

                                                                        // Construct display format for Grand Total row
                                                                        $expenseDisplay = "-";
                                                                        if ($rejectAmount > 0 || $passAmount > 0) {
                                                                            $expenseDisplay = "<div style='text-align: center;'>";
                                                                            if ($rejectAmount > 0) {
                                                                                $expenseDisplay .= "<div>R ₹" . number_format($rejectAmount, 2) . "</div>";
                                                                            }
                                                                            if ($passAmount > 0) {
                                                                                $expenseDisplay .= "<div>P ₹" . number_format($passAmount, 2) . "</div>";
                                                                            }
                                                                            $expenseDisplay .= "</div>";
                                                                        }

                                                                        echo "<td>{$expenseDisplay}</td>";
                                                                    }
                                                                    ?>
                                                                    <td>
                                                                        <div style="text-align: center;">
                                                                            <div>R ₹<?= number_format($grandTotalReject, 2); ?></div>
                                                                            <div>P ₹<?= number_format($grandTotalPass, 2); ?></div>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            </tbody>

                                                        </table>
                                                    </div>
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
            <!-- End Page-content -->
            <?php include("include/footer.php"); ?>
        </div>
        <!-- end main content-->
    </div>


    <!-- Expense Detail Modal -->
    <div class="modal fade" id="expenseModal" tabindex="-1" aria-labelledby="expenseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="expenseModalLabel">Expense Detail</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- <input type="hidden" id="hiddenExpenseId"> Hidden Input for Expense ID -->

                    <h6><b>Sales Person Name:</b> <span id="employeeName"></span></h6>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Category</th>
                                    <th>Sub Category</th>
                                    <th>Remark</th>
                                    <th>Created Date Time</th>
                                    <th>Expense Date</th>
                                    <th>Requested Amount</th>
                                    <th>Pass Amount</th>
                                    <th>Attachment</th>
                                    <th>Status</th>
                                    <th>Last Updated</th>
                                </tr>
                            </thead>
                            <tbody id="expenseDetailsBody">
                                <!-- Data will be loaded here via AJAX -->
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="6" class="text-end"><b>Total Requested</b></td>
                                    <td id="totalAmount">₹0.00</td>
                                    <td id="totalPassAmount">₹0.00</td> <!-- New Total Pass Amount -->
                                    <td colspan="3"></td>
                                </tr>
                            </tfoot>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Viewing Attachment -->
    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Attachment Preview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <!-- Image will be inserted here -->
                </div>
            </div>
        </div>
    </div>




    <!-- Expense Image Modal -->
    <div id="expenseImageModal" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg"> <!-- Large size for better view -->
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">View Expense Attachment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="expenseModalImage" src="" class="img-fluid" style="max-width: 100%; height: auto;">
                </div>
            </div>
        </div>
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
        $(document).on("click", ".expense-image", function() {
            let attachmentPath = $(this).data("attachment"); // Get the image path from the data attribute
            let baseURL = "<?php echo $imageURL; ?>"; // PHP base URL
            let imageUrl = baseURL + attachmentPath; // Combine base URL with attachment path

            if (!attachmentPath) {
                console.error("Image URL not found!");
                return;
            }

            $("#expenseModalImage").attr("src", imageUrl);
            $("#expenseImageModal").modal("show");
        });
    </script>
    <script>
        $(document).ready(function() {
            function fetchExpenseCategories(company_id) {
                if (company_id) {
                    $.ajax({
                        url: "fetch_expense_categories.php",
                        type: "POST",
                        data: {
                            company_id: company_id
                        },
                        success: function(response) {
                            $("#exp_category").prop("disabled", false).html(response);
                        }
                    });
                } else {
                    $("#exp_category").prop("disabled", true).html('<option value="">Select Expense Category</option>');
                }
            }

            // Check if a company is already selected on page load (edit mode)
            var selectedCompanyID = $("#company_name").val();
            if (selectedCompanyID !== "") {
                fetchExpenseCategories(selectedCompanyID); // Fetch categories on page load
                $("#exp_category").prop("disabled", false); // Enable category dropdown
            }

            // Fetch categories when company is changed
            $("#company_name").change(function() {
                fetchExpenseCategories($(this).val());
            });

            $('#sales_person').change(function() {
                var companyId = $('#company_name').val();
                fetchExpenseCategories(companyId);
                var categoryId = $(this).val();
                var PersonName = $('#sales_person').val();
                $('#exp_sub_category').prop('disabled', true).html('<option value="">Select Expense Sub Category</option>');
                $('#amount').val('').attr('min', '').attr('max', '').prop('readonly', true); // Reset amount field
                fetchExpenseSubCategories(categoryId, PersonName)
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            // Prevent modal from closing when clicking outside, only close on "X" button
            $("#expenseModal").modal({
                backdrop: 'static', // Prevent closing when clicking outside
                keyboard: false // Disable closing using the keyboard (ESC key)
            });

            // Manually close the modal when the close button is clicked
            $(document).on("click", ".btn-close", function() {
                $("#expenseModal").modal("hide");
            });
        });
    </script>


    <script>
        $(document).ready(function() {
            // Disable fields initially
            $('#sales_person').prop('disabled', true);
            $('#exp_sub_category').prop('disabled', true);
            $('#amount').prop('readonly', true); // Amount field starts as read-only

            var minAmount = 0,
                maxAmount = 0;

            // Check if a company is already selected on page load
            var selectedCompanyId = $('#company_name').val();
            if (selectedCompanyId !== "") {
                // $('#company_name').prop('disabled', true); // Keep company name disabled if pre-selected
                loadSalesPersons(selectedCompanyId); // Load the sales persons for the selected company
            }

            // Function to load sales persons based on company selection
            function loadSalesPersons(companyId) {
                $('#sales_person').prop('disabled', true).html('<option value="">Select Person Name</option>');

                if (companyId !== "") {
                    $.ajax({
                        type: "POST",
                        url: "fetch_team_person.php",
                        data: {
                            company_id: companyId
                        },
                        success: function(response) {
                            $('#sales_person').prop('disabled', false).html(response);
                        }
                    });
                }
            }

            // Load Team Person Based on Company Selection
            $('#company_name').change(function() {
                var companyId = $(this).val();
                loadSalesPersons(companyId);
            });

            function fetchExpenseSubCategories(categoryId, PersonName) {
                if (categoryId && PersonName) {
                    $.ajax({
                        type: "POST",
                        url: "fetch_expense_subcategory.php",
                        data: {
                            category_id: categoryId,
                            person_name: PersonName
                        },
                        success: function(response) {
                            $('#exp_sub_category').prop('disabled', false).html(response);
                            // console.log(response);
                        }
                    });
                }
            }

            // Load Expense Sub-Category Based on Category Selection
            $('#exp_category').change(function() {
                var categoryId = $(this).val();
                var PersonName = $('#sales_person').val();
                $('#exp_sub_category').prop('disabled', true).html('<option value="">Select Expense Sub Category</option>');
                $('#amount').val('').attr('min', '').attr('max', '').prop('readonly', true); // Reset amount field
                fetchExpenseSubCategories(categoryId, PersonName)
            });




            // Update Amount field based on selected Expense Sub Category
            $('#exp_sub_category').change(function() {
                var selectedOption = $(this).find(':selected');
                minAmount = parseFloat(selectedOption.data('min')) || 0;
                maxAmount = parseFloat(selectedOption.data('max')) || 0;
                var expenseType = selectedOption.data('type'); // Get expense type
                var defaultPrice = parseFloat(selectedOption.data('price')) || 0;

                // Set min/max values
                $('#amount').val('').attr('min', minAmount).attr('max', maxAmount);

                if (expenseType === "food" && defaultPrice > 0) {
                    $('#amount').val(defaultPrice).prop('readonly', true); // Set price and keep read-only
                } else {
                    $('#amount').prop('readonly', false); // Enable for other types
                }
            });

            // Validate amount on blur
            $('#amount').on('blur', function() {
                var enteredValue = parseFloat($(this).val());

                if (enteredValue < minAmount || enteredValue > maxAmount) {
                    toastr.error(`Please enter an amount between ${minAmount} and ${maxAmount}`);
                    $(this).val('').addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });
        });
    </script>
    <?php
    $update_flag = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag');
    $insert_flag = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag');
    ?>


    <script>
        $(document).on("click", ".clickable-expense", function() {
            let expenseId = $(this).data("expense-id");
            let salesPersonId = $(this).data("sales-person-id");
            let expenseDate = $(this).data("date");


            let update_flag = "<?php echo $update_flag; ?>";
            let insert_flag = "<?php echo $insert_flag; ?>";



            let employeeName = $(this).closest("tr").data("name");
            $("#employeeName").text(employeeName);

            $.ajax({
                url: "fetch_expense_details.php",
                type: "POST",
                data: {
                    expense_id: expenseId,
                    sales_person_id: salesPersonId,
                    expense_date: expenseDate
                },
                dataType: "json",
                success: function(response) {
                    let tbody = $("#expenseDetailsBody");
                    tbody.empty();
                    let totalAmount = 0;
                    let totalPassAmount = 0; // Initialize total pass amount

                    if (response.length > 0) {
                        response.forEach(function(row) {
                            totalAmount += parseFloat(row.requested_amount);
                            totalPassAmount += parseFloat(row.pass_amount) || 0; // Handle null or undefined values

                            let isDisabled = row.expense_status ? 'disabled' : '';
                            let isPassSelected = row.expense_status === 'Pass';
                            let isRejectSelected = row.expense_status === 'Reject';

                            tbody.append(`
                            <tr data-expense-id="${row.expense_id}">
                                <td>${row.expense_id}</td>
                                <td>${row.expense_category_name}</td>
                                <td>${row.expense_sub_category_name}</td>
                                <td>${row.remark}</td>
                                <td>${new Date(row.expense_date).toLocaleDateString("en-GB")}</td>
                                <td>${new Date(row.expense_date).toLocaleDateString("en-GB")}</td>
                                <td>₹${parseFloat(row.requested_amount).toFixed(2)}</td>
                                <td>₹${isNaN(parseFloat(row.pass_amount)) ? "0.00" : parseFloat(row.pass_amount).toFixed(2)}</td>

                                <td>
                                    ${row.attachment == "" 
                                        ? `<p>No Attachment</p>` 
                                        : `<img src="<?php echo $imageURL; ?>${row.attachment}" class="expense-image" style="width:150px; height:auto; cursor:pointer;" alt="Expense Attachment">`}
                                </td>

                                <td>
                                    <select class="form-select expense-status" ${row.insert_flag ? 'disabled' : ''}>
                                        <option value="">Select Option</option>
                                        <option value="Pass" ${row.expense_status === 'Pass' ? 'selected' : ''}>Pass</option>
                                        <option value="Reject" ${row.expense_status === 'Reject' ? 'selected' : ''}>Reject</option>
                                    </select>
                                    <input type="number" class="form-control pass-amount mt-1 ${row.expense_status === 'Pass' ? '' : 'd-none'}" 
                                        placeholder="Enter Pass Amount" value="${row.pass_amount || ''}" ${row.insert_flag ? 'disabled' : ''}>
                                    <input type="text" class="form-control expense-remark mt-1 ${row.expense_status ? '' : 'd-none'}" 
                                        placeholder="Enter Remark" value="${row.exp_status_remark || ''}" ${row.insert_flag ? 'disabled' : ''}>
                                    ${
                                        insert_flag == 1
                                            ? `<button class="btn btn-sm btn-primary save-status mt-1" data-expense-id="${row.expense_id}">Save</button>`
                                            : ''
                                    }
                                    ${
                                        update_flag == 1
                                            ? `<button class="btn btn-sm btn-danger delete-expense mt-1" data-expense-id="${row.expense_id}">
                                                    <i class="fa fa-trash"></i>
                                            </button>`
                                            : ''
                                    }
                                </td>
                                <td class="last-update">${formatDate(row.last_update)}</td>
                            </tr>
                            `);
                        });

                        $("#totalAmount").text(`₹${totalAmount.toFixed(2)}`);
                        $("#totalPassAmount").text(`₹${totalPassAmount.toFixed(2)}`); // Update Pass Amount Total
                    } else {
                        tbody.append('<tr><td colspan="9" class="text-center">No expense details found</td></tr>');
                    }

                    $("#expenseModal").modal("show");
                },
                error: function() {
                    alert("Error fetching expense details.");
                }
            });
        });

        // DELETE EXPENSE FUNCTIONALITY
        $(document).on("click", ".delete-expense", function() {
            let row = $(this).closest("tr");
            let expenseId = $(this).data("expense-id");

            Swal.fire({
                title: "Are you sure?",
                text: "This expense will be permanently deleted.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    let deleteBtn = row.find(".delete-expense");
                    deleteBtn.html('<i class="fa fa-spinner fa-spin"></i>').prop("disabled", true);

                    $.ajax({
                        url: "delete_expense.php",
                        type: "POST",
                        data: {
                            expense_id: expenseId
                        },
                        dataType: "json",
                        success: function(response) {
                            if (response.status === "success") {
                                row.remove();
                                showToast("Expense deleted successfully", "success");

                                // Redirect to team_expense.php after a short delay
                                setTimeout(function() {
                                    window.location.href = "team_expense.php";
                                }, 3000);
                            } else {
                                showToast(response.message, "error");
                            }
                        },
                        error: function() {
                            showToast("Error deleting expense.", "error");
                        }
                    });
                }
            });
        });

        function formatDate(dateString) {
            if (!dateString) return "-"; // Handle null values

            let dateObj = new Date(dateString);
            let day = String(dateObj.getDate()).padStart(2, '0');
            let month = String(dateObj.getMonth() + 1).padStart(2, '0'); // Months are 0-based
            let year = dateObj.getFullYear();

            let hours = dateObj.getHours();
            let minutes = String(dateObj.getMinutes()).padStart(2, '0');

            let ampm = hours >= 12 ? 'PM' : 'AM';
            hours = hours % 12 || 12; // Convert 24-hour to 12-hour format

            return `${day}-${month}-${year} ${hours}:${minutes} ${ampm}`;
        }


        // Function to show Toastr notifications
        function showToast(message, type) {
            toastr.options = {
                closeButton: true,
                progressBar: true,
                positionClass: "toast-top-right",
                timeOut: "3000"
            };

            if (type === "success") {
                toastr.success(message);
            } else {
                toastr.error(message);
            }
        }

        // Show stored toast message after redirection
        $(document).ready(function() {
            let message = localStorage.getItem("toastMessage");
            let type = localStorage.getItem("toastType");

            if (message) {
                showToast(message, type);
                localStorage.removeItem("toastMessage");
                localStorage.removeItem("toastType");
            }
        });

        // Show/hide fields based on status selection
        $(document).on("change", ".expense-status", function() {
            let row = $(this).closest("tr");
            let status = $(this).val();
            let passAmountField = row.find(".pass-amount");
            let remarkField = row.find(".expense-remark");

            if (status === "Pass") {
                passAmountField.removeClass("d-none");
                remarkField.removeClass("d-none");
            } else if (status === "Reject") {
                passAmountField.addClass("d-none").val("");
                remarkField.removeClass("d-none");
            } else {
                passAmountField.addClass("d-none").val("");
                remarkField.addClass("d-none").val("");
            }
        });

        // Save status via AJAX with Toastr notification and redirection
        // Save status via AJAX with Toastr notification and redirection
        $(document).on("click", ".save-status", function() {
            let row = $(this).closest("tr");
            let expenseId = $(this).data("expense-id");
            let status = row.find(".expense-status").val();
            let passAmount = parseFloat(row.find(".pass-amount").val()) || 0;
            let remark = row.find(".expense-remark").val();
            let requestedAmount = parseFloat(row.find("td:nth-child(7)").text().replace("₹", "")) || 0; // Extract requested amount

            if (!status) {
                showToast("Please select a status.", "error");
                return;
            }

            if (status === "Pass") {
                if (!passAmount || passAmount <= 0) {
                    showToast("Please enter a valid pass amount.", "error");
                    return;
                }

                if (passAmount > requestedAmount) {
                    showToast("Pass amount cannot be more than the requested amount.", "error");
                    return;
                }
            }

            if (!remark.trim()) {
                showToast("Please enter a remark.", "error");
                return;
            }

            $.ajax({
                url: "update_expense_status.php",
                type: "POST",
                data: {
                    expense_id: expenseId,
                    status: status,
                    pass_amount: status === "Pass" ? passAmount : null,
                    remark: remark
                },
                dataType: "json",
                success: function(response) {
                    if (response.status === "success") {
                        localStorage.setItem("toastMessage", response.message);
                        localStorage.setItem("toastType", "success");

                        let row = $('tr[data-expense-id="' + response.expense_id + '"]');
                        row.find(".last-update").text(response.last_update);
                        row.find(".expense-status").prop("disabled", true);
                        row.find(".delete-expense").remove();

                        showToast(response.message, "success");

                        setTimeout(() => {
                            window.location.href = "team_expense.php";
                        }, 1000);
                    } else {
                        showToast(response.message, "error");
                    }
                }
            });
        });


        // Function to show Toastr notifications
        function showToast(message, type) {
            toastr.options = {
                closeButton: true,
                progressBar: true,
                positionClass: "toast-top-right",
                timeOut: "3000"
            };

            if (type === "success") {
                toastr.success(message);
            } else {
                toastr.error(message);
            }
        }

        // Show stored toast message after redirection
        $(document).ready(function() {
            let message = localStorage.getItem("toastMessage");
            let type = localStorage.getItem("toastType");

            if (message) {
                showToast(message, type);
                localStorage.removeItem("toastMessage"); // Clear message after displaying
                localStorage.removeItem("toastType");
            }
        });
    </script>




    <script>
        $('#example').on('draw.dt', function() {
            $('[data-bs-toggle="dropdown"]').dropdown();
        });
        $('#example').DataTable({
            responsive: true, // or scrollX: true
        });
    </script>
    <script>
        $(document).ready(function() {

            // Confirm password focus out validation
            $("#cm_password").focusout(function() {
                var password = $("#password").val();
                var cm_password = $("#cm_password").val();

                if (password != cm_password) {
                    toastr.error('Password and Confirm Password do not match. Please enter correctly!', 'Warning', {
                        closeButton: true,
                        progressBar: true,
                        timeOut: 2000,
                        positionClass: 'toast-top-right'
                    });
                    document.getElementById('cm_password').value = "";
                }
            });

            const form = document.getElementById("validationForm");
            const password = document.getElementById("password");
            const confirmPassword = document.getElementById("cm_password");

            form.addEventListener("submit", function(event) {
                let isValid = true;

                // Password Length Validation
                if (password.value.length < 6) {
                    isValid = false;
                    toastr.error('Password must be at least 6 characters long.', 'Error', {
                        closeButton: true,
                        progressBar: true,
                        timeOut: 2000,
                        positionClass: 'toast-top-right'
                    });
                }

                // Prevent form submission if validation fails
                if (!isValid) {
                    event.preventDefault();
                    event.stopPropagation();
                }
            });

            // Reset error messages on input change (optional for Toastr)
            password.addEventListener("input", function() {
                password.setCustomValidity("");
            });

            confirmPassword.addEventListener("input", function() {
                confirmPassword.setCustomValidity("");
            });
        });
    </script>
    <!-- filter validation   -->
    <script>
        cment.addEventListener("DOMContentLoaded", function() {
            document.querySelector("button[name='filter']").addEventListener("click", function(event) {
                var companyName = document.getElementById("company_name").value.trim();
                var ownerName = document.getElementById("owner_name").value.trim();
                var email = document.getElementById("email").value.trim();
                var phone = document.getElementById("phone").value.trim();

                if (companyName === "" && ownerName === "" && email === "" && phone === "") {
                    event.preventDefault(); // Prevent form submission
                    Swal.fire({
                        icon: "warning",
                        title: 'No Filter Selected!',
                        text: "Please enter at least one field to apply the filter.",
                        confirmButtonColor: "#3085d6",
                        confirmButtonText: "OK"
                    });
                }
            });
        });

        $(document).ready(function() {
            $('#exp_category').change(function() {
                var categoryID = $(this).val();
                var companyID = $('#company_name').val();

                console.log("Category ID:", categoryID);
                console.log("Company ID:", companyID);

                if (categoryID && companyID) {
                    $.ajax({
                        type: 'POST',
                        url: 'fetch_expense_sub_category.php',
                        data: {
                            category_id: categoryID,
                            company_id: companyID
                        },
                        success: function(response) {
                            console.log("Response:", response); // Debug the response
                            $('#exp_sub_category').html(response);
                        },
                        error: function(xhr, status, error) {
                            console.error("AJAX Error:", error);
                        }
                    });
                } else {
                    $('#exp_sub_category').html('<option value="">Select Expense Sub Category</option>');
                }
            });
        });
    </script>
</body>

</html>