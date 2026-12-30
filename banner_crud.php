<?php
include('root/config.php');
$page_nmadd = "Add Banner";
$page_nmupdate = "Edit Banner";
$page_nmview = "View Banner";

$page_nm = "Banner Master";
$pageUrl = "banner_crud.php";
$imageUrl1 = "image/banner/";


// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_MASTERS;
$sub_menu_id = BANNER_MST_SUB_MENU;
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

        $company_id = $_POST['company_id'];
        $country_id = $_POST['country_id'];
        $state_id = $_POST['state_id'];
        $city_id = $_POST['city_id'];
        $status = "Active";

        // Upload image (handle new upload or keep old)
        $image_path = $ai_core->aiUpload($_FILES['cover_image'], $imageUrl1, 'image', $_POST['old_file_name']);

        // DUPLICATE CHECK CONDITION (Image + Company)
        $duplicateCheckQuery = "SELECT * FROM banner WHERE image = '$image_path' AND company_id = '$company_id'";

        // If edit, exclude the current ID from duplicate check
        if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
            $duplicateCheckQuery .= " AND id != '$id'";
        }

        $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

        if (count($duplicateResult) > 0) {
            // Duplicate Found
            $duplicateError = "Image is already exist!";
        } else {
            // ADD RECORD
            if ($_POST['id'] == '' && $_POST['mode'] == 'add') {
                $query = "INSERT INTO banner SET 
                    company_id = '$company_id',
                    country_id = '$country_id',
                    state_id = '$state_id',
                    city_id = '$city_id',
                    image = '$image_path',
                    status = '$status'";

                $ai_db->aiQuery($query);

                $ai_core->aiGoPage($pageUrl . "?msg=1");
            }

            // UPDATE RECORD
            if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
                $editqry = "UPDATE banner SET 
                    company_id = '$company_id',
                    country_id = '$country_id',
                    state_id = '$state_id',
                    city_id = '$city_id',
                    image = '$image_path',
                    status = '$status'
                    WHERE id = $id";

                $ai_db->aiQuery($editqry);

                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }
        }
    }

    // STATUS CHANGE HANDLING
    if ($_GET['id'] != '' && $_GET['mode'] == 'Active') {
        $ai_db->aiQuery("UPDATE banner SET status = 'Active' WHERE id = $id");
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }

    if ($_GET['id'] != '' && $_GET['mode'] == 'Deactive') {
        $ai_db->aiQuery("UPDATE banner SET status = 'Deactive' WHERE id = $id");
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }

    // DELETE HANDLING
    if ($_GET['mode'] == 'delete' && $id != '') {

        // Optional: Delete image file from folder
        $deleteRow = $ai_db->aiGetQueryObj("SELECT * FROM banner WHERE id = $id");
        if (!empty($deleteRow[0]->image)) {
            @unlink($imageUrl1 . $deleteRow[0]->image);
        }

        $ai_db->aiQuery("DELETE FROM banner WHERE id = $id");
        $ai_core->aiGoPage($pageUrl . "?msg=3");
    }

    // GET ROW FOR EDIT OR VIEW
    if ($id != '') {
        $qry = "SELECT * FROM banner WHERE id = $id";
        $row_edit = $ai_db->aiGetQueryObj($qry);
    }
} else {
    // LOAD LISTING
    $qry = "SELECT * FROM banner WHERE is_deleted != 'Yes' ORDER BY id ASC";
    $result = $ai_db->aiGetQueryObj($qry);
}

// If duplicate error exists, populate form with previous POST values
if (!empty($duplicateError)) {
    $mc_row[0] = (object)[
        'company_id' => $company_id
    ];
}

