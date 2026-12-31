<?php
include('../root/config.php');
include('apifunctions.php');

$response = array();
$response['statusCode'] = '400';
$response['message'] = 'Something went wrong';
$response['data'] = (object)array();

try {
    $company_id = isset($_REQUEST['company_id']) ? trim($_REQUEST['company_id']) : '';

    $review_id = '';
    if (!empty($_REQUEST['review_id'])) {
        $review_id = trim($_REQUEST['review_id']);
    } elseif (!empty($_REQUEST['id'])) {
        $review_id = trim($_REQUEST['id']);
    }

    $login_user_id = '';
    if (!empty($_REQUEST['login_user_id'])) {
        $login_user_id = trim($_REQUEST['login_user_id']);
    } elseif (!empty($_REQUEST['redeem_user_id'])) {
        $login_user_id = trim($_REQUEST['redeem_user_id']);
    } elseif (!empty($_REQUEST['user_id'])) {
        $login_user_id = trim($_REQUEST['user_id']);
    }

    if (empty($company_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    if (empty($review_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Review id is required';
        goto gotoExit;
    }

    $company_id_int = (int)$company_id;
    $review_id_int = (int)$review_id;
    $login_user_id_int = !empty($login_user_id) ? (int)$login_user_id : null;

    $where = "f.id = '" . $review_id_int . "' AND f.company_id = '" . $company_id_int . "' AND f.is_deleted = 'No'";
    if ($login_user_id_int !== null) {
        $where .= " AND f.redeem_user_id = '" . $login_user_id_int . "'";
    }

    $rows = $ai_db->aiGetQueryObj("SELECT f.*, g.product_name, g.product_image, u.name AS user_name
        FROM `redeem_feedback_review` f
        LEFT JOIN `redeem_gift_product_master` g ON g.id = f.product_id AND g.company_id = f.company_id
        LEFT JOIN `redeem_user` u ON u.id = f.redeem_user_id AND u.company_id = f.company_id
        WHERE " . $where . " LIMIT 1");

    if (empty($rows[0]->id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Review not found';
        goto gotoExit;
    }

    $row = $rows[0];
    $attachment = (string)$row->attachment;
    $attachmentUrl = '';
    if ($attachment !== '' && strpos($attachment, 'uploads/redeem/feedback/') === 0 && strpos($attachment, '..') === false) {
        $attachmentUrl = SITE_URL . $attachment;
    }

    $productImage = '';
    if (!empty($row->product_image)) {
        $productImage = SITE_URL . $row->product_image;
    }

    $response['statusCode'] = '200';
    $response['message'] = 'Review detail.';
    $response['data'] = (object)[
        'id' => (string)$row->id,
        'review_id' => (string)$row->id,
        'company_id' => (string)$row->company_id,
        'product_id' => (string)$row->product_id,
        'redeem_user_id' => !empty($row->redeem_user_id) ? (string)$row->redeem_user_id : null,
        'login_user_id' => !empty($row->redeem_user_id) ? (string)$row->redeem_user_id : null,
        'user_name' => $row->user_name ?: '',
        'product_name' => $row->product_name ?: '',
        'product_image' => $productImage,
        'review' => $row->review,
        'attachment' => $attachmentUrl,
        'status' => $row->status,
        'created_at' => $row->created_at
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
