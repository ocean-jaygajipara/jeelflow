<?php
include('root/config.php');
$page_nmadd = " Add Product";
$page_nmupdate = " Edit Product";
$page_nmview = " View Product";

$page_nm = "Product";
$pageUrl = "product_crud.php";
// $tableName = "product_variant";
$imageUrl1 = "assets/images/products/";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_PRODUCT_MASTER;
$sub_menu_id = PRODUCT_SUB_MENU;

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

    if (isset($_POST['btn_submit_top']) || isset($_POST['btn_submit_bottom'])) {
        $company_id        = $_POST['company_id'];
        $category_id       = $_POST['category_id'];
        $sub_category_id   = $_POST['sub_category_id'];
        $name              = $_POST['product_name'];
        $gst            = $_POST['gst'];
        $unit_id           = $_POST['unit_id'];
        $display_unit_id   = $_POST['display_unit_id'];
        $hsn_code          = $_POST['hsn_code'];
        $description       = $_POST['description'];
        $status            = "Active";

        $uploadDir = $imageUrl1;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Image Upload (Assuming you have this function already)
        $image_path = $ai_core->aiUpload($_FILES['cover_image'], $imageUrl1, 'image', $_POST['old_file_name']);

        // Check Duplicate
        $duplicateCheckQuery = "SELECT * FROM product WHERE 
            product_name = '$name' AND 
            company_id = '$company_id' AND 
            category_id = '$category_id' AND 
            subcategory_id = '$sub_category_id'";

        if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
            $duplicateCheckQuery .= " AND id != '$id'";
        }

        $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

        if (count($duplicateResult) > 0) {
            $duplicateError = "Product already exists!";
        } else {
            // EDIT PRODUCT RECORD
            if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
                $update_product = "UPDATE product SET 
                    company_id = '$company_id',
                    category_id = '$category_id',
                    subcategory_id = '$sub_category_id',
                    product_name = '$name',
                    gst = '$gst',
                    order_unit = '$unit_id',
                    display_unit = '$display_unit_id',
                    hsn = '$hsn_code',
                    description = '$description',
                    image = '$image_path',
                    status = '$status'
                    WHERE id = '$id'";
                $ai_db->aiQuery($update_product);

                // Delete existing pricing data
                // $ai_db->aiQuery("DELETE FROM product_pricing WHERE product_id = '$id'");

                if (!empty($_POST['variantName'])) {
                    $count = count($_POST['variantName']);
                    for ($i = 0; $i < $count; $i++) {
                        $new_product_pricing_id   = $_POST['new_product_pricing_id'][$i];
                        $product_code   = $_POST['product_code'][$i];
                        $product_weight = $_POST['product_weight'][$i];
                        $price          = $_POST['price'][$i];
                        $qty            = $_POST['qty'][$i];
                        $bag_qty        = $_POST['bag_qty'][$i];
                        $box_qty        = $_POST['box_qty'][$i];
                        $kg_qty         = $_POST['kg_qty'][$i];
                        $min_stock      = $_POST['min_stock'][$i];
                        $max_stock      = $_POST['max_stock'][$i];
                        $including_gst  = (isset($_POST['including_gst'][$i])) ? 1 : 0;
                        $variant_name   = $_POST['variantName'][$i];
                        $variant_id     = $_POST['variant_id'][$i];

                        if (empty($new_product_pricing_id)) {

                            $insert_pricing = "INSERT INTO product_pricing SET
                            product_id     = '$id',
                            variant_id     = '$variant_id',
                            product_code   = '$product_code',
                            product_weight = '$product_weight',
                            price          = '$price',
                            bag_qty_inner        = '$bag_qty',
                            box_qty_outer        = '$box_qty',
                            min_stock      = '$min_stock',
                            max_stock      = '$max_stock',
                            including_gst  = '$including_gst'";
                            $ai_db->aiQuery($insert_pricing);
                        } else {
                            $update_pricing = "UPDATE product_pricing SET
                            product_id     = '$id',
                            variant_id     = '$variant_id',
                            product_code   = '$product_code',
                            product_weight = '$product_weight',
                            price          = '$price',
                            bag_qty_inner        = '$bag_qty',
                            box_qty_outer        = '$box_qty',
                            min_stock      = '$min_stock',
                            max_stock      = '$max_stock',
                            including_gst  = '$including_gst' WHERE id='$new_product_pricing_id'";
                            $ai_db->aiQuery($update_pricing);
                        }
                    }
                }
                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }
        }
    }

    // STATUS HANDLING
    if ($_GET['id'] != '' && $_GET['mode'] == 'Active') {
        $ai_db->aiQuery("UPDATE product SET status = 'Active' WHERE id = $id");
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }

    if ($_GET['id'] != '' && $_GET['mode'] == 'Deactive') {
        $ai_db->aiQuery("UPDATE product SET status = 'Deactive' WHERE id = $id");
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }

    // DELETE HANDLING
    if ($_GET['mode'] == 'delete' && $id != '') {
        $ai_db->aiQuery("UPDATE product SET is_deleted = 'Yes' WHERE id = $id");
        $ai_db->aiQuery("UPDATE product_pricing SET is_deleted = 'Yes' WHERE product_id = $id");
        $ai_core->aiGoPage($pageUrl . "?msg=3");
    }

    // GET DATA FOR EDIT OR VIEW
    if ($id != '') {
        $qry = "SELECT * FROM product WHERE id = $id";
        $row_edit = $ai_db->aiGetQueryObj($qry);

        $sqlPricing = "SELECT pv.variant_name, pp.* from product_pricing pp LEFT JOIN product_variant pv ON pv.id = pp.variant_id where pp.product_id = $id and pp.is_deleted = 'No'";
        $rowPricing = $ai_db->aiGetQueryObj($sqlPricing);
    }
} else {
    // LOAD LISTING
    $isFilterApplied = !empty($_REQUEST['filter'])
        || !empty($_POST['company_id'])
        || !empty($_POST['category_id'])
        || !empty($_POST['subcategory_id']);

    $company_id = $_POST["company_id"] ?? '';
    $category_id = $_POST["category_id"] ?? '';
    $subcategory_id = $_POST["subcategory_id"] ?? '';

    $qry = "SELECT * FROM product WHERE is_deleted = 'No'";

    if (!empty($company_id)) {
        $qry .= " AND company_id = " . intval($company_id);
    }

    if (!empty($category_id)) {
        $qry .= " AND category_id = " . intval($category_id);
    }

    if (!empty($subcategory_id)) {
        $qry .= " AND subcategory_id = " . intval($subcategory_id);
    }

    $all_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'all_data_flag');
    $personal_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'personal_data_flag');

    if ($all_data == 1) {
        $qry .= "";
    } else if ($personal_data == 1) {
        $qry .= " AND created_by_id='" . $_SESSION['aid'] . "'";
    }

    $qry .= " ORDER BY id DESC";
    $result = $ai_db->aiGetQueryObj($qry);
}

