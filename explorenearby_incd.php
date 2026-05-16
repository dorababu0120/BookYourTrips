<section>
    <div class="container">
        <!-- Title -->
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="mb-0">Explore Nearby</h2>
            </div>
        </div>

        <div class="row g-4 g-md-5">
            <!-- Card item START -->
                    <div class="col-6 col-sm-4 col-lg-3 col-xl-2">
    <div class="card bg-transparent text-center p-1 h-100">
        <form id="carForm9" method="POST" action="cab-list.php">
            <div class="nav nav-pills mb-3 tabmain" id="pills-tab" role="tablist" style="display:none;">
               <div class="form-check form-check-inline active tabs" id="cab2-one-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-one-way" role="tab" aria-controls="cab2-one-way" aria-selected="true">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio1" value="Oneway" checked onclick="showDiv('cab2-one-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio1">One Way</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs" id="cab2-round-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-round-way" role="tab" aria-controls="cab2-round-way" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio2" value="RoundTrip" onclick="showDiv('cab2-round-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio2">Round Trip</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline" id="cab2-airport-from-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-from" role="tab" aria-controls="cab2-airport-from" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio3" value="AirportFrom" onclick="showDiv('cab2-airport-from')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio3">Airport From</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-airport-to-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-to" role="tab" aria-controls="cab2-airport-to" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio4" value="AirportTo" onclick="showDiv('cab2-airport-to')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio4">Airport To</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-hourly-tab" data-bs-toggle="pill" data-bs-target="#cab2-hourly" role="tab" aria-controls="cab2-hourly" aria-selected="false">
                                                                                                        <input class=" form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio5" value="Hourly" onclick="showDiv('cab2-hourly')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio5">Hourly</label>
                                                                                                </div>
            </div>
            <button type="button" class="card rounded-3 m-0" id="cabLink9" onclick="updatePickupLocationAndRedirect()">
                <!-- Image -->
                <img src="assets/images/category/hotel/nearby/01.jpg" class="rounded-circle" alt="">
                <div class="card-body p-0 pt-3">
                    <h4 class="city fs-6 m-0 fw-bold">
                        <span class="locationName" name='onewaypickup1' id="onewaypick1" value="" style="display: none;"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <span type="hide" class="locationName" name='onewaydrop1' id="onewaydrop1" value="Tirupati, Andhra Pradesh, India">Tirupati</span>
                    </h4>
                </div>
                <!-- Hidden input fields -->
                <input type="hidden" name="onewaypickup" id="onewaypick_hidden1" value="">
                <input type="hidden" name="onewaydrop" id="onewaydrop_hidden1" value="Tirupati, Andhra Pradesh, India">
                <input type="hidden" name="onewaydate" id="pickupDate1">
                <input type="hidden" name="onewaytime" id="pickupTime1">
            </button>
        </form>
    </div>
</div>

<script>
    // Function to update pickup location with user's present location and redirect to next page
    function updatePickupLocationAndRedirect() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var latitude = position.coords.latitude;
                var longitude = position.coords.longitude;

                // Call a geocoding service API to get address details from latitude and longitude
                var apiKey = 'AIzaSyCz0QKP5dW8_G7GOgN7vH8EwelZer8vb_M';
                var apiUrl = `https://maps.googleapis.com/maps/api/geocode/json?latlng=${latitude},${longitude}&key=${apiKey}`;

                // Fetch address details
               fetch(apiUrl)
                    .then(response => response.json())
                    .then(data => {
                        if (data.results && data.results.length > 0) {
                            var addressComponents = data.results[0].address_components;
                            var village, state, country;

                            // Extract village, state, and country names from address components
                            addressComponents.forEach(component => {
                                if (component.types.includes('locality')) {
                                    village = component.long_name;
                                } else if (component.types.includes('administrative_area_level_1')) {
                                    state = component.long_name;
                                } else if (component.types.includes('country')) {
                                    country = component.long_name;
                                }
                            });

                            // Combine village, state, and country names
                            var address = `${village}, ${state}, ${country}`;
                            // Update the pickup input field with the fetched address
                            document.getElementById('onewaypick1').innerText = address;
                            document.getElementById('onewaypick_hidden1').value = address;
                            // Set the current date and time
                            var currentDate = new Date();
                            var formattedDate = currentDate.getDate() + ' ' + currentDate.toLocaleString('en-us', { month: 'long' });
                            var currentTime = currentDate.toLocaleTimeString();
                            document.getElementById('pickupDate1').value = formattedDate;
                            document.getElementById('pickupTime1').value = currentTime;
                            // Submit the form to redirect to the next page
                            document.getElementById('carForm9').submit();
                        } else {
                            alert("Address not found");
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching address:', error);
                        alert('Error fetching location. Please try again later.');
                    });
            }, function(error) {
                console.error('Error getting user location:', error);
                alert('Error getting user location. Please try again later or check your browser settings.');
            });
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }
</script>



            <!-- Card item END -->

            <!-- Card item START -->
           <div class="col-6 col-sm-4 col-lg-3 col-xl-2">
    <div class="card bg-transparent text-center p-1 h-100">
        <!-- Image -->
        <form id="carForm10" method="POST" action="cab-list.php">
            <div class="nav nav-pills mb-3 tabmain" id="pills-tab" role="tablist" style="display:none;">
               <div class="form-check form-check-inline active tabs" id="cab2-one-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-one-way" role="tab" aria-controls="cab2-one-way" aria-selected="true">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio1" value="Oneway" checked onclick="showDiv('cab2-one-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio1">One Way</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs" id="cab2-round-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-round-way" role="tab" aria-controls="cab2-round-way" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio2" value="RoundTrip" onclick="showDiv('cab2-round-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio2">Round Trip</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline" id="cab2-airport-from-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-from" role="tab" aria-controls="cab2-airport-from" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio3" value="AirportFrom" onclick="showDiv('cab2-airport-from')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio3">Airport From</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-airport-to-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-to" role="tab" aria-controls="cab2-airport-to" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio4" value="AirportTo" onclick="showDiv('cab2-airport-to')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio4">Airport To</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-hourly-tab" data-bs-toggle="pill" data-bs-target="#cab2-hourly" role="tab" aria-controls="cab2-hourly" aria-selected="false">
                                                                                                        <input class=" form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio5" value="Hourly" onclick="showDiv('cab2-hourly')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio5">Hourly</label>
                                                                                                </div>
            </div>
            <button type="button" class="card rounded-3 m-0" id="cabLink9" onclick="updatePickupLocationnew()">
                <!-- Image -->
                <img src="assets/images/category/hotel/nearby/02.jpg" class="rounded-circle" alt="">
                <div class="card-body p-0 pt-3">
                    <h4 class="city fs-6 m-0 fw-bold">
                        <span class="locationName" name='onewaypickup2' id="onewaypick2" style="display:none"></span>&nbsp;
                        <span class="locationName" name='onewaydrop2' id="onewaydrop2">Yadagirigutta</span>
                    </h4>
                </div>
                <!-- Hidden input fields -->
                <input type="hidden" name="onewaypickup" id="onewaypick_hidden2">
                <input type="hidden" name="onewaydrop" id="onewaydrop_hidden2" value="Yadagirigutta, Telangana, India">
                <input type="hidden" name="onewaydate" id="pickupDate2" >
                <input type="hidden" name="onewaytime" id="pickupTime2" >
            </button>
        </form>
    </div>
</div>

<script>
    // Function to update pickup location with the user's correct address
    function updatePickupLocationnew() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var latitude = position.coords.latitude;
                var longitude = position.coords.longitude;

                // Call a geocoding service API to get address details from latitude and longitude
                var apiKey = 'AIzaSyCz0QKP5dW8_G7GOgN7vH8EwelZer8vb_M';
                var apiUrl = `https://maps.googleapis.com/maps/api/geocode/json?latlng=${latitude},${longitude}&key=${apiKey}`;

                // Fetch address details
                fetch(apiUrl)
                    .then(response => response.json())
                    .then(data => {
                        if (data.results && data.results.length > 0) {
                            var addressComponents = data.results[0].address_components;
                            var village, state, country;

                            // Extract village, state, and country names from address components
                            addressComponents.forEach(component => {
                                if (component.types.includes('locality')) {
                                    village = component.long_name;
                                } else if (component.types.includes('administrative_area_level_1')) {
                                    state = component.long_name;
                                } else if (component.types.includes('country')) {
                                    country = component.long_name;
                                }
                            });

                            // Combine village, state, and country names
                            var address = `${village}, ${state}, ${country}`;
                            // Update the pickup input field with the fetched address
                            document.getElementById('onewaypick2').innerText = address;
                            document.getElementById('onewaypick_hidden2').value = address;
                            // Set the current date and time
                            var currentDate = new Date();
                            var formattedDate = currentDate.getDate() + ' ' + currentDate.toLocaleString('en-us', { month: 'long' });
                            var currentTime = currentDate.toLocaleTimeString();
                            document.getElementById('pickupDate2').value = formattedDate;
                            document.getElementById('pickupTime2').value = currentTime;
                            // Submit the form
                            document.getElementById('carForm10').submit();
                        } else {
                            alert("Address not found");
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching address:', error);
                        alert('Error fetching location. Please try again later.');
                    });
            }, function(error) {
                console.error('Error getting user location:', error);
                alert('Error getting user location. Please try again later or check your browser settings.');
            });
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }
</script>


            <!-- Card item END -->
