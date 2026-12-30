<?php
include('root/config.php');
$page_nmadd = " Add Payment Receipt";
$page_nmupdate = " Edit Payment Receipt";
$page_nmview = " View Payment Receipt";

$page_nm = "Payment Receipt";
$pageUrl = "account_receipt_crud.php";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_ACCOUNT;
$sub_menu_id = PAYMENT_RECEIPT_SUB_MENU;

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

    // FORM SUBMISSION HANDLER
    if (isset($_POST['btn_submit'])) {

        $company_id       = $_POST['company_id'];
        $customer_id      = $_POST['customer_id'];
        $date_of_receipt  = $_POST['payment_date'];
        $customer_type_id = $_POST['customer_type_id'];
        $receipt_type     = $_POST['receipt_type'];
        $team_person_id   = $_POST['team_person_id'];
        $payment_by       = $_POST['payment_by'];
        $type             = $_POST['type'];
        $amount           = $_POST['amount'];
        $cheque_no        = $_POST['cheque_no'];
        $remarks          = $_POST['remark'];
        $receipt_id       = $_POST['receipt_id'];
        $status           = "Active";

        // ADD RECORD
        if ($_POST['id'] == '' && $_POST['mode'] == 'add') {
            $sql = "SELECT count(*) as total FROM payment_receipt ORDER BY id DESC LIMIT 1";
            $resultReceipt = $ai_db->aiGetQuery($sql);

            if (count($resultReceipt) > 0) {
                $lastReceiptNo = $resultReceipt[0]['total'];
                $nextNumber = intval($lastReceiptNo) + 1;
            } else {
                $nextNumber = 1;
            }

            $receiptNo = "RCP-" . date("Ymd") . "-" . str_pad($nextNumber, 3, "0", STR_PAD_LEFT);

            $query = "INSERT INTO payment_receipt SET 
                company_id = '$company_id',
                customer_id = '$customer_id',
                customer_type_id = '$customer_type_id',
                date_of_receipt = '$date_of_receipt',
                receipt_type = '$receipt_type',
                receipt_id = '$receipt_id',
                team_person_id = '$team_person_id',
                payment_by = '$payment_by',
                payment_type = '$type',
                amount = '$amount',
                cheque_no = '$cheque_no',
                receipt_no = '$receiptNo',
                remark = '$remarks',
                approval_status = 'Pending',
                status = '$status'";
            $ai_db->aiQuery($query);
            $ai_core->aiGoPage($pageUrl . "?msg=1");
        }

        // EDIT RECORD
        if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
            $editqry = "UPDATE payment_receipt SET 
                company_id = '$company_id',
                customer_id = '$customer_id',
                date_of_receipt = '$date_of_receipt',
                customer_type_id = '$customer_type_id',
                receipt_type = '$receipt_type',
                team_person_id = '$team_person_id',
                payment_by = '$payment_by',
                payment_type = '$type',
                amount = '$amount',
                cheque_no = '$cheque_no',
                remark = '$remarks',
                status = '$status'
                WHERE id = $id";
            $ai_db->aiQuery($editqry);
            $ai_core->aiGoPage($pageUrl . "?msg=2");
        }
    }

    // STATUS ACTIVE
    if ($_GET['id'] != '' && $_GET['mode'] == 'Active') {
        $editqry2 = "UPDATE payment_receipt SET 
            status='Active'
            WHERE id=" . $id;
        $ai_db->aiQuery($editqry2);
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }

    // STATUS DEACTIVE
    if ($_GET['id'] != '' && $_GET['mode'] == 'Deactive') {
        $editqry2 = "UPDATE payment_receipt SET 
            status='Inactive'
            WHERE id=" . $id;
        $ai_db->aiQuery($editqry2);
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }

    // DELETE RECORD (SOFT DELETE)
    if ($_GET['mode'] == 'delete' && $id != '') {
        $sqlPayment = "SELECT * FROM payment_receipt WHERE id = $id";
        $resultPayment = $ai_db->aiGetQueryObj($sqlPayment);
        $amount = $resultPayment[0]->amount;

        $sqlTransaction = "SELECT * FROM account_transaction WHERE payment_receipt_id = $id";
        $resultTransaction = $ai_db->aiGetQueryObj($sqlTransaction);
        $transactionId = $resultTransaction[0]->id;

        $qry_del = "UPDATE payment_receipt SET is_deleted = 'Yes' WHERE id=" . $id;
        $ai_db->aiQuery($qry_del);

        $qry_del = "UPDATE account_transaction SET is_deleted = 'Yes' WHERE payment_receipt_id=" . $id;
        $ai_db->aiQuery($qry_del);

        $qry_del = "UPDATE account_transaction SET remaining_amount = remaining_amount + $amount WHERE id > $transactionId";
        $ai_db->aiQuery($qry_del);

        $ai_core->aiGoPage($pageUrl . "?msg=7");
    }

    // FETCH RECORD FOR EDIT/VIEW
    if ($id != '') {
        $qry = "SELECT * FROM payment_receipt WHERE id=" . $id;
        $row_edit = $ai_db->aiGetQueryObj($qry);
    }
} else {
    // FETCH ALL RECORDS FOR LISTING (EXCLUDE SOFT DELETED)
    $qry = "SELECT * FROM payment_receipt WHERE is_deleted != 'Yes' ORDER BY id ASC";
    $result = $ai_db->aiGetQueryObj($qry);
}

