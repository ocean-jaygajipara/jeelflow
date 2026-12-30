<?php
include('../root/config.php');
include('apifunctions.php');

$response = array();
$response['statusCode'] = '400';
$response['message'] = 'Something went wrong';
$response['data'] = (object)array();

try {
    $company_id = isset($_REQUEST['company_id']) ? trim($_REQUEST['company_id']) : '';

    $product_id = '';
    if (!empty($_REQUEST['product_id'])) {
        $product_id = trim($_REQUEST['product_id']);
    } elseif (!empty($_REQUEST['redeem_product_id'])) {
        $product_id = trim($_REQUEST['redeem_product_id']);
    }

    $login_user_id = '';
    if (!empty($_REQUEST['login_user_id'])) {
        $login_user_id = trim($_REQUEST['login_user_id']);
    } elseif (!empty($_REQUEST['redeem_user_id'])) {
        $login_user_id = trim($_REQUEST['redeem_user_id']);
    } elseif (!empty($_REQUEST['user_id'])) {
        $login_user_id = trim($_REQUEST['user_id']);
    }

    $review = '';
    if (isset($_REQUEST['review']) && trim($_REQUEST['review']) !== '') {
        $review = trim($_REQUEST['review']);
    } elseif (isset($_REQUEST['feedback']) && trim($_REQUEST['feedback']) !== '') {
        $review = trim($_REQUEST['feedback']);
    }

    if (empty($company_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    if (empty($product_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Product id is required';
        goto gotoExit;
    }

    if ($review === '') {
        $response['statusCode'] = '400';
        $response['message'] = 'Review is required';
        goto gotoExit;
    }

    $company_id_int = (int)$company_id;
    $product_id_int = (int)$product_id;
    $login_user_id_int = !empty($login_user_id) ? (int)$login_user_id : null;

    // Handle optional attachment upload (multipart/form-data from Android)
    $attachmentPath = '';
    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK && !empty($_FILES['attachment']['name'])) {
        $currentYear = date('Y');
        $currentMonth = strtolower(date('F'));
        $relativeDir = "uploads/redeem/feedback/{$currentYear}/{$currentMonth}/";
        $targetDir = dirname(__DIR__) . '/' . $relativeDir;

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $ext = strtolower(pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'pdf', 'doc', 'docx'];
        if (!in_array($ext, $allowedExts, true)) {
            $response['statusCode'] = '400';
            $response['message'] = 'Invalid attachment format. Allowed: jpg, jpeg, png, webp, gif, pdf, doc, docx';
            goto gotoExit;
        }

        $fileName = 'feedback-' . time() . '-' . mt_rand(1000, 9999) . '.' . $ext;
        $targetFile = $targetDir . $fileName;

        if (!move_uploaded_file($_FILES['attachment']['tmp_name'], $targetFile)) {
            $response['statusCode'] = '500';
            $response['message'] = 'Failed to upload attachment';
            goto gotoExit;
        }

        $attachmentPath = $relativeDir . $fileName;
    }

    $escapedReview = mysqli_real_escape_string($ai_conn, $review);
    $escapedAttachment = mysqli_real_escape_string($ai_conn, $attachmentPath);
    $userIdSql = ($login_user_id_int !== null) ? "'" . $login_user_id_int . "'" : "NULL";
    $now = date('Y-m-d H:i:s');

    $insertQuery = "INSERT INTO `redeem_feedback_review` SET
        `company_id` = '" . $company_id_int . "',
        `product_id` = '" . $product_id_int . "',
        `redeem_user_id` = " . $userIdSql . ",
        `review` = '" . $escapedReview . "',
        `attachment` = '" . $escapedAttachment . "',
        `status` = 'Active',
        `is_deleted` = 'No',
        `created_at` = '" . $now . "'";

    $ai_db->aiQuery($insertQuery);
    $insertedId = $ai_db->aiLastInsert();

    $response['statusCode'] = '200';
    $response['message'] = 'Feedback and review submitted successfully.';
    $response['data'] = (object)[
        'id' => (string)$insertedId,
        'company_id' => (string)$company_id_int,
        'product_id' => (string)$product_id_int,
        'redeem_user_id' => ($login_user_id_int !== null) ? (string)$login_user_id_int : null,
        'review' => $review,
        'attachment' => !empty($attachmentPath) ? SITE_URL . $attachmentPath : '',
        'created_at' => $now
    ];
    goto gotoExit;
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
    $response['data'] = (object)array();
}

gotoExit:
if (!isset($response['data'])) {
    $response['data'] = (object)array();
}
setHttpStatusCodeFromResponse($response);
header("Content-Type:application/json");
echo json_encode($response);
exit;
