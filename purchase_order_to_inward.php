<?php
include('root/config.php');

$page_nm = "Inward";
$pageUrl = "purchase_order_to_inward";
$imageUrl = "";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_PURCHASE;
$sub_menu_id = INWARD_SUB_MENU;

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
        $customer_name_id = $_POST['customer_name_id'];
        $person_name_id = $_POST['person_name_id'];
        $phone = $_POST['phone'];
        $gst_no = $_POST['gst_no'];
        $address = $_POST['address'];
        $inward_no = $_POST['inward_no'];
        $order_no = $_POST['order_no'];
        $inward_date = $_POST['inward_date'];
        $expected_date = $_POST['expected_date'];
        $transport_by_id = $_POST['transport_by_id'];
        $transport_detail_id = $_POST['transport_detail_id'];
        $warehouse_id = $_POST['warehouse_id'];
        $term_condition_edit = $_POST['term_condition_edit'];
        $regards = $_POST['regards'];
        $note = $_POST['note'];
        $created_at = date('Y-m-d H:i:s');
        $updated_at = date('Y-m-d H:i:s');

        if ($_POST['id'] != '' && $_POST['mode'] == 'po_to_inward') {
            $query1 = "INSERT INTO purchase_inward SET 
                company_id = '$company_id',
                customer_name_id = '$customer_name_id',
                person_name_id = '$person_name_id',
                phone = '$phone',
                gst_no = '$gst_no',
                order_no = '$order_no',
                address = '$address',
                inward_no = '$inward_no',
                inward_date = '$inward_date',
                expected_date = '$expected_date',
                transport_by_id = '$transport_by_id',
                transport_detail_id = '$transport_detail_id',
                warehouse_id = '$warehouse_id',
                term_condition_edit = '$term_condition_edit',
                is_deleted = 'No',
                created_at = ' $created_at ',
                updated_at = ' $updated_at ',
                regards = '$regards',
                note = '$note'";
            $ai_db->aiQuery($query1);

            $lastOrderId = $ai_db->aiLastInsert();

            if (!empty($lastOrderId)) {
                $new_prodact_varient_id = $_POST['new_prodact_varient_id'];
                $count = count($new_prodact_varient_id);
                $inward_qty_check = 0;
                $new_quantity_chceck = 0;

                for ($i = 0; $i < $count; $i++) {
                    $tbl_sales_order_products_id = @$_POST['tbl_sales_order_products_id'][$i];
                    $new_prodact_id = @$_POST['new_prodact_id'][$i];
                    $new_prodact_varient_id = @$_POST['new_prodact_varient_id'][$i];
                    $new_prodact_code = @$_POST['new_prodact_code'][$i];
                    $new_product_description = @$_POST['new_product_description'][$i];
                    $new_unit = @$_POST['new_unit'][$i];
                    $new_quantity = @$_POST['new_quantity'][$i];
                    $new_availableqty = @$_POST['new_availableqty'][$i];
                    $inward_qty = @$_POST['inward_qty'][$i];

                    $Qurty_inward = "INSERT INTO purchase_inward_products SET 
                        purchase_inword_id='" . $lastOrderId . "',
                        new_prodact_id='" . $new_prodact_id . "',   
                        new_prodact_varient_id='" . $new_prodact_varient_id . "',
                        new_prodact_code='" . $new_prodact_code . "',   
                        new_product_description='" . $new_product_description . "',
                        new_unit='" . $new_unit . "',   
                        new_quantity='" . $new_quantity . "',   
                        new_availableqty='" . $new_availableqty . "',   
                        inward_qty='" . $inward_qty . "',   
                        created_at = ' " . $created_at . " ',
                        updated_at = '" .  $updated_at . "'";
                    $Query_row = $ai_db->aiQuery($Qurty_inward);

                    if ($Query_row == true) {

                        $qry12 = "SELECT * FROM product WHERE id=" . $new_prodact_id;
                        $row12 = $ai_db->aiGetQueryObj($qry12);

                        $new_category_id = $row12[0]->category_id;
                        $new_subcategory_id = $row12[0]->subcategory_id;

                        $add_qry = "INSERT INTO product_stock SET  
                            company_id='" . $company_id . "',	   
                            warehouse_id ='" . $warehouse_id . "',
                            category_id ='" . $new_category_id . "',
                            subcategory_id ='" . $new_subcategory_id . "',
                            product_id ='" . $new_prodact_id . "',
                            qty ='" . $inward_qty . "',
                            remark ='Inward Added of Inward No. - " . $inward_no . "',
                            product_varian_id ='" . $new_prodact_varient_id . "',
                            purchase_inward_id='" . $lastOrderId . "',
                            remove_order_id='" . $tbl_sales_order_products_id . "',
                            date ='" . $created_at . "',
                            is_deleted = 'No'";
                        $row_add = $ai_db->aiQuery($add_qry);
                    }
                    $inward_qty_check += (int)$inward_qty;
                }

                $qrys_order_prodact = "SELECT id,sales_management_id,remaining_quantity FROM sales_management_items WHERE sales_management_id='" . $_REQUEST['id'] . "'";
                $result_order_prodact = $ai_db->aiGetQueryObj($qrys_order_prodact);

                foreach ($result_order_prodact  as $row_order_prodact) {
                    $new_quantity_chceck += (int)$row_order_prodact->remaining_quantity;
                }

                if ($inward_qty_check == $new_quantity_chceck) {
                    $editqry2 = "UPDATE sales_management SET 
                                status='22'
                                WHERE id=" . $id;
                    $ai_db->aiQuery($editqry2);
                } elseif ($inward_qty_check < $new_quantity_chceck) {
                    $editqry2 = "UPDATE sales_management SET 
                                status ='21'
                                WHERE id=" . $id;
                    $ai_db->aiQuery($editqry2);
                } else {
                }

                if (!empty($lastOrderId)) {
                    for ($j = 0; $j < $count; $j++) {
                        $tbl_sales_order_products_id = @$_POST['tbl_sales_order_products_id'][$j];
                        $new_quantity = @$_POST['new_quantity'][$j];
                        $inward_qty = @$_POST['inward_qty'][$j];

                        $reming_qty_edit_new = $new_quantity - $inward_qty;

                        $reming_qty_edit = "UPDATE sales_management_items SET 
                                    remaining_quantity='" . $reming_qty_edit_new . "'
                                    WHERE id='" . $tbl_sales_order_products_id . "'";
                        $ai_db->aiQuery($reming_qty_edit);
                    }
                }
            }
            $ai_core->aiGoPage($pageUrl . "?msg=1");
        }
    }

    //delete record
    if ($_GET['mode'] == 'delete' && $id != '') {

        $qry = "SELECT * FROM purchase_inward WHERE id=" . $id;
        $rowdelate = $ai_db->aiGetQueryObj($qry);

        $new_order_no = $rowdelate[0]->order_no;

        if (!empty($new_order_no)) {
            $qry = "SELECT * FROM purchase_inward WHERE order_no='" . $new_order_no . "' AND is_deleted='No'";
            $row = $ai_db->aiGetQueryObj($qry);

            $new_order_no_count = COUNT($row);

            if ($new_order_no_count == 1) {
                $editqry2 = "UPDATE sales_management SET 
                                status='19'
                                WHERE sales_management_no='" . $new_order_no . "'";
                $ai_db->aiQuery($editqry2);
            } else {
                $editqry2 = "UPDATE sales_management SET 
                                status='21'
                                WHERE sales_management_no='" . $new_order_no . "'";
                $ai_db->aiQuery($editqry2);
            }
        }
        $new_inward_order_id = [];
        $new_inward_order_qty = [];

        $qry2 = "SELECT * FROM product_stock WHERE purchase_inward_id=" . $id;
        $rowdelate2 = $ai_db->aiGetQueryObj($qry2);

        foreach ($rowdelate2 as $rowmcdelate2) {
            $new_inward_order_id[] = $rowmcdelate2->remove_order_id;
            $new_inward_order_qty[] = abs($rowmcdelate2->qty);

            $new_inward_no = $ai_core->aiGetValue("purchase_inward", "inward_no", "id", $rowmcdelate2->purchase_inward_id);

            $add_qry = "INSERT INTO product_stock SET  
                            company_id='" . $rowmcdelate2->company_id . "',	   
                            warehouse_id ='" . $rowmcdelate2->warehouse_id . "',
                            category_id ='" . $rowmcdelate2->category_id . "',
                            subcategory_id ='" . $rowmcdelate2->subcategory_id . "',
                            product_id ='" . $rowmcdelate2->product_id . "',
                            qty ='-" . $rowmcdelate2->qty . "',
                            remark ='Inward Deleted of Inward No. - " . $new_inward_no . "',
                            product_varian_id ='" . $rowmcdelate2->product_varian_id . "',
                            purchase_inward_id='" . $rowmcdelate2->purchase_inward_id . "',
                            remove_order_id='" . $rowmcdelate2->remove_order_id . "',
                            date ='" . $rowmcdelate2->date . "',
                            is_deleted = 'No'";
            $row_add = $ai_db->aiQuery($add_qry);
        }

        for ($j = 0; $j < count($new_inward_order_id); $j++) {
            $n_inward_order_id = $new_inward_order_id[$j];
            $n_inward_order_qty = $new_inward_order_qty[$j];

            $qry_qty_plus = "SELECT * FROM sales_management_items WHERE id='" . $n_inward_order_id . "'";
            $row_qty_plus = $ai_db->aiGetQueryObj($qry_qty_plus);

            $n_qty = $row_qty_plus[0]->remaining_quantity + $n_inward_order_qty;

            $query2 = "UPDATE sales_management_items SET 
                                remaining_quantity='" . $n_qty . "'
                                WHERE id='" . $n_inward_order_id . "'";
            $ai_db->aiQuery($query2);
        }
        //record
        $qry_del_su = "UPDATE purchase_inward SET is_deleted='Yes' WHERE id=" . $id;
        $ai_db->aiQuery($qry_del_su);



        $ai_core->aiGoPage($pageUrl . "?msg=3");
    }
    //get data for edit
    if ($id != '') {
        $qry = "SELECT * FROM sales_management WHERE id=" . $id;
        $rowProducts = $ai_db->aiGetQueryObj($qry);
    }
} else {
    //select all record
    // $qry = "SELECT * FROM tbl_sales_dispatch";
    $qry = "SELECT i.*, COALESCE(SUM(d.inward_qty), 0) 
            AS total_inward_qty 
            FROM purchase_inward i 
            LEFT JOIN purchase_inward_products d 
            ON i.id = d.purchase_inword_id 
            WHERE i.is_deleted='No'  
            GROUP BY i.id";
    $result = $ai_db->aiGetQueryObj($qry);
}

