<?php
if (isset($breadcrumbArray) && is_array($breadcrumbArray)) {
?>
    <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <?php
                            foreach ($breadcrumbArray as $urlLink => $value) {
                            ?>

                                <li class="breadcrumb-item <?php echo (isset($urlLink) && $urlLink != '') ? 'active' : '' ?>"><a href="<?php echo (isset($urlLink) && $urlLink != '') ? $urlLink : '#'; ?>"><?php echo $value ?></a></li>
                            <?php
                            }
                            ?>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
}
?>