// HANDLE DUPLICATE ERROR - Populate Old Values
if (!empty($duplicateError)) {
    $mc_row[0] = (object)[
        'company_id'      => $company_id,
        'category_id'     => $category_id,
        'sub_category_id' => $sub_category_id,
        'product_name'    => $name,
        'gst'             => $gst_id,
        'order_unit'      => $unit_id,
        'display_unit'    => $display_unit_id,
        'hsn'             => $hsn_code,
        'description'     => $description,
        'image'           => $image_path,
    ];
}

// RELOAD DATA AFTER SUBMISSION
if ($id != '' && empty($duplicateError)) {
    $qry1 = "SELECT * FROM product WHERE id = $id";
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

    <script src="https://cdn.ckeditor.com/ckeditor5/44.3.0/classic/ckeditor.js"></script>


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
                                                <span>Product Master</span>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active"><a href="product_crud.php"><?php echo $page_nm; ?></a></li>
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
                                    <h4 class="card-title mb-0"><?php echo ucfirst($_REQUEST['mode']); ?> <?php echo $page_nm; ?> </h4>
                                </div><!-- end card header -->
                                <div class="card-body">
                                    <form id="validationForm" class="needs-validation" novalidate method="POST" enctype="multipart/form-data">
                                        <input type="hidden" name="mode" id="mode" value="<?php echo $_REQUEST['mode']; ?>" />
                                        <input type="hidden" name="id" id="id" value="<?= $id ?>" />

                                        <!-- TOP BUTTONS -->
                                        <div class="col-12 text-end mb-3">
                                            <?php if ($_REQUEST['mode'] != 'view') { ?>
                                                <button class="btn btn-success" type="submit" name="btn_submit_top">Save & Next</button>
                                                <a href="<?php echo $pageUrl; ?>" class="btn btn-danger">Back</a>
                                            <?php } else { ?>
                                                <a href="<?php echo $pageUrl; ?>" class="btn btn-danger">Back</a>
                                            <?php } ?>
                                        </div>

                                        <!-- Product General Information -->
                                        <div class="card mb-4">

                                            <div class="card-header bg-light d-flex align-items-center" style="background-color: #f8f9fa; padding: 10px 15px; border-bottom: 1px solid #ddd;">
                                                <h6 class="mb-0" style="margin: 0; font-size: 16px;">Product General Information<span style="color: red;">*</span></h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row g-3">
                                                    <!-- Company Name -->
                                                    <div class="col-md-4">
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

                                                            <select class="form-select" id="company_id" name="company_id" data-parsley-required="true" required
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

                                                            <div class="invalid-feedback">Please select the Company Name</div>
                                                        </div>
                                                    </div>

                                                    <!-- Product Category Dropdown -->
                                                    <div class="col-md-4">
                                                        <div class="mb-4">
                                                            <label class="form-label">Product Category</label>
                                                            <span class="text-danger">*</span>
                                                            <?php
                                                            $categoryQry = "SELECT * FROM product_category WHERE is_deleted = 'No' ORDER BY category_name ASC";
                                                            $categoryRows = $ai_db->aiGetQueryObj($categoryQry);
                                                            $selectedCategoryID = isset($row_edit[0]->category_id) ? $row_edit[0]->category_id : '';
                                                            ?>
                                                            <select class="form-select" id="category_id" name="category_id" data-parsley-required="true" required
                                                                <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                                                <option value="">Select Product Category</option>
                                                                <?php foreach ($categoryRows as $category) {
                                                                    $selected = ($selectedCategoryID == $category->id) ? 'selected' : '';
                                                                ?>
                                                                    <option value="<?php echo $category->id; ?>" <?php echo $selected; ?>>
                                                                        <?php echo $category->category_name; ?>
                                                                    </option>
                                                                <?php } ?>
                                                            </select>
                                                            <div class="invalid-feedback">Please select a product category.</div>
                                                        </div>
                                                    </div>

                                                    <!-- Sub Category -->
                                                    <div class="col-md-4">
                                                        <div class="mb-4">
                                                            <label class="form-label">Sub Category</label>
                                                            <span class="text-danger">*</span>
                                                            <select name="sub_category_id" id="sub_category_id" class="form-select" data-parsley-required="true" required
                                                                <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                                                <option value="">Select Sub Category</option>
                                                                <?php
                                                                // If you want to preload subcategories when editing/viewing
                                                                if (!empty($selectedCategoryID)) {
                                                                    $qry_subcat = "SELECT * FROM product_subcategory WHERE category_id = '" . $row_edit[0]->category_id . "' ORDER BY subcategory_name ASC";
                                                                    $subcat_rows = $ai_db->aiGetQueryObj($qry_subcat);
                                                                    $selectedSubCategoryID = isset($row_edit[0]->subcategory_id) ? $row_edit[0]->subcategory_id : '';
                                                                    foreach ($subcat_rows as $subcat) {
                                                                        $selected = ($selectedSubCategoryID == $subcat->id) ? 'selected' : '';
                                                                ?>
                                                                        <option value="<?php echo $subcat->id; ?>" <?php echo $selected; ?>>
                                                                            <?php echo $subcat->subcategory_name; ?>
                                                                        </option>
                                                                <?php
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                            <div class="invalid-feedback">Please select sub category.</div>
                                                        </div>
                                                    </div>

                                                    <!-- Name -->
                                                    <div class="col-md-4">
                                                        <label class="form-label">Product Name <span class="text-danger">*</span></label>
                                                        <input <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?> value="<?php echo isset($row_edit[0]->product_name) ? $row_edit[0]->product_name : ''; ?>" type="text" name="product_name" id="product_name" class="form-control" placeholder="Enter Product Name" required>
                                                        <div class="invalid-feedback">Please enter product name</div>
                                                    </div>

                                                    <!-- GST -->
                                                    <div class="col-md-4">
                                                        <label class="form-label">GST <span class="text-danger">*</span></label>
                                                        <?php
                                                        $selected = isset($row_edit[0]->gst) ? $row_edit[0]->gst : '';
                                                        $sqlTax = "select * from product_tax where status='Active' AND is_deleted = '0'";
                                                        $resultTax = $ai_db->aiGetQueryObj($sqlTax);
                                                        ?>
                                                        <select <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?> name="gst" id="gst" class="form-select" required>
                                                            <option value="" <?php if (isset($row_edit[0]->gst) && $row_edit[0]->gst == '') echo 'selected'; ?>>Select GST</option>
                                                            <?php foreach ($resultTax as $rowTax) { ?>
                                                                <option value="<?php echo $rowTax->id; ?>" <?php if (isset($row_edit[0]->gst) && $row_edit[0]->gst == $rowTax->id) echo 'selected'; ?>>
                                                                    <?php echo $rowTax->tax_name; ?>
                                                                </option>
                                                            <?php } ?>
                                                        </select>
                                                        <div class="invalid-feedback">Please select GST</div>
                                                    </div>

                                                    <!-- Unit -->
                                                    <div class="col-md-4">
                                                        <label class="form-label">Unit <span class="text-danger">*</span></label>
                                                        <select <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?> name="unit_id" id="unit_id" class="form-select" required onchange="toggleColumns(this.value)">
                                                            <option value="">Select Unit</option>
                                                            <!-- <option value="1">Qty</option>
                                                            <option value="2">Bag</option>
                                                            <option value="3">Box</option>
                                                            <option value="4">KG</option>
                                                            <option value="5">KG, Qty</option>
                                                            <option value="6">Bag, Qty</option>
                                                            <option value="7">Box, Qty</option>
                                                            <option value="8">Bag, Box</option> -->
                                                            <option value="9" selected>Bag, Box, Qty</option>
                                                        </select>
                                                        <div class="invalid-feedback">Please select unit</div>
                                                    </div>

                                                    <!-- Display Unit -->
                                                    <div class="col-md-4">
                                                        <div class="mb-4">
                                                            <label class="form-label">Display Unit</label>

                                                            <?php
                                                            // Fetch units from the unit table
                                                            $qry_unit = "SELECT * FROM unit ORDER BY id ASC";
                                                            $unit_rows = $ai_db->aiGetQueryObj($qry_unit);

                                                            // Get selected display unit ID (for edit mode)
                                                            $selectedDisplayUnitID = isset($row_edit[0]->display_unit) ? $row_edit[0]->display_unit : '';
                                                            ?>

                                                            <select <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?> class="form-select" id="display_unit" name="display_unit">
                                                                <option value="">Select Display Unit</option>
                                                                <?php foreach ($unit_rows as $urow) {
                                                                    $selected = ($selectedDisplayUnitID == $urow->id) ? 'selected' : '';
                                                                ?>
                                                                    <option value="<?php echo $urow->id; ?>" <?php echo $selected; ?>>
                                                                        <?php echo $urow->unit_name; ?>
                                                                    </option>
                                                                <?php } ?>
                                                            </select>

                                                            <div class="invalid-feedback">Please select the Display Unit</div>
                                                        </div>
                                                    </div>

                                                    <!-- HSN Code -->
                                                    <div class="col-md-4">
                                                        <label class="form-label">HSN Code</label>
                                                        <input type="text" <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?> name="hsn_code" id="hsn_code" class="form-control" placeholder="Enter HSN Code" value="<?= isset($row_edit[0]->hsn) ? $row_edit[0]->hsn : ''; ?>">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Product Image & Attachment -->
                                        <div class="card mb-4">
                                            <div class="card-header bg-light d-flex align-items-center" style="background-color: #f8f9fa; padding: 10px 15px; border-bottom: 1px solid #ddd;">
                                                <h6 class="mb-0" style="margin: 0; font-size: 16px;">Product Image & Attachment</h6>
                                            </div>

                                            <div class="card-body">
                                                <div class="row">

                                                    <!-- Image Upload -->
                                                    <div class="col-md-6">
                                                        <label for="cover_image" class="form-label">Select Image </label>

                                                        <?php
                                                        $mode = $_GET['mode'];
                                                        $existingImage = !empty($row_edit[0]->image);

                                                        // Removed required attribute
                                                        $isRequired = '';
                                                        ?>

                                                        <input type="file" name="cover_image" id="cover_image" class="form-control" accept="image/*" <?php echo $isRequired; ?> />

                                                        <?php if ($existingImage) { ?>
                                                            <img src="<?php echo $imageUrl1 . $row_edit[0]->image ?>" width="200" class="mt-2 rounded border" />
                                                        <?php } ?>

                                                        <input type="hidden" name="old_file_name" id="old_file_name" value="<?php echo $row_edit[0]->image ?>" />

                                                        <small class="form-text text-muted">Minimum image size 400x400</small>
                                                        <div class="invalid-feedback">Please select an image.</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Extra Information Section -->
                                        <div class="card mb-4">

                                            <div class="card-header bg-light d-flex align-items-center" style="background-color: #f8f9fa; padding: 10px 15px; border-bottom: 1px solid #ddd;">
                                                <h6 class="mb-0" style="margin: 0; font-size: 16px;">Extra Information</h6>
                                            </div>
                                            <div class="card-body">
                                                <label class="form-label">Description</label>
                                                <textarea name="description" id="description" class="form-control"><?php echo isset($row_edit[0]->description) ? $row_edit[0]->description : ''; ?></textarea>
                                            </div>
                                        </div>

                                        <div class="card mb-4" style="border: 1px solid #ddd; border-radius: 5px;">
                                            <div class="card-header bg-light d-flex align-items-center"
                                                style="background-color: #f8f9fa; padding: 10px 15px; border-bottom: 1px solid #ddd;">
                                                <h6 class="mb-0" style="margin: 0; font-size: 16px;">Select Variant <span style="color: red;">*</span></h6>
                                            </div>

                                            <div class="card-body" style="padding: 15px;">
                                                <div class="mb-3" style="margin-bottom: 15px; position: relative;">
                                                    <input type="text" id="variant_search" name="variant_search" placeholder="Search Variant"
                                                        style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"
                                                        oninput="fetchVariantSuggestions(this.value)"
                                                        onkeydown="handleKeyDown(event)"
                                                        <?php if ($_REQUEST['mode'] == 'view') {
                                                            echo 'disabled';
                                                        } ?>
                                                        autocomplete="off">

                                                    <ul id="variant_dropdown"
                                                        style="list-style: none; padding: 0; margin: 0; position: absolute; width: 100%; background-color: #fff; border: 1px solid #ccc; max-height: 200px; overflow-y: auto; display: none; z-index: 1000;">
                                                    </ul>
                                                </div>

                                                <!-- Toast Message -->
                                                <div id="toaster"
                                                    style="position: fixed; top: 20px; right: 20px; background-color: #dc3545; color: #fff; padding: 12px 20px; border-radius: 4px; display: none; z-index: 9999;">
                                                </div>

                                                <div class="table-responsive" style="overflow-x: auto;">
                                                    <table id="variant_table" style="width: 100%; border-collapse: collapse; border: 1px solid #dee2e6;">
                                                        <thead style="background-color: #3e3d64; color: #ffffff;">
                                                            <tr>
                                                                <th style="padding: 10px; border: 1px solid #dee2e6; text-align: center;">Action</th>
                                                                <th style="padding: 10px; border: 1px solid #dee2e6;">Including GST</th>
                                                                <th style="padding: 10px; border: 1px solid #dee2e6;">Variant Name</th>
                                                                <th style="padding: 10px; border: 1px solid #dee2e6;">Product Code</th>
                                                                <th style="padding: 10px; border: 1px solid #dee2e6;">Product Weight (GM)</th>
                                                                <th style="padding: 10px; border: 1px solid #dee2e6;">Price (₹)</th>
                                                                <th style="padding: 10px; border: 1px solid #dee2e6;">Bag Qty</th>
                                                                <th style="padding: 10px; border: 1px solid #dee2e6;">Box Qty</th>
                                                                <th style="padding: 10px; border: 1px solid #dee2e6;">Min Stock</th>
                                                                <th style="padding: 10px; border: 1px solid #dee2e6;">Max Stock</th>
                                                            </tr>
                                                        </thead>

                                                        <tbody id="variant_table_body">
                                                            <?php foreach ($rowPricing as $pricing) { ?>
                                                                <tr>
                                                                    <td style="padding: 10px; border: 1px solid #dee2e6; text-align: center;">
                                                                        <button type="button" onclick="removeRow(this)" class="btn btn-danger btn-sm" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                                                                                            echo 'disabled';
                                                                                                                                                        } ?>>
                                                                            <i class="bi bi-trash"></i>
                                                                        </button>
                                                                    </td>
                                                                    <td style="padding: 10px; border: 1px solid #dee2e6; text-align: center;">
                                                                        <input type="checkbox" name="including_gst[]" value="<?php echo $pricing->including_gst == 1 ? 'Yes' : 'No'; ?>" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                                                                                                                                echo 'disabled';
                                                                                                                                                                                            } ?>>
                                                                    </td>

                                                                    <td style="padding: 10px; border: 1px solid #dee2e6;">
                                                                        <input type="hidden" name="new_product_pricing_id[]" value="<?php echo $pricing->id; ?>">
                                                                        <input type="hidden" name="variant_id[]" value="<?php echo $pricing->variant_id; ?>">
                                                                        <input type="text" name="variantName[]" value="<?php echo $pricing->variant_name == '' ? 'Without Variant' : $pricing->variant_name; ?>" style="width: 100%; padding: 5px; background-color: #f5f5f5;" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                                                                                                                                                                                                                    echo 'disabled';
                                                                                                                                                                                                                                                                                } ?>>
                                                                    </td>
                                                                    <td style="padding: 10px; border: 1px solid #dee2e6;">
                                                                        <input type="text" name="product_code[]" value="<?php echo $pricing->product_code; ?>" placeholder="Product Code" style="width: 100%; padding: 5px;" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                                                                                                                                                                    echo 'disabled';
                                                                                                                                                                                                                                } ?>>
                                                                    </td>
                                                                    <td style="padding: 10px; border: 1px solid #dee2e6;">
                                                                        <input type="text" name="product_weight[]" value="<?php echo $pricing->product_weight; ?>" placeholder="Product Weight (GM)" style="width: 100%; padding: 5px;" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                                                                                                                                                                            echo 'disabled';
                                                                                                                                                                                                                                        } ?>>
                                                                    </td>
                                                                    <td style="padding: 10px; border: 1px solid #dee2e6;">
                                                                        <input type="text" name="price[]" value="<?php echo $pricing->price; ?>" placeholder="Price (₹)" style="width: 100%; padding: 5px;" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                                                                                                                                                echo 'disabled';
                                                                                                                                                                                                            } ?>>
                                                                    </td>
                                                                    <td style="padding: 10px; border: 1px solid #dee2e6;">
                                                                        <input type="text" name="bag_qty[]" value="<?php echo $pricing->bag_qty_inner; ?>" placeholder="Enter Bag" style="width: 100%; padding: 5px;" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                                                                                                                                                            echo 'disabled';
                                                                                                                                                                                                                        } ?>>
                                                                    </td>
                                                                    <td style="padding: 10px; border: 1px solid #dee2e6;">
                                                                        <input type="text" name="box_qty[]" value="<?php echo $pricing->box_qty_outer; ?>" placeholder="Box Qty" style="width: 100%; padding: 5px;" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                                                                                                                                                        echo 'disabled';
                                                                                                                                                                                                                    } ?>>
                                                                    </td>
                                                                    <td style="padding: 10px; border: 1px solid #dee2e6;">
                                                                        <input type="text" name="min_stock[]" value="<?php echo $pricing->min_stock; ?>" placeholder="Min Stock" style="width: 100%; padding: 5px;" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                                                                                                                                                        echo 'disabled';
                                                                                                                                                                                                                    } ?>>
                                                                    </td>
                                                                    <td style="padding: 10px; border: 1px solid #dee2e6;">
                                                                        <input type="text" name="max_stock[]" value="<?php echo $pricing->max_stock; ?>" placeholder="Max Stock" style="width: 100%; padding: 5px;" <?php if ($_REQUEST['mode'] == 'view') {
                                                                                                                                                                                                                        echo 'disabled';
                                                                                                                                                                                                                    } ?>>
                                                                    </td>
                                                                </tr>
                                                            <?php } ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- SUBMIT BUTTONS -->
                                        <div class="col-12 text-end">
                                            <?php if ($_REQUEST['mode'] == 'view') { ?>
                                                <a href="<?php echo $pageUrl; ?>" class="btn btn-danger">Back</a>
                                            <?php } else { ?>
                                                <button class="btn btn-success" type="button" id="btn_submit_bottom" name="btn_submit_bottom">Save & Next</button>
                                                <a href="<?php echo $pageUrl; ?>" class="btn btn-danger">Back</a>
                                            <?php } ?>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php } else { ?>
                        <div class="card">
                            <div class="card-header d-flex align-items-center justify-content-between" style="padding: 10px 15px;">
                                <h6 class="card-title mb-0"> <?php echo $page_nm; ?> Filter </h6>
                                <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="<?php echo $isFilterApplied ? 'true' : 'false'; ?>" aria-controls="filterCollapse">
                                    <i class="fa-solid fa-filter"></i>
                                </button>
                            </div>
                            <div class="collapse <?php echo $isFilterApplied ? 'show' : ''; ?>" id="filterCollapse">
                                <div class="card-body">
                                    <form method="POST" class="mb-3">

                                        <div class="row align-items-end g-2">
                                            <!-- Company Filter -->
                                            <div class="col-md-3">
                                                <label for="company_id" class="form-label fw-bold">Select Company</label>
                                                <select name="company_id" id="company_id" class="form-select">
                                                    <option value="">Select Company</option>
                                                    <?php
                                                    $selectedCompany = $_POST["company_id"] ?? ''; // Keep selected value
                                                    $companyQuery = "SELECT id, company_name FROM company";
                                                    $companyResult = $ai_db->aiGetQueryObj($companyQuery);
                                                    foreach ($companyResult as $company) {
                                                        $selected = ($selectedCompany == $company->id) ? "selected" : "";
                                                        echo "<option value='{$company->id}' {$selected}>{$company->company_name}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <!-- Category Filter -->
                                            <div class="col-md-3">
                                                <label for="category_id" class="form-label fw-bold">Select Category</label>
                                                <select name="category_id" id="category_id" class="form-select">
                                                    <option value="">Select Category</option>
                                                    <?php
                                                    $selectedCategory = $_POST["category_id"] ?? ''; // Keep selected value
                                                    if (!empty($selectedCompany)) {
                                                        $categoryQuery = "SELECT id, category_name FROM product_category WHERE company_id = " . intval($selectedCompany);
                                                        $categoryResult = $ai_db->aiGetQueryObj($categoryQuery);
                                                        foreach ($categoryResult as $category) {
                                                            $selected = ($selectedCategory == $category->id) ? "selected" : "";
                                                            echo "<option value='{$category->id}' {$selected}>{$category->category_name}</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <div class="col-md-3">
                                                <label for="subcategory_id" class="form-label fw-bold">Select Subcategory</label>
                                                <select name="subcategory_id" id="subcategory_id" class="form-select">
                                                    <option value="">Select Subcategory</option>
                                                    <?php
                                                    $selectedSubcategory = $_POST["subcategory_id"] ?? '';
                                                    if (!empty($selectedCategory)) {
                                                        $subcategoryQuery = "SELECT id, subcategory_name FROM product_subcategory WHERE company_id = " . intval($selectedCompany) . " AND category_id = " . intval($selectedCategory);
                                                        $subcategoryResult = $ai_db->aiGetQueryObj($subcategoryQuery);
                                                        foreach ($subcategoryResult as $subcategory) {
                                                            $selected = ($selectedSubcategory == $subcategory->id) ? "selected" : "";
                                                            echo "<option value='{$subcategory->id}' {$selected}>{$subcategory->subcategory_name}</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <div class="col-md-auto d-flex gap-2">
                                                <button type="submit" name="filter" class="btn btn-primary">
                                                    <i class="fas fa-filter"></i> Filter
                                                </button>
                                                <a href="<?php echo SITE_URL . $pageUrl . '?filter=open'; ?>" class="btn btn-secondary">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>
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
                                                    <table id="example" class="table table-bordered nowrap table-striped align-middle dataTable no-footer dtr-inline" style="width: 100%;" aria-describedby="example_info">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col" style="width: 17.4px;" class="sorting sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending" aria-label=": activate to sort column descending">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input fs-base" type="checkbox" id="select_all" value="">
                                                                    </div>
                                                                </th>
                                                                <th>Action</th>
                                                                <th>Sr No.</th>
                                                                <th>Product Name</th>
                                                                <th>Variant - Product Code - Price</th>
                                                                <th>Product Category</th>
                                                                <th>Sub Category</th>
                                                                <th>Image</th>
                                                                <th>Status</th>
                                                                <th>Company Name</th>
                                                                <th>Last Update</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $counter = 1;
                                                            if (COUNT($result) > 0) {
                                                                foreach ($result as $row) {
                                                                    // Fetch product variants, product codes, and prices
                                                                    $query = "SELECT pp.product_code, pv.variant_name, pp.price
                                                                            FROM product_pricing pp
                                                                            JOIN product_variant pv ON pp.variant_id = pv.id
                                                                            WHERE pp.product_id = '$row->id'";
                                                                    $result1 =  $ai_db->aiGetQueryObj($query);
                                                            ?>
                                                                    <tr>
                                                                        <td><input class="form-check-input fs-base checkbox" type="checkbox" name="checked_id[]" id="checked_id" value="<?php echo $row->id; ?>"></td>
                                                                        <td>
                                                                            <div class="dropdown d-inline-block">
                                                                                <button class="btn btn-subtle-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                                                    <i class="ri-more-fill align-middle"></i>
                                                                                </button>
                                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) { ?>
                                                                                        <li><a href="<?php echo $pageurl . '?mode=view&id=' . $row->id; ?>" class="dropdown-item text-warning">
                                                                                                <i class="ri-eye-fill align-bottom me-2 text-warning"></i> View</a></li>
                                                                                    <?php } ?>

                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
                                                                                        <li><a href="<?php echo $pageurl . '?mode=edit&id=' . $row->id; ?>" class="dropdown-item text-info edit-item-btn">
                                                                                                <i class="ri-pencil-fill align-bottom me-2 text-info"></i> Edit</a></li>
                                                                                    <?php } ?>

                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                                                        <li><a href="#" data-url="<?php echo $pageurl . '?mode=delete&id=' . $row->id; ?>" id="sa-warning" class="dropdown-item text-danger remove-item-btn">
                                                                                                <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i> Delete</a></li>
                                                                                    <?php } ?>
                                                                                </ul>
                                                                            </div>
                                                                        </td>
                                                                        <td><?php echo $counter++; ?></td>
                                                                        <td><?php echo $row->product_name; ?></td>
                                                                        <td>
                                                                            <?php
                                                                            // Display all variants, product codes, and prices for this product
                                                                            if ($result1) {
                                                                                foreach ($result1 as $row_pricing) {
                                                                                    echo $row_pricing->variant_name . " -- " . $row_pricing->product_code . " -- " . $row_pricing->price . "<br>";
                                                                                }
                                                                            }
                                                                            ?>
                                                                        </td>
                                                                        <td><?php echo $ai_core->aiGetValue("product_category", "category_name", "id", $row->category_id); ?></td>
                                                                        <td><?php echo $ai_core->aiGetValue("product_subcategory", "subcategory_name", "id", $row->subcategory_id); ?></td>
                                                                        <td>
                                                                            <?php if (empty($row->image)) { ?>
                                                                                <p>Image Not Found.</p>
                                                                            <?php } else { ?>
                                                                                <img src="<?php echo $imageUrl1 . $row->image; ?>" style="width:150px;" />
                                                                            <?php  } ?>
                                                                        </td>
                                                                        <td>
                                                                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
                                                                                <?php if ($row->status == 'Active') { ?>
                                                                                    <a href="<?php echo $pageurl . "?mode=Deactive&id=" . $row->id; ?>" class="badge bg-danger-subtle text-danger text-uppercase" style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">Deactive</a>
                                                                                <?php } else { ?>
                                                                                    <a href="<?php echo $pageurl . "?mode=Active&id=" . $row->id; ?>" class="badge bg-success-subtle text-success text-uppercase" style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">Active</a>
                                                                                <?php } ?>
                                                                            <?php } else {
                                                                                echo $row->status;
                                                                            } ?>
                                                                        </td>
                                                                        <td><?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?></td>
                                                                        <td><?php echo formatDateTime($row->last_update); ?></td>
                                                                    </tr>
                                                            <?php }
                                                            } ?>
                                                        </tbody>
                                                    </table>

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
            $(document).ready(function() {
                // Initialize all select2 dropdowns
                $('select').select2({
                    dropdownAutoWidth: true,
                    allowClear: true,
                    width: '100%'
                });

                // Auto-focus search box when dropdown opens
                $('select').on('select2:open', function() {
                    let selectId = $(this).attr('id');
                    setTimeout(() => {
                        let searchField = document.querySelector(`.select2-container--open input.select2-search__field`);
                        if (searchField) {
                            searchField.focus();
                        }
                    }, 100); // Delay ensures dropdown is fully rendered
                });

            });
        </script>
        <script>
            document.querySelector("form").addEventListener("submit", function() {
                document.getElementById("company_id").disabled = false;
            });
        </script>

        <script>
            $(document).ready(function() {
                $('#example').DataTable({
                    "pageLength": 10,
                    "ordering": false,
                    "searching": true,
                    "dom": '<"top"rt<"bottom"<"row"<"col-sm-6"l><"col-sm-6"p>><"clear">><"info-row"i>>'
                });
                $('#search-box').on('keyup', function() {
                    $('#example').DataTable().search(this.value).draw();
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
                const companySelect = document.getElementById('company_id');
                const variantInput = document.getElementById('variant_name');

                form.addEventListener('submit', function(e) {
                    let isValid = true;

                    // Validate Company (only if not disabled)
                    if (!companySelect.disabled && companySelect.value.trim() === '') {
                        e.preventDefault(); // Stop form submission
                        toastr.error('Please select the Company Name', 'Validation');
                        companySelect.focus();
                        isValid = false;
                        return; // Stop further validation
                    }

                    // Validate Variant Name (only if not disabled)
                    if (variantInput && !variantInput.disabled && variantInput.value.trim() === '') {
                        e.preventDefault();
                        toastr.error('Please enter the Variant Name', 'Validation');
                        variantInput.focus();
                        isValid = false;
                        return;
                    }

                    // Optional: Actions if validation passed
                    if (isValid) {
                        // Example: Disable the submit button to prevent double submission
                        // const submitButton = form.querySelector('button[type="submit"]');
                        // submitButton.disabled = true;
                    }
                });
            });
        </script>



        <script type="text/javascript">
            $(document).ready(function() {

                // Initially disable subcategory if no category selection
                if ($('#category_id').val() === '') {
                    $('#sub_category_id').prop('disabled', true);
                }

                // On change of Product Category dropdown
                $('#category_id').change(function() {
                    var category_id = $(this).val();

                    // Reset subcategory dropdown
                    $('#sub_category_id').html('<option value="">Select Sub Category</option>').prop('disabled', true);

                    if (category_id !== '') {
                        $.ajax({
                            url: 'fetch_subcategories.php', // Your backend PHP file
                            type: 'POST',
                            data: {
                                category_id: category_id
                            },
                            success: function(response) {
                                $('#sub_category_id').html(response);
                                $('#sub_category_id').prop('disabled', false); // Enable subcategory after loading
                            },
                            error: function() {
                                alert("Failed to fetch subcategories.");
                            }
                        });
                    }
                });

            });
        </script>

        <script>
            let variantList = [];
            let currentFocus = -1;
            let withoutVariantSelected = false; // Lock variable to manage "Without Variant"

            // Fetch variants as user types
            function fetchVariantSuggestions(searchValue) {
                const dropdown = document.getElementById("variant_dropdown");
                dropdown.innerHTML = "";
                currentFocus = -1;

                if (searchValue.length < 2) {
                    dropdown.style.display = "none";
                    return;
                }

                // Handle "Without Variant" case
                if (searchValue.toLowerCase().includes("without variant")) {
                    variantList = [{
                        id: 0,
                        variant_name: "Without Variant"
                    }];
                    showDropdown(variantList);
                    return;
                }

                // AJAX request to fetch variants
                const xhr = new XMLHttpRequest();
                xhr.open("POST", "fetch_variants.php", true);
                xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

                xhr.onload = function() {
                    if (this.status === 200) {
                        try {
                            variantList = JSON.parse(this.responseText);
                            if (variantList.length === 0) {
                                variantList.push({
                                    id: 0,
                                    variant_name: "Without Variant"
                                });
                            }
                            showDropdown(variantList);
                        } catch (err) {
                            console.error("JSON parse error:", err);
                        }
                    }
                };

                xhr.send("search=" + encodeURIComponent(searchValue));
            }

            // On page load, attach event listeners
            document.addEventListener("DOMContentLoaded", function() {
                const unitDropdown = document.getElementById('unit_id');

                // Listen for changes in unit dropdown
                unitDropdown.addEventListener('change', function() {
                    toggleColumns(this.value);
                });

                // Initialize columns visibility based on default selected unit
                toggleColumns(unitDropdown.value);
            });





            // Display dropdown with variant suggestions
            function showDropdown(list) {
                const dropdown = document.getElementById("variant_dropdown");
                dropdown.innerHTML = "";
                currentFocus = -1;

                list.forEach((item, index) => {
                    const li = document.createElement("li");
                    li.textContent = item.variant_name;
                    li.setAttribute("data-index", index);
                    li.style.padding = "8px";
                    li.style.cursor = "pointer";
                    li.style.borderBottom = "1px solid #eee";
                    li.style.backgroundColor = "#fff";
                    li.style.color = "#333";

                    li.addEventListener("click", function() {
                        addVariantRow(item.variant_name, item.id);
                        dropdown.style.display = "none";
                        document.getElementById("variant_search").value = "";
                    });

                    dropdown.appendChild(li);
                });

                dropdown.style.display = "block";
            }

            // Keyboard navigation for dropdown list
            function handleKeyDown(e) {
                const dropdown = document.getElementById("variant_dropdown");
                const items = dropdown.getElementsByTagName("li");

                if (dropdown.style.display === "none") return;

                if (e.key === "ArrowDown") {
                    currentFocus++;
                    highlightOption(items);
                } else if (e.key === "ArrowUp") {
                    currentFocus--;
                    highlightOption(items);
                } else if (e.key === "Enter") {
                    e.preventDefault();
                    if (currentFocus > -1 && items[currentFocus]) {
                        items[currentFocus].click();
                    }
                }
            }

            function highlightOption(items) {
                if (!items.length) return;

                removeActive(items);

                if (currentFocus >= items.length) currentFocus = 0;
                if (currentFocus < 0) currentFocus = items.length - 1;

                items[currentFocus].style.backgroundColor = "#007bff";
                items[currentFocus].style.color = "#fff";
            }

            function removeActive(items) {
                for (let i = 0; i < items.length; i++) {
                    items[i].style.backgroundColor = "#fff";
                    items[i].style.color = "#333";
                }
            }

            function addVariantRow(variantName, variantId) {
                const tableBody = document.getElementById("variant_table_body");

                // Handle "Without Variant" restrictions (example logic)
                if (withoutVariantSelected && variantName !== "Without Variant") {
                    showToast("First remove Without Variant, then you can select another variant.");
                    return;
                }

                if (!withoutVariantSelected && variantName === "Without Variant" && tableBody.querySelectorAll('tr').length > 0) {
                    showToast("First remove other variants, then you can select Without Variant.");
                    return;
                }

                // Prevent duplicate variants
                const existingRows = tableBody.querySelectorAll('tr');
                for (let row of existingRows) {
                    const existingVariant = row.querySelector('td:nth-child(3) input').value;
                    if (existingVariant === variantName) {
                        showToast("Variant already added.");
                        return;
                    }
                }

                // Lock flag when Without Variant is added
                if (variantName === "Without Variant") {
                    withoutVariantSelected = true;
                }

                const row = document.createElement("tr");

                row.innerHTML = `
                <input type="hidden" name="variant_id[]" value="${variantId}">
                <td style="padding: 10px; border: 1px solid #dee2e6; text-align: center;">
                    <button type="button" onclick="removeRow(this)" class="btn btn-danger btn-sm">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
                <td style="padding: 10px; border: 1px solid #dee2e6; text-align: center;">
                    <input type="checkbox" name="including_gst[]" value="0">
                </td>
                
                <td style="padding: 10px; border: 1px solid #dee2e6;">
                    <input type="text" name="variantName[]" value="${variantName}"  style="width: 100%; padding: 5px; background-color: #f5f5f5;">
                </td>
                <td style="padding: 10px; border: 1px solid #dee2e6;">
                    <input type="text" name="product_code[]"  placeholder="Product Code" style="width: 100%; padding: 5px;">
                </td>
                <td style="padding: 10px; border: 1px solid #dee2e6;">
                    <input type="text" name="product_weight[]" placeholder="Product Weight (GM)" style="width: 100%; padding: 5px;">
                </td>
                <td style="padding: 10px; border: 1px solid #dee2e6;">
                    <input type="text" name="price[]" placeholder="Price (₹)" style="width: 100%; padding: 5px;">
                </td>
                <td style="padding: 10px; border: 1px solid #dee2e6;">
                    <input type="text" name="bag_qty[]" placeholder="Enter Bag" style="width: 100%; padding: 5px;">
                </td>
                <td style="padding: 10px; border: 1px solid #dee2e6;">
                    <input type="text" name="box_qty[]" placeholder="Box Qty" style="width: 100%; padding: 5px;">
                </td>
                <td style="padding: 10px; border: 1px solid #dee2e6;">
                    <input type="text" name="min_stock[]" placeholder="Min Stock" style="width: 100%; padding: 5px;">
                </td>
                <td style="padding: 10px; border: 1px solid #dee2e6;">
                    <input type="text" name="max_stock[]" placeholder="Max Stock" style="width: 100%; padding: 5px;">
                </td>
            `;

                tableBody.appendChild(row);
            }

            // Function to update the visibility of table headers based on selected units
            function toggleColumns(selectedUnit) {
                const units = selectedUnit.split(',').map(unit => unit.trim().toLowerCase());

                // Show all headers initially (in case it is toggled again)
                document.querySelectorAll('.qty-header, .bag-header, .box-header, .kg-header').forEach(header => {
                    header.style.display = 'none';
                });

                // Show corresponding headers based on selected units
                units.forEach(unit => {
                    if (unit === 'qty') {
                        document.querySelector('.qty-header').style.display = '';
                    } else if (unit === 'bag') {
                        document.querySelector('.bag-header').style.display = '';
                    } else if (unit === 'box') {
                        document.querySelector('.box-header').style.display = '';
                    } else if (unit === 'kg') {
                        document.querySelector('.kg-header').style.display = '';
                    }
                });
            }

            // Bootstrap Icons requires the following CSS in your project:
            // <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

            // Remove variant row from the table
            function removeRow(button) {
                const row = button.closest("tr");
                const variantName = row.querySelector('td:nth-child(2)').textContent;

                if (variantName === "Without Variant") {
                    withoutVariantSelected = false;
                }

                row.remove();
            }

            // Show simple toast message
            function showToast(message) {
                const toaster = document.getElementById("toaster");
                toaster.textContent = message;
                toaster.style.display = "block";

                setTimeout(() => {
                    toaster.style.display = "none";
                }, 3000);
            }

            // Hide dropdown when clicking outside the input or dropdown list
            document.addEventListener("click", function(e) {
                const dropdown = document.getElementById("variant_dropdown");
                const input = document.getElementById("variant_search");

                if (!input.contains(e.target) && !dropdown.contains(e.target)) {
                    dropdown.style.display = "none";
                }
            });

            // Attach keydown event listener for keyboard navigation
            document.getElementById("variant_search").addEventListener("keydown", handleKeyDown);

            var editors = {};
            ClassicEditor.create(document.querySelector('#description'))
                .then(editor => {
                    editors['description'] = editor;
                    <?php if ($_REQUEST['mode'] == 'view') { ?>
                        editor.enableReadOnlyMode('description');
                    <?php } ?>
                })
                .catch(error => console.error('Editor 1 Error:', error));

            $('#btn_submit_bottom').on('click', function() {
                var isValid = true;

                var company_id = $('#company_id').val();
                var category_id = $('#category_id').val();
                var sub_category_id = $('#sub_category_id').val();
                var product_name = $('#product_name').val();
                var gst = $('#gst').val();
                var unit_id = $('#unit_id').val();
                var description = editors['description'].getData();
                var variant_count = $('#variant_table tbody tr').length;

                if (company_id == '') {
                    toastr.error("Please select company!");
                    isValid = false;
                }

                if (category_id == '') {
                    toastr.error("Please select category!");
                    isValid = false;
                }

                if (sub_category_id == '') {
                    toastr.error("Please select sub category!");
                    isValid = false;
                }

                if (product_name == '') {
                    toastr.error("Please fill product name!");
                    isValid = false;
                }

                if (gst == '') {
                    toastr.error("Please select GST!");
                    isValid = false;
                }

                if (unit_id == '') {
                    toastr.error("Please select unit!");
                    isValid = false;
                }

                if (variant_count == 0) {
                    toastr.error("Please add at least one variant!");
                    isValid = false;
                }

                if (isValid == true) {
                    let selected = [];
                    $('input[name="including_gst[]"]').each(function() {
                        if ($(this).is(':checked')) {
                            selected.push(1);
                        } else {
                            selected.push(0);
                        }
                    });

                    var formData = new FormData($('#validationForm')[0]);
                    var edit_id = $('#id').val();
                    formData.append('company_id', $('#company_id').val());
                    formData.append('description', description);
                    formData.append('including_gst_array', selected);

                    if (edit_id == '' || edit_id == 0) {
                        formData.append('action', 'save_product');
                    } else {
                        formData.append('action', 'update_product');
                    }

                    $.ajax({
                        url: "ajax/product_ajax.php",
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        dataType: 'json',
                        success: function(response) {
                            if (response.statusCode == 200) {
                                toastr.success(response.message);
                            } else {
                                toastr.error(response.message);
                            }
                            setTimeout(function() {
                                window.location.href = "<?php echo $pageUrl; ?>";
                            }, 1000);
                        }
                    });
                }
            });
        </script>

        <!-- FILTEER  -->
        <script>
            document.getElementById("company_id").addEventListener("change", function() {
                var companyId = this.value;
                var categoryDropdown = document.getElementById("category_id");
                var subcategoryDropdown = document.getElementById("sub_category_id");

                categoryDropdown.innerHTML = "<option value=''>Select Category</option>";
                subcategoryDropdown.innerHTML = "<option value=''>Select Subcategory</option>";

                if (companyId) {
                    fetch("fetch_categories.php?company_id=" + companyId)
                        .then(response => response.json())
                        .then(data => {
                            if (data.categories) {
                                data.categories.forEach(category => {
                                    let option = document.createElement("option");
                                    option.value = category.id;
                                    option.textContent = category.category_name;
                                    categoryDropdown.appendChild(option);
                                });
                            }
                        });
                }
            });

            document.getElementById("category_id").addEventListener("change", function() {
                var companyId = document.getElementById("company_id").value;
                var categoryId = this.value;
                var subcategoryDropdown = document.getElementById("subcategory_id");

                subcategoryDropdown.innerHTML = "<option value=''>Select Subcategory</option>";

                if (categoryId) {
                    fetch("fetch_categories.php?company_id=" + companyId + "&category_id=" + categoryId)
                        .then(response => response.json())
                        .then(data => {
                            if (data.subcategories) {
                                data.subcategories.forEach(subcategory => {
                                    let option = document.createElement("option");
                                    option.value = subcategory.id;
                                    option.textContent = subcategory.subcategory_name;
                                    subcategoryDropdown.appendChild(option);
                                });
                            }
                        });
                }
            });
        </script>
</body>

</html>
</script>
</body>

</html>