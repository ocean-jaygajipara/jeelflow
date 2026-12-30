<?php
include('root/config.php');
$page_nm = "Company Role";
$pageUrl = "company_role.php";
$imageUrl1 = "image/plan_master/";
$tableName = "sub_menu";

$main_menu_id = MAIN_MENU_SETTINGS;
$sub_menu_id = SYSTEM_USERS_SUB_MENU;


// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    if(isset($action) && $action == "add_role") {
        $company_id = $_POST['company_id'];
        $parent_id = $_POST['parent_id'];
        $name = $_POST['name'];
        $role_qry = "INSERT INTO company_role (company_id, parent_id, name) VALUES ('$company_id', '$parent_id', '$name')";

       // echo $role_qry;die;
        $ro_company_role = $ai_db->aiQuery($role_qry);

        //echo json_encode(['success' => true, 'message' => 'Role added successfully']);

        $_SESSION['message_type'] = "success";
        $_SESSION['message'] = "Role added successfully";

        header("Location: company_role.php");
        exit;
    }

    if(isset($action) && $action == "delete_role") {
        $id = $_POST['id'];

        $check_exists = "SELECT * FROM company_role WHERE parent_id = '$id' and is_deleted = '".IS_DELETED_NO."'";

        $ro_company_role = $ai_db->aiGetQueryObj($check_exists);

        if(!empty($ro_company_role) ) {
           echo json_encode(['success' => false, 'message' => 'Role has child roles, cannot be deleted']);
            exit;
        }

        $delete_qry = "UPDATE company_role SET is_deleted = '".IS_DELETED_YES."' WHERE id = '$id'";

        $ro_company_role = $ai_db->aiQuery($delete_qry);

        echo json_encode(['success' => true, 'message' => 'Role deleted successfully']);
        exit;
    }
}

$qry = "SELECT name FROM $tableName";
$ro_userrole = $ai_db->aiGetQueryObj($qry);

$where = '';
if($_SESSION['login_type'] == 'TEAM') {
    $where .= " AND cr.parent_id != '0'";
}

$company_role_qry = "
    SELECT 
        cr.*, 
        c.company_name AS company_name, 
        parent_role.name AS parent_name
    FROM company_role cr
    INNER JOIN company c ON cr.company_id = c.id
    LEFT JOIN company_role parent_role ON cr.parent_id = parent_role.id
    WHERE cr.status = '".STATUS_ACTIVE."'
    ".$where." 
    AND cr.is_deleted = '".IS_DELETED_NO."'
    ORDER BY cr.company_id DESC
";

//echo $company_role_qry;die;
$company_role_result = $ai_db->aiGetQueryObj($company_role_qry);
// Convert result object to an array if needed
$roles = [];
if ($ro_userrole) {
    foreach ($ro_userrole as $row) {
        $roles[] = $row->name;
    }
}

