<?php

// error_reporting(E_ALL);

$page_nm = "Setting";

include('include/main_header.php');

// echo "<br><br><br><br><br>";
// echo
$pageUrl = SITE_URL . "redeem_setting-form";
$tableName = "redeem_settings";

$currentUrl = $_SERVER['HTTP_REFERER'];

$main_menu_id = MAIN_MENU_JEEL_LOYALITY;
$sub_menu_id = SUB_MENU_REDEEM_SETTINGS;
$permissionView = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag') == true) ? true : false;
$permissionAdd = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == true) ? true : false;
$permissionEdit = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == true) ? true : false;
$permissionDelete = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag') == true) ? true : false;

if (!$permissionView) {
    $ai_core->aiGoPage("404.php");
}

$mode = ($_REQUEST['mode']) ? $_REQUEST['mode'] : "Manage";
// $page_nm = ($mode == "view") ? "View ".$page_nm : $page_nm;

$edit = null;
$editId = (isset($_REQUEST['eId']) && !empty($_REQUEST['eId'])) ? $_REQUEST['eId'] : null;

// echo "<br><br>";print_r($_REQUEST); exit;
$settingFields = ['chain_point_expire_day', 'chain_user_share_maximum_points', 'partner_point_expire_day'];
foreach ($settingFields as $key => $settingField) {
    ${'field_' . $settingField} = null;
}

if ($mode == "Manage") {
    $page_nm = $page_nm;

    foreach ($settingFields as $key => $settingField) {
        $company_id = (isset($_REQUEST['company_id'])) ? $_REQUEST['company_id'] : $session_company_id;
        $result = $ai_db->aiGetDirectValue($tableName, '*', " company_id = '" . $company_id . "' AND _key = '" . $settingField . "'");

        // Create a dynamic variable like $field_0, $field_1, etc.
        ${'field_' . $settingField} = $result;

        // For example: $field_0, $field_1, etc.
        // echo "<br><br>";
        // print_r($field_chain_point_expire_day['_value']);
        // print_r(${'field_' . $settingField});
    }
}

if ($_POST['mode'] && isset($_POST['mode'])) {

    extract($_POST);
    $editId = (isset($_POST['editId'])) ? $_POST['editId'] : null;
    if (in_array($_POST['mode'],  ['add', 'edit'])) {
        // echo "<br><br>L-52 ==> " . $editId . "</br></br>";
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

        $redirectUrl = $pageUrl . "?msg=1";
        if ($editId) {
            $modelQuery .= " WHERE id = $editId ";
            $redirectUrl = $pageUrl . "?msg=2";
        }

        foreach ($settingFields as $settingField) {
            if (isset($settingField) && isset($_REQUEST[$settingField])) {

                $modelQuery = "INSERT INTO $tableName SET created_at = '" . date('Y-m-d h:i:s') . "', `created_by_id` = '" . $_SESSION['login_id'] . "'";

                $checkIsExist = $ai_db->aiGetDirectValue($tableName, 'id', " `company_id` = '" . $company_id . "' AND `_key` = '" . $settingField . "'");
                if ($checkIsExist) {
                    $modelQuery = "UPDATE $tableName SET updated_at = '" . date('Y-m-d h:i:s') . "', `updated_by_id` = '" . $_SESSION['login_id'] . "'";
                }

                if (isset($company_id) && !empty($company_id)) {
                    $modelQuery .= " , `company_id` = '" . $company_id . "'";
                } else if (isset($session_company_id) && !empty($session_company_id)) {
                    $modelQuery .= " AND company_id = '" . $session_company_id . "' ";
                }
                $modelQuery .= " , `_key` = '" . $settingField . "'";
                $modelQuery .= " , `_value` = '" . $_REQUEST[$settingField] . "'";

                if ($checkIsExist) {
                    $modelQuery .= " WHERE id = $checkIsExist ";
                }
                //  Add Or Edit
                $ai_db->aiQuery($modelQuery);
            }
        }
        $ai_core->aiGoPage($redirectUrl);
        exit();
    }
}

