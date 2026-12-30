<?php
include('root/config.php');
$page_nm = "Company Role";
$pageUrl = "company_role_add.php";
$imageUrl1 = "image/plan_master/";
$tableName = "sub_menu";

//echo $_SERVER['REQUEST_METHOD'];die;
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $action = $_POST['action'];
    if(isset($action) && $action == "get_role_by_company_id") {
        $company_id = $_POST['company_id'];
        $company_role_qry = "SELECT * FROM company_role WHERE company_id = '$company_id' AND status = '".STATUS_ACTIVE."' AND is_deleted = '".IS_DELETED_NO."'";
        $ro_company_role = $ai_db->aiGetQueryObj($company_role_qry);
        echo json_encode($ro_company_role);
        exit;
    }
    
    if(isset($action) && $action == "edit_role") {
        $id = $_POST['id'];
        $company_id = $_POST['company_id'];
        $parent_id = $_POST['parent_id'];
        $name = $_POST['name'];
        $role_qry = "UPDATE company_role SET company_id = '$company_id', parent_id = '$parent_id', name = '$name' WHERE id = '$id'";
        $ro_company_role = $ai_db->aiQuery($role_qry);
        
        $_SESSION['message_type'] = "success";
        $_SESSION['message'] = "Role updated successfully";
        
        header("Location: company_role.php");
        exit;
    }
}

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $role_qry = "SELECT * FROM company_role WHERE id = '$id' AND is_deleted = '".IS_DELETED_NO."'";
    $role_result = $ai_db->aiGetQueryObj($role_qry);
    if(empty($role_result)) {
        header("Location: company_role.php");
        exit;
    }
}

$role_data = $role_result[0];


$child_role_qry = "SELECT * FROM company_role where company_id = '".$role_data->company_id."' AND id != '".$role_data->id."' AND status = '".STATUS_ACTIVE."' AND is_deleted = '".IS_DELETED_NO."' ORDER BY id DESC";
$child_role_result = $ai_db->aiGetQueryObj($child_role_qry);

$company_qry = "SELECT * FROM company where status = '".STATUS_ACTIVE."' AND is_deleted = '".IS_DELETED_NO."' ORDER BY id DESC";
$company_result = $ai_db->aiGetQueryObj($company_qry);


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
                                        <li class="breadcrumb-item"><a href="company_role.php"><?php echo $page_nm; ?></a></li>
                                        <li class="breadcrumb-item active">Edit Role</li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>
                  
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <form id="validationForm" class="row g-3 needs-validation" novalidate method="POST" action="company_role_edit.php" enctype="multipart/form-data">
                                        <input type="hidden" name="action" id="action" value="edit_role" />
                                        <input type="hidden" name="id" id="id" value="<?php echo $role_data->id; ?>" />

                                        <!-- Company Name -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label class="label">Company</label>
                                                <span class="text-danger">*</span>
                                                

                                                <select class="form-select" id="company_id" name="company_id" data-parsley-required="true" required>
                                                    <option value="">Select Company</option>
                                                    <?php foreach ($company_result as $row_company) { ?>
                                                        <option value="<?php echo $row_company->id; ?>" <?php if($role_data->company_id == $row_company->id) echo 'selected'; ?> >
                                                            <?php echo $row_company->company_name; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>

                                                <div class="invalid-feedback">Please select the Company</div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="parent_id" class="label">Parent</label>
                                                <span class="text-danger">*</span>
                                                <select class="form-control" id="parent_id" name="parent_id" required>
                                                    <option value="0">Select Parent</option>
                                                    <?php foreach ($child_role_result as $row_child) { ?>
                                                        <option value="<?php echo $row_child->id; ?>" <?php if($role_data->parent_id == $row_child->id) echo 'selected'; ?> >
                                                            <?php echo $row_child->name; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>

                                                <div class="invalid-feedback">Please select the Parent</div>
                                            </div>
                                        </div>

                                        <!-- Sales Person -->
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="name" class="label">Name</label>
                                                <span class="text-danger">*</span>
                                                <input type="text" class="form-control" id="name" name="name" required placeholder="Enter Name" value="<?php echo isset($role_data->name) ? htmlspecialchars($role_data->name) : ''; ?>" />
                                            </div>
                                        </div>
                                        <!-- Submit Buttons -->
                                        <div class="col-12">
                                        <button class="btn btn-primary" type="submit" name="btn_submit">Submit</button>
                                        <a href="company_role.php" class="btn btn-danger">Back</a>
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
    <!-- JAVASCRIPT -->
    <?php include("include/js.php"); ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>




    <script>
        $(document).ready(function() {
            $("#validationForm").on("submit", function(event) {
                 // Prevent actual form submission

                let isValid = true;

                // Loop through required fields
                $(this).find("input[required]").each(function() {
                    if (!$(this).val() && $(this).val() !== "0") {
                        isValid = false;
                        toastr.error($(this).attr("placeholder") + " is required", "Validation Error");
                    } else {
                        $(this).removeClass("error-border");
                    }
                });

                if (isValid) {
                    // var formData = new FormData(this);
                    // $.ajax({
                    //     url: "company_role.php",
                    //     type: "POST",
                    //     data: formData,
                    //     processData: false,
                    //     contentType: false,
                    //     dataType: "json",
                    //     success: function(response) {
                    //         if (response.success) {
                    //             toastr.success(response.message, "Success");

                    //             window.location.href = "company_role.php";
                    //         } else {
                    //             toastr.error(response.message, "Error");
                    //         }
                    //     },
                    //     error: function() {
                    //         toastr.error("An error occurred", "Error");
                    //     }
                    // });
                }
                else {
                    event.preventDefault();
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
           

           $(document).on("change","#company_id",function(){
                var company_id = $(this).val();

                if(company_id == '') {
                    $('#parent_id').html('<option value="0">Select Parent</option>');
                    return;
                }

                $.ajax({
                    url: "<?php echo $pageUrl ?>",
                    type: "POST",
                    data: {company_id: company_id,action: "get_role_by_company_id"},
                    dataType: "json",
                    success: function(response) {
                        $('#parent_id').html('<option value="0">Select Parent</option>');
                        if(response.length > 0) {
                            $.each(response, function(index, parent) {
                                $('#parent_id').append('<option value="'+parent.id+'">'+parent.name+'</option>');
                            });
                        } else {
                            toastr.error("No role found for this company", "Error");
                        }
                    }
                })
           })
        });
    </script>

</body>

</html>