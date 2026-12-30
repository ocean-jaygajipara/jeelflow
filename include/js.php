<!-- JAVASCRIPT -->
<script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/libs/simplebar/simplebar.min.js"></script>
<!-- <script src="assets/js/plugins.js"></script> -->

<script src="assets/libs/list.js/list.min.js"></script>

<!--Swiper slider js-->
<script src="assets/libs/swiper/swiper-bundle.min.js"></script>

<!-- apexcharts -->
<script src="assets/libs/apexcharts/apexcharts.min.js"></script>

<!--dashboard doctor init js-->
<script src="assets/js/pages/dashboard-doctor.init.js"></script>

<script src="assets/js/pages/form-advanced.init.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- App js -->
<script src="assets/js/app.js"></script>

<script src="assets/js/pages/password-addon.init.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="assets/js/pages/form-validation.init.js"></script>

<script src="assets/libs/simplebar/simplebar.min.js"></script>
<script src="assets/libs/sweetalert2/sweetalert2.min.js"></script>

<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>

<!-- <script src="assets/js/pages/datatables.init.js"></script> -->
<script src="assets/js/pages/form-wizard.init.js"></script>

<script src="assets/libs/@ckeditor/ckeditor5-build-classic/build/ckeditor.js"></script>

<script src="assets/js/pages/form-editor.init.js"></script>

<script src="assets/js/jquery.steps.min.js"></script>
<script src="assets/js/jquery.validate.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


<!-- Select2 -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<!-- Date inputs: always display DD-MM-YYYY, submit YYYY-MM-DD -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
<script type="text/javascript">
    (function($) {
        if (typeof flatpickr === 'undefined' || typeof $ === 'undefined') {
            return;
        }

        var DATE_FMT = 'Y-m-d';
        var DATETIME_FMT = 'Y-m-d\\TH:i';
        var SELECTOR = 'input[type="date"], input[type="datetime-local"]';

        function parseLoose(value, withTime) {
            if (!value) {
                return null;
            }
            value = String(value).trim().replace(' ', 'T');
            if (withTime && value.length >= 16) {
                return flatpickr.parseDate(value.substring(0, 16), DATETIME_FMT) || null;
            }
            return flatpickr.parseDate(value.substring(0, 10), DATE_FMT) || null;
        }

        function syncState(input) {
            var fp = input._flatpickr;
            if (!fp || !fp.altInput) {
                return;
            }
            var withTime = fp.config.enableTime;
            fp.altInput.disabled = input.disabled;
            fp.altInput.required = input.hasAttribute('required');
            fp.set('clickOpens', !input.disabled && !input.hasAttribute('readonly'));
            fp.set('minDate', parseLoose(input.getAttribute('min'), withTime));
            fp.set('maxDate', parseLoose(input.getAttribute('max'), withTime));
        }

        function enhance(input) {
            if (input._flatpickr || input.getAttribute('data-native-date') === 'true') {
                return;
            }
            var withTime = input.type === 'datetime-local';
            var placeholder = input.getAttribute('placeholder');

            var fp = flatpickr(input, {
                dateFormat: withTime ? DATETIME_FMT : DATE_FMT,
                altInput: true,
                altFormat: withTime ? 'd-m-Y G:i K' : 'd-m-Y',
                enableTime: withTime,
                allowInput: false,
                disableMobile: true,
                defaultDate: parseLoose(input.value, withTime),
                parseDate: function(str) {
                    return parseLoose(str, withTime);
                }
            });

            if (fp.altInput) {
                fp.altInput.placeholder = placeholder || (withTime ? 'DD-MM-YYYY HH:MM' : 'DD-MM-YYYY');
            }
            syncState(input);

            new MutationObserver(function() {
                syncState(input);
            }).observe(input, {
                attributes: true,
                attributeFilter: ['disabled', 'readonly', 'min', 'max', 'required']
            });
        }

        function enhanceAll(root) {
            $(root).find(SELECTOR).addBack(SELECTOR).each(function() {
                enhance(this);
            });
        }

        var originalHook = $.valHooks.hidden;
        $.valHooks.hidden = {
            get: function(elem) {
                return originalHook && originalHook.get ? originalHook.get(elem) : undefined;
            },
            set: function(elem, value) {
                if (elem._flatpickr) {
                    var date = parseLoose(value, elem._flatpickr.config.enableTime);
                    if (date || !value) {
                        elem._flatpickr.setDate(date, false);
                        return true;
                    }
                }
                return originalHook && originalHook.set ? originalHook.set(elem, value) : undefined;
            }
        };

        $(function() {
            enhanceAll(document.body);
            new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    mutation.addedNodes.forEach(function(node) {
                        if (node.nodeType === 1) {
                            enhanceAll(node);
                        }
                    });
                });
            }).observe(document.body, {
                childList: true,
                subtree: true
            });
        });
    })(window.jQuery);
</script>
<script type="text/javascript">
    window.site_url = $('meta[name="site_url"]').attr('content');

    // $('.select2').select2({
    //     width: '100%', // Ensures consistency with text input
    //     allowClear: true,
    //     dropdownAutoWidth: true
    // }).on('select2:open', function() {
    //     setTimeout(() => {
    //         $('.select2-search__field').focus(); // Auto-focus on search box
    //     }, 50);
    // });
</script>

<script>
    $(document).ready(function() {
        // Initialize all select2 dropdowns
        $('.select2').select2({
            dropdownAutoWidth: true,
            allowClear: true,
            width: '100%'
        });

        // Auto-focus search box when dropdown opens
        $('.select2').on('select2:open', function() {
            let selectId = $(this).attr('id');
            setTimeout(() => {
                let searchField = document.querySelector(`.select2-container--open input.select2-search__field`);
                if (searchField) {
                    searchField.focus();
                }
            }, 100); // Delay ensures dropdown is fully rendered
        });
    });
