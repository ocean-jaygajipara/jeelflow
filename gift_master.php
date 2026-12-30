<?php
include('root/config.php');
$page_nmadd = " Add Gift";
$page_nmupdate = "Edit Gift";
$page_nmview = "View Gift";

$page_nm = "Gift Master";
$pageUrl = "gift_master.php";
$tableName = "gift_master";

// $main_menu_id = MAIN_MENU_SUB_MASTER;
// $sub_menu_id = GIFT_SUB_MENU;
if (!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == false && $_REQUEST['mode'] == 'add') {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == false && $_REQUEST['mode'] == 'edit') {
    $ai_core->aiGoPage("404.php");
}

if ($_GET['mode'] != '') {
    $id = (int) $_REQUEST['id'];

    if (isset($_POST['btn_submit'])) {
        $company_id = isset($_POST['company_id']) ? (int)$_POST['company_id'] : 0;
        $name = trim($_POST['name']);
        $mobile_number = trim($_POST['mobile_number']);
        $address = trim($_POST['address']);
        $adharcard_number = trim($_POST['adharcard_number']);
        $status = $_POST['status'];

        // Handle image upload
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
            $upload_dir = 'uploads/gift/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $image = time() . '_' . $_FILES['image']['name'];
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image);
        }

        // DUPLICATE CHECK
        $duplicateCheckQuery = "SELECT * FROM $tableName WHERE mobile_number = '$mobile_number'";
        if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
            $duplicateCheckQuery .= " AND id != '$id'";
        }
        $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

        if (count($duplicateResult) > 0) {
            $duplicateError = "Mobile number already exists";
        } else {
            // ADD
            if ($_POST['id'] == '' && $_POST['mode'] == 'add') {
                $query = "INSERT INTO $tableName SET                 
                company_id = '$company_id',
                name = '$name',
                mobile_number = '$mobile_number',
                address = '$address',
                adharcard_number = '$adharcard_number',
                image = '$image',
                status = '$status'";
                $ai_db->aiQuery($query);
                $ai_core->aiGoPage($pageUrl . "?msg=1");
            }

            // EDIT
            if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
                $editqry = "UPDATE $tableName SET                 
                company_id = '$company_id',
                name = '$name',
                mobile_number = '$mobile_number',
                address = '$address',
                adharcard_number = '$adharcard_number',
                status = '$status'";
                if ($image != '') {
                    $editqry .= ", image = '$image'";
                }
                $editqry .= " WHERE id = $id";
                $ai_db->aiQuery($editqry);
                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }
        }
    }

    // STATUS CHANGE
    if ($_GET['id'] != '' && ($_GET['mode'] == 'Active' || $_GET['mode'] == 'Deactive')) {
        $ai_db->aiQuery("UPDATE $tableName SET status = '{$_GET['mode']}' WHERE id = $id");
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }

    // DELETE
    if ($_GET['mode'] == 'delete' && $id != '') {
        $ai_db->aiQuery("UPDATE $tableName SET is_deleted = 'Yes' WHERE id = $id");
        $ai_core->aiGoPage($pageUrl . "?msg=3");
    }

    // FETCH FOR EDIT/VIEW
    if ($id != '') {
        $qry = "SELECT * FROM $tableName WHERE id = $id";
        $mc_row = $ai_db->aiGetQueryObj($qry);
    }
} else {
    $qry = "SELECT * FROM $tableName WHERE is_deleted != 'Yes'";

    $all_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'all_data_flag');
    $personal_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'personal_data_flag');

    if ($all_data == 1) {
        $qry .= "";
    } else if ($personal_data == 1) {
        $qry .= " AND created_by_id='" . $_SESSION['aid'] . "'";
    }

    $qry .= " ORDER BY id ASC";
    $result = $ai_db->aiGetQueryObj($qry);
}

