<?php

error_reporting(E_ALL);
$page_nmadd = " Add Redeem App User";
$page_nmupdate = "Edit Redeem App User";
$page_nmview = "View Redeem App User";

$page_nm = "Redeem App User";

include('include/main_header.php');

$pageUrl = SITE_URL . "redeem_app_user";
$tableName = "redeem_user";


$main_menu_id = MAIN_MENU_JEEL_LOYALITY;
$sub_menu_id = SUB_MENU_REDEEM_APP_USER;
$permissionView = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag') == true) ? true : false;
$permissionAdd = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == true) ? true : false;
$permissionEdit = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == true) ? true : false;
$permissionDelete = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag') == true) ? true : false;

if (!$permissionView) {
    $ai_core->aiGoPage("404.php");
}


$isFilterApplied = !empty($_REQUEST['filter']) || !empty($_POST['redeem_role_id']) || !empty($_POST['country_id']) || !empty($_POST['state_id']) || !empty($_POST['city_id']) || !empty($_POST['search_text']);

$editId = (isset($_REQUEST['eId']) && !empty($_REQUEST['eId'])) ? $_REQUEST['eId'] : null;
$id = (isset($_REQUEST['id']) && !empty($_REQUEST['id'])) ? $_REQUEST['id'] : null;

if ($editId) {
    if ($editId) {
        $editQuery = "SELECT * FROM $tableName WHERE id = '" . $editId . "'";
        $edit = $ai_db->aiGetQueryObj($editQuery);

        $edit = (isset($edit[0]) && !empty($edit[0])) ? $edit[0] : null;
        // print_r($edit);
    }

    if ($edit && $_REQUEST['updateStatus'] && isset($_REQUEST['updateStatus'])) {
        // extract($_REQUEST); print_r($_REQUEST); exit;

        if ($editId) {
            $status = ($_REQUEST['updateStatus'] == 'Active') ? STATUS_ACTIVE : STATUS_DEACTIVE;
            $teamPersonStatusUpdate = "UPDATE $tableName SET status = '" . $status . "' WHERE id = " . $editId;

            $ai_db->aiQuery($teamPersonStatusUpdate);
            $ai_core->aiGoPage($pageUrl . "?msg=2");
            exit();
        }
    }
}


// DELETE
if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == 'delete' && $id != '') {
    // echo "UPDATE $tableName SET is_deleted = 'Yes' WHERE id = $id";
    $ai_db->aiQuery("UPDATE $tableName SET is_deleted = 'Yes' WHERE id = $id");
    $ai_core->aiGoPage($pageUrl . "?msg=3");
    exit();
}

