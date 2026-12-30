<?php
include('root/config.php');

$page_nm = "Team Person ";
$pageUrl = "team_person";
$tableName = "team_person";
$currentUrl = $_SERVER['HTTP_REFERER'];

if ($_REQUEST['btn_submit'] == "btn_submit") {
    // echo "<pre>"; print_r($_REQUEST); echo "</pre>";

    $permissions = $_REQUEST['permissions'] ?? [];

    if (count($permissions) <= 0) {
        $_SESSION["message"] = "No Permissions found";
        $_SESSION["message_typee"] = "error";
        echo '<script type="text/javascript"> window.location.reload(); </script> ';
        exit();
    }

    foreach ($permissions as $permission):

        $insertQuery = false;
        extract($permission);

        $queryCheckTeamPersonAssioned = "SELECT * FROM team_person_role_permission WHERE `company_id` = '" . $_REQUEST['cmpId'] . "' AND `team_person_id` = '" . $_REQUEST['empId'] . "' AND `module_name` = '" . $module_name . "' AND `module_master_id` = '" . $module_master_id . "' LIMIT 1 ";
        $checkTeamPersonAssioned = $ai_db->aiGetQueryObj($queryCheckTeamPersonAssioned);

        $checkTeamPersonAssioned = ($checkTeamPersonAssioned[0]) ? $checkTeamPersonAssioned[0] : null;

        $queryAssignPermission2TeamPerson = "INSERT INTO `team_person_role_permission` SET `company_id` = '" . $_REQUEST['cmpId'] . "', `team_person_id` = '" . $_REQUEST['empId'] . "' ";
        if ($checkTeamPersonAssioned) {
            $insertQuery = true;
            // echo "32"; print_r($checkTeamPersonAssioned); exit();
            $queryAssignPermission2TeamPerson = "UPDATE `team_person_role_permission` SET `id` = $checkTeamPersonAssioned->id";
        }

        // echo $module_name;

        // $queryAssignPermission2TeamPerson .= ", module_name = '".(isset($permission['module_name'])) ? $permission['module_name'] : null."'";
        (isset($module_name) && !empty($module_name)) ? $queryAssignPermission2TeamPerson .= ", `module_name` = '" . $module_name . "'" : 0;
        (isset($module_master_id) && !empty($module_master_id)) ? $queryAssignPermission2TeamPerson .= ", `module_master_id` = '" . $module_master_id . "'" : 0;

        // (isset($permission['view']) && !empty($permission['view'])) ? $queryAssignPermission2TeamPerson .= ", `view_flag` = '" . $permission['view'] . "'" : $queryAssignPermission2TeamPerson .= ", `view_flag` = 0";
        // (isset($permission['insert']) && !empty($permission['insert'])) ? $queryAssignPermission2TeamPerson .= ", `insert_flag` = '" . $permission['insert'] . "'" : $queryAssignPermission2TeamPerson .= ", `insert_flag` = 0";
        // (isset($permission['update']) && !empty($permission['update'])) ? $queryAssignPermission2TeamPerson .= ", `update_flag` = '" . $permission['update'] . "'" : $queryAssignPermission2TeamPerson .= ", `update_flag` = 0";
        // (isset($permission['delete']) && !empty($permission['delete'])) ? $queryAssignPermission2TeamPerson .= ", `delete_flag` = '" . $permission['delete'] . "'" : $queryAssignPermission2TeamPerson .= ", `delete_flag` = 0";
        // (isset($permission['sharet']) && !empty($permission['sharet'])) ? $queryAssignPermission2TeamPerson .= ", `share_flag` = '" . $permission['share'] . "'" : $queryAssignPermission2TeamPerson .= ", `share_flag` = 0";
        // (isset($permission['share']) && !empty($permission['share'])) ? $queryAssignPermission2TeamPerson .= ", `share_flag` = '" . $permission['share'] . "'" : $queryAssignPermission2TeamPerson .= ", `share_flag` = 0";
        // (isset($permission['approved']) && !empty($permission['approved'])) ? $queryAssignPermission2TeamPerson .= ", `approved_flag` = '" . $permission['approved'] . "'" : $queryAssignPermission2TeamPerson .= ", `approved_flag` = 0";
        // (isset($permission['status']) && !empty($permission['status'])) ? $queryAssignPermission2TeamPerson .= ", `status` = '" . $permission['status'] . "'" : "";


        if (isset($permission['view']) && !empty($permission['view'])) {
            $queryAssignPermission2TeamPerson .= ", `view_flag` = '" . $permission['view'] . "'";
            $insertQuery = true;
        } else {
            $queryAssignPermission2TeamPerson .= ", `view_flag` = 0";
        }

        if (isset($permission['insert']) && !empty($permission['insert'])) {
            $queryAssignPermission2TeamPerson .= ", `insert_flag` = '" . $permission['insert'] . "'";
            $insertQuery = true;
        } else {
            $queryAssignPermission2TeamPerson .= ", `insert_flag` = 0";
        }

        if (isset($permission['update']) && !empty($permission['update'])) {
            $queryAssignPermission2TeamPerson .= ", `update_flag` = '" . $permission['update'] . "'";
            $insertQuery = true;
        } else {
            $queryAssignPermission2TeamPerson .= ", `update_flag` = 0";
        }


        if (isset($permission['delete']) && !empty($permission['delete'])) {
            $queryAssignPermission2TeamPerson .= ", `delete_flag` = '" . $permission['delete'] . "'";
            $insertQuery = true;
        } else {
            $queryAssignPermission2TeamPerson .= ", `delete_flag` = 0";
        }

        if (isset($permission['share']) && !empty($permission['share'])) {
            $queryAssignPermission2TeamPerson .= ", `share_flag` = '" . $permission['share'] . "'";
            $insertQuery = true;
        } else {
            $queryAssignPermission2TeamPerson .= ", `share_flag` = 0";
        }

        if (isset($permission['approved']) && !empty($permission['approved'])) {
            $queryAssignPermission2TeamPerson .= ", `approved_flag` = '" . $permission['approved'] . "'";
            $insertQuery = true;
        } else {
            $queryAssignPermission2TeamPerson .= ", `approved_flag` = 0";
        }

        if (isset($permission['status']) && !empty($permission['status'])) {
            $queryAssignPermission2TeamPerson .= ", `status` = '" . $permission['status'] . "'";
        }

        if ($checkTeamPersonAssioned) {
            $queryAssignPermission2TeamPerson .= " WHERE `id` = $checkTeamPersonAssioned->id";
        }
        // echo "<pre>";
        // print_r($permission);
        // echo "</pre>";
        // echo "<br>" . $queryAssignPermission2TeamPerson . "<br>";
        // exit();
        if ($insertQuery) {
            $ai_db->aiQuery($queryAssignPermission2TeamPerson);
        }

    endforeach;
    // exit();
    // echo "L-54";
    $_SESSION["message"] = "Assign Permission successfully.";
    $_SESSION["message_type"] = "success";

    // $ai_core->aiGoPage(SITE_URL . "team_person-role?empId=" . $_REQUEST['empId'] . "&cmpId=" . $_REQUEST['cmpId']);
    $ai_core->aiGoPage(SITE_URL . "team_person");
    // echo '<script type="text/javascript"> window.location.reload(); </script>';
    exit();
}
$allowed_view = array(1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27);
$allowed_insert = array(1, 3, 4, 5, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 23, 25, 26);
$allowed_update = array(3, 4, 5, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 23, 25, 26);
$allowed_delete =  array(3, 4, 5, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 23, 25, 26);
$allowed_share = array(12, 15, 17, 18, 19, 20, 21, 22, 23, 24, 27);
$allowed_approved = array(12, 14, 17, 18, 23, 25, 26);
?>
<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-image="img-1" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light" data-theme-color="0">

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

        <?php include("include/topbar.php"); ?>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <?php
                // print_r($_REQUEST);
                $breadcrumbArray = [
                    SITE_URL . 'dashboard' => 'Dashboard',
                    SITE_URL . 'team_person.php' => 'HR / Team',
                    SITE_URL . 'team_person' => $page_nm,
                    '' => 'Application Rights to ' . $page_nm,
                ];
                include("include/breadcrumb.php")
                ?>

                <?php
                $plan_id = $_REQUEST['id'] ?? '--';
                $employee_id = $_REQUEST['empId'] ?? '';
                $company_id = $_REQUEST['cmpId'] ?? '';
                if ($employee_id != "" && $company_id != "") {

                    /**  */
                    $_SESSION['message'] = null;
                    $_SESSION['message_type'] = null;
                    $redirectUrlBack = SITE_URL . $pageUrl;

                    $queryFetchCompany = "SELECT * FROM company where id =" . $company_id . " LIMIT 1 ";
                    $fetchCompany = $ai_db->aiGetQueryObj($queryFetchCompany);

                    $fetchCompany = ($fetchCompany[0]) ? $fetchCompany[0] : null;

                    // echo "<pre>"; print_r($fetchCompany); echo "</pre>";

                    if (!$fetchCompany) {
                        $_SESSION['message'] = "Company not found.";
                        $_SESSION['message_type'] = 'error';
                        goto redirectBack;
                    }

                    /** Get and check plan */
                    $queryFetchPlanMaster = "SELECT * FROM plan_master where id =" . $fetchCompany?->plan_master_id . " LIMIT 1 ";
                    $fetchPlanMaster = $ai_db->aiGetQueryObj($queryFetchPlanMaster);

                    $fetchPlanMaster = ($fetchPlanMaster[0]) ? $fetchPlanMaster[0] : null;
                    if (!$fetchPlanMaster) {
                        $_SESSION['message'] = "Company Existing but plan can not found.";
                        $_SESSION['message_type'] = 'error';

                        goto redirectBack;
                    } else if ($fetchPlanMaster) {
                        if (strtolower($fetchPlanMaster?->status) != "active") {
                            echo strtolower($fetchPlanMaster?->status);
                            $_SESSION['message'] = "Plan is Inactive.";
                            $_SESSION['message_type'] = 'error';
                            goto redirectBack;
                        }
                    }

                    /** Get and check plan wise permission */
                    $queryFetchPlanMasterPermission = "SELECT * FROM plan_module_permissions where plan_master_id =" . $fetchPlanMaster?->id;
                    $fetchPlanMasterPermission = $ai_db->aiGetQueryObj($queryFetchPlanMasterPermission);

                    if (count($fetchPlanMasterPermission) <= 0) {
                        $_SESSION['message'] = "Plan Permission not found";
                        $_SESSION['message_type'] = 'error';

                        goto redirectBack;
                    }

                    redirectBack:
                    if ($_SESSION['message_type'] == "error") {
                        echo ' <script type="text/javascript">
                        window.location.replace("' . $redirectUrlBack . '");
                        </script> ';
                        exit();
                    }

                    // echo "<pre>"; print_r($fetchPlanMasterPermission); echo "</pre>";
                    $result_edit_plan_permissions_query = $fetchPlanMasterPermission;
                }
                ?>

                <!-- container-fluid -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title mb-0">Assign Permission to <?php echo $page_nm; ?></h4>
                            </div><!-- end card header -->
                            <div class="card-body">
                                <form id="validationForm" class="row g-3 needs-validation" novalidate method="POST" enctype="multipart/form-data">
                                    <!-- Hidden Fields -->
                                    <input type="hidden" name="empId" id="empId" value="<?php echo $_REQUEST['empId']; ?>" />
                                    <input type="hidden" name="cmpId" id="cmpId" value="<?php echo $_REQUEST['cmpId']; ?>" />

                                    <div class="table-responsive">
                                        <table class="table table-bordered bg-white">
                                            <thead class="bg-light text-dark">
                                                <tr>
                                                    <!-- <th scope="col">Data</th> -->
                                                    <th scope="col">Role</th>
                                                    <th class="text-center">View</th>
                                                    <th class="text-center">Insert</th>
                                                    <th class="text-center">Update</th>
                                                    <th class="text-center">Delete</th>
                                                    <th class="text-center">Share</th>
                                                    <th class="text-center">Approved</th>
                                                    <th class="text-center">
                                                        <input type="checkbox" class="me-2 check_all_table" id="check_all_table" value="1">
                                                        <lable for="check_all_table">Check All</lable>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                foreach ($result_edit_plan_permissions_query as $row_module) :
                                                    $queryCheckTeamPersonAssioned = "SELECT * FROM team_person_role_permission WHERE `company_id` = '" . $_REQUEST['cmpId'] . "' AND `team_person_id` = '" . $_REQUEST['empId'] . "' AND `module_name` = '" . $row_module->module_name . "' AND `module_master_id` = '" . $row_module->module_master_id . "' LIMIT 1 ";
                                                    $checkTeamPersonAssioned = $ai_db->aiGetQueryObj($queryCheckTeamPersonAssioned);
                                                    $checkTeamPersonAssioned = ($checkTeamPersonAssioned[0]) ? $checkTeamPersonAssioned[0] : null;

                                                    $isEdit = (isset($checkTeamPersonAssioned->view_flag) && $checkTeamPersonAssioned->id) ? "true" : "false";
                                                    $assignPermissionView = (isset($checkTeamPersonAssioned->view_flag) && $checkTeamPersonAssioned->view_flag == 1) ? 1 : 0;
                                                    $assignPermissionInsert = (isset($checkTeamPersonAssioned->insert_flag) && $checkTeamPersonAssioned->insert_flag == 1) ? 1 : 0;
                                                    $assignPermissionUpdate = (isset($checkTeamPersonAssioned->update_flag) && $checkTeamPersonAssioned->update_flag == 1) ? 1 : 0;
                                                    $assignPermissionDelete = (isset($checkTeamPersonAssioned->delete_flag) && $checkTeamPersonAssioned->delete_flag == 1) ? 1 : 0;
                                                    $assignPermissionShare = (isset($checkTeamPersonAssioned->share_flag) && $checkTeamPersonAssioned->share_flag == 1) ? 1 : 0;
                                                    $assignPermissionApproved = (isset($checkTeamPersonAssioned->approved_flag) && $checkTeamPersonAssioned->approved_flag == 1) ? 1 : 0;

                                                ?>
                                                    <tr data-module-id="<?= $row_module->id ?>">
                                                        <?php
                                                        // echo "<td>";
                                                        // echo $isEdit;
                                                        // echo $assignPermissionView;
                                                        // print_r($checkTeamPersonAssioned);
                                                        // echo "<hr>";
                                                        // print_r($row_module);
                                                        // echo "</td>";
                                                        ?>
                                                        <td>
                                                            <?= $row_module->module_name ?>
                                                            <div class="d-none">
                                                                <?php if ($row_module->is_editable ==  "No") { ?>
                                                                    <span class="">
                                                                        <?= $row_module->customer_type_id != 0 ? "Customer Type >" : '' ?>
                                                                        <?= $row_module->module_name ?>
                                                                    </span>
                                                                    <input type="hidden" name="permissions[<?= $row_module->id ?>][module_name]" value="<?= $row_module->module_name ?>">
                                                                <?php } else { ?>
                                                                    <input type="text" name="permissions[<?= $row_module->id ?>][module_name]" value="<?= $row_module->module_name ?>" class="form-control">
                                                                <?php } ?>
                                                                <input type="hidden" name="permissions[<?= $row_module->id ?>][module_master_id]" value="<?= $row_module->module_master_id ?>">
                                                            </div>

                                                        </td>
                                                        <td class="text-center">
                                                            <?php
                                                            if (in_array($row_module->module_master_id, $allowed_view)) {
                                                            ?>
                                                                <input type="checkbox" name="permissions[<?= $row_module->id ?>][view]" value="1" <?= (($isEdit && $assignPermissionView) && isset($row_module->view_flag) && $row_module->view_flag == 1) ? 'checked' : '' ?> class="check_all_row_<?= $row_module->id ?> check_all">
                                                                <lable>View</lable>
                                                            <?php
                                                            }
                                                            ?>
                                                        </td>
                                                        <td class="text-center">
                                                            <?php
                                                            if (in_array($row_module->module_master_id, $allowed_insert)) {
                                                            ?>
                                                                <input type="checkbox" name="permissions[<?= $row_module->id ?>][insert]" value="1" <?= (($isEdit && $assignPermissionInsert) && isset($row_module->insert_flag) && $row_module->insert_flag == 1) ? 'checked' : '' ?> class="check_all_row_<?= $row_module->id ?> check_all">
                                                                <lable>Insert</lable>
                                                            <?php
                                                            }
                                                            ?>
                                                        </td>
                                                        <td class="text-center">
                                                            <?php
                                                            if (in_array($row_module->module_master_id, $allowed_update)) {
                                                            ?>
                                                                <input type="checkbox" name="permissions[<?= $row_module->id ?>][update]" value="1" <?= (($isEdit && $assignPermissionUpdate) && isset($row_module->update_flag) && $row_module->update_flag == 1) ? 'checked' : '' ?> class="check_all_row_<?= $row_module->id ?> check_all">
                                                                <lable>Update</lable>
                                                            <?php
                                                            }
                                                            ?>
                                                        </td>
                                                        <td class="text-center">
                                                            <?php
                                                            if (in_array($row_module->module_master_id, $allowed_delete)) {
                                                            ?>
                                                                <input type="checkbox" name="permissions[<?= $row_module->id ?>][delete]" value="1" <?= (($isEdit && $assignPermissionDelete) && isset($row_module->delete_flag) && $row_module->delete_flag == 1) ? 'checked' : '' ?> class="check_all_row_<?= $row_module->id ?> check_all">
                                                                <lable>Delete</lable>
                                                            <?php
                                                            }
                                                            ?>
                                                        </td>
                                                        <td class="text-center">
                                                            <?php
                                                            if (in_array($row_module->module_master_id, $allowed_share)) {
                                                            ?>
                                                                <input type="checkbox" name="permissions[<?= $row_module->id ?>][share]" value="1" <?= (($isEdit && $assignPermissionShare) && isset($row_module->share_flag) && $row_module->share_flag == 1) ? 'checked' : '' ?> class="check_all_row_<?= $row_module->id ?> check_all">
                                                                <lable>Share</lable>
                                                            <?php
                                                            }
                                                            ?>
                                                        </td>
                                                        <td class="text-center">
                                                            <?php
                                                            if (in_array($row_module->module_master_id, $allowed_approved)) {
                                                            ?>
                                                                <input type="checkbox" name="permissions[<?= $row_module->id ?>][approved]" value="1" <?= (($isEdit && $assignPermissionApproved) && isset($row_module->approved_flag) && $row_module->approved_flag == 1) ? 'checked' : '' ?> class="check_all_row_<?= $row_module->id ?> check_all">
                                                                <lable>Approved</lable>
                                                            <?php
                                                            }
                                                            ?>
                                                        </td>
                                                        <td class="text-center d-flex align-items-center justify-content-center">
                                                            <input type="checkbox" class="me-2 check_all_row check_all" id="check_all_row_<?= $row_module->id ?>" data-module-id="<?= $row_module->id ?>" value="1">
                                                            <!-- <button class="btn btn-primary btn-sm" type="button"><i class="fas fa-pen"></i> UPDATE TO ALL USERS</button> -->
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Submit / Back Buttons -->
                                    <div class="col-12 d-flex justify-content-start">
                                        <?php if ($_REQUEST['mode'] == 'view') { ?>
                                            <a href="<?php echo $pageUrl; ?>" class="btn btn-secondary me-2">Back</a>
                                        <?php } else { ?>
                                            <button type="submit" name="btn_submit" value="btn_submit" class="btn btn-success me-2">Submit</button>
                                            <a href="<?php echo $pageUrl; ?>" class="btn btn-secondary">Back</a>
                                        <?php } ?>
                                    </div>
                                </form>

                            </div>

                        </div>
                    </div>
                </div>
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
            // Change cursor on hover
            $(document).on("mouseenter", "td.text-center", function() {
                $(this).css("cursor", "pointer");
            });

            $(document).on("mouseleave", "td.text-center", function() {
                $(this).css("cursor", "default");
            });

            // Toggle checkbox when clicking on td

            $(document).on("click", "td.text-center", function(event) {
                // Prevent checkbox toggle if clicking directly on the checkbox
                if (!$(event.target).is("input[type='checkbox']")) {
                    let checkbox = $(this).find("input[type='checkbox']");
                    checkbox.prop("checked", !checkbox.prop("checked"));

                    // Check if checkbox has class .check_all_row
                    if (checkbox?.hasClass("check_all_row")) {
                        // Get closest tr and its ID
                        let tr = $(this).closest("tr");
                        let trId = tr.attr("id"); // Assumes <tr id="row_1"> etc.
                        let moduleId = checkbox.data("module-id"); // Assuming data-module-id is set

                        console.log("Clicked checkbox in tr ID:", trId);

                        // Check only checkboxes in this row with matching class
                        if (moduleId) {
                            tr.find(".check_all_row_" + moduleId).prop("checked", checkbox.is(":checked"));
                        }

                    }
                }
            });

            // Checkbox functionality
            $(document).on('click', '.check_all_row', function() {
                var module_id = $(this).data('module-id');
                var isChecked = $(this).is(':checked');
                console.log("check_all_row 404", module_id, isChecked);

                $('.check_all_row_' + module_id).prop('checked', isChecked);
            });

            $(document).on('click', '.check_all_table', function() {
                var isChecked = $(this).is(':checked');

                $('.check_all').prop('checked', isChecked);
            });
        });
    </script>
</body>

</html>