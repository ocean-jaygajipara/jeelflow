<?php
include('root/config.php');
$page_nm = "Plan Master";
$pageUrl = "plan_master_manage.php";
$imageUrl1 = "image/plan_master/";

$editPaageUrl = "plan_master_edit.php";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == 'delete') {
    $id = $_REQUEST['id'];
    $delete_query = "UPDATE plan_master SET is_deleted = 'Yes' WHERE id = $id";
    $ai_db->aiQuery($delete_query);

    $_SESSION['message'] = "Plan deleted successfully!";
    $_SESSION['message_type'] = "success"; // Types: success, error, info, warning
    header("Location: $pageUrl");
    exit();
}

$get_plan_query = "SELECT * FROM plan_master WHERE is_deleted = '".IS_DELETED_NO."' ORDER BY id ASC";
$plans = $ai_db->aiGetQueryObj($get_plan_query);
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
                                <div class="card-header">
                                    <h5 class="card-title mb-0"><?php echo $page_nm; ?> </h5>
                                        <div class="d-flex justify-content-end ">
                                            <div class="btn-group">
                                                <a id="delete_all" class="btn btn-danger m-1 d-none">
                                                    <i class="mdi mdi-trash-can"></i>
                                                </a>
                                            </div>
                                            <div class="btn-group">
                                                <a href="plan_master_add.php" class="btn btn-success m-1"
                                                    title="Add New">
                                                    <i class="mdi mdi-account-plus"></i> Add New
                                                </a>
                                            </div>
                                        </div>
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
                                                                <th>Sr No.</th>
                                                                <th>Plan Name</th>
                                                                <th>Encrypted Key (Panel)</th>
                                                                <th>Encrypted Key (App)</th>
                                                                <th>App Main URL</th>
                                                                <th>App Tracking URL</th>
                                                                <th>Max Customer Count</th>
                                                                <th>Max Team User Count</th>
                                                                <th>Status</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($plans as $row) : ?>
                                                                <tr>
                                                                   
                                                                    <td><?= $row->id ?></td>
                                                                    <td><?= $row->name ?></td>
                                                                    <td><?= $row->panel_licence_key ?></td>
                                                                    <td><?= $row->app_licence_key ?></td>
                                                                    <td><?= $row->app_main_url ?></td>
                                                                    <td><?= $row->app_tracking_url ?></td>
                                                                    <td><?= $row->max_customer_count ?></td>
                                                                    <td><?= $row->max_team_user_count ?></td>
                                                                    <td>
                                                                        <?php if ($row->status == STATUS_ACTIVE) { ?>
                                                                            <span class="badge bg-success-subtle text-success text-uppercase"><?= $row->status ?></span>
                                                                        <?php } else { ?>
                                                                            <span class="badge bg-danger-subtle text-danger text-uppercase"><?= $row->status ?></span>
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
                                                                                    
                                                                                    <li><a href="<?php echo $editPaageUrl . '?id=' . $row->id; ?>"
                                                                                            class=" dropdown-item text-info edit-item-btn"><i
                                                                                                class="ri-pencil-fill align-bottom me-2 text-info"></i>
                                                                                            Edit</a></li>
                                                                                    <li><a href="#"
                                                                                            data-url="<?php echo $pageUrl . '?mode=delete&id=' . $row->id; ?>"
                                                                                            id="sa-warning"
                                                                                            class="dropdown-item text-danger remove-item-btn">
                                                                                            <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i> Delete
                                                                                        </a></li>
                                                                                </ul>
                                                                            </div>
                                                                    </td>
                                                                </tr>
                                                            <?php endforeach; ?>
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


</body>

</html>