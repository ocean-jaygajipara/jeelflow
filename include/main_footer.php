    <?php
    /*
        echo '<div class="row mb-5"><div class="mb-5">';
        echo "main_footer L-1 <br>";
        print_r($_SESSION);
        echo '</div> </div>';
        */
    ?>
    <!-- main-content -->
    <!-- End Page-content -->
    <?php include("include/footer.php"); ?>
    </div>
    <!-- end main content-->
    </div>
    <!-- JAVASCRIPT -->
    <?php include("include/js.php"); ?>

    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
    <script>
        $(document).ready(function() {
            var table = $('#my-data-table').DataTable({
                language: {
                    emptyTable: "<strong>Use filter to show data of State.</strong>"
                },
                dom: '<"top"<"clear">>rt<"bottom"<"row"<"col-sm-4"l><"col-sm-4"><"col-sm-4"p>><"clear">><"info-row"i>>'
            });

            // Custom search box bind
            $('#search-box').on('keyup', function() {
                table.search(this.value).draw();
            });
        });
    </script>

    <script>
        function previewImage(event, previewId) {
            const input = event.target;
            const preview = document.getElementById(previewId);
            const file = input.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                preview.src = '#';
                preview.style.display = 'none';
            }
        }
    </script>

    <?php if (isset($duplicateError) && !empty($duplicateError)) { ?>
        <script type="text/javascript">
            $(document).ready(function() {
                toastr.options = {
                    "closeButton": true,
                    "progressBar": true,
                    "positionClass": "toast-top-right"
                };
                toastr.error('<?php echo $duplicateError; ?>', 'Error');
            });
        </script>
    <?php } ?>

    <?php if (isset($mode) && in_array($mode, ['add', 'edit'])) { ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const form = document.getElementById('validationForm');

                const countrySelect = document.getElementById('country_id');
                const stateInput = document.getElementById('state_name');

                form.addEventListener('submit', function(e) {
                    let isValid = true;



                    // Validate Country (skip if disabled)
                    if (!countrySelect.disabled && countrySelect.value.trim() === '') {
                        e.preventDefault();
                        toastr.error('Please select the Country Name', 'Validation');
                        countrySelect.focus();
                        isValid = false;
                        return;
                    }

                    // Validate State (skip if disabled)
                    if (!stateInput.disabled && stateInput.value.trim() === '') {
                        e.preventDefault();
                        toastr.error('Please enter the State Name', 'Validation');
                        stateInput.focus();
                        isValid = false;
                        return;
                    }

                    // If all validations pass
                    if (isValid) {
                        // Optionally, disable the submit button or show a loader
                        // Example:
                        // document.querySelector("button[name='btn_submit']").disabled = true;
                        // document.querySelector("button[name='btn_submit']").innerText = 'Submitting...';
                    }
                });
            });
        </script>
    <?php } ?>
