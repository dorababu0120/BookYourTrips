<?php

session_start();
if (!isset($_SESSION['agentemail'])) {
    die('Unauthorized access.');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Agent Add Hotel-Listing | BookYourTrips</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Meta Tags -->
    <meta name="author" content="">
    <meta name="description"
        content="Discover affordable luxury with our unique stay options. Enjoy lavish resorts, spa retreats, exquisite culinary offerings, quick services, and high security. Experience seamless pampering and unmatched safety for an unforgettable holiday.">
    <meta name="keywords" content="Affordable Luxury Stay At Book Your Trips">
    <!-- Dark mode -->
    <script>
        const storedTheme = localStorage.getItem('theme')

        const getPreferredTheme = () => {
            if (storedTheme) {
                return storedTheme
            }
            return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'
        }

        const setTheme = function (theme) {
            if (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                document.documentElement.setAttribute('data-bs-theme', 'dark')
            } else {
                document.documentElement.setAttribute('data-bs-theme', theme)
            }
        }

        setTheme(getPreferredTheme())

        window.addEventListener('DOMContentLoaded', () => {
            var el = document.querySelector('.theme-icon-active');
            if (el != 'undefined' && el != null) {
                const showActiveTheme = theme => {
                    const activeThemeIcon = document.querySelector('.theme-icon-active use')
                    const btnToActive = document.querySelector(`[data-bs-theme-value="${theme}"]`)
                    const svgOfActiveBtn = btnToActive.querySelector('.mode-switch use').getAttribute('href')

                    document.querySelectorAll('[data-bs-theme-value]').forEach(element => {
                        element.classList.remove('active')
                    })

                    btnToActive.classList.add('active')
                    activeThemeIcon.setAttribute('href', svgOfActiveBtn)
                }

                window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                    if (storedTheme !== 'light' || storedTheme !== 'dark') {
                        setTheme(getPreferredTheme())
                    }
                })

                showActiveTheme(getPreferredTheme())

                document.querySelectorAll('[data-bs-theme-value]')
                    .forEach(toggle => {
                        toggle.addEventListener('click', () => {
                            const theme = toggle.getAttribute('data-bs-theme-value')
                            localStorage.setItem('theme', theme)
                            setTheme(theme)
                            showActiveTheme(theme)
                        })
                    })

            }
        })
    </script>
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
    <!-- Favicon -->
    <link rel="shortcut icon" href="../assets/images/image_bookyourtrips_logo.png">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&amp;family=Poppins:wght@400;500;700&amp;display=swap">

    <!-- Plugins CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/vendor/font-awesome/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/choices/css/choices.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/flatpickr/css/flatpickr.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/stepper/css/bs-stepper.min.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/quill/css/quill.snow.css">
    <link rel="stylesheet" type="text/css" href="../assets/vendor/dropzone/css/dropzone.css">

    <!-- Theme CSS -->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <style>
        /* Style for select button */
        .select-btn,
        .services,
        .freeavailabilities {
            display: flex;
            height: 50px;
            align-items: center;
            justify-content: space-between;
            padding: 0 16px;
            border-radius: 8px;
            cursor: pointer;
            background-color: #fff;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }

        .select-btn .btn-text,
        .services .servtxt,
        .freeavailabilities .availtxt {
            font-size: 17px;
            font-weight: 400;
            color: #333;
        }

        .select-btn .arrow-dwn,
        .services .arrow-dwn,
        .freeavailabilities .arrow-dwn {
            display: flex;
            height: 21px;
            width: 21px;
            color: #fff;
            font-size: 14px;
            border-radius: 50%;
            background: #6e93f7;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
        }

        .select-btn.open .arrow-dwn,
        .services.open .arrow-dwn,
        .freeavailabilities.open .arrow-dwn {
            transform: rotate(-180deg);
        }

        /* Style for dropdown list */
        .list-items,
        .services-list,
        .freeavailability-list {
            position: relative;
            margin-top: 15px;
            border-radius: 8px;
            padding: 16px;
            background-color: #fff;
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
            display: none;
        }

        .select-btn.open~.list-items,
        .services.open~.services-list,
        .freeavailabilities.open~.freeavailability-list {
            display: block;
        }

        .list-items .item,
        .services-list .ser,
        .freeavailability-list .freeavail {
            display: flex;
            align-items: center;
            list-style: none;
            height: 50px;
            cursor: pointer;
            transition: 0.3s;
            padding: 0 15px;
            border-radius: 8px;
        }

        .list-items .item:hover,
        .services-list .ser:hover,
        .freeavailability-list .freeavail:hover {
            background-color: #e7edfe;
        }

        .item .item-text,
        .services-list .item-text,
        .freeavailability-list .item-text {
            font-size: 16px;
            font-weight: 400;
            color: #333;
        }

        .item .checkbox,
        .services-list .checkbox,
        .freeavailability-list .checkbox {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 16px;
            width: 16px;
            border-radius: 4px;
            margin-right: 12px;
            border: 1.5px solid #c0c0c0;
            transition: all 0.3s ease-in-out;
        }

        .item.checked .checkbox,
        .services-list .checked .checkbox,
        .freeavailability-list .checked .checkbox {
            background-color: #4070f4;
            border-color: #4070f4;
        }

        .checkbox .check-icon,
        .services-list .check-icon,
        .freeavailability-list .check-icon {
            color: #fff;
            font-size: 11px;
            transform: scale(0);
            transition: all 0.2s ease-in-out;
        }

        .item.checked .check-icon,
        .services-list .checked .check-icon,
        .freeavailability-list .checked .check-icon {
            transform: scale(1);
        }
    </style>

</head>

<body>

    <!-- Header START -->
    <header class="navbar-light header-sticky">
        <!-- Logo Nav START -->
        <?php include "agent-navbar.php" ?>
        <!-- Logo Nav END -->

    </header>
    <!-- Header END -->
    <?php include 'agent-header.php'; ?>
    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- =======================
Page Banner START -->
        <section class="pb-0">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center">
                        <h1 class="fs-2 mb-2">Add New Listing</h1>
                        <p class="mb-0">Praise effects wish change way and any wanted. Lively use looked latter regard
                            had.</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- =======================
Page Banner END -->

        <!-- =======================
Steps START -->
        <section>
            <div class="container">
                <div id="stepper" class="bs-stepper stepper-outline">
                    <!-- Step Buttons START -->
                    <div class="bs-stepper-header" role="tablist">
                        <!-- Step 1 -->
                        <div class="step" data-target="#step-1">
                            <div class="text-center">
                                <button type="button" class="btn btn-link step-trigger mb-0" role="tab"
                                    id="steppertrigger1" aria-controls="step-1">
                                    <span class="bs-stepper-circle">1</span>
                                </button>
                                <h6 class="bs-stepper-label d-none d-md-block">Basic Information</h6>
                            </div>
                        </div>
                        <div class="line"></div>

                        <!-- Step 2 -->
                        <div class="step" data-target="#step-2">
                            <div class="text-center">
                                <button type="button" class="btn btn-link step-trigger mb-0" role="tab"
                                    id="steppertrigger2" aria-controls="step-2">
                                    <span class="bs-stepper-circle">2</span>
                                </button>
                                <h6 class="bs-stepper-label d-none d-md-block">Detailed Information</h6>
                            </div>
                        </div>
                        <div class="line"></div>

                        <!-- Step 3 -->
                        <div class="step" data-target="#step-3">
                            <div class="text-center">
                                <button type="button" class="btn btn-link step-trigger mb-0" role="tab"
                                    id="steppertrigger3" aria-controls="step-3">
                                    <span class="bs-stepper-circle">3</span>
                                </button>
                                <h6 class="bs-stepper-label d-none d-md-block">Price & Policy</h6>
                            </div>
                        </div>
                    </div>
                    <!-- Step Buttons END -->

                    <!-- Step content START -->
                    <div class="bs-stepper-content p-0 pt-4 pt-md-5">
                        <div class="row g-4">

                            <!-- Main content START -->
                            <div class="col-12">
                                <form onsubmit="return false" id="myForm" enctype="multipart/form-data">

                                    <!-- Step 1 content START -->
                                    <div id="step-1" role="tabpanel" class="content fade"
                                        aria-labelledby="steppertrigger1">
                                        <div class="vstack gap-4">
                                            <!-- Title -->
                                            <h4 class="mb-0">Basic Information</h4>

                                            <!-- Listing category START -->
                                            <div class="card shadow">
                                                <!-- Card header -->
                                                <div class="card-header border-bottom">
                                                    <!-- Title -->
                                                    <h5 class="mb-0">Choose Listing Category</h5>
                                                </div>

                                                <!-- Card body START -->
                                                <div class="card-body">
                                                    <div class="row g-4">
                                                        <!-- Choose type -->
                                                        <div class="col-12">
                                                            <label class="form-label">Choose listing type *</label>
                                                            <select class="form-select js-choice" name="hoteltype">
                                                                <option value="" disable selected>Select type</option>
                                                                <option class="Hotel" name="booking">Hotel</option>
                                                                <!-- <option value="Villa" name="villa">Villa</option> -->
                                                                <option value="Farm House" name="farmhouse">Farm house
                                                                </option>
                                                                <option value="Resort" name="resort">Resort</option>

                                                            </select>
                                                            <!-- <small>Hotel: Professional hospitality businesses that usually have a unique style or theme defining their brand and decor</small> -->
                                                        </div>

                                                        <!-- Listing Name -->
                                                        <div class="col-12">
                                                            <label class="form-label">Listing name *</label>
                                                            <input class="form-control" type="text"
                                                                placeholder="Enter place name" name="hotelname">
                                                            <!-- <small>A catchy name usually includes: House name - Room name - A tourist destination</small> -->
                                                        </div>

                                                        <!-- listing type -->
                                                        <!-- <div class="col-12">
                                                        <label class="form-label">Is your listing set as a personal or guest use *</label>
                                                        <div class="d-sm-flex">

                                                            <div class="form-check radio-bg-light me-4">
                                                                <input class="form-check-input" type="radio" name="flexRadioDefault_usage" id="flexRadioDefault1"  value="Entire Place">
                                                                <label class="form-check-label" for="flexRadioDefault1">
                                                                    Entire Place
                                                                </label>
                                                            </div>

                                                            <div class="form-check radio-bg-light me-4">
                                                                <input class="form-check-input" type="radio" name="flexRadioDefault_usage" id="flexRadioDefault2"  value="For Guest">
                                                                <label class="form-check-label" for="flexRadioDefault2">
                                                                    For Guest
                                                                </label>
                                                            </div>

                                                            <div class="form-check radio-bg-light">
                                                                <input class="form-check-input" type="radio" name="flexRadioDefault_usage" id="flexRadioDefault3" value="For Personal">
                                                                <label class="form-check-label" for="flexRadioDefault3">
                                                                    For Personal
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div> -->

                                                        <!-- Short description -->
                                                        <div class="col-12">
                                                            <label class="form-label">Short description *</label>
                                                            <textarea class="form-control" rows="2"
                                                                placeholder="Enter keywords" name="shrtdesc"></textarea>
                                                        </div>
                                                        <div class="col-12">
                                                            <label class="form-label">Advantages *</label>
                                                            <textarea class="form-control" rows="2"
                                                                placeholder="Enter advantages seperated by comma"
                                                                name="advantages"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Card body END -->
                                            </div>
                                            <!-- Listing category END -->

                                            <!-- Listing location START -->
                                            <div class="card shadow">
                                                <!-- Card header -->
                                                <div class="card-header border-bottom">
                                                    <h5 class="mb-0">Listing Location</h5>
                                                </div>

                                                <!-- Card body START -->
                                                <div class="card-body">
                                                    <div class="row g-3">
                                                        <!-- Country type -->
                                                        <div class="col-md-6">
                                                            <label class="form-label">Country/Region *</label>
                                                            <select class="form-select js-choice" name="country">
                                                                <option value="">Select Country</option>
                                                                <option value="India">India</option>

                                                            </select>
                                                        </div>

                                                        <!-- State -->
                                                        <div class="col-md-6">
                                                            <label class="form-label">State *</label>
                                                            <select class="form-select js-choice"
                                                                data-search-enabled="true" name="state">
                                                                <option value="">Select state</option>
                                                                <option value="Andhra Pradesh">Andhra Pradesh</option>
                                                                <option value="Telangana">Telangana</option>


                                                            </select>
                                                        </div>

                                                        <!-- City -->
                                                        <div class="col-md-6">
                                                            <label class="form-label">City *</label>
                                                            <input class="form-control" type="text"
                                                                placeholder="Enter city" name="city">
                                                        </div>

                                                        <!-- Postal number -->
                                                        <div class="col-md-6">
                                                            <label class="form-label">Postal number *</label>
                                                            <input class="form-control" type="number"
                                                                placeholder="Enter postal number" name="pin">
                                                        </div>

                                                        <!-- Street -->
                                                        <div class="col-12">
                                                            <label class="form-label">Street *</label>
                                                            <input class="form-control" type="text"
                                                                placeholder="Enter street" name="street">
                                                        </div>

                                                        <!-- Latitude -->
                                                        <div class="col-md-6">
                                                            <label class="form-label">Latitude *</label>
                                                            <input class="form-control" type="number"
                                                                placeholder="Enter latitude" name="latitude">
                                                        </div>

                                                        <!-- Longitude -->
                                                        <div class="col-md-6">
                                                            <label class="form-label">Longitude *</label>
                                                            <input class="form-control" type="number"
                                                                placeholder="Enter longitude" name="longitude">
                                                        </div>

                                                        <!-- Detailed address -->
                                                        <div class="col-12">
                                                            <iframe class="w-100 h-300px grayscale rounded"
                                                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.9663095343008!2d-74.00425878428698!3d40.74076684379132!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259bf5c1654f3%3A0xc80f9cfce5383d5d!2sGoogle!5e0!3m2!1sen!2sin!4v1586000412513!5m2!1sen!2sin"
                                                                height="500" style="border:0;" aria-hidden="false"
                                                                tabindex="0"></iframe>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Card body END -->
                                            </div>
                                            <!-- Listing location END -->

                                            <!-- Upload image START -->
                                            <div class="card shadow">
                                                <!-- Card header -->
                                                <div class="card-header border-bottom">
                                                    <!-- Title -->
                                                    <h5 class="mb-0">Upload Images</h5>
                                                </div>

                                                <!-- Card body START -->
                                                <div class="card-body">
                                                    <div class="row g-3">
                                                        <!-- Thumbnail image -->
                                                        <div class="col-12">
                                                            <label class="form-label">Upload thumbnail image *</label>
                                                            <input class="form-control" type="file" name="hotelimg[]"
                                                                id="image" accept="image/gif, image/jpeg, image/png "
                                                                multiple>
                                                            <p class="small mb-0 mt-2"><b>Note:</b> Only JPG, JPEG, and
                                                                PNG.
                                                                Our suggested dimensions are 600px * 450px. The larger
                                                                image
                                                                will be cropped to 4:3 to fit our thumbnails/previews.
                                                            </p>
                                                        </div>

                                                        <!-- Image Gallery -->
                                                        <!-- <div class="col-12">
                                                        <label class="form-label">Upload image gallery *</label>
                                                        <div class="dropzone dropzone-custom" data-dropzone='{"maxFiles": 5, "addRemoveLinks": false}'>
                                                            <div class="dz-message needsclick">
                                                                <i class="bi bi-upload display-3"></i>
                                                                <p>Drop files here or click to upload.</p>
                                                            </div>
                                                            <div class="dz-preview row g-4">
                                                                <div class="col-xl-2 col-md-4 col-sm-6">
                                                                    <div class="card p-2 mb-0 shadow-none border position-relative h-100">
                                                                        // Image
                                                                        <img data-dz-thumbnail src="#" class="rounded bg-light" alt="">
                                                                     //info
                                                                        <div class="mt-2">
                                                                            <a href="javascript:void(0);" class="text-body-secondary fw-bold" data-dz-name></a>
                                                                            <p class="mb-0 small" data-dz-size></p>
                                                                        </div>
                                                                     // Close btn
                                                                        <div class="position-absolute top-0 start-100 translate-middle">
                                                                            <a href="#!" class="btn btn-danger rounded-circle icon-sm p-0" data-dz-remove>
                                                                                <i class="fas fa-times"></i>
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <p class="small mb-0 mt-2"><b>Note:</b> Only JPG, JPEG, and PNG. Our suggested dimensions are 600px * 450px. The larger image will be cropped to 4:3 to fit our thumbnails/previews.</p>
                                                    </div> -->
                                                    </div>
                                                </div>
                                                <!-- Card body END -->
                                            </div>
                                            <!-- Upload image END -->

                                            <!-- Step 1 button -->
                                            <div class="text-end">
                                                <button type="button" class="btn btn-primary mb-0"
                                                    onclick="validateStep1()">Next</button>
                                                <button type="button" class="d-none next-btn"
                                                    id="hidden-next-1">Next</button>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Step 1 content END -->

                                    <!-- Step 2 content START -->
                                    <div id="step-2" role="tabpanel" class="content fade"
                                        aria-labelledby="steppertrigger2">
                                        <div class="vstack gap-4">
                                            <!-- Title -->
                                            <h4 class="mb-0">Detailed Information</h4>

                                            <!-- Overview START -->
                                            <div class="card shadow">
                                                <!-- Card header -->
                                                <div class="card-header border-bottom">
                                                    <h5 class="mb-0">Overview</h5>
                                                </div>

                                                <!-- Card body START -->
                                                <div class="card-body">
                                                    <div class="row g-4">
                                                        <!-- Select Amenities -->
                                                        <div class="col-12">
                                                            <label class="form-label">Select Amenities *</label>
                                                            <select
                                                                class="form-select js-choice border-0 z-index-9 bg-transparent"
                                                                multiple="multiple" aria-label=".form-select-sm"
                                                                data-max-item-count="15" data-remove-item-button="true"
                                                                name="htlamenities[]">
                                                                <option value="">Select amenities</option>
                                                                <option value="Swimming pool">Swimming pool</option>
                                                                <option value="Spa">Spa</option>
                                                                <option value="Kid's play area">Kid's play area</option>
                                                                <option value="Gym">Gym</option>
                                                                <option value="Bar">Bar</option>
                                                                <option value="Air Conditioning">Air Conditioning
                                                                </option>
                                                                <option value="Lift">Lift</option>
                                                                <option value="Bonfire">Bonfire</option>
                                                            </select>
                                                            <!-- <small>Maximum of 14 keywords. Keywords should all be in lowercase and separated by commas. e.g. javascript, react, marketing</small> -->
                                                        </div>
                                                        <div class="col-12">
                                                            <label class="form-label">Select Services *</label>
                                                            <select
                                                                class="form-select js-choice border-0 z-index-9 bg-transparent"
                                                                multiple="multiple" aria-label=".form-select-sm"
                                                                data-max-item-count="15" data-remove-item-button="true"
                                                                name="htlservices[]">
                                                                <option value="">Select Services</option>
                                                                <option value="Dry Cleaning">Dry cleaning</option>
                                                                <option value="Room Service">Room Service</option>
                                                                <option value="Special Service">Special service</option>
                                                                <option value="Gym">Gym</option>
                                                                <option value="Ironing Service">Ironing Service</option>
                                                                <option value="Concierge">Concierge</option>
                                                                <option value="Secrete Smoking Area">Secrete smoking
                                                                    area
                                                                </option>
                                                                <option value="Waiting Area">Waiting Area</option>

                                                            </select>
                                                            <!-- <small>Maximum of 14 keywords. Keywords should all be in lowercase and separated by commas. e.g. javascript, react, marketing</small> -->
                                                        </div>
                                                        <div class="col-12">
                                                            <label class="form-label">Select Free Complimentary
                                                                *</label>
                                                            <select
                                                                class="form-select js-choice border-0 z-index-9 bg-transparent"
                                                                multiple="multiple" aria-label=".form-select-sm"
                                                                data-max-item-count="15" data-remove-item-button="true"
                                                                name="htlcomplimentary[]">
                                                                <option value="">Select Free Complimentary</option>
                                                                <option value="Free Breakfast Included">Free Breakfast
                                                                    Included
                                                                </option>
                                                                <option value="Free Cancellation Available">Free
                                                                    Cancellation Available
                                                                </option>
                                                                <option value="Pay At Hotel Available">Pay At Hotel
                                                                    Available
                                                                </option>


                                                            </select>
                                                            <!-- <small>Maximum of 14 keywords. Keywords should all be in lowercase and separated by commas. e.g. javascript, react, marketing</small> -->
                                                        </div>
                                                    </div>
                                                    <!-- Descriptions -->
                                                    <div class="col-12 mt-4">


                                                        <div class="col-12">
                                                            <label class="form-label">Detail description *</label>
                                                            <textarea class="form-control" rows="12"
                                                                placeholder="Enter keywords"
                                                                name="detaildesc"></textarea>
                                                        </div>
                                                    </div>

                                                </div>
                                                <!-- Card body END -->
                                            </div>
                                            <!-- Overview END -->

                                            <!-- Size of listing START -->
                                            <div class="card shadow">
                                                <!-- Card header -->
                                                <div class="card-header border-bottom">
                                                    <h5 class="mb-0">Size Of Your Listing</h5>
                                                </div>

                                                <!-- Card body START -->
                                                <div class="card-body">
                                                    <div class="row g-4">
                                                        <!-- Total Floor -->
                                                        <div class="col-md-4">
                                                            <label class="form-label">Total Floors *</label>
                                                            <input type="number" class="form-control"
                                                                placeholder="Enter total floors" name="totalfloors">
                                                        </div>

                                                        <!-- Total Floor -->
                                                        <div class="col-md-4">
                                                            <label class="form-label">Total Rooms *</label>
                                                            <input type="number" id="total-rooms" class="form-control"
                                                                placeholder="Enter total rooms" name="totalrooms">
                                                        </div>
                                                        <!-- Room area -->
                                                        <div class="col-md-4">
                                                            <label class="form-label">Room area *</label>
                                                            <input type="number" class="form-control"
                                                                placeholder="Enter area in sq.ft" name="totalarea">
                                                        </div>

                                                    </div>
                                                </div>
                                                <!-- Card body END -->
                                            </div>
                                            <!-- Size of listing END -->

                                            <!-- Room options START -->
                                            <div class="card shadow">
                                                <!-- Card header -->
                                                <div class="card-header border-bottom">
                                                    <h5 class="mb-0">Room Options</h5>
                                                </div>

                                                <!-- Card body START -->
                                                <div class="card-body">
                                                    <div class="row g-4" id="room-container" data-room-index="1">
                                                        <!-- Room name -->
                                                        <div class="col-md-6">
                                                            <label class="form-label">Room no *</label>
                                                            <input type="number" class="form-control"
                                                                placeholder="Enter Room no" name="roomno1">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Room Name *</label>
                                                            <input type="text" class="form-control"
                                                                placeholder="Enter Room Type" name="roomtype1">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Total Rooms *</label>
                                                            <input type="number" class="form-control"
                                                                placeholder="Enter Total rooms" name="totalrooms1">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Floor No *</label>
                                                            <input type="number" class="form-control"
                                                                placeholder="Enter Floor No" name="floorno1">
                                                        </div>

                                                        <!-- First Name -->
                                                        <div class="col-md-6">
                                                            <label class="form-label">Room thumbnail image *</label>
                                                            <input class="form-control" type="file" name="roomimg1[]"
                                                                id="image-2" accept="image/gif, image/jpeg, image/png"
                                                                multiple>
                                                        </div>

                                                        <!-- Room Price -->
                                                        <div class="col-md-6">
                                                            <label class="form-label">Room Price *</label>
                                                            <input type="number" class="form-control"
                                                                placeholder="Enter price" name="roomprice1">
                                                        </div>

                                                        <!-- Discount -->
                                                        <div class="col-md-6">
                                                            <label class="form-label">Discount *</label>
                                                            <input type="number" class="form-control"
                                                                placeholder="Enter discount" name="roomdisc1">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Tax*</label>
                                                            <input type="number" class="form-control"
                                                                placeholder="Enter tax" name="tax1">
                                                        </div>

                                                        <!-- Additional info -->
                                                        <div class="col-md-6">
                                                            <label class="form-label">Additional info</label>
                                                            <select
                                                                class="form-select  z-index-9 bg-transparent text-secondary"
                                                                name="rmcancellation1">
                                                                <option value="">Select item</option>
                                                                <option>Non Refundable</option>
                                                                <option>Free Cancellation</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6"><label
                                                                class="form-label">Amenities</label>
                                                            <div class="select-btn">
                                                                <span class="btn-text"
                                                                    data-name="selectedamenities1[]">Select
                                                                    Amenities</span>
                                                                <span class="arrow-dwn">
                                                                    <i class="fa-solid fa-chevron-down"></i>
                                                                </span>
                                                            </div>
                                                            <ul class="list-items">
                                                                <li class="item" data-value="Swimming pool">
                                                                    <span class="checkbox">
                                                                        <i class="fa-solid fa-check check-icon"></i>
                                                                    </span>
                                                                    <span class="item-text">Swimming pool</span>
                                                                </li>
                                                                <li class="item" data-value="Spa">
                                                                    <span class="checkbox">
                                                                        <i class="fa-solid fa-check check-icon"></i>
                                                                    </span>
                                                                    <span class="item-text">Spa</span>
                                                                </li>
                                                                <li class="item" data-value="Kid's play area">
                                                                    <span class="checkbox">
                                                                        <i class="fa-solid fa-check check-icon"></i>
                                                                    </span>
                                                                    <span class="item-text">Kid's play area</span>
                                                                </li>
                                                                <li class="item" data-value="Gym">
                                                                    <span class="checkbox">
                                                                        <i class="fa-solid fa-check check-icon"></i>
                                                                    </span>
                                                                    <span class="item-text">Gym</span>
                                                                </li>
                                                                <li class="item" data-value="Bar">
                                                                    <span class="checkbox">
                                                                        <i class="fa-solid fa-check check-icon"></i>
                                                                    </span>
                                                                    <span class="item-text">Bar</span>
                                                                </li>
                                                                <li class="item" data-value="Bonfire">
                                                                    <span class="checkbox">
                                                                        <i class="fa-solid fa-check check-icon"></i>
                                                                    </span>
                                                                    <span class="item-text">Bonfire</span>
                                                                </li>
                                                            </ul>
                                                            <input type="hidden" name="selectedamenities1[]">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Services</label>
                                                            <div class="services">
                                                                <span class=" servtxt"
                                                                    data-name="selectedservices1[]">Select
                                                                    Services</span>
                                                                <span class="arrow-dwn">
                                                                    <i class="fa-solid fa-chevron-down"></i>
                                                                </span>
                                                            </div>
                                                            <ul class="services-list">
                                                                <li class="ser" data-value="Special service">
                                                                    <span class="checkbox">
                                                                        <i class="fa-solid fa-check check-icon"></i>
                                                                    </span>
                                                                    <span class="item-text">Special service</span>
                                                                </li>
                                                                <li class="ser" data-value="Dry cleaning">
                                                                    <span class="checkbox">
                                                                        <i class="fa-solid fa-check check-icon"></i>
                                                                    </span>
                                                                    <span class="item-text">Dry cleaning</span>
                                                                </li>
                                                                <li class=" ser" data-value="Room Service">
                                                                    <span class="checkbox">
                                                                        <i class="fa-solid fa-check check-icon"></i>
                                                                    </span>
                                                                    <span class="item-text">Room Service</span>
                                                                </li>
                                                                <li class="ser" data-value="Concierge">
                                                                    <span class="checkbox">
                                                                        <i class="fa-solid fa-check check-icon"></i>
                                                                    </span>
                                                                    <span class="item-text">Concierge</span>
                                                                </li>
                                                                <li class="ser" data-value="Secrete smoking area">
                                                                    <span class="checkbox">
                                                                        <i class="fa-solid fa-check check-icon"></i>
                                                                    </span>
                                                                    <span class="item-text">Secrete smoking area</span>
                                                                </li>
                                                                <li class="ser" data-value="Waiting Area">
                                                                    <span class="checkbox">
                                                                        <i class="fa-solid fa-check check-icon"></i>
                                                                    </span>
                                                                    <span class="item-text">Waiting Area</span>
                                                                </li>
                                                            </ul>
                                                            <input type="hidden" name="selectedservices1[]">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Availabities</label>
                                                            <div class="freeavailabilities">
                                                                <span class="availtxt"
                                                                    data-name="selectedfreeavailabilities1[]">Select
                                                                    Free Availabilities</span>
                                                                <span class="arrow-dwn">
                                                                    <i class="fa-solid fa-chevron-down"></i>
                                                                </span>
                                                            </div>
                                                            <ul class="freeavailability-list">

                                                                <li class="freeavail"
                                                                    data-value="Free Cancellation Available">
                                                                    <span class="checkbox">
                                                                        <i class="fa-solid fa-check check-icon"></i>
                                                                    </span>
                                                                    <span class="item-text">Free Cancellation
                                                                        Available</span>
                                                                </li>
                                                                <li class="freeavail"
                                                                    data-value="Free Breakfast Included">
                                                                    <span class="checkbox">
                                                                        <i class="fa-solid fa-check check-icon"></i>
                                                                    </span>
                                                                    <span class="item-text">Free Breakfast
                                                                        Included</span>
                                                                </li>
                                                                <li class="freeavail"
                                                                    data-value="Pay At Hotel Available">
                                                                    <span class="checkbox">
                                                                        <i class="fa-solid fa-check check-icon"></i>
                                                                    </span>
                                                                    <span class="item-text">Pay At Hotel
                                                                        Available</span>
                                                                </li>

                                                            </ul>
                                                            <input type="hidden" name="selectedfreeavailabilities1[]">
                                                        </div>


                                                        <div class="col-md-6">
                                                            <label class="form-label">Room Description *</label>
                                                            <textarea class="form-control"
                                                                placeholder="Enter room discription"
                                                                name="roomdescription1"> </textarea>
                                                        </div>

                                                        <div class="col-12 mt-4">
                                                            <button type="button"
                                                                class="btn btn-primary add-room small-btn">
                                                                Add New Room
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Card body END -->
                                            </div>



                                            <script>
                                                document.addEventListener('change', function (event) {
                                                    const target = event.target;
                                                    if (target && (target.id === 'image' || target.id === 'image-2' || target.id === 'image3')) {
                                                        validateFiles(target);
                                                    }
                                                });

                                                function validateFiles(inputElement) {
                                                    const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                                                    const files = inputElement.files;
                                                    const errorMsg = document.createElement('p');
                                                    errorMsg.style.color = 'red';
                                                    errorMsg.className = 'fileError'; // Changed to className to handle multiple inputs

                                                    // Remove previous error message if it exists for this input
                                                    const prevErrorMsg = inputElement.parentNode.querySelector('.fileError');
                                                    if (prevErrorMsg) {
                                                        prevErrorMsg.remove();
                                                    }

                                                    // Validate file types for all inputs
                                                    for (let i = 0; i < files.length; i++) {
                                                        if (!allowedTypes.includes(files[i].type)) {
                                                            errorMsg.innerText = 'Only JPG, JPEG, and PNG files are allowed.';
                                                            inputElement.parentNode.appendChild(errorMsg); // Append error message to parent element
                                                            inputElement.value = ''; // Clear the input value
                                                            return; // Return to prevent further execution
                                                        }
                                                    }

                                                    // Check if at least 1 image is uploaded
                                                    if (files.length < 1) {
                                                        errorMsg.innerText = 'Please upload at least 1 image.';
                                                        inputElement.parentNode.appendChild(errorMsg); // Append error message to parent element
                                                        inputElement.value = ''; // Clear the input value
                                                        return; // Return to prevent further execution
                                                    }
                                                }
                                            </script>


                                            <script>
                                                document.addEventListener("DOMContentLoaded", function () {
                                                    let roomCounter = 2; // Counter for unique identifiers
                                                    let totalRooms = 1;  // Initial number of rooms
                                                    const addRoomButton = document.querySelector('.add-room');
                                                    const totalRoomsInput = document.querySelector('#total-rooms'); // Input field for total rooms

                                                    // Function to check if the Add Room button should be displayed
                                                    function updateAddRoomButtonVisibility() {
                                                        const desiredTotalRooms = parseInt(totalRoomsInput.value) || 0;
                                                        if (totalRooms >= desiredTotalRooms) {
                                                            addRoomButton.style.display = 'none';
                                                        } else {
                                                            addRoomButton.style.display = 'block';
                                                        }
                                                    }

                                                    totalRoomsInput.addEventListener('input', function () {
                                                        updateAddRoomButtonVisibility();
                                                    });

                                                    addRoomButton.addEventListener('click', function (event) {
                                                        event.preventDefault();

                                                        const desiredTotalRooms = parseInt(totalRoomsInput.value) || 0;
                                                        if (totalRooms >= desiredTotalRooms) {
                                                            return;
                                                        }

                                                        let roomContainer = document.querySelector('#room-container');
                                                        let newRoomTemplate = document.querySelector('#new-room-template').innerHTML;
                                                        let newRoom = document.createElement('div');
                                                        newRoom.classList.add('room');
                                                        newRoom.setAttribute('data-room-index', roomCounter);

                                                        newRoom.innerHTML = newRoomTemplate;
                                                        
                                                        // Update the name attributes for the new room
                                                        newRoom.querySelectorAll('[name]').forEach(function (element) {
                                                            let name = element.getAttribute('name');
                                                            if (!name) return;

                                                            let newName;
                                                            if (name.includes('[]')) {
                                                                newName = name.replace('[]', roomCounter + '[]');
                                                            } else {
                                                                newName = name + roomCounter;
                                                            }
                                                            element.setAttribute('name', newName);
                                                            console.log(`Generated name attribute for ${element.tagName}: ${newName}`);
                                                        });

                                                        // Update the data-name attribute for the amenities, services, and availabilities dropdowns
                                                        newRoom.querySelectorAll('[data-name]').forEach(function (element) {
                                                            let dataName = element.getAttribute('data-name');
                                                            if (!dataName) return;

                                                            let newDataName = dataName.replace('selectedamenities', 'selectedamenities' + roomCounter)
                                                                .replace('selectedservices', 'selectedservices' + roomCounter)
                                                                .replace('selectedfreeavailabilities', 'selectedfreeavailabilities' + roomCounter);
                                                            element.setAttribute('data-name', newDataName);
                                                            console.log(`Generated data-name attribute for ${element.tagName}: ${newDataName}`);
                                                        });

                                                        roomContainer.appendChild(newRoom);

                                                        // Reinitialize the event listeners for the new dropdown
                                                        initializeDropdowns(newRoom);
                                                        roomCounter++;
                                                        totalRooms++;
                                                        // Sync global totalrooms if user hasn't set it yet or it's lower
                                                        if (parseInt(totalRoomsInput.value) < totalRooms) {
                                                            totalRoomsInput.value = totalRooms;
                                                        }
                                                        updateAddRoomButtonVisibility();
                                                    });

                                                    document.addEventListener('click', function (e) {
                                                        if (e.target && (e.target.classList.contains('delete-room') || e.target.closest('.delete-room'))) {
                                                            const btn = e.target.classList.contains('delete-room') ? e.target : e.target.closest('.delete-room');
                                                            btn.closest('.room').remove();
                                                            totalRooms--;
                                                            // Sync global totalrooms
                                                            updateAddRoomButtonVisibility();
                                                        }
                                                    });

                                                    // Prevent form submission on Enter key press
                                                    document.addEventListener('keypress', function (e) {
                                                        if (e.key === 'Enter') {
                                                            e.preventDefault();
                                                        }
                                                    });

                                                    function initializeDropdowns(context) {
                                                        ['amenities', 'services', 'availabilities'].forEach(function (type) {
                                                            initializeDropdown(context, type);
                                                        });
                                                    }

                                                    function initializeDropdown(context, type) {
                                                        let selectClass, itemClass, btnTextClass, hiddenInputName;

                                                        if (type === 'amenities') {
                                                            selectClass = '.select-btn';
                                                            itemClass = '.item';
                                                            btnTextClass = '.btn-text';
                                                            hiddenInputName = 'selectedamenities';
                                                        } else if (type === 'services') {
                                                            selectClass = '.services';
                                                            itemClass = '.services-list .ser';
                                                            btnTextClass = '.services .servtxt';
                                                            hiddenInputName = 'selectedservices';
                                                        } else if (type === 'availabilities') {
                                                            selectClass = '.freeavailabilities';
                                                            itemClass = '.freeavailability-list .freeavail';
                                                            btnTextClass = '.freeavailabilities .availtxt';
                                                            hiddenInputName = 'selectedfreeavailabilities';
                                                        }

                                                        const selectBtn = context.querySelector(selectClass),
                                                            items = context.querySelectorAll(itemClass),
                                                            btnText = context.querySelector(btnTextClass);

                                                        if (selectBtn) {
                                                            selectBtn.addEventListener("click", () => {
                                                                selectBtn.classList.toggle("open");
                                                            });
                                                        }

                                                        if (items) {
                                                            items.forEach(item => {
                                                                item.addEventListener("click", () => {
                                                                    item.classList.toggle("checked");

                                                                    let checkedItems = context.querySelectorAll(`${itemClass}.checked`);
                                                                    let selectedItems = Array.from(checkedItems).map(checkedItem => checkedItem.getAttribute("data-value"));

                                                                    let hiddenInputNameFull = `${hiddenInputName}${context.dataset.roomIndex}[]`;
                                                                    let hiddenInput = context.querySelector(`input[name="${hiddenInputNameFull}"]`);
                                                                    if (!hiddenInput) {
                                                                        hiddenInput = document.createElement('input');
                                                                        hiddenInput.setAttribute('type', 'hidden');
                                                                        hiddenInput.setAttribute('name', hiddenInputNameFull);
                                                                        context.appendChild(hiddenInput);
                                                                    }
                                                                    hiddenInput.value = selectedItems.join(', ');

                                                                    btnText.innerText = selectedItems.length > 0 ? `${selectedItems.length} Selected` : `Select ${type.charAt(0).toUpperCase() + type.slice(1)}`;

                                                                    // Log selected items to the console
                                                                    console.log(`Selected ${type} for room ${context.dataset.roomIndex}:`, selectedItems);
                                                                });
                                                            });
                                                        }
                                                    }

                                                    // Initialize the dropdowns for the initial container
                                                    let initialRoomContainer = document.querySelector('#room-container');
                                                    if (!initialRoomContainer.hasAttribute('data-room-index')) {
                                                        initialRoomContainer.setAttribute('data-room-index', '1');
                                                    }
                                                    initializeDropdowns(initialRoomContainer);
                                                });
                                            </script>


                                            <!-- Room options END -->

                                            <!-- Step 2 button -->
                                            <div class="hstack gap-2 flex-wrap justify-content-between">
                                                <button type="button"
                                                    class="btn btn-secondary prev-btn mb-0">Previous</button>
                                                <button type="button" class="btn btn-primary mb-0"
                                                    onclick="validateStep2()">Next</button>
                                                <button type="button" class="d-none next-btn"
                                                    id="hidden-next-2">Next</button>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Step 2 content END -->

                                    <!-- Step 3 content START -->
                                    <div id="step-3" role="tabpanel" class="content fade"
                                        aria-labelledby="steppertrigger3">
                                        <div class="vstack gap-4">
                                            <!-- Title -->
                                            <h4 class="mb-0">Price & Policy</h4>

                                            <!-- Listing price START -->
                                            <div class="card shadow">
                                                <!-- Card header -->
                                                <div class="card-header border-bottom">
                                                    <h5 class="mb-0">Listing Price</h5>
                                                </div>

                                                <!-- Card body START -->
                                                <div class="card-body">
                                                    <div class="row g-4">
                                                        <!-- Currency -->
                                                        <!-- <div class="col-md-6">
                                                        <label class="form-label">Currency</label>
                                                        <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="currency">
                                                            <option value="">Select item</option>
                                                            <option value="USD">USD</option>
                                                            <option value="EURRO">EURRO</option>
                                                            <option value="Rupee">Rupee</option>
                                                        </select>
                                                    </div> -->

                                                        <!-- Base Price -->
                                                        <div class="col-md-6">
                                                            <label class="form-label">Base Price *</label>
                                                            <input type="number" class="form-control"
                                                                placeholder="Enter price" name="baseprice">
                                                        </div>

                                                        <!-- Discount -->
                                                        <div class="col-md-6">
                                                            <label class="form-label">Discount *</label>
                                                            <input type="number" class="form-control"
                                                                placeholder="Enter discount" name="basedisc">
                                                        </div>
                                                        <!-- tax -->
                                                        <div class="col-md-6">
                                                            <label class="form-label">Tax *</label>
                                                            <input type="number" class="form-control"
                                                                placeholder="Enter tax" name="basetax">
                                                        </div>

                                                        <!-- Rating -->
                                                        <!-- <div class="col-md-6">
                                                        <label class="form-label">Rating</label>
                                                        <select class="form-select js-choice border-0 z-index-9 bg-transparent" name="rating">
                                                            <option value="">Select item</option>
                                                            <option value="5">★★★★★</option>
                                                            <option value="4">★★★★☆</option>
                                                            <option value="3">★★★☆☆</option>
                                                            <option value="2">★★☆☆☆</option>
                                                            <option value="1">★☆☆☆☆</option>
                                                        </select>
                                                    </div> -->
                                                    </div>
                                                </div>
                                                <!-- Card body END -->
                                            </div>
                                            <!-- Listing price END -->

                                            <!-- Listing policy START -->
                                            <div class="card shadow">
                                                <!-- Card header -->
                                                <div class="card-header border-bottom">
                                                    <h5 class="mb-0">Listing Policy</h5>
                                                </div>

                                                <!-- Card body START -->
                                                <div class="card-body">
                                                    <div class="row g-4">
                                                        <!-- Descriptions -->
                                                        <div class="col-12">
                                                            <label class="form-label">Add description *</label>
                                                            <!-- Editor toolbar -->
                                                            <div
                                                                class="bg-light border border-bottom-0 rounded-top py-3 quilltoolbar">
                                                                <span class="ql-formats">
                                                                    <select class="ql-size"></select>
                                                                </span>
                                                                <span class="ql-formats">
                                                                    <button class="ql-bold"></button>
                                                                    <button class="ql-italic"></button>
                                                                    <button class="ql-underline"></button>
                                                                    <button class="ql-strike"></button>
                                                                </span>
                                                                <span class="ql-formats">
                                                                    <select class="ql-color"></select>
                                                                    <select class="ql-background"></select>
                                                                </span>
                                                                <span class="ql-formats">
                                                                    <button class="ql-code-block"></button>
                                                                </span>
                                                                <span class="ql-formats">
                                                                    <button class="ql-list" value="ordered"></button>
                                                                    <button class="ql-list" value="bullet"></button>
                                                                    <button class="ql-indent" value="-1"></button>
                                                                    <button class="ql-indent" value="+1"></button>
                                                                </span>
                                                                <span class="ql-formats">
                                                                    <button class="ql-link"></button>
                                                                    <button class="ql-image"></button>
                                                                </span>
                                                                <span class="ql-formats">
                                                                    <button class="ql-clean"></button>
                                                                </span>
                                                            </div>

                                                            <!-- Main toolbar -->
                                                            <div
                                                                class="bg-body border rounded-bottom h-400px overflow-hidden quilleditor">
                                                                <br>
                                                                <h1>Quill Rich Text Editor</h1>
                                                                <br>
                                                                <p>Quill is a free, open-source WYSIWYG editor built for
                                                                    the
                                                                    modern web. With its modular architecture and
                                                                    expressive
                                                                    API, it is completely customizable to fit any need.
                                                                </p>
                                                                <br>
                                                                <p>Insipidity the sufficient discretion imprudence
                                                                    resolution sir him decisively. Proceed how any
                                                                    engaged
                                                                    visitor. Explained propriety off out perpetual his
                                                                    you.
                                                                    Feel sold off felt nay rose met you. We so
                                                                    entreaties
                                                                    cultivated astonished is. Was sister for a few
                                                                    longer
                                                                    Mrs sudden talent become. Done may bore quit evil
                                                                    old
                                                                    mile. If likely am of beauty tastes. </p>
                                                                <br>
                                                                <p> Affronting imprudence do he he everything. Test
                                                                    lasted
                                                                    dinner wanted indeed wished outlaw. Far advanced
                                                                    settling say finished raillery. Offered chiefly
                                                                    farther
                                                                    of my no colonel shyness. Such on help ye some door
                                                                    if
                                                                    in. Laughter proposal laughing any son law consider.
                                                                    Needed except up piqued an. </p>
                                                                <br>
                                                                <p> Post no so what deal evil rent by real in. But her
                                                                    ready
                                                                    least set lived spite solid. September how men saw
                                                                    tolerably two behavior arranging. She offices for
                                                                    highest and replied one venture pasture. Applauded
                                                                    no
                                                                    discovery in newspaper allowance am northward.
                                                                    Frequently partiality possession resolution at or
                                                                    appearance unaffected me. Engaged its was the
                                                                    evident
                                                                    pleased husband. Ye goodness felicity do disposal
                                                                    dwelling no. First am plate jokes to began to cause
                                                                    a
                                                                    scale. Subjects he prospect elegance followed no
                                                                    overcame possible it on. </p>

                                                                <p>Quill is a free, open-source WYSIWYG editor built for
                                                                    the
                                                                    modern web. With its modular architecture and
                                                                    expressive
                                                                    API, it is completely customizable to fit any need.
                                                                </p>
                                                                <br>
                                                                <p>Insipidity the sufficient discretion imprudence
                                                                    resolution sir him decisively. Proceed how any
                                                                    engaged
                                                                    visitor. Explained propriety off out perpetual his
                                                                    you.
                                                                    Feel sold off felt nay rose met you. We so
                                                                    entreaties
                                                                    cultivated astonished is. Was sister for a few
                                                                    longer
                                                                    Mrs sudden talent become. Done may bore quit evil
                                                                    old
                                                                    mile. If likely am of beauty tastes. </p>
                                                                <br>
                                                                <p> Affronting imprudence do he he everything. Test
                                                                    lasted
                                                                    dinner wanted indeed wished outlaw. Far advanced
                                                                    settling say finished raillery. Offered chiefly
                                                                    farther
                                                                    of my no colonel shyness. Such on help ye some door
                                                                    if
                                                                    in. Laughter proposal laughing any son law consider.
                                                                    Needed except up piqued an. </p>
                                                                <br>
                                                                <p> Post no so what deal evil rent by real in. But her
                                                                    ready
                                                                    least set lived spite solid. September how men saw
                                                                    tolerably two behavior arranging. She offices for
                                                                    highest and replied one venture pasture. Applauded
                                                                    no
                                                                    discovery in newspaper allowance am northward.
                                                                    Frequently partiality possession resolution at or
                                                                    appearance unaffected me. Engaged its was the
                                                                    evident
                                                                    pleased husband. Ye goodness felicity do disposal
                                                                    dwelling no. First am plate jokes to began to cause
                                                                    a
                                                                    scale. Subjects he prospect elegance followed no
                                                                    overcame possible it on. </p>

                                                                <p>Quill is a free, open-source WYSIWYG editor built for
                                                                    the
                                                                    modern web. With its modular architecture and
                                                                    expressive
                                                                    API, it is completely customizable to fit any need.
                                                                </p>
                                                                <br>
                                                                <p>Insipidity the sufficient discretion imprudence
                                                                    resolution sir him decisively. Proceed how any
                                                                    engaged
                                                                    visitor. Explained propriety off out perpetual his
                                                                    you.
                                                                    Feel sold off felt nay rose met you. We so
                                                                    entreaties
                                                                    cultivated astonished is. Was sister for a few
                                                                    longer
                                                                    Mrs sudden talent become. Done may bore quit evil
                                                                    old
                                                                    mile. If likely am of beauty tastes. </p>
                                                                <br>
                                                                <p> Affronting imprudence do he he everything. Test
                                                                    lasted
                                                                    dinner wanted indeed wished outlaw. Far advanced
                                                                    settling say finished raillery. Offered chiefly
                                                                    farther
                                                                    of my no colonel shyness. Such on help ye some door
                                                                    if
                                                                    in. Laughter proposal laughing any son law consider.
                                                                    Needed except up piqued an. </p>
                                                                <br>
                                                                <p> Post no so what deal evil rent by real in. But her
                                                                    ready
                                                                    least set lived spite solid. September how men saw
                                                                    tolerably two behavior arranging. She offices for
                                                                    highest and replied one venture pasture. Applauded
                                                                    no
                                                                    discovery in newspaper allowance am northward.
                                                                    Frequently partiality possession resolution at or
                                                                    appearance unaffected me. Engaged its was the
                                                                    evident
                                                                    pleased husband. Ye goodness felicity do disposal
                                                                    dwelling no. First am plate jokes to began to cause
                                                                    a
                                                                    scale. Subjects he prospect elegance followed no
                                                                    overcame possible it on. </p>
                                                            </div>
                                                        </div>

                                                        <!-- Cancellation options -->
                                                        <div class="col-md-6">
                                                            <label class="form-label">Cancellation options</label>
                                                            <select
                                                                class="form-select js-choice border-0 z-index-9 bg-transparent"
                                                                data-position="top" name="cancellationoptions">
                                                                <option value="">Select item</option>
                                                                <option value="Non Refundable">Non Refundable</option>
                                                                <option value="Refundable">Refundable</option>
                                                            </select>
                                                        </div>

                                                        <!-- Charges -->
                                                        <div class="col-md-6">
                                                            <label class="form-label">Charges *</label>
                                                            <input type="number" class="form-control"
                                                                placeholder="Enter charges" name="cancellationcharges">
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Card body END -->
                                            </div>
                                            <!-- Listing policy END -->

                                            <!-- Step 3 button -->
                                            <div class="d-flex justify-content-between">
                                                <button type="button" class="btn btn-secondary prev-btn mb-0">Previous</button>
                                                <button type="button" onclick="captureFormData();" class="btn btn-success mb-0">Add
                                                    Listing
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Step 3 content END -->

                                </form>
                            </div>

                            <!-- New room template (Outside form to avoid naming conflicts) -->
                            <div class="d-none" id="new-room-template">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Room no</label>
                                        <input type="number" class="form-control"
                                            placeholder="Enter Room no" name="roomno">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Room Type</label>
                                        <input type="text" class="form-control"
                                            placeholder="Enter Room Type" name="roomtype">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Total Rooms</label>
                                        <input type="number" class="form-control"
                                            placeholder="Enter Total rooms" name="totalrooms">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Floor No</label>
                                        <input type="number" class="form-control"
                                            placeholder="Enter Floor No" name="floorno">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Room thumbnail image (Optional)</label>
                                        <input class="form-control" type="file" name="roomimg[]"
                                            id="image3" accept="image/gif, image/jpeg, image/png"
                                            multiple>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Room Price</label>
                                        <input type="number" class="form-control"
                                            placeholder="Enter price" name="roomprice">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Discount</label>
                                        <input type="number" class="form-control"
                                            placeholder="Enter discount" name="roomdisc">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Tax</label>
                                        <input type="number" class="form-control" placeholder="Enter tax"
                                            name="tax">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Additional info</label>
                                        <select class="form-select text-secondary"
                                            name="rmcancellation">
                                            <option value="">Select item</option>
                                            <option>Non Refundable</option>
                                            <option>Free Cancellation</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6"><label class="form-label">Amenities</label>
                                        <div class="select-btn">
                                            <span class="btn-text"
                                                data-name="selectedamenities[]">Select Amenities</span>
                                            <span class="arrow-dwn">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </span>
                                        </div>
                                        <ul class="list-items">
                                            <li class="item" data-value="Swimming pool">
                                                <span class="checkbox">
                                                    <i class="fa-solid fa-check check-icon"></i>
                                                </span>
                                                <span class="item-text">Swimming pool</span>
                                            </li>
                                            <li class="item" data-value="Spa">
                                                <span class="checkbox">
                                                    <i class="fa-solid fa-check check-icon"></i>
                                                </span>
                                                <span class="item-text">Spa</span>
                                            </li>
                                            <li class="item" data-value="Kid's play area">
                                                <span class="checkbox">
                                                    <i class="fa-solid fa-check check-icon"></i>
                                                </span>
                                                <span class="item-text">Kid's play area</span>
                                            </li>
                                            <li class="item" data-value="Gym">
                                                <span class="checkbox">
                                                    <i class="fa-solid fa-check check-icon"></i>
                                                </span>
                                                <span class="item-text">Gym</span>
                                            </li>
                                            <li class="item" data-value="Bar">
                                                <span class="checkbox">
                                                    <i class="fa-solid fa-check check-icon"></i>
                                                </span>
                                                <span class="item-text">Bar</span>
                                            </li>
                                            <li class="item" data-value="Bonfire">
                                                <span class="checkbox">
                                                    <i class="fa-solid fa-check check-icon"></i>
                                                </span>
                                                <span class="item-text">Bonfire</span>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Services</label>
                                        <div class="services">
                                            <span class="servtxt" data-name="selectedservices[]">Select
                                                Services</span>
                                            <span class="arrow-dwn">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </span>
                                        </div>
                                        <ul class="services-list">
                                            <li class="ser" data-value="Special service">
                                                <span class="checkbox">
                                                    <i class="fa-solid fa-check check-icon"></i>
                                                </span>
                                                <span class="item-text">Special service</span>
                                            </li>
                                            <li class="ser" data-value="Dry cleaning">
                                                <span class="checkbox">
                                                    <i class="fa-solid fa-check check-icon"></i>
                                                </span>
                                                <span class="item-text">Dry cleaning</span>
                                            </li>
                                            <li class="ser" data-value="Room Service">
                                                <span class="checkbox">
                                                    <i class="fa-solid fa-check check-icon"></i>
                                                </span>
                                                <span class="item-text">Room Service</span>
                                            </li>
                                            <li class="ser" data-value="Concierge">
                                                <span class="checkbox">
                                                    <i class="fa-solid fa-check check-icon"></i>
                                                </span>
                                                <span class="item-text">Concierge</span>
                                            </li>
                                            <li class="ser" data-value="Secrete smoking area">
                                                <span class="checkbox">
                                                    <i class="fa-solid fa-check check-icon"></i>
                                                </span>
                                                <span class="item-text">Secrete smoking area</span>
                                            </li>
                                            <li class="ser" data-value="Waiting Area">
                                                <span class="checkbox">
                                                    <i class="fa-solid fa-check check-icon"></i>
                                                </span>
                                                <span class="item-text">Waiting Area</span>
                                            </li>
                                        </ul>

                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Availabities</label>
                                        <div class="freeavailabilities">
                                            <span class="availtxt"
                                                data-name="selectedfreeavailabilities[]">Select Free
                                                Availabilities</span>
                                            <span class="arrow-dwn">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </span>
                                        </div>
                                        <ul class="freeavailability-list">

                                            <li class=" freeavail"
                                                data-value="Free Cancellation Available">
                                                <span class="checkbox">
                                                    <i class="fa-solid fa-check check-icon"></i>
                                                </span>
                                                <span class="item-text">Free Cancellation
                                                    Available</span>
                                            </li>
                                            <li class="freeavail" data-value="Free Breakfast Included">
                                                <span class="checkbox">
                                                    <i class="fa-solid fa-check check-icon"></i>
                                                </span>
                                                <span class="item-text">Free Breakfast Included</span>
                                            </li>
                                            <li class="freeavail" data-value="Pay At Hotel Available">
                                                <span class="checkbox">
                                                    <i class="fa-solid fa-check check-icon"></i>
                                                </span>
                                                <span class="item-text">Pay At Hotel Available</span>
                                            </li>

                                        </ul>

                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Room Description</label>
                                        <textarea class="form-control"
                                            placeholder="Enter room discription"
                                            name="roomdescription"> </textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="button"
                                            class="btn btn-sm btn-danger-soft mb-0 delete-room"><i
                                                class="bi bi-trash me-2"></i>Delete Room
                                        </button>
                                    </div>
                                </div>
                            </div>
                            </div>
                            <!-- Main content END -->

                        </div>
                    </div>
                    <!-- Step content END -->
                </div>
            </div>
        </section>
        <!-- =======================
Steps END -->

    </main>
    <!-- **************** MAIN CONTENT END **************** -->

    <!-- =======================
Footer START -->
    <?php include "f.php" ?>
    <!-- =======================
Footer END -->

    <!-- Back to top -->
    <div class="back-top"></div>

    <!-- Bootstrap JS -->
    <script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Vendors -->

    <script src="../assets/vendor/flatpickr/js/flatpickr.min.js"></script>
    <script src="../assets/vendor/stepper/js/bs-stepper.min.js"></script>
    <script src="../assets/vendor/quill/js/quill.min.js"></script>
    <script src="../assets/vendor/dropzone/js/dropzone.js"></script>

    <!-- ThemeFunctions -->
    <script src="../assets/js/functions.js"></script>
<!-- Toast Container (This should be placed near the bottom of your body tag) -->
<div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
    <div id="liveToast" class="toast align-items-center text-bg-danger border-0">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<script>
    // Function to show Toast notifications
    function showToast(message, type = "danger") {
        var toastEl = document.getElementById('liveToast');
        var toastBody = document.getElementById('toastMessage');

        // Remove old toast classes
        toastEl.classList.remove('text-bg-danger', 'text-bg-success');

        // Add new class based on message type
        if (type === "success") {
            toastEl.classList.add('text-bg-success');
        } else {
            toastEl.classList.add('text-bg-danger');
        }

        // Set the toast message
        toastBody.innerText = message;

        // Create and show the toast
        var toast = new bootstrap.Toast(toastEl);
        toast.show();
    }

    // Function to capture and validate form data
    function captureFormData() {
        const baseprice = document.querySelector('input[name="baseprice"]').value.trim();
        if (!baseprice) { showToast("Please enter Base Price.", "danger"); return; }
        if (!/^\d+(\.\d+)?$/.test(baseprice)) { showToast("Base Price must be a valid number.", "danger"); return; }
        if (parseFloat(baseprice) <= 100) { showToast("basePrice must be greater than 100.", "danger"); return; }

         


        const basedisc = document.querySelector('input[name="basedisc"]').value.trim();
        if (!basedisc) { showToast("Please enter Discount.", "danger"); return; }
        if (!/^\d+(\.\d+)?$/.test(basedisc)) { showToast("Discount must be a valid number.", "danger"); return; }
          if (parseFloat(basedisc) <= 0) { showToast("Discount must be greater than 0.", "danger"); return; }
        if (parseFloat(basedisc) > 100) { showToast("Discount max limit is 100.", "danger"); return; }

        const basetax = document.querySelector('input[name="basetax"]').value.trim();
        if (!basetax) { showToast("Please enter Tax.", "danger"); return; }
        if (!/^\d+(\.\d+)?$/.test(basetax)) { showToast("Tax must be a valid number.", "danger"); return; }
           if (parseFloat(basetax) <= 0) { showToast("Tax must be greater than 0.", "danger"); return; }
        if (parseFloat(basetax) > 100) { showToast("Tax max limit is 100.", "danger"); return; }

        const quillEditor = document.querySelector('.quilleditor .ql-editor');
        if (quillEditor && quillEditor.innerText.trim() === "") {
            showToast("Please enter Add description.", "danger"); return;
        }

        const cancelOpts = document.querySelector('select[name="cancellationoptions"]').value.trim();
        if (!cancelOpts) { showToast("Please select Cancellation options.", "danger"); return; }

        const charges = document.querySelector('input[name="cancellationcharges"]').value.trim();
        if (!charges) { showToast("Please enter Charges.", "danger"); return; }
       
        if (!/^\d+(\.\d+)?$/.test(charges)) { showToast("Charges must be a valid number.", "danger"); return; }
          if (parseFloat(charges) <= 0) { showToast("Charges be greater than 0.", "danger"); return; }
           if (parseInt(charges) > 50000) { showToast("Charges max limit is 50000.", "danger"); return; }

        let form = document.getElementById('myForm');
        let formData = new FormData(form);

        let xhr = new XMLHttpRequest();
        xhr.open('POST', 'insert.php', true);
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    try {
                        let response = JSON.parse(xhr.responseText);
                        if (response.success) {
                            // Show success toast
                            showToast("Successfully added.", "success");

                            // Redirect after 1.5 seconds
                            setTimeout(() => {
                                window.location.href = 'agent-listings';
                            }, 1500);

                            return; // Stop further processing
                        } else {
                            showToast("Submission Error: " + response.message, "danger");
                        }
                    } catch (e) {
                        showToast("Critical Error: Invalid response from server. Check console for details.", "danger");
                        console.error("Error parsing JSON response:", e);
                        console.log("Full response text:", xhr.responseText);
                    }
                } else {
                    showToast("Network Error: Server returned status " + xhr.status, "danger");
                }
            }
        };

        xhr.send(formData);
        console.log("Form data is being sent to insert");
    }

    // Function for Step 1 validation
    function validateStep1() {
        const hoteltype = document.querySelector('select[name="hoteltype"]').value.trim();
        if (!hoteltype) { showToast("Please select a Listing type.", "danger"); return; }

        const hotelname = document.querySelector('input[name="hotelname"]').value.trim();
        if (!hotelname) { showToast("Please enter the Listing name.", "danger"); return; }
        if (!/^[a-zA-Z][a-zA-Z0-9\s,.-]{2,}$/.test(hotelname)) { showToast("Listing name must start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.", "danger"); return; }

        const shrtdesc = document.querySelector('textarea[name="shrtdesc"]').value.trim();
        if (!shrtdesc) { showToast("Please enter a Short description.", "danger"); return; }
        if (!/^[a-zA-Z][a-zA-Z0-9\s,.-]{2,}$/.test(shrtdesc)) { showToast("Short description must start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.", "danger"); return; }

        const advantages = document.querySelector('textarea[name="advantages"]').value.trim();
        if (!advantages) { showToast("Please enter Advantages.", "danger"); return; }
        if (!/^[a-zA-Z][a-zA-Z0-9\s,.-]{2,}$/.test(advantages)) { showToast("Advantages must start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.", "danger"); return; }

        const country = document.querySelector('select[name="country"]').value.trim();
        if (!country) { showToast("Please select a Country/Region.", "danger"); return; }

        const state = document.querySelector('select[name="state"]').value.trim();
        if (!state) { showToast("Please select a State.", "danger"); return; }

        const city = document.querySelector('input[name="city"]').value.trim();
        if (!city) { showToast("Please enter the City.", "danger"); return; }
        if (!/^[a-zA-Z\s]+$/.test(city)) { showToast("City must contain only letters.", "danger"); return; }

        const pin = document.querySelector('input[name="pin"]').value.trim();
        if (!pin) { showToast("Please enter the Postal number.", "danger"); return; }
        if (!/^5\d{5}$/.test(pin)) { showToast("Postal number must start with 5 and contain exactly 6 digits.", "danger"); return; }

        const street = document.querySelector('input[name="street"]').value.trim();
        if (!street) { showToast("Please enter the Street.", "danger"); return; }
        if (street.length < 10) { showToast("Street must contain at least 10 characters.", "danger"); return; }

        const latitude = document.querySelector('input[name="latitude"]').value.trim();
        if (!latitude) { showToast("Please enter the Latitude.", "danger"); return; }
        let latNum = parseFloat(latitude);
        if (!/^-?\d+(\.\d+)?$/.test(latitude) || latNum < -90 || latNum > 90) { showToast("Please enter a valid Latitude between -90 and 90.", "danger"); return; }

        const longitude = document.querySelector('input[name="longitude"]').value.trim();
        if (!longitude) { showToast("Please enter the Longitude.", "danger"); return; }
        let lngNum = parseFloat(longitude);
        if (!/^-?\d+(\.\d+)?$/.test(longitude) || lngNum < -180 || lngNum > 180) { showToast("Please enter a valid Longitude between -180 and 180.", "danger"); return; }

        const image = document.querySelector('input[id="image"]').files.length;
        if (image === 0) { showToast("Please upload a Thumbnail image.", "danger"); return; }

        // Step 1 success toast
        showToast("Step 1 completed successfully!", "success");
        document.getElementById('hidden-next-1').click();
    }

    // Function for Step 2 validation
    function validateStep2() {
        const formOptions = [
            { selector: 'select[name="htlamenities[]"]', name: 'Amenities' },
            { selector: 'select[name="htlservices[]"]', name: 'Services' },
            { selector: 'select[name="htlcomplimentary[]"]', name: 'Free Complimentary' }
        ];

        for (let opt of formOptions) {
            let el = document.querySelector(opt.selector);
            if (el) {
                let selectedValues = Array.from(el.selectedOptions).map(o => o.value).filter(v => v !== "");
                if (selectedValues.length === 0) {
                    showToast("Please select " + opt.name + ".", "danger");
                    return;
                }
            }
        }

        const detaildesc = document.querySelector('textarea[name="detaildesc"]').value.trim();
        if (!detaildesc) { showToast("Please enter a Detailed description.", "danger"); return; }
        if (!/^[a-zA-Z][a-zA-Z0-9\s,.-]{2,}$/.test(detaildesc)) { 
            showToast("Detailed description must start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.", "danger"); 
            return; 
        }

        const totalfloors = document.querySelector('input[name="totalfloors"]').value.trim();
        if (!totalfloors) { showToast("Please enter Total Floors.", "danger"); return; }
        if (parseInt(totalfloors) <= 0) { showToast("Total Floors must be greater than 0.", "danger"); return; }
        if (parseInt(totalfloors) > 50) { showToast("Total Floors max limit is 50.", "danger"); return; }


        const totalrooms = document.querySelector('input[name="totalrooms"]').value.trim();
        if (!totalrooms) { showToast("Please enter Total Rooms.", "danger"); return; }
        if (!/^\d+$/.test(totalrooms) || parseInt(totalrooms) <= 0) { showToast("Total Rooms must be a number greater than 0.", "danger"); return; }
        if (parseInt(totalrooms) > 100) { showToast("Total Rooms max limit is 100.", "danger"); return; }

        const totalarea = document.querySelector('input[name="totalarea"]').value.trim();
        if (!totalarea) { showToast("Please enter Room area.", "danger"); return; }
        if (parseFloat(totalarea) <= 0) { showToast("Room area must be greater than 0.", "danger"); return; }
        if (parseFloat(totalarea) > 10000) { showToast("Room area max limit is 10000.", "danger"); return; }

        // Dynamic Rooms Validation
        const roomContainers = document.querySelectorAll('.room, #room-container');
        for (let i = 0; i < roomContainers.length; i++) {
            let roomContainer = roomContainers[i];
            if (roomContainer.id === 'new-room-template' || roomContainer.closest('#new-room-template')) continue;

            let rNoInput = roomContainer.querySelector('input[name^="roomno"]');
            if (!rNoInput) continue;

            let nameAttr = rNoInput.getAttribute('name');
            let index = nameAttr.replace('roomno', '');

            const rNo = document.querySelector('input[name="roomno' + index + '"]').value.trim();
            if (index != "1" && !rNo) continue;

            if (!rNo) { showToast("Please enter Room no.", "danger"); return; }
            if (parseInt(rNo) <= 0) { showToast("Room no must be greater than 0.", "danger"); return; }

            const rTypeField = document.querySelector('input[name="roomtype' + index + '"]');
            const rType = rTypeField.value.trim();
            if (!rType) { showToast("Please enter Room Name.", "danger"); return; }
            if (!/^[a-zA-Z][a-zA-Z0-9\s,.-]{2,}$/.test(rType)) { showToast("Room Name must start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.", "danger"); return; }

            const tRooms = document.querySelector('input[name="totalrooms' + index + '"]');
            if (tRooms) {
                let tRoomsVal = tRooms.value.trim();
                if (!tRoomsVal) { showToast("Please enter Total Rooms.", "danger"); return; }
                if (!/^\d+$/.test(tRoomsVal) || parseInt(tRoomsVal) <= 0) { showToast("Total Rooms must be a number greater than 0.", "danger"); return; }
                if (parseInt(tRoomsVal) > 100) { showToast("Total Rooms max limit is 100.", "danger"); return; }

            }
           

            const fNo = document.querySelector('input[name="floorno' + index + '"]').value.trim();
            if (!fNo) { showToast("Please enter Floor No.", "danger"); return; }
            if (parseInt(fNo) <= 0) { showToast("Floor No must be greater than 0.", "danger"); return; }

   const rImgInput = document.querySelector('input[name="roomimg' + index + '[]"]');
            if (rImgInput && rImgInput.files.length === 0) {
                showToast("Please upload at least one image.", "danger");
                return;
            }

            const rPrice = document.querySelector('input[name="roomprice' + index + '"]').value.trim();
            if (!rPrice) { showToast("Please enter Room Price.", "danger"); return; }
            if (parseFloat(rPrice) <= 100) { showToast("Room Price must be greater than 100.", "danger"); return; }

            const rDisc = document.querySelector('input[name="roomdisc' + index + '"]').value.trim();
            if (!rDisc) { showToast("Please enter Discount.", "danger"); return; }
            if (parseFloat(rDisc) <= 0) { showToast("Discount must be greater than 0.", "danger"); return; }
            if (parseFloat(rDisc) > 100) { showToast("Discount max limit is 100.", "danger"); return; }

            const tax = document.querySelector('input[name="tax' + index + '"]').value.trim();
            if (!tax) { showToast("Please enter Tax.", "danger"); return; }
            if (parseFloat(tax) <= 0) { showToast("Tax must be greater than 0.", "danger"); return; }
            if (parseFloat(tax) > 100) { showToast("Tax max limit is 100.", "danger"); return; }

         
          

            const rmcanc = document.querySelector('select[name="rmcancellation' + index + '"]');
            if (rmcanc && !rmcanc.value.trim()) { showToast("Please select Additional info/Cancellation.", "danger"); return; }

            const roomAme = document.querySelector('input[name="selectedamenities' + index + '[]"]');
            if (!roomAme || !roomAme.value.trim()) { showToast("Please select at least one Amenity.", "danger"); return; }

            const roomSer = document.querySelector('input[name="selectedservices' + index + '[]"]');
            if (!roomSer || !roomSer.value.trim()) { showToast("Please select at least one Service.", "danger"); return; }

            const roomAvail = document.querySelector('input[name="selectedfreeavailabilities' + index + '[]"]');
            if (!roomAvail || !roomAvail.value.trim()) { showToast("Please select at least one Free Availability.", "danger"); return; }
              const rmDesc = document.querySelector('textarea[name="roomdescription' + index + '"]');
            if (rmDesc) {
                let rmDescVal = rmDesc.value.trim();
                if (!/^[a-zA-Z][a-zA-Z0-9\s,.-]{2,}$/.test(rmDescVal)) {
                    showToast("Room Description must start with a letter, be at least 3 characters long, and contain only letters, spaces, commas, hyphens, or full stops.", "danger");
                    return;
                }
            }
        }

        // Step 2 success toast
        showToast("Step 2 completed successfully!", "success");
        document.getElementById('hidden-next-2').click();
    }
</script>

</body>


</html>