?>
<div class="page-content">
    <?php
    $breadcrumbArray = [
        SITE_URL . 'dashboard' => 'Dashboard',
        // $pageUrl => $page_nm,
        '' => $mode . ' ' . $page_nm,
    ];
    include("include/breadcrumb.php");

    // echo "<br><br>"; echo !$permissionEdit; echo "<br><br>"; echo $editId;
    // echo "<br><br>";print_r($_REQUEST);
    // echo $mode;
    ?>
    <!-- container-fluid -->

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <?php echo $mode . ' ' . $page_nm; ?>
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
                            <div class="col-lg-3 col-md-4">
                                <div class="mb-2">
                                    <label for="company_id" class="form-label">Company <span class="text-danger">*</span></label>

                                    <?php
                                    // Fetch companies from DB
                                    $companies = $ai_db->aiGetQueryObj("SELECT id, company_name FROM company ORDER BY id ASC");

                                    // Single company handling (disable dropdown if only one company exists)
                                    $singleCompany = (count($companies) === 1) ? $companies[0] : null;
                                    $selectedCompanyID = ($edit && isset($edit->company_id)) ? $edit->company_id : '';
                                    // $selectedCompanyID = ($selectedCompanyID == '' && isset($_REQUEST['company_id'])) ? $_REQUEST['company_id'] : '';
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
                            $redeem_roles = $ai_db->aiGetQueryObj("SELECT * FROM redeem_roles WHERE company_id = $session_company_id ORDER BY id ASC");
                        }
                        ?>

                        <div class="col-lg-3 col-md-4">
                            <div class="mb-2">
                                <label for="redeem_role_id" class="form-label"> Set Point Expire Day for Chain </label>
                                <div class="input-group mb-3">
                                    <input type="number" min="0" class="form-control" name="chain_point_expire_day" value="<?php echo (isset($field_chain_point_expire_day) && !empty($field_chain_point_expire_day)) ? $field_chain_point_expire_day['_value'] : '0'; ?>">
                                    <span class="input-group-text" id="basic-addon1">Day</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4">
                            <div class="mb-2">
                                <label for="redeem_role_id" class="form-label"> Chain user share maximum points </label>
                                <div class="input-group mb-3">
                                    <input type="number" min="0" class="form-control" name="chain_user_share_maximum_points" value="<?php echo (isset($field_chain_user_share_maximum_points) && !empty($field_chain_user_share_maximum_points)) ? $field_chain_user_share_maximum_points['_value'] : '0'; ?>">
                                    <!-- <span class="input-group-text" id="basic-addon1">Day</span> -->
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4">
                            <div class="mb-2">
                                <label for="redeem_role_id" class="form-label"> Set Partner Point Expire Day </label>
                                <div class="input-group mb-3">
                                    <input type="number" min="0" class="form-control" name="partner_point_expire_day" value="<?php echo (isset($field_partner_point_expire_day) && !empty($field_partner_point_expire_day)) ? $field_partner_point_expire_day['_value'] : '0'; ?>">
                                    <span class="input-group-text" id="basic-addon1">Day</span>
                                </div>
                            </div>
                        </div>
                        <?php
                        if ($permissionAdd || $permissionEdit) {
                        ?>
                            <!-- Submit / Back Buttons -->
                            <div class="col-12 text-center">
                                <?php if ($_REQUEST['mode'] == 'view') { ?>
                                    <a href="<?php echo $pageUrl; ?>" class="btn btn-danger">Back</a>
                                <?php } else { ?>
                                    <button class="btn btn-primary me-2" type="submit" name="btn_submit">Submit</button>
                                    <a href="<?php echo $pageUrl; ?>" class="btn btn-danger">Back</a>
                                <?php } ?>
                            </div>
                        <?php
                        }
                        ?>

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
<script>
    $(document).ready(function() {
        // --- set default company and trigger change ---
        const defaultCompanyId = "<?php echo isset($_REQUEST['company_id']) ? $_REQUEST['company_id'] : $session_company_id; ?>";

        if (defaultCompanyId) {
            $("#company_id").val(defaultCompanyId).trigger("change");
        }

        // When company changes, reload current URL dynamically with the selected company
        $(document).on("change", "#company_id", function() {
            const company_id = $(this).val();

            if (company_id) {
                // Get base URL (without query string)
                const baseUrl = window.location.href.split('?')[0];

                // Preserve existing query parameters (e.g., mode, eId)
                const urlParams = new URLSearchParams(window.location.search);
                urlParams.set("company_id", company_id);

                // Build new URL
                const newUrl = `${baseUrl}?${urlParams.toString()}`;

                // Redirect with updated company_id
                window.location.href = newUrl;
            }
        });
    });
</script>

</body>

</html>