<div class="col-6 col-sm-4 col-lg-3 col-xl-2">
    <div class="card bg-transparent text-center p-1 h-100">
        <!-- Image -->
        <form id="carForm11" method="POST" action="cab-list.php">
            <div class="nav nav-pills mb-3 tabmain" id="pills-tab" role="tablist" style="display:none;">
               <div class="form-check form-check-inline active tabs" id="cab2-one-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-one-way" role="tab" aria-controls="cab2-one-way" aria-selected="true">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio1" value="Oneway" checked onclick="showDiv('cab2-one-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio1">One Way</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs" id="cab2-round-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-round-way" role="tab" aria-controls="cab2-round-way" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio2" value="RoundTrip" onclick="showDiv('cab2-round-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio2">Round Trip</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline" id="cab2-airport-from-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-from" role="tab" aria-controls="cab2-airport-from" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio3" value="AirportFrom" onclick="showDiv('cab2-airport-from')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio3">Airport From</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-airport-to-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-to" role="tab" aria-controls="cab2-airport-to" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio4" value="AirportTo" onclick="showDiv('cab2-airport-to')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio4">Airport To</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-hourly-tab" data-bs-toggle="pill" data-bs-target="#cab2-hourly" role="tab" aria-controls="cab2-hourly" aria-selected="false">
                                                                                                        <input class=" form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio5" value="Hourly" onclick="showDiv('cab2-hourly')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio5">Hourly</label>
                                                                                                </div>
            </div>
            <button type="button" class="card rounded-3 m-0" id="cabLink9" onclick="updatePickupLocationPost()">
                <!-- Image -->
                <img src="assets/images/category/hotel/nearby/03.jpg" class="rounded-circle" alt="">
                <div class="card-body p-0 pt-3">
                    <h4 class="city fs-6 m-0 fw-bold">
                        <span class="locationName" name='onewaypickup3' id="onewaypick3" style="display:none"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <span class="locationName" name='onewaydrop3' id="onewaydrop3">Shimla</span>
                    </h4>
                </div>
                <!-- Hidden input fields -->
                <input type="hidden" name="onewaypickup" id="onewaypick_hidden3">
                <input type="hidden" name="onewaydrop" id="onewaydrop_hidden3" value="Shimla, Himachal Pradesh, India">
                <input type="hidden" name="onewaydate" id="pickupDate3" >
                <input type="hidden" name="onewaytime" id="pickupTime3" >
            </button>
        </form>
    </div>
</div>

<script>
    // Function to update pickup location with the user's correct address
    function updatePickupLocationPost() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var latitude = position.coords.latitude;
                var longitude = position.coords.longitude;

                // Call a geocoding service API to get address details from latitude and longitude
                var apiKey = 'AIzaSyCz0QKP5dW8_G7GOgN7vH8EwelZer8vb_M';
                var apiUrl = `https://maps.googleapis.com/maps/api/geocode/json?latlng=${latitude},${longitude}&key=${apiKey}`;

                // Fetch address details
                fetch(apiUrl)
                    .then(response => response.json())
                    .then(data => {
                        if (data.results && data.results.length > 0) {
                            var addressComponents = data.results[0].address_components;
                            var village, state, country;

                            // Extract village, state, and country names from address components
                            addressComponents.forEach(component => {
                                if (component.types.includes('locality')) {
                                    village = component.long_name;
                                } else if (component.types.includes('administrative_area_level_1')) {
                                    state = component.long_name;
                                } else if (component.types.includes('country')) {
                                    country = component.long_name;
                                }
                            });

                            // Combine village, state, and country names
                            var address = `${village}, ${state}, ${country}`;
                            // Update the pickup input field with the fetched address
                            document.getElementById('onewaypick3').innerText = address;
                            document.getElementById('onewaypick_hidden3').value = address;
                            // Set the current date and time
                            var currentDate = new Date();
                            var formattedDate = currentDate.getDate() + ' ' + currentDate.toLocaleString('en-us', { month: 'long' });
                            var currentTime = currentDate.toLocaleTimeString();
                            document.getElementById('pickupDate3').value = formattedDate;
                            document.getElementById('pickupTime3').value = currentTime;
                            // Submit the form
                            document.getElementById('carForm11').submit();
                        } else {
                            alert("Address not found");
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching address:', error);
                        alert('Error fetching location. Please try again later.');
                    });
            }, function(error) {
                console.error('Error getting user location:', error);
                alert('Error getting user location. Please try again later or check your browser settings.');
            });
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }
</script>
            

            <!-- Card item START -->
            <div class="col-6 col-sm-4 col-lg-3 col-xl-2">
    <div class="card bg-transparent text-center p-1 h-100">
        <!-- Image -->
        <form id="carForm12" method="POST" action="cab-list.php">
            <div class="nav nav-pills mb-3 tabmain" id="pills-tab" role="tablist" style="display:none;">
               <div class="form-check form-check-inline active tabs" id="cab2-one-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-one-way" role="tab" aria-controls="cab2-one-way" aria-selected="true">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio1" value="Oneway" checked onclick="showDiv('cab2-one-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio1">One Way</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs" id="cab2-round-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-round-way" role="tab" aria-controls="cab2-round-way" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio2" value="RoundTrip" onclick="showDiv('cab2-round-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio2">Round Trip</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline" id="cab2-airport-from-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-from" role="tab" aria-controls="cab2-airport-from" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio3" value="AirportFrom" onclick="showDiv('cab2-airport-from')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio3">Airport From</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-airport-to-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-to" role="tab" aria-controls="cab2-airport-to" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio4" value="AirportTo" onclick="showDiv('cab2-airport-to')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio4">Airport To</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-hourly-tab" data-bs-toggle="pill" data-bs-target="#cab2-hourly" role="tab" aria-controls="cab2-hourly" aria-selected="false">
                                                                                                        <input class=" form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio5" value="Hourly" onclick="showDiv('cab2-hourly')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio5">Hourly</label>
                                                                                                </div>
            </div>
            <button type="button" class="card rounded-3 m-0" id="cabLink9" onclick="updatePickupLocation()">
                <!-- Image -->
                <img src="assets/images/category/hotel/nearby/04.jpg" class="rounded-circle" alt="">
                <div class="card-body p-0 pt-3">
                    <h4 class="city fs-6 m-0 fw-bold">
                        <span class="locationName" name='onewaypickup4' id="onewaypick4" style="display:none"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <span class="locationName" name='onewaydrop4' id="onewaydrop4">Goa</span>
                    </h4>
                </div>
                <!-- Hidden input fields -->
                <input type="hidden" name="onewaypickup" id="onewaypick_hidden4">
                <input type="hidden" name="onewaydrop" id="onewaydrop_hidden4" value="Goa, India">
                <input type="hidden" name="onewaydate" id="pickupDate4" >
                <input type="hidden" name="onewaytime" id="pickupTime4" >
            </button>
        </form>
    </div>
</div>

<script>
    // Function to update pickup location with the user's correct address
    function updatePickupLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var latitude = position.coords.latitude;
                var longitude = position.coords.longitude;

                // Call a geocoding service API to get address details from latitude and longitude
                var apiKey = 'AIzaSyCz0QKP5dW8_G7GOgN7vH8EwelZer8vb_M';
                var apiUrl = `https://maps.googleapis.com/maps/api/geocode/json?latlng=${latitude},${longitude}&key=${apiKey}`;

                // Fetch address details
                fetch(apiUrl)
                    .then(response => response.json())
                    .then(data => {
                        if (data.results && data.results.length > 0) {
                            var addressComponents = data.results[0].address_components;
                            var village, state, country;

                            // Extract village, state, and country names from address components
                            addressComponents.forEach(component => {
                                if (component.types.includes('locality')) {
                                    village = component.long_name;
                                } else if (component.types.includes('administrative_area_level_1')) {
                                    state = component.long_name;
                                } else if (component.types.includes('country')) {
                                    country = component.long_name;
                                }
                            });

                            // Combine village, state, and country names
                            var address = `${village}, ${state}, ${country}`;
                            // Update the pickup input field with the fetched address
                            document.getElementById('onewaypick4').innerText = address;
                            document.getElementById('onewaypick_hidden4').value = address;
                            // Set the current date and time
                            var currentDate = new Date();
                            var formattedDate = currentDate.getDate() + ' ' + currentDate.toLocaleString('en-us', { month: 'long' });
                            var currentTime = currentDate.toLocaleTimeString();
                            document.getElementById('pickupDate4').value = formattedDate;
                            document.getElementById('pickupTime4').value = currentTime;
                            // Submit the form
                            document.getElementById('carForm12').submit();
                        } else {
                            alert("Address not found");
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching address:', error);
                        alert('Error fetching location. Please try again later.');
                    });
            }, function(error) {
                console.error('Error getting user location:', error);
                alert('Error getting user location. Please try again later or check your browser settings.');
            });
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }
</script>

            <!-- Card item END -->

            <!-- Card item START -->
            <div class="col-6 col-sm-4 col-lg-3 col-xl-2">
    <div class="card bg-transparent text-center p-1 h-100">
        <!-- Image -->
        <form id="carForm13" method="POST" action="cab-list.php">
            <div class="nav nav-pills mb-3 tabmain" id="pills-tab" role="tablist" style="display:none;">
               <div class="form-check form-check-inline active tabs" id="cab2-one-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-one-way" role="tab" aria-controls="cab2-one-way" aria-selected="true">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio1" value="Oneway" checked onclick="showDiv('cab2-one-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio1">One Way</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs" id="cab2-round-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-round-way" role="tab" aria-controls="cab2-round-way" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio2" value="RoundTrip" onclick="showDiv('cab2-round-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio2">Round Trip</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline" id="cab2-airport-from-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-from" role="tab" aria-controls="cab2-airport-from" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio3" value="AirportFrom" onclick="showDiv('cab2-airport-from')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio3">Airport From</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-airport-to-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-to" role="tab" aria-controls="cab2-airport-to" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio4" value="AirportTo" onclick="showDiv('cab2-airport-to')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio4">Airport To</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-hourly-tab" data-bs-toggle="pill" data-bs-target="#cab2-hourly" role="tab" aria-controls="cab2-hourly" aria-selected="false">
                                                                                                        <input class=" form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio5" value="Hourly" onclick="showDiv('cab2-hourly')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio5">Hourly</label>
                                                                                                </div>
            </div>
            <button type="button" class="card rounded-3 m-0" id="cabLink9" onclick="updatePickupLocation2()">
                <!-- Image -->
                <img src="assets/images/category/hotel/nearby/05.jpg" class="rounded-circle" alt="">
                <div class="card-body p-0 pt-3">
                    <h4 class="city fs-6 m-0 fw-bold">
                        <span class="locationName" name='onewaypickup5' id="onewaypick5" style="display:none"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <span class="locationName" name='onewaydrop5' id="onewaydrop5">Bangalore</span>
                    </h4>
                </div>
                <!-- Hidden input fields -->
                <input type="hidden" name="onewaypickup" id="onewaypick_hidden5">
                <input type="hidden" name="onewaydrop" id="onewaydrop_hidden5" value="Bengaluru, Karnataka, India">
                <input type="hidden" name="onewaydate" id="pickupDate5" >
                <input type="hidden" name="onewaytime" id="pickupTime5" >
            </button>
        </form>
    </div>
</div>

<script>
    // Function to update pickup location with the user's correct address
    function updatePickupLocation2() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var latitude = position.coords.latitude;
                var longitude = position.coords.longitude;

                // Call a geocoding service API to get address details from latitude and longitude
                var apiKey = 'AIzaSyCz0QKP5dW8_G7GOgN7vH8EwelZer8vb_M';
                var apiUrl = `https://maps.googleapis.com/maps/api/geocode/json?latlng=${latitude},${longitude}&key=${apiKey}`;

                // Fetch address details
                fetch(apiUrl)
                    .then(response => response.json())
                    .then(data => {
                        if (data.results && data.results.length > 0) {
                            var addressComponents = data.results[0].address_components;
                            var village, state, country;

                            // Extract village, state, and country names from address components
                            addressComponents.forEach(component => {
                                if (component.types.includes('locality')) {
                                    village = component.long_name;
                                } else if (component.types.includes('administrative_area_level_1')) {
                                    state = component.long_name;
                                } else if (component.types.includes('country')) {
                                    country = component.long_name;
                                }
                            });

                            // Combine village, state, and country names
                            var address = `${village}, ${state}, ${country}`;

                            // Update the pickup input field with the fetched address
                            document.getElementById('onewaypick5').innerText = address;
                            document.getElementById('onewaypick_hidden5').value = address;
                            // Set the current date and time
                           var currentDate = new Date();
                            var formattedDate = currentDate.getDate() + ' ' + currentDate.toLocaleString('en-us', { month: 'long' });
                            var currentTime = currentDate.toLocaleTimeString();
                            document.getElementById('pickupDate5').value = formattedDate;
                            document.getElementById('pickupTime5').value = currentTime;
                            // Submit the form
                            document.getElementById('carForm13').submit();
                        } else {
                            alert("Address not found");
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching address:', error);
                        alert('Error fetching location. Please try again later.');
                    });
            }, function(error) {
                console.error('Error getting user location:', error);
                alert('Error getting user location. Please try again later or check your browser settings.');
            });
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }
</script>

            <!-- Card item END -->

            <!-- Card item START -->
 <div class="col-6 col-sm-4 col-lg-3 col-xl-2">
    <div class="card bg-transparent text-center p-1 h-100">
        <!-- Image -->
        <form id="carForm14" method="POST" action="cab-list.php">
            <div class="nav nav-pills mb-3 tabmain" id="pills-tab" role="tablist" style="display:none;">
                <div class="form-check form-check-inline active tabs" id="cab2-one-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-one-way" role="tab" aria-controls="cab2-one-way" aria-selected="true">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio1" value="Oneway" checked onclick="showDiv('cab2-one-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio1">One Way</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs" id="cab2-round-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-round-way" role="tab" aria-controls="cab2-round-way" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio2" value="RoundTrip" onclick="showDiv('cab2-round-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio2">Round Trip</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline" id="cab2-airport-from-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-from" role="tab" aria-controls="cab2-airport-from" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio3" value="AirportFrom" onclick="showDiv('cab2-airport-from')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio3">Airport From</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-airport-to-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-to" role="tab" aria-controls="cab2-airport-to" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio4" value="AirportTo" onclick="showDiv('cab2-airport-to')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio4">Airport To</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-hourly-tab" data-bs-toggle="pill" data-bs-target="#cab2-hourly" role="tab" aria-controls="cab2-hourly" aria-selected="false">
                                                                                                        <input class=" form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio5" value="Hourly" onclick="showDiv('cab2-hourly')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio5">Hourly</label>
                                                                                                </div>
            </div>
            <button type="button" class="card rounded-3 m-0" id="cabLink9" onclick="updatePickupLocation3()">
                <!-- Image -->
                <img src="assets/images/category/hotel/nearby/06.jpg" class="rounded-circle" alt="">
                <div class="card-body p-0 pt-3">
                    <h4 class="city fs-6 m-0 fw-bold">
                        <span class="locationName" name='onewaypickup6' id="onewaypick6" style="display:none"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <span class="locationName" name='onewaydrop6' id="onewaydrop6">Kashmir</span>
                    </h4>
                </div>
                <!-- Hidden input fields -->
                <input type="hidden" name="onewaypickup" id="onewaypick_hidden6">
                <input type="hidden" name="onewaydrop" id="onewaydrop_hidden6" value="Kashmir, India">
                <input type="hidden" name="onewaydate" id="pickupDate6" >
                <input type="hidden" name="onewaytime" id="pickupTime6" >
            </button>
        </form>
    </div>
</div>

<script>
    // Function to update pickup location with the user's correct address
    function updatePickupLocation3() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var latitude = position.coords.latitude;
                var longitude = position.coords.longitude;

                // Call a geocoding service API to get address details from latitude and longitude
                var apiKey = 'AIzaSyCz0QKP5dW8_G7GOgN7vH8EwelZer8vb_M';
                var apiUrl = `https://maps.googleapis.com/maps/api/geocode/json?latlng=${latitude},${longitude}&key=${apiKey}`;

                // Fetch address details
                fetch(apiUrl)
                    .then(response => response.json())
                    .then(data => {
                        if (data.results && data.results.length > 0) {
                            var addressComponents = data.results[0].address_components;
                            var village, state, country;

                            // Extract village, state, and country names from address components
                            addressComponents.forEach(component => {
                                if (component.types.includes('locality')) {
                                    village = component.long_name;
                                } else if (component.types.includes('administrative_area_level_1')) {
                                    state = component.long_name;
                                } else if (component.types.includes('country')) {
                                    country = component.long_name;
                                }
                            });

                            // Combine village, state, and country names
                            var address = `${village}, ${state}, ${country}`;

                            // Update the pickup input field with the fetched address
                            document.getElementById('onewaypick6').innerText = address;
                            document.getElementById('onewaypick_hidden6').value = address;

                            // Set the current date and time
                            var currentDate = new Date();
                            var formattedDate = currentDate.getDate() + ' ' + currentDate.toLocaleString('en-us', { month: 'long' });
                            var currentTime = currentDate.toLocaleTimeString();
                            document.getElementById('pickupDate6').value = formattedDate;
                            document.getElementById('pickupTime6').value = currentTime;

                            // Submit the form
                            document.getElementById('carForm14').submit();
                        } else {
                            alert("Address not found");
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching address:', error);
                        alert('Error fetching location. Please try again later.');
                    });
            }, function(error) {
                console.error('Error getting user location:', error);
                alert('Error getting user location. Please try again later or check your browser settings.');
            });
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }
</script>

            <!-- Card item END -->

            <!-- Card item START -->
