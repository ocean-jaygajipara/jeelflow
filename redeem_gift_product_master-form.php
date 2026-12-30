<?php

// error_reporting(E_ALL);

$page_nm = "Gift Products Master";

include('include/main_header.php');

// echo "<br><br><br><br><br>";
// echo
$pageUrl = SITE_URL . "redeem_gift_product_master";
$tableName = "redeem_gift_product_master";
$imageUrl1 = "uploads/redeem/gift_product/";

$currentUrl = (isset($_SERVER['HTTP_REFERER'])) ? $_SERVER['HTTP_REFERER']  : null;

$main_menu_id = MAIN_MENU_JEEL_LOYALITY;
$sub_menu_id = SUB_MENU_REDEEM_GIFT_PRODUCT_MASTER;
$permissionAdd = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == true) ? true : false;
$permissionEdit = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == true) ? true : false;
$permissionDelete = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag') == true) ? true : false;

$mode = ($_REQUEST['mode']) ? $_REQUEST['mode'] : "Add";
// $page_nm = ($mode == "view") ? "View ".$page_nm : $page_nm;

$edit = null;
$editId = (isset($_REQUEST['eId']) && !empty($_REQUEST['eId'])) ? $_REQUEST['eId'] : null;

// echo "<br><br>";print_r($_REQUEST);

if ($editId) {
    $mode = "Edit";
    $editQuery = "SELECT * FROM $tableName WHERE id = '" . $editId . "'";
    $edit = $ai_db->aiGetQueryObj($editQuery);

    $edit = (isset($edit[0]) && !empty($edit[0])) ? $edit[0] : null;
    // print_r($edit);
}

if ($_POST['mode'] && isset($_POST['mode'])) {

    extract($_POST);
    $editId = (isset($_POST['editId'])) ? $_POST['editId'] : null;
    if (in_array($_POST['mode'],  ['add', 'edit'])) {
        // echo "<br><br>L-39 ==> " . $editId . "</br></br>";
        // print_r($_REQUEST);
        if (!isset($company_id)) {
            // print_r($_POST); echo "<br><br>"; exit();
            $_SESSION["message"] = "Company id field is required.";
            $_SESSION["message_typee"] = "error";
            echo '<script type="text/javascript"> window.location.href = "' . $currentUrl . '"; </script> ';
            exit();
        }

        $image_path = $ai_core->aiUpload($_FILES['product_image'], $imageUrl1, 'image', $_POST['product_image_old']);

        $modelQuery = "INSERT INTO $tableName SET created_at = '" . date('Y-m-d h:i:s') . "'";
        if ($editId) {
            $modelQuery = "UPDATE $tableName SET id = $editId ";
        }

        $modelQuery .= " , `company_id` = '" . $company_id . "'";

        $modelQuery .= " , `product_name` = '" . $product_name . "'";
        $modelQuery .= " , `product_image` = '" . $imageUrl1 . $image_path . "'";
        $modelQuery .= " , `min_product_point` = '" . $min_product_point . "'";
        $modelQuery .= " , `total_purche` = '" . $total_purche . "'";
        $modelQuery .= " , `from_date` = '" . $from_date . "'";
        $modelQuery .= " , `to_date` = '" . $to_date . "'";
        $modelQuery .= " , `created_by_id` = '" . $_SESSION['login_id'] . "'";
        // $modelQuery .= " , `status` = '" . STATUS_ACTIVE . "'";
        if ($status) {
            $modelQuery .= " , `status` = '" . $status . "'";
        } else {
            $modelQuery .= " , `status` = '" . STATUS_ACTIVE . "'";
        }

        /*
        // DUPLICATE CHECK
        $duplicateCheckQuery = "SELECT * FROM $tableName WHERE company_id = '$company_id' AND (product_name = '$product_name') AND is_deleted = 'No' ";
        if ($editId) {
            $duplicateCheckQuery .= " AND id != $editId ";
        }
        // echo $duplicateCheckQuery; exit();

        $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

        if (count($duplicateResult) > 0) {
            $duplicateResult = (isset($duplicateResult[0])) ? $duplicateResult[0] : [];
            $duplicateError = "This role already exists for this company!";
            if ($duplicateResult?->name == $name) {
                $duplicateError = "This role already exists for this company!";
            }
            // echo "<pre>"; print_r($duplicateResult); print_r($_POST); exit();

            $_SESSION["message"] = $duplicateError;
            $_SESSION["message_typee"] = "error";
            echo '<script type="text/javascript"> window.location.href = "' . $currentUrl . '"; </script> ';
            exit();
        }
            */

        $redirectUrl = $pageUrl . "?msg=1";
        if ($editId) {
            $modelQuery .= " WHERE id = $editId ";
            $redirectUrl = $pageUrl . "?msg=2";
        }

        // echo $modelQuery; echo "<pre>"; print_r($_REQUEST); print_r($_FILES);  exit();

        //  Add Or Edit
        $ai_db->aiQuery($modelQuery);
        $ai_core->aiGoPage($redirectUrl);
        exit();
    }
}