// Define permissions
$permissions = ["View", "Insert", "Update", "Delete", "Print", "excel", "Approval", "All Data", "Personal Data", "Chain Wise"];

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
                                        <li class="breadcrumb-item active"><?php echo $page_nm; ?></li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header d-flex align-items-center justify-content-between">
                                    <h5 class="card-title mb-0"><?php echo $page_nm; ?> </h5>
                                        <div class="d-flex justify-content-end ">
                                            <div class="btn-group">
                                                <a id="delete_all" class="btn btn-danger m-1 d-none">
                                                    <i class="mdi mdi-trash-can"></i>
                                                </a>
                                            </div>
                                            <div class="btn-group">
                                                <a href="company_role_add.php" class="btn btn-success m-1" title="Add New">
                                                    <i class="mdi mdi-account-plus"></i> Add New
                                                </a>
                                            </div>
                                        </div>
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
                                                                <th>Sr No.</th>
                                                                <th>Name</th>
                                                                <th>Parent Role</th>
                                                                <th>Company Name</th>
                                                                <th>Status</th>
                                                                <th>Last Update</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach($company_role_result as $key => $row) {?>
                                                            <tr>
                                                                <td><?php echo $key + 1; ?></td>
                                                                <td><?php echo $row->name; ?></td>
                                                                <td>
                                                                    <?php echo isset($row->parent_name) ? $row->parent_name : 'Super Admin'; ?>
                                                                </td>
                                                                <td><?php echo $row->company_name; ?></td>
                                                                <td><?php echo $row->status; ?></td>
                                                                <td><?php echo formatDateTime($row->updated_at); ?></td>
                                                                <td>
                                                                    <div class="dropdown d-inline-block">
                                                                        <button
                                                                            class="btn btn-subtle-secondary btn-sm dropdown"
                                                                            type="button" data-bs-toggle="dropdown"
                                                                            aria-expanded="false"><i
                                                                                class="ri-more-fill align-middle"></i></button>
                                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                                            <li>
                                                                                <a href="company_role_edit.php?id=<?php echo $row->id; ?>"
                                                                                    class="dropdown-item text-info"> <i class="mdi mdi-account-plus"></i>
                                                                                    Edit
                                                                                </a>
                                                                            </li>   
                                                                            <li>
                                                                                <a href="company_role_permission_assign.php?id=<?php echo $row->id; ?>"
                                                                                    class="dropdown-item text-warning"> <i class="mdi mdi-account-plus"></i>
                                                                                    Add Role Permission
                                                                                </a>
                                                                            </li>

                                                                            <li>
                                                                                <a href="javascript:void(0);" data-url="<?php echo $pageurl ?>"
                                                                                data-id="<?php echo $row->id ?>"    
                                                                                    class="dropdown-item text-danger remove-item-btn">
                                                                                    <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i> Delete
                                                                                </a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <?php } ?>  
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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
    <!-- JAVASCRIPT -->
    <?php include("include/js.php"); ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <?php include("toastr_message.php"); ?>




    <script>
        $(document).ready(function() {
            $("#validationForm").on("submit", function(event) {
                event.preventDefault(); // Prevent actual form submission

                let isValid = true;

                // Loop through required fields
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
                    // You can submit the form via AJAX or proceed with form submission
                    // this.submit();
                }
            });
        });
    </script>

    <!-- JavaScript for "Check All" functionality -->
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
        $(document).ready(function() {
            // Fetch submenus on module selection change
            $("#modulename").change(function() {
                var moduleId = $(this).val();
                if (moduleId) {
                    $.ajax({
                        url: "fetch_submenus.php", // This script fetches submenus
                        type: "POST",
                        data: {
                            module_id: moduleId
                        },
                        success: function(response) {
                            $("#submenuTable tbody").html(response);
                        }
                    });
                } else {
                    $("#submenuTable tbody").html(""); // Clear table if no module selected
                }
            });

            // Select/Deselect all checkboxes in a row
            $(document).on('change', '.check-all', function() {
                var row = $(this).closest('tr');
                row.find('.permission-checkbox').prop('checked', $(this).prop('checked'));
            });

            $(document).on('click', '.remove-item-btn', function() {
                var id = $(this).data('id');
                var url = $(this).data('url');

                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    customClass: {
                        confirmButton: 'btn btn-primary w-xs me-2 mt-2',
                        cancelButton: 'btn btn-danger w-xs mt-2',
                    },
                    confirmButtonText: "Yes, delete it!",
                    buttonsStyling: false,
                    showCloseButton: true
                }).then(function(result) {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: url,
                            type: "POST",
                            dataType: "json",
                            data: {
                                id: id,
                                action: "delete_role"
                            },
                            success: function(response) {
                                if (response.success) {
                                    toastr.success(response.message, "Success");
                                    $(this).closest('tr').remove();
                                    
                                    setTimeout(function() {
                                        location.reload();
                                    }, 1000);

                                } else {
                                    toastr.error(response.message, "Error");
                                }
                            },
                            error: function(xhr, status, error) {
                                toastr.error("Failed to delete role", "Error");
                            }
                        });
                    }
                })
            });
        });
    </script>

</body>

</html>