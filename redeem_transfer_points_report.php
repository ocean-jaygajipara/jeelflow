<?php
/**
 * Transfer Points Report
 * Shows point distribution ledger by Distributor / Dealer / Partner with Date, Point Distribution, Cr, Dr, Balance, Expiry Date.
 */
$page_nm = "Transfer Points Report";
include('include/main_header.php');

?>
<style>
    .transfer-points-table th.date-col,
    .transfer-points-table td.date-col {
        width: 120px;
        white-space: nowrap;
    }

    .transfer-points-table th.dist-col,
    .transfer-points-table td.dist-col {
        max-width: 420px;
        white-space: normal;
        word-wrap: break-word;
        word-break: break-word;
    }

    .transfer-points-table th.cr-col,
    .transfer-points-table td.cr-col,
    .transfer-points-table th.dr-col,
    .transfer-points-table td.dr-col {
        width: 70px;
        white-space: nowrap;
        text-align: right;
    }

    .transfer-points-table th.balance-col,
    .transfer-points-table td.balance-col {
        width: 100px;
        white-space: nowrap;
        text-align: right;
    }

    .transfer-points-table th.expiry-col,
    .transfer-points-table td.expiry-col {
        width: 120px;
        white-space: nowrap;
    }
</style>
<?php

$pageUrl = SITE_URL . "redeem_transfer_points_report";
$main_menu_id = MAIN_MENU_JEEL_LOYALITY;
$sub_menu_id = SUB_MENU_REDEEM_TRANSFER_POINTS_REPORT;
$permissionView = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag') == true) ? true : false;

if (!$permissionView) {
    $ai_core->aiGoPage("404.php");
}

// Filters: role, user and date range
$isFilterApplied = !empty($_POST['redeem_role_id']) || !empty($_POST['redeem_user_id']) || !empty($_POST['date_from']) || !empty($_POST['date_to']);

$selectedRoleId = isset($_POST['redeem_role_id']) ? (int)$_POST['redeem_role_id'] : 0;
$selectedUserId = isset($_POST['redeem_user_id']) ? (int)$_POST['redeem_user_id'] : 0;
$dateFrom = isset($_POST['date_from']) ? trim($_POST['date_from']) : '';
$dateTo = isset($_POST['date_to']) ? trim($_POST['date_to']) : '';

$whereCompany = $session_company_id ? " AND company_id = '" . (int)$session_company_id . "'" : "";

// Common date filter SQL used for userIds query
$dateFilterSql = '';
if (!empty($dateFrom)) {
    $dateFilterSql .= " AND DATE(created_at) >= '" . $dateFrom . "'";
}
if (!empty($dateTo)) {
    $dateFilterSql .= " AND DATE(created_at) <= '" . $dateTo . "'";
}

// Users who have at least one transaction (as sender or receiver)
$userIdsQuery = "SELECT DISTINCT redeem_user_id AS uid FROM redeem_point_transactions WHERE is_deleted = 'No' " . $whereCompany . $dateFilterSql . "
                 UNION
                 SELECT DISTINCT from_user_id AS uid FROM redeem_point_transactions WHERE is_deleted = 'No' AND (from_user_id IS NOT NULL AND from_user_id > 0) " . $whereCompany . $dateFilterSql;
                //  echo $userIdsQuery; exit;
$userIdsResult = $ai_db->aiGetQueryObj($userIdsQuery);
$userIds = [];
foreach ($userIdsResult as $r) {
    $uid = isset($r->uid) ? (int)$r->uid : 0;
    if ($uid > 0) $userIds[$uid] = true;
}
$userIds = array_keys($userIds);