// If there's an error (duplicate), repopulate with POST values
if (!empty($duplicateError)) {
    $mc_row[0] = (object)[
        'company_id' => $_POST['company_id'],
        'name' => $_POST['name'],
        'mobile_number' => $_POST['mobile_number'],
        'address' => $_POST['address'],
        'adharcard_number' => $_POST['adharcard_number']
    ];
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
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.css" />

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

                                        <!-- Company -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label class="label">Company</label>
                                                <span class="text-danger">*</span>
                                                <?php
                                                $qry_company = "SELECT * FROM company WHERE 1 ORDER BY id ASC";
                                                $company_rows = $ai_db->aiGetQueryObj($qry_company);
                                                $selectedCompanyID = isset($mc_row[0]->company_id) ? $mc_row[0]->company_id : '';
                                                ?>
                                                <select class="form-select select2" id="company_id" name="company_id" required
                                                    <?php if ($_REQUEST['mode'] == "view") {
                                                        echo 'disabled';
                                                    } ?>>
                                                    <option value="">Select Company</option>
                                                    <?php foreach ($company_rows as $c_row) {
                                                        $selected = ($selectedCompanyID == $c_row->id) ? 'selected' : '';
                                                    ?>
                                                        <option value="<?php echo $c_row->id; ?>" <?php echo $selected; ?>>
                                                            <?php echo $c_row->company_name; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                                <div class="invalid-feedback">Please select the Company</div>
                                            </div>
                                        </div>

                                        <!-- Name -->
                                        <div class="col-md-4">
                                            <label for="name" class="label">Name</label>
                                            <span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="name" name="name"
                                                value="<?php echo isset($mc_row[0]->name) ? $mc_row[0]->name : ''; ?>"
                                                placeholder="Enter Name"
                                                <?php if ($_REQUEST['mode'] == "view") {
                                                    echo 'disabled';
                                                } ?> required>
                                            <div class="invalid-feedback">Please enter the Name</div>
                                        </div>

                                        <!-- Mobile Number -->
                                        <div class="col-md-4">
                                            <label for="mobile_number" class="label">Mobile Number</label>
                                            <span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="mobile_number" name="mobile_number"
                                                value="<?php echo isset($mc_row[0]->mobile_number) ? $mc_row[0]->mobile_number : ''; ?>"
                                                placeholder="Enter Mobile Number"
                                                <?php if ($_REQUEST['mode'] == "view") {
                                                    echo 'disabled';
                                                } ?> required>
                                            <div class="invalid-feedback">Please enter the Mobile Number</div>
                                        </div>

                                        <!-- Address -->
                                        <div class="col-md-4">
                                            <label for="address" class="label">Address</label>
                                            <span class="text-danger">*</span>
                                            <textarea class="form-control" id="address" name="address" rows="3"
                                                placeholder="Enter Address" <?php if ($_REQUEST['mode'] == "view") {
                                                                                echo 'disabled';
                                                                            } ?>
                                                required><?php echo isset($mc_row[0]->address) ? $mc_row[0]->address : ''; ?></textarea>
                                            <div class="invalid-feedback">Please enter the Address</div>
                                        </div>

                                        <!-- Aadhar Card Number -->
                                        <div class="col-md-4">
                                            <label for="adharcard_number" class="label">Aadhar Card Number</label>
                                            <span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="adharcard_number" name="adharcard_number"
                                                value="<?php echo isset($mc_row[0]->adharcard_number) ? $mc_row[0]->adharcard_number : ''; ?>"
                                                placeholder="Enter Aadhar Card Number"
                                                <?php if ($_REQUEST['mode'] == "view") {
                                                    echo 'disabled';
                                                } ?> required>
                                            <div class="invalid-feedback">Please enter the Aadhar Card Number</div>
                                        </div>

                                        <!-- Image Upload -->
                                        <div class="col-md-4">
                                            <label for="image" class="label">Image</label>
                                            <?php if ($_REQUEST['mode'] != 'add') { ?><span class="text-danger">*</span><?php } ?>
                                            <input type="file" class="form-control" id="image" name="image" accept="image/*"
                                                <?php if ($_REQUEST['mode'] == "view") {
                                                    echo 'disabled';
                                                } ?>
                                                <?php if ($_REQUEST['mode'] == 'add') {
                                                    echo 'required';
                                                } ?>>
                                            <div class="invalid-feedback">Please select an Image</div>
                                            <?php if (isset($mc_row[0]->image) && !empty($mc_row[0]->image)) { ?>
                                                <img src="uploads/gift/<?php echo $mc_row[0]->image; ?>" class="mt-2" style="max-width: 100px;">
                                            <?php } ?>
                                        </div>

                                        <!-- Status -->
                                        <div class="col-md-4">
                                            <label for="status" class="label">Status</label>
                                            <span class="text-danger">*</span>
                                            <select class="form-select" id="" name="status" required
                                                <?php if ($_REQUEST['mode'] == "view") {
                                                    echo 'disabled';
                                                } ?>>
                                                <option value="">Select Status</option>
                                                <option value="Active" <?php echo (isset($mc_row[0]->status) && $mc_row[0]->status == 'Active') ? 'selected' : ''; ?>>Active</option>
                                                <option value="Deactive" <?php echo (isset($mc_row[0]->status) && $mc_row[0]->status == 'Deactive') ? 'selected' : ''; ?>>Deactive</option>
                                            </select>
                                            <div class="invalid-feedback">Please select the Status</div>
                                        </div>

                                        <!-- Submit Buttons -->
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
                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                    <a id="delete_all" class="btn btn-danger m-1 d-none">
                                                        <i class="mdi mdi-trash-can"></i>
                                                    </a>
                                                <?php } ?>

                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag')) { ?>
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
                                                    <table id="example1" class="table table-bordered nowrap table-striped align-middle dataTable no-footer dtr-inline" style="width: 100%;" aria-describedby="example_info">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col" style="width: 17.4px;" class="sorting sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending" aria-label=" : activate to sort column descending">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input fs-base" type="checkbox" id="select_all" value="">
                                                                    </div>
                                                                </th>
                                                                <th>Sr No.</th>
                                                                <th>Company</th>
                                                                <th>Name</th>
                                                                <th>Mobile Number</th>
                                                                <th>Aadhar Card Number</th>
                                                                <th>Image</th>
                                                                <th>Status</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <?php if (count($result) > 0): ?>
                                                            <tbody>
                                                                <?php
                                                                $counter = 1;
                                                                foreach ($result as $row) {
                                                                ?>
                                                                    <tr>
                                                                        <td><input class="form-check-input fs-base checkbox" type="checkbox" name="checked_id[]" id="checked_id" value="<?php echo $row->id; ?>"></td>
                                                                        <td><?php echo $counter++; ?></td>
                                                                        <td><?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?></td>
                                                                        <td><?php echo $row->name; ?></td>
                                                                        <td><?php echo $row->mobile_number; ?></td>
                                                                        <td><?php echo $row->adharcard_number; ?></td>
                                                                        <td>
                                                                            <?php if (!empty($row->image)): ?>
                                                                                <img src="uploads/gift/<?php echo $row->image; ?>" alt="Gift Image" style="max-width: 50px;">
                                                                            <?php endif; ?>
                                                                        </td>
                                                                        <td>
                                                                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')): ?>
                                                                                <?php if ($row->status == 'Active'): ?>
                                                                                    <a href="<?php echo $pageurl . "?mode=Deactive&id=" . $row->id; ?>" class="badge bg-danger-subtle text-danger text-uppercase" style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                                                                                        Deactive
                                                                                    </a>
                                                                                <?php else: ?>
                                                                                    <a href="<?php echo $pageurl . "?mode=Active&id=" . $row->id; ?>" class="badge bg-success-subtle text-success text-uppercase" style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                                                                                        Active
                                                                                    </a>
                                                                                <?php endif; ?>
                                                                            <?php else: echo $row->status;
                                                                            endif; ?>
                                                                        </td>
                                                                        <td>
                                                                            <div class="dropdown d-inline-block">
                                                                                <button class="btn btn-subtle-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                                                    <i class="ri-more-fill align-middle"></i>
                                                                                </button>
                                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')): ?>
                                                                                        <li><a href="<?php echo $pageurl . '?mode=view&id=' . $row->id; ?>" class="dropdown-item text-warning"><i class="ri-eye-fill align-bottom me-2 text-warning"></i> View</a></li>
                                                                                    <?php endif; ?>
                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')): ?>
                                                                                        <li><a href="<?php echo $pageurl . '?mode=edit&id=' . $row->id; ?>" class="dropdown-item text-info edit-item-btn"><i class="ri-pencil-fill align-bottom me-2 text-info"></i> Edit</a></li>
                                                                                    <?php endif; ?>
                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')): ?>
                                                                                        <li><a href="#" data-url="<?php echo $pageurl . '?mode=delete&id=' . $row->id; ?>" id="sa-warning" class="dropdown-item text-danger remove-item-btn">
                                                                                                <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i> Delete</a></li>
                                                                                    <?php endif; ?>
                                                                                </ul>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                <?php } ?>
                                                            </tbody>
                                                        <?php endif; ?>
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
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
    <script>
        $(document).ready(function() {
            $('#example1').DataTable({
                language: {
                    emptyTable: "<strong>Use filter to show data of State.</strong>"
                },
                dom: '<"top"<"clear">>rt<"bottom"<"row"<"col-sm-4"l><"col-sm-4"><"col-sm-4"p>><"clear">><"info-row"i>>'
            });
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

            const countrySelect = document.getElementById('country_id');
            const stateInput = document.getElementById('state_name');

            form.addEventListener('submit', function(e) {
                let isValid = true;



                // Validate Country (skip if disabled)
                if (!countrySelect.disabled && countrySelect.value.trim() === '') {
                    e.preventDefault();
                    toastr.error('Please select the Country Name', 'Validation');
                    countrySelect.focus();
                    isValid = false;
                    return;
                }

                // Validate State (skip if disabled)
                if (!stateInput.disabled && stateInput.value.trim() === '') {
                    e.preventDefault();
                    toastr.error('Please enter the State Name', 'Validation');
                    stateInput.focus();
                    isValid = false;
                    return;
                }

                // If all validations pass
                if (isValid) {
                    // Optionally, disable the submit button or show a loader
                    // Example:
                    // document.querySelector("button[name='btn_submit']").disabled = true;
                    // document.querySelector("button[name='btn_submit']").innerText = 'Submitting...';
                }
            });
        });
    </script>



</body>

</html>