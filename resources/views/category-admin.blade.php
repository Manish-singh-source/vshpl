@php
    $isKids = $category === 'kids';
    $other = $isKids ? 'women' : 'kids';

    $isPaid = fn ($r) => $r->payment === 'Done';
    $totalRegistrations = $registrations->count();
    $paidRegistrations = $registrations->filter($isPaid)->count();
    $pendingRegistrations = $totalRegistrations - $paidRegistrations;
    $cashRegistrations = $registrations->where('payment_method', 'cash')->count();
    $qrRegistrations = $registrations->where('payment_method', 'qr')->count();
    $cashAmount = $registrations->where('payment_method', 'cash')->sum('total_amount');
    $qrAmount = $registrations->where('payment_method', 'qr')->sum('total_amount');
    $totalCollection = $registrations->sum('total_amount');
    $collectedAmount = $registrations->filter($isPaid)->sum('total_amount');
    $collectedPct = $totalCollection ? round(($collectedAmount / $totalCollection) * 100) : 0;

    $includedJerseys = $totalRegistrations;
    $additionalJerseys = $registrations->sum('additional_jersey_quantity');
    $foodCoupons = $registrations->sum(fn ($r) => $r->foodCoupons()['total']);
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $label }} Registrations | Dashboard</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/cricket/vsh-logo-cricket.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.6/css/dataTables.dataTables.css">
    @include('partials.vshpl-admin-styles')
</head>