<div class="col-6 col-sm-4 col-lg-3 col-xl-2">
    <div class="card bg-transparent text-center p-1 h-100">
        <!-- Image -->
        <form id="carForm15" method="POST" action="cab-list.php">
            <div class="nav nav-pills mb-3 tabmain" id="pills-tab" role="tablist" style="display:none;">
                <div class="form-check form-check-inline active tabs" id="cab2-one-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-one-way" role="tab" aria-controls="cab2-one-way" aria-selected="true">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio1" value="Oneway" checked onclick="showDiv('cab2-one-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio1">One Way</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs" id="cab2-round-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-round-way" role="tab" aria-controls="cab2-round-way" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio2" value="RoundTrip" onclick="showDiv('cab2-round-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio2">Round Trip</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline" id="cab2-airport-from-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-from" role="tab" aria-controls="cab2-airport-from" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio3" value="AirportFrom" onclick="showDiv('cab2-airport-from')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio3">Airport From</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-airport-to-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-to" role="tab" aria-controls="cab2-airport-to" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio4" value="AirportTo" onclick="showDiv('cab2-airport-to')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio4">Airport To</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-hourly-tab" data-bs-toggle="pill" data-bs-target="#cab2-hourly" role="tab" aria-controls="cab2-hourly" aria-selected="false">
                                                                                                        <input class=" form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio5" value="Hourly" onclick="showDiv('cab2-hourly')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio5">Hourly</label>
                                                                                                </div>
            </div>
            <button type="button" class="card rounded-3 m-0" id="cabLink9" onclick="updatePickupLocation4()">
                <!-- Image -->
                <img src="assets/images/category/hotel/nearby/07.jpg" class="rounded-circle" alt="">
                <div class="card-body p-0 pt-3">
                    <h4 class="city fs-6 m-0 fw-bold">
                        <span class="locationName" name='onewaypickup7' id="onewaypick7" style="display:none"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <span class="locationName" name='onewaydrop7' id="onewaydrop7">Kerala</span>
                    </h4>
                </div>
                <!-- Hidden input fields -->
                <input type="hidden" name="onewaypickup" id="onewaypick_hidden7">
                <input type="hidden" name="onewaydrop" id="onewaydrop_hidden7" value="Kerala, India">
                <input type="hidden" name="onewaydate" id="pickupDate7" >
                <input type="hidden" name="onewaytime" id="pickupTime7" >
            </button>
        </form>
    </div>
</div>

<script>
    // Function to update pickup location with the user's correct address
    function updatePickupLocation4() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var latitude = position.coords.latitude;
                var longitude = position.coords.longitude;

                // Call a geocoding service API to get address details from latitude and longitude
                var apiKey = 'AIzaSyCz0QKP5dW8_G7GOgN7vH8EwelZer8vb_M';
                var apiUrl = `https://maps.googleapis.com/maps/api/geocode/json?latlng=${latitude},${longitude}&key=${apiKey}`;

                // Fetch address details
                fetch(apiUrl)
                    .then(response => response.json())
                    .then(data => {
                        if (data.results && data.results.length > 0) {
                            var addressComponents = data.results[0].address_components;
                            var village, state, country;

                            // Extract village, state, and country names from address components
                            addressComponents.forEach(component => {
                                if (component.types.includes('locality')) {
                                    village = component.long_name;
                                } else if (component.types.includes('administrative_area_level_1')) {
                                    state = component.long_name;
                                } else if (component.types.includes('country')) {
                                    country = component.long_name;
                                }
                            });

                            // Combine village, state, and country names
                            var address = `${village}, ${state}, ${country}`;

                            // Update the pickup input field with the fetched address
                            document.getElementById('onewaypick7').innerText = address;
                            document.getElementById('onewaypick_hidden7').value = address;

                            // Set the current date and time
                            var currentDate = new Date();
                            var formattedDate = currentDate.getDate() + ' ' + currentDate.toLocaleString('en-us', { month: 'long' });
                            var currentTime = currentDate.toLocaleTimeString();
                            document.getElementById('pickupDate7').value = formattedDate;
                            document.getElementById('pickupTime7').value = currentTime;

                            // Submit the form
                            document.getElementById('carForm15').submit();
                        } else {
                            alert("Address not found");
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching address:', error);
                        alert('Error fetching location. Please try again later.');
                    });
            }, function(error) {
                console.error('Error getting user location:', error);
                alert('Error getting user location. Please try again later or check your browser settings.');
            });
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }
</script>
            <!-- Card item END -->

            <!-- Card item START -->