?>
<div class="page-content">
    <?php
    $breadcrumbArray = [
        SITE_URL . 'dashboard' => 'Dashboard',
        '' => $page_nm,
    ];
    include("include/breadcrumb.php")
    ?>
    <!-- container-fluid -->

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between" style="padding: 10px 15px;">
                    <h6 class="card-title mb-0"> <?php echo $page_nm; ?> </h6>
                    <div>
                        <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="<?php echo $isFilterApplied ? 'true' : 'false'; ?>" aria-controls="filterCollapse">
                            <i class="fa-solid fa-filter"></i>
                        </button>
                        <?php if ($permissionAdd) { ?>
                            <a href="<?php echo $pageUrl . '-form'; ?>" class="btn btn-success m-1" title="Add New">
                                <i class="mdi mdi-account-plus"></i> Add New
                            </a>
                        <?php } ?>
                        <?php if ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                            <a id="delete_all" class="btn btn-danger m-1 d-none">
                                <i class="mdi mdi-trash-can"></i>
                            </a>
                        <?php } ?>
                    </div>
                </div>
                <div class="collapse <?php echo $isFilterApplied ? 'show' : ''; ?>" id="filterCollapse">
                    <div class="card-body">
                        <form method="POST" class="mb-2" id="filterForm">
                            <div class="row align-items-end g-2">
                                <!-- Search Text Filter -->
                                <div class="col-md-3">
                                    <label for="search_text" class="form-label fw-bold">Search (Name, Number, Email, Aadhar)</label>
                                    <input type="text" name="search_text" id="search_text" class="form-control" placeholder="Search..." value="<?php echo isset($_POST['search_text']) ? htmlspecialchars($_POST['search_text']) : ''; ?>">
                                </div>

                                <!-- Role Filter -->
                                <div class="col-md-2">
                                    <label for="redeem_role_id" class="form-label fw-bold">Role</label>
                                    <select name="redeem_role_id" id="redeem_role_id" class="form-select select2">
                                        <option value="">All Roles</option>
                                        <?php
                                        $roleQuery = "SELECT id, name FROM redeem_roles WHERE company_id = '" . $session_company_id . "' AND is_deleted = 'No' AND status = 'Active' ORDER BY sequence ASC, name ASC";
                                        $roleResult = $ai_db->aiGetQueryObj($roleQuery);
                                        foreach ($roleResult as $role) {
                                            $selected = (isset($_POST["redeem_role_id"]) && $_POST["redeem_role_id"] == $role->id) ? "selected" : "";
                                            echo "<option value='{$role->id}' {$selected}>{$role->name}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <!-- Country Filter -->
                                <div class="col-md-2">
                                    <label for="country_id" class="form-label fw-bold">Country</label>
                                    <select name="country_id" id="country_id" class="form-select select2">
                                        <option value="">All Countries</option>
                                        <?php
                                        $countryQuery = "SELECT id, country_name FROM country WHERE is_deleted = 'No' AND status = 'Active' ORDER BY country_name ASC";
                                        $countryResult = $ai_db->aiGetQueryObj($countryQuery);
                                        foreach ($countryResult as $country) {
                                            $selected = (isset($_POST["country_id"]) && $_POST["country_id"] == $country->id) ? "selected" : "";
                                            echo "<option value='{$country->id}' {$selected}>{$country->country_name}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <!-- State Filter -->
                                <div class="col-md-2">
                                    <label for="state_id" class="form-label fw-bold">State</label>
                                    <select name="state_id" id="state_id" class="form-select select2" <?php echo empty($_POST['country_id']) ? 'disabled' : ''; ?>>
                                        <option value="">All States</option>
                                        <?php
                                        if (!empty($_POST['country_id'])) {
                                            $stateQuery = "SELECT id, state_name FROM state WHERE country_id = '" . $_POST['country_id'] . "' AND is_deleted = 'No' AND status = 'Active' ORDER BY state_name ASC";
                                            $stateResult = $ai_db->aiGetQueryObj($stateQuery);
                                            foreach ($stateResult as $state) {
                                                $selected = (isset($_POST["state_id"]) && $_POST["state_id"] == $state->id) ? "selected" : "";
                                                echo "<option value='{$state->id}' {$selected}>{$state->state_name}</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>

                                <!-- City Filter -->
                                <div class="col-md-2">
                                    <label for="city_id" class="form-label fw-bold">City</label>
                                    <select name="city_id" id="city_id" class="form-select select2" <?php echo empty($_POST['state_id']) ? 'disabled' : ''; ?>>
                                        <option value="">All Cities</option>
                                        <?php
                                        if (!empty($_POST['state_id'])) {
                                            $cityQuery = "SELECT id, city_name FROM city WHERE state_id = '" . $_POST['state_id'] . "' AND is_deleted = 'No' AND status = 'Active' ORDER BY city_name ASC";
                                            $cityResult = $ai_db->aiGetQueryObj($cityQuery);
                                            foreach ($cityResult as $city) {
                                                $selected = (isset($_POST["city_id"]) && $_POST["city_id"] == $city->id) ? "selected" : "";
                                                echo "<option value='{$city->id}' {$selected}>{$city->city_name}</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="col-md-1 d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa-solid fa-filter"></i> Filter
                                    </button>
                                </div>

                                <div class="col-md-auto d-flex gap-2">
                                    <a href="<?php echo $pageUrl; ?>" class="btn btn-secondary">
                                        <i class="fa-solid fa-arrows-rotate"></i> Reset
                                    </a>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">

                    <div id="example_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                        <div class="row">
                            <div class="col-sm-12 col-md-6">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 table-responsive">
                                <table id="my-data-table"
                                    class="table table-bordered  nowrap table-striped align-middle dataTable no-footer dtr-inline"
                                    style="width: 100%;" aria-describedby="example_info">
                                    <thead>
                                        <tr>
                                            <th>Sr No.</th>
                                            <?php
                                            if (!$session_company_id) {
                                            ?>
                                                <th>Company Name</th>
                                            <?php
                                            }
                                            ?>
                                            <th>Role Name</th>
                                            <th>Name</th>
                                            <th>Number</th>
                                            <th>Email</th>
                                            <th>Aadhar No.</th>
                                            <th>Verification Status</th>
                                            <th style="min-width: 200px; max-width: 300px; word-wrap: break-word; word-break: break-word; overflow-wrap: break-word;">Address</th>
                                            <th>Country</th>
                                            <th>State</th>
                                            <th>City</th>
                                            <th>Register Date</th>
                                            <th>Status</th>
                                            <th>Current Point</th>

                                            <?php
                                            if ($permissionEdit || $permissionDelete) {
                                            ?>
                                                <th>Action</th>
                                            <?php
                                            }
                                            ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $whereClause = "WHERE is_deleted = '" . IS_DELETED_NO . "'";

                                        if ($session_company_id) {
                                            $whereClause .= " AND company_id = '" . $session_company_id . "' ";
                                        }
                                        $all_data = $ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'all_data_flag');
                                        $personal_data = $ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'personal_data_flag');

                                        $all_data = 1;
                                        $personal_data = 1;

                                        if ($all_data == 1) {
                                            $whereClause .= '';
                                        } else if ($personal_data == 1) {
                                            $whereClause .= " AND created_by_id = '" . $_SESSION['aid'] . "'";
                                        }

                                        // Filter by role
                                        if (!empty($_POST['redeem_role_id'])) {
                                            $redeem_role_id = $_POST['redeem_role_id'];
                                            $whereClause .= " AND redeem_role_id = '" . $redeem_role_id . "'";
                                        }

                                        // Filter by country
                                        if (!empty($_POST['country_id'])) {
                                            $country_id = $_POST['country_id'];
                                            $whereClause .= " AND country_id = '" . $country_id . "'";
                                        }

                                        // Filter by state
                                        if (!empty($_POST['state_id'])) {
                                            $state_id = $_POST['state_id'];
                                            $whereClause .= " AND state_id = '" . $state_id . "'";
                                        }

                                        // Filter by city
                                        if (!empty($_POST['city_id'])) {
                                            $city_id = $_POST['city_id'];
                                            $whereClause .= " AND city_id = '" . $city_id . "'";
                                        }

                                        // Search filter (name, number, email, aadhar_no)
                                        if (!empty($_POST['search_text'])) {
                                            $search_text = trim($_POST['search_text']);
                                            $whereClause .= " AND (name LIKE '%" . $search_text . "%' OR mobile_no LIKE '%" . $search_text . "%' OR email LIKE '%" . $search_text . "%' OR aadhar_number LIKE '%" . $search_text . "%')";
                                        }

                                        $qry = "SELECT * FROM $tableName $whereClause ORDER BY id DESC";
                                        // echo $qry; exit; 
                                        $result = $ai_db->aiGetQueryObj($qry);
                                        $counter = 1;
                                        if (COUNT($result) > 0) {
                                            foreach ($result as $row) {
                                                // echo "<pre>"; print_r($row); echo "</pre> <br>";
                                        ?>
                                                <tr>
                                                    <td><?php echo $counter++; ?></td>

                                                    <?php if (!$session_company_id) { ?>
                                                        <td><?= $row->company_id; ?> <?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?></td>
                                                    <?php } ?>
                                                    <td>
                                                        <?php
                                                        if (!$session_company_id) {
                                                            echo $row->redeem_role_id.' ~ ';
                                                        }
                                                        echo $ai_core->aiGetValue("redeem_roles", "name", "id", $row->redeem_role_id);
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        if (!$session_company_id) {
                                                            echo $row->id.' ~ ';
                                                        }
                                                        echo $row->name;
                                                        ?>
                                                    </td>
                                                    <td><?php echo $row->mobile_no; ?></td>
                                                    <td><?php echo $row->email; ?></td>

                                                    <td><?php echo $row->aadhar_number; ?></td>
                                                    <td>
                                                        <?php
                                                        // Get role name
                                                        $roleName = $ai_core->aiGetValue("redeem_roles", "name", "id", $row->redeem_role_id);
                                                        $isPartner = (strtolower(trim($roleName)) == 'partner');

                                                        if ($isPartner) {
                                                            $userStatus = isset($row->status) ? $row->status : '';
                                                            $badgeClass = 'secondary';
                                                            $badgeText = 'Pending';

                                                            if ($userStatus == 'Active') {
                                                                $badgeClass = 'success';
                                                                $badgeText = 'Verified';
                                                            } else if ($userStatus == 'verify-rejected') {
                                                                $badgeClass = 'danger';
                                                                $badgeText = 'Rejected';
                                                            } else if ($userStatus == 'verify-pending') {
                                                                $badgeClass = 'warning';
                                                                $badgeText = 'Pending';
                                                            }
                                                        ?>
                                                            <span class="badge bg-<?php echo $badgeClass; ?>"><?php echo $badgeText; ?></span>
                                                        <?php
                                                        } else {
                                                            echo '<span class="text-muted">N/A</span>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td style="min-width: 200px; max-width: 300px; word-wrap: break-word; word-break: break-word; overflow-wrap: break-word; white-space: normal; overflow: hidden;">
                                                        <?php
                                                        $addressParts = array();
                                                        if (!empty($row->address)) {
                                                            $addressParts[] = $row->address;
                                                        }
                                                        if (!empty($row->pincode)) {
                                                            $addressParts[] = $row->pincode;
                                                        }
                                                        echo !empty($addressParts) ? implode(', ', $addressParts) : '-';
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        if (!empty($row->country_id)) {
                                                            echo $ai_core->aiGetValue("country", "country_name", "id", $row->country_id);
                                                        } else {
                                                            echo '-';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        if (!empty($row->state_id)) {
                                                            echo $ai_core->aiGetValue("state", "state_name", "id", $row->state_id);
                                                        } else {
                                                            echo '-';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        if (!empty($row->city_id)) {
                                                            echo $ai_core->aiGetValue("city", "city_name", "id", $row->city_id);
                                                        } else {
                                                            echo '-';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        echo (!empty($row->created_at) && strtotime($row->created_at))
                                                            ? date('d-m-Y', strtotime($row->created_at))
                                                            : '';
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php if ($row->status == STATUS_ACTIVE) { ?>
                                                            <a href="<?php echo $pageUrl . "?updateStatus=Deactive&eId=" . $row->id; ?>"
                                                                class="badge bg-danger-subtle text-danger text-uppercase"
                                                                style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                                                                <?php echo STATUS_DEACTIVE; ?>
                                                            </a>
                                                        <?php } else { ?>
                                                            <a href="<?php echo $pageUrl . "?updateStatus=Active&eId=" . $row->id; ?>"
                                                                class="badge bg-success-subtle text-success text-uppercase"
                                                                style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                                                                <?php echo STATUS_ACTIVE; ?>
                                                            </a>
                                                        <?php } ?>
                                                    </td>
                                                    <td><?php echo $row->current_point; ?></td>
                                                    <?php
                                                    if ($permissionEdit || $permissionDelete) {
                                                    ?>
                                                        <td>
                                                            <div class="dropdown d-inline-block">
                                                                <button
                                                                    class="btn btn-subtle-secondary btn-sm dropdown"
                                                                    type="button" data-bs-toggle="dropdown"
                                                                    aria-expanded="false"><i
                                                                        class="ri-more-fill align-middle"></i></button>
                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                    <!-- <li>
                                                                    <a href="<?php echo $pageUrl . '-form?mode=view&eId=' . $row->id; ?>" class="dropdown-item text-warning">
                                                                        <i class="ri-eye-fill align-bottom me-2 text-warning"></i>
                                                                        View
                                                                    </a>
                                                                </li> -->
                                                                    <?php if ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == true) { ?>
                                                                        <li>
                                                                            <a href="<?php echo $pageUrl . '-form?mode=view&eId=' . $row->id; ?>" class=" dropdown-item text-warning edit-item-btn">
                                                                                <i class="ri-eye-fill align-bottom me-2 text-warning"></i>
                                                                                View
                                                                            </a>
                                                                        </li>
                                                                    <?php } ?>
                                                                    <?php if ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == true) { ?>
                                                                        <li>
                                                                            <a href="<?php echo $pageUrl . '-form?eId=' . $row->id; ?>" class=" dropdown-item text-info edit-item-btn">
                                                                                <i class="ri-pencil-fill align-bottom me-2 text-info"></i>
                                                                                Edit
                                                                            </a>
                                                                        </li>
                                                                    <?php } ?>

                                                                    <?php if ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')): ?>
                                                                        <li><a href="#" data-url="<?php echo $pageurl . '?mode=delete&id=' . $row->id; ?>" id="sa-warning" class="dropdown-item text-danger remove-item-btn">
                                                                                <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i> Delete</a></li>
                                                                    <?php endif; ?>
                                                                </ul>
                                                            </div>
                                                        </td>
                                                    <?php
                                                    }
                                                    ?>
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
<?php

include('include/main_footer.php');

?>
<script>
    $(document).ready(function() {
        // Country change event - load states
        $('#country_id').on('change', function() {
            var country_id = $(this).val();
            $('#state_id').html('<option value="">All States</option>').prop('disabled', true);
            $('#city_id').html('<option value="">All Cities</option>').prop('disabled', true);

            if (country_id) {
                $.ajax({
                    url: 'fetch_city_state.php',
                    type: 'POST',
                    data: {
                        country_id: country_id
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status && response.stateOptions) {
                            // Replace "Select State" with "All States" for filter
                            var stateOptions = response.stateOptions.replace('Select State', 'All States');
                            $('#state_id').html(stateOptions).prop('disabled', false);
                        }
                    }
                });
            } else {
                // If no country selected, enable state dropdown with all states
                $('#state_id').html('<option value="">All States</option>').prop('disabled', false);
            }
        });

        // State change event - load cities
        $('#state_id').on('change', function() {
            var state_id = $(this).val();
            var country_id = $('#country_id').val();
            $('#city_id').html('<option value="">All Cities</option>').prop('disabled', true);

            if (state_id && country_id) {
                $.ajax({
                    url: 'fetch_city_state.php',
                    type: 'POST',
                    data: {
                        country_id: country_id,
                        state_id: state_id
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status && response.cityOptions) {
                            // Replace "Select City" with "All Cities" for filter
                            var cityOptions = response.cityOptions.replace('Select City', 'All Cities');
                            $('#city_id').html(cityOptions).prop('disabled', false);
                        }
                    }
                });
            } else if (!state_id && country_id) {
                // If no state selected but country is selected, enable city dropdown
                $('#city_id').html('<option value="">All Cities</option>').prop('disabled', false);
            }
        });

        // Initialize state dropdown if country is already selected
        <?php if (!empty($_POST['country_id'])) { ?>
            $('#country_id').trigger('change');
            setTimeout(function() {
                $('#state_id').val('<?php echo isset($_POST['state_id']) ? $_POST['state_id'] : ''; ?>').trigger('change');
            }, 500);
        <?php } ?>

        // Initialize city dropdown if state is already selected
        <?php if (!empty($_POST['state_id']) && !empty($_POST['country_id'])) { ?>
            setTimeout(function() {
                $('#city_id').val('<?php echo isset($_POST['city_id']) ? $_POST['city_id'] : ''; ?>');
            }, 1000);
        <?php } ?>
    });
</script>
</body>

</html>