if ($_REQUEST['mode'] == 'po_to_inward') {
    $inward_qty_no = "SELECT id,inward_no FROM purchase_inward ORDER BY id DESC";
    $inward_row_no = $ai_db->aiGetQueryObj($inward_qty_no);

    if (empty($inward_row_no[0]->inward_no)) {
        $new_inward_no = "inw-001";
    } else {
        $old_inward_no = $inward_row_no[0]->inward_no;
        $n = 4;
        $lastNCharacters = substr($old_inward_no, $n);
        $old_inward = $lastNCharacters;
        $inward_no = str_pad($old_inward + 1, 3, 0, STR_PAD_LEFT);
        $new_inward_no = 'inw-' . $inward_no;
    }
}

?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-image="img-1" data-sidebar-size="lg"
    data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light" data-theme-color="0">

<head>
    <meta charset="utf-8">
    <title>Ocean | <?php echo $page_nm; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content=" " name="description">
    <meta content="" name="author">
    <!-- App favicon -->
    <link rel="shortcut icon" href="image/ring.png">

    <!-- Fonts css load -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link id="fontsLink"
        href="https://fonts.googleapis.com/css2?family=Carlito:ital,wght@0,400;0,700;1,400;1,700&amp;display=swap"
        rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

    <!-- Layout config Js -->
    <?php include("include/css.php"); ?>
