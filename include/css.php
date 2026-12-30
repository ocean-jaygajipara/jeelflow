<!-- App favicon -->
<link rel="shortcut icon" href="<?php echo SITE_URL; ?>image/ring.png">


<!--Swiper slider css-->
<link href="assets/libs/swiper/swiper-bundle.min.css" rel="stylesheet" type="text/css" />

<!-- Layout config Js -->
<script src="assets/js/layout.js"></script>
<!-- Bootstrap Css -->
<link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
<!-- Icons Css -->
<link href="assets/css/icons.min.css" rel="stylesheet" type="text/css">
<!-- App Css-->
<link href="assets/css/app.min.css" rel="stylesheet" type="text/css">
<!-- custom Css-->
<link href="assets/css/custom.min.css" rel="stylesheet" type="text/css">

<!-- Fonts css load -->
<link rel="preconnect" href="https://fonts.googleapis.com/">
<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Carlito:ital,wght@0,400;0,700;1,400;1,700&amp;display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
<!--datatable responsive css-->
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.bootstrap.min.css">

<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">

<link href="assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css">

<link rel="stylesheet" type="text/css" href="assets/libs/multi.js/multi.min.css">

<link rel="stylesheet" href="assets/libs/@tarekraafat/autocomplete.js/css/autoComplete.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">


<!-- Select2 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" />

<!-- <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" /> -->
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.min.css" />


<style>
    .app-menu.navbar-menu .navbar-brand-box {
        text-align: center !important;
    }

    /* Ensure select box matches input field design */
    .select2-container .select2-selection--single {
        display: block;
        width: 100%;
        padding: .475rem .9rem;
        font-size: var(--tb-font-base);
        font-weight: var(--tb-font-weight-normal);
        line-height: 1.5;
        color: var(--tb-body-color);
        background-color: var(--tb-secondary-bg);
        border: var(--tb-border-width) solid var(--tb-border-color-translucent);
        border-radius: var(--tb-border-radius);
        height: calc(2.25rem + 2px);
        /* Match input field height */
    }

    .select2-selection__rendered {
        line-height: 1.5 !important;
        /* Align text properly */
        padding-left: 0 !important;
    }

    .select2-selection__arrow {
        height: 100%;
        /* Align dropdown arrow */
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        position: absolute;
        top: 5px;
        right: 5px;
        width: 20px;
    }

</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css">

<!-- RK theme overrides (keep last) -->
<link href="assets/css/rk-theme.css?v=<?php echo @filemtime(__DIR__ . '/../assets/css/rk-theme.css'); ?>" rel="stylesheet" type="text/css">

<meta name="site_url" content="<?php echo SITE_URL; ?>">