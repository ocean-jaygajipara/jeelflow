<?php
include('root/config.php');

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $qryPriceList = "SELECT * FROM pricelist where id = '" . $id . "'";
    $rowPriceList = $ai_db->aiGetQueryObj($qryPriceList);
    $price_list_company_id = $rowPriceList[0]->company_id;
}

?>


<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-image="img-1" data-sidebar-size="lg"
    data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light" data-theme-color="0">

<head>

    <meta charset="utf-8">
    <title>Ocean | <?php echo $page_nm; ?></title>
    <meta name="" content="width=device-width, initial-scale=1.0">
    <meta content="  " name="">
    <meta content="" name="">
    <!-- App favicon -->
    <link rel="shortcut icon" href="image/ring.png">

    <!-- Fonts css load -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link id="fontsLink"
        href="https://fonts.googleapis.com/css2?family=Carlito:ital,wght@0,400;0,700;1,400;1,700&amp;display=swap"
        rel="stylesheet">

    <!-- jsvectormap css -->
    <?php include("include/css.php"); ?>
</head>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <!-- ========== App Menu ========== -->
        <div class="app-menu navbar-menu">
            <!-- LOGO -->
            <div class="navbar-brand-box">
                <?php include("include/logo.php"); ?>
                <button type="button" class="btn btn-sm p-0 fs-3xl header-item float-end btn-vertical-sm-hover"
                    id="vertical-hover">
                    <i class="ri-record-circle-line"></i>
                </button>
                <div class="vertical-menu-btn-wrapper header-item vertical-icon">
                    <button type="button"
                        class="btn btn-sm px-0 fs-xl vertical-menu-btn topnav-hamburger shadow hamburger-icon"
                        id="topnav-hamburger-icon">
                        <i class='bx bx-chevrons-right'></i>
                        <i class='bx bx-chevrons-left'></i>
                    </button>
                </div>
            </div>
            <?php include("include/sidebar.php"); ?>

            <div class="sidebar-background"></div>
        </div>
        <!-- Left Sidebar End -->
        <!-- Vertical Overlay-->
        <div class="vertical-overlay"></div>

        <div class="topbar-wrapper shadow">
            <div class="topbar-wrapper shadow">
                <div class="topbar-wrapper shadow">
                    <header id="page-topbar">
                        <div class="layout-width">
                            <div class="navbar-header">
                                <div class="d-flex">
                                    <!-- LOGO -->
                                    <div class="navbar-brand-box horizontal-logo">
                                        <?php include("include/logo.php"); ?>
                                    </div>
                                    <div class="header-item flex-shrink-0 me-3 vertical-btn-wrapper">
                                        <button type="button"
                                            class="btn btn-sm px-0 fs-xl vertical-menu-btn topnav-hamburger border hamburger-icon"
                                            id="topnav-hamburger-icon">
                                            <i class='bx bx-chevrons-right arrow-right'></i>
                                            <i class='bx bx-chevrons-left arrow-left'></i>
                                        </button>
                                    </div>

                                    <h4 class="mb-sm-0 header-item page-title lh-base"><?php echo $page_nm; ?></h4>
                                </div>
                                <?php include("include/header.php"); ?>
                            </div>
                        </div>
                    </header>
                </div>
            </div>
            <?php include("include/menu.php"); ?>
        </div>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                        <li class="breadcrumb-item">
                                            <a class="" href="#MST" data-bs-toggle="collapse" role="button"
                                                aria-expanded="false" aria-controls="MST">
                                                <span>Sales Management</span>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item"><a href="price_list_crud">Price List</a></li>
                                        <li class="breadcrumb-item active">Manage Price List Products</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Manage Price List Products</h4>
                                </div>
                                <div class="card-body">
                                    <form id="price_list_products_form" class="row g-3 needs-validation" novalidate method="POST" enctype="multipart/form-data">
                                        <input type="hidden" id="price_list_id" name="price_list_id" value="<?=$_REQUEST['id']?>">
                                        <input type="hidden" id="is_view_product" name="is_view_product" value="0">
                                        <input type="hidden" id="company_id" name="company_id" value="<?php echo $price_list_company_id; ?>">
                                        <div class="col-md-4">
                                            <label class="label">Select Category</label>
                                            <?php
                                                $sqlCategory = "SELECT * FROM product_category where is_deleted = 'No' AND status = 'Active' ORDER BY id ASC";
                                                $rowCategory = $ai_db->aiGetQueryObj($sqlCategory);
                                            ?>
                                            <select class="form-select" id="category_id" name="category_id" required >
                                                <option value="">Select Category</option>
                                                <?php foreach ($rowCategory as $category) { ?>
                                                    <option value="<?= $category->id; ?>"><?= $category->category_name; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="label">Select Subcategory</label>
                                            <select class="form-select" id="subcategory_id" name="subcategory_id" required >
                                            </select>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="label">Enter Discount (in %)</label>
                                            <input type="number" class="form-control" id="input_discount_percentage" name="input_discount_percentage" required >
                                        </div>

                                        <div class="col-md-12">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <button type="button" class="btn btn-primary" id="apply">Apply</button>
                                                    <button type="button" class="btn btn-primary" id="view_products">View Products</button>
                                                </div>
                                                <div>
                                                    <button type="button" class="btn btn-success final_save_btn" id="save_up_btn" style="display: none;">Save</button>   
                                                </div>
                                            </div>
                                        </div>  
                                
                                        <table id="product_list" class="table" style="display: none;">
                                            <thead>
                                                <tr>
                                                    <th>Sr. No.</th>
                                                    <th>Category > Subcategory</th>
                                                    <th>Product Name</th>
                                                    <th>Price</th>
                                                    <th>Discounted Selling Price</th>
                                                    <th>Discounted Value</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="product_list_body">

                                            </tbody>
                                        </table>

                                        <div class="col-md-12">
                                            <button type="button" class="btn btn-success final_save_btn" id="save_up_btn" style="display: none;">Save</button> 
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div><!--end col-->
                    </div><!--end row-->
                </div>
            </div>
            <?php include("include/footer.php"); ?>
        </div>
    </div>
    <?php include("include/js.php"); ?>

    <script>

        function save() {
            var isViewProduct = $('#is_view_product').val();
            if(isViewProduct == 0) {
                toastr.error('Please get products first');
                return;
            }

            
            $('#save').prop('disabled', true);
            $('#save').text('Processing...');
            
            $.ajax({
                url: 'ajax/price_list_products.php',
                type: 'POST',
                data: $('#price_list_products_form').serialize(),
                success: function(response) {
                    $('#save').prop('disabled', false);
                    $('#save').text('Save');
                    toastr.success('Price list saved successfully');
                }
            });
            
        }

        $('#view_products').click(function() {
            var category_id = $('#category_id').val();
            var subcategory_id = $('#subcategory_id').val();
            var price_list_id = $('#price_list_id').val();
            var isValid = true;

            if (category_id === '') {
                toastr.error('Please select category');
                isValid = false;
            }

            if (subcategory_id === '' || subcategory_id === null) {
                toastr.error('Please select subcategory');
                isValid = false;
            }

            if(isValid === true) {
                $('#product_list').show();
                $('#product_list_body').html('');
                $(".final_save_btn").show();
                $(this).prop('disabled', true);
                $(this).text('Processing...');

               
                $.ajax({
                    url: 'ajax/price_list_ajax.php',
                    type: 'POST',
                    data: {action: 'get_products', category_id: category_id, subcategory_id: subcategory_id, price_list_id: price_list_id},
                    dataType: 'json',
                    success: function(response) {
                        $('#is_view_product').val(1);
                        $('#view_products').prop('disabled', false);
                        $('#view_products').text('View Products');
                        var category_name = $('#category_id option:selected').text();
                        var subcategory_name = $('#subcategory_id option:selected').text();

                        $.each(response.data, function(index, value) {
                            $('#product_list_body').append(`
                                    
                                <tr>
                                    <td>
                                    ${++index}
                                    <input type="hidden" name="product_id[]" value="${value.id}">
                                    <input type="hidden" name="product_pricing_id[]" value="${value.product_pricing_id}">
                                    </td>
                                    <td>${category_name} > ${subcategory_name}</td>
                                    <td><span class="fw-bold">Name: </span>${value.product_name}<br/><span class="fw-bold"> Code: </span>${value.product_code}</td>
                                    <td>
                                        ${value.price}
                                        <input type="hidden" name="price[]" value="${value.price}">
                                    </td>
                                    <td><input type="text" class="form-control" name="discounted_selling_price[]" id="discount_price" value="`+(value.discounted_selling_price ? value.discounted_selling_price : '')+`"></td>
                                    <td>
                                        <span class="discount_info"><span class="fw-bold">Discount Amount: </span>`+(value.discounted_amount ? value.discounted_amount : '')+`<br/><span class="fw-bold"> Discount Percentage: </span>`+(value.discount_percentage_value ? value.discount_percentage_value + `%` : '')+`</span>
                                        <input type="hidden" class="form-control" name="discounted_amount[]" id="discount_value" value="`+(value.discounted_amount ? value.discounted_amount : '')+`">
                                        <input type="hidden" name="discount_percentage_value[]" id="discount_value_percentage" value="`+(value.discount_percentage_value ? value.discount_percentage_value : '')+`">
                                    </td>
                                    <td><a href="javascript:void(0)" class="btn btn-primary btn-sm net_discount_btn" >Net Discount</a></td>
                                </tr>
                            `);
                        });
                    }
                });    
            }
        });
        
        $('#category_id').change(function() {
            var category_id = $(this).val();
           
            $('#product_list').hide();
            $('#product_list_body').html('');
            $(".final_save_btn").hide();

            $.ajax({
                url: 'ajax/price_list_ajax.php',
                type: 'POST',
                data: {action: 'get_subcategory', category_id: category_id},
                success: function(response) {
                    $('#subcategory_id').html(response);
                }
            });
        });

       

        $(document).ready(function() {

            $('#product_list').hide();
            $('#product_list_body').html('');
            $(".final_save_btn").hide();

            $(document).on('click', '#apply', function() {
                
                var input_discount_percentage = $('#input_discount_percentage').val();
                if (input_discount_percentage === '') {
                    toastr.error("Please select a discount percentage", "Validation Error");
                    return;
                }
                var discount = parseFloat(input_discount_percentage);

                if (isNaN(discount) || discount < 0 || discount > 100) {
                    toastr.error("Please enter a valid discount percentage between 0 and 100", "Validation Error");
                    return;
                }

                if($('#is_view_product').val() == 0) {
                    toastr.error("Please get products first", "Validation Error");
                    return;
                }
                
                $('#product_list_body tr').each(function() {
                    var price = parseFloat($(this).find('td:nth-child(4)').text());
                    var discountedSellingPrice = price - (price * (discount / 100));
                    var discountedValue = price * (discount / 100);
                    $(this).find('input[name="discounted_selling_price[]"]').val(discountedSellingPrice.toFixed(2));
                    $(this).find('input[name="discounted_amount[]"]').val(discountedValue.toFixed(2));
                    $(this).find('input[name="discount_percentage_value[]"]').val(discount.toFixed(2));
                });
            });

            $(document).on('click', '.net_discount_btn', function() {
                var discountedSellingPrice = parseFloat($(this).closest('tr').find('input[name="discounted_selling_price[]"]').val());
                var discountedValue = parseFloat($(this).closest('tr').find('input[name="discounted_amount[]"]').val());
                var price = parseFloat($(this).closest('tr').find('input[name="price[]"]').val());
                var netDiscount = price - discountedSellingPrice;
                var discountedValuePercentage = (netDiscount / price) * 100;

                if(discountedSellingPrice > price) {
                    toastr.error("Discounted selling price cannot be greater than price", "Validation Error");
                    return;
                }

                $(this).closest('tr').find('input[name="discounted_amount[]"]').val(netDiscount.toFixed(2));
                $(this).closest('tr').find('input[name="discounted_selling_price[]"]').val(discountedSellingPrice.toFixed(2));
                $(this).closest('tr').find('input[name="discount_percentage_value[]"]').val(discountedValuePercentage.toFixed(2));

                $(this).closest('tr').find('.discount_info').html(`<span class="fw-bold">Discount Amount: </span>`+(netDiscount.toFixed(2) ? netDiscount.toFixed(2) : '')+`<br/><span class="fw-bold"> Discount Percentage: </span>`+(discountedValuePercentage.toFixed(2) ? discountedValuePercentage.toFixed(2) + `%` : ''));
            });

            $(document).on('click', '.final_save_btn', function() {
                save();
            });
        });
    </script>
</body>
</html>