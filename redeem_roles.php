<?php

error_reporting(E_ALL);
$page_nmadd = " Add Redeem Role";
$page_nmupdate = "Edit Redeem Role";
$page_nmview = "View Redeem Role";

$page_nm = "Redeem Role";

include('include/main_header.php');

$pageUrl = SITE_URL . "redeem_roles";
$tableName = "redeem_roles";


$main_menu_id = MAIN_MENU_JEEL_LOYALITY;
$sub_menu_id = SUB_MENU_REDEEM_ROLE;
$permissionView = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag') == true) ? true : false;
$permissionAdd = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == true) ? true : false;
$permissionEdit = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == true) ? true : false;
$permissionDelete = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag') == true) ? true : false;

// print_r($_SESSION); exit;
if (!$permissionView) {
    $ai_core->aiGoPage("404.php");
}

$isFilterApplied = !empty($_REQUEST['filter']) || !empty($_POST['designation_id']);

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
if ($_REQUEST['mode'] == 'delete' && $id != '') {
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
        // SITE_URL . 'redeem_roles' => 'Redeem Roles',
        '' => $page_nm,
    ];
    include("include/breadcrumb.php")
    ?>
    <!-- container-fluid -->

    <div class="row d-none">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between" style="padding: 10px 15px;">
                    <h6 class="card-title mb-0"> <?php echo $page_nm; ?> Filter </h6>
                    <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="<?php echo $isFilterApplied ? 'true' : 'false'; ?>" aria-controls="filterCollapse">
                        <i class="fa-solid fa-filter"></i>
                    </button>
                </div>
                <div class="collapse <?php echo $isFilterApplied ? 'show' : ''; ?>" id="filterCollapse">
                    <div class="card-body">
                        <form method="POST" class="mb-2" id="designationForm">
                            <div class="row align-items-end g-2">
                                <!-- Designation Filter -->
                                <div class="col-md-3">
                                    <label for="designation_id" class="form-label fw-bold">Select Designation</label>
                                    <select name="designation_id" id="designation_id" class="form-select select2" onchange="document.getElementById('designationForm').submit();">
                                        <option value="">Select Designation</option>
                                        <?php
                                        $designationQuery = "SELECT id, designation_name FROM designation";
                                        $designationResult = $ai_db->aiGetQueryObj($designationQuery);
                                        foreach ($designationResult as $designation) {
                                            $selected = (isset($_POST["designation_id"]) && $_POST["designation_id"] == $designation->id) ? "selected" : "";
                                            echo "<option value='{$designation->id}' {$selected}>{$designation->designation_name}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>


                                <div class="col-md-auto d-flex gap-2">
                                    <a href="team_person?filter=open" class="btn btn-secondary">
                                        <i class="fa-solid fa-arrows-rotate"></i>
                                    </a>

                                    <!-- <button type="submit" name="export_excel" class="btn btn-success">
                                                    <i class="fas fa-file-excel"></i> Export to Excel
                                                </button> -->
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
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0"> <?php echo $page_nm; ?> </h5>
                    <?php if (@$_REQUEST['mode'] != 'add') { ?>
                        <div class="d-flex justify-content-end ">
                            <div class="mb-0 m-1">
                                <input type="text" id="search-box" class="form-control" placeholder="Search...">
                            </div>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                <a id="delete_all" class="btn btn-danger m-1 d-none">
                                    <i class="mdi mdi-trash-can"></i>
                                </a>
                            <?php } ?>
                            <?php if ($permissionAdd) { ?>
                                <a href="<?php echo $pageUrl . '-form'; ?>" class="btn btn-success m-1" title="Add New">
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
                                <table id="my-data-table"
                                    class="table table-bordered  nowrap table-striped align-middle dataTable no-footer dtr-inline"
                                    style="width: 100%;" aria-describedby="example_info">
                                    <thead>
                                        <tr>
                                            <th>Sr No.</th>
                                            <?php
                                            if (!$session_company_id) {
                                            ?>
                                                <th>Company Name </th>
                                            <?php
                                            }
                                            ?>
                                            <th>Role </th>
                                            <th>Parent Role</th>
                                            <th>Sequence</th>
                                            <th>App Login</th>
                                            <th>Status</th>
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

                                        if($session_company_id){
                                            $whereClause .= " AND company_id = '" . $session_company_id . "' ";
                                        }
                                        
                                        $all_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'all_data_flag');
                                        $personal_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'personal_data_flag');

                                        $all_data = 1;
                                        $personal_data = 1;

                                        if ($all_data == 1) {
                                            $whereClause .= '';
                                        } else if ($personal_data == 1) {
                                            $whereClause .= " AND created_by_id = '" . $_SESSION['aid'] . "'";
                                        }

                                        if (!empty($_POST['designation_id'])) {
                                            $designation_id = $_POST['designation_id'];
                                            $whereClause .= " AND designation_id = '$designation_id'";
                                        }
                                        $qry = "SELECT * FROM $tableName $whereClause ORDER BY sequence ASC, id ASC";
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
                                                        <td><?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?>
                                                        <?php } ?>
                                                        <td><?php echo ($row->name); ?></td>
                                                        <td>
                                                            <?php
                                                            if (isset($row->parent_role_id) && !empty($row->parent_role_id)) {
                                                                $parentRoleName = $ai_core->aiGetValue("redeem_roles", "name", "id", $row->parent_role_id);
                                                                echo $parentRoleName ? $parentRoleName : '-';
                                                            } else {
                                                                echo '<span class="badge bg-primary">Top Level</span>';
                                                            }
                                                            ?>
                                                        </td>
                                                        <td><?php echo isset($row->sequence) ? $row->sequence : '0'; ?></td>
                                                        <td>
                                                            <?php
                                                            $appLoginEnabled = isset($row->app_login_enabled) ? $row->app_login_enabled : 'No';
                                                            if ($appLoginEnabled == 'Yes') {
                                                                echo '<span class="badge bg-success">Yes</span>';
                                                            } else {
                                                                echo '<span class="badge bg-danger">No</span>';
                                                            }
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            if ($permissionEdit) {
                                                                if ($row->status == STATUS_ACTIVE) { ?>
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
                                                            <?php
                                                                }
                                                            } else {
                                                                echo ucfirst(str_replace("-", " ", $row->status));
                                                            }
                                                            ?>
                                                        </td>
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
                                                                        <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == true) { ?>
                                                                            <li>
                                                                                <a href="<?php echo $pageUrl . '-form?eId=' . $row->id; ?>" class=" dropdown-item text-info edit-item-btn">
                                                                                    <i class="ri-pencil-fill align-bottom me-2 text-info"></i>
                                                                                    Edit
                                                                                </a>
                                                                            </li>
                                                                        <?php } ?>

                                                                        <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')): ?>
                                                                            <li><a href="#" data-url="<?php echo $pageUrl . '?mode=delete&id=' . $row->id; ?>" id="sa-warning" class="dropdown-item text-danger remove-item-btn">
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

</body>

</html>