@extends('frontend.layouts.app')

@section('title', 'Contact Us')

@section('content')
    <style>
        #contactForm4 .form4-error {
            color: #ff0000 !important;
            font-size: 14px;
            margin-top: 5px;
            display: block;
        }

        #contactForm4 .form4-invalid {
            border: 1px solid #ff0000 !important;
        }

        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Contact Us</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-contact-us">
        <div class="container">
            <div class="row">
                <div class="col-xl-6">
                    <div class="contact-info-list">
                        <div class="contact-info-item location-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="icon-box">
                                <img src="{{ asset('asset/images/icon-location-white.svg') }}" alt="">
                            </div>
                            <div class="contact-item-content">
                                <h3 class="mb-2">Head Office:</h3>
                                <p><a href="https://maps.app.goo.gl/aodpLJGkyaDjiuuRA" target="_blank">No.70, RR Layout
                                        New Siddhapudhur,
                                        Siddhapudhur,
                                        Coimbatore – 641 044.</a></p>
                            </div>
                        </div>
                        <div class="contact-info-item location-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="icon-box">
                                <img src="{{ asset('asset/images/icon-location-white.svg') }}" alt="">
                            </div>
                            <div class="contact-item-content">
                                <h3 class="mb-2">Manufacturing Unit:</h3>
                                <p><a href="https://maps.app.goo.gl/Ev3aBod4o2VmP36z7" target="_blank">No.8, Everest
                                        Mahalakshmi Garden
                                        Visweswera Nagar,
                                        Villangurichi,
                                        Coimbatore – 641 035.</a></p>

                            </div>
                        </div>
                        <div class="contact-info-item location-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="icon-box">
                                <img src="{{ asset('asset/images/icon-location-white.svg') }}" alt="">
                            </div>
                            <div class="contact-item-content">
                                <h3 class="mb-2">Branch Office:</h3>
                                <p><a href="https://maps.app.goo.gl/Ev3aBod4o2VmP36z7" target="_blank">Flat no 1 Ground
                                        Floor,
                                        'Shruthi' No.22/12 III Cross street,
                                        West CIT Nagar,
                                        Chennai - 600 035.</a></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-6">
                    <div class="contact-info-list">
                        <div class="contact-info-item wow fadeInUp">
                            <div class="icon-box">
                                <img src="{{ asset('asset/images/icon-phone-white.svg') }}" alt="">
                            </div>
                            <div class="contact-item-content contact-new">
                                <h3 class="mb-2">Contact</h3>
                                <p><a href="tel: +91 9585975551"> +91 95859 75551</a></p>
                                <p><a href="tel: +91 9087758222"> +91 90877 58222</a></p>
                                <p><a href="tel: +91 9087758333"> +91 90877 58333</a></p>
                            </div>
                        </div>

                        <div class="contact-info-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box">
                                <img src="{{ asset('asset/images/icon-mail-white.svg') }}" alt="">
                            </div>
                            <div class="contact-item-content contact-new">
                                <h3 class="mb-2">Email Us At:</h3>
                                <p><a href="mailto:sales@intellectaqua.com">sales@intellectaqua.com</a></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="contact-form-map">
                        <div class="contact-us-form dark-section">
                            <div class="section-title">
                                <h2 class="text-anime-style-3" data-cursor="-opaque">Get in touch with us</h2>
                            </div>
                            <div class="contact-form">
                                <form id="contactForm4" action="{{ route('enquiry.store') }}" method="POST"
                                    data-toggle="validator" class="wow fadeInUp" data-wow-delay="0.2s">
                                    @csrf
                                    <div id="successAlert4" class="alert alert-success d-none mb-3">
                                        Your request has been sent successfully!
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-6 mb-4">
                                            <input type="text" name="name" class="form-control" id="fname"
                                                placeholder="First name">
                                            <small class="text-danger error-name"></small>
                                        </div>

                                        <div class="form-group col-md-6 mb-4">
                                            <input type="number" name="phone" class="form-control" id="phone"
                                                placeholder="Phone">
                                            <small class="text-danger error-phone"></small>
                                        </div>
                                        <div class="form-group col-md-12 mb-4">
                                            <input type="email" name="email" class="form-control" id="email"
                                                placeholder="E-mail">
                                            <small class="text-danger error-email"></small>
                                        </div>
                                        <div class="form-group col-md-12 mb-4">
                                            <textarea name="message" class="form-control" id="subject" rows="3" placeholder="Write message..."></textarea>
                                            <small class="text-danger error-message"></small>
                                        </div>
                                        <input type="hidden" name="type" value="website">

                                        <div class="form-group col-md-12 mb-4 d-flex align-items-center justify-content-between gap-2">
                                            <div class="form-group col-md-6">
                                                <input type="number" name="captcha" class="form-control"
                                                    placeholder="Enter Answer">
                                                <small class="text-danger error-captcha"></small>
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <input type="text" id="math-question" class="form-control" readonly
                                                    style="max-width:150px;">

                                                <button type="button" class="btn btn-danger" onclick="loadCaptcha()">
                                                    ↻
                                                </button>
                                            </div>

                                        </div>


                                        <div class="col-md-12">
                                            <button type="submit"
                                                class="submit-btn btn-default btn-white btn-highlighted">
                                                <span class="btn-text">Send Message</span>
                                                <span class="btn-loader d-none">Sending...</span>
                                                {{-- <div id="msgSubmit" class="h3 hidden"></div> --}}
                                            </button>

                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="google-map-iframe">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6537.405412565967!2d76.95985213766812!3d11.014300137845819!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba859f6ae7b6957%3A0xabfc30acf587abd6!2sIntellect%20Aqua%20Private%20Limited!5e1!3m2!1sen!2sin!4v1770292392387!5m2!1sen!2sin"
                                width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function loadCaptcha() {
                $.get("{{ url('/math-captcha') }}", function(data) {
                    $('#math-question').val(data.question);
                });
            }

            function refreshCaptcha() {
                loadCaptcha();
            }

            $(document).ready(function() {
                loadCaptcha();
            });
        </script>
        <script>
            $(document).ready(function() {

                // 🔹 Hide error when typing
                $('#contactForm4 input, #contactForm4 textarea').on('input', function() {
                    let fieldName = $(this).attr('name');
                    $('.error-' + fieldName).text('');
                    $(this).removeClass('is-invalid');
                });

                // 🔹 Form Submit
                $('#contactForm4').on('submit', function(e) {

                    e.preventDefault(); // 🚀 STOP PAGE RELOAD

                    let $form = $(this);
                    let $btn = $form.find('button[type="submit"]');

                    // Clear old errors
                    $('.text-danger').text('');
                    $('.form-control').removeClass('is-invalid');

                    let name = $form.find('[name="name"]').val().trim();
                    let email = $form.find('[name="email"]').val().trim();
                    let phone = $form.find('[name="phone"]').val().trim();
                    let message = $form.find('[name="message"]').val().trim();

                    let isValid = true;

                    // 🔹 Frontend Validation
                    if (name.length < 3) {
                        $('.error-name').text('Name must be at least 3 characters.');
                        $('[name="name"]').addClass('is-invalid');
                        isValid = false;
                    }

                    if (!/^\S+@\S+\.\S+$/.test(email)) {
                        $('.error-email').text('Enter a valid email address.');
                        $('[name="email"]').addClass('is-invalid');
                        isValid = false;
                    }

                    if (!/^\d{10}$/.test(phone)) {
                        $('.error-phone').text('Phone must be 10 digits.');
                        $('[name="phone"]').addClass('is-invalid');
                        isValid = false;
                    }

                    if (message.length < 5) {
                        $('.error-message').text('Message must be at least 5 characters.');
                        $('[name="message"]').addClass('is-invalid');
                        isValid = false;
                    }
                    if ($('[name="captcha"]').val().trim() === '') {
                        $('.error-captcha ').text('Captcha is required.');
                        $('[name="captcha "]').addClass('is-invalid');
                        isValid = false;
                    }

                    if (!isValid) return;

                    // 🔹 Disable button + show loader
                    $btn.prop('disabled', true);
                    $btn.find('.btn-text').addClass('d-none');
                    $btn.find('.btn-loader').removeClass('d-none');

                    // 🔹 AJAX Submit
                    $.ajax({
                        url: $form.attr('action'),
                        type: "POST",
                        data: $form.serialize(),
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {

                            $('#successAlert4')
                                .removeClass('d-none')
                                .hide()
                                .fadeIn();

                            $form[0].reset();
                             refreshCaptcha();
                             
                            setTimeout(function() {
                                $('#successAlert4').fadeOut();
                            }, 4000);
                        },
                        error: function(xhr) {

                            if (xhr.status === 422) {
                                let errors = xhr.responseJSON.errors;

                                if (errors.name) {
                                    $('.error-name').text(errors.name[0]);
                                    $('[name="name"]').addClass('is-invalid');
                                }

                                if (errors.email) {
                                    $('.error-email').text(errors.email[0]);
                                    $('[name="email"]').addClass('is-invalid');
                                }

                                if (errors.phone) {
                                    $('.error-phone').text(errors.phone[0]);
                                    $('[name="phone"]').addClass('is-invalid');
                                }

                                if (errors.message) {
                                    $('.error-message').text(errors.message[0]);
                                    $('[name="message"]').addClass('is-invalid');
                                }
                                if (errors.captcha) {
                                    $('.error-captcha').text(errors.captcha[0]);
                                    $('[name="captcha"]').addClass('is-invalid');
                                }

                            } else {
                                alert("Something went wrong. Please try again.");
                            }
                        },
                        complete: function() {
                            $btn.prop('disabled', false);
                            $btn.find('.btn-text').removeClass('d-none');
                            $btn.find('.btn-loader').addClass('d-none');
                        }
                    });

                });

            });
        </script>
    @endpush
@endsection
