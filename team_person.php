<?php
include('root/config.php');
// error_reporting(0);

$page_nm = "Team Person ";
$pageUrl = SITE_URL . "team_person";
$tableName = "team_person";

$main_menu_id = MAIN_MENU_HR_TEAM;
$sub_menu_id = TEAM_PERSON_SUB_MENU;

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == false && $_REQUEST['mode'] == 'add') {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == false && $_REQUEST['mode'] == 'edit') {
    $ai_core->aiGoPage("404.php");
}


$isFilterApplied = !empty($_REQUEST['filter'])
    || !empty($_POST['designation_id']);

$editId = (isset($_REQUEST['eId']) && !empty($_REQUEST['eId'])) ? $_REQUEST['eId'] : null;

if ($editId) {
    if ($editId) {
        $editQuery = "SELECT * FROM team_person WHERE id = '" . $editId . "'";
        $edit = $ai_db->aiGetQueryObj($editQuery);

        $edit = (isset($edit[0]) && !empty($edit[0])) ? $edit[0] : null;
        // print_r($edit);
    }

    if ($edit && $_REQUEST['updateStatus'] && isset($_REQUEST['updateStatus'])) {
        // extract($_REQUEST); print_r($_REQUEST);

        if ($editId) {
            $status = ($_REQUEST['updateStatus'] == 'Active') ? STATUS_ACTIVE : STATUS_DEACTIVE;
            $teamPersonStatusUpdate = "UPDATE $tableName SET status = '" . $status . "' WHERE id = " . $editId;

            $ai_db->aiQuery($teamPersonStatusUpdate);
            $ai_core->aiGoPage(SITE_URL . '/team_person' . "?msg=2");
            exit();
        }
    }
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

        <?php include("include/topbar.php"); ?>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <?php
                $breadcrumbArray = [
                    SITE_URL . 'dashboard' => 'Dashboard',
                    SITE_URL . 'team_person' => 'HR / Team',
                    '' => $page_nm,
                ];
                include("include/breadcrumb.php")
                ?>
                <!-- container-fluid -->

                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header d-flex align-items-center justify-content-between" style="padding: 10px 15px;">
                                <h6 class="card-title mb-0"> <?php echo $page_nm; ?> Filter </h6>
                                <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="<?php echo $isFilterApplied ? 'true' : 'false'; ?>" aria-controls="filterCollapse">
                                    <i class="fa-solid fa-filter"></i>
                                </button>
                            </div>
                            <div class="collapse <?php echo $isFilterApplied ? 'show' : ''; ?>" id="filterCollapse">
                                <div class="card-body">
                                    <form method="POST" class="mb-2" id="designationForm">
                                        <div class="row align-items-end g-2">
                                            <!-- Designation Filter -->
                                            <div class="col-md-3">
                                                <label for="designation_id" class="form-label fw-bold">Select Designation</label>
                                                <select name="designation_id" id="designation_id" class="form-select select2" onchange="document.getElementById('designationForm').submit();">
                                                    <option value="">Select Designation</option>
                                                    <?php
                                                    $designationQuery = "SELECT id, designation_name FROM designation";
                                                    $designationResult = $ai_db->aiGetQueryObj($designationQuery);
                                                    foreach ($designationResult as $designation) {
                                                        $selected = (isset($_POST["designation_id"]) && $_POST["designation_id"] == $designation->id) ? "selected" : "";
                                                        echo "<option value='{$designation->id}' {$selected}>{$designation->designation_name}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>


                                            <div class="col-md-auto d-flex gap-2">
                                                <a href="team_person?filter=open" class="btn btn-secondary">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                </a>

                                                <!-- <button type="submit" name="export_excel" class="btn btn-success">
                                                    <i class="fas fa-file-excel"></i> Export to Excel
                                                </button> -->
                                            </div>

                                        </div>
                                    </form>
                                </div>
                            </div>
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
                                        <a id="delete_all" class="btn btn-danger m-1 d-none">
                                            <i class="mdi mdi-trash-can"></i>
                                        </a>
                                        <div class="mb-0 m-1">
                                            <input type="text" id="search-box" class="form-control" placeholder="Search...">
                                        </div>
                                        <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == true) { ?>
                                            <a href="<?php echo $pageUrl . '-form'; ?>" class="btn btn-success m-1" title="Add New">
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
                                            <table id="team_person"
                                                class="table table-bordered  nowrap table-striped align-middle dataTable no-footer dtr-inline"
                                                style="width: 100%;" aria-describedby="example_info">
                                                <thead>
                                                    <tr>
                                                        <th>Sr No.</th>
                                                        <?php
                                                        if (!$session_company_id) {
                                                        ?>
                                                            <th>Company Name</th>
                                                        <?php
                                                        }
                                                        ?>
                                                        <th>Designation Name </th>
                                                        <th>Team Person Name</th>
                                                        <th>Employee Code</th>
                                                        <th>Username </th>
                                                        <th>Email ID</th>
                                                        <th>Mobile No.</th>
                                                        <th>Country</th>
                                                        <th>State</th>
                                                        <th>City</th>
                                                        <th>Route</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $whereClause = "WHERE is_deleted = '" . IS_DELETED_NO . "'";

                                                    if ($session_company_id) {
                                                        $whereClause .= " AND company_id = '$session_company_id'";
                                                    } else if (isset($_SESSION['company_id']) && !empty($_SESSION['company_id'])) {
                                                        $whereClause .= " AND company_id = '" . $_SESSION['company_id'] . "'";
                                                    }

                                                    $all_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'all_data_flag');
                                                    $personal_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'personal_data_flag');

                                                    if ($all_data == 1) {
                                                        $whereClause .= '';
                                                    } else if ($personal_data == 1) {
                                                        $whereClause .= " AND created_by_id = '" . $_SESSION['aid'] . "'";
                                                    }


                                                    if (!empty($_POST['designation_id'])) {
                                                        $designation_id = $_POST['designation_id'];
                                                        $whereClause .= " AND designation_id = '$designation_id'";
                                                    }
                                                    $qry = "SELECT * FROM $tableName $whereClause ORDER BY id ASC";

                                                    $result = $ai_db->aiGetQueryObj($qry);
                                                    $counter = 1;
                                                    if (COUNT($result) > 0) {
                                                        foreach ($result as $row) {
                                                            // echo "<pre>"; print_r($row); echo "</pre> <br>";
                                                    ?>
                                                            <tr>
                                                                <td><?php echo $counter++; ?></td>

                                                                <?php if (!$session_company_id) { ?>
                                                                    <td><?= $row->company_id; ?> <?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?></td>
                                                                <?php } ?>
                                                                <td><?php echo $ai_core->aiGetValue("designation", "designation_name", "id", $row->designation_id); ?>
                                                                <td><?php echo ($row->team_person_type_name); ?></td>
                                                                <td><?php echo ($row->employee_code); ?></td>
                                                                <td><?php echo ($row->username); ?></td>
                                                                <td><?php echo ($row->email); ?></td>
                                                                <td><?php echo ($row->mobile_no); ?></td>
                                                                <td><?php echo $ai_core->aiGetValue("country", "country_name", "id", $row->country_id); ?>
                                                                <td><?php echo $ai_core->aiGetValue("state", "State_name", "id", $row->state_id); ?>
                                                                <td><?php echo $ai_core->aiGetValue("city", "city_name", "id", $row->city_id); ?>
                                                                <td><?php echo $ai_core->aiGetValue("route", "route_name", "id", $row->route_id); ?>
                                                                <td>
                                                                    <?php if ($row->status == STATUS_ACTIVE) { ?>
                                                                        <a href="<?php echo $pageurl . "?updateStatus=Deactive&eId=" . $row->id; ?>"
                                                                            class="badge bg-danger-subtle text-danger text-uppercase"
                                                                            style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                                                                            <?php echo STATUS_DEACTIVE; ?>
                                                                        </a>
                                                                    <?php } else { ?>
                                                                        <a href="<?php echo $pageurl . "?updateStatus=Active&eId=" . $row->id; ?>"
                                                                            class="badge bg-success-subtle text-success text-uppercase"
                                                                            style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                                                                            <?php echo STATUS_ACTIVE; ?>
                                                                        </a>
                                                                    <?php } ?>
                                                                </td>
                                                                <td>
                                                                    <div class="dropdown d-inline-block">
                                                                        <button
                                                                            class="btn btn-subtle-secondary btn-sm dropdown"
                                                                            type="button" data-bs-toggle="dropdown"
                                                                            aria-expanded="false"><i
                                                                                class="ri-more-fill align-middle"></i></button>
                                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                                            <li>
                                                                                <a href="<?php echo $pageUrl . '-form?mode=view&eId=' . $row->id; ?>" class="dropdown-item text-warning">
                                                                                    <i class="ri-eye-fill align-bottom me-2 text-warning"></i>
                                                                                    View
                                                                                </a>
                                                                            </li>
                                                                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == true) { ?>
                                                                                <li>
                                                                                    <a href="<?php echo $pageUrl . '-form?eId=' . $row->id; ?>" class=" dropdown-item text-info edit-item-btn">
                                                                                        <i class="ri-pencil-fill align-bottom me-2 text-info"></i>
                                                                                        Edit
                                                                                    </a>
                                                                                </li>
                                                                            <?php } ?>
                                                                            <!-- <li>
                                                                                <a href="<?php echo SITE_URL . 'team_person-role?empId=' . $row->id . '&cmpId=' . $row->company_id; ?>" class=" dropdown-item text-primary edit-item-btn">
                                                                                    <i class="mdi mdi-account-plus align-bottom me-2 text-primary"></i>
                                                                                    Add Role Permission
                                                                                </a>
                                                                            </li> -->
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
            $('#team_person').DataTable({
                "processing": true,
                "serverSide": false, // Set to false because we're not using AJAX
                "searching": true, // Required for custom search box
                "pageLength": 10,
                "ordering": false,
                "dom": '<"top"rt<"bottom"<"row"<"col-sm-6"l><"col-sm-6"p>><"clear">><"info-row"i>>'
            });

            // Link custom search box to DataTable
            $('#search-box').on('keyup', function() {
                $('#team_person').DataTable().search(this.value).draw();
            });
        });
    </script>

</body>

</html>