<?php
include('root/config.php');
$page_nmadd = " View Product Stock ";

$page_nm = "View Product Stock";
$pageUrl = "view_product_stock.php";
$tableName = "product_stock";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_INVENTORY;
$sub_menu_id = VIEW_PRODUCT_STOCK_SUB_MENU;

if (!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == false && $_REQUEST['mode'] == 'add') {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == false && $_REQUEST['mode'] == 'edit') {
    $ai_core->aiGoPage("404.php");
}


$searchRequired = ['company_id' => 'company_id', 'warehouse_id' => 'warehouse_id'];
$searchData = false;
// $qry = "SELECT * FROM tbl_product p, tbl_product_pricing pp WHERE p.id = pp.product_id";
// $qry = "SELECT *, SUM(qty) AS total_qty FROM $tableName WHERE 1=1";
// $qry = 'SELECT *, SUM(ps.qty) AS total_qty, ps.product_id AS stock_product_id FROM product_pricing pp JOIN product_stock ps ON pp.product_id = ps.product_id WHERE 1=1';
$qry = 'SELECT 
            *,
            ps.product_id AS stock_product_id, 
            ps.product_varian_id, 
            pp.product_code, 
            pp.price, 
            SUM(ps.qty) AS total_qty 
        FROM 
            product_pricing pp 
        JOIN 
            product_stock ps 
        ON 
            pp.product_id = ps.product_id 
        AND 
            pp.variant_id = ps.product_varian_id 
        WHERE 1=1';


//  Filter 
$where = [];
// Company Vice 
if (!empty($_POST['company_id'])) {
    unset($searchRequired['company_id']);
    $company_id = (int)$_POST['company_id'];
    $qry .= ' AND ps.company_id = ' . $company_id;
}

// Categroy Vice 
if (!empty($_POST['category_id'])) {
    // unset($searchRequired['category_id']);
    $category_id = (int)$_POST['category_id'];
    $qry .= ' AND ps.category_id = ' . $category_id;
}

// subcategory_id 
if (!empty($_POST['subcategory_id'])) {
    // unset($searchRequired['subcategory_id']);
    $subcategory_id = (int)$_POST['subcategory_id'];
    $qry .= ' AND ps.subcategory_id = ' . $subcategory_id;
}

// brand_id
if (!empty($_POST['product_id'])) {
    // unset($searchRequired['brand_id']);
    $product_id = (int)$_POST['product_id'];
    $qry .= ' AND ps.product_id = ' . $product_id;
}

// product_name
if (!empty($_POST['product_code'])) {
    // unset($searchRequired['product_name']);
    $product_code = $_POST['product_code'];
    $qry .= ' AND  pp.product_code LIKE "%' . $product_code . '%"';
}

// warehouse_id
if (!empty($_POST['warehouse_id'])) {
    unset($searchRequired['warehouse_id']);
    $warehouse_id = (int)$_POST['warehouse_id'];
    $qry .= '  AND ps.warehouse_id = ' . $warehouse_id . ' AND ps.is_deleted="No" GROUP BY ps.product_id, ps.product_varian_id, pp.product_code, pp.price';
}

$result = [];

// echo $qry;
// exit;

