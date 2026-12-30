<?php
include('root/config.php');
$page_nm = "Plan Master";
$pageUrl = "plan_master_manage.php";
$imageUrl1 = "image/plan_master/";
$formAction = htmlspecialchars($_SERVER['PHP_SELF']);

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
$allowed_view = array(1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26,27);
$allowed_insert = array(1,3,4,5,7,8,9,10,11,12,13,14,15,16,17,18,23,25,26);
$allowed_update = array(3,4,5,7,8,9,10,11,12,13,14,15,16,17,18,23,25,26);
$allowed_delete =  array(3,4,5,7,8,9,10,11,12,13,14,15,16,17,18,23,25,26);
$allowed_share = array(12,15,17,18,19,20,21,22,23,24,27);
$allowed_approved = array(12,14,17,18,23,25,26);

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if($_REQUEST['mode'] == 'edit') {
        //echo "<pre>"; print_r($_REQUEST); die;
        $plan_id = $_POST['edit_id'];
        $plan_name = $_POST['plan_name'];
        $panel_license_key = $_POST['panel_license_key'];
        $app_license_key = $_POST['app_license_key'];
        $app_main_url = $_POST['app_main_url'];
        $app_tracking_url = $_POST['app_tracking_url'];
        $max_team_user_count = $_POST['max_team_user_count'];
        $max_customer_count = $_POST['max_customer_count'];
        $privacy_policy_url = $_POST['privacy_policy_url'];
        $contact_us_url = $_POST['contact_us_url'];
        // Replace dashes with slashes so strtotime() can understand the format
        $convertedDate = strtotime($_POST['plan_expiry_date']);
        $status = $_POST['status'];

        $plan_expiry_date = date('Y-m-d', $convertedDate);

        $check_plan_exists = "SELECT * FROM plan_master WHERE name = '$plan_name' and id != $plan_id and is_deleted = 'No'";
        $result = $ai_db->aiGetQueryObj($check_plan_exists);

        if ($result) {
            $_SESSION['message'] = "Plan already exists!";
            $_SESSION['message_type'] = "error";
            header("Location: plan_master_edit.php?id=$plan_id");
            exit();
        }

        $update_sql_plan = "UPDATE plan_master 
            SET 
                name = '$plan_name',
                panel_licence_key = '$panel_license_key',
                app_licence_key = '$app_license_key',
                app_main_url = '$app_main_url',
                app_tracking_url = '$app_tracking_url',
                max_customer_count = $max_customer_count,
                max_team_user_count = $max_team_user_count,
                privacy_policy_url = '$privacy_policy_url',
                contact_us_url = '$contact_us_url',
                plan_expiry_date = '$plan_expiry_date',
                status = '$status'
            WHERE id = $plan_id";
        
        if ($ai_db->aiQuery($update_sql_plan)) {

            $update_company_master_sql = "UPDATE company 
                SET 
                    encrypted_key_panel = '$panel_license_key',
                    licence_key_app = '$app_license_key',
                    app_main_url = '$app_main_url',
                    app_tracking_url = '$app_tracking_url',
                    sales_user_count = '$max_team_user_count',
                    customer_count = '$max_customer_count',
                    plan_master_id = $plan_id   
                WHERE plan_master_id = $plan_id";

               // echo $update_company_master_sql; die;
            
            $ai_db->aiQuery($update_company_master_sql);
        
            // Insert permissions
            foreach ($_POST['permissions'] as $role => $actions) {
                $module_id = $role;
                $module_name = $actions['module_name'];
                $view = isset($actions['view']) ? 1 : 0;
                $insert = isset($actions['insert']) ? 1 : 0;
                $update = isset($actions['update']) ? 1 : 0;
                $delete = isset($actions['delete']) ? 1 : 0;
                $share = isset($actions['share']) ? 1 : 0;
                $approved = isset($actions['approved']) ? 1 : 0;
        
                 $update_sql_permissions = "UPDATE plan_module_permissions 
                    SET 
                        module_name = '$module_name',
                        view_flag = $view,
                        insert_flag = $insert,
                        update_flag = $update,
                        delete_flag = $delete,
                        share_flag = $share,
                        approved_flag = $approved
                    WHERE id = $module_id";

                $ai_db->aiQuery($update_sql_permissions);
            }
        
            // Example of setting a success message
            $_SESSION['message'] = "Plan updated successfully!";
            $_SESSION['message_type'] = "success"; // Types: success, error, info, warning
            header("Location: plan_master_manage.php");
            exit();
        } else {
            echo "Error: " . mysqli_error($ai_db);
        }
    }
}

