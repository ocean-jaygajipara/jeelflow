<script>
    $(document).ready(function() {
        // Disable state, city, and route initially if no country is selected
        if ($('#country_id').val() == '') {
            $('#state_id').prop('disabled', true);
            $('#city_id').prop('disabled', true);
            $('#route_id').prop('disabled', true);
        }

        // Fetch Selected IDs for Edit Mode
        let selectedCountryID = $('#country_id').val();
        let selectedStateID = $('#state_id').attr('data-selected');
        // console.log(selectedStateID);
        let selectedCityID = $('#city_id').attr('data-selected');
        let selectedRouteID = $('#route_id').attr('data-selected');

        if (selectedCountryID) {
            fetchStates(selectedCountryID, selectedStateID, function() {
                if (selectedStateID) {
                    fetchCities(selectedCountryID, selectedStateID, selectedCityID, function() {
                        if (selectedCityID) {
                            fetchRoutes(selectedCountryID, selectedStateID, selectedCityID, selectedRouteID);
                        }
                    });
                }
            });
        }

        // Country Change Event
        $('#country_id').change(function() {
            let country_id = $(this).val();
            $('#state_id').empty().append('<option value="">Select State</option>').prop('disabled', true);
            $('#city_id').empty().append('<option value="">Select City</option>').prop('disabled', true);
            $('#route_id').empty().append('<option value="">Select Route</option>').prop('disabled', true);

            if (country_id) {
                fetchStates(country_id);
            }
        });

        // State Change Event
        $('#state_id').change(function() {
            let state_id = $(this).val();
            let country_id = $('#country_id').val();
            $('#city_id').empty().append('<option value="">Select City</option>').prop('disabled', true);

            if (state_id) {
                fetchCities(country_id, state_id);
            }
        });

        // City Change Event
        $('#city_id').change(function() {
            let city_id = $(this).val();
            let state_id = $('#state_id').val();
            let country_id = $('#country_id').val();
            $('#route_id').empty().append('<option value="">Select Route</option>').prop('disabled', true);

            if (city_id) {
                fetchRoutes(country_id, state_id, city_id);
            }
        });

        // Function to Fetch States
        function fetchStates(country_id, selectedStateID = '', callback = null) {
            $.ajax({
                url: 'fetch_city_state.php',
                type: 'POST',
                data: {
                    country_id: country_id
                },
                success: function(response) {
                    let responseData = JSON.parse(response);
                    $('#state_id').html(responseData.stateOptions).prop('disabled', false);

                    if (selectedStateID) {
                        $('#state_id').val(selectedStateID).trigger('change');
                    }
                    if (callback) callback();
                }
            });
        }

        // Function to Fetch Cities
        function fetchCities(country_id, state_id, selectedCityID = '', callback = null) {
            $.ajax({
                url: 'fetch_city_state.php',
                type: 'POST',
                data: {
                    country_id: country_id,
                    state_id: state_id
                },
                success: function(response) {
                    let responseData = JSON.parse(response);
                    $('#city_id').html(responseData.cityOptions).prop('disabled', false);

                    if (selectedCityID) {
                        $('#city_id').val(selectedCityID).trigger('change');
                    }
                    if (callback) callback();
                }
            });
        }

        // Function to Fetch Routes
        function fetchRoutes(country_id, state_id, city_id, selectedRouteID = '') {
            $.ajax({
                url: 'fetch_city_state.php',
                type: 'POST',
                data: {
                    country_id: country_id,
                    state_id: state_id,
                    city_id: city_id
                },
                success: function(response) {
                    let responseData = JSON.parse(response);
                    $('#route_id').html(responseData.routeOptions).prop('disabled', false);

                    if (selectedRouteID) {
                        $('#route_id').val(selectedRouteID);
                    }
                }
            });
        }
    });
</script>