<div class="col-6 col-sm-4 col-lg-3 col-xl-2">
    <div class="card bg-transparent text-center p-1 h-100">
        <!-- Image -->
        <form id="carForm16" method="POST" action="cab-list.php">
            <div class="nav nav-pills mb-3 tabmain" id="pills-tab" role="tablist" style="display:none;">
                <div class="form-check form-check-inline active tabs" id="cab2-one-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-one-way" role="tab" aria-controls="cab2-one-way" aria-selected="true">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio1" value="Oneway" checked onclick="showDiv('cab2-one-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio1">One Way</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs" id="cab2-round-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-round-way" role="tab" aria-controls="cab2-round-way" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio2" value="RoundTrip" onclick="showDiv('cab2-round-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio2">Round Trip</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline" id="cab2-airport-from-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-from" role="tab" aria-controls="cab2-airport-from" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio3" value="AirportFrom" onclick="showDiv('cab2-airport-from')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio3">Airport From</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-airport-to-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-to" role="tab" aria-controls="cab2-airport-to" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio4" value="AirportTo" onclick="showDiv('cab2-airport-to')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio4">Airport To</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-hourly-tab" data-bs-toggle="pill" data-bs-target="#cab2-hourly" role="tab" aria-controls="cab2-hourly" aria-selected="false">
                                                                                                        <input class=" form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio5" value="Hourly" onclick="showDiv('cab2-hourly')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio5">Hourly</label>
                                                                                                </div>
            </div>
            <button type="button" class="card rounded-3 m-0" id="cabLink9" onclick="updatePickupLocation5()">
                <!-- Image -->
                <img src="assets/images/category/hotel/nearby/08.jpg" class="rounded-circle" alt="">
                <div class="card-body p-0 pt-3">
                    <h4 class="city fs-6 m-0 fw-bold">
                        <span class="locationName" name='onewaypickup8' id="onewaypick8" style="display:none"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <span class="locationName" name='onewaydrop8' id="onewaydrop8">Delhi</span>
                    </h4>
                </div>
                <!-- Hidden input fields -->
                <input type="hidden" name="onewaypickup" id="onewaypick_hidden8">
                <input type="hidden" name="onewaydrop" id="onewaydrop_hidden8" value="Delhi, India">
                <input type="hidden" name="onewaydate" id="pickupDate8" >
                <input type="hidden" name="onewaytime" id="pickupTime8" >
            </button>
        </form>
    </div>
</div>

<script>
    // Function to update pickup location with the user's correct address
    function updatePickupLocation5() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var latitude = position.coords.latitude;
                var longitude = position.coords.longitude;

                // Call a geocoding service API to get address details from latitude and longitude
                var apiKey = 'AIzaSyCz0QKP5dW8_G7GOgN7vH8EwelZer8vb_M';
                var apiUrl = `https://maps.googleapis.com/maps/api/geocode/json?latlng=${latitude},${longitude}&key=${apiKey}`;

                // Fetch address details
                fetch(apiUrl)
                    .then(response => response.json())
                    .then(data => {
                        if (data.results && data.results.length > 0) {
                            var addressComponents = data.results[0].address_components;
                            var village, state, country;

                            // Extract village, state, and country names from address components
                            addressComponents.forEach(component => {
                                if (component.types.includes('locality')) {
                                    village = component.long_name;
                                } else if (component.types.includes('administrative_area_level_1')) {
                                    state = component.long_name;
                                } else if (component.types.includes('country')) {
                                    country = component.long_name;
                                }
                            });

                            // Combine village, state, and country names
                            var address = `${village}, ${state}, ${country}`;

                            // Update the pickup input field with the fetched address
                            document.getElementById('onewaypick8').innerText = address;
                            document.getElementById('onewaypick_hidden8').value = address;

                            // Set the current date and time
                            var currentDate = new Date();
                            var formattedDate = currentDate.getDate() + ' ' + currentDate.toLocaleString('en-us', { month: 'long' });
                            var currentTime = currentDate.toLocaleTimeString();
                            document.getElementById('pickupDate8').value = formattedDate;
                            document.getElementById('pickupTime8').value = currentTime;

                            // Submit the form
                            document.getElementById('carForm16').submit();
                        } else {
                            alert("Address not found");
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching address:', error);
                        alert('Error fetching location. Please try again later.');
                    });
            }, function(error) {
                console.error('Error getting user location:', error);
                alert('Error getting user location. Please try again later or check your browser settings.');
            });
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }
</script>
            <!-- Card item END -->

            <!-- Card item START -->