// FETCH RECORD AFTER POST (FOR EDIT)
if ($id != '') {
    $qry1 = "SELECT * FROM payment_receipt WHERE id = $id";
    $mc_row = $ai_db->aiGetQueryObj($qry1);
}

if ($_SESSION['login_type'] == "ADMIN") {
    $add_status = "1";
    $edit_status = "1";
    $delete_status = "1";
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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- jsvectormap css -->
    <?php include("include/css.php"); ?>
    <style>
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
                                            <a class="" href="#Account" data-bs-toggle="collapse" role="button"
                                                aria-expanded="false" aria-controls="MST">
                                                <span>Account</span>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active"><a href="account_receipt_crud"><?php echo $page_nm; ?></a></li>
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

                                        <!-- Select Company Name -->
                                        <div class="col-md-3">
                                            <div class="mb-4">
                                                <label for="company_id" class="label">Select Company Name <span class="text-danger">*</span></label>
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

                                        <!-- Date -->
                                        <div class="col-md-3">
                                            <div class="mb-4">
                                                <label class="label">Date</label>
                                                <span class="text-danger">*</span>
                                                <input type="date" class="form-control" id="payment_date" name="payment_date"
                                                    value="<?php echo !empty($mc_row[0]->date_of_receipt) ? $mc_row[0]->date_of_receipt : date('Y-m-d'); ?>"
                                                    max="<?php echo date('Y-m-d'); ?>"
                                                    required
                                                    <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                                <div class="invalid-feedback">Please select the Date</div>
                                            </div>
                                        </div>

                                        <!-- Customer Type -->
                                        <div class="col-md-3">
                                            <div class="mb-4">
                                                <label for="customer_type_id" class="label">Customer Type <span class="text-danger">*</span></label>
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
                                        <div class="col-md-3">
                                            <div class="mb-4">
                                                <label for="customer_id" class="label">Customer <span class="text-danger">*</span></label>
                                                <select class="form-select select2" id="customer_id" name="customer_id" required
                                                    <?php if ($_REQUEST['mode'] == "view") {
                                                        echo 'disabled';
                                                    } ?>>
                                                </select>
                                                <div class="invalid-feedback">Please select Customer</div>
                                            </div>
                                        </div>

                                        <!-- Receipt Type -->
                                        <div class="col-md-3">
                                            <div class="mb-4">
                                                <label class="label">Select Receipt Type</label>
                                                <span class="text-danger">*</span>
                                                <?php
                                                $receiptTypes = ['General', 'Invoice'];
                                                $selectedReceiptType = @$mc_row[0]->receipt_type;
                                                ?>
                                                <select class="form-select" id="receipt_type" name="receipt_type" required
                                                    <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                                    <option value="">Select Type</option>
                                                    <?php foreach ($receiptTypes as $type) { ?>
                                                        <option value="<?php echo $type; ?>"
                                                            <?php if ($selectedReceiptType == $type) echo 'selected'; ?>>
                                                            <?php echo $type; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                                <div class="invalid-feedback">Please select the Receipt Type</div>
                                            </div>
                                        </div>

                                        <!-- Receipt Id -->
                                        <div class="col-md-3" id="receipt_id_parent">
                                            <div class="mb-4">
                                                <label class="label">Select Receipt</label>
                                                <span class="text-danger">*</span>
                                                <select class="form-select" id="receipt_id" name="receipt_id"
                                                    <?php if ($_REQUEST['mode'] == "view") {
                                                        echo 'disabled';
                                                    } ?>>
                                                </select>
                                                <div class="invalid-feedback">Please select the Receipt</div>
                                            </div>
                                        </div>

                                        <!-- Team Person -->
                                        <div class="col-md-3">
                                            <div class="mb-4">
                                                <label class="label">Team Person</label>
                                                <?php
                                                $teamQry = "SELECT * FROM team_person ORDER BY id ASC";
                                                $teamRows = $ai_db->aiGetQueryObj($teamQry);
                                                $selectedTeamPersonID = @$mc_row[0]->team_person_id;
                                                ?>
                                                <select class="form-select" id="team_person_id" name="team_person_id"
                                                    <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                                    <option value="">Select Team Person</option>
                                                    <?php foreach ($teamRows as $row) { ?>
                                                        <option value="<?php echo $row->id; ?>"
                                                            <?php if ($selectedTeamPersonID == $row->id) echo 'selected'; ?>>
                                                            <?php echo $row->team_person_type_name; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                                <div class="invalid-feedback">Please select the Team Person</div>
                                            </div>
                                        </div>

                                        <!-- Payment By -->
                                        <div class="col-md-3">
                                            <div class="mb-4">
                                                <label class="label">Payment By</label>
                                                <span class="text-danger">*</span>
                                                <?php
                                                $paymentModes = ['Cash', 'Cheque', 'NEFT', 'RTGS'];
                                                $selectedPaymentBy = @$mc_row[0]->payment_by;
                                                ?>
                                                <select class="form-select" id="payment_by" name="payment_by" required
                                                    <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                                    <option value="">Select Payment Mode</option>
                                                    <?php foreach ($paymentModes as $mode) { ?>
                                                        <option value="<?php echo $mode; ?>"
                                                            <?php if ($selectedPaymentBy == $mode) echo 'selected'; ?>>
                                                            <?php echo $mode; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                                <div class="invalid-feedback">Please select Payment By</div>
                                            </div>
                                        </div>

                                        <!-- Type -->
                                        <div class="col-md-3">
                                            <div class="mb-4">
                                                <label class="label">Type</label>
                                                <span class="text-danger">*</span>
                                                <?php
                                                $types = ['Debit (Received)', 'Credit (Paid)'];
                                                $selectedType = @$mc_row[0]->payment_type;
                                                ?>
                                                <select class="form-select" id="type" name="type" required
                                                    <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                                    <option value="">Select Payment Type</option>
                                                    <option value="Debit"> Debit (Received)</option>
                                                    <option value="Credit"> Credit (Paid)</option>
                                                </select>
                                                <div class="invalid-feedback">Please select the Type</div>
                                            </div>
                                        </div>

                                        <!-- Amount -->
                                        <div class="col-md-3">
                                            <div class="mb-4">
                                                <label class="label">Amount</label>
                                                <span class="text-danger">*</span>
                                                <input type="text" class="form-control" id="amount" name="amount"
                                                    value="<?php echo @$mc_row[0]->amount; ?>"
                                                    placeholder="Enter Amount" required
                                                    <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                                <div class="invalid-feedback">Please enter the Amount</div>
                                            </div>
                                        </div>

                                        <div class="col-md-3" id="cheque_no_field" style="display: none;">
                                            <div class="mb-4">
                                                <label class="label">Cheque No</label>
                                                <input type="text" class="form-control" id="cheque_no" name="cheque_no"
                                                    value="<?php echo @$mc_row[0]->cheque_no; ?>"
                                                    placeholder="Enter Cheque No"
                                                    <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                            </div>
                                        </div>

                                        <!-- Remark -->
                                        <div class="col-md-3">
                                            <div class="mb-4">
                                                <label class="label">Remark</label>
                                                <textarea class="form-control" id="remark" name="remark" rows="2"
                                                    placeholder="Enter Remark"
                                                    <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>><?php echo @$mc_row[0]->remark; ?></textarea>
                                            </div>
                                        </div>

                                        <!-- Submit / Back Buttons -->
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
                                                                <th>Customer Name</th>
                                                                <th>Date of Payment</th>
                                                                <th>Team Person Name</th>
                                                                <th>Payment By</th>
                                                                <th>Payment Amount</th>
                                                                <th>Remark</th>
                                                                <th>Approval Status</th>
                                                                <th>Company Name</th>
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
                                                                        <td><?php echo $ai_core->aiGetValue("customer", "customer_name", "id", $row->customer_id); ?>
                                                                        </td>
                                                                        <td><?php echo date('d-m-Y', strtotime(datetime: $row->date_of_receipt)); ?></td>
                                                                        <td><?php echo $ai_core->aiGetValue("team_person", "team_person_type_name", "id", $row->team_person_id); ?>
                                                                        </td>
                                                                        <td><?php echo ($row->payment_by); ?></td>
                                                                        <td><?php echo ($row->amount); ?></td>
                                                                        <td><?php echo ($row->remark); ?></td>
                                                                        <td>
                                                                            <?php
                                                                            $approval_status = isset($row->approval_status) && $row->approval_status != '' ? $row->approval_status : 'Pending';

                                                                            if ($approval_status == 'Pending') {
                                                                                echo '<span class="badge bg-warning-subtle text-warning" style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">Pending</span>';
                                                                            } elseif ($approval_status == 'Approved') {
                                                                                echo '<span class="badge bg-success-subtle text-success" style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">Approved</span>';
                                                                            } elseif ($approval_status == 'Rejected') {
                                                                                echo '<span class="badge bg-danger-subtle text-danger" style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">Rejected</span>';
                                                                            } else {
                                                                                echo $approval_status;
                                                                            }
                                                                            ?>
                                                                        </td>
                                                                        <td><?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?>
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
                                                                            <?php } ?>
                                                                        </td>
                                                                        <td><?php echo formatDateTime($row->last_update); ?></td>

                                                                        <td>
                                                                            <div class="dropdown d-inline-block">
                                                                                <button class="btn btn-subtle-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown"
                                                                                    aria-expanded="false">
                                                                                    <i class="ri-more-fill align-middle"></i>
                                                                                </button>
                                                                                <ul class="dropdown-menu dropdown-menu-end ">

                                                                                    <!-- View Button -->
                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) { ?>
                                                                                        <li>
                                                                                            <a href="<?php echo $pageurl . '?mode=view&id=' . $row->id; ?>"
                                                                                                class="dropdown-item text-warning">
                                                                                                <i class="ri-eye-fill align-bottom me-2 text-warning"></i> View
                                                                                            </a>
                                                                                        </li>
                                                                                    <?php } ?>

                                                                                    <!-- Edit Button (ONLY when NOT Approved) -->
                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
                                                                                        <?php if (@$row->approval_status != 'Approved') { ?>
                                                                                            <li>
                                                                                                <a href="<?php echo $pageurl . '?mode=edit&id=' . $row->id; ?>"
                                                                                                    class="dropdown-item text-info edit-item-btn">
                                                                                                    <i class="ri-pencil-fill align-bottom me-2 text-info"></i> Edit
                                                                                                </a>
                                                                                            </li>
                                                                                        <?php } ?>
                                                                                    <?php } ?>

                                                                                    <!-- Delete Button -->
                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                                                        <li>
                                                                                            <a href="#"
                                                                                                data-url="<?php echo $pageurl . '?mode=delete&id=' . $row->id; ?>"
                                                                                                id="sa-warning"
                                                                                                class="dropdown-item text-danger remove-item-btn">
                                                                                                <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i> Delete
                                                                                            </a>
                                                                                        </li>
                                                                                    <?php } ?>

                                                                                    <!-- Approve/Reject Buttons (ONLY when NOT Approved) -->
                                                                                    <?php if (@$row->approval_status != 'Approved') { ?>
                                                                                        <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
                                                                                            <!-- Approve Button -->
                                                                                            <li>
                                                                                                <a href="javascript:void(0);"
                                                                                                    class="dropdown-item text-success approve-btn"
                                                                                                    data-id="<?php echo $row->id; ?>">
                                                                                                    <i class="ri-check-fill align-bottom me-2 text-success"></i> Approve
                                                                                                </a>
                                                                                            </li>

                                                                                            <!-- Reject Button -->
                                                                                            <li>
                                                                                                <a href="javascript:void(0);"
                                                                                                    class="dropdown-item text-danger reject-btn"
                                                                                                    data-id="<?php echo $row->id; ?>">
                                                                                                    <i class="ri-close-fill align-bottom me-2 text-danger"></i> Reject
                                                                                                </a>
                                                                                            </li>
                                                                                        <?php } ?>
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
            </div>
            <?php include("include/footer.php"); ?>
        </div>
    </div>
    <!-- JAVASCRIPT -->
    <?php include("include/js.php"); ?>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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
        document.addEventListener("DOMContentLoaded", function() {
            const receiptType = document.getElementById('receipt_type');
            const receiptId = document.getElementById('receipt_id');

            function toggleReceiptIdRequired() {
                if (receiptType.value === 'Invoice') {
                    receiptId.setAttribute('required', 'required');
                } else {
                    receiptId.removeAttribute('required');
                }
            }

            receiptType.addEventListener('change', toggleReceiptIdRequired);

            // Trigger on page load in case it's pre-filled
            toggleReceiptIdRequired();
        });
    </script>

    <script>
        document.querySelector("form").addEventListener("submit", function() {
            document.getElementById("company_id").disabled = false;
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById('validationForm');
            const companyInput = document.getElementById('company_id');
            const paymentDateInput = document.getElementById('payment_date');
            const customerTypeInput = document.getElementById('customer_type_id');
            const customerInput = document.getElementById('customer_id');
            const receiptTypeInput = document.getElementById('receipt_type');
            const teamPersonInput = document.getElementById('team_person_id');
            const paymentByInput = document.getElementById('payment_by');
            const typeInput = document.getElementById('type');
            const amountInput = document.getElementById('amount');
            const chequeNoInput = document.getElementById('cheque_no');
            const remarkInput = document.getElementById('remark');

            form.addEventListener('submit', function(e) {
                // Trimmed values
                const companyValue = companyInput.value.trim();
                const paymentDateValue = paymentDateInput.value.trim();
                const customerTypeValue = customerTypeInput.value.trim();
                const customerValue = customerInput.value.trim();
                const receiptTypeValue = receiptTypeInput.value.trim();
                const teamPersonValue = teamPersonInput.value.trim();
                const paymentByValue = paymentByInput.value.trim();
                const typeValue = typeInput.value.trim();
                const amountValue = amountInput.value.trim();
                const chequeNoValue = chequeNoInput.value.trim();
                const remarkValue = remarkInput.value.trim();

                // Validate Company
                if (companyValue === '') {
                    e.preventDefault();
                    toastr.error('Please select the Company', 'Validation');
                    companyInput.focus();
                    return;
                }

                // Validate Payment Date
                if (paymentDateValue === '') {
                    e.preventDefault();
                    toastr.error('Please select the Payment Date', 'Validation');
                    paymentDateInput.focus();
                    return;
                }

                // Validate Customer Type
                if (customerTypeValue === '') {
                    e.preventDefault();
                    toastr.error('Please select the Customer Type', 'Validation');
                    customerTypeInput.focus();
                    return;
                }

                // Validate Customer
                if (customerValue === '') {
                    e.preventDefault();
                    toastr.error('Please select the Customer', 'Validation');
                    customerInput.focus();
                    return;
                }

                // Validate Receipt Type
                if (receiptTypeValue === '') {
                    e.preventDefault();
                    toastr.error('Please select the Receipt Type', 'Validation');
                    receiptTypeInput.focus();
                    return;
                }

                // Validate Payment By
                if (paymentByValue === '') {
                    e.preventDefault();
                    toastr.error('Please select the Payment By', 'Validation');
                    paymentByInput.focus();
                    return;
                }

                // Validate Type
                if (typeValue === '') {
                    e.preventDefault();
                    toastr.error('Please select the Payment Type', 'Validation');
                    typeInput.focus();
                    return;
                }

                // Validate Amount
                if (amountValue === '') {
                    e.preventDefault();
                    toastr.error('Please enter the Amount', 'Validation');
                    amountInput.focus();
                    return;
                }

                if (isNaN(amountValue) || Number(amountValue) <= 0) {
                    e.preventDefault();
                    toastr.error('Please enter a valid numeric Amount greater than 0', 'Validation');
                    amountInput.focus();
                    return;
                }

                // Optional fields can be validated if you want (not required in your description)
                // Example for Cheque No (if payment mode is Cheque, you may want to make this required)
                if (paymentByValue === 'Cheque' && chequeNoValue === '') {
                    e.preventDefault();
                    toastr.error('Please enter the Cheque No', 'Validation');
                    chequeNoInput.focus();
                    return;
                }
            });
        });
    </script>

    <script>
        function toggleChequeField() {
            var paymentBy = $('#payment_by').val();
            if (paymentBy === 'Cheque') {
                $('#cheque_no_field').show();
            } else {
                $('#cheque_no_field').hide();
                $('#cheque_no').val('');
            }
        }

        $(document).ready(function() {
            // On page load, check if Cheque was already selected
            toggleChequeField();

            // On change of Payment By dropdown
            $('#payment_by').on('change', function() {
                toggleChequeField();
            });
        });
    </script>
    <script>
        // Approve Action
        $(document).on('click', '.approve-btn', function() {
            var id = $(this).data('id');

            Swal.fire({
                title: 'Are you sure?',
                text: "You want to approve this record!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, approve it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to approve action page
                    window.location.href = 'approve_reject_action.php?action=approve&id=' + id;
                }
            });
        });

        // Reject Action
        $(document).on('click', '.reject-btn', function() {
            var id = $(this).data('id');

            Swal.fire({
                title: 'Are you sure?',
                text: "You want to reject this record!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, reject it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect to reject action page
                    window.location.href = 'approve_reject_action.php?action=reject&id=' + id;
                }
            });
        });

        $('#receipt_type').change(function() {
            var receiptType = $(this).val();
            var customer_id = $('#customer_id').val();
            if (receiptType === 'Invoice') {
                $('#receipt_id_parent').show();
            } else {
                $('#receipt_id_parent').hide();
            }

            $.ajax({
                url: 'ajax/payment_receipt.php',
                type: 'POST',
                data: {
                    action: 'get_receipts',
                    customer_id: customer_id,
                    receipt_type: receiptType
                },
                success: function(response) {
                    $('#receipt_id').html(response);
                }
            });
        });

        $('#receipt_id').change(function() {
            var receipt_id = $(this).val();

            $.ajax({
                url: 'ajax/payment_receipt.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'get_receipt_details',
                    receipt_id: receipt_id
                },
                success: function(response) {
                    $('#amount').val(response.remaining_amount);
                    $('#amount').data('max', response.remaining_amount);
                }
            });
        });

        $('#amount').on('input', function() {
            let amount = parseFloat($(this).val()) || 0;
            let maxAmount = parseFloat($(this).data('max'));

            if (amount < 0) {
                amount = 0;
            } else if (amount > maxAmount) {
                amount = maxAmount;
            }

            $(this).val(amount);
        });


        $('#customer_type_id').change(function() {
            var customer_type_id = $(this).val();
            var company_id = $('#company_id').val();
            $.ajax({
                url: 'ajax/account_ledger_ajax.php',
                type: 'POST',
                data: {
                    action: 'get_customer_type',
                    customer_type_id: customer_type_id,
                    company_id: company_id
                },
                success: function(response) {
                    $('#customer_id').html(response);
                }
            });
        });
    </script>
</body>

</html>