// When no transactions found for company/filters, skip users query and show empty state
$users = [];
if (!empty($userIds)) {
    // Qualify company_id with table alias to avoid "ambiguous column" when JOIN with redeem_roles
    $whereCompanyUser = $session_company_id ? " AND u.company_id = '" . (int)$session_company_id . "'" : "";

    // Extra filter for users (role / specific user)
    $userWhereExtra = '';
    if ($selectedRoleId) {
        $userWhereExtra .= " AND u.redeem_role_id = " . $selectedRoleId;
    }
    if ($selectedUserId) {
        $userWhereExtra .= " AND u.id = " . $selectedUserId;
    }

    $usersQuery = "SELECT u.id, u.name, u.redeem_role_id, u.city_id, u.state_id, r.name AS role_name
                   FROM redeem_user u
                   LEFT JOIN redeem_roles r ON r.id = u.redeem_role_id AND r.company_id = u.company_id
                   WHERE u.is_deleted = 'No' " . $whereCompanyUser . " AND u.id IN (" . implode(',', array_map('intval', $userIds)) . ")" . $userWhereExtra . "
                   ORDER BY r.sequence ASC, r.name ASC, u.name ASC";
    $users = $ai_db->aiGetQueryObj($usersQuery);
}
if (!is_array($users)) {
    $users = [];
}

// Build section label: "Role: City - Name"
function getUserSectionLabel($ai_core, $ai_db, $userId, $companyId) {
    $u = $ai_db->aiGetQueryObj("SELECT name, redeem_role_id, city_id FROM redeem_user WHERE id = " . (int)$userId . " AND company_id = '" . (int)$companyId . "' AND is_deleted = 'No' LIMIT 1");
    if (empty($u)) return 'User #' . $userId;
    $u = $u[0];
    $roleName = $ai_core->aiGetValue("redeem_roles", "name", "id", $u->redeem_role_id);
    $cityName = !empty($u->city_id) ? $ai_core->aiGetValue("city", "city_name", "id", $u->city_id) : '';
    $loc = $cityName ? $cityName : '';
    return ($roleName ? $roleName . ': ' : '') . ($loc ? $loc . ' - ' : '') . $u->name;
}

// Get "UserName (RoleName)" for a user id and role id (redeem_user table)
function getUserNameWithRole($ai_core, $ai_db, $userId, $roleId, $companyId) {
    if (empty($userId) || $userId == 0) return '';
    $u = $ai_db->aiGetQueryObj("SELECT name, redeem_role_id FROM redeem_user WHERE id = " . (int)$userId . " AND company_id = '" . (int)$companyId . "' AND is_deleted = 'No' LIMIT 1");
    if (empty($u) || !isset($u[0])) {
        $roleName = !empty($roleId) ? $ai_core->aiGetValue("redeem_roles", "name", "id", $roleId) : '';
        return 'User #' . $userId . ($roleName ? ' (' . $roleName . ')' : '');
    }
    $roleIdUsed = !empty($roleId) ? $roleId : (isset($u[0]->redeem_role_id) ? $u[0]->redeem_role_id : 0);
    $userName = isset($u[0]->name) ? trim($u[0]->name) : 'User #' . $userId;
    $roleName = '';
    if ($roleIdUsed) {
        $roleName = $ai_core->aiGetValue("redeem_roles", "name", "id", $roleIdUsed);
    }
    return $userName . ($roleName ? ' (' . $roleName . ')' : '');
}

