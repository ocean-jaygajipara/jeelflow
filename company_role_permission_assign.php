<?php
include('root/config.php');

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$page_nm = "Assign Permissions";
$pageUrl = "company_role.php";
$imageUrl1 = "image/plan_master/";
$tableName = "sub_menu";

if (empty($_REQUEST['id'])) {
   header("Location: company_role.php");
   exit();
}

if(isset($_REQUEST['mode']) && $_REQUEST['mode'] == 'add') {
    $company_id = $_REQUEST['company_id'];
    $company_role_id = $_POST['id'];
    $main_menu_id = $_POST['module_id'];
    $permissions = $_POST['permissions'];

    foreach($permissions as $sub_menu_id => $permission) {
        $view_value = isset($permission['view']) ? $permission['view'] : 0;
        $insert_value = isset($permission['insert']) ? $permission['insert'] : 0;
        $update_value = isset($permission['update']) ? $permission['update'] : 0;
        $delete_value = isset($permission['delete']) ? $permission['delete'] : 0;
        $print_value = isset($permission['print']) ? $permission['print'] : 0;
        $excel_value = isset($permission['excel']) ? $permission['excel'] : 0;
        $approval_value = isset($permission['approval']) ? $permission['approval'] : 0;
        $all_data_value = isset($permission['all_data']) ? $permission['all_data'] : 0;
        $personal_data_value = isset($permission['personal_data']) ? $permission['personal_data'] : 0;
        $chain_wise_value = isset($permission['chain_wise']) ? $permission['chain_wise'] : 0;

        $check_query = "SELECT * FROM company_role_permission WHERE company_id = '" . $company_id . "' AND company_role_id = '" . $company_role_id . "' AND main_menu_id = '" . $main_menu_id . "' AND sub_menu_id = '" . $sub_menu_id . "'";
        $check_result = $ai_db->aiGetQueryObj($check_query);

        if(empty($check_result)) {
            $insert_query = "INSERT INTO company_role_permission 
            (company_id, company_role_id, main_menu_id, sub_menu_id, view_flag, insert_flag, update_flag, delete_flag, print_flag, excel_flag, approval_flag, all_data_flag, personal_data_flag, chain_wise_flag) 
            VALUES ('" . $company_id . "', '" . $company_role_id . "', '" . $main_menu_id . "', '" . $sub_menu_id . "', '" . $view_value . "', '" . $insert_value . "', '" . $update_value . "', '" . $delete_value . "', '" . $print_value . "', '" . $excel_value . "', '" . $approval_value . "', '" . $all_data_value . "', '" . $personal_data_value . "', '" . $chain_wise_value . "')";
            $ai_db->aiQuery($insert_query);
        } else {
            $update_query = "UPDATE company_role_permission 
            SET view_flag = '" . $view_value . "', insert_flag = '" . $insert_value . "', update_flag = '" . $update_value . "', delete_flag = '" . $delete_value . "', print_flag = '" . $print_value . "', excel_flag = '" . $excel_value . "', approval_flag = '" . $approval_value . "', all_data_flag = '" . $all_data_value . "', personal_data_flag = '" . $personal_data_value . "', chain_wise_flag = '" . $chain_wise_value . "' 
            WHERE company_id = '" . $company_id . "' AND company_role_id = '" . $company_role_id . "' AND main_menu_id = '" . $main_menu_id . "' AND sub_menu_id = '" . $sub_menu_id . "'";
            $ai_db->aiQuery($update_query);
        }
    }

    $_SESSION['message'] = "Permissions have been assigned successfully!";
    $_SESSION['message_type'] = "success"; 
    header("Location: company_role_permission_assign.php?id=" . $_REQUEST['id']);
    exit();
}

$company_role_query = "SELECT * FROM company_role WHERE id = '" . $_REQUEST['id'] ."' AND status = '".STATUS_ACTIVE."' AND is_deleted = '".IS_DELETED_NO."'";
$company_role_result = $ai_db->aiGetQueryObj($company_role_query);

if(empty($company_role_result)) {
    header("Location: company_role.php");
    exit();
}

$company_role_data = $company_role_result[0];
$qry = "SELECT * FROM company_role_permission WHERE id = '" . $_REQUEST['id'] . "'";
$ro_userrole = $ai_db->aiGetQueryObj($qry);
$company_role_qry = "SELECT name FROM company_role WHERE status = '".STATUS_ACTIVE."' AND is_deleted = '".IS_DELETED_NO."'";
$ro_company_role = $ai_db->aiGetQueryObj($company_role_qry);

