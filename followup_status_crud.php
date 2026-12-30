<?php
include('root/config.php');
$page_nmadd = " Add Follow-up Status";
$page_nmupdate = " Edit Follow-up Status";
$page_nmview = " View Follow-up Status";

$page_nm = "Follow-up Status";
$pageUrl = "followup_status_crud.php";
$tableName = "followup_status";

    // ini_set('display_errors', 1);
    // ini_set('display_startup_errors', 1);
    // error_reporting(E_ALL);
$main_menu_id = MAIN_MENU_SUB_MASTER;
$sub_menu_id = FOLLOW_UP_STATUS_SUB_MENU;
if(!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) {
    $ai_core->aiGoPage("404.php");
}

if($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == false && $_REQUEST['mode'] == 'add') { 
    $ai_core->aiGoPage("404.php");
} 

if($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == false && $_REQUEST['mode'] == 'edit') { 
    $ai_core->aiGoPage("404.php");
} 

if ($_GET['mode'] != '') {
    $id = (int) $_REQUEST['id'];

    if (isset($_POST['btn_submit'])) {

        $followup_status_name = trim($_POST['followup_status_name']);
        $followup_status_color = trim($_POST['followup_status_color']);
        $status =  'Active'; // Default to Active if not set
        $is_deleted = 'No'; // Always default on add/edit

        // DUPLICATE CHECK
        $duplicateCheckQuery = "SELECT * FROM $tableName 
            
            Where followup_status_name = '$followup_status_name' 
            AND is_deleted = 'No'";

        if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
            $duplicateCheckQuery .= " AND id != '$id'";
        }

        $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

        if (count($duplicateResult) > 0) {
            $duplicateError = "This Follow-up Status already exists!";
        } else {

            // ADD MODE
            if ($_POST['id'] == '' && $_POST['mode'] == 'add') {

                $query = "INSERT INTO $tableName SET 
                    followup_status_name = '$followup_status_name',
                    followup_status_color = '$followup_status_color',
                    status = '$status',
                    is_deleted = 'No',
                    created_at = CURRENT_TIMESTAMP";

                $ai_db->aiQuery($query);
                $ai_core->aiGoPage($pageUrl . "?msg=1");
            }

            // EDIT MODE
            if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {

                $editqry = "UPDATE $tableName SET 
                    followup_status_name = '$followup_status_name',
                    followup_status_color = '$followup_status_color',
                    status = '$status',
                    last_update = CURRENT_TIMESTAMP
                    WHERE id = $id";

                $ai_db->aiQuery($editqry);
                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }
        }
    }

    // STATUS CHANGE (Active/Deactive)
    if ($_GET['id'] != '' && ($_GET['mode'] == 'Active' || $_GET['mode'] == 'Deactive')) {
        $ai_db->aiQuery("UPDATE $tableName SET status = '{$_GET['mode']}', last_update = CURRENT_TIMESTAMP WHERE id = $id");
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }

    // DELETE (Soft delete)
    if ($_GET['mode'] == 'delete' && $id != '') {
        $ai_db->aiQuery("UPDATE $tableName SET is_deleted = 'Yes', last_update = CURRENT_TIMESTAMP WHERE id = $id");
        $ai_core->aiGoPage($pageUrl . "?msg=3");
    }

    // FETCH FOR EDIT/VIEW
    if ($id != '') {
        $qry = "SELECT * FROM $tableName WHERE id = $id AND is_deleted = 'No'";
        $row_edit = $ai_db->aiGetQueryObj($qry);
    }
} else {

    // LISTING
    $qry = "SELECT * FROM $tableName WHERE is_deleted = 'No' ORDER BY id DESC";

    $result = $ai_db->aiGetQueryObj($qry);
}

// Refresh row after update if no error
if ($id != '' && empty($duplicateError)) {
    $qry1 = "SELECT * FROM $tableName WHERE id = $id AND is_deleted = 'No'";
    $mc_row = $ai_db->aiGetQueryObj($qry1);
}

