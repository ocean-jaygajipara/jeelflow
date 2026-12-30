<?php
include('root/config.php');
$page_nmadd = " Manage Application Version";
$page_nmupdate = "Edit City";
$page_nmview = "View City";

$page_nm = "Application Version";
$pageUrl = "applicationversion.php";
$tableName = "settings";

$setting_key = "app-version";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_SUB_MASTER;
$sub_menu_id = CITY_SUB_MENU;
if (!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == false && $_REQUEST['mode'] == 'add') {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == false && $_REQUEST['mode'] == 'edit') {
    $ai_core->aiGoPage("404.php");
}

$id = (int) $_REQUEST['id'];


if (isset($_POST['btn_submit'])) {
    // Debugging: Print request data
    // print_r($_REQUEST); exit;
    // Retrieving form data
    $app_version = $_POST['app_version'];
    $update_message = trim($_POST['update_message']);
    $status = "Active";
    $id = $_POST['id'];
    $mode = $_POST['mode'];

    $app_version_value = [];
    $app_version_value['app_version'] = $app_version;
    $app_version_value['update_message'] = $update_message;


    // Handle file upload
    $targetPath = '';
    if (isset($_FILES['app_file']) && $_FILES['app_file']['error'] == 0) {
        $uploadDir = 'apk/'; // Ensure this folder exists and is writable
        $app_file = basename($_FILES['app_file']['name']);
        $targetPath = $uploadDir . $app_file;

        if (move_uploaded_file($_FILES['app_file']['tmp_name'], $targetPath)) {
            // File uploaded successfully
        } else {
            die("File upload failed.");
        }
    }

    $app_version_value['app_file'] = $targetPath;

    if ($mode == 'edit' && $id != '') {
        // Update record
        $editqry = "UPDATE $tableName SET
        `values` = '" . json_encode($app_version_value) . "'
        WHERE id = $id";

        $ai_db->aiQuery($editqry);
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    } else {
        // Insert new record
        $query = "INSERT INTO $tableName SET 
                        `key` = '" . $setting_key . "',
                        `values` = '" . json_encode($app_version_value) . "'";
        $ai_db->aiQuery($query);
        $ai_core->aiGoPage($pageUrl . "?msg=1");
    }
}


// DELETE
if ($_GET['mode'] == 'delete' && $id != '') {
    $ai_db->aiQuery("DELETE FROM $tableName WHERE id = $id");
    $ai_core->aiGoPage($pageUrl . "?msg=3");
}

if ($id != '' && empty($duplicateError)) {
    // Only load from DB when there’s NO error in submission
    $qry1 = "SELECT * FROM $tableName WHERE id = $id";
    $mc_row = $ai_db->aiGetQueryObj($qry1);
}

// If there's an error (duplicate), repopulate with POST values
if (!empty($duplicateError)) {
    $mc_row[0] = (object)[
        'update_message' => $update_message,
        'app_file' => $app_file,
        'app_version' => $app_version,
    ];
}