<div class="col-6 col-sm-4 col-lg-3 col-xl-2">
    <div class="card bg-transparent text-center p-1 h-100">
        <!-- Image -->
        <form id="carForm17" method="POST" action="cab-list.php">
            <div class="nav nav-pills mb-3 tabmain" id="pills-tab" role="tablist" style="display:none;">
                <div class="form-check form-check-inline active tabs" id="cab2-one-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-one-way" role="tab" aria-controls="cab2-one-way" aria-selected="true">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio1" value="Oneway" checked onclick="showDiv('cab2-one-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio1">One Way</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs" id="cab2-round-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-round-way" role="tab" aria-controls="cab2-round-way" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio2" value="RoundTrip" onclick="showDiv('cab2-round-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio2">Round Trip</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline" id="cab2-airport-from-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-from" role="tab" aria-controls="cab2-airport-from" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio3" value="AirportFrom" onclick="showDiv('cab2-airport-from')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio3">Airport From</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-airport-to-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-to" role="tab" aria-controls="cab2-airport-to" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio4" value="AirportTo" onclick="showDiv('cab2-airport-to')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio4">Airport To</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-hourly-tab" data-bs-toggle="pill" data-bs-target="#cab2-hourly" role="tab" aria-controls="cab2-hourly" aria-selected="false">
                                                                                                        <input class=" form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio5" value="Hourly" onclick="showDiv('cab2-hourly')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio5">Hourly</label>
                                                                                                </div>
            </div>
            <button type="button" class="card rounded-3 m-0" id="cabLink9" onclick="updatePickupLocation6()">
                <!-- Image -->
                <img src="assets/images/category/hotel/nearby/09.jpg" class="rounded-circle" alt="">
                <div class="card-body p-0 pt-3">
                    <h4 class="city fs-6 m-0 fw-bold">
                        <span class="locationName" name='onewaypickup9' id="onewaypick9" style="display:none"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <span class="locationName" name='onewaydrop9' id="onewaydrop9">Chennai</span>
                    </h4>
                </div>
                <!-- Hidden input fields -->
                <input type="hidden" name="onewaypickup" id="onewaypick_hidden9">
                <input type="hidden" name="onewaydrop" id="onewaydrop_hidden9" value="Chennai, Tamil Nadu, India">
                <input type="hidden" name="onewaydate" id="pickupDate9" >
                <input type="hidden" name="onewaytime" id="pickupTime9">
            </button>
        </form>
    </div>
</div>

<script>
    // Function to update pickup location with the user's correct address
    function updatePickupLocation6() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var latitude = position.coords.latitude;
                var longitude = position.coords.longitude;

                // Call a geocoding service API to get address details from latitude and longitude
                var apiKey = 'AIzaSyCz0QKP5dW8_G7GOgN7vH8EwelZer8vb_M';
                var apiUrl = `https://maps.googleapis.com/maps/api/geocode/json?latlng=${latitude},${longitude}&key=${apiKey}`;

                // Fetch address details
                fetch(apiUrl)
                    .then(response => response.json())
                    .then(data => {
                        if (data.results && data.results.length > 0) {
                            var addressComponents = data.results[0].address_components;
                            var village, state, country;

                            // Extract village, state, and country names from address components
                            addressComponents.forEach(component => {
                                if (component.types.includes('locality')) {
                                    village = component.long_name;
                                } else if (component.types.includes('administrative_area_level_1')) {
                                    state = component.long_name;
                                } else if (component.types.includes('country')) {
                                    country = component.long_name;
                                }
                            });

                            // Combine village, state, and country names
                            var address = `${village}, ${state}, ${country}`;

                            // Update the pickup input field with the fetched address
                            document.getElementById('onewaypick9').innerText = address;
                            document.getElementById('onewaypick_hidden9').value = address;

                            // Set the current date and time
                           var currentDate = new Date();
                            var formattedDate = currentDate.getDate() + ' ' + currentDate.toLocaleString('en-us', { month: 'long' });
                            var currentTime = currentDate.toLocaleTimeString();
                            document.getElementById('pickupDate9').value = formattedDate;
                            document.getElementById('pickupTime9').value = currentTime;

                            // Submit the form
                            document.getElementById('carForm17').submit();
                        } else {
                            alert("Address not found");
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching address:', error);
                        alert('Error fetching location. Please try again later.');
                    });
            }, function(error) {
                console.error('Error getting user location:', error);
                alert('Error getting user location. Please try again later or check your browser settings.');
            });
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }
</script>
            <!-- Card item END -->

            <!-- Card item START -->