if (count($searchRequired) == 0) {

    $result = $ai_db->aiGetQueryObj($qry);
    // echo "<pre>";
    // print_r($result);
    // echo "</pre>";
    // exit;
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
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">

                                <div class="card-header">
                                    <h6 class="card-title mb-0"> <?php echo $page_nm; ?> Filter </h6>
                                </div>
                                <div class="card-body">
                                    <form method="POST" class="mb-3">
                                        <div class="row align-items-end g-2">
                                            <!-- Company Filter -->
                                            <div class="col-md-3">
                                                <label for="company_id" class="form-label fw-bold">Select Company</label>
                                                <select name="company_id" id="company_id" class="form-select">
                                                    <option value="">Select Company</option>
                                                    <?php
                                                    $companyQuery = "SELECT id, company_name FROM company";
                                                    $companyResult = $ai_db->aiGetQueryObj($companyQuery);
                                                    foreach ($companyResult as $company) {
                                                        $selected = (isset($_POST["company_id"]) && $_POST["company_id"] == $company->id) ? "selected" : "";
                                                        echo "<option value='{$company->id}' {$selected}>{$company->company_name}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label fw-bold">Select Warehouse</label>
                                                <select class="form-select" id="filter_warehouse_id" name="warehouse_id">
                                                    <option value="">Select Warehouse</option>
                                                    <?php
                                                    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

                                                        $qrys = "SELECT * FROM warehouse WHERE company_id = '" . $_POST["company_id"] . "' ORDER BY id DESC";
                                                        $rows = $ai_db->aiGetQueryObj($qrys);
                                                        foreach ($rows as $mcrow) {
                                                    ?>
                                                            <option <?php if ($_POST["warehouse_id"] == $mcrow->id) {
                                                                    ?> selected
                                                                <?php }
                                                                ?> value="<?php echo $mcrow->id;
                                                                            ?>">
                                                                <?php echo $mcrow->warehouse_name;
                                                                ?>
                                                            </option>
                                                    <?php }
                                                    }
                                                    ?>
                                                </select>
                                                <div class="invalid-feedback">Please Select The Warehouse Name</div>
                                            </div>

                                            <!-- Category Filter -->
                                            <div class="col-md-3">
                                                <label for="category_id" class="form-label fw-bold">Select Category</label>
                                                <select name="category_id" id="filter_category_id" class="form-select">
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
                                            <div class="col-md-3">
                                                <label for="subcategory_id" class="form-label fw-bold">Select Subcategory</label>
                                                <select name="subcategory_id" id="filter_subcategory_id" class="form-select">
                                                    <option value="">Select Sub Category</option>
                                                    <?php
                                                    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                                                        $subcategoryQuery = "SELECT id, subcategory_name FROM product_subcategory WHERE category_id='" . $_POST["category_id"] . "' AND status = 'Active' AND is_deleted='No'";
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
                                            <div class="col-md-3">
                                                <label for="brand_id" class="form-label fw-bold">Select Product</label>
                                                <select name="product_id" id="filter_product_id" class="form-select">
                                                    <option value="">Select Products</option>
                                                    <?php
                                                    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                                                        $brandQuery = "SELECT id, product_name FROM product WHERE category_id='" . $_POST["category_id"] . "' AND subcategory_id='" . $_POST["subcategory_id"] . "' AND status = 'Active' AND is_deleted='No'";
                                                        $brandResult = $ai_db->aiGetQueryObj($brandQuery);
                                                        foreach ($brandResult as $brand) {
                                                            $selected = (isset($_POST["product_id"]) && $_POST["product_id"] == $brand->id) ? "selected" : "";
                                                            echo "<option value='{$brand->id}' {$selected}>{$brand->product_name}</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <!-- Product Name Filter -->
                                            <div class="col-md-3">
                                                <label for="product_code" class="form-label fw-bold">Product Code</label>
                                                <input type="text" name="product_code" id="product_code" class="form-control"
                                                    placeholder="Enter Product Code" value="<?php echo isset($_POST["product_code"]) ? $_POST["product_code"] : ""; ?>">
                                            </div>

                                            <div class="col-md-auto d-flex gap-2">
                                                <button type="submit" name="filter" class="btn btn-primary">
                                                    <i class="fas fa-filter"></i> Filter
                                                </button>
                                                <a href="view_product_stock" class="btn btn-secondary">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                </a>
                                                <!-- <button type="submit" name="export_excel" class="btn btn-success">
                                                    <i class="fas fa-file-excel"></i> Export to Excel
                                                </button> -->
                                            </div>

                                        </div>
                                    </form>
                                </div>
                                <div class="card-header">
                                    <h5 class="card-title mb-0"> <?php echo $page_nm; ?> </h5>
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
                                                            <th>Warehouse name</th>
                                                            <th>Category</th>
                                                            <th>Sub Category</th>
                                                            <th>Product Name </th>
                                                            <th>Product Code</th>
                                                            <th>Availble Product Stock Qty</th>
                                                            <th>Min Stock</th>
                                                            <th>Max Stock</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $counter = 1;
                                                        if (COUNT($result) > 0) {
                                                            // echo "<pre>";
                                                            // print_r($result);
                                                            // echo "</pre>";
                                                            // exit;
                                                            foreach ($result as $row) {
                                                                $category_id = $ai_core->aiGetValue("product", "category_id", "id", $row->product_id);
                                                                $subcategory_id =  $ai_core->aiGetValue("product", "subcategory_id", "id", $row->product_id);
                                                        ?>
                                                                <tr>
                                                                    <td><?php echo $counter++; ?></td>
                                                                    <td><?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?></td>
                                                                    <td><?php echo $ai_core->aiGetValue("warehouse", "warehouse_name", "id", $row->warehouse_id);  ?></td>
                                                                    <td><?php echo $ai_core->aiGetValue("product_category", "category_name", "id", $row->category_id); ?></td>
                                                                    <td><?php echo $ai_core->aiGetValue("product_subcategory", "subcategory_name", "id", $row->subcategory_id); ?></td>
                                                                    <?php $variant_id = $ai_core->aiGetValue("product_pricing", "variant_id", "variant_id", $row->variant_id); ?>
                                                                    <td><?php echo $ai_core->aiGetValue("product", "product_name", "id", $row->product_id) . ' - ' . $ai_core->aiGetValue("product_variant", "variant_name", "id", $variant_id); ?></td>
                                                                    <td><?php echo $ai_core->aiGetValue("product_pricing", "product_code", "variant_id", $row->variant_id); ?></td>
                                                                    <td><?php echo $row->total_qty; ?></td>
                                                                    <td
                                                                        <?php
                                                                        if ($row->total_qty < $row->min_stock) {
                                                                            echo "style='background-color:#ff0000;'";
                                                                        }
                                                                        // elseif ($row->total_qty < $row->min_stock) {
                                                                        //     echo "style='background-color:#66ff33;'";
                                                                        // } 
                                                                        else {
                                                                            echo "style='background-color:none;'";
                                                                        }
                                                                        ?>><?php echo $row->min_stock; ?></td>
                                                                    <td
                                                                        <?php
                                                                        if ($row->total_qty > $row->max_stock) {
                                                                            echo "style='background-color:#66ff33;'";
                                                                        }
                                                                        // elseif ($row->total_qty < $row->max_stock) {
                                                                        //     echo "style='background-color:#66ff33;'";
                                                                        // } 
                                                                        else {
                                                                            echo "style='background-color:none;'";
                                                                        }
                                                                        ?>><?php echo $row->max_stock; ?></td>
                                                                </tr>
                                                            <?php }
                                                        } else {
                                                            if (isset($_POST['company_id']) &&  isset($_POST['warehouse_id'])) {
                                                            ?>
                                                                <tr>
                                                                    <td colspan="10" class="text-center">No records found</td>
                                                                </tr>
                                                            <?php
                                                            } else {
                                                            ?>
                                                                <tr>
                                                                    <td colspan="10" class="text-center">Please Select Company Name And Warehouse Name Then Data Show</td>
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
        $(document).ready(function() {
            $("#company_id").change(function() {
                var companyId = $('#company_id').val();
                $("#filter_warehouse_id").html('<option value="0">Select Warehouse</option>');

                $.ajax({
                    url: "ajax_prodact_stock_add.php",
                    type: "POST",
                    data: {
                        company_id: companyId
                    },
                    success: function(response) {
                        // console.log(response);
                        $("#filter_warehouse_id").html(response);
                    }
                });
            });
            // if ($('#company_id').val() !== "") {
            //     $("#company_id").trigger("change");
            // }
        });
    </script>

    <script>
        $(document).ready(function() {
            $("#filter_category_id").change(function() {
                var filter_category_id = $('#filter_category_id').val();
                $("#filter_subcategory_id").html('<option value="0">Select Sub category</option>');

                $("#filter_product_id").empty();
                $("#filter_product_id").html('<option value="0">Select Product</option>');

                $.ajax({
                    url: "ajax_prodact_stock_add.php",
                    type: "POST",
                    data: {
                        category_id: filter_category_id
                    },
                    success: function(response) {
                        // console.log(response);
                        $("#filter_subcategory_id").html(response);
                    }
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $("#filter_subcategory_id").change(function() {
                var filter_category_id = $('#filter_category_id').val();
                var filter_subcategory_id = $('#filter_subcategory_id').val();

                $("#filter_product_id").html('<option value="0">Select Product</option>');

                $.ajax({
                    url: "add_product_stock_sub_category_filter.php",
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
        });
    </script>
</body>

</html>