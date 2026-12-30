<?php
include('root/config.php');
$page_nmadd = " Add Product Category";
$page_nmupdate = " Edit Product Category";
$page_nmview = " View Product Category";

$page_nm = "Product Category";
$pageUrl = "product_category_crud.php";
$imageUrl1 = "image/product_category/";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_PRODUCT_MASTER;
$sub_menu_id = PRODUCT_CATEGORY_SUB_MENU;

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

    $id = (int)$_REQUEST['id'];
    $mode = $_REQUEST['mode'];

    // FORM SUBMIT HANDLER
    if (isset($_POST['btn_submit'])) {

        $company_id = (int)$_POST['company_id'];
        $category_name = trim($_POST['product_category_name']);
        $status = "Active";

        $uploadDir = $imageUrl1;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $image_path = $ai_core->aiUpload($_FILES['cover_image'], $imageUrl1, 'image', $_POST['old_file_name']);

        // DUPLICATE CHECK
        $duplicateCheckQuery = "SELECT * FROM product_category WHERE category_name = '$category_name' AND company_id = '$company_id' AND is_deleted IS NULL";

        if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
            $duplicateCheckQuery .= " AND id != '$id'";
        }

        $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

        if (count($duplicateResult) > 0) {
            $duplicateError = "Product Category already exists!";
        } else {

            if ($_POST['id'] == '' && $_POST['mode'] == 'add') {
                $query = "INSERT INTO product_category SET 
                    company_id = '$company_id',
                    category_name = '$category_name',
                    image = '$image_path',
                    status = '$status',
                    created_by_id='" . $_SESSION['aid'] . "',
                    last_update = NOW()";
                $ai_db->aiQuery($query);
                $ai_core->aiGoPage($pageUrl . "?msg=1");
            }

            if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
                $editqry = "UPDATE product_category SET 
                    company_id = '$company_id',
                    category_name = '$category_name',
                    image = '$image_path',
                    status = '$status',
                    last_update = NOW()
                    WHERE id = $id";
                $ai_db->aiQuery($editqry);
                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }
        }
    }

    // STATUS TOGGLE HANDLER
    if ($id != '') {
        if ($mode == 'Active') {
            $ai_db->aiQuery("UPDATE product_category SET status = 'Active', last_update = NOW() WHERE id = $id");
            $ai_core->aiGoPage($pageUrl . "?msg=2");
        }
        if ($mode == 'Deactive') {
            $ai_db->aiQuery("UPDATE product_category SET status = 'Deactive', last_update = NOW() WHERE id = $id");
            $ai_core->aiGoPage($pageUrl . "?msg=2");
        }
        if ($mode == 'delete') {
            $ai_db->aiQuery("UPDATE product_category SET is_deleted = 'Yes', last_update = NOW() WHERE id = $id");
            $ai_core->aiGoPage($pageUrl . "?msg=3");
        }

        // GET ROW FOR EDIT / VIEW
        $qry = "SELECT * FROM product_category WHERE id = $id AND is_deleted = 'No'";
        $row_edit = $ai_db->aiGetQueryObj($qry);
    }
} else {
    $all_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'all_data_flag');
    $personal_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'personal_data_flag');

    if ($all_data == 1) {
        $qry = "SELECT * FROM product_category WHERE is_deleted = 'No' ORDER BY id DESC";
    } else if ($personal_data == 1) {
        $qry = "SELECT * FROM product_category WHERE is_deleted = 'No' AND created_by_id='" . $_SESSION['aid'] . "' ORDER BY id DESC";
    }
    $result = $ai_db->aiGetQueryObj($qry);
}