// If there's a duplicate error, repopulate values
if (!empty($duplicateError)) {
    $mc_row[0] = (object)[
        'followup_status_name' => $followup_status_name,
        'followup_status_color' => $followup_status_color,
        'status' => $status
    ];
}


if ($_SESSION['login_type'] == "ADMIN") {
    $add_status = "1";
    $edit_status = "1";
    $delete_status = "1";
} else {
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
                                            <a class="" href="#MST" data-bs-toggle="collapse" role="button"
                                                aria-expanded="false" aria-controls="MST">
                                                <span>Masters</span>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active"><a href="Department"><?php echo $page_nm; ?></a></li>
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
                                        <!-- Hidden Fields -->
                                        <input type="hidden" name="mode" id="mode" value="<?php echo $_REQUEST['mode']; ?>" />
                                        <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>" />



                                        <!-- Followup Status Name Field -->
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="followup_status_name" class="form-label">Followup Status Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="followup_status_name" name="followup_status_name"
                                                    value="<?php echo isset($mc_row[0]->followup_status_name) ? $mc_row[0]->followup_status_name : ''; ?>"
                                                    placeholder="Enter Followup Status Name"
                                                    <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?> required>

                                                <div class="invalid-feedback">Please enter the Followup Status Name</div>
                                            </div>
                                        </div>

                                        <!-- Followup Status Color Code Field -->
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="followup_status_color" class="form-label">Followup Status Color Code</label>
                                                <input type="color" class="form-control form-control-color"
                                                    id="followup_status_color" name="followup_status_color"
                                                    value="<?php echo isset($row_edit[0]->followup_status_color) ? $row_edit[0]->followup_status_color : '#000000'; ?>"
                                                    title="Choose your color"
                                                    style="width: 80%; height: 40px;"
                                                    <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                            </div>
                                        </div>

                                        <!-- Submit / Back Buttons -->
                                        <div class="col-12 d-flex justify-content-start">
                                            <?php if ($_REQUEST['mode'] == 'view') { ?>
                                                <a href="<?php echo $pageUrl; ?>" class="btn btn-secondary me-2">Back</a>
                                            <?php } else { ?>
                                                <button type="submit" name="btn_submit" class="btn btn-success me-2">Submit</button>
                                                <a href="<?php echo $pageUrl; ?>" class="btn btn-secondary">Back</a>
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
                                                <?php if($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                    <a id="delete_all" class="btn btn-danger m-1 d-none">
                                                        <i class="mdi mdi-trash-can"></i>
                                                    </a>
                                                <?php } ?>

                                                <?php if($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag')) { ?>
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
                                                <div class="col-sm-12 col-md-6"></div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-12 table-responsive">
                                                    <table id="example" class="table table-bordered nowrap table-striped align-middle dataTable no-footer dtr-inline" style="width: 100%;" aria-describedby="example_info">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col" style="width: 17.4px;" class="sorting sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending" aria-label=" : activate to sort column descending">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input fs-base" type="checkbox" id="select_all" value="">
                                                                    </div>
                                                                </th>
                                                                <th>Sr No.</th>
                                                                <th>Followup Status Name</th>
                                                                <th>Followup Status Color</th>
                                                                <th>Display Record</th> <!-- Modified column -->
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
                                                                        <td>
                                                                            <input class="form-check-input fs-base checkbox" type="checkbox" name="checked_id[]" id="checked_id" value="<?php echo $row->id; ?>">
                                                                        </td>
                                                                        <td><?php echo $counter++; ?></td>
                                                                        <td><?php echo ($row->followup_status_name); ?></td>
                                                                        <td>
                                                                            <div style="width: 180px; height: 30px; border-radius: 5px; background-color: <?php echo htmlspecialchars($row->followup_status_color); ?>; border: 1px solid #ccc;">
                                                                            </div>
                                                                        </td>
                                                                        <!-- Display Record Column with input box -->
                                                                        <td>
                                                                            <input type="number"
                                                                                class="form-control display-record-input"
                                                                                data-id="<?php echo $row->id; ?>"
                                                                                value="<?php echo ($row->display_record !== null && $row->display_record !== '') ? $row->display_record : 0; ?>"
                                                                                style="width: 100px;">
                                                                        </td>

                                                                        <td>
                                                                            <?php if($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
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
                                                                            <?php } else { echo $row->status; } ?>
                                                                        </td>
                                                                        <td><?php echo formatDateTime($row->last_update); ?></td>
                                                                        <td>
                                                                            <div class="dropdown d-inline-block">
                                                                                <button class="btn btn-subtle-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                                                    <i class="ri-more-fill align-middle"></i>
                                                                                </button>
                                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                                    <?php if($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) { ?>
                                                                                        <li>
                                                                                            <a href="<?php echo $pageurl . '?mode=view&id=' . $row->id; ?>" class="dropdown-item text-warning">
                                                                                                <i class="ri-eye-fill align-bottom me-2 text-warning"></i> View
                                                                                            </a>
                                                                                        </li>
                                                                                    <?php } ?>

                                                                                    <?php if($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
                                                                                        <li>
                                                                                            <a href="<?php echo $pageurl . '?mode=edit&id=' . $row->id; ?>" class="dropdown-item text-info edit-item-btn">
                                                                                                <i class="ri-pencil-fill align-bottom me-2 text-info"></i> Edit
                                                                                            </a>
                                                                                        </li>
                                                                                    <?php } ?>
                                                                                    
                                                                                    <?php if($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                                                        <li>
                                                                                            <a href="#" data-url="<?php echo $pageurl . '?mode=delete&id=' . $row->id; ?>" id="sa-warning" class="dropdown-item text-danger remove-item-btn">
                                                                                                <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i> Delete
                                                                                            </a>
                                                                                        </li>
                                                                                    <?php } ?>
                                                                                </ul>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                            <?php
                                                                }
                                                            }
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
            </div>
            <!-- main-content -->
            <!-- End Page-content -->
            <?php include("include/footer.php"); ?>
        </div>
        <!-- end main content-->
    </div>
    <!-- JAVASCRIPT -->
    <?php include("include/js.php"); ?>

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
            const followupNameInput = document.getElementById('followup_status_name');
            const followupColorInput = document.getElementById('followup_status_color');

            form.addEventListener('submit', function(e) {
                let isValid = true;
                // Validate Followup Status Name (skip if disabled, for view mode)
                if (!followupNameInput.disabled && followupNameInput.value.trim() === '') {
                    e.preventDefault();
                    toastr.error('Please enter the Followup Status Name', 'Validation');
                    followupNameInput.focus();
                    isValid = false;
                    return; // Stop further validation
                }

                // If all validations pass (Optional for loader/disable button)
                if (isValid) {
                    // Optional: Disable submit button or show loading spinner
                    // Example:
                    // const submitButton = form.querySelector('button[name="btn_submit"]');
                    // submitButton.disabled = true;
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            // Listen to changes in the input box
            $('.display-record-input').on('change', function() {
                let input = $(this);
                let id = input.data('id'); // Get the ID from data-id attribute
                let newValue = input.val();

                // Optional: Add validation
                // if (newValue < 0) {
                //     alert("Value cannot be negative!");
                //     return;
                // }

                // Send AJAX request to update the database
                $.ajax({
                    url: 'update_display_record.php', // You will create this PHP file
                    type: 'POST',
                    data: {
                        id: id,
                        display_record: newValue
                    },
                    success: function(response) {
                        console.log(response);
                        // Optional: You can show a toast/alert here
                        // alert('Updated successfully');
                    },
                    error: function(xhr, status, error) {
                        console.log(error);
                        alert('Something went wrong');
                    }
                });
            });
        });
    </script>
</body>
</html>