<div class="col-6 col-sm-4 col-lg-3 col-xl-2">
    <div class="card bg-transparent text-center p-1 h-100">
        <!-- Image -->
        <form id="carForm18" method="POST" action="cab-list.php">
            <div class="nav nav-pills mb-3 tabmain" id="pills-tab" role="tablist" style="display:none;">
                <div class="form-check form-check-inline active tabs" id="cab2-one-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-one-way" role="tab" aria-controls="cab2-one-way" aria-selected="true">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio1" value="Oneway" checked onclick="showDiv('cab2-one-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio1">One Way</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs" id="cab2-round-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-round-way" role="tab" aria-controls="cab2-round-way" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio2" value="RoundTrip" onclick="showDiv('cab2-round-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio2">Round Trip</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline" id="cab2-airport-from-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-from" role="tab" aria-controls="cab2-airport-from" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio3" value="AirportFrom" onclick="showDiv('cab2-airport-from')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio3">Airport From</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-airport-to-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-to" role="tab" aria-controls="cab2-airport-to" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio4" value="AirportTo" onclick="showDiv('cab2-airport-to')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio4">Airport To</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-hourly-tab" data-bs-toggle="pill" data-bs-target="#cab2-hourly" role="tab" aria-controls="cab2-hourly" aria-selected="false">
                                                                                                        <input class=" form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio5" value="Hourly" onclick="showDiv('cab2-hourly')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio5">Hourly</label>
                                                                                                </div>
            </div>
            <button type="button" class="card rounded-3 m-0" id="cabLink9" onclick="updatePickupLocation7()">
                <!-- Image -->
                <img src="assets/images/category/hotel/nearby/10.jpg" class="rounded-circle" alt="">
                <div class="card-body p-0 pt-3">
                    <h4 class="city fs-6 m-0 fw-bold">
                        <span class="locationName" name='onewaypickup10' id="onewaypick10" style="display:none"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <span class="locationName" name='onewaydrop10' id="onewaydrop10">Hariyana</span>
                    </h4>
                </div>
                <!-- Hidden input fields -->
                <input type="hidden" name="onewaypickup" id="onewaypick_hidden10">
                <input type="hidden" name="onewaydrop" id="onewaydrop_hidden10" value="Hariyana, Uttar Pradesh, India">
                <input type="hidden" name="onewaydate" id="pickupDate10">
                <input type="hidden" name="onewaytime" id="pickupTime10" >
            </button>
        </form>
    </div>
</div>

<script>
    // Function to update pickup location with the user's correct address
    function updatePickupLocation7() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var latitude = position.coords.latitude;
                var longitude = position.coords.longitude;

                // Call a geocoding service API to get address details from latitude and longitude
                var apiKey = 'AIzaSyCz0QKP5dW8_G7GOgN7vH8EwelZer8vb_M';
                var apiUrl = `https://maps.googleapis.com/maps/api/geocode/json?latlng=${latitude},${longitude}&key=${apiKey}`;

                // Fetch address details
                fetch(apiUrl)
                    .then(response => response.json())
                    .then(data => {
                        if (data.results && data.results.length > 0) {
                            var addressComponents = data.results[0].address_components;
                            var village, state, country;

                            // Extract village, state, and country names from address components
                            addressComponents.forEach(component => {
                                if (component.types.includes('locality')) {
                                    village = component.long_name;
                                } else if (component.types.includes('administrative_area_level_1')) {
                                    state = component.long_name;
                                } else if (component.types.includes('country')) {
                                    country = component.long_name;
                                }
                            });

                            // Combine village, state, and country names
                            var address = `${village}, ${state}, ${country}`;

                            // Update the pickup input field with the fetched address
                            document.getElementById('onewaypick10').innerText = address;
                            document.getElementById('onewaypick_hidden10').value = address;

                            // Set the current date and time
                            var currentDate = new Date();
                            var formattedDate = currentDate.getDate() + ' ' + currentDate.toLocaleString('en-us', { month: 'long' });
                            var currentTime = currentDate.toLocaleTimeString();
                            document.getElementById('pickupDate10').value = formattedDate;
                            document.getElementById('pickupTime10').value = currentTime;

                            // Submit the form
                            document.getElementById('carForm18').submit();
                        } else {
                            alert("Address not found");
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching address:', error);
                        alert('Error fetching location. Please try again later.');
                    });
            }, function(error) {
                console.error('Error getting user location:', error);
                alert('Error getting user location. Please try again later or check your browser settings.');
            });
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }
</script>
            <!-- Card item END -->

            <!-- Card item START -->