// If successful submission or no errors
if ($id != '' && empty($duplicateError)) {
    $qry1 = "SELECT * FROM banner WHERE id = $id";
    $mc_row = $ai_db->aiGetQueryObj($qry1);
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
                                        <input type="hidden" name="mode" id="mode" value="<?php echo $_REQUEST['mode']; ?>" />
                                        <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>" />

                                        <!-- Select Type Of Company -->
                                        <div class="col-md-6">
                                            <div class="mb-4">
                                                <label class="form-label">Company</label>
                                                <span class="text-danger">*</span>
                                                <?php
                                                // Fetch companies
                                                $qrys = "SELECT * FROM company ORDER BY id ASC";
                                                $rows = $ai_db->aiGetQueryObj($qrys);

                                                // Check if only one company exists
                                                $singleCompany = (count($rows) === 1) ? $rows[0] : null;

                                                // Get selected company ID (if editing)
                                                $selectedCompanyID = isset($row_edit[0]->company_id) ? $row_edit[0]->company_id : '';
                                                ?>

                                                <select class="form-select" id="company_id" name="company_id"
                                                    data-parsley-required="true" required
                                                    <?php if ($_REQUEST['mode'] == "view" || $singleCompany) {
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

                                                <div class="invalid-feedback">Please Select The Company Name</div>
                                            </div>

                                        </div>

                                        <!-- Image Upload -->
                                        <div class="col-md-6">
                                            <label for="cover_image" class="form-label">Select Image <span class="text-danger">*</span></label>

                                            <?php
                                            $mode = $_GET['mode'];
                                            $existingImage = !empty($row_edit[0]->image);
                                            $isRequired = ($mode == 'add' || ($mode == 'edit' && !$existingImage)) ? 'required data-parsley-required="true"' : '';
                                            ?>

                                            <input type="file" name="cover_image" id="cover_image" class="form-control" <?php echo $isRequired; ?> />

                                            <?php if ($existingImage) { ?>
                                                <img src="<?php echo $imageUrl1 . $row_edit[0]->image ?>" width="200" class="mt-2" />
                                            <?php } ?>

                                            <input type="hidden" name="old_file_name" id="old_file_name" value="<?php echo $row_edit[0]->image ?>" />

                                            <div class="invalid-feedback">Please select an image.</div>
                                        </div>


                                        <!-- Country Name -->
                                        <!-- Country Name -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label class="label">Country</label>
                                                <span class="text-danger">*</span>
                                                <?php
                                                $qry_country = "SELECT * FROM country WHERE 1";

                                                $qry_country .= " ORDER BY id ASC";
                                                $country_rows = $ai_db->aiGetQueryObj($qry_country);

                                                $selectedCountryID = isset($mc_row[0]->country_id) ? $mc_row[0]->country_id : '';
                                                ?>

                                                <select class="form-select" id="country_id" name="country_id" data-parsley-required="true" required
                                                    <?php if ($_REQUEST['mode'] == "view") {
                                                        echo 'disabled';
                                                    } ?>>
                                                    <option value="">Select Country</option>
                                                    <?php foreach ($country_rows as $c_row) {
                                                        $selected = ($selectedCountryID == $c_row->id) ? 'selected' : '';
                                                    ?>
                                                        <option value="<?php echo $c_row->id; ?>" <?php echo $selected; ?>>
                                                            <?php echo $c_row->country_name; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>

                                                <div class="invalid-feedback">Please select the Country Name</div>
                                            </div>
                                        </div>

                                        <!-- State Name -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label class="label">State <span class="text-danger">*</span></label>

                                                <?php
                                                // Selected state (edit/view)
                                                $selectedStateID = isset($mc_row[0]->state_id) ? $mc_row[0]->state_id : '';

                                                // Build state query
                                                $qry_state = "SELECT * FROM state WHERE 1";

                                                if (!empty($selectedCountryID)) {
                                                    $qry_state .= " AND country_id = '$selectedCountryID'";
                                                }
                                                $qry_state .= " ORDER BY id ASC";

                                                // Get state records
                                                $state_rows = $ai_db->aiGetQueryObj($qry_state);

                                                // Disable dropdown if no country or view mode
                                                $is_disabled = (empty($selectedCountryID) || $_REQUEST['mode'] == "view") ? 'disabled' : '';
                                                ?>

                                                <select class="form-select" id="state_id" name="state_id" data-parsley-required="true" required <?php echo $is_disabled; ?>>
                                                    <option value="" disabled <?php echo empty($selectedStateID) ? 'selected' : ''; ?>>Select State</option>

                                                    <?php
                                                    if (!empty($state_rows)) {
                                                        foreach ($state_rows as $s_row) {
                                                            $selected = ($selectedStateID == $s_row->id) ? 'selected' : '';
                                                            echo '<option value="' . $s_row->id . '" ' . $selected . '>' . $s_row->state_name . '</option>';
                                                        }
                                                    }
                                                    ?>
                                                </select>

                                                <div class="invalid-feedback">Please select the State Name</div>
                                            </div>
                                        </div>


                                        <!-- City Name -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label class="label">City</label>
                                                <span class="text-danger">*</span>

                                                <?php
                                                $selectedCityID = isset($mc_row[0]->city_id) ? $mc_row[0]->city_id : '';

                                                $qry_city = "SELECT * FROM city WHERE 1";

                                                if (!empty($selectedCountryID)) {
                                                    $qry_city .= " AND country_id = '$selectedCountryID'";
                                                }
                                                if (!empty($selectedStateID)) {
                                                    $qry_city .= " AND state_id = '$selectedStateID'";
                                                }
                                                $qry_city .= " ORDER BY id ASC";

                                                $city_rows = $ai_db->aiGetQueryObj($qry_city);
                                                ?>

                                                <select class="form-select" id="city_id" name="city_id" data-parsley-required="true" required
                                                    <?php if ($_REQUEST['mode'] == "view") {
                                                        echo 'disabled';
                                                    } ?>>
                                                    <option value="">Select City</option>
                                                    <?php foreach ($city_rows as $city_row) {
                                                        $selected = ($selectedCityID == $city_row->id) ? 'selected' : '';
                                                    ?>
                                                        <option value="<?php echo $city_row->id; ?>" <?php echo $selected; ?>>
                                                            <?php echo $city_row->city_name; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>

                                                <div class="invalid-feedback">Please select the City Name</div>
                                            </div>
                                        </div>



                                        <!-- Buttons -->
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
                                                                <th scope="col" style="width: 17.4px;" class="sorting sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending" aria-label="
                                                                 : activate to sort column descending">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input fs-base" type="checkbox" id="select_all" value="">
                                                                    </div>
                                                                </th>
                                                                <th>Sr No.</th>
                                                                <th>Company Name</th>
                                                                <th>Image</th>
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
                                                                        <td><input class="form-check-input fs-base checkbox" type="checkbox" name="checked_id[]" id="checked_id" value="<?php echo $row->id; ?>"></td>
                                                                        <td><?php echo $counter++; ?></td>
                                                                        <td><?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?>
                                                                        </td>

                                                                        <td><img src="<?php echo $imageUrl1 . $row->image; ?>"
                                                                                style="width:150px;" /></td>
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
                                                                        </td>
                                                                        <td>
                                                                            <div class="dropdown d-inline-block">
                                                                                <button
                                                                                    class="btn btn-subtle-secondary btn-sm dropdown"
                                                                                    type="button" data-bs-toggle="dropdown"
                                                                                    aria-expanded="false"><i
                                                                                        class="ri-more-fill align-middle"></i></button>
                                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                                    <?php if($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) { ?>
                                                                                        <li><a href="<?php echo $pageurl . '?mode=view&id=' . $row->id; ?>"
                                                                                                class="dropdown-item text-warning"><i
                                                                                                    class="ri-eye-fill align-bottom me-2 text-warning"></i>
                                                                                                View</a></li>
                                                                                    <?php } ?>

                                                                                    <?php if($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
                                                                                        <li><a href="<?php echo $pageurl . '?mode=edit&id=' . $row->id; ?>"
                                                                                                class=" dropdown-item text-info edit-item-btn"><i
                                                                                                    class="ri-pencil-fill align-bottom me-2 text-info"></i>
                                                                                                Edit</a></li>
                                                                                    <?php } ?>

                                                                                    <?php if($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                                                        <li><a href="#"
                                                                                                data-url="<?php echo $pageurl . '?mode=delete&id=' . $row->id; ?>"
                                                                                                id="sa-warning"
                                                                                                class="dropdown-item text-danger remove-item-btn">
                                                                                                <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i> Delete
                                                                                            </a></li>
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
            const coverImageInput = document.getElementById('cover_image');
            const oldFileNameInput = document.getElementById('old_file_name');

            form.addEventListener('submit', function(e) {
                let error = false;

                // Company validation
                if (companySelect && companySelect.value === '') {
                    error = true;
                    toastr.error('Please select a Company', 'Validation');
                    companySelect.focus();
                }

                // Cover Image validation
                const isEditMode = document.getElementById('mode').value === 'edit';
                const existingImage = oldFileNameInput.value.trim() !== '';

                if (!coverImageInput.value && (!isEditMode || (isEditMode && !existingImage))) {
                    error = true;
                    toastr.error('Please select an Image', 'Validation');
                    coverImageInput.focus();
                }

                // Stop form submission if there's an error
                if (error) {
                    e.preventDefault();
                }
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {

            // Initially disable state and city if no selection
            if ($('#country_id').val() == '') {
                $('#state_id').prop('disabled', true);
                $('#city_id').prop('disabled', true);
            }

            // On change of country dropdown
            $('#country_id').change(function() {
                var country_id = $(this).val();
                var company_id = $('#company_id').val();

                // Reset state and city dropdowns
                $('#state_id').html('<option value="">Select State</option>').prop('disabled', true);
                $('#city_id').html('<option value="">Select City</option>').prop('disabled', true);

                if (country_id != '') {
                    $.ajax({
                        url: 'fetch_state.php',
                        type: 'POST',
                        data: {
                            country_id: country_id,
                            company_id: company_id
                        },
                        success: function(response) {
                            $('#state_id').html(response);
                            $('#state_id').prop('disabled', false); // Enable state dropdown after loading
                        }
                    });
                }
            });

            // On change of state dropdown
            $('#state_id').change(function() {
                var state_id = $(this).val();
                var country_id = $('#country_id').val();
                var company_id = $('#company_id').val();

                // Reset city dropdown
                $('#city_id').html('<option value="">Select City</option>').prop('disabled', true);

                if (state_id != '') {
                    $.ajax({
                        url: 'fetch_city.php',
                        type: 'POST',
                        data: {
                            state_id: state_id,
                            country_id: country_id,
                            company_id: company_id
                        },
                        success: function(response) {
                            $('#city_id').html(response);
                            $('#city_id').prop('disabled', false); // Enable city dropdown after loading
                        }
                    });
                }
            });

        });
    </script>





</body>

</html>