$roles = [];
if ($ro_userrole) {
    foreach ($ro_userrole as $row) {
        $roles[] = $row->name;
    }
}

// Define permissions
$permissions = ["View", "Insert", "Update", "Delete", "Print", "excel", "Approval", "All Data", "Personal Data"];
// $permissions = ["View", "Insert", "Update", "Delete", "Print", "excel", "Approval", "All Data", "Personal Data", "Chain Wise"];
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
                                        <li class="breadcrumb-item"><a href="company_role.php">Company Role</a></li>
                                        <li class="breadcrumb-item active"><?php echo $page_nm; ?></li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0"> <?php echo $company_role_data->name; ?> - <?php echo $page_nm; ?> </h4>
                                </div>
                                <div class="card-body">
                                    <form id="validationForm" class="row g-3 needs-validation" novalidate method="POST" enctype="multipart/form-data">
                                        <input type="hidden" name="mode" id="mode" value="add" />
                                        <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>" />
                                        <input type="hidden" name="company_id" id="company_id" value="<?php echo $company_role_data->company_id; ?>" />

                                        <div class="col-md-4">
                                            <label for="module_id" class="form-label">Module Type <span style="color: red;">*</span></label>
                                            <?php
                                            $query = "SELECT * FROM main_menu ORDER BY order_by_display ASC";
                                            $result = $ai_db->aiGetQueryObj($query);

                                            $selectedEmpId = isset($_SESSION['aid']) ? $_SESSION['aid'] : null;

                                            $dropdownDisabled = !isset($_SESSION['aid']) ? 'disabled' : '';
                                            ?>
                                            <select class="form-control" id="module_id" name="module_id" <?= $dropdownDisabled; ?>>
                                                <option value="">Select Main Module Name</option>
                                                <?php foreach ($result as $row): ?>
                                                    <option value="<?= $row->id; ?>">
                                                        <?= $row->name; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table table-bordered bg-white" id="submenuTable">
                                                <thead class="bg-light text-dark">
                                                    <tr>
                                                        <th scope="col">Submenu Name</th>
                                                        <?php foreach ($permissions as $permission) : ?>
                                                            <th class="text-center"><?= $permission ?></th>
                                                        <?php endforeach; ?>
                                                        <th class="text-center">Check All</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <!-- Submenus will be inserted here dynamically -->
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="col-12">
                                            <?php if ($_REQUEST['mode'] === 'view') { ?>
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
                </div>
            </div>
            <?php include("include/footer.php"); ?>
        </div>
    </div>
    <?php include("include/js.php"); ?>
    <?php include("toastr_message.php"); ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        $(document).ready(function() {
            $("#validationForm").on("submit", function(event) {
                event.preventDefault(); 
                let isValid = true;

                $(this).find("input[required]").each(function() {
                    if (!$(this).val()) {
                        isValid = false;
                        toastr.error($(this).attr("placeholder") + " is required", "Validation Error");
                    } else {
                        $(this).removeClass("error-border");
                    }
                });

                if (isValid) {
                    toastr.success("Form submitted successfully!", "Success");
                     this.submit();
                }
            });
        });
    </script>

    <script>
        document.querySelectorAll('.check-all').forEach(checkAllBox => {
            checkAllBox.addEventListener('change', function() {
                let row = this.closest('tr');
                let checkboxes = row.querySelectorAll('.permission-checkbox');
                checkboxes.forEach(checkbox => checkbox.checked = this.checked);
            });
        });
    </script>

    <script>
        function fetchSubmenus(id) {
            var moduleId = id;
            if (moduleId) {
                $.ajax({
                    url: "fetch_submenus.php",
                    type: "POST",
                    data: {
                        module_id: moduleId,
                        company_id: <?php echo $company_role_data->company_id; ?>,
                        company_role_id: <?php echo $company_role_data->id; ?>
                    },
                    success: function(response) {
                        $("#submenuTable tbody").html(response);
                    }
                });
            } 
        }

        $(document).ready(function() {
            $("#module_id").val(1);
            fetchSubmenus(1);

            $("#module_id").change(function() {
                var moduleId = $(this).val();
                if (moduleId) {
                    fetchSubmenus(moduleId);
                } else {
                    $("#submenuTable tbody").html(""); 
                }
            });
        });
    </script>

    <script>
        $(document).on('change', '.check-all', function() {
            var row = $(this).closest('tr');
            row.find('.permission-checkbox').prop('checked', $(this).prop('checked'));
        });
    </script>
</body>
</html>