if(!isset($_REQUEST['id']) && empty($_REQUEST['id']))
{
    header("Location: plan_master_manage.php");
    exit();
}

$plan_id = $_REQUEST['id'];
$get_edit_plan_query = "SELECT * FROM plan_master where id =".$plan_id;
$result_edit_plan_query = $ai_db->aiGetQueryObj($get_edit_plan_query);

if(count($result_edit_plan_query) <= 0)
{
    header("Location: plan_master_manage.php");
    exit();
} 

$plan_data = $result_edit_plan_query[0];

//echo "<pre>";print_r($plan_data->name);die();
$get_edit_plan_permissions_query = "
    SELECT pmp.*, mm.is_editable,mm.customer_type_id 
    FROM plan_module_permissions pmp
    JOIN module_master mm ON pmp.module_master_id = mm.id
    WHERE pmp.plan_master_id = " . (int)$plan_id;


$result_edit_plan_permissions_query = $ai_db->aiGetQueryObj($get_edit_plan_permissions_query);
//echo "<pre>";print_r($result_edit_plan_permissions_query);die();

$get_module_query = "SELECT * FROM module_master ORDER BY id ASC";
$modules = $ai_db->aiGetQueryObj($get_module_query);

//echo "<pre>"; print_r($result); die;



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

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <style>
        .error-border {
            border: 2px solid red !important;
        }
    </style>

    <!-- jsvectormap css -->
    <?php include("include/css.php"); ?>
    <link href="assets/css/bootstrap-datepicker3.min.css" rel="stylesheet" type="text/css">

    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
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
                                        <button type="button" class="btn btn-sm px-0 fs-xl vertical-menu-btn topnav-hamburger border hamburger-icon" id="topnav-hamburger-icon">
                                            <i class='bx bx-chevrons-right arrow-right'></i>
                                            <i class='bx bx-chevrons-left arrow-left'></i>
                                        </button>
                                    </div>

                                    <h4 class="mb-sm-0 header-item page-title lh-base">Dashboard</h4>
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
                                        <li class="breadcrumb-item active"><a href="<?php echo $pageUrl; ?>"><?php echo $page_nm; ?></a></li>
                                        <li class="breadcrumb-item active">Edit</li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>
                    
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Edit <?php echo $page_nm; ?> </h4>
                                </div><!-- end card header -->
                                <div class="card-body">
                                    <form id="validationForm" class="row g-3 needs-validation" novalidate method="POST"
                                        enctype="multipart/form-data" action="<?php echo $formAction; ?>">
                                        <input type="hidden" name="mode" id="mode"
                                            value="edit" />

                                         <input type="hidden" name="edit_id" id="edit_id"
                                            value="<?=$plan_id?>" />

                                        <!-- Plan Name -->
                                        <div class="col-md-4">
                                            <label for="plan_name" class="form-label">Plan Name</label>
                                            <span style="color: red;">*</span></label>
                                            <input type="text" class="form-control" id="plan_name" name="plan_name" placeholder="Enter Plan Name" value="<?=isset($plan_data->name) ? $plan_data->name : '' ?>" required>
                                        </div>

                                        <!-- Panel License Key -->
                                        <div class="col-md-4">
                                            <label for="panel_license_key" class="form-label">Panel License Key</label>
                                            <span style="color: red;">*</span></label>
                                            <button type="button" class="btn btn-success btn-sm btn-xs" data-bs-toggle="modal" data-bs-target="#generateLicenseKeyModal">
                                                Generate
                                            </button>
                                            <input type="text" class="form-control" id="panel_license_key" name="panel_license_key" placeholder="Enter Panel License Key" value="<?= isset($plan_data->panel_licence_key) ? $plan_data->panel_licence_key : '' ?>" required>
                                            <input type="hidden" class="form-control" id="plan_expiry_date" name="plan_expiry_date" value="<?= isset($plan_data->plan_expiry_date) ? $plan_data->plan_expiry_date : '' ?>">
                                        </div>

                                        <!-- App License Key -->
                                        <div class="col-md-4">
                                            <label for="app_license_key" class="form-label">App License Key</label>
                                            <span style="color: red;">*</span></label>
                                            <input type="text" class="form-control" id="app_license_key" name="app_license_key" placeholder="Enter App License Key" value="<?= isset($plan_data->app_licence_key) ? $plan_data->app_licence_key : '' ?>" required>
                                        </div>

                                        <!-- App Main URL -->
                                        <div class="col-md-4">
                                            <label for="app_main_url" class="form-label">App Main URL</label>
                                            <span style="color: red;">*</span></label>
                                            <input type="text" class="form-control" id="app_main_url" name="app_main_url" placeholder="Enter App Main URL" value="<?= isset($plan_data->app_main_url) ? $plan_data->app_main_url : '' ?>" required>
                                        </div>

                                        <!-- App Traking URL -->
                                        <div class="col-md-4">
                                            <label for="app_tracking_url" class="form-label">App Traking URL</label>
                                            <span style="color: red;">*</span></label>
                                            <input type="text" class="form-control" id="app_tracking_url" name="app_tracking_url" placeholder="Enter App Tracking URL" value="<?= isset($plan_data->app_tracking_url) ? $plan_data->app_tracking_url : '' ?>" required>
                                        </div>

                                        <!-- Max. Team User Count -->
                                        <div class="col-md-4">
                                            <label for="max_team_user_count" class="form-label"> Max. Team User Count</label>
                                            <span style="color: red;">*</span></label>
                                            <input type="number" class="form-control" id="max_team_user_count" name="max_team_user_count" placeholder="Enter Max. Team User Count" value="<?= isset($plan_data->max_team_user_count) ? $plan_data->max_team_user_count : '' ?>" required>
                                        </div>

                                        <!-- Max. Customer Count-->
                                        <div class="col-md-4">
                                            <label for="max_customer_count" class="form-label">Max. Customer Count</label>
                                            <span style="color: red;">*</span></label>
                                            <input type="number" class="form-control" id="max_customer_count" name="max_customer_count" placeholder="Enter Max. Customer Count" value="<?= isset($plan_data->max_customer_count) ? $plan_data->max_customer_count : '' ?>" required>
                                        </div>

                                        <!-- Privacy Policy URL-->
                                        <div class="col-md-4">
                                            <label for="privacy_policy_url" class="form-label">Privacy Policy URL</label>
                                            
                                            <input type="text" class="form-control" id="privacy_policy_url" name="privacy_policy_url" placeholder="Enter Privacy Policy URL" value="<?= isset($plan_data->privacy_policy_url) ? $plan_data->privacy_policy_url : '' ?>" >
                                        </div>

                                        <!-- Contact US URL -->
                                        <div class="col-md-4">
                                            <label for="contact_us_url" class="form-label">Contact US URL</label>
                                            <input type="text" class="form-control" id="contact_us_url" name="contact_us_url" placeholder="Enter Contact US URL" value="<?= isset($plan_data->contact_us_url) ? $plan_data->contact_us_url : '' ?>" >
                                        </div>

                                         <!-- Status -->
                                         <div class="col-md-4">
                                            <label for="status" class="form-label">Status</label>
                                            <select class="form-select" name="status">
                                                <option value="">Select Status</option>
                                                <option value="Active" <?= isset($plan_data->status) && $plan_data->status == 'Active' ? 'selected' : '' ?>>Active</option>
                                                <option value="Deactive" <?= isset($plan_data->status) && $plan_data->status == 'Deactive' ? 'selected' : '' ?>>Deactive</option>
                                            </select>
                                        </div>

                                        
                                        <div class="card-header">
                                            <h4 class="card-title mb-0">Application Rights </h4>
                                        </div><!-- end card header -->

                                        <div class="table-responsive">
                                            <table class="table table-bordered bg-white">
                                                <thead class="bg-light text-dark">
                                                    <tr>
                                                        <th scope="col">Role</th>
                                                        <th class="text-center">View</th>
                                                        <th class="text-center">Insert</th>
                                                        <th class="text-center">Update</th>
                                                        <th class="text-center">Delete</th>
                                                        <th class="text-center">Share</th>
                                                        <th class="text-center">Approved</th>
                                                        <th class="text-center">
                                                        <input type="checkbox" class="me-2 check_all_table" id="check_all_table" value="1">
                                                            Check All
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($result_edit_plan_permissions_query as $row_module) : ?>
                                                        <tr>
                                                            <td>
                                                                <?php if($row_module->is_editable ==  "No") { ?>
                                                                    <span class=""> 
                                                                        <?= $row_module->customer_type_id != 0 ? "Customer Type >" : '' ?> 
                                                                        <?= $row_module->module_name ?>
                                                                    </span>
                                                                    <input type="hidden" name="permissions[<?= $row_module->id ?>][module_name]" value="<?= $row_module->module_name ?>">
                                                                <?php } else { ?>
                                                                    <input type="text" name="permissions[<?= $row_module->id ?>][module_name]" value="<?= $row_module->module_name ?>" class="form-control">
                                                                <?php } ?>
                                                                <input type="hidden" name="permissions[<?= $row_module->id ?>][module_master_id]" value="<?= $row_module->module_master_id ?>">
                                                                
                                                            </td>
                                                            <td class="text-center">
                                                                <?php
                                                                    if(in_array($row_module->module_master_id, $allowed_view)) {
                                                                ?>
                                                                <input type="checkbox" name="permissions[<?= $row_module->id ?>][view]" value="1" <?= isset($row_module->view_flag) && $row_module->view_flag == 1 ? 'checked' : '' ?> class="check_all_row<?= $row_module->id ?> check_all">
                                                                <?php
                                                                    }
                                                                ?>
                                                            </td>
                                                            <td class="text-center">
                                                                <?php
                                                                    if(in_array($row_module->module_master_id, $allowed_insert)) {
                                                                ?>
                                                                <input type="checkbox" name="permissions[<?= $row_module->id ?>][insert]" value="1" <?= isset($row_module->insert_flag) && $row_module->insert_flag == 1 ? 'checked' : '' ?> class="check_all_row<?= $row_module->id ?> check_all">
                                                                <?php
                                                                    }
                                                                ?>
                                                            </td>   
                                                            <td class="text-center">
                                                                <?php
                                                                    if(in_array($row_module->module_master_id, $allowed_update)) {
                                                                ?>
                                                                <input type="checkbox" name="permissions[<?= $row_module->id ?>][update]" value="1" <?= isset($row_module->update_flag) && $row_module->update_flag == 1 ? 'checked' : '' ?> class="check_all_row<?= $row_module->id ?> check_all">
                                                                <?php
                                                                    }
                                                                ?>
                                                            </td>
                                                            <td class="text-center">
                                                                <?php
                                                                    if(in_array($row_module->module_master_id, $allowed_delete)) {
                                                                ?>
                                                                <input type="checkbox" name="permissions[<?= $row_module->id ?>][delete]" value="1" <?= isset($row_module->delete_flag) && $row_module->delete_flag == 1 ? 'checked' : '' ?> class="check_all_row<?= $row_module->id ?> check_all">
                                                                <?php
                                                                    }
                                                                ?>
                                                            </td>
                                                            <td class="text-center">
                                                                <?php
                                                                    if(in_array($row_module->module_master_id, $allowed_share)) {
                                                                ?>
                                                                <input type="checkbox" name="permissions[<?= $row_module->id ?>][share]" value="1" <?= isset($row_module->share_flag) && $row_module->share_flag == 1 ? 'checked' : '' ?> class="check_all_row<?= $row_module->id ?> check_all">
                                                                <?php
                                                                    }
                                                                ?>
                                                            </td>
                                                            <td class="text-center">
                                                                <?php
                                                                    if(in_array($row_module->module_master_id, $allowed_approved)) {
                                                                ?>
                                                                <input type="checkbox" name="permissions[<?= $row_module->id ?>][approved]" value="1" <?= isset($row_module->approved_flag) && $row_module->approved_flag == 1 ? 'checked' : '' ?> class="check_all_row<?= $row_module->id ?> check_all">
                                                                <?php
                                                                    }
                                                                ?>
                                                            </td>
                                                            <td class="text-center d-flex align-items-center justify-content-center">
                                                                <input type="checkbox" class="me-2 check_all_row check_all" id="check_all_row_<?= $row_module->id ?>" data-module-id="<?= $row_module->id ?>" value="1">
                                                                <button class="btn btn-primary btn-sm" type="button"><i class="fas fa-pen"></i> UPDATE TO ALL USERS</button>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-12">
                                            <button class="btn btn-primary" type="submit" id="btn_submit" name="btn_submit">Submit</button>
                                            <a href="<?php echo $pageUrl; ?>" class="btn btn-danger">Back</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                   
                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->
            <?php include("include/footer.php"); ?>
        </div>
        <!-- end main content-->
    </div>

    <div class="modal" id="generateLicenseKeyModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Generate License Key</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <form id="generateLicenseKeyForm">
                        <div class="mb-3">
                            <label for="license_key_date_modal" class="form-label">Date</label>
                            <input type="text" class="form-control" id="license_key_date_modal" name="license_key_date_modal" required value="<?= isset($plan_data->plan_expiry_date) ? date    ('d-m-Y', strtotime($plan_data->plan_expiry_date)) : '' ?>" readonly>
                        </div>
                        <button type="button" class="btn btn-primary" id="generateLicenseKeyModalbutton">Generate</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- JAVASCRIPT -->
    <?php include("include/js.php"); ?>
    

    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="assets/js/bootstrap-datepicker3.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <?php include("toastr_message.php"); ?>
    <script>

        function generateLicenseKey() {
            const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            let key = '';
            for (let i = 0; i < 16; i++) {
                const randomIndex = Math.floor(Math.random() * characters.length);
                key += characters.charAt(randomIndex);
            }
            return key;
        }

        $(document).ready(function() {

            $('#license_key_date_modal').datepicker({
                datepicker: true,
                autoclose: true,
                dateFormat: 'dd-mm-yy',
                minDate: 0
		    });

            $("#generateLicenseKeyModalbutton").on("click", function() {
                
                var date = $("#license_key_date_modal").val();

                if (!date) {
                    toastr.error("Please select a date", "Validation Error");
                    return;
                }

                $("#plan_expiry_date").val(date);

                var key = generateLicenseKey();
                $("#panel_license_key").val(key);

                $('#generateLicenseKeyModal').modal('hide');
            });

            $(document).on('click', '.check_all_row', function() {
                var module_id = $(this).data('module-id');
                var isChecked = $(this).is(':checked');
                
                $('.check_all_row' + module_id).prop('checked', isChecked);
            });

            $(document).on('click', '.check_all_table', function() {
                var isChecked = $(this).is(':checked');
                
                $('.check_all').prop('checked', isChecked);
            });

            $("#validationForm").on("submit", function(event) {
                 // Prevent actual form submission

                let isValid = true;

                // Loop through required fields
                $("#validationForm").find("input[required]").each(function() {
                    if (!$(this).val()) {
                        isValid = false;
                        toastr.error($(this).attr("placeholder") + " is required", "Validation Error");
                       
                    } else {
                        $(this).removeClass("error-border");
                    }
                });

                if (!isValid) {
                    // You can submit the form via AJAX or proceed with form submission
                    //$("#validationForm").off("submit").submit();
                    event.preventDefault();
                }
                
            });
        });
    </script>


</body>

</html>