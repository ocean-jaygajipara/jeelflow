<script>
    $(document).ready(function() {

        let inputMode = "<?php echo ($mode) ? $mode : ''; ?>";

        $('.select2, #state_id, #city_id, #route_id').select2({
            width: '100%',
            dropdownAutoWidth: true,
            placeholder: "Select",
            allowClear: true
        }).on('select2:open', function() {
            setTimeout(() => {
                $('.select2-search__field').focus(); // Auto-focus on search box
            }, 50);
        });

        if ($('#country_id').val() == '') {
            fetchCountry();
        }

        $(document).on("change", ".country_id, #country_id", function() {
            let country_id = $(this).val();

            let selectState = $('#state_id').attr("data-selected");

            $('#state_id').empty().append('<option value="">Select State</option>').prop('disabled', true);
            $('#city_id').empty().append('<option value="">Select City</option>').prop('disabled', true);
            $('#route_id').empty().append('<option value="">Select Route</option>').prop('disabled', true);

            if (country_id) {
                $.ajax({
                    url: "<?php echo SITE_URL . 'api/master-state.php'; ?>",
                    type: 'POST',
                    data: {
                        country_id: country_id
                    },
                    dataType: "json",
                    success: function(response) {
                        const responseData = response;
                        $('#state_id').empty();
                        $('#state_id').append('<option value="">Select State</option>');
                        if (responseData?.statusCode == "200") {
                            if (responseData?.data.length > 0) {
                                $.each(responseData?.data, function(index, record) {
                                    // $('#state_id').append('<option value="' + record.id + '">' + record.state_name + '</option>');
                                    let option = "<option value='" + record.id + "'";
                                    if (selectState && selectState == record.id) {
                                        option += "selected";
                                    }
                                    option += ">" + record.state_name + "</option>";
                                    $('#state_id').append(option);
                                });
                                if (inputMode != 'view') {
                                    $('#state_id').prop('disabled', false); // Enable state dropdown after loading
                                }
                                if (selectState) {
                                    $("#state_id").trigger('change');
                                }
                            } else {
                                toastr.error("No state found.", "Error");
                            }
                        } else if (responseData?.statusCode == "400" && responseData?.message) {
                            toastr.error(responseData?.message, "Error");
                        }

                    }
                });
            }
        });

        $(document).on("change", ".state_id, #state_id", function() {
            let country_id = $('#country_id').val();
            let selectedStates = $(this).find('option:selected').val();
            let selectCity = $('#city_id').attr("data-selected");

            $('#city_id').empty().append('<option value="">Select City</option>').prop('disabled', true);
            $('#route_id').empty().append('<option value="">Select Route</option>').prop('disabled', true);

            if (country_id && selectedStates.length > 0) {
                $.ajax({
                    url: "<?php echo SITE_URL . 'api/master-city.php'; ?>",
                    type: 'POST',
                    data: {
                        country_id: country_id,
                        state_id: selectedStates
                    },
                    dataType: "json",
                    success: function(response) {
                        const responseData = response;
                        $('#city_id').empty();
                        $('#city_id').append('<option value="">Select City</option>');
                        if (responseData?.statusCode == "200") {
                            if (responseData?.data.length > 0) {
                                $.each(responseData?.data, function(index, record) {
                                    // $('#city_id').append('<option value="' + record.id + '">' + record.state_name + '</option>');
                                    let option = "<option value='" + record.id + "'";
                                    if (selectCity == record.id) {
                                        option += "selected";
                                    }
                                    option += ">" + record.city_name + "</option>";
                                    $('#city_id').append(option);
                                });
                                if (inputMode != 'view') {
                                    $('#city_id').prop('disabled', false); // Enable state dropdown after loading
                                }
                                if (selectCity) {
                                    $("#city_id").trigger('change');
                                }
                            } else {
                                toastr.error("No city found.", "Error");
                            }
                        } else if (responseData?.statusCode == "400" && responseData?.message) {
                            toastr.error(responseData?.message, "Error");
                        }

                    }
                });
            }
        });

        $(document).on("change", ".city_id, #city_id", function() {
            let country_id = $('#country_id').val();
            let selectedStates = $("#state_id").find('option:selected').val();
            let selectedCities = $(this).val();
            let selectRoute = $('#route_id').attr("data-selected");

            $('#route_id').empty().append('<option value="">Select Route</option>').prop('disabled', true);

            if (country_id && selectedCities && selectedCities.length > 0) {
                $.ajax({
                    url: "<?php echo SITE_URL . 'api/master-route.php'; ?>",
                    type: 'POST',
                    data: {
                        country_id: country_id,
                        state_id: selectedStates,
                        city_id: selectedCities,
                    },
                    dataType: "json",
                    success: function(response) {
                        const responseData = response;
                        $('#route_id').empty();
                        $('#route_id').append('<option value="">Select State</option>');
                        if (responseData?.statusCode == "200") {
                            if (responseData?.data.length > 0) {
                                $.each(responseData?.data, function(index, record) {
                                    let option = "<option value='" + record.route_id + "'";
                                    if (selectRoute && selectRoute == record.route_id) {
                                        option += "selected";
                                    }
                                    option += ">" + record.route_name + "</option>";
                                    $('#route_id').append(option);
                                });
                                if (inputMode != 'view') {
                                    $('#route_id').prop('disabled', false); // Enable state dropdown after loading
                                }
                                                                
                                if (typeof selectCity != undefined) {
                                    $("#route_id").trigger('change');
                                }
                            } else {
                                toastr.error("No route found.", "Error");
                            }
                        } else if (responseData?.statusCode == "400" && responseData?.message) {
                            toastr.error(responseData?.message, "Error");
                        }

                    }
                });
            }
        });

        function fetchCountry() {
            // Reset country, state, city, route dropdowns
            $('#country_id').empty().html('<option value="">Select Country</option>').prop('disabled', true);
            $('#state_id').html('<option value="">Select State</option>').prop('disabled', true);
            $('#city_id').html('<option value="">Select City</option>').prop('disabled', true);
            $('#route_id').html('<option value="">Select Route</option>').prop('disabled', true);

            let selectCountry = $('#country_id').attr("data-selected");
            // console.log("selectCountry 171", selectCountry);

            $.ajax({
                url: "<?php echo SITE_URL . 'api/master-country.php'; ?>",
                type: 'POST',
                dataType: "json",
                success: function(response) {
                    const responseData = response;
                    // $('#country_id').empty(); $('#country_id').append('<option value="" disabled selected>Select Country</option>');

                    if (responseData?.statusCode == "200" && responseData?.data.length > 0) {
                        let matched = false;
                        $('#country_id').append('<option value="" disabled selected>Select Country</option>');
                        $.each(responseData.data, function(index, record) {
                            let option = "<option value='" + record.id + "'";

                            if (selectCountry && selectCountry == record.id) {
                                option += " selected";
                                matched = true;
                            }

                            option += ">" + record.country_name + "</option>";
                            $('#country_id').append(option);
                        });

                        // If no match found and data exists, select the first actual option (after default disabled one)
                        if (!matched) {
                            // console.log("matched 199", matched);
                            $('#country_id option:eq(1)').prop('selected', true);
                            selectCountry = $('#country_id option:eq(1)').val(); // update to new selection
                        }
                        if (inputMode != 'view') {
                            $('#country_id').prop('disabled', false);
                        }
                        if (selectCountry) {
                            // console.log("matched 206", selectCountry);
                            $("#country_id").trigger('change');
                        }
                    } else {
                        toastr.error("No country found.", "Error");
                    }
                },
                error: function() {
                    toastr.error("Failed to fetch countries.", "Error");
                }
            });
        }

    });
</script>