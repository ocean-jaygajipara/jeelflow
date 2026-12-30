<?php
include('root/config.php');

$main_menu_id = MAIN_MENU_DASHBOARD;
$sub_menu_id = DASHBOARD_SUB_MENU;

if (!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) {
    $ai_core->aiGoPage("404.php");
}

function dashCan($mainMenuId, $subMenuId, $flag = 'view_flag')
{
    global $ai_core;
    try {
        return (bool) $ai_core->hasPermission($_SESSION['company_id'] ?? '', $_SESSION['role_id'] ?? '', $mainMenuId, $subMenuId, $flag);
    } catch (Throwable $e) {
        return false;
    }
}

function dashRows($sql)
{
    global $ai_db;
    try {
        return $ai_db->aiGetQuery($sql);
    } catch (Throwable $e) {
        error_log('dashboard: ' . $e->getMessage());
        return [];
    }
}

function dashValue($sql, $field = 'total')
{
    $rows = dashRows($sql);
    return $rows[0][$field] ?? 0;
}

function dashH($value, $fallback = '-')
{
    $value = trim((string) $value);
    return $value === '' ? $fallback : htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function dashMoney($amount)
{
    $amount = round((float) $amount);
    $negative = $amount < 0;
    $num = (string) abs($amount);
    if (strlen($num) > 3) {
        $last3 = substr($num, -3);
        $rest = substr($num, 0, -3);
        $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
        $num = $rest . ',' . $last3;
    }
    return ($negative ? '-' : '') . '₹' . $num;
}

function dashNum($value)
{
    return number_format((float) $value);
}

function dashInitial($name)
{
    $name = trim((string) $name);
    return $name === '' ? '?' : htmlspecialchars(mb_strtoupper(mb_substr($name, 0, 1)), ENT_QUOTES, 'UTF-8');
}

function dashAvatarClass($name)
{
    return 'rk-bg-' . (abs(crc32((string) $name)) % 8);
}

$showAllData = (isset($_SESSION['IS_MASTER_ADMIN']) && $_SESSION['IS_MASTER_ADMIN'] == 'Yes')
    || (isset($_SESSION['parent_type']) && $_SESSION['parent_type'] == 0);
$uid = intval(LOGIN_ID);

$inqScope = $showAllData ? '' : " AND (i.inquiry_assigned_to_id = '$uid' OR i.inquiry_created_by_id = '$uid')";
$fupScope = $showAllData ? '' : " AND (f.assign_to_id = '$uid' OR f.created_by_id = '$uid')";
$salesScope = $showAllData ? '' : " AND s.created_by_id = '$uid'";
$custScope = $showAllData ? '' : " AND (c.team_person_id = '$uid' OR c.created_by = '$uid')";

$canInquiry = dashCan(MAIN_MENU_MARKETING, INQUIRY_SUB_MENU);
$canLead = dashCan(MAIN_MENU_MARKETING, LEAD_SUB_MENU);
$canFollowup = dashCan(MAIN_MENU_MARKETING, FOLLOW_UP_SUB_MENU);
$canCustomer = dashCan(MAIN_MENU_CUSTOMER, CUSTOMER_SUB_MENU);
$canQuotation = dashCan(MAIN_MENU_SALES_MANAGEMENT, QUOTATIONS_SUB_MENU);
$canOrder = dashCan(MAIN_MENU_SALES_MANAGEMENT, ORDERS_SUB_MENU);
$canAddInquiry = dashCan(MAIN_MENU_MARKETING, INQUIRY_SUB_MENU, 'insert_flag');
$canAddQuotation = dashCan(MAIN_MENU_SALES_MANAGEMENT, QUOTATIONS_SUB_MENU, 'insert_flag');
$canMarketing = $canInquiry || $canLead;

/* ---------- KPI data ---------- */
$inq = dashRows("SELECT
        SUM(i.type = 'Inquiry') AS inquiries,
        SUM(i.type = 'Lead') AS leads,
        SUM(i.type = 'Inquiry' AND i.created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')) AS inquiries_month,
        SUM(i.type = 'Lead' AND i.created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')) AS leads_month,
        SUM(DATE(i.created_at) = CURDATE()) AS today_total,
        COUNT(*) AS total
    FROM inquiry i WHERE i.is_deleted = 'No' $inqScope")[0] ?? [];

$totalEnquiries = intval($inq['total'] ?? 0);
$conversionRate = $totalEnquiries > 0 ? round((intval($inq['leads'] ?? 0) / $totalEnquiries) * 100, 1) : 0;

$fup = dashRows("SELECT
        SUM(DATE(f.followup_reminder_date) = CURDATE() AND (f.response IS NULL OR f.response = '')) AS today_pending,
        SUM(DATE(f.followup_reminder_date) < CURDATE() AND (f.response IS NULL OR f.response = '')) AS overdue,
        SUM(DATE(f.followup_reminder_date) > CURDATE() AND DATE(f.followup_reminder_date) <= DATE_ADD(CURDATE(), INTERVAL 7 DAY) AND (f.response IS NULL OR f.response = '')) AS upcoming
    FROM followup f WHERE f.is_deleted = 'No' $fupScope")[0] ?? [];

$cust = dashRows("SELECT COUNT(*) AS total,
        SUM(c.created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')) AS month_total
    FROM customer c WHERE c.is_deleted = 'No' AND c.flag = 'customer' $custScope")[0] ?? [];

$sales = [];
foreach (dashRows("SELECT s.sales_management_type AS type, COUNT(*) AS total,
        SUM(s.grand_total) AS amount,
        SUM(s.created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')) AS month_total,
        SUM(CASE WHEN s.created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01') THEN s.grand_total ELSE 0 END) AS month_amount
    FROM sales_management s WHERE s.is_deleted = 'No' $salesScope GROUP BY s.sales_management_type") as $row) {
    $sales[$row['type']] = $row;
}

/* ---------- Chart data ---------- */
$months = [];
for ($m = 11; $m >= 0; $m--) {
    $key = date('Y-m', strtotime("first day of -$m month"));
    $months[$key] = ['label' => date('M y', strtotime($key . '-01')), 'all' => 0, 'lead' => 0];
}
foreach (dashRows("SELECT DATE_FORMAT(i.created_at, '%Y-%m') AS ym, COUNT(*) AS all_total, SUM(i.type = 'Lead') AS lead_total
    FROM inquiry i
    WHERE i.is_deleted = 'No' AND i.created_at >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 11 MONTH), '%Y-%m-01') $inqScope
    GROUP BY ym") as $row) {
    if (isset($months[$row['ym']])) {
        $months[$row['ym']]['all'] = intval($row['all_total']);
        $months[$row['ym']]['lead'] = intval($row['lead_total']);
    }
}

$sourceLabels = [];
$sourceValues = [];
$sourceRows = dashRows("SELECT COALESCE(ls.name, 'Not specified') AS name, COUNT(*) AS total
    FROM inquiry i LEFT JOIN lead_source ls ON ls.id = i.source_of_inquiry_id
    WHERE i.is_deleted = 'No' $inqScope
    GROUP BY name ORDER BY total DESC");
$others = 0;
foreach ($sourceRows as $index => $row) {
    if ($index < 6) {
        $sourceLabels[] = $row['name'];
        $sourceValues[] = intval($row['total']);
    } else {
        $others += intval($row['total']);
    }
}
if ($others > 0) {
    $sourceLabels[] = 'Others';
    $sourceValues[] = $others;
}

$statusLabels = [];
$statusValues = [];
foreach (dashRows("SELECT COALESCE(fs.followup_status_name, 'Not set') AS name, COUNT(*) AS total
    FROM inquiry i LEFT JOIN followup_status fs ON fs.id = i.first_followup_status_id
    WHERE i.is_deleted = 'No' $inqScope
    GROUP BY name ORDER BY total DESC LIMIT 8") as $row) {
    $statusLabels[] = $row['name'];
    $statusValues[] = intval($row['total']);
}

/* ---------- Tables ---------- */
$dueFollowups = $canFollowup ? dashRows("SELECT f.id, f.followup_reminder_date, f.remark,
        COALESCE(NULLIF(i.customer_name, ''), c.customer_name) AS customer_name,
        COALESCE(NULLIF(i.mobile, ''), c.mobile_no) AS mobile,
        tp.team_person_type_name AS assigned_to,
        fs.followup_status_name AS status_name
    FROM followup f
    LEFT JOIN inquiry i ON i.id = f.inquiry_id
    LEFT JOIN customer c ON c.id = f.customer_id
    LEFT JOIN team_person tp ON tp.id = f.assign_to_id
    LEFT JOIN followup_status fs ON fs.id = f.status
    WHERE f.is_deleted = 'No' AND (f.response IS NULL OR f.response = '')
        AND DATE(f.followup_reminder_date) <= DATE_ADD(CURDATE(), INTERVAL 7 DAY) $fupScope
    ORDER BY f.followup_reminder_date ASC LIMIT 8") : [];

$recentInquiries = $canMarketing ? dashRows("SELECT i.id, i.type, i.inquiry_number, i.customer_name, i.mobile, i.created_at,
        ls.name AS source_name, tp.team_person_type_name AS assigned_to, fs.followup_status_name AS status_name
    FROM inquiry i
    LEFT JOIN lead_source ls ON ls.id = i.source_of_inquiry_id
    LEFT JOIN team_person tp ON tp.id = i.inquiry_assigned_to_id
    LEFT JOIN followup_status fs ON fs.id = i.first_followup_status_id
    WHERE i.is_deleted = 'No' $inqScope
    ORDER BY i.id DESC LIMIT 8") : [];

$salesTypes = [];
$canQuotation ? $salesTypes[] = "'Quotation'" : null;
$canOrder ? $salesTypes[] = "'Order'" : null;
$recentSales = !empty($salesTypes) ? dashRows("SELECT s.id, s.sales_management_type AS type, s.sales_management_no, s.sales_management_date, s.created_at,
        s.grand_total, COALESCE(NULLIF(c.customer_name, ''), s.person_name) AS customer_name
    FROM sales_management s
    LEFT JOIN customer c ON c.id = s.customer_id
    WHERE s.is_deleted = 'No' AND s.sales_management_type IN (" . implode(',', $salesTypes) . ") $salesScope
    ORDER BY s.id DESC LIMIT 6") : [];

$teamPerformance = ($showAllData && $canMarketing) ? dashRows("SELECT tp.team_person_type_name AS name, COUNT(*) AS total, SUM(i.type = 'Lead') AS leads
    FROM inquiry i
    INNER JOIN team_person tp ON tp.id = i.inquiry_assigned_to_id
    WHERE i.is_deleted = 'No' AND i.created_at >= DATE_SUB(CURDATE(), INTERVAL 90 DAY)
    GROUP BY tp.id, tp.team_person_type_name ORDER BY total DESC LIMIT 6") : [];
$teamMax = !empty($teamPerformance) ? max(array_column($teamPerformance, 'total')) : 0;

$hour = intval(date('G'));
$greeting = $hour < 12 ? 'Good Morning' : ($hour < 17 ? 'Good Afternoon' : 'Good Evening');
$userName = ucfirst($_SESSION['username'] ?? 'User');

$kpis = [];
if ($canInquiry) {
    $kpis[] = ['label' => 'Inquiries', 'value' => dashNum($inq['inquiries'] ?? 0), 'sub' => dashNum($inq['inquiries_month'] ?? 0) . ' this month', 'icon' => 'ri-questionnaire-line', 'color' => 'indigo', 'url' => 'inquiry.php?type=Inquiry'];
}
if ($canLead) {
    $kpis[] = ['label' => 'Leads', 'value' => dashNum($inq['leads'] ?? 0), 'sub' => dashNum($inq['leads_month'] ?? 0) . ' this month', 'icon' => 'ri-user-star-line', 'color' => 'emerald', 'url' => 'inquiry.php?type=Lead'];
}
if ($canCustomer) {
    $kpis[] = ['label' => 'Customers', 'value' => dashNum($cust['total'] ?? 0), 'sub' => dashNum($cust['month_total'] ?? 0) . ' new this month', 'icon' => 'ri-team-line', 'color' => 'sky', 'url' => 'customer_crud.php?flag=customer'];
}
if ($canMarketing) {
    $kpis[] = ['label' => 'Lead Conversion', 'value' => $conversionRate . '%', 'sub' => dashNum($totalEnquiries) . ' total enquiries', 'icon' => 'ri-line-chart-line', 'color' => 'violet', 'url' => 'inquiry.php?type=Lead'];
}
if ($canFollowup) {
    $kpis[] = ['label' => "Today's Followups", 'value' => dashNum($fup['today_pending'] ?? 0), 'sub' => dashNum($fup['upcoming'] ?? 0) . ' in next 7 days', 'icon' => 'ri-calendar-check-line', 'color' => 'amber', 'url' => 'follow_up.php'];
    $kpis[] = ['label' => 'Overdue Followups', 'value' => dashNum($fup['overdue'] ?? 0), 'sub' => 'Pending response', 'icon' => 'ri-alarm-warning-line', 'color' => 'rose', 'url' => 'follow_up.php'];
}
if ($canQuotation) {
    $kpis[] = ['label' => 'Quotations', 'value' => dashNum($sales['Quotation']['total'] ?? 0), 'sub' => dashMoney($sales['Quotation']['amount'] ?? 0) . ' total value', 'icon' => 'ri-file-list-3-line', 'color' => 'blue', 'url' => 'sales_management.php?type=Quotation'];
}
if ($canOrder) {
    $kpis[] = ['label' => 'Orders', 'value' => dashNum($sales['Order']['total'] ?? 0), 'sub' => dashMoney($sales['Order']['month_amount'] ?? 0) . ' this month', 'icon' => 'ri-shopping-bag-3-line', 'color' => 'teal', 'url' => 'sales_management.php?type=Order'];
}
?>
<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-image="img-1" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light" data-theme-color="0">

<head>
    <meta charset="utf-8">
    <title><?= SITE_TITLE ?> | Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include("include/css.php"); ?>
</head>

<body>
    <div id="layout-wrapper">
        <div class="app-menu navbar-menu">
            <div class="navbar-brand-box">
                <?php include("include/logo.php"); ?>
                <button type="button" class="btn btn-sm p-0 fs-3xl header-item float-end btn-vertical-sm-hover" id="vertical-hover">
                    <i class="ri-record-circle-line"></i>
                </button>
                <div class="vertical-menu-btn-wrapper header-item vertical-icon">
                    <button type="button" class="btn btn-sm px-0 fs-xl vertical-menu-btn topnav-hamburger shadow hamburger-icon" id="topnav-hamburger-icon">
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
            <header id="page-topbar">
                <div class="layout-width">
                    <div class="navbar-header">
                        <div class="d-flex">
                            <div class="navbar-brand-box horizontal-logo">
                                <?php include("include/logo.php"); ?>
                            </div>
                            <div class="header-item flex-shrink-0 me-3 vertical-btn-wrapper">
                                <button type="button" class="btn btn-sm px-0 fs-xl vertical-menu-btn topnav-hamburger border hamburger-icon" id="topnav-hamburger-icon">
                                    <i class='bx bx-chevrons-right arrow-right'></i>
                                    <i class='bx bx-chevrons-left arrow-left'></i>
                                </button>
                            </div>
                            <h4 class="mb-sm-0 header-item page-title lh-base">Dashboard</h4>
                        </div>
                        <?php include("include/header.php"); ?>
                    </div>
                </div>
            </header>
        </div>

        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid rk-dashboard">

                    <!-- Welcome -->
                    <div class="card rk-welcome mb-4">
                        <div class="card-body p-4">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative" style="z-index: 1;">
                                <div>
                                    <h3 class="mb-1"><?= $greeting ?>, <?= dashH($userName) ?>!</h3>
                                    <p class="mb-0 fs-md opacity-75">
                                        <?= date('l, d-m-Y') ?>
                                        <?php if ($canFollowup) { ?>
                                            &nbsp;|&nbsp; You have <b><?= dashNum($fup['today_pending'] ?? 0) ?></b> followups today and <b><?= dashNum($fup['overdue'] ?? 0) ?></b> overdue.
                                        <?php } ?>
                                    </p>
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php if ($canAddInquiry) { ?>
                                        <a href="inquiry.php?mode=add&type=Inquiry" class="btn btn-light"><i class="ri-add-line align-middle me-1"></i> Add Inquiry</a>
                                    <?php } ?>
                                    <?php if ($canFollowup) { ?>
                                        <a href="follow_up.php" class="btn btn-light"><i class="ri-calendar-check-line align-middle me-1"></i> Followups</a>
                                    <?php } ?>
                                    <?php if ($canAddQuotation) { ?>
                                        <a href="sales_management.php?mode=add&type=Quotation" class="btn btn-light"><i class="ri-file-add-line align-middle me-1"></i> New Quotation</a>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- KPIs -->
                    <?php if (!empty($kpis)) { ?>
                        <div class="row">
                            <?php foreach ($kpis as $kpi) { ?>
                                <div class="col-sm-6 col-xl-3">
                                    <a href="<?= $kpi['url'] ?>" class="text-reset">
                                        <div class="card rk-kpi rk-kpi-<?= $kpi['color'] ?>">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <div>
                                                        <div class="rk-kpi-label mb-2"><?= $kpi['label'] ?></div>
                                                        <div class="rk-kpi-value"><?= $kpi['value'] ?></div>
                                                        <div class="rk-kpi-sub mt-2"><?= $kpi['sub'] ?></div>
                                                    </div>
                                                    <span class="rk-kpi-icon">
                                                        <i class="<?= $kpi['icon'] ?>"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php } ?>
                        </div>
                    <?php } ?>

                    <?php if ($canMarketing) { ?>
                        <!-- Charts -->
                        <div class="row">
                            <div class="col-xl-8">
                                <div class="card">
                                    <div class="card-header rk-card-head rk-head-indigo d-flex align-items-center">
                                        <h4 class="card-title mb-0 flex-grow-1"><i class="ri-line-chart-fill text-primary me-1"></i>Enquiry Trend (Last 12 Months)</h4>
                                        <span class="badge bg-primary-subtle text-primary fs-sm"><?= dashNum(array_sum(array_column($months, 'all'))) ?> received</span>
                                    </div>
                                    <div class="card-body">
                                        <div id="rk_trend_chart" style="min-height: 330px;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4">
                                <div class="card">
                                    <div class="card-header rk-card-head rk-head-violet">
                                        <h4 class="card-title mb-0"><i class="ri-pie-chart-2-fill me-1" style="color:#a855f7"></i>Enquiries by Source</h4>
                                    </div>
                                    <div class="card-body">
                                        <?php if (!empty($sourceValues)) { ?>
                                            <div id="rk_source_chart" style="min-height: 330px;"></div>
                                        <?php } else { ?>
                                            <div class="rk-empty">No data available</div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                    <div class="row">
                        <?php if ($canFollowup) { ?>
                            <div class="<?= $canMarketing ? 'col-xl-8' : 'col-12' ?>">
                                <div class="card">
                                    <div class="card-header rk-card-head rk-head-amber d-flex align-items-center">
                                        <h4 class="card-title mb-0 flex-grow-1"><i class="ri-calendar-todo-fill me-1" style="color:#f59e0b"></i>Followups Due</h4>
                                        <a href="follow_up.php" class="btn btn-sm btn-soft-primary">View All <i class="ri-arrow-right-line align-middle"></i></a>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table rk-table rk-table-amber table-hover align-middle mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Reminder</th>
                                                        <th>Customer</th>
                                                        <th>Mobile</th>
                                                        <th>Assigned To</th>
                                                        <th>Status</th>
                                                        <th>Remark</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (!empty($dueFollowups)) {
                                                        foreach ($dueFollowups as $row) {
                                                            $reminder = strtotime($row['followup_reminder_date']);
                                                            $isOverdue = date('Y-m-d', $reminder) < date('Y-m-d');
                                                            $isToday = date('Y-m-d', $reminder) == date('Y-m-d');
                                                    ?>
                                                            <tr>
                                                                <td class="text-nowrap">
                                                                    <span class="fw-semibold"><?= date('d-m-Y', $reminder) ?></span>
                                                                    <?php if ($isOverdue) { ?>
                                                                        <span class="badge bg-danger-subtle text-danger ms-1">Overdue</span>
                                                                    <?php } elseif ($isToday) { ?>
                                                                        <span class="badge bg-warning-subtle text-warning ms-1">Today</span>
                                                                    <?php } ?>
                                                                </td>
                                                                <td><div class="d-flex align-items-center gap-2"><span class="rk-avatar <?= dashAvatarClass($row['customer_name']) ?>"><?= dashInitial($row['customer_name']) ?></span><span class="fw-semibold"><?= dashH($row['customer_name']) ?></span></div></td>
                                                                <td class="text-nowrap"><?= dashH($row['mobile']) ?></td>
                                                                <td><?= dashH($row['assigned_to']) ?></td>
                                                                <td><span class="badge bg-info-subtle text-info"><?= dashH($row['status_name']) ?></span></td>
                                                                <td class="text-truncate" style="max-width: 220px;" title="<?= dashH($row['remark'], '') ?>"><?= dashH($row['remark']) ?></td>
                                                            </tr>
                                                        <?php }
                                                    } else { ?>
                                                        <tr>
                                                            <td colspan="6" class="rk-empty">No followups due. Great job!</td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>

                        <?php if ($canMarketing) { ?>
                            <div class="<?= $canFollowup ? 'col-xl-4' : 'col-12' ?>">
                                <div class="card">
                                    <div class="card-header rk-card-head rk-head-emerald">
                                        <h4 class="card-title mb-0"><i class="ri-bar-chart-horizontal-fill me-1" style="color:#10b981"></i>Enquiry Status</h4>
                                    </div>
                                    <div class="card-body">
                                        <?php if (!empty($statusValues)) { ?>
                                            <div id="rk_status_chart" style="min-height: 300px;"></div>
                                        <?php } else { ?>
                                            <div class="rk-empty">No data available</div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>

                    <div class="row">
                        <?php if ($canMarketing) { ?>
                            <div class="<?= !empty($teamPerformance) ? 'col-xl-8' : 'col-12' ?>">
                                <div class="card">
                                    <div class="card-header rk-card-head rk-head-sky d-flex align-items-center">
                                        <h4 class="card-title mb-0 flex-grow-1"><i class="ri-questionnaire-fill me-1" style="color:#06b6d4"></i>Recent Enquiries</h4>
                                        <a href="inquiry.php?type=Inquiry" class="btn btn-sm btn-soft-primary">View All <i class="ri-arrow-right-line align-middle"></i></a>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table rk-table rk-table-sky table-hover align-middle mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Inquiry No</th>
                                                        <th>Date</th>
                                                        <th>Customer</th>
                                                        <th>Mobile</th>
                                                        <th>Source</th>
                                                        <th>Assigned To</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (!empty($recentInquiries)) {
                                                        foreach ($recentInquiries as $row) { ?>
                                                            <tr>
                                                                <td class="text-nowrap">
                                                                    <a href="inquiry.php?mode=view&type=<?= $row['type'] ?>&id=<?= intval($row['id']) ?>" class="fw-semibold"><?= dashH($row['inquiry_number'], '#' . intval($row['id'])) ?></a>
                                                                    <?php if ($row['type'] == 'Lead') { ?>
                                                                        <span class="badge bg-success-subtle text-success ms-1">Lead</span>
                                                                    <?php } ?>
                                                                </td>
                                                                <td class="text-nowrap"><?= date('d-m-Y', strtotime($row['created_at'])) ?></td>
                                                                <td><div class="d-flex align-items-center gap-2"><span class="rk-avatar <?= dashAvatarClass($row['customer_name']) ?>"><?= dashInitial($row['customer_name']) ?></span><span class="fw-semibold"><?= dashH($row['customer_name']) ?></span></div></td>
                                                                <td class="text-nowrap"><?= dashH($row['mobile']) ?></td>
                                                                <td><?= dashH($row['source_name']) ?></td>
                                                                <td><?= dashH($row['assigned_to']) ?></td>
                                                                <td><span class="badge bg-primary-subtle text-primary"><?= dashH($row['status_name']) ?></span></td>
                                                            </tr>
                                                        <?php }
                                                    } else { ?>
                                                        <tr>
                                                            <td colspan="7" class="rk-empty">No enquiries found.</td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>

                        <?php if (!empty($teamPerformance)) { ?>
                            <div class="col-xl-4">
                                <div class="card">
                                    <div class="card-header rk-card-head rk-head-rose">
                                        <h4 class="card-title mb-0"><i class="ri-trophy-fill me-1" style="color:#f43f5e"></i>Team Performance <small class="text-muted fw-semibold">(last 90 days)</small></h4>
                                    </div>
                                    <div class="card-body">
                                        <?php foreach ($teamPerformance as $teamIndex => $row) {
                                            $percent = $teamMax > 0 ? round(($row['total'] / $teamMax) * 100) : 0; ?>
                                            <div class="mb-3">
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span class="fw-semibold"><?= dashH($row['name']) ?></span>
                                                    <span class="text-muted fw-semibold"><?= dashNum($row['total']) ?> enquiries &middot; <span class="text-success"><?= dashNum($row['leads']) ?> leads</span></span>
                                                </div>
                                                <div class="progress rk-progress">
                                                    <div class="progress-bar rk-bg-<?= $teamIndex % 8 ?>" role="progressbar" style="width: <?= $percent ?>%"></div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>

                    <?php if (!empty($salesTypes)) { ?>
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header rk-card-head rk-head-emerald d-flex align-items-center">
                                        <h4 class="card-title mb-0 flex-grow-1"><i class="ri-shopping-cart-2-fill me-1" style="color:#10b981"></i>Recent Quotations &amp; Orders</h4>
                                        <a href="sales_management.php?type=<?= $canOrder ? 'Order' : 'Quotation' ?>" class="btn btn-sm btn-soft-primary">View All <i class="ri-arrow-right-line align-middle"></i></a>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table rk-table rk-table-emerald table-hover align-middle mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Number</th>
                                                        <th>Type</th>
                                                        <th>Date</th>
                                                        <th>Customer</th>
                                                        <th class="text-end">Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (!empty($recentSales)) {
                                                        foreach ($recentSales as $row) {
                                                            $saleDate = !empty($row['sales_management_date']) ? $row['sales_management_date'] : $row['created_at']; ?>
                                                            <tr>
                                                                <td><a href="view_sales_management.php?type=<?= urlencode($row['type']) ?>&mode=view&id=<?= intval($row['id']) ?>" class="fw-semibold"><?= dashH($row['sales_management_no'], '#' . intval($row['id'])) ?></a></td>
                                                                <td><span class="badge <?= $row['type'] == 'Order' ? 'bg-success-subtle text-success' : 'bg-primary-subtle text-primary' ?>"><?= dashH($row['type']) ?></span></td>
                                                                <td class="text-nowrap"><?= date('d-m-Y', strtotime($saleDate)) ?></td>
                                                                <td><div class="d-flex align-items-center gap-2"><span class="rk-avatar <?= dashAvatarClass($row['customer_name']) ?>"><?= dashInitial($row['customer_name']) ?></span><span class="fw-semibold"><?= dashH($row['customer_name']) ?></span></div></td>
                                                                <td class="text-end fw-bold"><?= dashMoney($row['grand_total']) ?></td>
                                                            </tr>
                                                        <?php }
                                                    } else { ?>
                                                        <tr>
                                                            <td colspan="5" class="rk-empty">No quotations or orders yet.</td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                </div>
            </div>

            <?php include("include/footer.php"); ?>
        </div>
    </div>

    <button class="btn btn-dark btn-icon" id="back-to-top">
        <i class="bi bi-caret-up fs-3xl"></i>
    </button>

    <?php include("include/js.php"); ?>

    <script>
        (function() {
            if (typeof ApexCharts === 'undefined') {
                return;
            }

            var styles = getComputedStyle(document.documentElement);
            var cssVar = function(name, fallback) {
                var value = styles.getPropertyValue(name).trim();
                return value || fallback;
            };
            var primary = cssVar('--tb-primary', '#514ff1');
            var palette = ['#6366f1', '#10b981', '#f59e0b', '#f43f5e', '#06b6d4', '#a855f7', '#ec4899', '#14b8a6'];
            var textColor = cssVar('--tb-body-color', '#1b212b');
            var mutedColor = cssVar('--tb-secondary-color', '#6c757d');
            var borderColor = cssVar('--tb-border-color', '#dbdfe0');
            var font = 'Calibri, Carlito, "Segoe UI", Arial, sans-serif';

            var base = {
                chart: {
                    fontFamily: font,
                    foreColor: mutedColor,
                    toolbar: {
                        show: false
                    }
                },
                grid: {
                    borderColor: borderColor,
                    strokeDashArray: 4
                },
                legend: {
                    fontSize: '14px',
                    fontWeight: 600,
                    labels: {
                        colors: textColor
                    }
                },
                dataLabels: {
                    enabled: false
                },
                tooltip: {
                    style: {
                        fontFamily: font
                    }
                }
            };

            var trendEl = document.querySelector('#rk_trend_chart');
            if (trendEl) {
                new ApexCharts(trendEl, Object.assign({}, base, {
                    chart: Object.assign({}, base.chart, {
                        type: 'area',
                        height: 330
                    }),
                    series: [{
                        name: 'Enquiries received',
                        data: <?= json_encode(array_column(array_values($months), 'all')) ?>
                    }, {
                        name: 'Converted to lead',
                        data: <?= json_encode(array_column(array_values($months), 'lead')) ?>
                    }],
                    colors: [palette[0], palette[1]],
                    stroke: {
                        curve: 'smooth',
                        width: 3
                    },
                    fill: {
                        type: 'gradient',
                        gradient: {
                            opacityFrom: .35,
                            opacityTo: .02
                        }
                    },
                    markers: {
                        size: 4,
                        strokeWidth: 0
                    },
                    xaxis: {
                        categories: <?= json_encode(array_column(array_values($months), 'label')) ?>,
                        labels: {
                            style: {
                                fontSize: '13px',
                                fontWeight: 600
                            }
                        }
                    },
                    yaxis: {
                        labels: {
                            style: {
                                fontSize: '13px'
                            },
                            formatter: function(v) {
                                return Math.round(v);
                            }
                        }
                    },
                    legend: Object.assign({}, base.legend, {
                        position: 'top',
                        horizontalAlign: 'right'
                    })
                })).render();
            }

            var sourceEl = document.querySelector('#rk_source_chart');
            if (sourceEl) {
                new ApexCharts(sourceEl, Object.assign({}, base, {
                    chart: Object.assign({}, base.chart, {
                        type: 'donut',
                        height: 330
                    }),
                    series: <?= json_encode($sourceValues) ?>,
                    labels: <?= json_encode($sourceLabels) ?>,
                    colors: palette,
                    stroke: {
                        width: 2,
                        colors: [cssVar('--tb-secondary-bg', '#fff')]
                    },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '68%',
                                labels: {
                                    show: true,
                                    value: {
                                        fontSize: '24px',
                                        fontWeight: 700,
                                        color: textColor
                                    },
                                    total: {
                                        show: true,
                                        label: 'Total',
                                        fontWeight: 700,
                                        color: mutedColor
                                    }
                                }
                            }
                        }
                    },
                    legend: Object.assign({}, base.legend, {
                        position: 'bottom'
                    })
                })).render();
            }

            var statusEl = document.querySelector('#rk_status_chart');
            if (statusEl) {
                new ApexCharts(statusEl, Object.assign({}, base, {
                    chart: Object.assign({}, base.chart, {
                        type: 'bar',
                        height: 300
                    }),
                    series: [{
                        name: 'Enquiries',
                        data: <?= json_encode($statusValues) ?>
                    }],
                    colors: palette,
                    plotOptions: {
                        bar: {
                            horizontal: true,
                            distributed: true,
                            borderRadius: 4,
                            barHeight: '60%'
                        }
                    },
                    dataLabels: {
                        enabled: true,
                        style: {
                            fontSize: '13px',
                            fontWeight: 700
                        }
                    },
                    xaxis: {
                        categories: <?= json_encode($statusLabels) ?>
                    },
                    yaxis: {
                        labels: {
                            style: {
                                fontSize: '13px',
                                fontWeight: 600,
                                colors: textColor
                            }
                        }
                    },
                    legend: {
                        show: false
                    }
                })).render();
            }
        })();
    </script>
</body>

</html>