$previewDataQuery = "SELECT * FROM $tableName WHERE `key` = '" . $setting_key . "' LIMIT 1 ";
$previewResult = $ai_db->aiGetQueryObj($previewDataQuery);
$settingAppVersion = [];
if (count($previewResult) > 0 && isset($previewResult['0'])) {
    $previewResult = $previewResult[0];
    if (isset($previewResult->values)) {
        $settingAppVersion = json_decode($previewResult->values);

        if (file_exists(__DIR__ . '/' . $settingAppVersion?->app_file)) {
            $settingAppVersion->app_file_url =  SITE_URL . $settingAppVersion?->app_file;
        }
    }
}
// print_r($previewResult);
// print_r($settingAppVersion);
// exit;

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
    <style>
        .loader-overlay {
            display: none;
            /* Hidden by default */
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(255, 255, 255, 0.8);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }

        .loader-img {
            width: 100px;
            height: 100px;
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
                    <div id="fullPageLoader" class="loader-overlay">
                        <img src="image/company_logo/1742210501_icon.png" alt="Loading..." class="loader-img" height="50px">
                    </div>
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
                                                <span>Admin</span>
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

                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title mb-0">Manage <?php echo $page_nm; ?> </h4>
                            </div><!-- end card header -->
                            <div class="card-body">
                                <form id="validationForm" onsubmit="showLoader()" class="row g-3 needs-validation" novalidate method="POST" enctype="multipart/form-data">
                                    <!-- Hidden Fields for mode and ID -->
                                    <input type="hidden" name="mode" id="mode" value="<?php echo (isset($previewResult) && isset($previewResult?->id)) ? 'edit' : 'add'; ?>" />
                                    <input type="hidden" name="id" id="id" value="<?php echo (isset($previewResult) && isset($previewResult?->id)) ? $previewResult?->id : ''; ?>" />

                                    <!-- Application Version -->
                                    <div class="col-md-4">
                                        <label for="app_version" class="form-label">Application Version</label>
                                        <span class="text-danger">*</span>
                                        <input type="text" class="form-control" id="app_version" name="app_version"
                                            pattern="^\d+(\.\d+){0,2}$"
                                            title="Only numbers and up to two dots allowed (e.g., 1.0.3)"
                                            value="<?php echo (isset($settingAppVersion) && isset($settingAppVersion?->app_version)) ? $settingAppVersion?->app_version : '' ?>"
                                            placeholder="e.g., 1.0.3" required>
                                        <div class="invalid-feedback">Please enter a valid application version (e.g., 1.0.3)</div>
                                    </div>

                                    <!-- Application APK File -->
                                    <div class="col-md-4">
                                        <label for="app_file" class="form-label">Application APK File</label>
                                        <?php if ($_REQUEST['mode'] != "view") { ?>
                                            <div class="input-group">
                                                <input type="file" class="form-control" id="app_file" name="app_file" accept=".apk" required>
                                                <?php if (isset($settingAppVersion) && isset($settingAppVersion?->app_file_url)) { ?>
                                                    <a href="<?php echo $settingAppVersion?->app_file_url; ?>" download="application.apk" class="btn btn-outline-primary">Download</a>
                                                <?php } ?>
                                            </div>
                                        <?php } else { ?>
                                            <input type="text" class="form-control" value="<?php echo isset($mc_row[0]->apk_file_name) ? $mc_row[0]->apk_file_name : 'N/A'; ?>" disabled>
                                            <?php if (isset($settingAppVersion) && isset($settingAppVersion?->app_file_url)) { ?>
                                                <a href="<?php echo $settingAppVersion?->app_file_url; ?>" download="application.apk" class="btn btn-outline-primary mt-2">Download</a>
                                            <?php } ?>
                                        <?php } ?>
                                    </div>


                                    <!-- Application Update Message -->
                                    <div class="col-md-4">
                                        <label for="update_message" class="form-label">Application Update Message</label>
                                        <textarea class="form-control" id="update_message" name="update_message" rows="3" placeholder="Enter update message"
                                            required><?php echo (isset($settingAppVersion) && isset($settingAppVersion?->update_message)) ? $settingAppVersion?->update_message : '' ?></textarea>
                                        <div class="invalid-feedback">Please enter a valid update message.</div>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="col-12">
                                        <button class="btn btn-primary" type="submit" name="btn_submit" id="submitBtn">Submit</button>
                                    </div>

                            </div>
                        </div>
                    </div>


                    <!-- container-fluid -->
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
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>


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
        document.getElementById("validationForm").addEventListener("submit", function(event) {
            const versionInput = document.getElementById("app_version");
            const versionValue = versionInput.value.trim();
            const versionPattern = /^\d+(\.\d+){0,2}$/;

            if (!versionPattern.test(versionValue)) {
                versionInput.classList.add("is-invalid");
                versionInput.focus();
                event.preventDefault(); // Stop form submission
            } else {
                versionInput.classList.remove("is-invalid");
            }
        });
    </script>
    <script>
        // Show the loader if the form is valid
        function showLoader() {
            // Ensure form validation is done
            const form = document.getElementById('validationForm');

            if (form.checkValidity()) {
                // Show loader when the form is validated
                document.getElementById('fullPageLoader').style.display = 'flex';
            } else {
                // Prevent submission if validation fails
                form.classList.add('was-validated');
            }
        }

        // Optionally: validate form on submit to show feedback
        document.getElementById('validationForm').addEventListener('submit', function(e) {
            if (!this.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            this.classList.add('was-validated');
        });
    </script>
</body>

</html>