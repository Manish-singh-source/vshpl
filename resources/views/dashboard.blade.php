<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/cricket/vsh-logo-cricket.png') }}">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.6/css/dataTables.dataTables.css">
    <style>
        /* Custom CSS for responsive, premium UI */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .nav-link {
            color: #fff;
        }

        .nav-link:hover {
            color: #fff;
        }

        /* Hero section: Full-screen with background image and overlay */
        .hero {
            min-height: 100vh;
            background-image: url('https://www.shutterstock.com/image-photo/generate-image-background-inspired-by-600nw-2600403503.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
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
            z-index: 1;
        }

        /* Table card: Glassmorphism style, centered */
        .table-card {
            position: relative;
            z-index: 2;
            background: rgba(255, 255, 255, 0.226);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            padding: 2.5rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Table styling */
        .table-card h2 {
            color: #fff;
            font-weight: 600;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .table {
            color: #fff;
        }

        .table th {
            background-color: rgba(0, 123, 255, 0.5);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .table td {
            border: 1px solid rgba(255, 255, 255, 0.2);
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
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .table-card {
                padding: 2rem;
                margin: 1rem;
            }

            .hero {
                background-attachment: scroll;
            }

            .logo {
                width: 160px;
                top: 15px;
                left: 15px;
            }
        }

        @media (max-width: 576px) {
            .table-card {
                padding: 1.5rem;
                margin: 0.5rem;
            }

            .logo {
                width: 160px;
                top: 10px;
                left: 10px;
            }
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

        .dashboard-shell {
            position: relative;
            z-index: 2;
            width: 100%;
            min-width: 0;
            padding: 5.5rem 0 3rem;
        }

        .table-card,
        .table-card .table-responsive {
            max-width: 100%;
            min-width: 0;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 1rem;
            margin-bottom: 1.4rem;
        }

        .dashboard-kicker {
            color: #ffcc00;
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .dashboard-header h1 {
            margin: .25rem 0 0;
            color: #fff;
            font-size: clamp(1.7rem, 3vw, 2.5rem);
            font-weight: 700;
        }

        .dashboard-header p {
            margin: .35rem 0 0;
            color: rgba(255, 255, 255, .62);
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: .8rem;
            margin-bottom: 1.2rem;
        }

        .stat-card {
            padding: 1rem 1.1rem;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 16px;
            background: rgba(8, 19, 34, .78);
            box-shadow: 0 12px 28px rgba(0, 0, 0, .16);
        }

        .stat-card .stat-label {
            color: rgba(255, 255, 255, .58);
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }

        .stat-card .stat-value {
            display: block;
            margin-top: .25rem;
            color: #fff;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .table-card {
            background: rgba(7, 18, 31, .88);
            border: 1px solid rgba(255, 255, 255, .13);
            padding: 1.25rem;
        }

        .table-card .table-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .table-card h2 {
            margin: 0;
            text-align: left;
            font-size: 1.1rem;
        }

        .table-card .table-responsive {
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, .1);
        }

        .table {
            margin: 0;
            font-size: .83rem;
            vertical-align: middle;
        }

        .table th {
            position: sticky;
            top: 0;
            z-index: 1;
            background: #173b5c;
            border-color: rgba(255, 255, 255, .12);
            white-space: nowrap;
            text-transform: uppercase;
            letter-spacing: .5px;
            font-size: .68rem;
        }

        .table td {
            background: rgba(7, 18, 31, .72);
            border-color: rgba(255, 255, 255, .08);
            color: rgba(255, 255, 255, .82);
        }

        .table tbody tr:hover td {
            background: rgba(255, 204, 0, .08);
        }

        .table td:nth-child(3) {
            min-width: 150px;
            font-weight: 600;
            color: #fff;
        }

        .payment-badge {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .3rem .55rem;
            border-radius: 999px;
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .payment-badge.cash {
            background: rgba(25, 211, 136, .14);
            color: #50e3a7;
        }

        .payment-badge.qr {
            background: rgba(72, 159, 255, .14);
            color: #72b9ff;
        }

        .status-badge {
            display: inline-block;
            padding: .3rem .55rem;
            border-radius: 999px;
            background: rgba(255, 204, 0, .13);
            color: #ffda4d;
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .edit-btn {
            border-color: rgba(255, 204, 0, .45);
            color: #ffda4d;
        }

        .edit-btn i {
            color: inherit !important;
        }

        .dt-container,
        .dt-container .dt-length,
        .dt-container .dt-search,
        .dt-container .dt-info {
            color: rgba(255, 255, 255, .78) !important;
        }

        .dt-container {
            padding-top: .9rem;
        }

        .dt-container label {
            color: rgba(255, 255, 255, .78) !important;
        }

        .dt-container select,
        .dt-container input {
            background: #102438 !important;
            color: #fff !important;
            border: 1px solid rgba(255, 255, 255, .22) !important;
            border-radius: 8px !important;
            padding: .35rem .55rem !important;
        }

        .dt-container .dt-paging .dt-paging-button {
            color: rgba(255, 255, 255, .8) !important;
            border-color: rgba(255, 255, 255, .16) !important;
        }

        .dt-container .dt-paging .dt-paging-button.current {
            background: #ffcc00 !important;
            color: #102438 !important;
            border-color: #ffcc00 !important;
        }

        @media (max-width: 900px) {
            .logo {
                width: 100px;
                top: 12px;
                left: 12px;
            }

            .dashboard-shell {
                padding-top: 8rem;
            }

            .stat-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dashboard-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 576px) {
            .logo {
                width: 85px;
                top: 10px;
                left: 10px;
            }

            .dashboard-shell {
                padding-top: 7rem;
            }

            .dashboard-header h1 {
                font-size: 1.5rem;
            }

            .stat-card {
                padding: .85rem .9rem;
            }

            .stat-card .stat-value {
                font-size: 1.25rem;
            }

            .stat-grid {
                grid-template-columns: 1fr 1fr;
            }

            .table-card {
                padding: .75rem;
            }

            .table-card .table-toolbar {
                align-items: flex-start;
                flex-direction: column;
            }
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
        <!-- Logo in top right -->
        <img src="{{ asset('assets/cricket/vsh-logo-cricket.png') }}" class="logo" alt="VSH Cricket Premier League">
        <div class="container dashboard-shell">
            <div class="row justify-content-center">
                <div class="col-12">
                    @php
                        $totalRegistrations = $registrations->count();
                        $cashRegistrations = $registrations->where('payment_method', 'cash')->count();
                        $qrRegistrations = $registrations->where('payment_method', 'qr')->count();
                        $totalCollection = $registrations->sum('total_amount');
                    @endphp
                    <div class="dashboard-header">
                        <div>
                            <div class="dashboard-kicker">VSHPL 2.0 · Admin</div>
                            <h1>VSHPL Registration Dashboard</h1>
                            <p>Manage players, guests, jerseys and payments.</p>
                        </div>
                        <a href="{{ route('export.registrations.list') }}" class="btn btn-warning"><i
                                class="fas fa-file-csv me-1"></i> Export CSV</a>
                    </div>
                    <div class="stat-grid">
                        <div class="stat-card"><span class="stat-label">Registrations</span><span
                                class="stat-value">{{ $totalRegistrations }}</span></div>
                        <div class="stat-card"><span class="stat-label">Cash payments</span><span
                                class="stat-value">{{ $cashRegistrations }}</span></div>
                        <div class="stat-card"><span class="stat-label">QR payments</span><span
                                class="stat-value">{{ $qrRegistrations }}</span></div>
                        <div class="stat-card"><span class="stat-label">Expected collection</span><span
                                class="stat-value">Rs {{ number_format($totalCollection) }}</span></div>
                    </div>
                    <!-- Table Card -->
                    <div class="table-card">
                        <div class="table-toolbar">
                            <div>
                                <h2>All registrations</h2><small class="text-white-50">Payment status is verified and updated by the admin.</small>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="example" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Profile Image</th>
                                        <th>Reservation Code</th>
                                        <th>Full Name</th>
                                        <th>Flat No</th>
                                        <th>Wing</th>
                                        <th>Contact No</th>
                                        <th>Email</th>
                                        <th>Team Category</th>
                                        <th>Player Roles</th>
                                        <th>T-Shirt Size</th>
                                        <th>Jersey No.</th>
                                        <th>Jersey Name</th>
                                        <th>Women</th>
                                        <th>Kids</th>
                                        <th>Additional Jerseys</th>
                                        <th>Food Coupons</th>
                                        <th>Total Amount</th>
                                        <th>Payment Method</th>
                                        <th>Owner</th>
                                        <th>Agreement</th>
                                        <th>Payment Status</th>
                                        <th>Sponsor PDF</th>
                                        <th>Payment Proof</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($registrations as $registration)
                                        <tr>
                                            <td>
                                                @if (str_contains($registration->profile_image, 'http') ||
                                                        str_contains($registration->profile_image, 'https') ||
                                                        $registration->profile_image == null)
                                                    <img src="{{ Avatar::create($registration->full_name)->toBase64() }}"
                                                        alt="Profile Image" width="50">
                                                @else
                                                    <img src="{{ asset($registration->profile_image) }}"
                                                        alt="Profile Image" width="50" height="50"
                                                        style="border-radius: 50%;">
                                                @endif
                                            </td>
                                            <td>{{ $registration->customer_code }}</td>
                                            <td>{{ $registration->full_name }}</td>
                                            <td>{{ $registration->house_number }}</td>
                                            <td>{{ $registration->wing }}</td>
                                            <td>{{ $registration->contact_number }}</td>
                                            <td>{{ $registration->email }}</td>
                                            <td>{{ $registration->team_category }}</td>
                                            <td>{{ $registration->player_roles }}</td>
                                            <td>{{ $registration->tshirt_size }}</td>
                                            <td>{{ $registration->jersey_number }}</td>
                                            <td>{{ $registration->jersey_name }}</td>
                                            <td>
                                                @forelse (($registration->women_details ?? []) as $woman)
                                                    {{ $woman['name'] ?? '-' }} ({{ $woman['jersey_size'] ?? '-' }},
                                                    #{{ $woman['jersey_number'] ?? '-' }})@if (!$loop->last)
                                                        ,
                                                    @endif
                                                @empty —
                                                @endforelse
                                            </td>
                                            <td>
                                                @forelse (($registration->kids_details ?? []) as $kid)
                                                    {{ $kid['name'] ?? '-' }} ({{ $kid['age'] ?? '-' }} yrs,
                                                    {{ $kid['jersey_size'] ?? '-' }},
                                                    #{{ $kid['jersey_number'] ?? '-' }})@if (!$loop->last)
                                                        ,
                                                    @endif
                                                @empty —
                                                @endforelse
                                            </td>
                                            <td>
                                                @forelse (($registration->additional_jerseys ?? []) as $jersey)
                                                    {{ $jersey['jersey_name'] ?? '-' }}
                                                    ({{ $jersey['jersey_size'] ?? '-' }},
                                                    #{{ $jersey['jersey_number'] ?? '-' }})@if (!$loop->last)
                                                        ,
                                                    @endif
                                                @empty —
                                                @endforelse
                                            </td>
                                            <td>{{ $registration->food_coupon_quantity ?? 1 }}</td>
                                            <td>Rs {{ number_format($registration->total_amount ?? 1000) }}</td>
                                            <td><span
                                                    class="payment-badge {{ ($registration->payment_method ?? 'qr') === 'cash' ? 'cash' : 'qr' }}"><i
                                                        class="fas {{ ($registration->payment_method ?? 'qr') === 'cash' ? 'fa-money-bill-wave' : 'fa-qrcode' }}"></i>{{ strtoupper($registration->payment_method ?? 'qr') }}</span>
                                            </td>
                                            <td>{{ $registration->is_owner ? 'Yes' : 'No' }}</td>
                                            <td>{{ $registration->agreement ? 'Yes' : 'No' }}</td>
                                            <td><span class="status-badge">{{ ucfirst($registration->payment) }}</span>
                                            </td>
                                            <td>
                                                @if ($registration->sponsor_pdf)
                                                    <a href="{{ asset($registration->sponsor_pdf) }}"
                                                        target="_blank">View PDF</a>
                                                @else
                                                    No PDF
                                                @endif
                                            </td>
                                            <td>
                                                @if ($registration->payment_screenshot)
                                                    <a href="{{ asset($registration->payment_screenshot) }}"
                                                        target="_blank">View Proof</a>
                                                @else
                                                    No Proof
                                                @endif
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-light edit-btn"
                                                    data-id="{{ $registration->id }}"
                                                    data-payment="{{ $registration->payment }}"
                                                    data-payment-method="{{ $registration->payment_method ?? 'qr' }}"
                                                    data-tshirt_size="{{ $registration->tshirt_size }}">
                                                    <i class="fas fa-edit" style="color: #000000;"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger delete-btn ms-1"
                                                    data-id="{{ $registration->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal for updating details -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel">Update Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="editForm">
                            <div class="mb-3">
                                <label for="paymentStatus" class="form-label">Payment Status</label>
                                <select class="form-select" id="paymentStatus" name="payment" required>
                                    <option value="pending">Pending</option>
                                    <option value="done">Done</option>
                                </select>
                                <small id="paymentStatusHint" class="text-muted d-block mt-2"></small>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="saveChanges">Save changes</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/2.3.6/js/dataTables.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous">
    </script>
    <script>
        new DataTable('#example', {
            pageLength: 5,
        });


        let currentId = null;
        let currentPaymentMethod = 'qr';

        // Handle edit button click
        $(document).on('click', '.edit-btn', function() {
            currentId = $(this).data('id');
            const currentPayment = $(this).data('payment');
            currentPaymentMethod = $(this).data('payment-method') || 'qr';

            $('#paymentStatus').val(String(currentPayment || '').toLowerCase()).prop('disabled', false);
            $('#paymentStatusHint').text('Admin verification: changing the status to Done sends a confirmation email to the participant.');
            $('#saveChanges').prop('disabled', false);
            $('#editModal').modal('show');
        });

        // Handle delete button click
        $(document).on('click', '.delete-btn', function() {
            const id = $(this).data('id');
            if (confirm('Are you sure you want to delete this registration?')) {
                $.ajax({
                    url: '{{ url('/vshpl/delete') }}/' + id,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            location.reload(); // Reload to show updated data
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function(xhr) {
                        alert('Error deleting registration');
                    }
                });
            }
        });

        // Handle save button click
        $('#saveChanges').on('click', function() {
            const payment = $('#paymentStatus').val();
            if (!currentId) return;

            const requestData = {
                _token: '{{ csrf_token() }}'
            };
            requestData.payment = payment;

            $.ajax({
                url: '{{ url('/vshpl/update-registration') }}/' + currentId,
                type: 'PUT',
                data: requestData,
                success: function(response) {
                    if (response.success) {
                        $('#editModal').modal('hide');
                        location.reload(); // Reload to show updated data
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function(xhr) {
                    const response = xhr.responseJSON || {};
                    const validationErrors = response.errors ? Object.values(response.errors).flat()
                        .join('\n') : '';
                    alert(validationErrors || response.message || 'Error updating registration');
                }
            });
        });
    </script>
    <div class="site-credit">
        Designed by <a href="https://technofra.com/" target="_blank">Technofra</a>
        <span class="tagline">Web Presence &amp; Branding</span>
    </div>
</body>

</html>
