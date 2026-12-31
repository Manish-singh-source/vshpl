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
    @include('partials.vshpl-admin-styles')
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
                        $isPaid = fn ($r) => strtolower((string) $r->payment) === 'done';
                        $paidRegistrations = $registrations->filter($isPaid)->count();
                        $pendingRegistrations = $totalRegistrations - $paidRegistrations;
                        $collectedAmount = $registrations->filter($isPaid)->sum('total_amount');
                        $cashAmount = $registrations->where('payment_method', 'cash')->sum('total_amount');
                        $qrAmount = $registrations->where('payment_method', 'qr')->sum('total_amount');
                        $collectedPct = $totalCollection ? round(($collectedAmount / $totalCollection) * 100) : 0;

                        // ---- Jersey stats: player + women + kids + additional ----
                        $jerseyCounts = ['player' => 0, 'women' => 0, 'kids' => 0, 'additional' => 0];
                        foreach ($registrations as $reg) {
                            $groups = [
                                'player' => [['jersey_size' => $reg->tshirt_size]],
                                'women' => $reg->women_details ?? [],
                                'kids' => $reg->kids_details ?? [],
                                'additional' => $reg->additional_jerseys ?? [],
                            ];
                            foreach ($groups as $type => $items) {
                                foreach ($items as $item) {
                                    $size = strtoupper((string) ($item['jersey_size'] ?? ''));
                                    if ($size === '') {
                                        continue;
                                    }
                                    $jerseyCounts[$type]++;
                                }
                            }
                        }
                        $totalJerseys = array_sum($jerseyCounts);
                    @endphp
                    <div class="dashboard-header">
                        <div>
                            <div class="dashboard-kicker">VSHPL 2.0 · Admin</div>
                            <h1>VSHPL Registration Dashboard</h1>
                            <p>Manage players, guests, jerseys and payments.</p>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('admin.category', 'women') }}" class="btn text-white"
                                style="background:#e0368c"><i class="fas fa-person-dress me-1"></i> Women
                                Registrations</a>
                            <a href="{{ route('admin.category', 'kids') }}" class="btn text-white"
                                style="background:#7b5cff"><i class="fas fa-child me-1"></i> Kids Registrations</a>
                            <a href="{{ route('export.registrations.list') }}" class="btn btn-warning"><i
                                    class="fas fa-file-excel me-1"></i> Export Excel</a>
                        </div>
                    </div>
                    <!-- Overview stats -->
                    <div class="stat-section-title"><i class="fas fa-chart-bar"></i> Overview</div>
                    <div class="stat-grid">
                        <div class="stat-card accent-blue">
                            <div class="stat-top"><span class="stat-label">Registrations</span><span
                                    class="stat-icon"><i class="fas fa-users"></i></span></div>
                            <span class="stat-value">{{ $totalRegistrations }}</span>
                            <span class="stat-sub"><span class="dot green"></span>{{ $paidRegistrations }} paid
                                &nbsp;<span class="dot amber"></span>{{ $pendingRegistrations }} pending</span>
                        </div>
                        <div class="stat-card accent-orange">
                            <div class="stat-top"><span class="stat-label">Cash payments</span><span
                                    class="stat-icon"><i class="fas fa-money-bill-wave"></i></span></div>
                            <span class="stat-value">{{ $cashRegistrations }}</span>
                            <span class="stat-sub">Rs {{ number_format($cashAmount) }} expected in cash</span>
                        </div>
                        <div class="stat-card accent-purple">
                            <div class="stat-top"><span class="stat-label">QR payments</span><span
                                    class="stat-icon"><i class="fas fa-qrcode"></i></span></div>
                            <span class="stat-value">{{ $qrRegistrations }}</span>
                            <span class="stat-sub">Rs {{ number_format($qrAmount) }} via QR / UPI</span>
                        </div>
                        <div class="stat-card accent-green">
                            <div class="stat-top"><span class="stat-label">Expected collection</span><span
                                    class="stat-icon"><i class="fas fa-indian-rupee-sign"></i></span></div>
                            <span class="stat-value">Rs {{ number_format($totalCollection) }}</span>
                            <span class="stat-sub">Rs {{ number_format($collectedAmount) }} received
                                ({{ $collectedPct }}%)</span>
                            <div class="mini-progress"><span style="width: {{ $collectedPct }}%"></span></div>
                        </div>
                    </div>

                    <!-- Jersey stats -->
                    <div class="stat-section-title"><i class="fas fa-shirt"></i> Jerseys</div>
                    <div class="stat-grid">
                        <div class="stat-card jersey highlight">
                            <div class="stat-top"><span class="stat-label">Total jerseys</span><span
                                    class="stat-icon"><i class="fas fa-shirt"></i></span></div>
                            <span class="stat-value">{{ $totalJerseys }}</span>
                            <span class="stat-sub">All jerseys to print</span>
                        </div>
                        <div class="stat-card jersey">
                            <div class="stat-top"><span class="stat-label">Player jerseys</span><span
                                    class="stat-icon"><i class="fas fa-baseball-bat-ball"></i></span></div>
                            <span class="stat-value">{{ $jerseyCounts['player'] }}</span>
                            <span class="stat-sub">1 included per player</span>
                        </div>
                        <div class="stat-card jersey">
                            <div class="stat-top"><span class="stat-label">Women &amp; kids jerseys</span><span
                                    class="stat-icon"><i class="fas fa-user-group"></i></span></div>
                            <span class="stat-value">{{ $jerseyCounts['women'] + $jerseyCounts['kids'] }}</span>
                            <span class="stat-sub">{{ $jerseyCounts['women'] }} women &middot; {{ $jerseyCounts['kids'] }}
                                kids</span>
                        </div>
                        <div class="stat-card jersey">
                            <div class="stat-top"><span class="stat-label">Additional jerseys</span><span
                                    class="stat-icon"><i class="fas fa-plus"></i></span></div>
                            <span class="stat-value">{{ $jerseyCounts['additional'] }}</span>
                            <span class="stat-sub">Rs {{ number_format($jerseyCounts['additional'] * 250) }} extra</span>
                        </div>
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
                                        <th>Sponsor</th>
                                        <th>Agreement</th>
                                        <th>Payment Status</th>
                                        <th>Payment Proof</th>
                                        <th>Registered On</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($registrations as $registration)
                                        @php
                                            $rowData = $registration->only(['customer_code', 'full_name', 'house_number', 'wing', 'contact_number', 'email', 'team_category', 'player_roles', 'tshirt_size', 'jersey_number', 'jersey_name', 'is_owner', 'is_sponsor', 'agreement', 'payment', 'payment_method', 'food_coupon_quantity', 'women_details', 'kids_details', 'additional_jerseys', 'registration_fee', 'total_amount']);
                                            $hasPhoto = $registration->profile_image && !str_contains($registration->profile_image, 'http');
                                            $rowData['photo_url'] = $hasPhoto ? asset($registration->profile_image) : Avatar::create($registration->full_name)->toBase64();
                                            $rowData['proof_url'] = $registration->payment_screenshot ? asset($registration->payment_screenshot) : null;
                                            // Saved in UTC, shown in India time
                                            $rowData['registered_at'] = $registration->created_at?->copy()->timezone('Asia/Kolkata')->format('d M Y, h:i A');
                                            $isDone = strtolower((string) $registration->payment) === 'done';
                                            $food = $registration->foodCoupons();
                                            $rowData['food_label'] = $food['label'];
                                        @endphp
                                        <tr data-id="{{ $registration->id }}" data-registration="{{ json_encode($rowData) }}">
                                            <td>
                                                @if (!$hasPhoto)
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
                                            <td style="white-space: nowrap;" data-order="{{ $food['total'] }}"
                                                title="1 included + {{ $food['additional'] }} additional{{ $food['guests'] ? ' + ' . $food['guests'] . ' for women / kids' : '' }}">
                                                {{ $food['label'] }}</td>
                                            <td>Rs {{ number_format($registration->total_amount ?? 1000) }}</td>
                                            <td><span
                                                    class="payment-badge {{ ($registration->payment_method ?? 'qr') === 'cash' ? 'cash' : 'qr' }}"><i
                                                        class="fas {{ ($registration->payment_method ?? 'qr') === 'cash' ? 'fa-money-bill-wave' : 'fa-qrcode' }}"></i>{{ strtoupper($registration->payment_method ?? 'qr') }}</span>
                                            </td>
                                            <td>{{ $registration->is_owner ? 'Yes' : 'No' }}</td>
                                            <td>{{ $registration->is_sponsor ? 'Yes' : 'No' }}</td>
                                            <td>{{ $registration->agreement ? 'Yes' : 'No' }}</td>
                                            <td data-order="{{ $isDone ? 1 : 0 }}">
                                                <button type="button"
                                                    class="status-badge status-btn {{ $isDone ? 'done' : 'pending' }}"
                                                    title="Click to change payment status">
                                                    <i class="fas {{ $isDone ? 'fa-circle-check' : 'fa-clock' }}"></i>
                                                    {{ $isDone ? 'Done' : 'Pending' }}
                                                    <i class="fas fa-chevron-down caret"></i>
                                                </button>
                                            </td>
                                            <td>
                                                @if ($registration->payment_screenshot)
                                                    <a href="{{ asset($registration->payment_screenshot) }}"
                                                        target="_blank">View Proof</a>
                                                @else
                                                    No Proof
                                                @endif
                                            </td>
                                            <td style="white-space: nowrap;" data-order="{{ $registration->created_at?->timestamp ?? 0 }}">
                                                {{ $registration->created_at?->copy()->timezone('Asia/Kolkata')->format('d M Y') ?? '-' }}</td>
                                            <td>
                                                <div class="action-group">
                                                    <button type="button" class="action-btn view view-btn"
                                                        title="View details"><i class="fas fa-eye"></i></button>
                                                    <button type="button" class="action-btn edit edit-btn"
                                                        title="Edit player"><i class="fas fa-pen"></i></button>
                                                    <button type="button" class="action-btn delete delete-btn"
                                                        data-id="{{ $registration->id }}" title="Delete"><i
                                                            class="fas fa-trash"></i></button>
                                                </div>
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
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content edit-modal">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel">Edit Player <span id="editCode"
                                class="badge bg-warning text-dark ms-2"></span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="editErrors" class="alert alert-danger d-none"></div>
                        <form id="editForm" novalidate>
                            <h6 class="edit-section">Player details</h6>
                            <div class="row g-3">
                                <div class="col-md-6"><label class="form-label">Full name</label>
                                    <input type="text" class="form-control" id="e_full_name" maxlength="255"></div>
                                <div class="col-md-3"><label class="form-label">Flat no</label>
                                    <input type="text" class="form-control" id="e_house_number" maxlength="255"></div>
                                <div class="col-md-3"><label class="form-label">Wing</label>
                                    <select class="form-select" id="e_wing">
                                        @foreach (['A', 'B', 'C', 'D', 'E'] as $w)
                                            <option value="{{ $w }}">{{ $w }}</option>
                                        @endforeach
                                    </select></div>
                                <div class="col-md-4"><label class="form-label">Contact no</label>
                                    <input type="text" class="form-control" id="e_contact_number" maxlength="10"
                                        inputmode="numeric"></div>
                                <div class="col-md-5"><label class="form-label">Email</label>
                                    <input type="email" class="form-control" id="e_email"></div>
                                <div class="col-md-3"><label class="form-label">Team category</label>
                                    <input type="text" class="form-control" id="e_team_category" disabled></div>
                                <div class="col-md-4"><label class="form-label">Player role</label>
                                    <select class="form-select" id="e_player_roles">
                                        @foreach (['Batsman', 'Bowler', 'All-rounder', 'Wicket-keeper'] as $role)
                                            <option value="{{ $role }}">{{ $role }}</option>
                                        @endforeach
                                    </select></div>
                                <div class="col-md-3"><label class="form-label">Jersey name</label>
                                    <input type="text" class="form-control text-uppercase" id="e_jersey_name"
                                        maxlength="15"></div>
                                <div class="col-md-2"><label class="form-label">Jersey no</label>
                                    <input type="text" class="form-control" id="e_jersey_number" maxlength="3"
                                        inputmode="numeric"></div>
                                <div class="col-md-3"><label class="form-label">T-shirt size</label>
                                    <select class="form-select size-select" id="e_tshirt_size"></select></div>
                                <div class="col-md-3"><label class="form-label">Food coupons bought <small
                                            class="text-muted">(incl. 1 free)</small></label>
                                    <input type="number" class="form-control" id="e_food_coupon_quantity" min="1"
                                        max="10">
                                    <small class="text-muted d-block mt-1">Hand out: <strong
                                            id="e_food_label"></strong></small></div>
                                <div class="col-md-3 d-flex flex-column justify-content-end">
                                    <div class="form-check form-switch mb-1">
                                        <input class="form-check-input" type="checkbox" id="e_is_owner">
                                        <label class="form-check-label" for="e_is_owner">Team owner</label>
                                    </div>
                                    <div class="form-check form-switch mb-2">
                                        <input class="form-check-input" type="checkbox" id="e_is_sponsor">
                                        <label class="form-check-label" for="e_is_sponsor">Sponsor</label>
                                    </div>
                                </div>
                            </div>

                            <h6 class="edit-section">Women participants <button type="button"
                                    class="btn btn-sm btn-outline-primary add-row" data-list="women"><i
                                        class="fas fa-plus"></i> Add</button></h6>
                            <div id="list-women" class="row-list"></div>

                            <h6 class="edit-section">Kids participants <button type="button"
                                    class="btn btn-sm btn-outline-primary add-row" data-list="kids"><i
                                        class="fas fa-plus"></i> Add</button></h6>
                            <div id="list-kids" class="row-list"></div>

                            <h6 class="edit-section">Additional jerseys <button type="button"
                                    class="btn btn-sm btn-outline-primary add-row" data-list="jerseys"><i
                                        class="fas fa-plus"></i> Add</button></h6>
                            <div id="list-jerseys" class="row-list"></div>

                            <h6 class="edit-section">Payment</h6>
                            <div class="row g-3 align-items-end">
                                <div class="col-md-4"><label class="form-label">Payment method</label>
                                    <select class="form-select" id="e_payment_method">
                                        <option value="qr">QR / UPI</option>
                                        <option value="cash">Cash</option>
                                    </select></div>
                                <div class="col-md-4 ms-auto">
                                    <div class="total-box">Total: <strong id="e_total">Rs 0</strong></div>
                                </div>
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

        <!-- Modal: view player details -->
        <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content view-modal">
                    <div class="modal-header">
                        <h5 class="modal-title" id="viewModalLabel">Player Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="viewBody"></div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-warning" id="viewToEdit"><i class="fas fa-pen"></i> Edit
                            player</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal: change payment status -->
        <div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content edit-modal">
                    <div class="modal-header">
                        <h5 class="modal-title" id="statusModalLabel">Payment Status <span id="statusCode"
                                class="badge bg-warning text-dark ms-2"></span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="mb-3"><strong id="statusName"></strong> &middot; <span id="statusAmount"></span>
                            &middot; <span id="statusMethod"></span></p>
                        <div class="status-choice">
                            <input type="radio" name="status_choice" id="statusPending" value="pending">
                            <label for="statusPending"><i class="fas fa-clock"></i> Pending</label>
                            <input type="radio" name="status_choice" id="statusDone" value="done">
                            <label for="statusDone"><i class="fas fa-circle-check"></i> Done</label>
                        </div>
                        <div id="statusEmailNote" class="alert alert-info small mt-3 mb-0 d-none">
                            <i class="fas fa-envelope"></i> Marking as <strong>Done</strong> will send the final
                            confirmation email to the player.
                        </div>
                        <div id="statusError" class="alert alert-danger small mt-3 mb-0 d-none"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" id="saveStatus">Update status</button>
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
        let currentFee = 1000;
        const SIZES = ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL'];

        function esc(v) {
            return $('<div>').text(v ?? '').html();
        }

        function sizeOptions(selected) {
            return SIZES.map(s => `<option value="${s}" ${s === selected ? 'selected' : ''}>${s}</option>`).join('');
        }

        // One editable row of the women / kids / additional-jersey lists
        function rowHtml(type, d = {}) {
            const name = type === 'jerseys' ? '' :
                `<div class="col-md-4"><input type="text" class="form-control form-control-sm" data-f="name" placeholder="Name" value="${esc(d.name)}"></div>`;
            const age = type === 'kids' ?
                `<div class="col-md-1"><input type="number" class="form-control form-control-sm" data-f="age" placeholder="Age" min="1" max="18" value="${esc(d.age)}"></div>` : '';
            return `<div class="row g-2 align-items-center list-row mb-2" data-type="${type}">
                ${name}${age}
                <div class="col"><input type="text" class="form-control form-control-sm text-uppercase" data-f="jersey_name" placeholder="Jersey name" maxlength="15" value="${esc(d.jersey_name)}"></div>
                <div class="col-md-2"><input type="text" class="form-control form-control-sm" data-f="jersey_number" placeholder="No." maxlength="3" value="${esc(d.jersey_number)}"></div>
                <div class="col-md-2"><select class="form-select form-select-sm" data-f="jersey_size">${sizeOptions(d.jersey_size || 'M')}</select></div>
                <div class="col-auto"><button type="button" class="btn btn-sm btn-outline-danger remove-row" title="Remove"><i class="fas fa-times"></i></button></div>
            </div>`;
        }

        function renderList(type, items) {
            const $list = $('#list-' + type).empty();
            (items || []).forEach(d => $list.append(rowHtml(type, d)));
            toggleEmpty(type);
        }

        function toggleEmpty(type) {
            const $list = $('#list-' + type);
            $list.find('.empty-note').remove();
            if (!$list.find('.list-row').length) $list.append('<div class="empty-note">None</div>');
        }

        function readList(type) {
            return $('#list-' + type + ' .list-row').map(function() {
                const row = {};
                $(this).find('[data-f]').each(function() {
                    row[$(this).data('f')] = $(this).val().trim();
                });
                return row;
            }).get();
        }

        // Live total, same formula as the registration form / server
        function updateTotal() {
            const people = $('#list-women .list-row').length + $('#list-kids .list-row').length;
            const jerseys = $('#list-jerseys .list-row').length;
            const food = Math.max(1, parseInt($('#e_food_coupon_quantity').val(), 10) || 1);
            const total = currentFee + people * 500 + (food - 1) * 250 + jerseys * 250;
            $('#e_total').text('Rs ' + total.toLocaleString('en-IN'));
            // Same wording as Registration::foodCoupons()
            $('#e_food_label').text('1 + ' + (food - 1) + (people ? ' + ' + people + ' (guests)' : '') + ' = ' +
                (food + people) + ' total');
        }

        $('#e_tshirt_size').html(sizeOptions('M'));

        // Handle edit button click: fill the form with the player's current details
        $(document).on('click', '.edit-btn', function() {
            openEdit($(this).closest('tr'));
        });

        function openEdit($row) {
            const r = $row.data('registration') || {};
            currentId = $row.data('id');
            currentFee = parseInt(r.registration_fee, 10) || 1000;

            $('#editCode').text(r.customer_code || '');
            ['full_name', 'house_number', 'wing', 'contact_number', 'email', 'team_category', 'player_roles',
                'tshirt_size', 'jersey_number', 'jersey_name', 'food_coupon_quantity'
            ].forEach(f => $('#e_' + f).val(r[f] ?? ''));
            $('#e_is_owner').prop('checked', !!r.is_owner);
            $('#e_is_sponsor').prop('checked', !!r.is_sponsor);
            $('#e_payment_method').val(r.payment_method || 'qr');

            renderList('women', r.women_details);
            renderList('kids', r.kids_details);
            renderList('jerseys', r.additional_jerseys);

            $('#editErrors').addClass('d-none').empty();
            updateTotal();
            $('#saveChanges').prop('disabled', false);
            $('#editModal').modal('show');
        }

        const money = n => 'Rs ' + (parseInt(n, 10) || 0).toLocaleString('en-IN');
        const isDone = p => String(p || '').toLowerCase() === 'done';
        const methodLabel = m => (m === 'cash' ? 'Cash' : 'QR / UPI');

        // ---------- View details ----------
        let viewRow = null;

        $(document).on('click', '.view-btn', function() {
            viewRow = $(this).closest('tr');
            const r = viewRow.data('registration') || {};
            const item = (label, value) =>
                `<div class="view-item"><small>${label}</small><span>${value}</span></div>`;
            const statusBadge = isDone(r.payment) ?
                '<span class="badge bg-success">Done</span>' : '<span class="badge bg-warning text-dark">Pending</span>';

            const people = (title, rows, cols) => {
                if (!rows || !rows.length) return '';
                const head = cols.map(c => `<th>${c[0]}</th>`).join('');
                const body = rows.map(row => '<tr>' + cols.map(c => `<td>${esc(row[c[1]])}</td>`).join('') + '</tr>')
                    .join('');
                return `<h6 class="edit-section">${title} (${rows.length})</h6>
                    <div class="table-responsive"><table class="table table-sm table-bordered view-table mb-0">
                    <thead class="table-light"><tr>${head}</tr></thead><tbody>${body}</tbody></table></div>`;
            };
            const jerseyCols = [['Jersey name', 'jersey_name'], ['No.', 'jersey_number'], ['Size', 'jersey_size']];

            $('#viewBody').html(`
                <div class="view-hero">
                    <img src="${esc(r.photo_url)}" alt="">
                    <div>
                        <h4>${esc(r.full_name)}</h4>
                        <div class="meta"><span class="badge bg-warning text-dark">${esc(r.customer_code)}</span>
                            ${r.registered_at ? '&middot; Registered ' + esc(r.registered_at) : ''}</div>
                    </div>
                </div>

                <h6 class="edit-section">Player details</h6>
                <div class="view-grid">
                    ${item("Player's full name", esc(r.full_name))}
                    ${item('Flat / Wing', esc(r.house_number) + ', Wing ' + esc(r.wing))}
                    ${item('Contact no', `<a href="tel:${esc(r.contact_number)}">${esc(r.contact_number)}</a>`)}
                    ${item('Email', `<a href="mailto:${esc(r.email)}">${esc(r.email)}</a>`)}
                    ${item('Team category', esc(r.team_category))}
                    ${item('Player role', esc(r.player_roles))}
                    ${item('Jersey', esc(r.jersey_name) + ' #' + esc(r.jersey_number))}
                    ${item('T-shirt size', esc(r.tshirt_size))}
                    ${item('Team owner', r.is_owner ? 'Yes' : 'No')}
                    ${item('Sponsor', r.is_sponsor ? 'Yes' : 'No')}
                    ${item('Agreement', r.agreement ? 'Yes' : 'No')}
                </div>

                ${people('Women participants', r.women_details, [['Name', 'name']].concat(jerseyCols))}
                ${people('Kids participants', r.kids_details, [['Name', 'name'], ['Age', 'age']].concat(jerseyCols))}
                ${people('Additional jerseys', r.additional_jerseys, jerseyCols)}

                <h6 class="edit-section">Payment</h6>
                <div class="view-grid">
                    ${item('Food coupons', esc(r.food_label))}
                    ${item('Total amount', money(r.total_amount))}
                    ${item('Payment method', methodLabel(r.payment_method))}
                    ${item('Payment status', statusBadge)}
                </div>
                ${r.proof_url ? `<div class="mt-3"><small class="text-muted d-block mb-1">Payment proof</small>
                    <a href="${esc(r.proof_url)}" target="_blank"><img class="view-proof" src="${esc(r.proof_url)}" alt="Payment proof"></a></div>` : ''}
            `);
            $('#viewModal').modal('show');
        });

        $('#viewToEdit').on('click', function() {
            if (!viewRow) return;
            $('#viewModal').one('hidden.bs.modal', () => openEdit(viewRow)).modal('hide');
        });

        // ---------- Quick payment status change ----------
        let statusRowId = null;
        let statusOriginal = 'pending';

        $(document).on('click', '.status-btn', function() {
            const $row = $(this).closest('tr');
            const r = $row.data('registration') || {};
            statusRowId = $row.data('id');
            statusOriginal = isDone(r.payment) ? 'done' : 'pending';

            $('#statusCode').text(r.customer_code || '');
            $('#statusName').text(r.full_name || '');
            $('#statusAmount').text(money(r.total_amount));
            $('#statusMethod').text(methodLabel(r.payment_method));
            $('input[name="status_choice"][value="' + statusOriginal + '"]').prop('checked', true);
            $('#statusError').addClass('d-none').empty();
            $('#statusEmailNote').addClass('d-none');
            $('#statusModal').modal('show');
        });

        $('input[name="status_choice"]').on('change', function() {
            $('#statusEmailNote').toggleClass('d-none', !(this.value === 'done' && statusOriginal !== 'done'));
        });

        $('#saveStatus').on('click', function() {
            const choice = $('input[name="status_choice"]:checked').val();
            if (!statusRowId || !choice) return;
            if (choice === statusOriginal) {
                $('#statusModal').modal('hide');
                return;
            }

            const $btn = $(this).prop('disabled', true).text('Updating...');
            $.ajax({
                url: '{{ url('/vshpl/update-registration') }}/' + statusRowId,
                type: 'PUT',
                contentType: 'application/json',
                data: JSON.stringify({
                    payment: choice
                }),
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                success: function(response) {
                    if (response.success) {
                        $('#statusModal').modal('hide');
                        location.reload();
                    } else {
                        $('#statusError').removeClass('d-none').text(response.message || 'Could not update status');
                    }
                },
                error: function(xhr) {
                    const res = xhr.responseJSON || {};
                    $('#statusError').removeClass('d-none').text(res.errors ? Object.values(res.errors).flat().join(' ') :
                        (res.message || 'Could not update status'));
                },
                complete: function() {
                    $btn.prop('disabled', false).text('Update status');
                }
            });
        });

        $(document).on('click', '.add-row', function() {
            const type = $(this).data('list');
            $('#list-' + type).find('.empty-note').remove();
            $('#list-' + type).append(rowHtml(type));
            updateTotal();
        });

        $(document).on('click', '.remove-row', function() {
            const type = $(this).closest('.list-row').data('type');
            $(this).closest('.list-row').remove();
            toggleEmpty(type);
            updateTotal();
        });

        $('#e_food_coupon_quantity').on('input', updateTotal);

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
            if (!currentId) return;

            const payload = {
                full_name: $('#e_full_name').val().trim(),
                house_number: $('#e_house_number').val().trim(),
                wing: $('#e_wing').val(),
                contact_number: $('#e_contact_number').val().trim(),
                email: $('#e_email').val().trim(),
                player_roles: $('#e_player_roles').val(),
                tshirt_size: $('#e_tshirt_size').val(),
                jersey_number: $('#e_jersey_number').val().trim(),
                jersey_name: $('#e_jersey_name').val().trim(),
                is_owner: $('#e_is_owner').is(':checked'),
                is_sponsor: $('#e_is_sponsor').is(':checked'),
                food_coupon_quantity: parseInt($('#e_food_coupon_quantity').val(), 10) || 1,
                women_details: readList('women'),
                kids_details: readList('kids'),
                additional_jerseys: readList('jerseys'),
                payment_method: $('#e_payment_method').val(),
            };

            const $btn = $(this).prop('disabled', true).text('Saving...');
            $('#editErrors').addClass('d-none').empty();

            $.ajax({
                url: '{{ url('/vshpl/update-registration') }}/' + currentId,
                type: 'PUT',
                contentType: 'application/json',
                data: JSON.stringify(payload),
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                success: function(response) {
                    if (response.success) {
                        $('#editModal').modal('hide');
                        location.reload(); // Reload to show updated data
                    } else {
                        $('#editErrors').removeClass('d-none').text(response.message || 'Error updating registration');
                    }
                },
                error: function(xhr) {
                    const response = xhr.responseJSON || {};
                    const list = response.errors ? Object.values(response.errors).flat() : [response.message ||
                        'Error updating registration'
                    ];
                    // Make nested field names readable, e.g. "women_details.0.name" -> "Women #1 name"
                    const pretty = list.map(m => m.replace(/(women_details|kids_details|additional_jerseys)\.(\d+)\.(\w+)/g,
                        (_, l, i, f) => ({
                            women_details: 'Women',
                            kids_details: 'Kid',
                            additional_jerseys: 'Additional jersey'
                        } [l]) + ' #' + (+i + 1) + ' ' + f.replace(/_/g, ' ')));
                    $('#editErrors').removeClass('d-none').html('<ul class="mb-0">' + pretty.map(m => '<li>' + esc(m) +
                        '</li>').join('') + '</ul>');
                    $('#editModal .modal-body').scrollTop(0);
                },
                complete: function() {
                    $btn.prop('disabled', false).text('Save changes');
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
