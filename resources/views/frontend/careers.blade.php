@extends('frontend.layouts.app')

@section('title', 'Careers')

@section('content')

    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Careers</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Careers</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="our-faqs careers">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <div class="faqs-content">
                        <div class="section-title">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Current Career Opportunities at Intellect
                                Aqua</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Explore exciting career opportunities at Intellect
                                Aqua and become part of a team driving innovation in water and environmental solutions.</p>
                            <div class="text-center mt-3">
                                <a href="javascript:void(0)" class="btn-default btn-highlighted" onclick="openPopup()">Apply
                                    Now</a>
                            </div>
                        </div>

                        <div class="page-cta-box wow fadeInUp" data-wow-delay="0.4s">
                            <div class="page-cta-content">
                                <h3>Need Any Help? We're Here To Guide You Out!</h3>
                                <p>Still have questions? We're here to help you!</p>
                            </div>
                            <div class="page-cta-contact-item">
                                <div class="icon-box">
                                    <img src="{{ asset('asset/images/icon-mail-white.svg') }}" alt="">
                                </div>
                                <div class="page-cta-contact-content">
                                    <p>Email Us: <a href="mailto:hr@intellectaqua.com">hr@intellectaqua.com</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-lg-7">
                    <div class="faq-accordion" id="accordion">
                        <div class="accordion-item wow fadeInUp">
                            <h2 class="accordion-header" id="heading1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                    Sales Representatives / Sales Executives – Solar Projects
                                </button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="heading1"
                                data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p><strong>Position:</strong> Sales Representatives / Sales Executives</p>
                                    <p><strong>Industry:</strong> Solar & Energy Projects</p>
                                    <p><strong>Experience:</strong> 0–1 year in Solar or Energy segment (Freshers can also
                                        apply)</p>
                                    <p><strong>Salary:</strong> ₹15,000 per month</p>
                                    <p><strong>Location:</strong> Coimbatore</p>
                                    <p>We are looking for motivated and energetic sales professionals to promote our solar
                                        projects and expand our customer base.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                            <h2 class="accordion-header" id="heading2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                    Business Development Executive – Solar Industry
                                </button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2"
                                data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p><strong>Position:</strong> Business Development Executive</p>
                                    <p><strong>Industry:</strong> Solar Industry (IAPL-SPC)</p>
                                    <p><strong>Location:</strong> Coimbatore Region</p>
                                    <p><strong>Salary:</strong> ₹18,000 per month</p>
                                    <p><strong>Profile:</strong> We are looking for young, smart, and enthusiastic
                                        candidates with the right attitude to learn and grow in the booming and lucrative
                                        solar industry.</p>
                                </div>
                            </div>
                        </div>


                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s">
                            <h2 class="accordion-header" id="heading3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                    Fabricators / Senior Welders – ARC, MIG & TIG
                                </button>
                            </h2>
                            <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3"
                                data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p><strong>Position:</strong> Fabricators / Senior Welders</p>
                                    <p><strong>Welding Types:</strong> ARC, MIG, TIG</p>
                                    <p><strong>Salary Range:</strong> ₹25,000 – ₹30,000 per month</p>
                                    <p><strong>Working Time:</strong> 9:30 AM – 6:30 PM</p>
                                    <p><strong>Experience:</strong> 5+ Years</p>
                                    <p><strong>Benefits:</strong> Free Accommodation</p>

                                    <p><strong>Skills:</strong> Welding Technician Level 3</p>

                                    <p><strong>Roles & Responsibilities:</strong><br>
                                        A welder is responsible for assembling metal parts or repairing metal components
                                        using high-heat welding equipment. Duties include reading blueprints, cutting metal
                                        into required shapes, and smoothing welded surfaces to ensure quality and precision.
                                    </p>
                                </div>
                            </div>
                        </div>


                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s">
                            <h2 class="accordion-header" id="heading4">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                    STP / ETP Operators – Junior Operators
                                </button>
                            </h2>
                            <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4"
                                data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p><strong>Position:</strong> STP / ETP Operators (Junior Operators)</p>
                                    <p><strong>Experience:</strong> 0 – 2 Years</p>
                                    <p><strong>Educational Qualification:</strong> 12th / Diploma / ITI / Graduation</p>

                                    <p><strong>Duties & Responsibilities:</strong></p>
                                    <ul>
                                        <li>Clean equipment and dispose of waste byproducts.</li>
                                        <li>Lubricate pumps, valves, and other components and repair equipment.</li>
                                        <li>Skim grease, pump sludge, and transfer sludge to drying beds.</li>
                                        <li>Monitor control panels and adjust valves and gates to regulate wastewater flow.
                                        </li>
                                        <li>Maintain site ambiance and operational cleanliness.</li>
                                        <li>Maintain log books and attendance sheets.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
                <div class="col-lg-7">
                    <div class="faq-accordion" id="accordion">

                        @foreach ($careers as $key => $career)
                            <div class="accordion-item wow fadeInUp" data-wow-delay="{{ $key * 0.2 }}s">

                                <h2 class="accordion-header" id="heading{{ $career->id }}">
                                    <button class="accordion-button {{ $key != 0 ? 'collapsed' : '' }}" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapse{{ $career->id }}"
                                        aria-expanded="{{ $key == 0 ? 'true' : 'false' }}"
                                        aria-controls="collapse{{ $career->id }}">

                                        {{ $career->position }}
                                    </button>
                                </h2>

                                <div id="collapse{{ $career->id }}"
                                    class="accordion-collapse collapse {{ $key == 0 ? 'show' : '' }}"
                                    aria-labelledby="heading{{ $career->id }}" data-bs-parent="#accordion">

                                    <div class="accordion-body">

                                        <p><strong>Position:</strong> {{ $career->position }}</p>

                                        @if ($career->industry)
                                            <p><strong>Industry:</strong> {{ $career->industry }}</p>
                                        @endif

                                        @if ($career->experience)
                                            <p><strong>Experience:</strong> {{ $career->experience }}</p>
                                        @endif

                                        @if ($career->salary)
                                            <p><strong>Salary:</strong> {{ $career->salary }}</p>
                                        @endif

                                        @if ($career->location)
                                            <p><strong>Location:</strong> {{ $career->location }}</p>
                                        @endif

                                        @if ($career->welding_types)
                                            <p><strong>Welding Types:</strong> {{ $career->welding_types }}</p>
                                        @endif

                                        @if ($career->working_time)
                                            <p><strong>Working Time:</strong> {{ $career->working_time }}</p>
                                        @endif

                                        @if ($career->benefits)
                                            <p><strong>Benefits:</strong> {{ $career->benefits }}</p>
                                        @endif

                                        @if ($career->skills)
                                            <p><strong>Skills:</strong> {{ $career->skills }}</p>
                                        @endif
                                        @if ($career->education)
                                            <p><strong>Education:</strong> {{ $career->education }}</p>
                                        @endif

                                        @if ($career->description)
                                            
                                             <ul>
                                                @foreach (explode("\n", $career->description) as $line)
                                                    @if (trim($line))
                                                        <li>{{ $line }}</li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        @endif
                                        @if ($career->roles_responsibilities)
                                            <p><strong>Roles & Responsibilities:</strong></p>
                                            <ul>
                                                @foreach (explode("\n", $career->roles_responsibilities) as $line)
                                                    @if (trim($line))
                                                        <li>{{ $line }}</li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        @endif



                                    </div>
                                </div>

                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="applyPopup" class="popup-overlay apply-form">
        <div class="popup-box">
            <span class="popup-close" onclick="closePopup()">&times;</span>
            <h3>Apply for Job</h3>

            <form id="jobApplyForm" enctype="multipart/form-data">
                @csrf
                <div class="success-message text-success mt-2"></div>

                <div class="form-group">
                    <input type="text" name="name" placeholder="Full Name">
                    <span class="error text-danger name_error"></span>
                </div>

                <div class="form-group">
                    <input type="email" name="email" placeholder="Email Address">
                    <span class="error text-danger email_error"></span>
                </div>

                <div class="form-group">
                    <input type="tel" name="phone" placeholder="Phone Number">
                    <span class="error text-danger phone_error"></span>
                </div>

                <div class="form-group">
                    <input type="text" name="subject" placeholder="Subject">
                    <span class="error text-danger subject_error"></span>
                </div>

                <div class="form-group">
                    <input type="file" name="resume" accept=".pdf,.doc,.docx">
                    <small>Maximum file size: 5MB</small>
                    <span class="error text-danger resume_error"></span>
                </div>

                <div class="text-center">
                    <button type="submit" id="submitBtn" class="btn-default btn-highlighted m-auto">
                        Submit Application
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openPopup() {
            document.getElementById("applyPopup").style.display = "flex";
        }

        function closePopup() {
            document.getElementById("applyPopup").style.display = "none";
        }

        // Close popup when clicking outside the box
        window.onclick = function(event) {
            const popup = document.getElementById("applyPopup");
            if (event.target === popup) {
                popup.style.display = "none";
            }
        }
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $("#jobApplyForm").submit(function(e) {

            e.preventDefault();

            var formData = new FormData(this);

            $(".error").html("");

            $("#submitBtn").prop("disabled", true);
            $("#submitBtn").html("<span class='loading-spinner'></span> Submitting...");

            $.ajax({

                url: "{{ route('job.apply') }}",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,

                success: function(response) {

                    if (response.status == 200) {

                        $(".success-message").html(
                            "<div class='alert alert-success'>Application submitted successfully!</div>"
                        );
                        setTimeout(function() {
                            location.reload();
                        }, 1500);

                    }

                },

                error: function(xhr) {

                    $("#submitBtn").prop("disabled", false);
                    $("#submitBtn").text("Submit Application");

                    if (xhr.status === 422) {

                        var errors = xhr.responseJSON.errors;

                        if (errors.name) {
                            $(".name_error").html(errors.name[0]);
                        }

                        if (errors.email) {
                            $(".email_error").html(errors.email[0]);
                        }

                        if (errors.phone) {
                            $(".phone_error").html(errors.phone[0]);
                        }

                        if (errors.subject) {
                            $(".subject_error").html(errors.subject[0]);
                        }

                        if (errors.resume) {
                            $(".resume_error").html(errors.resume[0]);
                        }
                    }

                }

            });

        });
    </script>
@endsection