// HANDLE FORM REPULATION IF DUPLICATE
if (!empty($duplicateError)) {
    $form_row = (object)[
        'category_name' => $category_name,
        'company_id' => $company_id
    ];
} else {
    if ($id != '') {
        $qry1 = "SELECT * FROM product_category WHERE id = $id AND is_deleted IS NULL";
        $mc_row = $ai_db->aiGetQueryObj($qry1);
        $form_row = $mc_row[0];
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
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.css" />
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
                                            <a class="" href="#ProductMaster" data-bs-toggle="collapse" role="button"
                                                aria-expanded="false" aria-controls="ProductMaster">
                                                <span>Product Master</span>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active"><a href="product_category_crud.php"><?php echo $page_nm; ?></a></li>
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
                                        <div class="col-md-6">
                                            <div class="mb-4">
                                                <label class="label">Company</label>
                                                <span class="text-danger">*</span>
                                                <?php
                                                $companyQry = "SELECT * FROM company ORDER BY id ASC";
                                                $companyRows = $ai_db->aiGetQueryObj($companyQry);
                                                $singleCompany = (count($companyRows) === 1) ? $companyRows[0] : null;
                                                $selectedCompanyID = isset($row_edit[0]->company_id) ? $row_edit[0]->company_id : '';
                                                ?>
                                                <select class="form-select" id="company_id" name="company_id" data-parsley-required="true" required
                                                    <?php if ($_REQUEST['mode'] == "view" || $singleCompany) {
                                                        echo 'disabled';
                                                    } ?>>
                                                    <option value="">Select Company</option>
                                                    <?php foreach ($companyRows as $company) {
                                                        $selected = ($selectedCompanyID == $company->id || ($singleCompany && $singleCompany->id == $company->id)) ? 'selected' : '';
                                                    ?>
                                                        <option value="<?php echo $company->id; ?>" <?php echo $selected; ?>>
                                                            <?php echo $company->company_name; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                                <div class="invalid-feedback">Please select a company.</div>
                                            </div>
                                        </div>

                                        <!-- Category Name -->
                                        <div class="col-md-6">
                                            <label for="product_category_name" class="label">Product Category Name</label>
                                            <span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="product_category_name" name="product_category_name"
                                                value="<?php echo htmlspecialchars($row_edit[0]->category_name); ?>"
                                                placeholder="Enter Product Category Name"
                                                <?php if ($_REQUEST['mode'] == "view") { ?> disabled <?php } ?> required>

                                        </div>


                                        <!-- Image Upload -->
                                        <div class="col-md-6">
                                            <label for="cover_image" class="form-label">Select Image</label>

                                            <?php
                                            $mode = $_GET['mode'];
                                            $existingImage = !empty($row_edit[0]->image);
                                            $isRequired = ($mode == 'add' || ($mode == 'edit' && !$existingImage)) ? 'required data-parsley-required="true"' : '';
                                            ?>

                                            <input type="file" name="cover_image" id="cover_image" class="form-control" />

                                            <?php if ($existingImage) { ?>
                                                <img src="<?php echo $imageUrl1 . $row_edit[0]->image ?>" width="200" class="mt-2" />
                                            <?php } ?>

                                            <input type="hidden" name="old_file_name" id="old_file_name" value="<?php echo $row_edit[0]->image ?>" />

                                            <div class="invalid-feedback">Please select an image.</div>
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
                                        <h5 class="card-title mb-0"><?php echo $page_nm; ?></h5>

                                        <?php if (@$_REQUEST['mode'] != 'add') { ?>
                                            <div class="d-flex align-items-center">

                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                    <a id="delete_all" class="btn btn-danger m-1 d-none" title="Delete Selected">
                                                        <i class="mdi mdi-trash-can"></i>
                                                    </a>
                                                <?php } ?>

                                                <div class="mb-0 mx-1">
                                                    <input type="text" id="search-box" class="form-control" placeholder="Search...">
                                                </div>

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
                                                    <table id="example1"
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
                                                                <th>Product Category Name</th>
                                                                <th>Status</th>
                                                                <th>Last Update</th>
                                                                <th>Product Category Image</th>
                                                                <th>Company Name</th>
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

                                                                        <td><?php echo ($row->category_name); ?></td>
                                                                        <td>
                                                                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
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
                                                                            <?php } else {
                                                                                echo $row->status;
                                                                            } ?>
                                                                        </td>
                                                                        <td><?php echo formatDateTime($row->last_update); ?></td>
                                                                        <td>
                                                                            <?php if (empty($row->image)) { ?>
                                                                                <p>Image Not Found.</p>
                                                                            <?php } else { ?>
                                                                                <img src="<?php echo $imageUrl1 . $row->image; ?>" style="height:50px; width:150px;" />
                                                                            <?php  } ?>
                                                                        </td>
                                                                        <td><?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?></td>
                                                                        <td>
                                                                            <div class="dropdown d-inline-block">
                                                                                <button
                                                                                    class="btn btn-subtle-secondary btn-sm dropdown"
                                                                                    type="button" data-bs-toggle="dropdown"
                                                                                    aria-expanded="false"><i
                                                                                        class="ri-more-fill align-middle"></i></button>
                                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) { ?>
                                                                                        <li><a href="<?php echo $pageurl . '?mode=view&id=' . $row->id; ?>"
                                                                                                class="dropdown-item text-warning"><i
                                                                                                    class="ri-eye-fill align-bottom me-2 text-warning"></i>
                                                                                                View</a></li>
                                                                                    <?php } ?>
                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
                                                                                        <li><a href="<?php echo $pageurl . '?mode=edit&id=' . $row->id; ?>"
                                                                                                class=" dropdown-item text-info edit-item-btn"><i
                                                                                                    class="ri-pencil-fill align-bottom me-2 text-info"></i>
                                                                                                Edit</a></li>
                                                                                    <?php } ?>
                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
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
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>

    <script>
        $(document).ready(function() {
            var table = $('#example1').DataTable({
                "dom": '<"top"rt<"bottom"<"row"<"col-sm-6"l><"col-sm-6"p>><"clear">><"info-row"i>>'
            });

            // Search functionality for the search box
            $('#search-box').on('keyup', function() {
                table.search(this.value).draw();
            });
        });
    </script>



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
            const categoryNameInput = document.getElementById('product_category_name');

            form.addEventListener('submit', function(e) {
                if (categoryNameInput.value.trim() === '') {
                    e.preventDefault(); // Stop form submission
                    toastr.error('Please Enter the Product Category Name', 'Validation');
                    categoryNameInput.focus();
                }
            });
        });
    </script>

</body>

</html>