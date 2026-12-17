<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>VSH Cricket Premier League 2.0 | Player Registration</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/main.png') }}">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Custom CSS for responsive, premium UI */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            /* Prevent horizontal scroll */
        }

        .nav-link {
            color: #fff;
        }

        .nav-link:hover {
            color: #fff;
        }

        /* Hero section: Full-screen with background video and overlay */
        .hero {
            min-height: 100vh;
            padding: 2rem 0;
            background-color: #000;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Background video: fills the viewport behind the overlay and form */
        .hero-video {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 0;
            pointer-events: none;
        }

        /* Dark transparent overlay */
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            /* Adjustable opacity for dimming */
            z-index: 1;
        }

        /* Form card: Glassmorphism style, centered */
        .form-card {
            position: relative;
            z-index: 2;
            background: rgba(255, 255, 255, 0.226);
            /* Semi-transparent white for glassmorphism */
            backdrop-filter: blur(15px);
            /* Blur effect for glassmorphism */
            -webkit-backdrop-filter: blur(15px);
            /* Safari support */
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            /* Soft shadow */
            padding: 2.5rem;
            /* max-width: 500px;
            width: 100%; */
            border: 1px solid rgba(255, 255, 255, 0.2);
            /* Subtle border for glass effect */
        }

        /* Form styling */
        .form-card h2 {
            color: #fff;
            font-weight: 600;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        /* Season 2.0 title */
        .season-title {
            text-align: center;
            margin-bottom: 1.25rem;
            /* Lets the heading size itself to the card's width */
            container-type: inline-size;
        }

        .season-title h1 {
            /* Scales with the card width so the title always stays on one line */
            font-size: clamp(0.75rem, 4.5cqi, 1.6rem);
            white-space: nowrap;
            font-weight: 700;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
            text-shadow: 0 4px 15px rgba(0, 0, 0, 0.6);
        }

        /* Subheading: sized from the same card width, always smaller than the title */
        .form-card .season-title h2 {
            font-size: clamp(0.65rem, 3cqi, 1.1rem);
            font-weight: 500;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.9);
            margin: 0.5rem 0 0;
        }

        .season-title h1 .season-version {
            background: linear-gradient(45deg, #ff4500, #ff6347, #ffd700);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: none;
            filter: drop-shadow(0 0 12px rgba(255, 69, 0, 0.7));
        }

        .season-badge {
            display: inline-block;
            margin-top: 10px;
            padding: 5px 20px;
            border-radius: 30px;
            background: linear-gradient(45deg, #ff4500, #ffd700);
            color: #fff;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            box-shadow: 0 4px 15px rgba(255, 69, 0, 0.5);
        }

        @media (max-width: 576px) {
            .season-badge {
                font-size: 0.8rem;
                letter-spacing: 2px;
            }
        }

        .form-label {
            font-weight: 500;
            color: #ffffff;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #ddd;
            padding: 0.75rem;
            font-size: 1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        /* Submit button with smooth hover effects */
        .btn-submit {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 15px;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 123, 255, 0.4);
            background: linear-gradient(135deg, #0056b3 0%, #004085 100%);
        }

        /* Logo styling */
        .logo {
            position: absolute;
            top: 20px;
            left: 20px;
            width: 100px;
            height: auto;
            z-index: 3;
            filter: drop-shadow(0 2px 5px rgba(0, 0, 0, 0.3));
            /* Subtle shadow for visibility */
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .form-card {
                padding: 2rem;
                margin: 1rem;
            }

            .logo {
                width: 160px;
                top: 15px;
                left: 15px;
            }

            .nav-tabs {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .form-card {
                padding: 1.5rem;
                margin: 0.5rem;
            }

            .logo {
                width: 160px;
                top: 10px;
                left: 10px;
            }

            .mn {
                margin-top: 30px;
            }
        }

        label.form-check-label {
            color: #fff;
        }

        .site-credit {
            position: fixed;
            right: 12px;
            bottom: 10px;
            z-index: 20;
            font-size: 12px;
            color: #1f2a44;
            background: rgba(255, 255, 255, 0.78);
            border: 1px solid rgba(255, 255, 255, 0.95);
            padding: 6px 11px 5px;
            border-radius: 12px;
            backdrop-filter: blur(4px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
            font-weight: 500;
            line-height: 1.2;
        }

        .site-credit a {
            color: #036;
            font-weight: 700;
            text-decoration: none;
        }

        .site-credit .tagline {
            display: block;
            margin-top: 4px;
            padding-top: 4px;
            border-top: 1px solid rgba(0, 51, 102, 0.25);
            font-size: 9px;
            font-weight: 700;
            color: #036;
            letter-spacing: .7px;
            text-transform: uppercase;
            background: linear-gradient(90deg, #036 0%, #00d0ff 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        @media (max-width: 768px) {
            .site-credit {
                font-size: 11px;
                right: 8px;
                bottom: 8px;
            }
        }
    </style>
</head>

<body>
    <!-- Hero Section -->
    <div class="hero">
        <!-- Background Video -->
        <video class="hero-video" autoplay muted loop playsinline>
            <source src="{{ asset('assets/cricket_video_des.mp4') }}" type="video/mp4">
        </video>
        <!-- Logo in top right -->
        <img src="{{ asset('assets/logo1.png') }}" class="logo" alt="Company Logo">
        <div class="container mn">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-10 col-md-8 col-lg-6">
                    <!-- Form Card -->
                    <div class="form-card">
                        <div class="season-title">
                            <h1>VSH Cricket Premier League <span class="season-version">2.0</span></h1>
                            {{-- <span class="season-badge">Season 2</span> --}}
                            <h2>Player Registration</h2>
                        </div>
                        <form action="{{ route('register.registration') }}" method="POST" id="registrationForm"
                            enctype="multipart/form-data">
                            @csrf
                            <!-- Nav tabs -->
                            <ul class="nav nav-tabs justify-content-center mb-4" id="registrationTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="basic-tab" data-bs-toggle="tab"
                                        data-bs-target="#basic" type="button" role="tab" aria-controls="basic"
                                        aria-selected="true">Basic Details</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="player-tab" data-bs-toggle="tab"
                                        data-bs-target="#player" type="button" role="tab" aria-controls="player"
                                        aria-selected="false">Player Information</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="declaration-tab" data-bs-toggle="tab"
                                        data-bs-target="#declaration" type="button" role="tab"
                                        aria-controls="declaration" aria-selected="false">Declaration</button>
                                </li>
                            </ul>
                            <!-- Tab content -->
                            <div class="tab-content" id="registrationTabsContent">
                                <!-- Basic Details Tab -->
                                <div class="tab-pane fade show active" id="basic" role="tabpanel"
                                    aria-labelledby="basic-tab">
                                    {{-- Profile Image --}}
                                    <div class="mb-3">
                                        <label for="profileImage" class="form-label">Profile Image</label>
                                        <input type="file" class="form-control" id="profileImage"
                                            name="profile_image" accept="image/*">
                                    </div>
                                    <!-- Full Name -->
                                    <div class="mb-3">
                                        <input type="text" class="form-control" id="fullName" name="full_name"
                                            placeholder="Enter your full name" required>
                                    </div>
                                    <!-- Flat / House Number -->
                                    <div class="mb-3">
                                        <input type="text" class="form-control" id="houseNumber" name="house_number"
                                            placeholder="Enter your flat/house number" required>
                                    </div>
                                    <!-- Wing -->
                                    <div class="mb-3">
                                        <input type="text" class="form-control" id="wing" name="wing"
                                            placeholder="Enter your wing" required>
                                    </div>
                                    <!-- Contact Number (Mobile) -->
                                    <div class="mb-3">
                                        <input type="tel" class="form-control" id="contactNumber"
                                            name="contact_number" placeholder="Enter your mobile number" required>
                                    </div>
                                    <!-- Email ID (optional) -->
                                    <div class="mb-3">
                                        <input type="email" class="form-control" id="email" name="email"
                                            placeholder="Enter your email">
                                    </div>
                                    <!-- Next Button -->
                                    <button class="btn btn-outline-light d-block mt-3" id="nextToPlayer">
                                        Next <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                                <!-- Player Information Tab -->
                                <div class="tab-pane fade" id="player" role="tabpanel"
                                    aria-labelledby="player-tab">
                                    <!-- Team Category -->
                                    <div class="mb-3">
                                        <label class="form-label">Team Category</label>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="team_category"
                                                id="men" value="Men" required>
                                            <label class="form-check-label" for="men">
                                                Men
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="team_category"
                                                id="women" value="Women" required>
                                            <label class="form-check-label" for="women">
                                                Women
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="team_category"
                                                id="kids" value="Kids" required>
                                            <label class="form-check-label" for="kids">
                                                Kids
                                            </label>
                                        </div>
                                    </div>
                                    <!-- Player Roles -->
                                    <div class="mb-3">
                                        <label class="form-label">Player Role</label>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" id="batsman"
                                                name="roles" value="Batsman" required>
                                            <label class="form-check-label" for="batsman">
                                                Batsman
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" id="bowler"
                                                name="roles" value="Bowler" required>
                                            <label class="form-check-label" for="bowler">
                                                Bowler
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" id="allrounder"
                                                name="roles" value="All-rounder" required>
                                            <label class="form-check-label" for="allrounder">
                                                All-rounder
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" id="wicketkeeper"
                                                name="roles" value="Wicket-keeper" required>
                                            <label class="form-check-label" for="wicketkeeper">
                                                Wicket-keeper
                                            </label>
                                        </div>
                                    </div>
                                    <!-- T-Shirt Size -->
                                    <div class="mb-3">
                                        <label for="tshirt-size" class="form-label">T-Shirt Size</label>
                                        <select id="tshirt-size" name="tshirt_size" class="form-select" required>
                                            <option value="">Select size</option>
                                            <option value="XS">XS</option>
                                            <option value="S">S</option>
                                            <option value="M">M</option>
                                            <option value="L">L</option>
                                            <option value="XL">XL</option>
                                            <option value="XXL">XXL</option>
                                        </select>
                                    </div>
                                    <!-- Jersey Number -->
                                    <div class="mb-3">
                                        <label for="jersey-number" class="form-label">Jersey Number</label>
                                        <input type="text" id="jersey-number" name="jersey_number" class="form-control"
                                            placeholder="e.g. 7" inputmode="numeric" pattern="[0-9]{1,3}"
                                            maxlength="3" required>
                                    </div>
                                    <!-- Jersey Name -->
                                    <div class="mb-3">
                                        <label for="jersey-name" class="form-label">Name on Jersey</label>
                                        <input type="text" id="jersey-name" name="jersey_name" class="form-control"
                                            placeholder="e.g. SHARMA" maxlength="15" style="text-transform: uppercase;"
                                            required>
                                        <small class="text-white-50">Max 15 characters. Printed exactly as entered, in capitals.</small>
                                    </div>
                                    <!-- Navigation Buttons -->
                                    <div class="d-block mt-3 text-center">
                                        <button class="btn btn-outline-light me-2" id="prevToBasic">
                                            <i class="fas fa-arrow-left"></i> Previous
                                        </button>
                                        <button class="btn btn-outline-light" id="nextToDeclaration">
                                            Next <i class="fas fa-arrow-right"></i>
                                        </button>
                                    </div>
                                </div>
                                <!-- Declaration Tab -->
                                <div class="tab-pane fade" id="declaration" role="tabpanel"
                                    aria-labelledby="declaration-tab">
                                    <!-- Error Messages -->
                                    <div id="errorMessages" class="alert alert-danger" style="display:none;"></div>
                                    {{-- Sponsor Checkbox if yes then upload sponsor pdf --}}
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="sponsor"
                                                name="sponsor" required>
                                            <label class="form-check-label" for="sponsor">
                                                I am a sponsor
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mb-3" style="display:none;" id="sponsorPdfDiv">
                                        <label for="sponsorPdf" class="form-label">Sponsor PDF</label>
                                        <input type="file" class="form-control" id="sponsorPdf"
                                            name="sponsor_pdf" accept="application/pdf" required>
                                    </div>

                                    <!-- Agreement Checkbox -->
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="agreement"
                                                name="agreement" required>
                                            <label class="form-check-label" for="agreement">
                                                I agree to follow society and tournament rules
                                            </label>
                                        </div>
                                    </div>
                                    <!-- Previous Button -->
                                    <button class="btn btn-outline-light d-block mt-3 me-2" id="prevToPlayer">
                                        <i class="fas fa-arrow-left"></i> Previous
                                    </button>
                                    <!-- Submit Button -->
                                    <button type="button" id="registerBtn" class="btn-submit">Register</button>
                                </div>
                            </div>
                        </form>

                        <hr>
                        <br>
                        <p style="color: #fff;">If you want to edit your player details, please click on the button
                            below.</p>
                        <a href="{{ route('edit-player-details') }}" class="btn btn-outline-light d-block mt-3">Edit
                            Player Details</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Thank You Modal -->
    <div class="modal fade" id="thankYouModal" tabindex="-1" aria-labelledby="thankYouModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="thankYouModalLabel">Thank You!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <p>Thank you for registering!</p>
                    <p>Your Reservation code is: <b><span id="customerCode"></span></b></p>
                </div>
            </div>
        </div>
    </div>

    <!-- QR Modal -->
    <div class="modal fade" id="qrModal" tabindex="-1" aria-labelledby="qrModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="qrModalLabel">Scan and Pay</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="assets/qr.png" alt="QR Code" style="max-width: 200px;">
                    <br>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous">
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script>
        $(document).ready(function() {

            // Jersey number: digits only
            $('#jersey-number').on('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '').slice(0, 3);
            });

            // Next to Player
            $('#nextToPlayer').on('click', function() {
                $('#player-tab').click();
            });

            // Previous to Basic
            $('#prevToBasic').on('click', function() {
                $('#basic-tab').click();
            });

            // Next to Declaration
            $('#nextToDeclaration').on('click', function() {
                $('#declaration-tab').click();
            });

            // Previous to Player
            $('#prevToPlayer').on('click', function() {
                $('#player-tab').click();
            });

            // Register Button Click
            $('#registerBtn').on('click', function(e) {
                e.preventDefault();

                // Collect form data
                var formData = new FormData($('#registrationForm')[0]);

                console.log(formData);

                // Handle player roles
                var roles = [];
                $('input[name="roles"]:checked').each(function() {
                    roles.push($(this).val());
                });
                formData.set('player_roles', roles.join(', '));

                // Handle agreement
                formData.set('agreement', $('#agreement').is(':checked') ? 1 : 0);

                // Handle sponsor
                formData.set('sponsor', $('#sponsor').is(':checked') ? 1 : 0);

                // Submit via AJAX
                $.ajax({
                    url: '{{ route('register.registration') }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {
                        console.log(data);
                        $('#errorMessages').hide();
                        if (data.success) {
                            $("#registrationForm")[0].reset();
                            $('#profileImage').val('');
                            $('#customerCode').text(data.customer_code);
                            var thankYouModal = new bootstrap.Modal($('#thankYouModal')[0]);
                            thankYouModal.show();
                        }
                    },
                    error: function(err) {
                        console.error('Error:', err);
                        if (err.status == 422) {
                            var errors = err.responseJSON.errors;
                            var errorHtml = '';
                            for (var field in errors) {
                                errorHtml += errors[field].join('<br>') + '<br>';
                            }
                            $('#errorMessages').html(errorHtml).show();
                        } else {
                            $('#errorMessages').html('An error occurred. Please try again.')
                                .show();
                        }
                    }
                });
            });

            // Show QR Modal on Proceed
            $('#showQrBtn').on('click', function() {
                var thankYouModal = bootstrap.Modal.getInstance($('#thankYouModal')[0]);
                thankYouModal.hide();
                var qrModal = new bootstrap.Modal($('#qrModal')[0]);
                qrModal.show();
            });

        });
    </script>
    <script>
        document.getElementById("fullName").addEventListener("input", function() {
            this.value = this.value
                .toLowerCase()
                .replace(/\b\w/g, function(char) {
                    return char.toUpperCase();
                });
        });
    </script>
    <script>
        document.getElementById("wing").addEventListener("input", function() {
            this.value = this.value.toUpperCase();
        });

        // if sponsor checkbox is checked then show sponsor pdf upload field
        $(document).on('click', '#sponsor', function() {
            if ($(this).is(':checked')) {
                $('#sponsorPdfDiv').show();
            } else {
                $('#sponsorPdfDiv').hide();
            }
        });
    </script>
    <div class="site-credit">
        Designed by <a href="https://technofra.com/" target="_blank">Technofra</a>
        <span class="tagline">Web Presence &amp; Branding</span>
    </div>
</body>

</html>
