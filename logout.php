<?php

include 'root/config.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_SESSION['aid'])) {
    unset($_SESSION['aid']);
    unset($_SESSION['company_name']);
    unset($_SESSION['login_type']);
    unset($_SESSION['email']);
    unset($_SESSION['login_id']);
    unset($_SESSION['username']);
    unset($_SESSION['role_id']);
    unset($_SESSION['email']);
    unset($_SESSION['company_id']);
    $ai_core->aiGoPage('.');
} elseif (isset($_SESSION['c_id'])) {
    unset($_SESSION['c_id']);
    unset($_SESSION['company_name']);
    unset($_SESSION['login_type']);
    unset($_SESSION['image']);
    unset($_SESSION['email']);
    $ai_core->aiGoPage('.');
} elseif (isset($_SESSION['e_id'])) {
    $query = "UPDATE tbl_hr_team_person SET is_login='No' WHERE id=" . $_SESSION['e_id'];
    $ai_db->aiQuery($query);
    unset($_SESSION['e_id']);
    unset($_SESSION['e_name']);
    unset($_SESSION['login_type']);
    unset($_SESSION['e_email']);
    unset($_SESSION['company_id']);
    unset($_SESSION['role_id']);
    $ai_core->aiGoPage('.');
} elseif (isset($_SESSION['cus_id'])) {
    unset($_SESSION['cus_id']);
    unset($_SESSION['company_name']);
    unset($_SESSION['login_type']);
    unset($_SESSION['image']);
    unset($_SESSION['email']);
    $ai_core->aiGoPage('.');
} else {
    session_destroy();
    $ai_core->aiGoPage('.');
}