<body>
    <div class="hero">
        <img src="{{ asset('assets/cricket/vsh-logo-cricket.png') }}" class="logo" alt="VSH Cricket Premier League">
        <div class="container dashboard-shell">
            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="dashboard-header">
                        <div>
                            <div class="dashboard-kicker">VSHPL 2.0 · Admin · {{ $label }}</div>
                            <h1>{{ $label }} Registration Dashboard</h1>
                            <p>Manage {{ strtolower($label) }} registrations, jerseys and payments.</p>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light"><i
                                    class="fas fa-arrow-left me-1"></i> Men Dashboard</a>
                            <a href="{{ route('admin.category', $other) }}" class="btn btn-outline-light"><i
                                    class="fas {{ $isKids ? 'fa-person-dress' : 'fa-child' }} me-1"></i>
                                {{ ucfirst($other) }} Registrations</a>
                            <a href="{{ route('admin.category.export', $category) }}" class="btn btn-warning"><i
                                    class="fas fa-file-csv me-1"></i> Export CSV</a>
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

                    <!-- Jersey & food stats -->
                    <div class="stat-section-title"><i class="fas fa-shirt"></i> Jerseys &amp; Food</div>
                    <div class="stat-grid">
                        <div class="stat-card jersey highlight">
                            <div class="stat-top"><span class="stat-label">Total jerseys</span><span
                                    class="stat-icon"><i class="fas fa-shirt"></i></span></div>
                            <span class="stat-value">{{ $includedJerseys + $additionalJerseys }}</span>
                            <span class="stat-sub">All jerseys to print</span>
                        </div>
                        <div class="stat-card jersey">
                            <div class="stat-top"><span class="stat-label">{{ $label }} jerseys</span><span
                                    class="stat-icon"><i class="fas {{ $isKids ? 'fa-child' : 'fa-person-dress' }}"></i></span></div>
                            <span class="stat-value">{{ $includedJerseys }}</span>
                            <span class="stat-sub">1 included per registration</span>
                        </div>
                        <div class="stat-card jersey">
                            <div class="stat-top"><span class="stat-label">Additional jerseys</span><span
                                    class="stat-icon"><i class="fas fa-plus"></i></span></div>
                            <span class="stat-value">{{ $additionalJerseys }}</span>
                            <span class="stat-sub">Rs {{ number_format($additionalJerseys * 250) }} extra</span>
                        </div>
                        <div class="stat-card jersey">
                            <div class="stat-top"><span class="stat-label">Food coupons</span><span
                                    class="stat-icon"><i class="fas fa-utensils"></i></span></div>
                            <span class="stat-value">{{ $foodCoupons }}</span>
                            <span class="stat-sub">{{ $totalRegistrations }} included &middot;
                                {{ $foodCoupons - $totalRegistrations }} additional</span>
                        </div>
                    </div>

                    <!-- Table Card -->
                    <div class="table-card">
                        <div class="table-toolbar">
                            <div>
                                <h2>All {{ strtolower($label) }} registrations</h2><small class="text-white-50">Payment
                                    status is verified and updated by the admin.</small>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="example" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Profile Image</th>
                                        <th>Reservation Code</th>
                                        <th>Full Name</th>
                                        @if ($isKids)
                                            <th>Age</th>
                                            <th>Parent / Guardian</th>
                                        @endif
                                        <th>Flat No</th>
                                        <th>Wing</th>
                                        <th>Contact No</th>
                                        <th>Email</th>
                                        <th>Player Role</th>
                                        <th>T-Shirt Size</th>
                                        <th>Jersey No.</th>
                                        <th>Jersey Name</th>
                                        <th>Additional Jerseys</th>
                                        <th>Food Coupons</th>
                                        <th>Total Amount</th>
                                        <th>Payment Method</th>
                                        @unless ($isKids)
                                            <th>Owner</th>
                                            <th>Sponsor</th>
                                        @endunless
                                        <th>Payment Status</th>
                                        <th>Payment Proof</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($registrations as $registration)
                                        @php
                                            $rowData = $registration->only(['customer_code', 'full_name', 'age', 'guardian_name', 'house_number', 'wing', 'contact_number', 'email', 'player_roles', 'tshirt_size', 'jersey_number', 'jersey_name', 'is_owner', 'is_sponsor', 'agreement', 'payment', 'payment_method', 'additional_jerseys', 'food_coupon_quantity', 'registration_fee', 'total_amount']);
                                            $rowData['team_category'] = $label;
                                            $rowData['photo_url'] = $registration->profile_image ? asset($registration->profile_image) : null;
                                            $rowData['proof_url'] = $registration->payment_screenshot ? asset($registration->payment_screenshot) : null;
                                            $rowData['registered_at'] = optional($registration->created_at)->format('d M Y, h:i A');
                                            $food = $registration->foodCoupons();
                                            $rowData['food_label'] = $food['label'];
                                            $isDone = $registration->payment === 'Done';
                                            $isCash = $registration->payment_method === 'cash';
                                        @endphp
                                        <tr data-id="{{ $registration->id }}" data-registration="{{ json_encode($rowData) }}">
                                            <td>
                                                @if ($registration->profile_image)
                                                    <img src="{{ asset($registration->profile_image) }}"
                                                        alt="Profile Image" width="50" height="50"
                                                        style="border-radius: 50%; object-fit: cover;">
                                                @else
                                                    <span class="d-inline-grid rounded-circle text-dark fw-bold"
                                                        style="width:50px;height:50px;place-items:center;background:#ffcc00">{{ strtoupper(substr($registration->full_name, 0, 1)) }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $registration->customer_code }}</td>
                                            <td>{{ $registration->full_name }}</td>
                                            @if ($isKids)
                                                <td>{{ $registration->age }}</td>
                                                <td>{{ $registration->guardian_name }}</td>
                                            @endif
                                            <td>{{ $registration->house_number }}</td>
                                            <td>{{ $registration->wing }}</td>
                                            <td>{{ $registration->contact_number }}</td>
                                            <td>{{ $registration->email }}</td>
                                            <td>{{ $registration->player_roles }}</td>
                                            <td>{{ $registration->tshirt_size }}</td>
                                            <td>{{ $registration->jersey_number }}</td>
                                            <td>{{ $registration->jersey_name }}</td>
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
                                            <td style="white-space: nowrap;" data-order="{{ $food['total'] }}">
                                                {{ $food['label'] }}</td>
                                            <td data-order="{{ $registration->total_amount }}">Rs
                                                {{ number_format($registration->total_amount) }}</td>
                                            <td><span class="payment-badge {{ $isCash ? 'cash' : 'qr' }}"><i
                                                        class="fas {{ $isCash ? 'fa-money-bill-wave' : 'fa-qrcode' }}"></i>{{ strtoupper($registration->payment_method) }}</span>
                                            </td>
                                            @unless ($isKids)
                                                <td>{{ $registration->is_owner ? 'Yes' : 'No' }}</td>
                                                <td>{{ $registration->is_sponsor ? 'Yes' : 'No' }}</td>
                                            @endunless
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
                                            <td>
                                                <div class="action-group">
                                                    <button type="button" class="action-btn view view-btn"
                                                        title="View details"><i class="fas fa-eye"></i></button>
                                                    <button type="button" class="action-btn edit edit-btn"
                                                        title="Edit {{ $isKids ? 'kid' : 'player' }}"><i class="fas fa-pen"></i></button>
                                                    <button type="button" class="action-btn delete delete-btn"
                                                        title="Delete"><i class="fas fa-trash"></i></button>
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

        <!-- Modal: edit details -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content edit-modal">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel">Edit {{ $isKids ? 'Kid' : 'Player' }} <span
                                id="editCode" class="badge bg-warning text-dark ms-2"></span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="editErrors" class="alert alert-danger d-none"></div>
                        <form id="editForm" novalidate>
                            <h6 class="edit-section">{{ $isKids ? 'Kid' : 'Player' }} details</h6>
                            <div class="row g-3">
                                <div class="col-md-6"><label class="form-label" for="e_full_name">Full name</label>
                                    <input type="text" class="form-control" id="e_full_name" maxlength="255"></div>
                                @if ($isKids)
                                    <div class="col-md-2"><label class="form-label" for="e_age">Age</label>
                                        <input type="number" class="form-control" id="e_age" min="1" max="18"></div>
                                    <div class="col-md-4"><label class="form-label" for="e_guardian_name">Parent /
                                            guardian</label>
                                        <input type="text" class="form-control" id="e_guardian_name" maxlength="255"></div>
                                @endif
                                <div class="col-md-3"><label class="form-label" for="e_house_number">Flat no</label>
                                    <input type="text" class="form-control" id="e_house_number" maxlength="255"></div>
                                <div class="col-md-3"><label class="form-label" for="e_wing">Wing</label>
                                    <select class="form-select" id="e_wing">
                                        @foreach (['A', 'B', 'C', 'D', 'E'] as $w)
                                            <option value="{{ $w }}">{{ $w }}</option>
                                        @endforeach
                                    </select></div>
                                <div class="col-md-4"><label class="form-label" for="e_contact_number">Contact no</label>
                                    <input type="text" class="form-control" id="e_contact_number" maxlength="10"
                                        inputmode="numeric"></div>
                                <div class="col-md-5"><label class="form-label" for="e_email">Email</label>
                                    <input type="email" class="form-control" id="e_email"></div>
                                <div class="col-md-4"><label class="form-label" for="e_player_roles">Player role</label>
                                    <select class="form-select" id="e_player_roles">
                                        @foreach (['Batsman', 'Bowler', 'All-rounder', 'Wicket-keeper'] as $role)
                                            <option value="{{ $role }}">{{ $role }}</option>
                                        @endforeach
                                    </select></div>
                                <div class="col-md-3"><label class="form-label" for="e_jersey_name">Jersey name</label>
                                    <input type="text" class="form-control text-uppercase" id="e_jersey_name"
                                        maxlength="15"></div>
                                <div class="col-md-2"><label class="form-label" for="e_jersey_number">Jersey no</label>
                                    <input type="text" class="form-control" id="e_jersey_number" maxlength="3"
                                        inputmode="numeric"></div>
                                <div class="col-md-3"><label class="form-label" for="e_tshirt_size">T-shirt size</label>
                                    <select class="form-select" id="e_tshirt_size"></select></div>
                                <div class="col-md-3"><label class="form-label" for="e_food_coupon_quantity">Food coupons
                                        bought <small class="text-muted">(incl. 1 free)</small></label>
                                    <input type="number" class="form-control" id="e_food_coupon_quantity" min="1"
                                        max="10">
                                    <small class="text-muted d-block mt-1">Hand out: <strong
                                            id="e_food_label"></strong></small></div>
                                @unless ($isKids)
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
                                @endunless
                            </div>

                            <h6 class="edit-section">Additional jerseys <button type="button"
                                    class="btn btn-sm btn-outline-primary add-row"><i class="fas fa-plus"></i>
                                    Add</button></h6>
                            <div id="list-jerseys" class="row-list"></div>

                            <h6 class="edit-section">Payment</h6>
                            <div class="row g-3 align-items-end">
                                <div class="col-md-4"><label class="form-label" for="e_payment_method">Payment
                                        method</label>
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

        <!-- Modal: view details -->
        <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content view-modal">
                    <div class="modal-header">
                        <h5 class="modal-title" id="viewModalLabel">{{ $isKids ? 'Kid' : 'Player' }} Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="viewBody"></div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-warning" id="viewToEdit"><i class="fas fa-pen"></i> Edit
                            {{ $isKids ? 'kid' : 'player' }}</button>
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
                            <input type="radio" name="status_choice" id="statusPending" value="Pending">
                            <label for="statusPending"><i class="fas fa-clock"></i> Pending</label>
                            <input type="radio" name="status_choice" id="statusDone" value="Done">
                            <label for="statusDone"><i class="fas fa-circle-check"></i> Done</label>
                        </div>
                        <div id="statusEmailNote" class="alert alert-info small mt-3 mb-0 d-none">
                            <i class="fas fa-envelope"></i> Marking as <strong>Done</strong> will send the final
                            confirmation email.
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

    <div class="site-credit">
        Designed by <a href="https://technofra.com/" target="_blank">Technofra</a>
        <span class="tagline">Web Presence &amp; Branding</span>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/2.3.6/js/dataTables.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous">
    </script>
    <script>
        const table = new DataTable('#example', {
            pageLength: 5,
        });

        const BASE = @json(url('/vshpl/admin/' . $category));
        const CSRF = @json(csrf_token());
        const IS_KIDS = @json($isKids);

        // Same "Pending" / "Done" values the men's dashboard works with
        const money = v => 'Rs ' + Number(v || 0).toLocaleString('en-IN');
        const methodLabel = m => m === 'cash' ? 'Cash' : 'QR / UPI';
        const isDone = p => String(p || '').toLowerCase() === 'done';

        function esc(v) {
            return $('<div>').text(v ?? '').html();
        }

        function initials(name) {
            const letter = esc(String(name || '?').trim().charAt(0).toUpperCase());
            return `<span class="d-inline-grid rounded-circle text-dark fw-bold flex-shrink-0"
                style="width:72px;height:72px;place-items:center;background:#ffcc00;font-size:1.8rem">${letter}</span>`;
        }

        // ---------- Edit ----------
        const SIZES = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
        const FIELDS = ['full_name', 'house_number', 'wing', 'contact_number', 'email', 'player_roles', 'tshirt_size',
            'jersey_number', 'jersey_name', 'food_coupon_quantity'
        ].concat(IS_KIDS ? ['age', 'guardian_name'] : []);
        let currentId = null;
        let currentFee = 600;
        const editModal = () => bootstrap.Modal.getOrCreateInstance(document.getElementById('editModal'));

        function sizeOptions(selected) {
            return SIZES.map(s => `<option value="${s}" ${s === selected ? 'selected' : ''}>${s}</option>`).join('');
        }

        // One editable additional-jersey row
        function rowHtml(d = {}) {
            return `<div class="row g-2 align-items-center list-row mb-2">
                <div class="col"><input type="text" class="form-control form-control-sm text-uppercase" data-f="jersey_name" placeholder="Jersey name" maxlength="15" value="${esc(d.jersey_name)}" aria-label="Jersey name"></div>
                <div class="col-md-2"><input type="text" class="form-control form-control-sm" data-f="jersey_number" placeholder="No." maxlength="3" value="${esc(d.jersey_number)}" aria-label="Jersey number"></div>
                <div class="col-md-2"><select class="form-select form-select-sm" data-f="jersey_size" aria-label="Jersey size">${sizeOptions(d.jersey_size || 'M')}</select></div>
                <div class="col-auto"><button type="button" class="btn btn-sm btn-outline-danger remove-row" title="Remove"><i class="fas fa-times"></i></button></div>
            </div>`;
        }

        function toggleEmpty() {
            const $list = $('#list-jerseys');
            $list.find('.empty-note').remove();
            if (!$list.find('.list-row').length) $list.append('<div class="empty-note">None</div>');
        }

        function readJerseys() {
            return $('#list-jerseys .list-row').map(function() {
                const row = {};
                $(this).find('[data-f]').each(function() {
                    row[$(this).data('f')] = $(this).val().trim();
                });
                return row;
            }).get();
        }

        // Live total, same formula as the registration form / server
        function updateTotal() {
            const jerseys = $('#list-jerseys .list-row').length;
            const food = Math.max(1, parseInt($('#e_food_coupon_quantity').val(), 10) || 1);
            $('#e_total').text(money(currentFee + (food - 1) * 250 + jerseys * 250));
            $('#e_food_label').text('1 + ' + (food - 1) + ' = ' + food + ' total');
        }

        function openEdit($row) {
            const r = $row.data('registration') || {};
            currentId = $row.data('id');
            currentFee = parseInt(r.registration_fee, 10) || 600;

            $('#editCode').text(r.customer_code || '');
            $('#e_tshirt_size').html(sizeOptions(r.tshirt_size));
            FIELDS.forEach(f => $('#e_' + f).val(r[f] ?? ''));
            $('#e_is_owner').prop('checked', !!r.is_owner);
            $('#e_is_sponsor').prop('checked', !!r.is_sponsor);
            $('#e_payment_method').val(r.payment_method || 'qr');

            const $list = $('#list-jerseys').empty();
            (r.additional_jerseys || []).forEach(d => $list.append(rowHtml(d)));
            toggleEmpty();

            $('#editErrors').addClass('d-none').empty();
            updateTotal();
            $('#saveChanges').prop('disabled', false);
            editModal().show();
        }

        $(document).on('click', '.edit-btn', function() {
            openEdit($(this).closest('tr'));
        });

        $('#editForm .add-row').on('click', function() {
            $('#list-jerseys').find('.empty-note').remove();
            $('#list-jerseys').append(rowHtml());
            updateTotal();
        });

        $(document).on('click', '#list-jerseys .remove-row', function() {
            $(this).closest('.list-row').remove();
            toggleEmpty();
            updateTotal();
        });

        $('#e_food_coupon_quantity').on('input', updateTotal);
        $('#e_contact_number').on('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
        });

        $('#saveChanges').on('click', function() {
            if (!currentId) return;

            const payload = {
                payment_method: $('#e_payment_method').val(),
                additional_jerseys: readJerseys(),
            };
            FIELDS.forEach(f => {
                payload[f] = String($('#e_' + f).val() ?? '').trim();
            });
            payload.food_coupon_quantity = parseInt(payload.food_coupon_quantity, 10) || 1;
            if (!IS_KIDS) {
                payload.is_owner = $('#e_is_owner').is(':checked');
                payload.is_sponsor = $('#e_is_sponsor').is(':checked');
            }

            const $btn = $(this).prop('disabled', true).text('Saving...');
            $('#editErrors').addClass('d-none').empty();

            $.ajax({
                url: `${BASE}/${currentId}`,
                type: 'PUT',
                contentType: 'application/json',
                data: JSON.stringify(payload),
                headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                success: function(response) {
                    if (response.success) {
                        editModal().hide();
                        location.reload();
                    } else {
                        $('#editErrors').removeClass('d-none').text(response.message || 'Error updating registration');
                    }
                },
                error: function(xhr) {
                    const response = xhr.responseJSON || {};
                    const list = response.errors ? Object.values(response.errors).flat() : [response.message ||
                        'Error updating registration'
                    ];
                    // e.g. "additional_jerseys.0.jersey_name" -> "Additional jersey #1 jersey name"
                    const pretty = list.map(m => m.replace(/additional_jerseys\.(\d+)\.(\w+)/g,
                        (_, i, f) => 'Additional jersey #' + (+i + 1) + ' ' + f.replace(/_/g, ' ')));
                    $('#editErrors').removeClass('d-none').html('<ul class="mb-0">' + pretty.map(m => '<li>' + esc(m) +
                        '</li>').join('') + '</ul>');
                    $('#editModal .modal-body').scrollTop(0);
                },
                complete: function() {
                    $btn.prop('disabled', false).text('Save changes');
                }
            });
        });

        // ---------- View details ----------
        let viewRow = null;

        $('#viewToEdit').on('click', function() {
            if (!viewRow) return;
            $('#viewModal').one('hidden.bs.modal', () => openEdit(viewRow));
            bootstrap.Modal.getOrCreateInstance(document.getElementById('viewModal')).hide();
        });

        $(document).on('click', '.view-btn', function() {
            viewRow = $(this).closest('tr');
            const r = viewRow.data('registration') || {};
            const item = (label, value) =>
                `<div class="view-item"><small>${label}</small><span>${value}</span></div>`;
            const statusBadge = isDone(r.payment) ?
                '<span class="badge bg-success">Done</span>' : '<span class="badge bg-warning text-dark">Pending</span>';

            const extras = r.additional_jerseys || [];
            const extrasHtml = extras.length ? `<h6 class="edit-section">Additional jerseys (${extras.length})</h6>
                <div class="table-responsive"><table class="table table-sm table-bordered view-table mb-0">
                <thead class="table-light"><tr><th>Jersey name</th><th>No.</th><th>Size</th></tr></thead><tbody>` +
                extras.map(j => `<tr><td>${esc(j.jersey_name)}</td><td>${esc(j.jersey_number)}</td><td>${esc(j.jersey_size)}</td></tr>`).join('') +
                '</tbody></table></div>' : '';

            $('#viewBody').html(`
                <div class="view-hero">
                    ${r.photo_url ? `<img src="${esc(r.photo_url)}" alt="">` : initials(r.full_name)}
                    <div>
                        <h4>${esc(r.full_name)}</h4>
                        <div class="meta"><span class="badge bg-warning text-dark">${esc(r.customer_code)}</span>
                            ${r.registered_at ? '&middot; Registered ' + esc(r.registered_at) : ''}</div>
                    </div>
                </div>

                <h6 class="edit-section">${IS_KIDS ? 'Kid' : 'Player'} details</h6>
                <div class="view-grid">
                    ${item(IS_KIDS ? "Kid's full name" : "Player's full name", esc(r.full_name))}
                    ${IS_KIDS ? item('Age', esc(r.age) + ' yrs') + item('Parent / guardian', esc(r.guardian_name)) : ''}
                    ${item('Flat / Wing', esc(r.house_number) + ', Wing ' + esc(r.wing))}
                    ${item('Contact no', `<a href="tel:${esc(r.contact_number)}">${esc(r.contact_number)}</a>`)}
                    ${item('Email', `<a href="mailto:${esc(r.email)}">${esc(r.email)}</a>`)}
                    ${item('Team category', esc(r.team_category))}
                    ${item('Player role', esc(r.player_roles))}
                    ${item('Jersey', esc(r.jersey_name) + ' #' + esc(r.jersey_number))}
                    ${item('T-shirt size', esc(r.tshirt_size))}
                    ${IS_KIDS ? '' : item('Team owner', r.is_owner ? 'Yes' : 'No') + item('Sponsor', r.is_sponsor ? 'Yes' : 'No')}
                    ${item('Agreement', r.agreement ? 'Yes' : 'No')}
                </div>

                ${extrasHtml}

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
            bootstrap.Modal.getOrCreateInstance(document.getElementById('viewModal')).show();
        });

        // ---------- Quick payment status change ----------
        let statusRowId = null;
        let statusOriginal = 'Pending';
        const statusModal = () => bootstrap.Modal.getOrCreateInstance(document.getElementById('statusModal'));

        $(document).on('click', '.status-btn', function() {
            const $row = $(this).closest('tr');
            const r = $row.data('registration') || {};
            statusRowId = $row.data('id');
            statusOriginal = isDone(r.payment) ? 'Done' : 'Pending';

            $('#statusCode').text(r.customer_code || '');
            $('#statusName').text(r.full_name || '');
            $('#statusAmount').text(money(r.total_amount));
            $('#statusMethod').text(methodLabel(r.payment_method));
            $('input[name="status_choice"][value="' + statusOriginal + '"]').prop('checked', true);
            $('#statusError').addClass('d-none').empty();
            $('#statusEmailNote').addClass('d-none');
            statusModal().show();
        });

        $('input[name="status_choice"]').on('change', function() {
            $('#statusEmailNote').toggleClass('d-none', !(this.value === 'Done' && statusOriginal !== 'Done'));
        });

        $('#saveStatus').on('click', function() {
            const choice = $('input[name="status_choice"]:checked').val();
            if (!statusRowId || !choice) return;
            if (choice === statusOriginal) {
                statusModal().hide();
                return;
            }

            const $btn = $(this).prop('disabled', true).text('Updating...');
            $.ajax({
                url: `${BASE}/${statusRowId}/payment`,
                type: 'PATCH',
                contentType: 'application/json',
                data: JSON.stringify({ payment: choice }),
                headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                success: function(response) {
                    if (response.success) {
                        statusModal().hide();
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

        // ---------- Delete ----------
        $(document).on('click', '.delete-btn', function() {
            const $row = $(this).closest('tr');
            const r = $row.data('registration') || {};
            if (!confirm(`Delete registration ${r.customer_code} (${r.full_name})? This cannot be undone.`)) return;

            $.ajax({
                url: `${BASE}/${$row.data('id')}`,
                type: 'DELETE',
                headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                success: function(response) {
                    if (response.success) {
                        table.row($row[0]).remove().draw(false);
                    } else {
                        alert(response.message || 'Could not delete registration');
                    }
                },
                error: function(xhr) {
                    alert((xhr.responseJSON && xhr.responseJSON.message) || 'Could not delete registration');
                }
            });
        });
    </script>
</body>

</html>
