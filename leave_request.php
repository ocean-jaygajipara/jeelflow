    <?php
    include('root/config.php');
    $page_nmadd = " Add Leave Application ";
    $page_nmupdate = "Edit Leave  Application";
    $page_nmview = "View Leave Application ";

    $page_nm = "Leave Application ";
    $pageUrl = "leave_request.php";
    $tableName = "leave_application";

    $imageUrl = "image/leave_image/";

    // echo $_SESSION['IS_MASTER_ADMIN'];
    // exit;

    // ini_set('display_errors', 1);
    // ini_set('display_startup_errors', 1);
    // error_reporting(E_ALL);

    if (isset($_REQUEST) && $_REQUEST['action'] == 'get_sale_person_by_company_id') {
        $company_id = $_REQUEST['company_id'];
        $sale_person_qry = "SELECT * FROM team_person WHERE company_id = '$company_id' AND status = '" . STATUS_ACTIVE . "' AND is_deleted = '" . IS_DELETED_NO . "'";
        $ro_sale_person = $ai_db->aiGetQueryObj($sale_person_qry);
        echo json_encode($ro_sale_person);
        exit;
    }
    $main_menu_id = MAIN_MENU_HR_TEAM;
    $sub_menu_id = LEAVE_REQUEST_SUB_MENU;

    if (!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) {
        $ai_core->aiGoPage("404.php");
    }

    if (!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') && $_REQUEST['mode'] == 'add') {
        $ai_core->aiGoPage("404.php");
    }

    if (!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') && $_REQUEST['mode'] == 'edit') {
        $ai_core->aiGoPage("404.php");
    }
    if (isset($_REQUEST) && $_REQUEST['action'] == 'get_sale_person_by_company_id') {
        $company_id = $_REQUEST['company_id'];
        $sale_person_qry = "SELECT * FROM team_person WHERE company_id = '$company_id' AND status = '" . STATUS_ACTIVE . "' AND is_deleted = '" . IS_DELETED_NO . "'";
        $ro_sale_person = $ai_db->aiGetQueryObj($sale_person_qry);
        echo json_encode($ro_sale_person);
        exit;
    }

    if ($_GET['mode'] != '') {

        $id = (int) $_REQUEST['id'];

        if (isset($_POST['btn_submit'])) {
            $image_path = $ai_core->aiUpload($_FILES['cover_image'], $imageUrl, 'image', $_POST['old_file_name']);
            // Team employee company is taken from login session, not from form selection.
            if (isset($_SESSION['login_type']) && $_SESSION['login_type'] == 'TEAM' && !empty($_SESSION['company_id'])) {
                $company_id = $_SESSION['company_id'];
            } else {
                $company_id = $_POST['company_id'];
            }
            $hr_id = $_POST['hr_id'];
            $formdate = $_POST['formdate'];
            $todate = $_POST['todate'];
            $requestleaveforhalfday = $_POST['requestleaveforhalfday'];
            $leavetype = $_POST['leavetype'];
            $reason = $_POST['reason'];
            $status = "Pending";

            // DUPLICATE CHECK
            $duplicateCheckQuery = "SELECT * FROM $tableName 
                        WHERE company_id = '$company_id' 
                        AND  hr_id = '$hr_id'
                        AND (('$formdate' BETWEEN formdate AND todate) OR ('$todate' BETWEEN formdate AND todate) OR (formdate BETWEEN '$formdate' AND '$todate')  OR (todate BETWEEN '$formdate' AND '$todate'))";

            // echo $duplicateCheckQuery;
            // exit;

            if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
                $duplicateCheckQuery .= " AND id != '$id'";
            }

            $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

            if (count($duplicateResult) > 0) {
                $duplicateError = "This salesperson already has an entry within the selected date range!";
            } else {
                // ADD
                if ($_POST['id'] == '' && $_POST['mode'] == 'add') {

                    $query = "INSERT INTO $tableName SET 
                    company_id = '$company_id',
                    hr_id = '$hr_id',
                    formdate = '$formdate',
                    todate = '$todate',
                    requestleaveforhalfday = '$requestleaveforhalfday',
                    leavetype = '$leavetype',
                    reason = '$reason',
                    created_by_id='" . $_SESSION['aid'] . "',
                    status     = '$status'";

                    $ai_db->aiQuery($query);
                    $ai_core->aiGoPage($pageUrl . "?msg=1");
                }

                // EDIT
                if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {

                    $editqry = "UPDATE $tableName SET 
                    company_id = '$company_id',
                    hr_id = '$hr_id',
                    formdate = '$formdate',
                    todate = '$todate',
                    requestleaveforhalfday = '$requestleaveforhalfday',
                    leavetype = '$leavetype',
                    reason = '$reason',
                    image='" . $image_path . "',
                    status     = '$status'
                    WHERE id   = $id";
                    $ai_db->aiQuery($editqry);
                    $ai_core->aiGoPage($pageUrl . "?msg=2");
                }
            }
        }

        // STATUS CHANGE (Active/Deactive)
        // if ($_GET['id'] != '' && ($_GET['mode'] == 'Active' || $_GET['mode'] == 'Deactive')) {

        //     $ai_db->aiQuery("UPDATE $tableName SET status = '{$_GET['mode']}' WHERE id = $id");
        //     $ai_core->aiGoPage($pageUrl . "?msg=2");
        // }
        if ($_GET['id'] != '' && $_GET['mode'] == 'Active') {
            $editqry2 = "UPDATE $tableName SET 
            status='Approval'
            WHERE id=" . $id;

            $ai_db->aiQuery($editqry2);
            $ai_core->aiGoPage($pageUrl . "?msg=2");
        }
        // recored status deactive to active update code 
        if ($_GET['id'] != '' && $_GET['mode'] == 'Deactive') {
            $editqry2 = "UPDATE $tableName SET 
            status='deapproval'
            WHERE id=" . $id;

            $ai_db->aiQuery($editqry2);
            $ai_core->aiGoPage($pageUrl . "?msg=2");
        }
        if ($_GET['id'] != '' && $_GET['mode'] == 'Delete') {
            $editqry2 = "UPDATE $tableName SET 
            status='reject'
            WHERE id=" . $id;

            $ai_db->aiQuery($editqry2);
            $ai_core->aiGoPage($pageUrl . "?msg=2");
        }
        // DELETE


        if ($_GET["mode"] == "delete" && $id != "") {
            $qry_del_su =  "UPDATE $tableName SET is_deleted='yes' WHERE id=" . $id;
            $ai_db->aiQuery($qry_del_su);

            $ai_core->aiGoPage($pageUrl . "?msg=3");
        }
        // FETCH FOR EDIT/VIEW
        if ($id != '') {
            $qry = "SELECT * FROM $tableName WHERE id = $id";
            $row_edit = $ai_db->aiGetQueryObj($qry);
        }
    } else {
        // LISTING  
        $where = "WHERE is_deleted = 'No'";

        $isFilterApplied = !empty($_REQUEST['filter'])
            || !empty($_POST['team_person_id'])
            || !empty($_POST['leave_type_id'])
            || !empty($_POST['leave_request_status'])
            || !empty($_POST['from_date'])
            || !empty($_POST['to_date']);

        // Check each filter and build conditionally
        if (!empty($_POST['team_person_id'])) {
            $team_person_id = $_POST['team_person_id'];
            $where .= " AND hr_id = '$team_person_id'";
        }

        if (!empty($_POST['leave_type_id'])) {
            $leave_type_id = $_POST['leave_type_id'];
            $where .= " AND leavetype = '$leave_type_id'";
        }

        if (!empty($_POST['leave_request_status'])) {
            $leave_request_status = $_POST['leave_request_status'];
            $where .= " AND status = '$leave_request_status'";
        }
        if (!empty($_POST['from_date']) && !empty($_POST['to_date'])) {
            $from_date = date('Y-m-d', strtotime($_POST['from_date']));
            $to_date = date('Y-m-d', strtotime($_POST['to_date']));
            $where .= " AND DATE(formdate) BETWEEN '$from_date' AND '$to_date'";
        } elseif (!empty($_POST['from_date'])) {
            $from_date = date('Y-m-d', strtotime($_POST['from_date']));
            $where .= " AND DATE(formdate) >= '$from_date'";
        } elseif (!empty($_POST['to_date'])) {
            $to_date = date('Y-m-d', strtotime($_POST['to_date']));
            $where .= " AND DATE(formdate) <= '$to_date'";
        }

        // if ($_SESSION['IS_MASTER_ADMIN'] == 'Yes') {
        //     $qry = "SELECT * FROM leave_application WHERE is_deleted = 'No' ORDER BY id DESC"; // or whatever your table name is
        // } else {
        //     $logged_team_person_id = $_SESSION['login_id'];

        //     $parent_type = $ai_core->aiGetValue("team_person", "parent_type", "id",  $logged_team_person_id);

        //     if ($parent_type == 0) {
        //         $qry = "SELECT * FROM leave_application WHERE is_deleted = 'No' ORDER BY id DESC";
        //     } else {
        //         $qry = "SELECT * FROM leave_application WHERE hr_id = '$logged_team_person_id' AND is_deleted = 'No' ORDER BY id DESC";
        //     }
        // }

        $all_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'all_data_flag');
        $personal_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'personal_data_flag');

        if ($all_data == 1) {
            $qry = "SELECT * FROM leave_application WHERE is_deleted = 'No' ORDER BY id DESC";
        } else if ($personal_data == 1) {
            $qry = "SELECT * FROM leave_application WHERE is_deleted = 'No' AND created_by_id='" . $_SESSION['aid'] . "' ORDER BY id DESC";
        }

        $result = $ai_db->aiGetQueryObj($qry);
    }

    // Load data for edit/view if no duplicate error exists
    if ($id != '' && empty($duplicateError)) {

        $qry1 = "SELECT * FROM $tableName WHERE id = $id";
        $mc_row = $ai_db->aiGetQueryObj($qry1);
    }

    // If there's a duplicate error, repopulate POST values in mc_row
    if (!empty($duplicateError)) {

        $mc_row[0] = (object)[
            'leavetype' => $leavetype,
            'company_id' => $company_id
        ];
    }


    if ($_SESSION['login_type'] == "ADMIN") {
        $add_status = "1";
        $edit_status = "1";
        $delete_status = "1";
    } else {
        // $ManageStudentqry2 = "SELECT * FROM tbl_role_permissions WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='industry_type'";
        // $menuresultreu2 = $ai_db->aiGetQueryObj($ManageStudentqry2);
        // if ($menuresultreu2) {

        //     $add_status = $menuresultreu2[0]->can_create;
        //     $edit_status = $menuresultreu2[0]->can_update;
        //     $delete_status = $menuresultreu2[0]->can_delete;
        // } else {
        //     $add_status = "0";
        //     $edit_status = "0";
        //     $delete_status = "0";
        // }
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
                                            <li class="breadcrumb-item active"><a href="leave_request"><?php echo $page_nm; ?></a></li>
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
                                            <?php
                                            $qrys = "SELECT * FROM company ORDER BY id ASC";
                                            $rows = $ai_db->aiGetQueryObj($qrys);
                                            $singleCompany = (count($rows) === 1) ? $rows[0] : null;
                                            $sessionCompanyId = (!empty($_SESSION['company_id'])) ? $_SESSION['company_id'] : '';
                                            $selectedCompanyID = isset($mc_row[0]->company_id) ? $mc_row[0]->company_id : $sessionCompanyId;
                                            $isTeamLogin = (isset($_SESSION['login_type']) && $_SESSION['login_type'] == 'TEAM' && !empty($sessionCompanyId));
                                            $lockCompany = $isTeamLogin || $singleCompany || ($_REQUEST['mode'] == 'view');
                                            ?>
                                            <?php if ($isTeamLogin) { ?>
                                                <input type="hidden" name="company_id" id="company_id" value="<?php echo htmlspecialchars($sessionCompanyId, ENT_QUOTES, 'UTF-8'); ?>">
                                            <?php } else { ?>
                                            <div class="col-md-4">
                                                <div class="mb-4">
                                                    <label class="label">Company</label>
                                                    <span class="text-danger">*</span>
                                                    <?php if ($lockCompany && !empty($selectedCompanyID)) { ?>
                                                        <input type="hidden" name="company_id" value="<?php echo htmlspecialchars($selectedCompanyID, ENT_QUOTES, 'UTF-8'); ?>">
                                                    <?php } ?>

                                                    <select class="form-select" id="company_id" name="company_id" data-parsley-required="true" required
                                                        <?php if ($lockCompany) {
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
                                            <?php } ?>

                                            <!-- Sales Person -->

                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="hr_id" class="label">Team Person <span class="text-danger">*</span></label>

                                                    <?php
                                                    if ($_SESSION['IS_MASTER_ADMIN'] == 'Yes') {
                                                        $qry_branch = "SELECT * FROM team_person ORDER BY id ASC";
                                                    } else {
                                                        $logged_hr_id = $_SESSION['login_id'];
                                                        $qry_check_rols = "SELECT * FROM team_person WHERE id = '$logged_hr_id'";
                                                        $result_check_rols = $ai_db->aiGetQueryObj($qry_check_rols);

                                                        $rols_id = $result_check_rols[0]->role_id;

                                                        $rols_qry = "SELECT * FROM `company_role_permission` WHERE company_role_id='$rols_id'  AND `main_menu_id` = '$main_menu_id' AND `sub_menu_id` = '$sub_menu_id'";
                                                        $result_rols = $ai_db->aiGetQueryObj($rols_qry);

                                                        if ($result_rols[0]->all_data_flag == 1) {
                                                            $qry_branch = "SELECT * FROM team_person ORDER BY id ASC";
                                                        } else {
                                                            $qry_branch = "SELECT * FROM team_person WHERE id = '$logged_hr_id'";
                                                        }
                                                    }

                                                    $get_team_person_result = $ai_db->aiGetQueryObj($qry_branch);
                                                    ?>

                                                    <select class="form-control" id="hr_id" name="hr_id" required>
                                                        <?php if ($_SESSION['IS_MASTER_ADMIN'] == 'Yes') { ?>
                                                            <option value="">Select Team Person</option>
                                                        <?php } ?>

                                                        <?php
                                                        if (!empty($get_team_person_result)) {
                                                            $selectedHrId = isset($row_edit[0]->hr_id) ? $row_edit[0]->hr_id : ($_SESSION['login_id'] ?? ($_SESSION['hr_id'] ?? ''));
                                                            foreach ($get_team_person_result as $row_team_person) {
                                                                $selected = ($selectedHrId == $row_team_person->id) ? 'selected' : '';
                                                                echo '<option value="' . $row_team_person->id . '" ' . $selected . '>' . $row_team_person->team_person_type_name . '</option>';
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>


                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label class="label">Enter Leave Type </label>
                                                    <span class="text-danger">*</span>
                                                    <?php
                                                    $qry_branch = "SELECT * FROM leave_type  ORDER BY id ASC";
                                                    $result = $ai_db->aiGetQueryObj($qry_branch); ?>
                                                    <select class="form-control" name="leavetype" required>
                                                        <option value="">Select Leave Type</option>
                                                        <?php
                                                        foreach ($result as $row_Category) {
                                                            $selected = (isset($row_edit[0]) && $row_edit[0]->leavetype == $row_Category->id) ? 'selected' : '';
                                                            echo '<option value="' . htmlspecialchars($row_Category->id) . '" ' . $selected . '>' . htmlspecialchars($row_Category->leavetype) . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label class="label" for="formdate">From Date</label>
                                                    <!-- <span class="text-danger">*</span> -->
                                                    <input type="datetime-local" class="form-control" id="formdate" name="formdate" required
                                                        placeholder="Select From Date"
                                                        value="<?php
                                                                if (isset($row_edit[0]->formdate) && !empty($row_edit[0]->formdate)) {
                                                                    $date = new DateTime($row_edit[0]->formdate);
                                                                    echo $date->format('Y-m-d\TH:i');
                                                                } else {
                                                                    echo '';
                                                                }
                                                                ?>">
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label class="label" for="todate">To Date</label>
                                                    <input type="datetime-local" class="form-control" id="todate" name="todate" required
                                                        placeholder="Select To Date"
                                                        value="<?php
                                                                if (isset($row_edit[0]->todate) && !empty($row_edit[0]->todate)) {
                                                                    $todate = new DateTime($row_edit[0]->todate);
                                                                    echo $todate->format('Y-m-d\TH:i');
                                                                } else {
                                                                    echo '';
                                                                }
                                                                ?>">
                                                </div>
                                            </div>



                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label class="label">Half Day & Full Day</label>


                                                    <select class="form-control" name="requestleaveforhalfday" required>
                                                        <option value="" <?php echo empty($row_edit[0]->requestleaveforhalfday) ? 'selected' : ''; ?>>Select Day</option>
                                                        <option value="Halfday" <?php echo (isset($row_edit[0]) && $row_edit[0]->requestleaveforhalfday == 'Halfday') ? 'selected' : ''; ?>>Half Day</option>
                                                        <option value="Fullday" <?php echo (isset($row_edit[0]) && $row_edit[0]->requestleaveforhalfday == 'Fullday') ? 'selected' : ''; ?>>Full Day</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Leave Type -->



                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label for="input-21" class="label">Image</label>
                                                    <input type="file" name="cover_image" id="cover_image" class="form-control" <?php if ($_GET['mode'] == 'add') { ?> data-parsley-required="true" <?php } ?> />
                                                    <?php if ($row_edit[0]->image != '') { ?>
                                                        <img src="<?php echo $imageUrl . $row_edit[0]->image ?>" width="200" />
                                                    <?php } ?>
                                                    <input type="hidden" name="old_file_name" id="old_file_name" value="<?php echo $row_edit[0]->image ?>" />
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="mb-3">
                                                    <label class="label">Reason </label>
                                                    <span class="text-danger">*</span>
                                                    <textarea class="form-control" id="reason" name="reason" required placeholder="Enter reason	" data-parsley-required="true"><?php echo $row_edit[0]->reason; ?></textarea>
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
                                                <!-- Team Person Type Filter -->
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

                                                <!-- Leave Type Filter -->
                                                <div class="col-md-3">
                                                    <label for="leave_type_id" class="form-label fw-bold">Select Leave Type</label>
                                                    <select name="leave_type_id" id="leave_type_id" class="form-select">
                                                        <option value="">Select Leave Type</option>
                                                        <?php
                                                        $selectedLeaveType = $_POST["leave_type_id"] ?? '';
                                                        $leaveTypeQuery = "SELECT id, leavetype FROM leave_type";
                                                        $leaveTypeResult = $ai_db->aiGetQueryObj($leaveTypeQuery);
                                                        foreach ($leaveTypeResult as $leave) {
                                                            $selected = ($selectedLeaveType == $leave->id) ? "selected" : "";
                                                            echo "<option value='{$leave->id}' {$selected}>{$leave->leavetype}</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>

                                                <!-- Leave Request Status Filter -->
                                                <div class="col-md-3">
                                                    <label for="leave_request_status" class="form-label fw-bold">Select Leave Request Status</label>
                                                    <select name="leave_request_status" id="leave_request_status" class="form-select">
                                                        <option value="">Select Leave Request Status</option>
                                                        <?php
                                                        $selectedLeaveStatus = $_POST["leave_request_status"] ?? '';
                                                        $statuses = [
                                                            'Approval' => 'Approved',
                                                            'deapproval' => 'Disapproved',
                                                            'Cancel' => 'Canceled',
                                                            'reject' => 'Rejected',
                                                            'Pending' => 'Pending'
                                                        ];

                                                        foreach ($statuses as $value => $label) {
                                                            $selected = ($selectedLeaveStatus == $value) ? "selected" : "";
                                                            echo "<option value='{$value}' {$selected}>{$label}</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>

                                                <!-- From Date -->
                                                <!-- Date From Filter -->
                                                <div class="col-md-3">
                                                    <label for="from_date" class="form-label fw-bold">From Date</label>
                                                    <input type="date" name="from_date" id="from_date" class="form-control" value="<?php echo $_POST['from_date'] ?? ''; ?>">
                                                </div>

                                                <!-- Date To Filter -->
                                                <div class="col-md-3">
                                                    <label for="to_date" class="form-label fw-bold">To Date</label>
                                                    <input type="date" name="to_date" id="to_date" class="form-control" value="<?php echo $_POST['to_date'] ?? ''; ?>">
                                                </div>

                                                <!-- Filter and Reset Buttons -->
                                                <div class="col-md-auto d-flex gap-2">
                                                    <button type="submit" name="filter" class="btn btn-primary">
                                                        <i class="fas fa-filter"></i> Filter
                                                    </button>

                                                    <a href="<?php echo SITE_URL . $pageUrl . '?type=' . $type . '&filter=open'; ?>" class="btn btn-secondary">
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
                                        <div class="card-header card-header d-flex align-items-center justify-content-between">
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
                                                    <div class="col-sm-12 ">
                                                        <div class="table-responsive">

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
                                                                        <th>Company Name </th>
                                                                        <th>Team Person Name </th>
                                                                        <th>Leave Type </th>
                                                                        <th>Leave Application
                                                                            <br> Created Date
                                                                        </th>
                                                                        <th>From Date & Time </th>
                                                                        <th>To Date & Time </th>
                                                                        <th>Leave Reason </th>
                                                                        <th>Leave category </th>
                                                                        <th>Leave Request Status</th>
                                                                        <!-- <th>Status</th> -->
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
                                                                                <td><?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?>
                                                                                </td>
                                                                                <td><?php echo $ai_core->aiGetValue("team_person", "team_person_type_name", "id", $row->hr_id); ?></td>
                                                                                <td><?php echo $ai_core->aiGetValue("leave_type", "leavetype", "id", $row->leavetype); ?></td>
                                                                                <td><?php echo date("d-m-Y", strtotime($row->create_date)); ?></td>
                                                                                <td><?php echo date("d-m-Y", strtotime($row->formdate)) . '<br>' . date("h:i A", strtotime($row->create_date)); ?></td>
                                                                                <td><?php echo date("d-m-Y", strtotime($row->todate)) . '<br>' . date("h:i A", strtotime($row->create_date)); ?></td>
                                                                                <td><?php echo ($row->reason); ?></td>
                                                                                <td><?php echo ($row->requestleaveforhalfday); ?></td>

                                                                                <td>
                                                                                    <?php
                                                                                    if ($row->status == 'Approval') {
                                                                                        echo '<h5><span class="badge bg-success">Approved</span></h5>';
                                                                                    } elseif ($row->status == 'deapproval') {
                                                                                        echo '<h5><span class="badge bg-warning text-dark">Disapproved</span></h5>';
                                                                                    } elseif ($row->status == 'Cancel') { // Fixed typo from "cansal"
                                                                                        echo '<h5><span class="badge bg-secondary">Canceled</span></h5>';
                                                                                    } elseif ($row->status == 'reject') {
                                                                                        echo '<h5><span class="badge bg-dark ">Reject</span></h5>';
                                                                                    } else {
                                                                                        echo '<h5><span class="badge bg-dark">Pending</span></h5>';
                                                                                    }
                                                                                    ?>
                                                                                </td>

                                                                                <!-- <td>
                                                                                <?php
                                                                                if ($row->status == 'Approval') {
                                                                                ?>
                                                                                    <a href="<?php echo $pageUrl . "?mode=Deactive&id=" . $row->id; ?>"
                                                                                        class="btn btn-raised btn-danger square btn-min-width mr-1 mb-1"
                                                                                        title="Click to deactivate">
                                                                                        Disapprove
                                                                                    </a>
                                                                                    <a href="<?php echo $pageUrl . "?mode=Delete&id=" . $row->id; ?>"
                                                                                        class="btn btn-raised btn-warning square btn-min-width mr-1 mb-1"
                                                                                        title="Click to delete">
                                                                                        Reject
                                                                                    </a>
                                                                                <?php } else { ?>
                                                                                    <a href="<?php echo $pageUrl . "?mode=Active&id=" . $row->id; ?>"
                                                                                        class="btn btn-raised btn-success square btn-min-width mr-1 mb-1"
                                                                                        title="Click to approve">
                                                                                        Approve
                                                                                    </a>
                                                                                    <a href="<?php echo $pageUrl . "?mode=Delete&id=" . $row->id; ?>"
                                                                                        class="btn btn-raised btn-warning square btn-min-width mr-1 mb-1"
                                                                                        title="Click to delete">
                                                                                        Reject
                                                                                    </a>
                                                                                <?php } ?>
                                                                            </td> -->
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
                                                                                                <?php if ($row->status === 'Pending') : ?>
                                                                                                    <li>
                                                                                                        <a href="<?php echo $pageurl . '?mode=edit&id=' . $row->id; ?>" class="dropdown-item text-info edit-item-btn">
                                                                                                            <i class="ri-pencil-fill align-bottom me-2 text-info"></i> Edit
                                                                                                        </a>
                                                                                                    </li>
                                                                                                <?php endif; ?>
                                                                                            <?php } ?>

                                                                                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                                                                <li>
                                                                                                    <a href="#" data-url="<?php echo $pageUrl . '?mode=delete&id=' . $row->id; ?>"
                                                                                                        id="sa-warning"
                                                                                                        class="dropdown-item text-danger remove-item-btn">
                                                                                                        <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i> Delete
                                                                                                    </a>
                                                                                                </li>
                                                                                            <?php } ?>

                                                                                            <?php if ($row->status == 'Approval') { ?>
                                                                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
                                                                                                    <li>
                                                                                                        <a href="<?php echo $pageUrl . "?mode=Deactive&id=" . $row->id; ?>"
                                                                                                            class="dropdown-item text-warning"
                                                                                                            title="Click to deactivate">
                                                                                                            <i class="ri-close-circle-line me-2"></i> Disapprove
                                                                                                        </a>
                                                                                                    </li>
                                                                                                <?php } ?>
                                                                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                                                                    <li>
                                                                                                        <a href="<?php echo $pageUrl . "?mode=Delete&id=" . $row->id; ?>"
                                                                                                            class="dropdown-item text-danger"
                                                                                                            title="Click to delete">
                                                                                                            <i class="ri-delete-bin-fill me-2"></i> Reject
                                                                                                        </a>
                                                                                                    </li>
                                                                                                <?php } ?>
                                                                                            <?php } else { ?>
                                                                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
                                                                                                    <li>
                                                                                                        <a href="<?php echo $pageUrl . "?mode=Active&id=" . $row->id; ?>"
                                                                                                            class="dropdown-item text-success"
                                                                                                            title="Click to approve">
                                                                                                            <i class="ri-check-line me-2"></i> Approve
                                                                                                        </a>
                                                                                                    </li>
                                                                                                <?php } ?>
                                                                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                                                                    <li>
                                                                                                        <a href="<?php echo $pageUrl . "?mode=Delete&id=" . $row->id; ?>"
                                                                                                            class="dropdown-item text-danger"
                                                                                                            title="Click to delete">
                                                                                                            <i class="ri-delete-bin-fill me-2"></i> Reject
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
                // const salesPersonSelect = document.getElementById('hr_id');
                const leaveTypeInput = document.getElementsByName('leavetype')[0];
                const fromDateInput = document.getElementById('formdate');
                const toDateInput = document.getElementById('todate');
                const leaveDaySelect = document.getElementsByName('requestleaveforhalfday')[0];
                const reasonTextArea = document.getElementById('reason');

                form.addEventListener('submit', function(e) {
                    let isValid = true;

                    // Validate Company
                    if (!companySelect.disabled && companySelect.value.trim() === '') {
                        toastr.error('Please select the Company Name', 'Validation');
                        companySelect.focus();
                        isValid = false;
                    }

                    // Validate Sales Person
                    if (salesPersonSelect && salesPersonSelect.value.trim() === '') {
                        toastr.error('Please select a Sales Person', 'Validation');
                        salesPersonSelect.focus();
                        isValid = false;
                    }

                    // Validate Leave Type
                    if (leaveTypeInput && leaveTypeInput.value.trim() === '') {
                        toastr.error('Please select the Leave Type', 'Validation');
                        leaveTypeInput.focus();
                        isValid = false;
                    }

                    // Validate From Date
                    if (fromDateInput && fromDateInput.value.trim() === '') {
                        toastr.error('Please select the From Date', 'Validation');
                        fromDateInput.focus();
                        isValid = false;
                    }

                    // Validate To Date
                    if (toDateInput && toDateInput.value.trim() === '') {
                        toastr.error('Please select the To Date', 'Validation');
                        toDateInput.focus();
                        isValid = false;
                    }

                    // Validate Half Day / Full Day Selection
                    if (leaveDaySelect && leaveDaySelect.value.trim() === '') {
                        toastr.error('Please select Half Day or Full Day', 'Validation');
                        leaveDaySelect.focus();
                        isValid = false;
                    }

                    // Validate Reason
                    if (reasonTextArea && reasonTextArea.value.trim() === '') {
                        toastr.error('Please enter a reason', 'Validation');
                        reasonTextArea.focus();
                        isValid = false;
                    }

                    if (!isValid) {
                        e.preventDefault(); // Prevent form submission
                    }
                });

                // Add asterisks to required labels dynamically
                const requiredFields = document.querySelectorAll("[required]");
                requiredFields.forEach(field => {
                    const label = document.querySelector(`label[for="${field.id}"]`);
                    if (label && !label.innerHTML.includes('<span class="text-danger">*</span>')) {
                        label.innerHTML += ' <span class="text-danger">*</span>';
                    }
                });
            });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                let today = new Date();

                function formatDateTime(date) {
                    let year = date.getFullYear();
                    let month = String(date.getMonth() + 1).padStart(2, '0');
                    let day = String(date.getDate()).padStart(2, '0');
                    let hours = String(date.getHours()).padStart(2, '0');
                    let minutes = String(date.getMinutes()).padStart(2, '0');
                    return `${year}-${month}-${day}T${hours}:${minutes}`;
                }

                let minDateTime = formatDateTime(today);

                let formdateInput = document.getElementById("formdate");
                let todateInput = document.getElementById("todate");

                if (formdateInput) {
                    formdateInput.setAttribute("min", minDateTime);

                    formdateInput.addEventListener("change", function() {
                        let selectedFromDate = new Date(this.value);

                        if (!isNaN(selectedFromDate.getTime())) {
                            let minToDateTime = formatDateTime(new Date(selectedFromDate.getTime())); // +1 day
                            todateInput.setAttribute("min", minToDateTime);
                        }
                    });
                }
            });
        </script>
        <script>
            $(document).ready(function() {
                $(document).on('change', '#company_id', function() {
                    var company_id = $(this).val();

                    $.ajax({
                        url: "<?php echo $pageUrl ?>",
                        type: "POST",
                        data: {
                            company_id: company_id,
                            action: "get_sale_person_by_company_id"
                        },
                        dataType: "json",
                        success: function(response) {
                            $('#hr_id').html('<option value="">Select Sales Person</option>');
                            if (response.length > 0) {
                                $.each(response, function(index, sales_person) {
                                    $('#hr_id').append('<option value="' + sales_person.id + '">' + sales_person.team_person_type_name + '</option>');
                                });
                            } else {
                                toastr.error("No sales person found for this company", "Error");
                            }
                        }
                    })
                });
            });
        </script>

    </body>

    </html>