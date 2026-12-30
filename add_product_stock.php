<?php
include('root/config.php');
$page_nmadd = " Add Manual Stock ";
$page_nmupdate = " Edit Manual Stock ";
$page_nmview = " View Manual Stock ";

$page_nm = "Manual Stock";
$pageUrl = "add_product_stock";
$tableName = "product_stock";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_INVENTORY;
$sub_menu_id = ADD_PRODUCT_STOCK_SUB_MENU;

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

        $company_id = $_POST['company_id'];
        $warehouse_id = $_POST['warehouse_id'];
        $product_category_id = $_POST['product_category_id'];
        $product_sub_category_id = $_POST['product_sub_category_id'];
        $product_id = $_POST['product_id'];
        $product_varian_id = $_POST['product_varian_id'];
        $qty = $_POST['qty'];
        $date = $_POST['date'];
        $remark = $_POST['remark'];

        // ADD
        if ($_POST['id'] == '' && $_POST['mode'] == 'add') {

            $query = "INSERT INTO $tableName SET
                    company_id = '$company_id',
                    warehouse_id = '$warehouse_id',
                    category_id = '$product_category_id',
                    subcategory_id = '$product_sub_category_id',
                    product_id = '$product_id',
                    product_varian_id = '$product_varian_id',
                    qty = '$qty',
                    date = '$date',
                    remark = '$remark',
                    created_by_id = '" . $_SESSION['aid'] . "',
                    is_deleted = 'No'";

            $ai_db->aiQuery($query);
            $ai_core->aiGoPage($pageUrl . "?msg=1");
        }

        if ($_POST['product_price_id'] != '' && $_POST['mode'] == 'dispatch_order_stock') {

            $query = "INSERT INTO $tableName SET
                    company_id = '$company_id',
                    warehouse_id = '$warehouse_id',
                    category_id = '$product_category_id',
                    subcategory_id = '$product_sub_category_id',
                    product_id = '$product_id',
                    product_varian_id = '$product_varian_id',
                    qty = '$qty',
                    date = '$date',
                    remark = '$remark',
                    created_by_id = '" . $_SESSION['aid'] . "',
                    is_deleted = 'No'";

            $ai_db->aiQuery($query);
            $ai_core->aiGoPage($pageUrl . "?msg=1");
        }

        // EDIT
        if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {

            $editqry = "UPDATE $tableName SET
                    company_id = '$company_id',
                    warehouse_id = '$warehouse_id',
                    category_id = '$product_category_id',
                    subcategory_id = '$product_sub_category_id',
                    product_id = '$product_id',
                    product_varian_id = '$product_varian_id',
                    qty = '$qty',
                    date = '$date',
                    remark = '$remark',
                    created_by_id = '" . $_SESSION['aid'] . "'
                    WHERE id = $id";

            $ai_db->aiQuery($editqry);
            $ai_core->aiGoPage($pageUrl . "?msg=2");
        }
    }

    // STATUS CHANGE
    if ($_GET['id'] != '' && ($_GET['mode'] == 'Active' || $_GET['mode'] == 'Deactive')) {
        $ai_db->aiQuery("UPDATE $tableName SET status = '{$_GET['mode']}', last_update = CURRENT_TIMESTAMP WHERE id = $id");
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }

    // DELETE (Soft delete using is_deleted)
    if ($_GET['mode'] == 'delete' && $id != '') {
        $ai_db->aiQuery("UPDATE $tableName SET is_deleted = 'Yes', last_update = CURRENT_TIMESTAMP WHERE id = $id");
        $ai_core->aiGoPage($pageUrl . "?msg=3");
    }

    if ($_REQUEST['mode'] == 'dispatch_order_stock') {
        $product_price_id = $_GET['product_price_id'];
        $qry = "SELECT * FROM product_pricing WHERE id=" . $product_price_id;
        $mc_row = $ai_db->aiGetQueryObj($qry);
    }

    // FETCH FOR EDIT/VIEW
    if ($id != '') {
        $qry = "SELECT * FROM $tableName WHERE id = $id AND is_deleted = 'No'";
        $row_edit = $ai_db->aiGetQueryObj($qry);
    }
} else {
    //  Filter 
    $where = [];

    if (!empty($_POST['warehouse_id'])) {
        $warehouse_id = (int)$_POST['warehouse_id'];
        $where[] = "warehouse_id = $warehouse_id";
    }

    if (!empty($_POST['category_id'])) {
        $category_id = (int)$_POST['category_id'];
        $where[] = "category_id = $category_id";
    }

    if (!empty($_POST['subcategory_id'])) {
        $subcategory_id = (int)$_POST['subcategory_id'];
        $where[] = "subcategory_id = $subcategory_id";
    }

    if (!empty($_POST['product_id'])) {
        $product_id = (int)$_POST['product_id'];
        $where[] = "product_id = $product_id";
    }

    $all_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'all_data_flag');
    $personal_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'personal_data_flag');

    if ($all_data == 1) {
        $viewData = "";
    } else if ($personal_data == 1) {
        $viewData = " AND created_by_id='" . $_SESSION['aid'] . "' ";
    }

    if (count($where) > 0) {
        $whereClause = count($where) > 0 ? " WHERE " . implode("  AND ", $where) : " ";
        $is_deleted = " AND is_deleted = 'No' $viewData ORDER BY id DESC";
    } else {
        $whereClause = "";
        $is_deleted = "WHERE is_deleted = 'No' $viewData ORDER BY id DESC";
    }
    $qry = "SELECT * FROM $tableName " . $whereClause . $is_deleted;
    // echo $qry;
    // exit;
    $result = $ai_db->aiGetQueryObj($qry);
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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link id="fontsLink"
        href="https://fonts.googleapis.com/css2?family=Carlito:ital,wght@0,400;0,700;1,400;1,700&amp;display=swap"
        rel="stylesheet">

    <!-- jsvectormap css -->
    <?php include("include/css.php"); ?>
    <style>
        .select2-container {
            flex: 1;
        }

        .select2-selection {
            border-radius: 4px;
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
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                        <li class="breadcrumb-item">
                                            <a class="" href="#HRTeam" data-bs-toggle="collapse" role="button"
                                                aria-expanded="false" aria-controls="HRTeam">
                                                <span>Inventory</span>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active"><a href="<?php echo $pageUrl; ?>"><?php echo $page_nm; ?></a></li>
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
                                        <!-- Hidden Fields -->
                                        <input type="hidden" name="mode" id="mode" value="<?php echo $_REQUEST['mode']; ?>" />
                                        <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>" />
                                        <input type="hidden" name="product_price_id" id="product_price_id" value="<?php echo $_REQUEST['product_price_id']; ?>" />

                                        <!-- Company Selection -->
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="company_id" class="form-label">Company <span class="text-danger">*</span></label>

                                                <?php
                                                // Fetch companies from DB
                                                $companies = $ai_db->aiGetQueryObj("SELECT * FROM company ORDER BY id ASC");

                                                // Single company handling (disable dropdown if only one company exists)
                                                $singleCompany = (count($companies) === 1) ? $companies[0] : null;
                                                $selectedCompanyID = isset($mc_row[0]->company_id) ? $mc_row[0]->company_id : '';
                                                $company_id = $ai_core->aiGetValue("product", "company_id", "id", $mc_row[0]->product_id);
                                                ?>

                                                <select class="form-select select2" id="company_id" name="company_id" required
                                                    <?php if ($_REQUEST['mode'] == "view" || $singleCompany) echo 'disabled'; ?>>
                                                    <option value="">Select Company</option>
                                                    <?php foreach ($companies as $company) {
                                                        $selected = ($company_id == $company->id || ($singleCompany && $singleCompany->id == $company->id)) ? 'selected' : '';
                                                        // $selected = (isset($company_id) && $company_id == $company->id) ? 'selected' : '';
                                                        echo "<option value='{$company->id}' {$selected}>{$company->company_name}</option>";
                                                    } ?>
                                                </select>
                                                <div class="invalid-feedback">Please select a Company</div>
                                            </div>
                                        </div>



                                        <!-- Parent Type Field -->
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="warehouse_id" class="form-label">From Warehouse <span class="text-danger">*</span></label>

                                                <select class="form-select select2" id="warehouse_id" name="warehouse_id"
                                                    <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                                    <option value="0">Select Warehouse</option>
                                                    <?php
                                                    if ($_REQUEST['mode'] == 'dispatch_order_stock') {
                                                        $warehouseOptions = $ai_db->aiGetQueryObj("SELECT * FROM warehouse WHERE status='Active' ORDER BY id ASC");
                                                        foreach ($warehouseOptions as $warehouse) {
                                                            $selected = (isset($_GET['warehouse_id']) && $_GET['warehouse_id'] == $warehouse->id) ? 'selected' : '';
                                                            echo "<option value='{$warehouse->id}' {$selected}>{$warehouse->warehouse_name}</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- product category -->
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="product_category_id" class="form-label">Product Category <span class="text-danger">*</span></label>
                                                <select class="form-select select2" id="product_category_id" name="product_category_id"
                                                    <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                                    <option value="0">Select Product Catalogue</option>
                                                    <?php
                                                    if ($_REQUEST['mode'] == 'dispatch_order_stock' || $_REQUEST['mode'] == 'add') {
                                                        $cat_id = $ai_core->aiGetValue("product", "category_id", "id", $mc_row[0]->product_id);
                                                        $ProductCatalogueOptions = $ai_db->aiGetQueryObj("SELECT * FROM product_category WHERE is_deleted='No' AND status='Active'  ORDER BY id ASC");
                                                        foreach ($ProductCatalogueOptions as $ProductCatalogue) {
                                                            $selected = (isset($cat_id) && $cat_id == $ProductCatalogue->id) ? 'selected' : '';
                                                            echo "<option value='{$ProductCatalogue->id}' {$selected}>{$ProductCatalogue->category_name}</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- product sub category -->
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="product_sub_category_id" class="form-label">Product Sub Category <span class="text-danger">*</span></label>
                                                <select class="form-select select2" id="product_sub_category_id" name="product_sub_category_id"
                                                    <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                                    <option value="0">Select Product Sub Catalogue</option>
                                                    <?php
                                                    if ($_REQUEST['mode'] == 'dispatch_order_stock') {
                                                        $sub_cat_id = $ai_core->aiGetValue("product", "subcategory_id", "id", $mc_row[0]->product_id);
                                                        $ProductCatalogueOptions = $ai_db->aiGetQueryObj("SELECT * FROM product_subcategory WHERE is_deleted='No' AND status='Active' ORDER BY id ASC");
                                                        foreach ($ProductCatalogueOptions as $ProductCatalogue) {
                                                            $selected = (isset($sub_cat_id) && $sub_cat_id == $ProductCatalogue->id) ? 'selected' : '';
                                                            echo "<option value='{$ProductCatalogue->id}' {$selected} >{$ProductCatalogue->subcategory_name}</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- proddct variant -->
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="product_id" class="form-label">Product <span class="text-danger">*</span></label>
                                                <select class="form-select select2" id="product_id" name="product_id"
                                                    <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                                    <option value="0">Select Products</option>
                                                    <?php
                                                    if ($_REQUEST['mode'] == 'dispatch_order_stock') {
                                                        $selected_product_name_id = isset($mc_row[0]->product_id) ? $mc_row[0]->product_id : '';
                                                        $ProductpricingOptions = $ai_db->aiGetQueryObj("SELECT * FROM product WHERE is_deleted='No' ORDER BY id ASC");
                                                        foreach ($ProductpricingOptions as $Productpricing) {
                                                            $selected = (isset($selected_product_name_id) && $selected_product_name_id == $Productpricing->id) ? 'selected' : '';
                                                            echo "<option value='{$Productpricing->id}' {$selected} >{$Productpricing->product_name}</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- proddct variant -->
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="product_varian_id" class="form-label">Product Variant <span class="text-danger">*</span></label>
                                                <select class="form-select select2" id="product_varian_id" name="product_varian_id"
                                                    <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                                    <option value="0">Select Product Variant</option>
                                                    <?php
                                                    if ($_REQUEST['mode'] == 'dispatch_order_stock') {
                                                        // $selected_product_name_id = $ai_core->aiGetValue("product_pricing", "variant_id", "product_id", $mc_row[0]->product_id);
                                                        $selected_product_name_id = isset($mc_row[0]->variant_id) ? $mc_row[0]->variant_id : '';

                                                        $ProductpricingOptions = $ai_db->aiGetQueryObj("SELECT * FROM product_pricing WHERE is_deleted='No' ORDER BY id ASC");
                                                        foreach ($ProductpricingOptions as $Productpricing) {
                                                            $selected = ($Productpricing->variant_id == $selected_product_name_id) ? 'selected' : '';
                                                            echo "<option value='{$Productpricing->variant_id}' {$selected} >{$ai_core->aiGetValue("product_variant", "variant_name", "id",$Productpricing->variant_id)}</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Qty (Text Box) -->
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="qty" class="form-label">Qty <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="qty" name="qty"
                                                    value="<?php echo isset($mc_row[0]->qty) ? htmlspecialchars($mc_row[0]->qty, ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                    placeholder="Enter qty"
                                                    pattern="^[0-9_]{1,20}$"
                                                    <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?> required>
                                                <div class="invalid-feedback">Please enter a valid Qty.</div>
                                            </div>
                                        </div>

                                        <!-- Date (Text Box) -->
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="date" class="form-label">Date <span class="text-danger">*</span></label>
                                                <input type="date" class="form-control" id="date" name="date" value="<?php if ($_REQUEST['mode'] == "add" || $_REQUEST['mode'] == "dispatch_order_stock") {
                                                                                                                            echo date("Y-m-d");
                                                                                                                        } else {
                                                                                                                            echo $mc_row[0]->date;
                                                                                                                        } ?>"
                                                    <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?> required>
                                                <div class="invalid-feedback">
                                                    Please enter a valid Date.
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Remark (Text Box) -->
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label for="date" class="form-label">Remark </label>
                                                <textarea name="remark" id="remark" class="form-control" placeholder="Enter Remark" type="remark" <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view")
                                                                                                                                                        echo 'disabled'; ?>><?php $mc_row[0]->remark; ?></textarea>
                                                <div class="invalid-feedback">
                                                    Please enter a valid Remark.
                                                </div>
                                            </div>
                                        </div>


                                        <!-- Submit / Back Buttons -->
                                        <div class="col-12 d-flex justify-content-start">
                                            <?php if ($_REQUEST['mode'] == 'view') { ?>
                                                <a href="<?php echo $pageUrl; ?>" class="btn btn-secondary me-2">Back</a>
                                            <?php } else { ?>
                                                <button type="submit" name="btn_submit" class="btn btn-success me-2">Submit</button>
                                                <button class="btn btn-primary me-2" type="button" name="btn_submit_next" id="btn_submit_next">Save & Next</button>
                                                <a href="<?php echo $pageUrl; ?>" class="btn btn-secondary">Back</a>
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
                                    <div class="card-header">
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
                                        <form method="POST" class="mb-3">
                                            <div class="row align-items-end g-2">
                                                <!-- Company Filter -->
                                                <div class="col-md-2">
                                                    <label class="form-label fw-bold">Select Warehouse</label>
                                                    <select class="form-select select2" id="filter_warehouse_id" name="warehouse_id">
                                                        <option value="">Select Warehouse</option>
                                                        <?php
                                                        $qrys = "SELECT * FROM warehouse ORDER BY id DESC";
                                                        $rows = $ai_db->aiGetQueryObj($qrys);
                                                        foreach ($rows as $mcrow) {
                                                        ?>
                                                            <option <?php if ($_POST["warehouse_id"] == $mcrow->id) { ?> selected
                                                                <?php } ?> value="<?php echo $mcrow->id; ?>">
                                                                <?php echo $mcrow->warehouse_name; ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                    <div class="invalid-feedback">Please Select The Warehouse Name</div>
                                                </div>

                                                <!-- Category Filter -->
                                                <div class="col-md-2">
                                                    <label for="category_id" class="form-label fw-bold">Select Category</label>
                                                    <select name="category_id" id="filter_category_id" class="form-select select2">
                                                        <option value="">Select Category</option>
                                                        <?php
                                                        $categoryQuery = "SELECT id, category_name FROM product_category WHERE status = 'Active' AND is_deleted='No'";
                                                        $categoryResult = $ai_db->aiGetQueryObj($categoryQuery);
                                                        foreach ($categoryResult as $category) {
                                                            $selected = (isset($_POST["category_id"]) && $_POST["category_id"] == $category->id) ? "selected" : "";
                                                            echo "<option value='{$category->id}' {$selected}>{$category->category_name}</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>

                                                <!-- Subcategory Filter -->
                                                <div class="col-md-2">
                                                    <label for="subcategory_id" class="form-label fw-bold">Select Subcategory</label>
                                                    <select name="subcategory_id" id="filter_subcategory_id" class="filter_subcategory_id select2 form-select">
                                                        <option value="">Select Product Sub Catalogue</option>
                                                        <?php

                                                        if (isset($_POST['subcategory_id'])) {
                                                            $category_id_post = $_POST['category_id'];
                                                            $subcategoryQuery = "SELECT id, subcategory_name FROM product_subcategory WHERE category_id ='" . $category_id_post . "' AND status = 'Active' AND is_deleted='No'";
                                                            $subcategoryResult = $ai_db->aiGetQueryObj($subcategoryQuery);
                                                            foreach ($subcategoryResult as $subcategory) {
                                                                $selected = (isset($_POST["subcategory_id"]) && $_POST["subcategory_id"] == $subcategory->id) ? "selected" : "";
                                                                echo "<option value='{$subcategory->id}' {$selected}>{$subcategory->subcategory_name}</option>";
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>

                                                <!-- Brand Filter -->
                                                <div class="col-md-2">
                                                    <label for="brand_id" class="form-label fw-bold">Select Product</label>
                                                    <select name="product_id" id="filter_product_id" class="select2 form-select">
                                                        <option value="">Select Products</option>
                                                        <?php
                                                        if (isset($_POST['product_id'])) {
                                                            $category_id_post = $_POST['category_id'];
                                                            $subcategory_id_post = $_POST['subcategory_id'];
                                                            $brandQuery = "SELECT id, product_name FROM product WHERE category_id ='" . $category_id . "' AND subcategory_id ='" . $subcategory_id_post . "' AND status = 'Active' AND is_deleted='No'";
                                                            $brandResult = $ai_db->aiGetQueryObj($brandQuery);
                                                            foreach ($brandResult as $brand) {
                                                                $selected = (isset($_POST["product_id"]) && $_POST["product_id"] == $brand->id) ? "selected" : "";
                                                                echo "<option value='{$brand->id}' {$selected} >{$brand->product_name}</option>";
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-auto d-flex gap-2">
                                                    <button type="submit" name="filter" class="btn btn-primary">
                                                        <i class="fas fa-filter"></i> Filter
                                                    </button>
                                                    <a href="<?php echo $pageUrl; ?>" class="btn btn-secondary">
                                                        <i class="fa-solid fa-arrows-rotate"></i>
                                                    </a>
                                                    <!-- <button type="submit" name="export_excel" class="btn btn-success">
                                                    <i class="fas fa-file-excel"></i> Export to Excel
                                                </button> -->
                                                </div>

                                            </div>
                                        </form>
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
                                                                <th>Company Name</th>
                                                                <th>Warehouse</th>
                                                                <th>Category Name</th>
                                                                <th>Subcategory Name</th>
                                                                <th>Product Name </th>
                                                                <th>Product Code </th>
                                                                <th>Available Stock</th>
                                                                <th>Date</th>
                                                                <th>Remark</th>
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
                                                                        <td><?php echo $counter++; ?></td>
                                                                        <td><?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?></td>
                                                                        <td><?php echo $ai_core->aiGetValue("warehouse", "warehouse_name", "id", $row->warehouse_id);  ?></td>
                                                                        <td><?php echo $ai_core->aiGetValue("product_category", "category_name", "id", $row->category_id); ?></td>
                                                                        <td><?php echo $ai_core->aiGetValue("product_subcategory", "subcategory_name", "id", $row->subcategory_id); ?></td>
                                                                        <td><?php echo $ai_core->aiGetValue("product", "product_name", "id", $row->product_id); ?></td>
                                                                        <td><?php echo $ai_core->aiGetValue("product_pricing", "product_code", "variant_id", $row->product_varian_id); ?></td>
                                                                        <td><?php echo $row->qty; ?></td>
                                                                        <td><?php echo date("d-m-Y", strtotime($row->date)); ?></td>
                                                                        <td><?php echo $row->remark; ?></td>

                                                                        <td>
                                                                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                                                <div class="dropdown d-inline-block">
                                                                                    <button
                                                                                        class="btn btn-subtle-secondary btn-sm dropdown"
                                                                                        type="button" data-bs-toggle="dropdown"
                                                                                        aria-expanded="false"><i
                                                                                            class="ri-more-fill align-middle"></i></button>
                                                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                                                        <li><a href="<?php echo $pageurl . '?mode=delete&id=' . $row->id; ?>"
                                                                                                data-url="<?php echo $pageurl . '?mode=delete&id=' . $row->id; ?>"
                                                                                                id="sa-warning"
                                                                                                class="dropdown-item text-danger remove-item-btn">
                                                                                                <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i>
                                                                                                Delete</a></li>
                                                                                    </ul>
                                                                                </div>
                                                                            <?php } ?>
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
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        document.querySelector("form").addEventListener("submit", function() {
            document.getElementById("company_id").disabled = false;
        });
    </script>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById('validationForm');
            const companySelect = document.getElementById('company_id');
            const nameInput = document.getElementById('team_person_type_name');

            form.addEventListener('submit', function(e) {
                let isValid = true;

                // Validate Company (if not disabled)
                if (!companySelect.disabled && companySelect.value.trim() === '') {
                    e.preventDefault();
                    toastr.error('Please select the Company', 'Validation');
                    companySelect.focus();
                    isValid = false;
                    return; // Stop further validation
                }

                // Validate Team Person Type Name (if not disabled)
                if (!nameInput.disabled && nameInput.value.trim() === '') {
                    e.preventDefault();
                    toastr.error('Please enter the Team Person Type Name', 'Validation');
                    nameInput.focus();
                    isValid = false;
                    return; // Stop further validation
                }

                // If validation passed (Optional for further handling)
                if (isValid) {
                    // Example: Disable submit button or show loader
                    // submitButton.disabled = true;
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
                $('#route_id').prop('disabled', true);

            }

            // On change of country dropdown
            $('#country_id').change(function() {
                var country_id = $(this).val();
                //var company_id = $('#company_id').val();

                // Reset state and city dropdowns
                $('#state_id').html('<option value="">Select State</option>').prop('disabled', true);
                $('#city_id').html('<option value="">Select City</option>').prop('disabled', true);
                $('#route_id').html('<option value="">Select Route</option>').prop('disabled', true);

                if (country_id != '') {
                    $.ajax({
                        url: 'fetch_state.php',
                        type: 'POST',
                        data: {
                            country_id: country_id,
                            // company_id: company_id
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
                //var company_id = $('#company_id').val();

                // Reset city dropdown
                $('#city_id').html('<option value="">Select City</option>').prop('disabled', true);

                if (state_id != '') {
                    $.ajax({
                        url: 'fetch_city.php',
                        type: 'POST',
                        data: {
                            state_id: state_id,
                            country_id: country_id,
                            // company_id: company_id
                        },
                        success: function(response) {
                            $('#city_id').html(response);
                            $('#city_id').prop('disabled', false); // Enable city dropdown after loading
                        }
                    });
                }
            });

            $('#city_id').change(function() {
                var city_id = $(this).val();
                //var company_id = $('#company_id').val();

                $('#route_id').html('<option value="">Select Route</option>').prop('disabled', true);

                if (city_id != '') {
                    $.ajax({
                        url: 'fetch_routes.php',
                        type: 'POST',
                        data: {
                            city_id: city_id,
                            // company_id: company_id
                        },
                        success: function(response) {
                            $('#route_id').html(response);
                            $('#route_id').prop('disabled', false);
                        }
                    });
                }
            });
        });
    </script>

    <!-- script for company to wherehouse selected  -->
    <script>
        $(document).ready(function() {
            $("#company_id").change(function() {
                var companyId = $('#company_id').val();
                $("#warehouse_id").html('<option value="0">Select Warehouse</option>');

                $.ajax({
                    url: "ajax_prodact_stock_add.php",
                    type: "POST",
                    data: {
                        company_id: companyId
                    },
                    success: function(response) {
                        // console.log(response);
                        $("#warehouse_id").html(response);
                    }
                });
            });
            <?php if ($_REQUEST['mode'] != "dispatch_order_stock") { ?>
                if ($('#company_id').val() !== "") {
                    $("#company_id").trigger("change");
                }
            <?php } ?>
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#product_category_id').change(function() {

                var category_id = $('#product_category_id').val();

                $("#product_id").empty();
                $("#product_id").html('<option value="0">Select Product</option>');
                $('#product_varian_id').empty();
                $('#product_varian_id').html('<option value="" selected disabled>Select Product Variant</option>');

                if (category_id) {
                    $.ajax({
                        url: 'ajax_prodact_stock_add.php',
                        type: 'POST',
                        data: {
                            category_id: category_id,
                        },
                        success: function(response) {
                            // console.log(response);
                            $('#product_sub_category_id').html(response);
                        }
                    });
                } else {
                    $('#product_sub_category_id').html('<option value="" selected disabled>Select Product Sub Catalogue</option>');
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#product_sub_category_id').change(function() {

                var category_id = $('#product_category_id').val();
                var subcategory_id = $('#product_sub_category_id').val();

                if (category_id && subcategory_id) {
                    $.ajax({
                        url: 'ajax_prodact_stock_add.php',
                        type: 'POST',
                        data: {
                            category_id: category_id,
                            subcategory_id: subcategory_id
                        },
                        success: function(response) {
                            // console.log(response);
                            $('#product_id').html(response);
                        }
                    });
                } else {
                    $('#product_id').html('<option value="" selected disabled>Select Product</option>');
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#product_id').change(function() {
                var product_id = $(this).val();
                if (product_id) {
                    $.ajax({
                        url: 'ajax_prodact_stock_add.php', // Create this PHP file to fetch variants dynamically
                        type: 'POST',
                        data: {
                            product_id: product_id
                        },
                        success: function(response) {
                            // console.log(response);
                            $('#product_varian_id').html(response);
                        }
                    });
                } else {
                    $('#product_varian_id').html('<option value="" selected disabled>Select Product Variant</option>');
                }
            });
        });
    </script>

    <script>
        $("#btn_submit_next").click(function(e) {
            e.preventDefault();

            var company_id = $("#company_id").val().trim();
            var warehouse_id = $("#warehouse_id").val().trim();
            var category_id = $("#product_category_id").val().trim();
            var subcategory_id = $("#product_sub_category_id").val().trim();
            var product_id = $("#product_id").val().trim();
            var product_v_id = $("#product_varian_id").val().trim();
            var qty = $("#qty").val().trim();
            var add_stock_date = $("#date").val().trim();
            var remark = $("#remark").val().trim();

            // Validation checks
            if (company_id === "" || warehouse_id === "" || category_id === "" || subcategory_id === "" ||
                product_id === "" || product_v_id === "" || qty === "" || add_stock_date === "") {
                $("#validationForm").addClass("was-validated");
                $(company_id).addClass("is-invalid");
                $(warehouse_id).addClass("is-invalid");
                $(category_id).addClass("is-invalid");
                $(subcategory_id).addClass("is-invalid");
                $(product_id).addClass("is-invalid");
                $(product_v_id).addClass("is-invalid");
                $(qty).addClass("is-invalid");
                $(add_stock_date).addClass("is-invalid");
                $(remark).addClass("is-invalid");
                return;
            } else {
                $("#validationForm").addClass("was-validated");
                $(company_id).removeClass("is-invalid");
                $(warehouse_id).removeClass("is-invalid");
                $(category_id).removeClass("is-invalid");
                $(subcategory_id).removeClass("is-invalid");
                $(product_id).removeClass("is-invalid");
                $(product_v_id).removeClass("is-invalid");
                $(qty).removeClass("is-invalid");
                $(add_stock_date).removeClass("is-invalid");
                $(remark).removeClass("is-invalid");
            }

            $.ajax({
                url: "ajax_add_product_stock.php",
                type: "POST",
                data: {
                    action: 'btn_submit_next',
                    company_id: company_id,
                    warehouse_id: warehouse_id,
                    category_id: category_id,
                    subcategory_id: subcategory_id,
                    product_id: product_id,
                    product_v_id: product_v_id,
                    qty: qty,
                    add_stock_date: add_stock_date,
                    remark: remark
                },
                success: function(response) {
                    console.log(response);

                    if (response === "success") {
                        Swal.fire({
                            title: 'Good job!',
                            text: 'Record Added Successfully!',
                            icon: 'success',
                            confirmButtonText: 'OK',
                            customClass: {
                                confirmButton: 'btn btn-success w-xs me-2 mt-2'
                            },
                            buttonsStyling: false
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $("#product_id").val("");
                                $("#product_varian_id").val("");
                                $("#qty").val("");
                                $("#remark").val("");
                            }
                        });
                    } else {
                        Swal.fire("Error!", "Error saving data. Try again.", "error");
                    }
                },
                error: function(xhr, status, error) {
                    console.error(error);
                    Swal.fire("Error!", "An unexpected error occurred.", "error");
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $("#filter_category_id").change(function() {
                var filter_category_id = $('#filter_category_id').val();
                var filter_subcategory_id_selacted = "<?php echo $_POST['subcategory_id'] ?>";
                $("#filter_subcategory_id").html('<option value="0">Select Product Sub Catalogue</option>');

                $("#filter_product_id").empty();
                $("#filter_product_id").html('<option value="0">Select Product</option>');

                $.ajax({
                    url: "ajax_prodact_stock_add.php",
                    type: "POST",
                    data: {
                        category_id: filter_category_id,
                        filter_subcategory_id_selacted: filter_subcategory_id_selacted
                    },
                    success: function(response) {
                        // console.log(response);
                        $("#filter_subcategory_id").html(response);
                    }
                });
            });
            // var initialCategoryId = $('#filter_category_id').val();
            // if (initialCategoryId && initialCategoryId !== "0") {
            //     $("#filter_category_id").trigger('change');
            // }
        });
    </script>

    <script>
        $(document).ready(function() {
            $("#filter_subcategory_id").change(function() {
                var filter_category_id = $('#filter_category_id').val();
                var filter_subcategory_id = $('#filter_subcategory_id').val();
                // console.log("L1057", filter_subcategory_id);
                var filter_product_id_selacted = "<?php echo $_POST['product_id'] ?>";

                $("#filter_product_id").html('<option value="0">Select Product</option>');

                $.ajax({
                    url: "add_product_stock_filter.php",
                    type: "POST",
                    data: {
                        filter_category_id: filter_category_id,
                        filter_subcategory_id: filter_subcategory_id
                    },
                    success: function(response) {
                        // console.log(response);
                        $("#filter_product_id").html(response);


                    }
                });
            });
            // var initialCategoryId = $('#filter_category_id').val();
            // var initialSubCategoryId = $('.filter_subcategory_id option:selected').val();
            // // console.log("l1085", initialCategoryId);
            // // console.log("l1086", initialSubCategoryId);
            // if (initialCategoryId && initialCategoryId !== "0") {
            //     $("#filter_subcategory_id").trigger('change');
            // }
        });
    </script>


</body>

</html>