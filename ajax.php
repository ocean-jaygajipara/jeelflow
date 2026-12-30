<?php

include 'root/config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_POST['action'])) {
    echo '';
    exit;
}

if ($_POST['action'] == 'login') {
    $loginUname = addslashes($_POST['loginUname']);
    $loginPassword = md5($_POST['loginPassword']);

    $qry = "SELECT * FROM admin WHERE username='$loginUname' AND password='$loginPassword'";
    $row = $ai_db->aiGetQuery($qry);
    
    if (count($row)) {
        $user = (isset($row[0])) ? $row[0] : null;
        if (isset($user) && isset($user['is_active']) && $user['is_active'] == '1') {
            $_SESSION['aid'] = $user['id'];
            $_SESSION['login_id'] = $user['id'];
            $_SESSION['login_type'] = "ADMIN";
            $_SESSION['email'] = $user['email'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['login_name'] = $user['username'];
            $_SESSION['mobile_no'] = '';
            $_SESSION['role_id'] = '';
            $_SESSION['company_id'] = null;
            $_SESSION['company_name'] = '';
            $_SESSION['IS_MASTER_ADMIN'] = 'Yes';
            echo "success";
            exit;
        } else {
            echo "not active";
        }
    } else {
        $qry = "SELECT * FROM team_person WHERE username='$loginUname' AND password='$loginPassword' AND status = 'Active' AND is_deleted = 'No' LIMIT 1";
        $row = $ai_db->aiGetQueryObj($qry);
        if (count($row)) {
            $_SESSION['aid'] = $row[0]->id;
            $_SESSION['login_id'] = $row[0]->id;
            $_SESSION['hr_id'] = $row[0]->id;
            $_SESSION['login_type'] = "TEAM";
            $_SESSION['email'] = $row[0]->email;
            $_SESSION['username'] = $row[0]->username;
            $_SESSION['login_name'] = $row[0]->team_person_type_name;
            $_SESSION['role_id'] = $row[0]->role_id;
            $_SESSION['company_id'] = $row[0]->company_id;
            $_SESSION['mobile_no'] = $row[0]->mobile_no;
            $_SESSION['parent_type'] = $row[0]->parent_type;
            $_SESSION['IS_MASTER_ADMIN'] = 'No';

            // Employee company is fixed at login; forms should use this session value.
            $companyName = '';
            if (!empty($row[0]->company_id)) {
                $companyRow = $ai_db->aiGetQueryObj("SELECT company_name FROM company WHERE id = '" . intval($row[0]->company_id) . "' LIMIT 1");
                if (!empty($companyRow[0]->company_name)) {
                    $companyName = $companyRow[0]->company_name;
                }
            }
            $_SESSION['company_name'] = $companyName;

            echo "success";
            exit;
        } else {
            echo "invalid credentials";
        }
    }

    if ($_POST['action'] == 'check-password') {
        $OldPassword = md5($_POST['old_pass']);
        $qry = "SELECT * FROM " . DB_PREFIX . "admin WHERE password='$OldPassword' AND id=" . $_SESSION['aid'];
        $result = $ai_db->aiGetQueryObj($qry);
        echo empty($result) ? 'fail' : 'success';
    }
}