// Point distribution description for a transaction (counterparty)
// When from_user_id != 0: show "FromUser (FromRole) share point to ToUser (ToRole)"
function getPointDistributionLabel($ai_core, $ai_db, $row, $companyId, $ledgerUserId = null) {
    $fromUserId = isset($row->from_user_id) ? (int)$row->from_user_id : 0;
    $fromRoleId = isset($row->from_user_role_id) ? (int)$row->from_user_role_id : 0;
    $toUserId = isset($row->redeem_user_id) ? (int)$row->redeem_user_id : 0;
    $toRoleId = isset($row->redeem_user_role_id) ? (int)$row->redeem_user_role_id : 0;

    if ($fromUserId != 0 && $ledgerUserId !== null) {
        // Proper msg: from user (from_user_role) share point to redeem_user (redeem_user_role)
        $fromPart = getUserNameWithRole($ai_core, $ai_db, $fromUserId, $fromRoleId, $companyId);
        $toPart = getUserNameWithRole($ai_core, $ai_db, $toUserId, $toRoleId, $companyId);
        if ($fromPart && $toPart) {
            return $fromPart . ' share point to ' . $toPart;
        }
    }

    if ($row->transaction_type == 'credit') {
        if (empty($row->from_user_id) || $row->from_user_id == 0) {
            return 'Company Pass';
        }
        $fu = $ai_db->aiGetQueryObj("SELECT name, redeem_role_id, city_id FROM redeem_user WHERE id = " . (int)$row->from_user_id . " AND company_id = '" . (int)$companyId . "' LIMIT 1");
        if (empty($fu)) return 'User #' . $row->from_user_id;
        $fu = $fu[0];
        $roleName = $ai_core->aiGetValue("redeem_roles", "name", "id", $row->from_user_role_id);
        $cityName = !empty($fu->city_id) ? $ai_core->aiGetValue("city", "city_name", "id", $fu->city_id) : '';
        return ($roleName ? $roleName . ': ' : '') . ($cityName ? $cityName . ' - ' : '') . $fu->name;
    } else {
        // debit: show to user (receiver)
        $tu = $ai_db->aiGetQueryObj("SELECT name, redeem_role_id, city_id FROM redeem_user WHERE id = " . (int)$row->redeem_user_id . " AND company_id = '" . (int)$companyId . "' LIMIT 1");
        if (empty($tu)) return 'User #' . $row->redeem_user_id;
        $tu = $tu[0];
        $roleName = $ai_core->aiGetValue("redeem_roles", "name", "id", $row->redeem_user_role_id);
        $cityName = !empty($tu->city_id) ? $ai_core->aiGetValue("city", "city_name", "id", $tu->city_id) : '';
        return ($roleName ? $roleName . ': ' : '') . ($cityName ? $cityName . ' - ' : '') . $tu->name;
    }
}

