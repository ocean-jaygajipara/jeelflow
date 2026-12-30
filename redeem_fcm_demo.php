<?php
/**
 * FCM Demo: Get device token (Web) and send test message
 */
$page_nm = "FCM Demo";
include('include/main_header.php');

$pageUrl = SITE_URL . "redeem_fcm_demo";
$apiSendUrl = SITE_URL . "api/redeem_fcm_send_test.php";

// Optional: restrict to admin (use same menu/permission as other redeem pages)
$main_menu_id = MAIN_MENU_JEEL_LOYALITY;
$sub_menu_id = SUB_MENU_REDEEM_APP_USER; // reuse permission
$canView = (!isset($_SESSION['role_id']) || $ai_core->hasPermission($session_company_id ?? 0, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag'));
if (!$canView) {
    $ai_core->aiGoPage("404.php");
    exit;
}
?>
<div class="page-content">
    <?php
    $breadcrumbArray = [
        SITE_URL . 'dashboard' => 'Dashboard',
        $pageUrl => $page_nm,
    ];
    include("include/breadcrumb.php");
    ?>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">FCM Test – Send to Mobile Device</h5>
                </div>
                <div class="card-body">
                    <!-- Section 2: Send test message -->
                    <div class="border rounded p-3">
                        <h6 class="text-success mb-3">Send Test Message (Mobile)</h6>
                        <p class="text-muted small mb-3">Paste a mobile FCM device token from your app and click Send.</p>
                        <div class="row g-2">
                            <div class="col-12">
                                <label class="form-label small">Device token(s) <span class="text-danger">*</span></label>
                                <textarea id="sendToken" class="form-control font-monospace" rows="2" placeholder="Paste mobile device token"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Title</label>
                                <input type="text" id="sendTitle" class="form-control" value="Test Notification" placeholder="Notification title" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small">Message</label>
                                <input type="text" id="sendMessage" class="form-control" value="Hello from FCM Demo" placeholder="Notification body" />
                            </div>
                            <div class="col-12">
                                <button type="button" class="btn btn-success" id="btnSend">Send Test Message</button>
                                <span id="sendStatus" class="ms-2 small"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include('include/main_footer.php'); ?>

<script type="module">
document.addEventListener('DOMContentLoaded', function() {
    const apiSendUrl = <?php echo json_encode($apiSendUrl); ?>;

    // Send test message
    document.getElementById('btnSend').addEventListener('click', async function() {
        const token = document.getElementById('sendToken').value.trim();
        const title = document.getElementById('sendTitle').value.trim() || 'Test Notification';
        const message = document.getElementById('sendMessage').value.trim() || 'Test message';
        const statusEl = document.getElementById('sendStatus');

        if (!token) {
            statusEl.textContent = 'Enter a device token.';
            statusEl.className = 'ms-2 small text-danger';
            return;
        }

        statusEl.textContent = 'Sending...';
        statusEl.className = 'ms-2 small text-muted';

        try {
            const form = new FormData();
            form.append('device_token', token);
            form.append('title', title);
            form.append('message', message);
            const res = await fetch(apiSendUrl, { method: 'POST', body: form });
            const data = await res.json();
            if (data.success) {
                statusEl.textContent = 'Sent successfully.';
                statusEl.className = 'ms-2 small text-success';
            } else {
                // statusEl.innerHTML  = data.message || 'Failed';
                statusEl.textContent = data.message || 'Failed';
                statusEl.className = 'ms-2 small text-danger';
            }
        } catch (e) {
            statusEl.textContent = 'Error: ' + (e.message || e);
            statusEl.className = 'ms-2 small text-danger';
        }
    });
});
</script>
</body>
</html>