<div class="col-6 col-sm-4 col-lg-3 col-xl-2">
    <div class="card bg-transparent text-center p-1 h-100">
        <!-- Image -->
        <form id="carForm19" method="POST" action="cab-list.php">
            <div class="nav nav-pills mb-3 tabmain" id="pills-tab" role="tablist" style="display:none;">
                <div class="form-check form-check-inline active tabs" id="cab2-one-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-one-way" role="tab" aria-controls="cab2-one-way" aria-selected="true">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio1" value="Oneway" checked onclick="showDiv('cab2-one-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio1">One Way</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs" id="cab2-round-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-round-way" role="tab" aria-controls="cab2-round-way" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio2" value="RoundTrip" onclick="showDiv('cab2-round-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio2">Round Trip</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline" id="cab2-airport-from-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-from" role="tab" aria-controls="cab2-airport-from" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio3" value="AirportFrom" onclick="showDiv('cab2-airport-from')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio3">Airport From</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-airport-to-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-to" role="tab" aria-controls="cab2-airport-to" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio4" value="AirportTo" onclick="showDiv('cab2-airport-to')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio4">Airport To</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-hourly-tab" data-bs-toggle="pill" data-bs-target="#cab2-hourly" role="tab" aria-controls="cab2-hourly" aria-selected="false">
                                                                                                        <input class=" form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio5" value="Hourly" onclick="showDiv('cab2-hourly')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio5">Hourly</label>
                                                                                                </div>
            </div>
            <button type="button" class="card rounded-3 m-0" id="cabLink9" onclick="updatePickupLocation8()">
                <!-- Image -->
                <img src="assets/images/category/hotel/nearby/11.jpg" class="rounded-circle" alt="">
                <div class="card-body p-0 pt-3">
                    <h4 class="city fs-6 m-0 fw-bold">
                        <span class="locationName" name='onewaypickup11' id="onewaypick11" style="display:none"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <span class="locationName" name='onewaydrop11' id="onewaydrop11">Jaipur</span>
                    </h4>
                </div>
                <!-- Hidden input fields -->
                <input type="hidden" name="onewaypickup" id="onewaypick_hidden11">
                <input type="hidden" name="onewaydrop" id="onewaydrop_hidden11" value="Jaipur, Rajasthan, India">
                <input type="hidden" name="onewaydate" id="pickupDate11">
                <input type="hidden" name="onewaytime" id="pickupTime11">
            </button>
        </form>
    </div>
</div>

<script>
    // Function to update pickup location with the user's correct address
    function updatePickupLocation8() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var latitude = position.coords.latitude;
                var longitude = position.coords.longitude;

                // Call a geocoding service API to get address details from latitude and longitude
                var apiKey = 'AIzaSyCz0QKP5dW8_G7GOgN7vH8EwelZer8vb_M';
                var apiUrl = `https://maps.googleapis.com/maps/api/geocode/json?latlng=${latitude},${longitude}&key=${apiKey}`;

                // Fetch address details
                fetch(apiUrl)
                    .then(response => response.json())
                    .then(data => {
                        if (data.results && data.results.length > 0) {
                            var addressComponents = data.results[0].address_components;
                            var village, state, country;

                            // Extract village, state, and country names from address components
                            addressComponents.forEach(component => {
                                if (component.types.includes('locality')) {
                                    village = component.long_name;
                                } else if (component.types.includes('administrative_area_level_1')) {
                                    state = component.long_name;
                                } else if (component.types.includes('country')) {
                                    country = component.long_name;
                                }
                            });

                            // Combine village, state, and country names
                            var address = `${village}, ${state}, ${country}`;

                            // Update the pickup input field with the fetched address
                            document.getElementById('onewaypick11').innerText = address;
                            document.getElementById('onewaypick_hidden11').value = address;

                            // Set the current date and time
                           var currentDate = new Date();
                            var formattedDate = currentDate.getDate() + ' ' + currentDate.toLocaleString('en-us', { month: 'long' });
                            var currentTime = currentDate.toLocaleTimeString();
                            document.getElementById('pickupDate11').value = formattedDate;
                            document.getElementById('pickupTime11').value = currentTime;

                            // Submit the form
                            document.getElementById('carForm19').submit();
                        } else {
                            alert("Address not found");
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching address:', error);
                        alert('Error fetching location. Please try again later.');
                    });
            }, function(error) {
                console.error('Error getting user location:', error);
                alert('Error getting user location. Please try again later or check your browser settings.');
            });
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }
</script>
            <!-- Card item END -->

            <!-- Card item START -->