if (!$permissionEdit && $editId) {
    $ai_core->aiGoPage("404.php");
} else if (!$permissionAdd && !$editId) {
    $ai_core->aiGoPage("404.php");
}

?>
<div class="page-content">
    <?php
    $breadcrumbArray = [
        SITE_URL . 'dashboard' => 'Dashboard',
        $pageUrl => $page_nm,
        '' => $mode . ' ' . $page_nm,
    ];
    include("include/breadcrumb.php");
    // echo $mode;
    ?>
    <!-- container-fluid -->

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <?php echo $page_nm; ?>
                    </h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="validationForm" class="row g-3 needs-validation" novalidate method="POST" enctype="multipart/form-data">
                        <!-- Hidden Fields -->
                        <input type="hidden" name="mode" id="mode" value="<?php echo ($edit) ? 'edit' : 'add'; ?>" />
                        <?php if ($editId) {
                            echo '<input type="hidden" name="editId" id="editId" value="' . $editId . '" />';
                        } ?>

                        <?php
                        if (!$session_company_id) {
                        ?>
                            <!-- Company Selection -->
                            <div class="col-md-4">
                                <div class="mb-2">
                                    <label for="company_id" class="form-label">Company <span class="text-danger">*</span></label>

                                    <?php
                                    // Fetch companies from DB
                                    $companies = $ai_db->aiGetQueryObj("SELECT id, company_name FROM company ORDER BY id ASC");

                                    // Single company handling (disable dropdown if only one company exists)
                                    $singleCompany = (count($companies) === 1) ? $companies[0] : null;
                                    $selectedCompanyID = ($edit && isset($edit->company_id)) ? $edit->company_id : '';
                                    if ($singleCompany) {
                                        echo '<input type="hidden" name="company_id" id="company_id" value="' . $selectedCompanyID . '" />';
                                    }
                                    ?>

                                    <select class="form-select company_id" id="company_id" name="company_id" required
                                        <?php if (($_REQUEST['mode'] == "view" || $singleCompany) && $selectedCompanyID) echo 'disabled'; ?>>
                                        <option value="">Select Company</option>
                                        <?php foreach ($companies as $company) {
                                            $selected = ($selectedCompanyID == $company->id || ($singleCompany && $singleCompany->id == $company->id)) ? 'selected' : '';
                                            echo "<option value='{$company->id}' {$selected}>{$company->company_name}</option>";
                                        } ?>
                                    </select>

                                    <div class="invalid-feedback">Please select a Company</div>
                                </div>
                            </div>
                        <?php
                        } else {
                        ?>
                            <input type="hidden" class="form-control" id="company_id" name="company_id"
                                value="<?php echo isset($edit?->company_id) ? $edit?->company_id : $session_company_id; ?>" required>
                        <?php
                        }
                        ?>



                        <!-- Product Name -->
                        <div class="col-md-4">
                            <label for="product_name" class="label">Product Name</label>
                            <span class="text-danger">*</span>
                            <input type="text" class="form-control" id="product_name" name="product_name"
                                value="<?php echo isset($edit->product_name) ? $edit->product_name : ''; ?>"
                                placeholder="Enter Product Name"
                                <?php if ($_REQUEST['mode'] == "view") {
                                    echo 'disabled';
                                } ?> required>
                            <div class="invalid-feedback">Please enter the Product Name</div>
                        </div>

                        <!-- purches point -->
                        <div class="col-md-4">
                            <label for="min_product_point" class="label">Min purches point</label>
                            <span class="text-danger">*</span>
                            <input type="text" class="form-control" id="min_product_point" name="min_product_point"
                                value="<?php echo isset($edit->min_product_point) ? $edit->min_product_point : ''; ?>"
                                placeholder="Enter min purches point"
                                <?php if ($_REQUEST['mode'] == "view") {
                                    echo 'disabled';
                                } ?> required>
                            <div class="invalid-feedback">Please enter the minmum purches point</div>
                        </div>

                        <!-- total purche -->
                        <div class="col-md-4">
                            <label for="total_purche" class="label">Total purche</label>
                            <span class="text-danger">*</span>
                            <input type="text" class="form-control" id="total_purche" name="total_purche"
                                value="<?php echo isset($edit->total_purche) ? $edit->total_purche : ''; ?>"
                                placeholder="Enter min purches point"
                                <?php if ($_REQUEST['mode'] == "view") {
                                    echo 'disabled';
                                } ?>>
                            <div class="invalid-feedback">Please enter the total purches</div>
                        </div>

                        <div class="col-md-4 d-none">
                            <label for="from_date" class="form-label fw-bold">From Date</label>
                            <input type="date" name="from_date" id="from_date" class="form-control table_filter"
                                value="<?= $edit->from_date ?? $_POST['from_date'] ?? '' ?>"
                                <?php if ($_REQUEST['mode'] == "view") {
                                    echo 'disabled';
                                } ?>>
                        </div>

                        <div class="col-md-4 d-none">
                            <label for="to_date" class="form-label fw-bold">To Date</label>
                            <input type="date" name="to_date" id="to_date" class="form-control table_filter"
                                value="<?= $edit->to_date ?? $_POST['to_date'] ?? '' ?>"
                                <?php if ($_REQUEST['mode'] == "view") {
                                    echo 'disabled';
                                } ?>>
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
                                <option value="Active" <?php echo (isset($edit->status) && $edit->status == 'Active') ? 'selected' : ''; ?>>Active</option>
                                <option value="Deactive" <?php echo (isset($edit->status) && $edit->status == 'Deactive') ? 'selected' : ''; ?>>Deactive</option>
                            </select>
                            <div class="invalid-feedback">Please select the Status</div>
                        </div>


                        <!-- Image -->
                        <div class="col-md-4">
                            <label class="form-label">
                                Product Image
                                <small class="text-muted">minimum image size 512 x 512</small>
                            </label>
                            <div class="border border-secondary rounded d-flex align-items-center justify-content-center" style="height: 150px; background-color: #f9f9f9;">
                                <input type="file" class="form-control" style="opacity: 0; position: absolute; height: 150px; width: 100%;" id="product_image" name="product_image" onchange="previewImage(event, 'headerImagePreview')" accept="image/*">
                                <p class="text-muted m-0">Drop in your image or click the box to add one!</p>
                            </div>
                            <!-- Image Preview Box -->
                            <div style="margin-top: 10px;">
                                <img id="headerImagePreview" src="<?php echo $edit->product_image ? SITE_URL . $edit->product_image : '#'; ?>" alt="Image Preview" style="display: <?php echo $edit->product_image ? 'block' : 'none'; ?>; width: 300px;  object-fit: cover; border: 1px solid #ddd;" onerror="this.onerror=null; this.src=''; this.style.display='none';">
                                <input type="hidden" name="product_image_old" value="<?php echo $edit->product_image; ?>">
                            </div>
                        </div>

                        <!-- Submit / Back Buttons -->
                        <div class="col-12 text-center">
                            <?php if ($_REQUEST['mode'] == 'view') { ?>
                                <a href="<?php echo $pageUrl; ?>" class="btn btn-danger">Back</a>
                            <?php } else { ?>
                                <button class="btn btn-primary me-2" type="submit" name="btn_submit">Submit</button>
                                <a href="<?php echo $pageUrl; ?>" class="btn btn-danger">Back</a>
                            <?php } ?>
                        </div>
                    </form>

                </div>

            </div>
        </div>
    </div>

</div>

<script>
    const fromDate = document.getElementById('from_date');
    const toDate = document.getElementById('to_date');

    fromDate.addEventListener('change', () => {
        toDate.min = fromDate.value;
    });

    toDate.addEventListener('change', () => {
        if (fromDate.value && toDate.value && toDate.value < fromDate.value) {
            alert("To Date cannot be earlier than From Date.");
            toDate.value = '';
        }
    });
</script>
<?php

include('include/main_footer.php');

?>

</body>

</html>