</script>

<script type="text/javascript">
    $(document).ready(function() {
        $('#select_all').on('click', function() {
            if (this.checked) {
                $('.checkbox').each(function() {
                    this.checked = true;
                });
            } else {
                $('.checkbox').each(function() {
                    this.checked = false;
                });
            }
        });

        $('.checkbox').on('click', function() {
            if ($('.checkbox:checked').length == $('.checkbox').length) {
                $('#select_all').prop('checked', true);
            } else {
                $('#select_all').prop('checked', false);
            }
        });
    });
</script>

<script>
    document.querySelectorAll("#sa-warning").forEach(function(button) {
        button.addEventListener("click", function(e) {
            e.preventDefault();

            const deleteUrl = this.getAttribute("data-url");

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
                    window.location.href = deleteUrl;
                }
            });
        });
    });
</script>
<?php
if ($_GET['msg'] == '6') {
?>
    <script type="text/javascript">
        Swal.fire({
            title: 'Customer Role Already Exist!',
            // text: 'Record Deleted Successfully!',
            icon: 'success',
            showCancelButton: false,
            customClass: {
                confirmButton: 'btn btn-success w-xs me-2 mt-2',
            },
            buttonsStyling: false,
            showCloseButton: false
        }).then((result) => {});
    </script>
<?php }
if ($_GET['msg'] == '1') {
?>
    <script type="text/javascript">
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "3500", // time before it disappears (3 seconds)
        };

        toastr.success("Record Added Successfully!", "Good job!");

        // Redirect after the toast disappears (adjust timing as needed)
        setTimeout(function() {
            window.location.href = "<?php echo $pageUrl; ?>";
        }, 3500); // same time as timeOut
    </script>
<?php
}
if ($_GET['msg'] == '2') {
?>
    <script type="text/javascript">
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "3500", // 3 seconds before it disappears
        };

        toastr.success("Record Updated Successfully!", "Updated!");

        // Redirect after toast disappears (timing matches timeOut)
        setTimeout(function() {
            window.location.href = "<?php echo $pageUrl; ?>";
        }, 3500);
    </script>
<?php
}
if ($_GET['msg'] == '3') {
?>
    <script type="text/javascript">
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "3000", // 3 seconds before it disappears
        };

        toastr.success("Record Deleted Successfully!", "Deleted!");

        // Redirect after toast disappears (same delay as timeOut)
        setTimeout(function() {
            window.location.href = "<?php echo $pageUrl; ?>";
        }, 3000);
    </script>
<?php
}

if ($_GET['msg'] == '4') {
?>
    <script type="text/javascript">
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "3000", // 3 seconds before it disappears
        };

        toastr.success("Approval Status Updated Successfully!", "Updated!");

        // Redirect after toast disappears (same delay as timeOut)
        setTimeout(function() {
            window.location.href = "<?php echo $pageUrl; ?>";
        }, 3000);
    </script>
<?php
}


if ($_GET['msg'] == '5') {
?>
    <script type="text/javascript">
        Swal.fire({
            title: 'Customer Type Already Exist!',
            // text: 'Record Deleted Successfully!',
            icon: 'success',
            showCancelButton: false,
            customClass: {
                confirmButton: 'btn btn-success w-xs me-2 mt-2',
            },
            buttonsStyling: false,
            showCloseButton: false
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "<?php echo $redirectUrl; ?>";
            }
        });
    </script>
<?php
}


if ($_GET['msg'] == '6') {
?>
    <script type="text/javascript">
        Swal.fire({
            title: 'Data Already Exist!',
            // text: 'Record Deleted Successfully!',
            icon: 'success',
            showCancelButton: false,
            customClass: {
                confirmButton: 'btn btn-success w-xs me-2 mt-2',
            },
            buttonsStyling: false,
            showCloseButton: false
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "<?php echo $pageUrl; ?>";
            }
        });
    </script>
<?php
}


if ($_GET['msg'] == '7') {
?>
    <script type="text/javascript">
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "3000", // 3 seconds before it disappears
        };

        toastr.success("Record deleted and remaining amounts updated successfully!", "Deleted!");

        // Redirect after toast disappears (same delay as timeOut)
        setTimeout(function() {
            window.location.href = "<?php echo $pageUrl; ?>";
        }, 3000);
    </script>
<?php
}

?>

<!-- button hide and show -->
<script>
    $(document).ready(function() {
        $('#select_all').click(function() {
            var checkbox = $('.checkbox:checked');
            if (checkbox.length > 0) {
                $('#delete_all').removeClass('d-none');
            } else {
                $('#delete_all').addClass('d-none');
            }
        });
        $('.checkbox').click(function() {
            var checkbox = $('.checkbox:checked');
            if (checkbox.length > 0) {
                $('#delete_all').removeClass('d-none');
            } else {
                $('#delete_all').addClass('d-none');
            }
        });
    });
</script>

<?php
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $message_type = $_SESSION['message_type'] ?? null;

    if ($message_type == 'success') {
        echo "<script type='text/javascript'>
            $(document).ready(function() {
                toastr.options = {
                    'closeButton': true,
                    'progressBar': true,
                    'positionClass': 'toast-top-right'
                };
                toastr.success('$message', 'Success');
            });
        </script>";
    } else {
        echo "<script type='text/javascript'>
            $(document).ready(function() {
                toastr.options = {
                    'closeButton': true,
                    'progressBar': true,
                    'positionClass': 'toast-top-right'
                };
                toastr.error('$message', 'Error');
            });
        </script>";
    }

    // Unset the message after displaying it
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}
?>