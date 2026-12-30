<?php

// error_reporting(E_ALL);
$page_nm = "Request for Gift";

include('include/main_header.php');

$pageUrl = SITE_URL . "redeem_request_for_gift";
$tableName = "redeem_user_request_for_gift";


$main_menu_id = MAIN_MENU_JEEL_LOYALITY;
$sub_menu_id = SUB_MENU_REDEEM_REQUEST_FOR_GIFT;
$permissionView = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag') == true) ? true : false;
$permissionAdd = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == true) ? true : false;
$permissionEdit = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == true) ? true : false;
$permissionDelete = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag') == true) ? true : false;


//  Forcefully 
$permissionAdd = false;
$permissionDelete = false;

if (!$permissionView) {
    $ai_core->aiGoPage("404.php");
}


$isFilterApplied = !empty($_REQUEST['filter']) || !empty($_POST['designation_id']) || !empty($_POST['status_filter']) || !empty($_GET['status_filter']);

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
                    <h6 class="card-title mb-0"> <?php echo $page_nm; ?> Filter </h6>
                    <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="<?php echo $isFilterApplied ? 'true' : 'false'; ?>" aria-controls="filterCollapse">
                        <i class="fa-solid fa-filter"></i>
                    </button>
                </div>
                <div class="collapse <?php echo $isFilterApplied ? 'show' : ''; ?>" id="filterCollapse">
                    <div class="card-body">
                        <form method="POST" class="mb-2" id="statusFilterForm">
                            <div class="row align-items-end g-2">
                                <!-- Status Filter -->
                                <div class="col-md-3">
                                    <label for="status_filter" class="form-label fw-bold">Select Status</label>
                                    <select name="status_filter" id="status_filter" class="form-select" onchange="document.getElementById('statusFilterForm').submit();">
                                        <option value="">All Status</option>
                                        <?php
                                        // Get distinct statuses from database
                                        $statusQuery = "SELECT DISTINCT status FROM $tableName WHERE is_deleted = 'No'";
                                        if ($session_company_id) {
                                            $statusQuery .= " AND company_id = '" . $session_company_id . "'";
                                        }
                                        $statusQuery .= " ORDER BY status ASC";
                                        $statusResult = $ai_db->aiGetQueryObj($statusQuery);
                                        
                                        $selectedStatus = isset($_POST['status_filter']) ? $_POST['status_filter'] : (isset($_GET['status_filter']) ? $_GET['status_filter'] : '');
                                        
                                        foreach ($statusResult as $statusRow) {
                                            if (!empty($statusRow->status)) {
                                                $statusValue = $statusRow->status;
                                                $statusLabel = ucfirst($statusValue);
                                                $selected = ($selectedStatus == $statusValue) ? 'selected' : '';
                                                echo "<option value='{$statusValue}' {$selected}>{$statusLabel}</option>";
                                            }
                                        }
                                        ?>
                                    </select>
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
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0"> <?php echo $page_nm; ?> </h5>
                    <?php if (@$_REQUEST['mode'] != 'add') { ?>
                        <div class="d-flex justify-content-end ">
                            <div class="mb-0 m-1">
                                <input type="text" id="search-box" class="form-control" placeholder="Search...">
                            </div>
                            <?php if ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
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
                                            <!-- <th>Sr No.</th> -->
                                            <?php
                                            if (!$session_company_id) {
                                            ?>
                                                <th>Company Name</th>
                                            <?php
                                            }
                                            ?>
                                            <th>Request Date</th>
                                            <th>User Name</th>
                                            <th>Product Number</th>
                                            <th>Product Point</th>
                                            <th>Status</th>

                                            <th>Status By</th>
                                            <th>Status Date</th>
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

                                        // Add status filter if provided
                                        $statusFilter = '';
                                        if (isset($_POST['status_filter']) && !empty($_POST['status_filter'])) {
                                            $statusFilter = trim($_POST['status_filter']);
                                        } elseif (isset($_GET['status_filter']) && !empty($_GET['status_filter'])) {
                                            $statusFilter = trim($_GET['status_filter']);
                                        }
                                        if (!empty($statusFilter)) {
                                            $whereClause .= " AND status = '" . addslashes($statusFilter) . "'";
                                        }

                                        $qry = "SELECT * FROM $tableName $whereClause ORDER BY created_at DESC";
                                        // echo $qry; exit; 
                                        $result = $ai_db->aiGetQueryObj($qry);
                                        $counter = 1;
                                        if (COUNT($result) > 0) {
                                            foreach ($result as $row) {
                                                // echo "<pre>"; print_r($row); echo "</pre> <br>";
                                        ?>
                                                <tr>
                                                    <!-- <td><?php echo $counter++; ?></td> -->

                                                    <?php if (!$session_company_id) { ?>
                                                        <td><?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?>
                                                        <?php } ?>
                                                        <td>
                                                            <?php
                                                            echo (!empty($row->created_at) && strtotime($row->created_at))
                                                                ? date('d-m-Y H:i A', strtotime($row->created_at))
                                                                : '';
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            echo $ai_db->aiGetDirectValue('redeem_user', 'name', ' id =' . $row->request_user_id . " AND company_id ='" . $row->company_id . "'");
                                                            echo '(' . $ai_db->aiGetDirectValue('redeem_user', 'mobile_no', ' id =' . $row->request_user_id . " AND company_id ='" . $row->company_id . "'") . ')';
                                                            echo '<br> <b>Current :  ' . $ai_db->aiGetDirectValue('redeem_user', 'current_point', ' id =' . $row->request_user_id . " AND company_id ='" . $row->company_id . "'").' Points';
                                                            ?>
                                                        </td>
                                                        <td><?php echo $ai_db->aiGetDirectValue('redeem_gift_product_master', 'product_name', ' id =' . $row->redeem_product_id . " AND company_id ='" . $row->company_id . "'"); ?></td>
                                                        <td><?php echo $row->product_point; ?></td>

                                                        <td>
                                                            <!-- <?php if ($row->status == STATUS_ACTIVE) { ?>
                                                                <a href="<?php echo $pageurl . "?updateStatus=Deactive&eId=" . $row->id; ?>"
                                                                    class="badge bg-danger-subtle text-danger text-uppercase"
                                                                    style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                                                                    <?php echo STATUS_DEACTIVE; ?>
                                                                </a>
                                                            <?php } else { ?>
                                                                <a href="<?php echo $pageurl . "?updateStatus=Active&eId=" . $row->id; ?>"
                                                                    class="badge bg-success-subtle text-success text-uppercase"
                                                                    style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                                                                    <?php echo STATUS_ACTIVE; ?>
                                                                </a>
                                                            <?php } ?> -->
                                                            <?= ucfirst($row->status) ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                                                $otherStatusBy = null;
                                                                if($row->status == 'dispatch' && !empty($row->dispatch_by_id)) $otherStatusBy = $row->dispatch_by_id;
                                                                if($row->status == 'cancel' && !empty($row->cancel_by_id)) $otherStatusBy = $row->cancel_by_id;
                                                                if($otherStatusBy){
                                                                    echo $ai_db->aiGetDirectValue('team_person', 'team_person_type_name', ' id = "'.$otherStatusBy.'"');
                                                                }else{
                                                                    echo '--';
                                                                }
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $otherDateAt = null;
                                                            if ($row->status == 'dispatch' && !empty($row->dispatch_at) && strtotime($row->dispatch_at)) $otherDateAt = $row->dispatch_at;
                                                            if ($row->status == 'cancel' && !empty($row->cancel_at) && strtotime($row->cancel_at)) $otherDateAt = $row->cancel_at;
                                                            echo (!empty($otherDateAt) && strtotime($otherDateAt))
                                                                ? date('d-m-Y H:i A', strtotime($otherDateAt))
                                                                : '';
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
                                                                        <!-- <?php if ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == true) { ?>
                                                                            <li>
                                                                                <a href="<?php echo $pageUrl . '-form?mode=view&eId=' . $row->id; ?>" class=" dropdown-item text-warning edit-item-btn">
                                                                                    <i class="ri-eye-fill align-bottom me-2 text-warning"></i>
                                                                                    View
                                                                                </a>
                                                                            </li>
                                                                        <?php } ?> -->
                                                                        <?php if ($permissionEdit) { ?>
                                                                            <li>
                                                                                <a href="<?php echo $pageUrl . '-form?eId=' . $row->id; ?>" class=" dropdown-item text-info edit-item-btn">
                                                                                    <i class="ri-pencil-fill align-bottom me-2 text-info"></i>
                                                                                    Edit
                                                                                </a>
                                                                            </li>
                                                                        <?php } ?>

                                                                        <?php if ($permissionDelete): ?>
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
        // Determine the Request Date column index (0 if no company column, 1 if company column exists)
        var requestDateColumnIndex = <?php echo (!$session_company_id) ? 1 : 0; ?>;
        
        // Check if DataTable is already initialized
        if ($.fn.DataTable.isDataTable('#my-data-table')) {
            var table = $('#my-data-table').DataTable();
            // Set default sort to Request Date column (descending)
            table.order([requestDateColumnIndex, 'desc']).draw();
        } else {
            // Initialize DataTable with default sort on Request Date column (descending)
            var table = $('#my-data-table').DataTable({
                order: [[requestDateColumnIndex, 'desc']]
            });
        }
    });
</script>

</body>

</html>