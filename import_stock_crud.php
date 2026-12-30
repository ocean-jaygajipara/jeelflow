<?php
include('root/config.php');
$page_nm = "Import Product Stock";
$pageUrl = "import_stock_crud.php";
$imageUrl = "image/product_stock_excel/";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_INVENTORY;
$sub_menu_id = IMPORT_PRODUCT_STOCK_SUB_MENU;

if (!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == false) {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == false && $_REQUEST['mode'] == 'edit') {
    $ai_core->aiGoPage("404.php");
}

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;


if (isset($_POST['sammple_file_download'])) {
    $_SESSION['prodact_stock_filters'] = $_POST;
    header("Location: product_stock_excel_sample.php");
    exit();
}

if (isset($_POST['btn_submit'])) {
    $company_id = $_POST['company_id'];
    $warehouse_id = $_POST['warehouse_id'];
    $file_name = $_FILES['cover_image']['name'];

    try {

        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['cover_image']['tmp_name'];
            $spreadsheet = IOFactory::load($file_tmp);
            $sheet = $spreadsheet->getActiveSheet();
            $data = $sheet->toArray();

            $file_name_new = time() . "_" . $_FILES['cover_image']['name'];

            if (!file_exists($file_name_new)) {
                mkdir($imageUrl, 0777, true);
            }

            move_uploaded_file($file_tmp, $imageUrl . $file_name_new);

            foreach ($data as $index => $row) {
                // $isvalidate = true;
                if ($index == 0) continue; // Skip header

                $product_name = $row[1];
                $products = explode(" - ", $product_name);
                $new_product_name = $products[0];
                $new_product_variant = $products[1];
                $product_code = $row[2];
                $available_product = $row[3];
                $daily_production = $row[4];
                $add_stock_date = date("Y-m-d");


                $productCodeQuery = "SELECT * FROM product_pricing WHERE product_code = '" . $product_code . "'";
                $productCodeResult = $ai_db->aiGetQueryObj($productCodeQuery);

                if (count($productCodeResult) == 0) {
                    $product_id = 0;
                    $product_variant_id  = 0;
                } else {
                    $product_id = $productCodeResult[0]->product_id;
                    $product_variant_id  = $productCodeResult[0]->variant_id;
                }

                $productQuery = "SELECT * FROM product WHERE id = '" . $product_id . "'";
                $productResult = $ai_db->aiGetQueryObj($productQuery);

                if (count($productResult) == 0) {
                    $category_id = 0;
                    $subcategory_id  = 0;
                } else {
                    $category_id = $productResult[0]->category_id;
                    $subcategory_id  = $productResult[0]->subcategory_id;;
                }

                $remark = "Import Stock At " . date("Y-m-d");

                $query = "INSERT INTO product_stock SET 
                    company_id = '" . $company_id . "',
                    warehouse_id = '" . $warehouse_id . "',
                    category_id = '" . $category_id . "',
                    subcategory_id = '" . $subcategory_id . "',
                    product_id = '" . $product_id . "',
                    product_varian_id = '" . $product_variant_id . "',
                    qty = '" . $daily_production . "',
                    date ='" . $add_stock_date . "',
                    remark ='" . $remark . "',
                    is_deleted ='No'";
                $ai_db->aiQuery($query);
            }
            $ai_core->aiGoPage("?msg=1");
            header("Location:" . $pageUrl);
            exit();
        } else {
            echo 'Error: No file uploaded or there was an upload error.';
        }
    } catch (Exception $e) {
        die("Error processing file: " . $e->getMessage());
    }
}

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-image="img-1" data-sidebar-size="lg"
    data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light" data-theme-color="0">

<head>
    <meta charset="utf-8">
    <title>Ocean | <?php echo  $page_nm; ?></title>
    <meta name="" content="width=device-width, initial-scale=1.0">
    <meta content="  " name="">
    <meta content="" name="">
    <link rel="shortcut icon" href="image/ring.png">

    <!-- Fonts css load -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link id="fontsLink"
        href="https://fonts.googleapis.com/css2?family=Carlito:ital,wght@0,400;0,700;1,400;1,700&amp;display=swap"
        rel="stylesheet">

    <?php include("include/css.php"); ?>
</head>

<body>
    <div id="layout-wrapper">
        <div class="app-menu navbar-menu">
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

        <div class="vertical-overlay"></div>

        <div class="topbar-wrapper shadow">
            <div class="topbar-wrapper shadow">
                <div class="topbar-wrapper shadow">
                    <header id="page-topbar">
                        <div class="layout-width">
                            <div class="navbar-header">
                                <div class="d-flex">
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
                                    <h4 class="mb-sm-0 header-item page-title lh-base"><?php echo  $page_nm; ?></h4>
                                </div>
                                <?php include("include/header.php"); ?>
                            </div>
                        </div>
                    </header>
                </div>
            </div>
            <?php include("include/menu.php"); ?>
        </div>

        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="dashboard">Dashboard</a></li>
                                        <li class="breadcrumb-item"> <a class="" href="javascript:void(0)" data-bs-toggle="collapse" role="button"
                                                aria-expanded="false" aria-controls="Inventory"> <span>Product Master </span>
                                            </a></li>
                                        <li class="breadcrumb-item">
                                            <a href="javascript: void(0);"><?php echo  $page_nm; ?></a>
                                        </li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title mb-0"> <?php echo $page_nm; ?> </h4>
                            </div><br>
                            <div class="card-body">
                                <form id="validationForm" class="needs-validation" novalidate method="POST" enctype="multipart/form-data">

                                    <!-- Select Warehouse name -->
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label for="company_id" class="form-label fw-bold">Select Company <span style="color: red;">*</span></label>
                                            <select name="company_id" id="company_id" class="form-select" required>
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
                                            <div class="invalid-feedback">Please Select The Company Name</div>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Select Warehouse <span style="color: red;">*</span></label>
                                            <select class="form-select" id="warehouse_id" name="warehouse_id" required>
                                                <option value="">Select Warehouse</option>
                                                <?php
                                                $qrys = "SELECT * FROM warehouse ORDER BY id DESC";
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
                                                <?php } ?>
                                            </select>
                                            <div class="invalid-feedback">Please Select The Warehouse Name</div>
                                        </div>

                                        <!-- Excel File Import select Option -->
                                        <div class="col-md-4">
                                            <label for="file" class="form-label">Excel File
                                                <span style="color: red;">*</span></label>
                                            <input type="file" class="form-control" id="cover_image" name="cover_image" accept=".xls, .xlsx, .csv">
                                            <div class="invalid-feedback">Please upload the Excel file.</div>
                                        </div>

                                        <div class="col-md-12">
                                            <button style="display:none" type="submit" name="sammple_file_download" id="sammple_file_download" class="btn btn-success">Download Sample File</button>
                                            <button class="btn btn-primary" type="submit" name="btn_submit">Submit</button>
                                        </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php include("include/footer.php"); ?>
        </div>
    </div>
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
        $('#warehouse_id').change(function() {
            var warehouse_id = $('#warehouse_id').val().trim();
            var company_id = $('#company_id').val().trim();
            if (warehouse_id != '' && company_id != '') {
                $('#sammple_file_download').show();
            } else {
                $('#sammple_file_download').hide();
            }
        });
    </script>
</body>

</html>