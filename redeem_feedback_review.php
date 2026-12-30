<?php

$page_nm = "Feedback Review";

include('include/main_header.php');

$pageUrl = SITE_URL . "redeem_feedback_review";
$tableName = "redeem_feedback_review";

$main_menu_id = MAIN_MENU_JEEL_LOYALITY;
$sub_menu_id = SUB_MENU_REDEEM_FEEDBACK_REVIEW;
$roleId = isset($_SESSION['role_id']) ? $_SESSION['role_id'] : '';
$isLoggedIn = !empty($_SESSION['login_id']) && (!empty($roleId) || (isset($_SESSION['login_type']) && $_SESSION['login_type'] == 'ADMIN'));
$permissionView = $isLoggedIn && $ai_core->hasPermission($session_company_id, $roleId, $main_menu_id, $sub_menu_id, 'view_flag') == true;
$permissionDelete = $isLoggedIn && $ai_core->hasPermission($session_company_id, $roleId, $main_menu_id, $sub_menu_id, 'delete_flag') == true;

if (!$permissionView) {
    $ai_core->aiGoPage("404.php");
}

function feedbackEsc($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function feedbackInput($key)
{
    return (isset($_GET[$key]) && is_string($_GET[$key])) ? trim($_GET[$key]) : '';
}

function feedbackDate($value)
{
    $date = DateTime::createFromFormat('!Y-m-d', $value);
    return ($date && $date->format('Y-m-d') === $value) ? $value : '';
}

$companyId = (int)$session_company_id;

// Filters
$selectedProductId = (int)feedbackInput('product_id');
$selectedUserId = (int)feedbackInput('redeem_user_id');
$dateFrom = feedbackDate(feedbackInput('date_from'));
$dateTo = feedbackDate(feedbackInput('date_to'));

$filterQuery = http_build_query(array_filter([
    'product_id' => $selectedProductId,
    'redeem_user_id' => $selectedUserId,
    'date_from' => $dateFrom,
    'date_to' => $dateTo,
]));
$filteredUrl = $pageUrl . ($filterQuery !== '' ? '?' . $filterQuery : '');

if (empty($_SESSION['feedback_review_token'])) {
    $_SESSION['feedback_review_token'] = bin2hex(random_bytes(16));
}
$deleteToken = $_SESSION['feedback_review_token'];

// Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $deleteId = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $postedToken = (isset($_POST['token']) && is_string($_POST['token'])) ? $_POST['token'] : '';

    if ($permissionDelete && $deleteId > 0 && hash_equals($deleteToken, $postedToken)) {
        $deleteQuery = "UPDATE $tableName SET is_deleted = '" . IS_DELETED_YES . "' WHERE id = " . $deleteId;
        if ($companyId) {
            $deleteQuery .= " AND company_id = " . $companyId;
        }
        $ai_db->aiQuery($deleteQuery);
        $_SESSION['message'] = "Record Deleted Successfully!";
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = "Unable to delete this feedback.";
        $_SESSION['message_type'] = 'error';
    }
    $ai_core->aiGoPage($filteredUrl);
}

$baseWhere = " WHERE f.is_deleted = '" . IS_DELETED_NO . "'";
if ($companyId) {
    $baseWhere .= " AND f.company_id = " . $companyId;
}

$joins = " FROM $tableName f
    LEFT JOIN redeem_gift_product_master g ON g.id = f.product_id AND g.company_id = f.company_id
    LEFT JOIN redeem_user u ON u.id = f.redeem_user_id AND u.company_id = f.company_id
    LEFT JOIN redeem_roles r ON r.id = u.redeem_role_id AND r.company_id = f.company_id
    LEFT JOIN company c ON c.id = f.company_id";

$productOptions = $ai_db->aiGetQueryObj("SELECT DISTINCT f.product_id, g.product_name" . $joins . $baseWhere . " ORDER BY g.product_name ASC");
$userOptions = $ai_db->aiGetQueryObj("SELECT DISTINCT f.redeem_user_id, u.name, u.mobile_no" . $joins . $baseWhere . " AND f.redeem_user_id > 0 ORDER BY u.name ASC");

$where = $baseWhere;
if ($selectedProductId) {
    $where .= " AND f.product_id = " . $selectedProductId;
}
if ($selectedUserId) {
    $where .= " AND f.redeem_user_id = " . $selectedUserId;
}
if ($dateFrom !== '') {
    $where .= " AND DATE(f.created_at) >= '" . $dateFrom . "'";
}
if ($dateTo !== '') {
    $where .= " AND DATE(f.created_at) <= '" . $dateTo . "'";
}

$result = $ai_db->aiGetQueryObj("SELECT f.*, g.product_name, u.name AS user_name, u.mobile_no, r.name AS role_name, c.company_name" . $joins . $where . " ORDER BY f.created_at DESC, f.id DESC");

$imageExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
$feedbackDetails = [];
?>
<style>
    .feedback-review-cell {
        min-width: 220px;
        max-width: 380px;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .feedback-review-clamp {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .feedback-thumb {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 4px;
    }

    #feedbackDetailReview {
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    #feedbackDetailImage {
        max-width: 100%;
        max-height: 400px;
    }
</style>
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
                <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <h5 class="card-title mb-0"><?php echo $page_nm; ?></h5>
                    <div>
                        <input type="text" id="feedback-search" class="form-control" placeholder="Search..." aria-label="Search feedback">
                    </div>
                </div>
                <div class="card-body border-bottom pb-3">
                    <form method="GET" action="<?php echo $pageUrl; ?>" class="row g-3 align-items-end">
                        <div class="col-md-6 col-xl-3">
                            <label for="product_id" class="form-label fw-bold">Product</label>
                            <select name="product_id" id="product_id" class="form-select select2" data-placeholder="All Products">
                                <option value="">All Products</option>
                                <?php foreach ($productOptions as $option) { ?>
                                    <option value="<?php echo (int)$option->product_id; ?>" <?php echo $selectedProductId == $option->product_id ? 'selected' : ''; ?>>
                                        <?php echo feedbackEsc($option->product_name ?: 'Product #' . $option->product_id); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <label for="redeem_user_id" class="form-label fw-bold">User</label>
                            <select name="redeem_user_id" id="redeem_user_id" class="form-select select2" data-placeholder="All Users">
                                <option value="">All Users</option>
                                <?php foreach ($userOptions as $option) {
                                    $label = ($option->name ?: 'User #' . $option->redeem_user_id) . ($option->mobile_no ? ' (' . $option->mobile_no . ')' : '');
                                ?>
                                    <option value="<?php echo (int)$option->redeem_user_id; ?>" <?php echo $selectedUserId == $option->redeem_user_id ? 'selected' : ''; ?>>
                                        <?php echo feedbackEsc($label); ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-6 col-md-4 col-xl-2">
                            <label for="date_from" class="form-label fw-bold">From Date</label>
                            <input type="date" name="date_from" id="date_from" class="form-control" value="<?php echo feedbackEsc($dateFrom); ?>">
                        </div>
                        <div class="col-6 col-md-4 col-xl-2">
                            <label for="date_to" class="form-label fw-bold">To Date</label>
                            <input type="date" name="date_to" id="date_to" class="form-control" value="<?php echo feedbackEsc($dateTo); ?>">
                        </div>
                        <div class="col-12 col-md-4 col-xl-2 d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
                            <a href="<?php echo $pageUrl; ?>" class="btn btn-secondary">Reset</a>
                        </div>
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="feedback-table" class="table table-bordered nowrap table-striped align-middle" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>Sr No.</th>
                                    <?php if (!$companyId) { ?>
                                        <th>Company Name</th>
                                    <?php } ?>
                                    <th>Date</th>
                                    <th>User</th>
                                    <th>Product</th>
                                    <th>Review</th>
                                    <th>Attachment</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $counter = 1;
                                foreach ($result as $row) {
                                    $id = (int)$row->id;
                                    $date = formatDateTime($row->created_at, 'd-m-Y h:i A');
                                    $productName = $row->product_name ?: 'Product #' . $row->product_id;
                                    $userName = $row->redeem_user_id ? ($row->user_name ?: 'User #' . $row->redeem_user_id) : '--';
                                    $userMeta = implode(' | ', array_filter([$row->role_name, $row->mobile_no]));

                                    $attachmentUrl = '';
                                    $attachmentExt = '';
                                    $attachment = (string)$row->attachment;
                                    if (strpos($attachment, 'uploads/redeem/feedback/') === 0 && strpos($attachment, '..') === false && is_file(__DIR__ . '/' . $attachment)) {
                                        $attachmentUrl = SITE_URL . $attachment;
                                        $attachmentExt = strtolower(pathinfo($attachment, PATHINFO_EXTENSION));
                                    }
                                    $isImage = in_array($attachmentExt, $imageExts, true);

                                    $feedbackDetails[$id] = [
                                        'date' => $date,
                                        'user' => $userName . ($userMeta !== '' ? ' (' . $userMeta . ')' : ''),
                                        'product' => $productName,
                                        'review' => $row->review,
                                        'attachment' => $attachmentUrl,
                                        'isImage' => $isImage,
                                        'attachmentLabel' => 'Open ' . strtoupper($attachmentExt) . ' file',
                                    ];
                                ?>
                                    <tr>
                                        <td><?php echo $counter++; ?></td>
                                        <?php if (!$companyId) { ?>
                                            <td><?php echo feedbackEsc($row->company_name); ?></td>
                                        <?php } ?>
                                        <td data-order="<?php echo feedbackEsc($row->created_at); ?>"><?php echo $date; ?></td>
                                        <td>
                                            <?php echo feedbackEsc($userName); ?>
                                            <?php if ($userMeta !== '') { ?>
                                                <br><small class="text-muted"><?php echo feedbackEsc($userMeta); ?></small>
                                            <?php } ?>
                                        </td>
                                        <td><?php echo feedbackEsc($productName); ?></td>
                                        <td class="feedback-review-cell">
                                            <div class="feedback-review-clamp"><?php echo feedbackEsc($row->review); ?></div>
                                        </td>
                                        <td>
                                            <?php if ($attachmentUrl === '') { ?>
                                                --
                                            <?php } elseif ($isImage) { ?>
                                                <a href="<?php echo feedbackEsc($attachmentUrl); ?>" target="_blank" rel="noopener">
                                                    <img src="<?php echo feedbackEsc($attachmentUrl); ?>" alt="Attachment" class="feedback-thumb">
                                                </a>
                                            <?php } else { ?>
                                                <a href="<?php echo feedbackEsc($attachmentUrl); ?>" target="_blank" rel="noopener">
                                                    <i class="ri-attachment-2"></i> <?php echo strtoupper(feedbackEsc($attachmentExt)); ?>
                                                </a>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button type="button" class="btn btn-sm btn-soft-info feedback-view" data-id="<?php echo $id; ?>" title="View" aria-label="View feedback">
                                                    <i class="ri-eye-fill"></i>
                                                </button>
                                                <?php if ($permissionDelete) { ?>
                                                    <button type="button" class="btn btn-sm btn-soft-danger feedback-delete" data-id="<?php echo $id; ?>" title="Delete" aria-label="Delete feedback">
                                                        <i class="ri-delete-bin-fill"></i>
                                                    </button>
                                                <?php } ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="feedbackModalTitle">Feedback Review</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <div class="text-muted">Date</div>
                        <div class="fw-semibold" id="feedbackDetailDate"></div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted">User</div>
                        <div class="fw-semibold" id="feedbackDetailUser"></div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted">Product</div>
                        <div class="fw-semibold" id="feedbackDetailProduct"></div>
                    </div>
                </div>
                <div class="text-muted mb-1">Review</div>
                <div class="border rounded p-3 mb-3" id="feedbackDetailReview"></div>
                <div id="feedbackDetailAttachment">
                    <div class="text-muted mb-1">Attachment</div>
                    <a id="feedbackDetailLink" href="#" target="_blank" rel="noopener">
                        <img id="feedbackDetailImage" alt="Attachment" class="border rounded">
                        <span id="feedbackDetailFile"></span>
                    </a>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php if ($permissionDelete) { ?>
    <form method="POST" action="<?php echo feedbackEsc($filteredUrl); ?>" id="feedbackDeleteForm" class="d-none">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="token" value="<?php echo feedbackEsc($deleteToken); ?>">
        <input type="hidden" name="id" id="feedbackDeleteId" value="">
    </form>
<?php } ?>

<?php include('include/main_footer.php'); ?>

<script>
    $(document).ready(function() {
        var feedbackDetails = <?php echo json_encode((object)$feedbackDetails, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE); ?>;

        var table = $('#feedback-table').DataTable({
            order: [],
            columnDefs: [{
                orderable: false,
                targets: [-1, -2]
            }],
            language: {
                emptyTable: "No feedback found."
            },
            dom: '<"top"<"clear">>rt<"bottom"<"row"<"col-sm-4"l><"col-sm-4"><"col-sm-4"p>><"clear">><"info-row"i>>'
        });

        $('#feedback-search').on('keyup input', function() {
            table.search(this.value).draw();
        });

        $('#feedback-table').on('click', '.feedback-view', function() {
            var item = feedbackDetails[$(this).data('id')];
            if (!item) return;

            $('#feedbackDetailDate').text(item.date);
            $('#feedbackDetailUser').text(item.user);
            $('#feedbackDetailProduct').text(item.product);
            $('#feedbackDetailReview').text(item.review);

            $('#feedbackDetailAttachment').toggle(!!item.attachment);
            $('#feedbackDetailLink').attr('href', item.attachment || '#');
            var $image = $('#feedbackDetailImage');
            if (item.isImage) {
                $image.attr('src', item.attachment).show();
            } else {
                $image.removeAttr('src').hide();
            }
            $('#feedbackDetailFile').text(item.isImage ? '' : item.attachmentLabel);

            bootstrap.Modal.getOrCreateInstance(document.getElementById('feedbackModal')).show();
        });

        $('#feedback-table').on('click', '.feedback-delete', function() {
            var id = $(this).data('id');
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
                    $('#feedbackDeleteId').val(id);
                    $('#feedbackDeleteForm').submit();
                }
            });
        });
    });
</script>

</body>

</html>
