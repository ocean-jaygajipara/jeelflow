<?php

// error_reporting(E_ALL);

$page_nm = "Redeem App Banner";

include('include/main_header.php');

// echo "<br><br><br><br><br>";
// echo
$pageUrl = SITE_URL . "redeem_app_banner";
$tableName = "redeem_app_banner";

$currentYear = date("Y");
$currentMonth = strtolower(date("F"));

$imageUrl1 = "uploads/redeem/banner/";
if (!is_dir($imageUrl1)) mkdir($imageUrl1, 0777, true);

$imageUrl1 .= "{$currentYear}/";
if (!is_dir($imageUrl1)) mkdir($imageUrl1, 0777, true);

$imageUrl1 .= "{$currentMonth}/";
if (!is_dir($imageUrl1)) mkdir($imageUrl1, 0777, true);


$currentUrl = $_SERVER['HTTP_REFERER'];

$main_menu_id = MAIN_MENU_JEEL_LOYALITY;
$sub_menu_id = SUB_MENU_REDEEM_APP_BANNER;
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
    $page_nm = $page_nm;
    $editQuery = "SELECT * FROM $tableName WHERE id = '" . $editId . "'";
    $edit = $ai_db->aiGetQueryObj($editQuery);

    $edit = (isset($edit[0]) && !empty($edit[0])) ? $edit[0] : null;
    // print_r($edit);
}