<div class="col-6 col-sm-4 col-lg-3 col-xl-2">
    <div class="card bg-transparent text-center p-1 h-100">
        <!-- Image -->
        <form id="carForm20" method="POST" action="cab-list.php">
            <div class="nav nav-pills mb-3 tabmain" id="pills-tab" role="tablist" style="display:none;">
                <div class="form-check form-check-inline active tabs" id="cab2-one-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-one-way" role="tab" aria-controls="cab2-one-way" aria-selected="true">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio1" value="Oneway" checked onclick="showDiv('cab2-one-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio1">One Way</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs" id="cab2-round-way-tab" data-bs-toggle="pill" data-bs-target="#cab2-round-way" role="tab" aria-controls="cab2-round-way" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio2" value="RoundTrip" onclick="showDiv('cab2-round-way')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio2">Round Trip</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline" id="cab2-airport-from-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-from" role="tab" aria-controls="cab2-airport-from" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio3" value="AirportFrom" onclick="showDiv('cab2-airport-from')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio3">Airport From</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-airport-to-tab" data-bs-toggle="pill" data-bs-target="#cab2-airport-to" role="tab" aria-controls="cab2-airport-to" aria-selected="false">
                                                                                                        <input class="form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio4" value="AirportTo" onclick="showDiv('cab2-airport-to')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio4">Airport To</label>
                                                                                                </div>
                                                                                                <div class="form-check form-check-inline tabs2" id="cab2-hourly-tab" data-bs-toggle="pill" data-bs-target="#cab2-hourly" role="tab" aria-controls="cab2-hourly" aria-selected="false">
                                                                                                        <input class=" form-check-input" type="radio" name="inlineRadioOptions" id="cabRadio5" value="Hourly" onclick="showDiv('cab2-hourly')" onchange="showActiveRadioButtonName()">
                                                                                                        <label class="form-check-label" for="cabRadio5">Hourly</label>
                                                                                                </div>
            </div>
            <button type="button" class="card rounded-3 m-0" id="cabLink9" onclick="updatePickupLocation9()">
                <!-- Image -->
                <img src="assets/images/category/hotel/nearby/17.jpg" class="rounded-circle" alt="">
                <div class="card-body p-0 pt-3">
                    <h4 class="city fs-6 m-0 fw-bold">
                        <span class="locationName" name='onewaypickup12' id="onewaypick12" style="display:none"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <span class="locationName" name='onewaydrop12' id="onewaydrop12">Srikalahasti</span>
                    </h4>
                </div>
                <!-- Hidden input fields -->
                <input type="hidden" name="onewaypickup" id="onewaypick_hidden12">
                <input type="hidden" name="onewaydrop" id="onewaydrop_hidden12" value="Srikalahasti, Andhra Pradesh, India">
                <input type="hidden" name="onewaydate" id="pickupDate12" >
                <input type="hidden" name="onewaytime" id="pickupTime12" >
            </button>
        </form>
    </div>
</div>

<script>
    // Function to update pickup location with the user's correct address
    function updatePickupLocation9() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var latitude = position.coords.latitude;
                var longitude = position.coords.longitude;

                // Call a geocoding service API to get address details from latitude and longitude
                var apiKey = 'AIzaSyCz0QKP5dW8_G7GOgN7vH8EwelZer8vb_M';
                var apiUrl = `https://maps.googleapis.com/maps/api/geocode/json?latlng=${latitude},${longitude}&key=${apiKey}`;

                // Fetch address details
                fetch(apiUrl)
                    .then(response => response.json())
                    .then(data => {
                        if (data.results && data.results.length > 0) {
                            var addressComponents = data.results[0].address_components;
                            var village, state, country;

                            // Extract village, state, and country names from address components
                            addressComponents.forEach(component => {
                                if (component.types.includes('locality')) {
                                    village = component.long_name;
                                } else if (component.types.includes('administrative_area_level_1')) {
                                    state = component.long_name;
                                } else if (component.types.includes('country')) {
                                    country = component.long_name;
                                }
                            });

                            // Combine village, state, and country names
                            var address = `${village}, ${state}, ${country}`;

                            // Update the pickup input field with the fetched address
                            document.getElementById('onewaypick12').innerText = address;
                            document.getElementById('onewaypick_hidden12').value = address;

                            // Set the current date and time
                           var currentDate = new Date();
                            var formattedDate = currentDate.getDate() + ' ' + currentDate.toLocaleString('en-us', { month: 'long' });
                            var currentTime = currentDate.toLocaleTimeString();
                            document.getElementById('pickupDate12').value = formattedDate;
                            document.getElementById('pickupTime12').value = currentTime;

                            // Submit the form
                            document.getElementById('carForm20').submit();
                        } else {
                            alert("Address not found");
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching address:', error);
                        alert('Error fetching location. Please try again later.');
                    });
            }, function(error) {
                console.error('Error getting user location:', error);
                alert('Error getting user location. Please try again later or check your browser settings.');
            });
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }
</script>
            <!-- Card item END -->
        </div> <!-- Row END -->
    </div>
</section>