$companyId = $session_company_id ? $session_company_id : (isset($users[0]) ? null : null);
if ($companyId === null && !empty($users)) {
    $cu = $ai_db->aiGetQueryObj("SELECT company_id FROM redeem_user WHERE id = " . (int)$users[0]->id . " LIMIT 1");
    $companyId = isset($cu[0]->company_id) ? $cu[0]->company_id : 0;
}
?>
<div class="page-content">
    <?php
    $breadcrumbArray = [
        SITE_URL . 'dashboard' => 'Dashboard',
        '' => $page_nm,
    ];
    include("include/breadcrumb.php");
    ?>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0"><?php echo $page_nm; ?></h5>
                </div>
                <div class="card-body border-bottom pb-3">
                    <form method="POST" class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label for="redeem_role_id" class="form-label fw-bold">Role</label>
                            <select name="redeem_role_id" id="redeem_role_id" class="form-select select2">
                                <option value="">All Roles</option>
                                <?php
                                $roleWhereCompany = $session_company_id ? " AND company_id = '" . (int)$session_company_id . "'" : "";
                                $roleQuery = "SELECT id, name FROM redeem_roles WHERE is_deleted = 'No' AND status = 'Active' " . $roleWhereCompany . " ORDER BY sequence ASC, name ASC";
                                $roleResult = $ai_db->aiGetQueryObj($roleQuery);
                                foreach ($roleResult as $role) {
                                    $selected = ($selectedRoleId == $role->id) ? 'selected' : '';
                                    echo "<option value='{$role->id}' {$selected}>{$role->name}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="redeem_user_id" class="form-label fw-bold">User <small class="text-muted">(First Select Role.)</small></label>
                            <select name="redeem_user_id" id="redeem_user_id" class="form-select select2">
                                <option value="">All Users</option>
                                <?php
                                if ($selectedRoleId) {
                                    $userFilterCompany = $session_company_id ? " AND company_id = '" . (int)$session_company_id . "'" : "";
                                    $userFilterQuery = "SELECT id, name, mobile_no FROM redeem_user WHERE is_deleted = 'No' " . $userFilterCompany . " AND redeem_role_id = '" . $selectedRoleId . "' ORDER BY name ASC";
                                    $userFilterResult = $ai_db->aiGetQueryObj($userFilterQuery);
                                    foreach ($userFilterResult as $u) {
                                        $sel = ($selectedUserId == $u->id) ? 'selected' : '';
                                        $label = $u->name;
                                        if (!empty($u->mobile_no)) {
                                            $label .= ' (' . $u->mobile_no . ')';
                                        }
                                        echo "<option value='{$u->id}' {$sel}>{$label}</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="date_from" class="form-label fw-bold">From Date</label>
                            <input type="date" name="date_from" id="date_from" class="form-control" value="<?php echo htmlspecialchars($dateFrom); ?>">
                        </div>
                        <div class="col-md-2">
                            <label for="date_to" class="form-label fw-bold">To Date</label>
                            <input type="date" name="date_to" id="date_to" class="form-control" value="<?php echo htmlspecialchars($dateTo); ?>">
                        </div>
                        <div class="col-md-2 d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100">Filter</button>
                            <a href="<?php echo $pageUrl; ?>" class="btn btn-secondary">Reset</a>
                        </div>
                    </form>
                </div>
                <div class="card-body pt-3">
                    <?php
                    foreach ($users as $user) {
                        $uid = (int)$user->id;
                        $companyIdUser = $session_company_id ? $session_company_id : $ai_core->aiGetValue("redeem_user", "company_id", "id", $uid);
                        $sectionLabel = getUserSectionLabel($ai_core, $ai_db, $uid, $companyIdUser);
                        // Only fetch rows where this user has Cr or Dr: credit received (redeem_user_id=uid) or debit sent (from_user_id=uid)
                        $transWhere = "WHERE ((transaction_type = 'credit' AND redeem_user_id = " . $uid . ") OR (transaction_type = 'debit' AND from_user_id = " . $uid . "))
                                       AND company_id = '" . (int)$companyIdUser . "'
                                       AND is_deleted = 'No'";
                        if (!empty($dateFrom)) {
                            $transWhere .= " AND DATE(created_at) >= '" . $dateFrom . "'";
                        }
                        if (!empty($dateTo)) {
                            $transWhere .= " AND DATE(created_at) <= '" . $dateTo . "'";
                        }
                        $transQuery = "SELECT * FROM redeem_point_transactions " . $transWhere . " ORDER BY created_at ASC, id ASC";
                        $trans = $ai_db->aiGetQueryObj($transQuery);
                        if (empty($trans)) continue;

                        $balance = 0;
                        $balanceDisplay = '';
                        $expiryDisplay = '';
                    ?>
                    <div class="mb-4">
                        <h6 class="text-dark mb-2"><?php echo htmlspecialchars($sectionLabel); ?></h6>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm mb-0 transfer-points-table">
                                <thead class="table-light">
                                    <tr>
                                        <th class="date-col">Date</th>
                                        <th class="dist-col">Point Distribution</th>
                                        <th class="cr-col">Cr</th>
                                        <th class="dr-col">Dr</th>
                                        <th class="balance-col">Balance</th>
                                        <th class="expiry-col">Expiry Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($trans as $row) {
                                        $cr = '';
                                        $dr = '';
                                        if ($row->transaction_type == 'credit' && $row->redeem_user_id == $uid) {
                                            $cr = (float)$row->points;
                                            $balance += $cr;
                                        } elseif ($row->transaction_type == 'debit' && $row->from_user_id == $uid) {
                                            $dr = (float)$row->points;
                                            $balance -= $dr;
                                        }
                                        $balanceDisplay = $balance;
                                        $expiryDisplay = (!empty($row->expire_at) && strtotime($row->expire_at)) ? date('d-m-Y', strtotime($row->expire_at)) : '';
                                        $distLabel = getPointDistributionLabel($ai_core, $ai_db, $row, $companyIdUser, $uid);
                                        $dateStr = (!empty($row->created_at) && strtotime($row->created_at)) ? date('d-m-Y', strtotime($row->created_at)) : '';
                                    ?>
                                    <tr>
                                        <td class="date-col"><?php echo $dateStr; ?></td>
                                        <td class="dist-col"><?php echo htmlspecialchars($distLabel); ?></td>
                                        <td class="cr-col"><?php echo $cr !== '' ? $cr : ''; ?></td>
                                        <td class="dr-col"><?php echo $dr !== '' ? $dr : ''; ?></td>
                                        <td class="balance-col"><?php echo $balanceDisplay; ?></td>
                                        <td class="expiry-col"><?php echo $expiryDisplay; ?></td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php } ?>

                    <?php if (empty($users)) { ?>
                        <p class="text-muted mb-0">No transfer points data found.</p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include('include/main_footer.php'); ?>