if ($_POST['mode'] && isset($_POST['mode'])) {

    extract($_POST);
    $editId = (isset($_POST['editId'])) ? $_POST['editId'] : null;
    if (in_array($_POST['mode'],  ['add', 'edit'])) {
        // echo "<br><br>L-47 ==> " . $editId . "</br></br>";
        // print_r($_REQUEST);
        // echo "<br><br>";
        // print_r($_FILES);
        // exit;
        if (!isset($company_id)) {
            // print_r($_POST); echo "<br><br>"; exit();
            $_SESSION["message"] = "Company id field is required.";
            $_SESSION["message_typee"] = "error";
            echo '<script type="text/javascript"> window.location.href = "' . $currentUrl . '"; </script> ';
            exit();
        }

        /*
        // DUPLICATE CHECK
        $duplicateCheckQuery = "SELECT * FROM $tableName WHERE company_id = '$company_id' AND (mobile_no = '$mobile_no' OR aadhar_number = '$aadhar_number') AND is_deleted = 'No' ";
        if ($editId) {
            $duplicateCheckQuery .= " AND id != $editId ";
        }
        // echo $duplicateCheckQuery; exit();

        $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

        if (count($duplicateResult) > 0) {
            $duplicateResult = (isset($duplicateResult[0])) ? $duplicateResult[0] : [];
            $duplicateError = "This user already exists for this company!";
            if ($duplicateResult?->aadhar_number == $aadhar_number) {
                $duplicateError = "This user aadhar number already exists for this company!";
            }
            if ($duplicateResult?->mobile_no == $mobile_no) {
                $duplicateError = "This user mobile no already exists for this company!";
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
        $banner_path = $_REQUEST['banner_path_old'];
        if ($_FILES['banner_path']['error'] == 0) {
            $banner_path = $ai_core->aiUpload($_FILES['banner_path'], $imageUrl1, 'image', $_POST['banner_path_old']);

            $banner_path = $imageUrl1 . $banner_path;
        }

        $modelQuery = "INSERT INTO $tableName SET created_at = '" . date('Y-m-d h:i:s') . "'";
        if ($editId) {
            $modelQuery = "UPDATE $tableName SET updated_at = '" . date('Y-m-d h:i:s') . "'";
        }

        $modelQuery .= " , `company_id` = '" . $company_id . "'";
        $modelQuery .= " , `banner_from` = '" . $banner_from . "'";
        $modelQuery .= " , `banner_path` = '" . $banner_path . "'";
        $modelQuery .= " , `redirect` = '" . $redirect . "'";
        if (!$editId) {
            $modelQuery .= " , `created_by_id` = '" . $_SESSION['login_id'] . "'";
        }
        // $modelQuery .= " , `status` = '" . STATUS_ACTIVE . "'";
        if ($status) {
            $modelQuery .= " , `status` = '" . $status . "'";
        } else {
            $modelQuery .= " , `status` = '" . STATUS_ACTIVE . "'";
        }

        if ($editId) {
            $modelQuery .= " , `updated_by_id` = '" . $_SESSION['login_id'] . "'";
            $modelQuery .= " WHERE id = $editId ";
        }

        // echo "<br><br>" . $modelQuery;
        // exit;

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
                            <input type="hidden" class="form-control company_id" id="company_id" name="company_id"
                                value="<?php echo isset($edit?->company_id) ? $edit?->company_id : $session_company_id; ?>" required>
                        <?php
                        }
                        ?>

                        <?php
                        $bannerFrom = [];
                        $bannerFrom['dashboard'] = "Dashboard";
                        $bannerFrom['login_screen'] = "Login Scree";
                        ?>
                        <!-- Status -->
                        <div class="col-md-4">
                            <label for="banner_from" class="label">Banner From</label>
                            <span class="text-danger">*</span>
                            <select class="form-select" id="" name="banner_from" required
                                <?php if (($_REQUEST['mode'] == "view")) echo 'disabled'; ?>>
                                <option value="">Select Banner From</option>
                                <?php
                                foreach ($bannerFrom as $key => $value) {
                                ?>
                                    <option value="<?= $key ?>" <?php echo (isset($edit?->banner_from) && $edit?->banner_from == $key) ? 'selected' : ''; ?>><?= $value ?></option>
                                <?php
                                }
                                ?>
                            </select>
                            <div class="invalid-feedback">Please select the banner from</div>
                        </div>

                        <!-- banner_path -->
                        <div class="col-md-4">
                            <label class="form-label">
                                Banner
                                <span class="text-danger">*</span>
                                <!-- <small class="text-muted">minimum image size 512 x 512</small> -->
                            </label>
                            <?php if ($_REQUEST['mode'] != "view") { ?>
                                <div class="border border-secondary rounded d-flex align-items-center justify-content-center" style="height: 150px; background-color: #f9f9f9;">
                                    <input type="file" class="form-control" style="opacity: 0; position: absolute; height: 150px; width: 100%;" id="banner_path" name="banner_path" onchange="previewImage(event, 'bannerPathPreview')" accept="image/*">
                                    <p class="text-muted m-0">Drop in your image or click the box to add one!</p>
                                </div>
                            <?php } ?>
                            <!-- Image Preview Box -->
                            <div style="margin-top: 10px;">
                                <img id="bannerPathPreview" src="<?php echo $edit->banner_path ? SITE_URL . $edit->banner_path : '#'; ?>" alt="Image Preview" style="display: <?php echo $edit->banner_path ? 'block' : 'none'; ?>; width: 300px;  object-fit: cover; border: 1px solid #ddd;" onerror="this.onerror=null; this.src=''; this.style.display='none';">
                                <input type="hidden" name="banner_path_old" value="<?php echo $edit->banner_path; ?>">
                            </div>
                        </div>

                        <!-- redirect -->
                        <div class="col-md-4">
                            <label for="redirect" class="label">Redirect</label>
                            <input type="text" class="form-control" id="redirect" name="redirect"
                                value="<?php echo isset($edit->redirect) ? $edit->redirect : ''; ?>"
                                placeholder="Enter Redirect"
                                <?php if ($_REQUEST['mode'] == "view") {
                                    echo 'disabled';
                                } ?>>
                            <div class="invalid-feedback">Please enter the redirect</div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-4">
                            <label for="status" class="label">Status</label>
                            <span class="text-danger">*</span>
                            <select class="form-select" id="" name="status" required
                                <?php if (($_REQUEST['mode'] == "view")) echo 'disabled'; ?>>
                                <option value="">Select Status</option>
                                <option value="Active" <?php echo (isset($edit->status) && $edit->status == 'Active') ? 'selected' : ''; ?>>Active</option>
                                <option value="Deactive" <?php echo (isset($edit->status) && $edit->status == 'Deactive') ? 'selected' : ''; ?>>Deactive</option>
                            </select>
                            <div class="invalid-feedback">Please select the Status</div>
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
<?php

include('include/main_footer.php');

?>
<script>
    $(document).ready(function() {
        $("#company_id").trigger('change');

        // Initially disable state and city if no selection
        if ($('#country_id').val() == '') {
            $('#state_id').prop('disabled', true);
            $('#city_id').prop('disabled', true);
            $('#route_id').prop('disabled', true);
        }
        var company_id = $('.company_id').val();
        if (company_id != '') {
            $(".company_id").trigger('change');
        }

    });



    // change company 
    $(document).on("change", "#company_id", function() {
        var company_id = $(this).val();
        let selectRole = $('#role_id').attr("data-selected");
        // console.log(company_id);
        if (company_id) {
            $.ajax({
                url: "<?php echo SITE_URL . "api/company_role.php"; ?>",
                type: "POST",
                data: {
                    company_id: company_id
                },
                dataType: "json",
                success: function(response) {
                    // const responseData = JSON.parse(response);
                    const responseData = response;
                    if (responseData?.statusCode == "200") {
                        $('#role_id').html('<option value="">Select Role</option>');
                        // console.log("Company Role 617", responseData?.data);
                        if (responseData?.data.length > 0) {
                            $.each(responseData?.data, function(index, record) {
                                let option = "<option value='" + record.id + "'";
                                if (selectRole && selectRole == record.id) {
                                    option += "selected";
                                }
                                option += ">" + record.name + "</option>";
                                $('#role_id').append(option);
                            });
                        } else {
                            toastr.error("No role found for this company", "Error");
                        }
                    } else {
                        toastr.error("No role found for this company", "Error");
                    }
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    console.log("Company XMLHttpRequest", XMLHttpRequest);
                    console.log("Company textStatus", textStatus);
                    console.log("Company errorThrown", errorThrown);
                }
            })
        }
    });
</script>

<?php include("ajax/ajax_country_state_city_area_assign.php"); ?>

</body>

</html>