<?php

$qry_image = "SELECT * FROM company";
// echo $qry_image;../
$row = $ai_db->aiGetQueryObj($qry_image);
// echo SITE_URL . "image/company_master/".$row[0]->company_logo_image;
// exit;
$company_logo_image = SITE_URL . "image/company_master/" . $row[0]->company_logo_image;
if (isset($row) && isset($row[0]) && isset($row[0]->company_logo_image)) {
    $checkFile = SITE_URL . "image/company_master/" . $row[0]->company_logo_image;
    if (file_exists($checkFile)) {
        $company_logo_image = $checkFile;
    }
}
// echo "<pre>"; print_r($row); exit();
?>


<!-- <a href="dashboard.php" class="logo logo-dark">
    <span class="logo-sm">
        <img src="<?php echo $company_logo_image; ?>" alt="" height="29">
    </span>
    <span class="logo-lg">
        <img src="<?php echo $company_logo_image; ?>" alt="" height="29">
    </span>
</a> -->
<a href="dashboard.php" class="logo logo-light">
    <span class="logo-sm">
        <img src="<?php echo $company_logo_image; ?>" alt="" height="40" width="150">
    </span>
    <span class="logo-lg">
        <img src="<?php echo $company_logo_image; ?>" alt="" height="40" width="150">
    </span>
</a>