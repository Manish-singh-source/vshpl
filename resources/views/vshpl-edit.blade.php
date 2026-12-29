{{-- /vshpl while registration is closed: email/mobile popup, then the player's photo, jersey size and payment screenshot. Nothing else is shown.
     The original registration form is index.blade.php (see config/vshpl.php). --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>VSH Cricket Premier League 2.0 | Edit Player Details</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/cricket/vsh-logo-cricket.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    @include('partials.vshpl-form-styles')
    <style>
        .code-strip { display: flex; align-items: center; justify-content: space-between; padding: .5rem 1rem; margin-bottom: 1rem; }
        .code-strip b { font-size: 1.5rem; }

        .basic-box { margin-top: 1.4rem; }
        .step-actions .btn-play, .step-actions .btn-ghost { white-space: nowrap; }

        @media (max-width: 575.98px) {
            .basic-box .field { margin-bottom: .9rem; }
            .basic-box .chip-group { grid-template-columns: repeat(4, 1fr); gap: .4rem; }
            .step-actions { gap: 8px; }
            .step-actions .btn-play, .step-actions .btn-ghost { font-size: 1.1rem; padding: .7rem 1rem; }
            .step-actions .btn-play { flex: 1; }
            .site-credit { position: static; width: fit-content; margin: 0 auto 1rem; }
        }
        .photo-field { text-align: center; padding: 1.2rem 1rem; border: 1.5px dashed var(--line); border-radius: 14px; background: var(--panel-2); margin-bottom: 10px; }
        .photo-field.missing { border-color: var(--gold); }
        .photo-field > strong { display: block; font-size: 1.15rem; }
        .photo-field .photo-hint { display: block; color: #b9c4d8; margin-bottom: .8rem; }
        .photo-field .btn-play { cursor: pointer; }
        .photo-field input:focus-visible + .btn-play { box-shadow: 0 0 0 3px #fff; filter: brightness(1.1); }
        .photo-circle { position: relative; display: grid; place-items: center; width: 130px; height: 130px; margin: 0 auto .8rem; border-radius: 50%; border: 3px solid var(--gold); background: linear-gradient(160deg, #1b2640, #0d1426); color: var(--gold); font-size: 2.4rem; overflow: hidden; cursor: pointer; }
        .photo-circle img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
        .closed-note { text-align: center; padding: 1rem 0; }
        .closed-note p { color: var(--muted); }
        .squad .field { text-align: left; }
        .squad .btn-play { width: 100%; }
    </style>
</head>

<body>
    <video class="hero-video" autoplay muted loop playsinline>
        <source src="{{ asset('assets/cricket_video_des.mp4') }}" type="video/mp4">
    </video>
    <div class="stadium-overlay"></div>

    <div class="page">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-8 col-xl-7">
                    <div class="form-card" id="formCard">
                        <div class="card-head">
                            <div class="brand-heading">
                                <img src="{{ asset('assets/cricket/vsh-logo-cricket.png') }}" class="form-logo"
                                    alt="VSH Cricket Premier League">
                                <div class="brand-copy">
                                    <h1>VSH Cricket Premier League <span class="version">2.0</span></h1>
                                </div>
                            </div>
                            <div class="title-strip"><span class="a">Edit</span><span class="b">Player Details</span></div>
                        </div>

                        <div class="card-body-inner">
                            @if (!$registration)
                                <div class="closed-note">
                                    <h2 class="section-title justify-content-center"><span class="name">Registrations are closed</span></h2>
                                    <p>All player entries are full. Already registered? Add your player photo, change your jersey size or upload your payment screenshot.</p>
                                    <button type="button" class="btn-play" data-bs-toggle="modal" data-bs-target="#emailModal">
                                        <i class="fas fa-pen"></i> Edit my details
                                    </button>
                                </div>
                            @else
                                @php
                                    $hasPhoto = (bool) $registration->profile_image;
                                @endphp

                                <form id="editForm" enctype="multipart/form-data" novalidate>
                                    <input type="hidden" name="edit_token" value="{{ $editToken }}">
                                    <div class="ticket code-strip">
                                        <small>Reservation Code</small>
                                        <b>{{ $registration->customer_code }}</b>
                                    </div>

                                    <div class="field photo-field {{ $hasPhoto ? '' : 'missing' }}">
                                        <label class="photo-circle" for="profileImage" id="photoCircle">
                                            <i class="fas fa-camera" aria-hidden="true"></i>
                                            @if ($hasPhoto)
                                                <img src="{{ asset($registration->profile_image) }}" alt="Your current photo" onerror="this.remove()">
                                            @endif
                                        </label>
                                        <strong id="photoTitle">{{ $hasPhoto ? 'Your player photo' : 'Upload your avatar' }}</strong>
                                        <span class="photo-hint" id="photoHint">{{ $hasPhoto ? 'You can replace it with a new one.' : 'Please add a clear photo of your face.' }}</span>
                                        <input type="file" id="profileImage" name="profile_image" class="visually-hidden" accept="image/jpeg,image/png,image/webp">
                                        <label class="btn-play" for="profileImage"><i class="fas fa-camera"></i> <span id="photoBtn">{{ $hasPhoto ? 'Change photo' : 'Choose photo' }}</span></label>
                                        <div class="field-error" role="alert"></div>
                                    </div>

                                    <section class="basic-box">
                                        <div class="field">
                                            <span class="field-label" id="sizeLabel">Jersey Size <span class="req">*</span></span>
                                            <div class="chip-group compact" role="radiogroup" aria-labelledby="sizeLabel">
                                                @foreach ($sizes as $size)
                                                    <div class="chip">
                                                        <input type="radio" name="tshirt_size" id="size{{ $size }}" value="{{ $size }}" @checked($registration->tshirt_size === $size)>
                                                        <label for="size{{ $size }}">{{ $size }}</label>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <div class="field-error" role="alert"></div>
                                        </div>

                                        {{-- The uploaded screenshot itself is not shown: it can contain bank details --}}
                                        <div class="field payment-field mb-0">
                                            <label class="field-label" for="paymentScreenshot">Payment Screenshot</label>
                                            <div class="dropzone" id="paymentDrop">
                                                <i class="fas fa-receipt"></i>
                                                <div class="dz-title" id="paymentTitle">{{ $registration->payment_screenshot ? 'Screenshot already uploaded' : 'Tap to upload payment screenshot' }}</div>
                                                <div class="dz-sub" id="paymentHint">{{ $registration->payment_screenshot ? 'Tap only if you need to replace it.' : 'Only if you paid the registration fee online.' }}</div>
                                                <input type="file" id="paymentScreenshot" name="payment_screenshot" accept="image/jpeg,image/png,image/webp">
                                            </div>
                                            <img id="paymentPreview" class="payment-preview" alt="Payment screenshot preview">
                                            <div class="field-error" role="alert"></div>
                                        </div>
                                    </section>

                                    <div id="errorMessages" class="server-errors" role="alert"></div>

                                    <div class="step-actions">
                                        <a href="{{ route('register.form') }}" class="btn-ghost"><i class="fas fa-arrow-left"></i> Cancel</a>
                                        <button type="submit" class="btn-play" id="saveBtn"><i class="fas fa-check"></i> <span>Save Changes</span></button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (!$registration)
        <div class="modal fade" id="emailModal" tabindex="-1" aria-labelledby="emailModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content squad">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="modal-body">
                        <div class="trophy"><i class="fas fa-camera"></i></div>
                        <h3 id="emailModalLabel">Find your entry</h3>
                        <p>Enter the email or mobile number you registered with to update your photo, jersey size or payment screenshot.</p>
                        <form id="emailForm" novalidate>
                            <div class="field">
                                <label class="field-label" for="lookupContact">Registered Email or Mobile Number</label>
                                <div class="input-icon">
                                    <i class="fas fa-user"></i>
                                    <input type="text" class="form-control" id="lookupContact" name="contact" inputmode="email" autocapitalize="none" spellcheck="false"
                                        placeholder="Email or 10-digit mobile" autocomplete="email" maxlength="255">
                                </div>
                                <div class="field-error" role="alert"></div>
                            </div>
                            <button type="submit" class="btn-play"><span>Continue</span> <i class="fas fa-arrow-right"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="modal fade" id="savedModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false"
            aria-labelledby="savedModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content squad">
                    <div class="modal-body">
                        <div class="trophy"><i class="fas fa-check"></i></div>
                        <h3 id="savedModalLabel">Details updated</h3>
                        <p>Your changes have been saved.</p>
                        <a href="{{ route('register.form') }}" class="btn-play">Done</a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script>
        $(function() {
            $.ajaxSetup({
                dataType: 'json',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
            });

            function errorText(xhr) {
                if (xhr.status === 419) return 'This page has expired. Please reload it and try again.';
                if (xhr.status === 429) return 'Too many attempts. Please wait a minute and try again.';
                return (xhr.responseJSON && xhr.responseJSON.message) || 'Something went wrong. Please try again.';
            }

            // ---------- Email/mobile popup (opened by the "Edit my details" button) ----------
            var emailModal = document.getElementById('emailModal');
            if (emailModal) {
                emailModal.addEventListener('shown.bs.modal', () => $('#lookupContact').trigger('focus'));
            }

            $('#emailForm').on('submit', function(e) {
                e.preventDefault();
                var $field = $(this).find('.field').removeClass('invalid');
                var $btn = $(this).find('button').prop('disabled', true);
                $.post('{{ route('player.edit.lookup') }}', $(this).serialize())
                    .done(() => window.location.reload())
                    .fail(function(xhr) {
                        $field.addClass('invalid').find('.field-error').text(errorText(xhr));
                        $btn.prop('disabled', false);
                    });
            });

            // ---------- Edit form ----------
            $('#editForm').on('input change', ':input', function() {
                $(this).closest('.field').removeClass('invalid');
            });

            // ---------- Images: phone photos are often over the limit, so shrink before uploading ----------
            var images = {}; // field name => the file that will be sent
            var jobs = {};

            function shrink(file, maxSide) {
                return new Promise(function(resolve, reject) {
                    var img = new Image();
                    var url = URL.createObjectURL(file);
                    img.onerror = function() { URL.revokeObjectURL(url); reject(); };
                    img.onload = function() {
                        var scale = Math.min(1, maxSide / Math.max(img.naturalWidth, img.naturalHeight));
                        var canvas = document.createElement('canvas');
                        canvas.width = Math.max(1, Math.round(img.naturalWidth * scale));
                        canvas.height = Math.max(1, Math.round(img.naturalHeight * scale));
                        var ctx = canvas.getContext('2d');
                        ctx.fillStyle = '#fff'; // JPEG has no transparency
                        ctx.fillRect(0, 0, canvas.width, canvas.height);
                        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                        URL.revokeObjectURL(url);
                        canvas.toBlob(blob => blob ? resolve(blob) : reject(), 'image/jpeg', 0.85);
                    };
                    img.src = url;
                });
            }

            function onPick(input, maxSide, show) {
                $(input).on('change', function() {
                    var name = this.name;
                    var file = this.files[0];
                    this.value = ''; // allows picking the same image again; `images` is what gets sent
                    if (!file) return;
                    var $field = $(this).closest('.field');
                    var job = jobs[name] = {};
                    job.busy = true;
                    $('#saveBtn').prop('disabled', true);
                    shrink(file, maxSide).then(function(blob) {
                        if (job !== jobs[name]) return;
                        images[name] = blob;
                        $field.removeClass('missing invalid');
                        show(URL.createObjectURL(blob));
                    }).catch(function() {
                        if (job === jobs[name]) {
                            $field.addClass('invalid').find('.field-error').text('This image could not be opened. Please choose a JPG or PNG image.');
                        }
                    }).finally(function() {
                        job.busy = false;
                        $('#saveBtn').prop('disabled', Object.values(jobs).some(j => j.busy));
                    });
                });
            }

            onPick('#profileImage', 1200, function(url) {
                $('#photoCircle img').remove();
                $('#photoCircle').append($('<img>', { src: url, alt: 'Your new photo' }));
                $('#photoTitle').text('New photo selected');
                $('#photoHint').text('Tap Save Changes to upload it.');
                $('#photoBtn').text('Change photo');
            });

            // Kept larger than the photo so the transaction number stays readable
            onPick('#paymentScreenshot', 2400, function(url) {
                $('#paymentDrop').addClass('has-file');
                $('#paymentTitle').text('New screenshot selected');
                $('#paymentHint').text('Tap Save Changes to upload it.');
                $('#paymentPreview').attr('src', url).show();
            });

            $('#editForm').on('submit', function(e) {
                e.preventDefault();
                var $form = $(this);
                var formData = new FormData(this);
                ['profile_image', 'payment_screenshot'].forEach(function(name) {
                    formData.delete(name);
                    if (images[name]) formData.append(name, images[name], name + '.jpg');
                });
                var $btn = $('#saveBtn').prop('disabled', true);
                $btn.find('span').text('Saving...');
                $form.find('.field').removeClass('invalid');
                $('#errorMessages').hide();

                $.ajax({
                    url: '{{ route('player.edit.save') }}',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false
                }).done(function() {
                    new bootstrap.Modal('#savedModal').show();
                }).fail(function(xhr) {
                    var errors = (xhr.responseJSON && xhr.responseJSON.errors) || null;
                    if (errors) {
                        Object.keys(errors).forEach(function(name) {
                            $form.find('[name="' + name + '"]').first().closest('.field').addClass('invalid')
                                .find('.field-error').text(errors[name][0]);
                        });
                        var first = $form.find('.field.invalid')[0];
                        if (first) first.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                    $('#errorMessages').text(errors ? 'Please correct the highlighted fields.' : errorText(xhr)).show();
                }).always(function() {
                    $btn.prop('disabled', false).find('span').text('Save Changes');
                });
            });
        });
    </script>
    <div class="site-credit">
        Designed by <a href="https://technofra.com/" target="_blank">Technofra</a>
        <span class="tagline">Web Presence &amp; Branding</span>
    </div>
</body>

</html>