</head>

<body>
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
                        <i class="bx bx-chevrons-right"></i>
                        <i class="bx bx-chevrons-left"></i>
                    </button>
                </div>
            </div>

            <?php include("include/sidebar.php"); ?>
            <!-- Sidebar -->
        </div>
    </div>
    <!-- Left Sidebar End -->
    <!-- Vertical Overlay-->
    <div class="vertical-overlay"></div>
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
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                    <li class="breadcrumb-item"><a href="javascript:void(0)">Purchase</a></li>
                                    <li class="breadcrumb-item"><a href="purchase_order_to_inward">Inward</a></li>
                                    <?php
                                    if ($_GET['mode'] == 'add') {
                                    ?>
                                        <li class="breadcrumb-item active">Add <?php echo $page_nm; ?></li>
                                    <?php }
                                    if ($_GET['mode'] == 'po_to_inward') {
                                    ?>
                                        <li class="breadcrumb-item active">Add <?php echo $page_nm; ?></li>
                                    <?php } ?>

                                    <?php
                                    if ($_GET['mode'] == 'edit') {
                                    ?>
                                        <li class="breadcrumb-item active">Edit <?php echo $page_nm; ?></li>
                                    <?php } ?>
                                    <?php
                                    if ($_GET['mode'] == 'view') {
                                    ?>
                                        <li class="breadcrumb-item active"><?php echo $page_nm; ?></li>
                                    <?php } ?>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <?php if ($_REQUEST['mode'] != '') { ?>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body form-steps">
                                    <?php if (isset($_POST['warehouse_id'])) {
                                        $active_one_tab = "";
                                        $active_two_tab = "active";
                                        $add_stock_btn_link = "";
                                    } else {
                                        $active_one_tab = "active";
                                        $active_two_tab = "";
                                        $add_stock_btn_link = "";
                                    } ?>
                                    <form id="validationForm" class="validation-wizard row g-3 needs-validation" novalidate method="POST" enctype="multipart/form-data">

                                        <input type="hidden" name="mode" id="mode" value="<?php echo $_REQUEST['mode']; ?>" />
                                        <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>" />

                                        <div class="step-arrow-nav mb-4">
                                            <ul class="nav nav-pills custom-nav nav-justified" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link <?php echo $active_one_tab; ?>" id="steparrow-customer-info-tab"
                                                        data-bs-toggle="pill" data-bs-target="#steparrow-customer-info"
                                                        type="button" role="tab" aria-controls="steparrow-customer-info"
                                                        aria-selected="true">Customer Details</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link <?php echo $active_two_tab; ?>" id="steparrow-Quot-info-tab"
                                                        data-bs-toggle="pill" data-bs-target="#steparrow-Quot-info"
                                                        type="button" role="tab" aria-controls="steparrow-Quot-info"
                                                        aria-selected="false">Order Details</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="steparrow-remark-info-tab"
                                                        data-bs-toggle="pill" data-bs-target="#steparrow-remark-info"
                                                        type="button" role="tab" aria-controls="steparrow-remark-info"
                                                        aria-selected="false">Remarks</button>
                                                </li>
                                            </ul>
                                        </div>

                                        <div class="tab-content">
                                            <div class="tab-pane fade show <?php echo $active_one_tab; ?>" id="steparrow-customer-info"
                                                role="tabpanel" aria-labelledby="steparrow-customer-info-tab">
                                                <div>
                                                    <div class="card-body">
                                                        <div class="row g-3 needs-validation">
                                                            <div class="col-md-4">
                                                                <label class="form-label">Company <span style="color: red;">*</span></label>
                                                                <?php
                                                                $qrys = "SELECT * FROM company  WHERE is_deleted='No' ORDER BY id ASC";
                                                                $rows = $ai_db->aiGetQueryObj($qrys);
                                                                $singleCompany = (count($rows) === 1) ? $rows[0] : null;
                                                                $selectedCompanyID = isset($rowProducts[0]->company_id) ? $rowProducts[0]->company_id : '';
                                                                $isDisabled = ($_REQUEST['mode'] == "view" || $singleCompany) ? 'disabled' : '';
                                                                $isDisabled = ($_REQUEST['mode'] == "po_to_inward" || $singleCompany) ? 'disabled' : '';
                                                                ?>
                                                                <select class="form-select" id="company_id" name="company_id" required <?= $isDisabled; ?>>
                                                                    <option value="">Select Company</option>
                                                                    <?php foreach ($rows as $mcrow) {
                                                                        $selected = (($selectedCompanyID == $mcrow->id) || ($singleCompany && $singleCompany->id == $mcrow->id)) ? 'selected' : '';
                                                                    ?>
                                                                        <option value="<?= $mcrow->id; ?>" <?= $selected; ?>><?= $mcrow->company_name; ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                                <div class="invalid-feedback">Please select a Company</div>
                                                            </div>


                                                            <div class="col-md-4">
                                                                <label for="customer_name_id" class="form-label">Select Customer <span style="color: red;">*</span></label>
                                                                <select class="form-select" id="customer_name_id" name="customer_name_id" required <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>
                                                                    <?= ($_REQUEST['mode'] == "po_to_inward") ? 'disabled' : ''; ?>>
                                                                    <option value="">Select Customer</option>
                                                                    <?php
                                                                    $qrys = "SELECT * FROM customer  WHERE is_deleted='No'ORDER BY id ASC";
                                                                    $rows = $ai_db->aiGetQueryObj($qrys);
                                                                    foreach ($rows as $mcrow) {
                                                                        $selected = ($rowProducts[0]->customer_id == $mcrow->id) ? 'selected' : '';
                                                                    ?>
                                                                        <option value="<?= $mcrow->id; ?>" <?= $selected; ?>><?= $mcrow->customer_name; ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>

                                                            <?php
                                                            if ($_REQUEST['mode'] == "po_to_inward") {
                                                                $qrys = "SELECT * FROM customer WHERE id='" . $rowProducts[0]->customer_id . "' ORDER BY id ASC";
                                                                $rows = $ai_db->aiGetQueryObj($qrys);
                                                                $person_name = $rows[0]->contact_person_name;
                                                                $person_name_id = $rows[0]->id;
                                                            }
                                                            ?>


                                                            <div class="col-md-4">
                                                                <label for="person_name_id" class="form-label">Company Name (Person Name) <span style="color: red;">*</span></label>
                                                                <input type="hidden" class="form-control" id="person_name_id" name="person_name_id" placeholder="Enter company name"
                                                                    value="<?= isset($person_name_id) ? $person_name_id : ''; ?>"
                                                                    <?= ($_REQUEST['mode'] == "po_to_inward") ? 'disabled' : ''; ?>>
                                                                <input type="text" class="form-control" id="person_name" name="person_name" placeholder="Enter company name"
                                                                    value="<?= isset($person_name) ? $person_name : ''; ?>"
                                                                    <?= ($_REQUEST['mode'] == "po_to_inward") ? 'disabled' : ''; ?>>
                                                            </div>


                                                            <div class="col-md-4">
                                                                <label for="phone" class="form-label">Phone</label>
                                                                <input type="number" class="form-control" id="phone" name="phone" placeholder="Enter Phone Number"
                                                                    value="<?= isset($rowProducts[0]->phone) ? $rowProducts[0]->phone : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>
                                                                    <?= ($_REQUEST['mode'] == "po_to_inward") ? 'disabled' : ''; ?>>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="gst_no" class="form-label">GST No</label>
                                                                <input type="text" class="form-control" id="gst_no" name="gst_no" placeholder="Enter GST NO"
                                                                    value="<?= isset($rowProducts[0]->gst_no) ? $rowProducts[0]->gst_no : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>
                                                                    <?= ($_REQUEST['mode'] == "po_to_inward") ? 'disabled' : ''; ?>>
                                                            </div>


                                                            <input type="hidden" class="form-control" id="order_no" name="order_no" value="<?= isset($rowProducts[0]->sales_management_no) ? $rowProducts[0]->sales_management_no : '0'; ?>">

                                                            <div class="col-md-4">
                                                                <label for="address" class="form-label">Address</label>
                                                                <textarea class="form-control" id="address" name="address" placeholder="Enter address" rows="1" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>
                                                                    <?= ($_REQUEST['mode'] == "po_to_inward") ? 'disabled' : ''; ?>><?= isset($rowProducts[0]->address) ? $rowProducts[0]->address : ''; ?></textarea>
                                                            </div>



                                                        </div>
                                                        <div class="row g-3 needs-validation mt-2">
                                                            <div class="col-md-4">
                                                                <label for="inward_no" class="form-label">Inward No. <span style="color: red;">*</span></label>
                                                                <input type="text" class="form-control" id="inward_no" name="inward_no" disabled required value="<?php if ($_SERVER["REQUEST_METHOD"] == "POST") {
                                                                                                                                                                        echo $_POST['inward_no'];
                                                                                                                                                                    } else {
                                                                                                                                                                        echo $new_inward_no;
                                                                                                                                                                    } ?>" placeholder="Enter Inward No.">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="inward_date" class="form-label">Inward Date <span style="color: red;">*</span></label>
                                                                <input type="date" class="form-control" id="inward_date" name="inward_date" required
                                                                    value="<?= isset($row_edit[0]->inward_date) ? $row_edit[0]->inward_date : date('Y-m-d'); ?>"
                                                                    <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="expected_date" class="form-label">Expected Inward Date </label>
                                                                <input type="date" class="form-control" id="expected_date" name="expected_date" required
                                                                    value="<?= isset($row_edit[0]->expected_date) ? $row_edit[0]->expected_date : (isset($rowProducts[0]->expected_dispatch_date) ? $rowProducts[0]->expected_dispatch_date : date('Y-m-d', strtotime('+7 days'))); ?>"
                                                                    <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="transport_by_id" class="form-label">Transport by </label>
                                                                <select class="form-select" id="transport_by_id" name="transport_by_id" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                                    <option value="">Select Transport by</option>
                                                                    <?php
                                                                    $qrys = "SELECT * FROM transport ORDER BY id ASC";
                                                                    $rows = $ai_db->aiGetQueryObj($qrys);
                                                                    foreach ($rows as $mcrow) {
                                                                    ?>
                                                                        <option
                                                                            <?php if ($row_edit[0]->transport_by_id == $mcrow->id) { ?>
                                                                            selected <?php } elseif ($rowProducts[0]->transport_by == $mcrow->id) {
                                                                                        echo "selected";
                                                                                    } ?>
                                                                            value="<?php echo $mcrow->id; ?>">
                                                                            <?php echo $mcrow->transport_name; ?>
                                                                        </option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="transport_detail_id" class="form-label">Transporter Details </label>
                                                                <select class="form-select" id="transport_detail_id" name="transport_detail_id" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                                    <option value="">Select Transporter Details</option>
                                                                    <?php
                                                                    $qrys = "SELECT * FROM transporter_detail where status = 'Active' ORDER BY id DESC";
                                                                    $rows = $ai_db->aiGetQueryObj($qrys);
                                                                    foreach ($rows as $mcrow) {
                                                                    ?>
                                                                        <option
                                                                            <?php if ($row_edit[0]->transport_detail_id == $mcrow->id) { ?>
                                                                            selected <?php } elseif ($rowProducts[0]->transport_detail == $mcrow->id) {
                                                                                        echo "selected";
                                                                                    } ?>
                                                                            value="<?php echo $mcrow->id; ?>">
                                                                            <?php echo $mcrow->transporter_name; ?>
                                                                        </option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="warehouse_id" class="form-label">Warehouse <span style="color: red;">*</span></label>
                                                                <select class="form-select" id="warehouse_id" name="warehouse_id" required <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                                    <option value="">Select Warehouse</option>
                                                                    <?php
                                                                    $qrys = "SELECT * FROM warehouse WHERE company_id='" . $rowProducts[0]->company_id . "'  ORDER BY id ASC";
                                                                    $rows = $ai_db->aiGetQueryObj($qrys);
                                                                    foreach ($rows as $mcrow) {
                                                                        $selected = ($_POST['warehouse_id'] == $mcrow->id) ? 'selected' : '';

                                                                    ?>
                                                                        <option value="<?= $mcrow->id; ?>" <?= $selected; ?>><?= $mcrow->warehouse_name; ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-start gap-3 mt-4">
                                                    <button type="submit"
                                                        class="btn btn-success btn-label right ms-auto next_tab_wher">
                                                        <i class="ri-arrow-right-line label-icon align-middle fs-lg ms-2"></i> Go to Order Details</button>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade show <?php echo $active_two_tab; ?>" id="steparrow-Quot-info" role="tabpanel" aria-labelledby="steparrow-Quot-info-tab">
                                                <div class="table-responsive mt-4">
                                                    <table class="table table-bordered table-hover">
                                                        <thead class="thead-light">
                                                            <tr>
                                                                <th scope="col">No</th>
                                                                <th scope="col">Product Name</th>
                                                                <th scope="col">Product Description</th>
                                                                <th scope="col">Unit</th>
                                                                <th scope="col">Order Remaining Qty</th>
                                                                <th scope="col">Available Qty</th>
                                                                <th scope="col">Inward Qty</th>
                                                                <th scope="col">Delete</th>
                                                                <th scope="col">Add Manual Stock</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="tableBody">
                                                            <?php
                                                            function calculateAvailableQty($ai_db, $company_id, $warehouse_id, $product_id, $product_v_id)
                                                            {
                                                                $new_qty_avalable = 0;

                                                                $qty = "SELECT * FROM product_stock WHERE company_id='" . $company_id . "' AND warehouse_id='" . $warehouse_id . "' AND product_id='" . $product_id . "' AND product_varian_id='" . $product_v_id . "' AND is_deleted='No'";
                                                                $row_qty = $ai_db->aiGetQueryObj($qty);

                                                                // echo $qty;

                                                                foreach ($row_qty as $mcrow_qty) {
                                                                    $new_qty_avalable += $mcrow_qty->qty;
                                                                }
                                                                return $new_qty_avalable;
                                                            }

                                                            $sales_order_id = $rowProducts[0]->id;
                                                            $qrys_view_order_prodact = "SELECT * FROM sales_management_items WHERE sales_management_id='" . $sales_order_id . "' AND remaining_quantity > 0";
                                                            $result_view_order_prodact = $ai_db->aiGetQueryObj($qrys_view_order_prodact);
                                                            $count = 1;
                                                            if (COUNT($result_view_order_prodact) > 0) {
                                                                foreach ($result_view_order_prodact as $view_order_row) {
                                                            ?>
                                                                    <tr>

                                                                        <td>
                                                                            <?php echo $count; ?>
                                                                            <input type="hidden" name="tbl_sales_order_products_id[]" id="tbl_sales_order_products_id" value="<?php echo $view_order_row->id; ?>">
                                                                        </td>
                                                                        <?php $prodact_varient_id = $ai_core->aiGetValue("product_pricing", "variant_id", "id", $view_order_row->product_price_id);
                                                                        ?>
                                                                        <td>
                                                                            <?php echo $view_order_row->product_name; ?>
                                                                            <input type="hidden" name="new_prodact_varient_id[]" id="new_prodact_varient_id" value="<?php echo $prodact_varient_id; ?>">
                                                                            <input type="hidden" name="new_prodact_id[]" id="new_prodact_varient_id" value="<?php echo $view_order_row->product_id; ?>">
                                                                            <input type="hidden" name="new_prodact_code[]" id="new_prodact_code" value="<?php echo $ai_core->aiGetValue("product_pricing", "product_code", "id", $view_order_row->product_price_id); ?>">
                                                                        </td>

                                                                        <td>
                                                                            <?php echo $view_order_row->product_description; ?>
                                                                            <input type="hidden" name="new_product_description[]" id="new_product_description" value="<?php echo $view_order_row->product_description; ?>">
                                                                        </td>
                                                                        <td>
                                                                            <?php echo $view_order_row->unit; ?>
                                                                            <input type="hidden" name="new_unit[]" id="new_unit" value="<?php echo $view_order_row->unit; ?>">
                                                                        </td>
                                                                        <td class="order_remaining">
                                                                            <?php echo $view_order_row->remaining_quantity; ?>
                                                                            <input type="hidden" class="new_quantity" name="new_quantity[]" id="new_quantity" value="<?php echo $view_order_row->remaining_quantity; ?>">
                                                                        </td>
                                                                        <!-- <td></td> -->
                                                                        <?php

                                                                        $total_quantity += $view_order_row->quantity;

                                                                        $warehouse_id = $_POST['warehouse_id'];
                                                                        $company_id = $_POST['company_id'];
                                                                        $product_id = $view_order_row->product_id;
                                                                        $product_v_id = $prodact_varient_id;
                                                                        $new_prodact_code = $ai_core->aiGetValue("product_pricing", "product_code", "id", $view_order_row->product_price_id);

                                                                        $calculateAvailableQty = calculateAvailableQty($ai_db, $company_id, $warehouse_id, $product_id, $product_v_id);
                                                                        ?>
                                                                        <td class="new_availableqty">
                                                                            <?php echo $calculateAvailableQty; ?>
                                                                            <input type="hidden" name="new_availableqty[]" id="new_availableqty" value="<?php echo $calculateAvailableQty; ?>">
                                                                        </td>
                                                                        <td><input type="text" value="<?php echo $view_order_row->remaining_quantity; ?>" class="form-control inward_qty" name="inward_qty[]" id="inward_qty" placeholder="Enter Dispach Qty" /></td>
                                                                        <td><button type="button" id="delate_order_dispach" class="btn btn-danger delate_order_dispach">x</button></td>
                                                                        <td><a href="add_product_stock?mode=dispatch_order_stock&product_price_id=<?php echo $view_order_row->product_price_id; ?>&warehouse_id=<?php echo $_POST['warehouse_id']; ?>" class="btn_add_pro_stock btn btn-success">Add Stock</a></td>
                                                                    </tr>
                                                            <?php
                                                                    $count++;
                                                                }
                                                            }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                    <!--end table-->
                                                </div>
                                                <div class="d-flex align-items-start gap-3 mt-4">
                                                    <button type="button" class="btn btn-light btn-label previestab"
                                                        data-previous="steparrow-Quot-info-tab" id="previestab"><i
                                                            class="ri-arrow-left-line label-icon align-middle fs-lg me-2"></i> Back to
                                                        Order Detail</button>
                                                    <button type="button" class="btn btn-success btn-label right ms-auto nexttab7 nexttab8" id="goToRemarkBtn"><i
                                                            class="ri-arrow-right-line label-icon align-middle fs-lg ms-2"></i>Go to Remark Details</button>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="steparrow-remark-info" role="tabpanel"
                                                aria-labelledby="steparrow-remark-info">
                                                <div class="container">
                                                    <div class="row">
                                                        <!-- First Terms & Condition Section -->
                                                        <div class="col-lg-6">
                                                            <div class="card mb-4">
                                                                <p>Term and Condition</p>
                                                                <textarea name="term_condition_edit" id="term_condition_edit"
                                                                    <?php if ($_REQUEST['mode'] == "view") { ?> disabled <?php } ?>>
                                                                    <?php echo isset($rowProducts[0]->term_and_condition) ? $rowProducts[0]->term_and_condition : ''; ?></textarea>
                                                                <!-- <div id="term_condition_edit" name="term_condition_edit"></div> -->
                                                            </div>
                                                        </div>
                                                        <!-- Second Terms & Condition Section -->
                                                        <div class="col-lg-6">
                                                            <div class="card mb-4">
                                                                <p>Regards</p>
                                                                <textarea name="regards" id="regards"
                                                                    <?php if ($_REQUEST['mode'] == "view") { ?>disabled
                                                                    <?php } ?>><?php echo isset($rowProducts[0]->regards) ? $rowProducts[0]->regards : ''; ?></textarea>
                                                                <!-- <div id="term_condition_edit" name="term_condition_edit" ></div> -->
                                                            </div>
                                                        </div>
                                                        <!-- Third Terms & Condition Section -->
                                                        <div class="col-lg-6">
                                                            <div class="card mb-4">
                                                                <p>Note</p>
                                                                <textarea name="note" id="note"
                                                                    <?php if ($_REQUEST['mode'] == "view") { ?>disabled
                                                                    <?php } ?>><?php echo isset($rowProducts[0]->notes) ? $rowProducts[0]->notes : ''; ?></textarea>
                                                                <!-- <div id="term_condition_edit" name="term_condition_edit" ></div> -->
                                                            </div>
                                                        </div>
                                                        <!-- Action Buttons Section -->
                                                        <div class="d-flex align-items-start gap-3 mt-4">
                                                            <button type="button" class="btn btn-light btn-label previestab"
                                                                data-previous="steparrow-Quot-item-info-tab" id="previestab2"><i
                                                                    class="ri-arrow-left-line label-icon align-middle fs-lg me-2"></i> Back to
                                                                Order Item Detail</button>
                                                            <button type="submit" class="btn btn-success btn-label right ms-auto"
                                                                name="btn_submit"><i
                                                                    class="ri-arrow-right-line label-icon align-middle fs-lg ms-2"></i>Go
                                                                to Submit Details</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </form>
                                    <!-- end card body -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- </div> -->
                <?php } else { ?>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <table id="example"
                                        class="table table-bordered dt-responsive nowrap align-middle mdl-data-table w-100">
                                        <thead>
                                            <tr>
                                                <!-- <th scope="col" style="width: 17.4px;" class="sorting sorting_asc" tabindex="0"
                                                    aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending" aria-label="
                                                                 : activate to sort column descending">
                                                    <div class="form-check">
                                                        <input class="form-check-input fs-base" type="checkbox" id="select_all"
                                                            value="">
                                                    </div>
                                                </th> -->
                                                <th>Sr no.</th>
                                                <th>Company Name</th>
                                                <th>Inward No.</th>
                                                <th>Order No</th>
                                                <th>Inward Qty</th>
                                                <th>Customer Name</th>
                                                <th>Team Person Name</th>
                                                <th>Inward Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $counter = 1;
                                            if (COUNT($result) > 0) {
                                                foreach ($result as $row) {
                                            ?>
                                                    <!-- <td><input class="form-check-input fs-base checkbox" type="checkbox" name="checked_id[]" id="checked_id" value="<?php //echo $row->id; 
                                                                                                                                                                            ?>"></td> -->
                                                    <td><?php echo $counter++; ?></td>
                                                    <td><?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?></td>
                                                    <td><?php echo $row->inward_no; ?></td>
                                                    <td><?php echo $row->order_no; ?></td>
                                                    <td class="text-end"><?php echo $row->total_inward_qty; ?></td>
                                                    <td><?php echo $ai_core->aiGetValue("customer", "customer_name", "id", $row->customer_name_id) . ' - ' . $ai_core->aiGetValue("customer", "contact_person_name", "id", $row->person_name_id); ?></td>
                                                    <td><?php echo $row->regards; ?></td>
                                                    <td><?php echo date("d-m-Y", strtotime($row->inward_date)); ?></td>
                                                    <td>
                                                        <?php if($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                            <a href="" data-url="?mode=delete&id=<?php echo $row->id; ?>" id="sa-warning" class="dropdown-item text-danger remove-item-btn">
                                                                <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i>
                                                            </a>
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
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- Footer Start -->
    <?php include("include/footer.php"); ?>
    <!-- end Footer -->
    </div>
    <!-- end main content-->

    <!-- Right Sidebar -->
    <div class="rightbar-overlay"></div>
    <!-- Vendor js -->
    <?php include("include/js.php"); ?>

    <script src="assets/js/pages/form-wizard.init.js"></script>
    <script src="assets/js/pages/invoice-create.init.js"></script>

    <script>
        $(document).ready(function() {
            $(".inward_qty").on("input", function() {
                let $row = $(this).closest("tr");
                let orderRemaining = parseInt($row.find(".order_remaining").text(), 10);
                let dispatchQty = parseInt($(this).val(), 10) || 0;

                if (dispatchQty > orderRemaining) {
                    // alert("Dispatch Qty cannot exceed Order Remaining Qty.");
                    Swal.fire({
                        title: 'Error!',
                        text: 'Inward Qty cannot exceed Order Remaining Qty!',
                        icon: 'error',
                        showCancelButton: false,
                        customClass: {
                            confirmButton: 'btn btn-success w-xs me-2 mt-2',
                        },
                        buttonsStyling: false,
                        showCloseButton: false
                    });
                    $(this).val(orderRemaining);
                }
            });
        });

        $(document).ready(function() {

            $("#goToRemarkBtn").click(function() {
                $('#steparrow-remark-info-tab').attr('class', 'nav-link active');
                $('#steparrow-remark-info').attr('class', 'active');
                $('#steparrow-Quot-info-tab').removeClass('active');
                $('#steparrow-Quot-info').removeClass('active');
            });

            // Initial check
            validateDispatchQty();
        });
    </script>
    <script>
        document.querySelector("form").addEventListener("submit", function() {
            document.getElementById("company_id").disabled = false;
        });
    </script>
    <script>
        document.querySelector("form").addEventListener("submit", function() {
            document.getElementById("customer_name_id").disabled = false;
        });
        document.querySelector("form").addEventListener("submit", function() {
            document.getElementById("person_name_id").disabled = false;
        });
        document.querySelector("form").addEventListener("submit", function() {
            document.getElementById("phone").disabled = false;
        });
        document.querySelector("form").addEventListener("submit", function() {
            document.getElementById("gst_no").disabled = false;
        });
        document.querySelector("form").addEventListener("submit", function() {
            document.getElementById("address").disabled = false;
        });
        document.querySelector("form").addEventListener("submit", function() {
            document.getElementById("inward_no").disabled = false;
        });
    </script>
    <script>
        $(document).ready(function() {
            $(".delate_order_dispach").click(function() {
                $(this).closest("tr").remove();
            });
        });

        $(document).ready(function() {
            $("#steparrow-Quot-info-tab").click(function() {
                $('#steparrow-remark-info-tab').removeClass('active');
                $('#steparrow-remark-info').attr("class", "tab-pane fade show");
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $("#warehouse_id").change(function() {

                let warehouse_id = $(this).val();

                $(".btn_add_pro_stock").removeAttr("onclick");
                $(".next_tab_wher").removeAttr("onclick");
                $('.next_tab_wher').attr('data-nexttab', 'steparrow-Quot-info-tab');

                $('.btn_add_pro_stock').attr('href', 'add_product_stock?mode=dispatch_order_stock&product_price_id=<?php echo $view_order_row->product_price_id; ?>&warehouse_id=' + warehouse_id + '');
            });
            $(document).ready(function() {
                $(".next_tab_wher").click(function(e) {
                    var warehouse = $("#warehouse_id").val(); // Get selected value

                    if (!warehouse) {
                        e.preventDefault(); // Prevent button action
                        // alert("Please select a warehouse before proceeding.");
                        Swal.fire({
                            title: 'Error!',
                            text: 'Please select a warehouse before proceeding.',
                            icon: 'error',
                            showCancelButton: false,
                            customClass: {
                                confirmButton: 'btn btn-success w-xs me-2 mt-2',
                            },
                            buttonsStyling: false,
                            showCloseButton: false
                        });
                    } else {
                        $(".btn_add_pro_stock").removeAttr("onclick");
                        $(".next_tab_wher").removeAttr("onclick");
                        $('.next_tab_wher').attr('data-nexttab', 'steparrow-Quot-info-tab');
                        $('.btn_add_pro_stock').attr('href', 'add_product_stock?mode=dispatch_order_stock&product_price_id=<?php echo $view_order_row->product_price_id; ?>&warehouse_id=' + warehouse_id + '');
                    }
                });
                $("#steparrow-Quot-info-tab").click(function(e) {
                    var warehouse = $("#warehouse_id").val(); // Get selected value

                    if (!warehouse) {
                        e.preventDefault(); // Prevent button action
                        // alert("Please select a warehouse before proceeding.");
                        Swal.fire({
                            title: 'Error!',
                            text: 'Please select a warehouse before proceeding.',
                            icon: 'error',
                            showCancelButton: false,
                            customClass: {
                                confirmButton: 'btn btn-success w-xs me-2 mt-2',
                            },
                            buttonsStyling: false,
                            showCloseButton: false
                        });
                        $('#steparrow-customer-info').attr('class', 'show active');
                        // $('#steparrow-customer-info').addClass('show');
                        // $('#steparrow-customer-info').addClass('show active');
                        $('#steparrow-customer-info-tab').addClass('active');
                        $('#steparrow-Quot-info').removeClass('active show');
                        $('#steparrow-Quot-info-tab').removeClass('active');
                    } else {
                        $('#steparrow-customer-info').addClass("tab-pane fade show");
                        $('#steparrow-customer-info-tab').removeClass('active');
                        $('#steparrow-Quot-info').addClass('active show');
                        $('#steparrow-Quot-info-tab').addClass('active');
                    }
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#previestab').click(function() {
                $("#steparrow-Quot-info").removeClass('active');
                $("#steparrow-Quot-info").removeClass('show');
                $("#steparrow-Quot-info-tab").removeClass('active');
                $("#steparrow-customer-info-tab").addClass('active');
                $('#steparrow-customer-info').attr("class", "tab-pane fade show active");
            });
            $('#previestab2').click(function() {
                $("#steparrow-remark-info").removeClass('active');
                $("#steparrow-remark-info").removeClass('show');
                $("#steparrow-remark-info-tab").removeClass('active');
                $("#steparrow-Quot-info-tab").addClass('active');
                $('#steparrow-Quot-info').attr("class", "tab-pane fade show active");
            });
        });
    </script>

    <script>
        // Initialize each editor by selecting its unique ID
        ClassicEditor.create(document.querySelector('#term_condition_edit'))
            .catch(error => console.error('Editor 1 Error:', error));

        ClassicEditor.create(document.querySelector('#regards'))
            .catch(error => console.error('Editor 2 Error:', error));

        ClassicEditor.create(document.querySelector('#note'))
            .catch(error => console.error('Editor 3 Error:', error));
    </script>

    <script>
        $(document).ready(function() {
            $('#delete_all').click(function() {

                var checkbox = $('.checkbox:checked');

                if (checkbox.length > 0) {
                    Swal.fire({
                        title: "Are you sure?",
                        text: "You won't be able to revert this!",
                        icon: "warning",
                        showCancelButton: true,
                        customClass: {
                            confirmButton: 'btn btn-primary w-xs me-2 mt-2',
                            cancelButton: 'btn btn-danger w-xs mt-2',
                        },
                        confirmButtonText: "Yes, delete it!",
                        buttonsStyling: false,
                        showCloseButton: true
                    }).then(function(result) {

                        if (result.isConfirmed) {

                            var checkbox_value = [];
                            $(checkbox).each(function() {
                                checkbox_value.push($(this).val());
                            });

                            $.ajax({
                                url: "ajax_all_delete.php",
                                method: "POST",
                                data: {
                                    action_order: 'order_delete',
                                    checkbox_value: checkbox_value
                                },
                                success: function(response) {
                                    Swal.fire({
                                        title: "Deleted!",
                                        text: "Record Deleted Successfully!",
                                        icon: 'success',
                                        showCancelButton: false,
                                        customClass: {
                                            confirmButton: 'btn btn-success w-xs me-2 mt-2',
                                        },
                                        buttonsStyling: false,
                                        showCloseButton: false
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href =
                                                "<?php echo $pageUrl; ?>";
                                        }
                                    });
                                }
                            });


                        } else {
                            window.location.href = "<?php echo $pageUrl; ?>";
                        }
                    });

                } else {
                    Swal.fire({
                        title: "Please!",
                        text: "Select Atleast One Records!",
                        icon: 'warning',
                        showCancelButton: false,
                        customClass: {
                            confirmButton: 'btn btn-danger w-xs me-2 mt-2',
                        },
                        buttonsStyling: false,
                        showCloseButton: false
                    })
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $(".nexttab1, .nexttab").click(function(e) {
                e.preventDefault();
                var currentStepValid = true;

                var currentTab = $(this).closest(".tab-pane");
                currentTab.find("input, select,textarea").each(function() {
                    if (!$(this).valid()) {
                        currentStepValid = false;
                    }
                });

                if (currentStepValid) {
                    var nextTab = $(this).data("nexttab");
                    $("#" + nextTab).tab("show");
                }
            });

            $(".nexttab3, .nexttab").click(function(e) {
                e.preventDefault();
                var currentStepValid = true;

                var currentTab = $(this).closest(".tab-pane");
                currentTab.find("input, select,textarea").each(function() {
                    if (!$(this).valid()) {
                        currentStepValid = false;
                    }
                });

                if (currentStepValid) {
                    var nextTab = $(this).data("nexttab");
                    $("#" + nextTab).tab("show");
                }
            });

            $(".nexttab5, .nexttab").click(function(e) {
                e.preventDefault();
                var currentStepValid = true;

                var currentTab = $(this).closest(".tab-pane");
                currentTab.find("input, select").each(function() {
                    if (!$(this).valid()) {
                        currentStepValid = false;
                    }
                });

                if (currentStepValid) {
                    var nextTab = $(this).data("nexttab");
                    $("#" + nextTab).tab("show");
                }
            });

            $(".nexttab7, .nexttab").click(function(e) {
                e.preventDefault();
                var currentStepValid = true;

                var currentTab = $(this).closest(".tab-pane");
                currentTab.find("input, select").each(function() {
                    if (!$(this).valid()) {
                        currentStepValid = false;
                    }
                });

                if (currentStepValid) {
                    var nextTab = $(this).data("nexttab");
                    $("#" + nextTab).tab("show");
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var selectItem = document.getElementById('select_item');
            var addRowBtn = document.getElementById('addRowBtn');

            // Function to toggle button visibility
            function toggleButton() {
                if (selectItem.value) {
                    addRowBtn.style.display = 'inline-block';
                } else {
                    addRowBtn.style.display = 'none';
                }
            }

            // Initialize button visibility on page load
            toggleButton();

            // Add event listener to select element
            selectItem.addEventListener('change', toggleButton);
        });
    </script>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Function for Next buttons
            document.querySelectorAll("[data-nexttab]").forEach(button => {
                button.addEventListener("click", function() {
                    let nextTabId = this.getAttribute("data-nexttab");
                    let nextTab = document.getElementById(nextTabId);

                    if (nextTab) {
                        new bootstrap.Tab(nextTab).show();
                    }
                });
            });

            // Function for Previous buttons
            document.querySelectorAll("[data-previous]").forEach(button => {
                button.addEventListener("click", function() {
                    let prevTabId = this.getAttribute("data-previous");
                    let prevTab = document.getElementById(prevTabId);

                    if (prevTab) {
                        new bootstrap.Tab(prevTab).show();
                    }
                });
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelectorAll('.nexttab1, .nexttab2').forEach(button => {
                button.addEventListener('click', function() {
                    let nextTabId = this.getAttribute('data-nexttab');
                    if (nextTabId) {
                        let nextTab = document.getElementById(nextTabId);
                        if (nextTab) {
                            let bsTab = new bootstrap.Tab(nextTab);
                            bsTab.show(); // Show the next tab
                        } else {
                            console.error("Next tab not found:", nextTabId);
                        }
                    }
                });
            });
        });
    </script>
</body>

</html>