@extends('frontend.layouts.app')
@section('content')
    <section class="page-title-section bg-img cover-background left-overlay-dark" data-overlay-dark="8"
        data-background="{{ asset('frontend/assets/img/bg/page-title.jpg') }}">
        <div class="container lg-container">

            <div class="row">
                <div class="col-md-12">
                    <h1>Contact Us</h1>
                </div>
                <div class="col-md-12">
                    <ul class="ps-0">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="javascript:void(0)">Contact Us</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div
            class="d-inline-block p-3 rounded-circle bg-primary position-absolute z-index-1 top-35 right-20 ani-top-bottom">
        </div>
        <div
            class="d-inline-block p-2 rounded-circle bg-secondary position-absolute z-index-1 top-25 left-10 ani-top-bottom">
        </div>
        <div
            class="d-inline-block bg-white p-3 ani-zoomin rounded-circle position-absolute bottom-5 left-10 opacity1 z-index-1">
        </div>
    </section>
    <section class="bg-grey">
        <div class="container">
            <div class="row mt-n4">
                <div class="col-lg-4 mt-4">
                    <div class="card card-style07 py-2-8 px-1-6 bg-white wow fadeInUp" data-wow-delay=".2s">
                        <div class="card-body">
                            <div class="title-box mb-4">
                                <i class="fas fa-map-marker-alt"></i>
                                <div class="box-circle-large"></div>
                                <div class="box-circle-small"></div>
                            </div>
                            <h3 class="h5 mb-3">Visit Our Office</h3>
                            <p class="mb-0 w-90 w-md-75 w-lg-100 mx-auto"> {{ $contactRec->address }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mt-4">
                    <div class="card card-style07 py-2-8 px-1-6 bg-white wow fadeInUp" data-wow-delay=".4s">
                        <div class="card-body">
                            <div class="title-box mb-4">
                                <i class="fas fa-comments"></i>
                                <div class="box-circle-large"></div>
                                <div class="box-circle-small"></div>
                            </div>
                            <h3 class="h5 mb-3">Let's Talk</h3>
                            <p class="mb-0 w-90 w-md-75 w-lg-100 mx-auto"><strong class="font-weight-600">Phone:</strong>
                                {{ $contactRec->mobile_no }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mt-4">
                    <div class="card card-style07 py-2-8 px-1-6 bg-white wow fadeInUp" data-wow-delay=".6s">
                        <div class="card-body">
                            <div class="title-box mb-4">
                                <i class="fas fa-envelope"></i>
                                <div class="box-circle-large"></div>
                                <div class="box-circle-small"></div>
                            </div>
                            <h3 class="h5 mb-3">E-mail Us</h3>
                            <p class="mb-0 w-90 w-md-75 w-lg-100 mx-auto">
                                <a href="javascript:void(0)">{{ $contactRec->email_id }}</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10 wow fadeIn">
                    <div class="w-md-85 w-xl-65 text-center mx-auto mb-6 mb-lg-8">
                        <h2 class="mb-4">Get in Touch</h2>
                        <p class="mx-auto mb-0">
                            We are available 24/7 by e-mail and phone. You can also ask a question about
                            our services through our contact form.
                        </p>
                        @if (Session::has('success'))
                            <div class="alert alert-success alert-dismissible">
                                <strong>Success!</strong> {{ Session::get('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif
                    </div>
                    <form class="quform" action="{{ route('inquiry') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="quform-elements">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="inquiry_name">Name <span class="text-danger">*</span></label>
                                        <div class="quform-input">
                                            <input class="form-control" id="inquiry_name" type="text" name="inquiry_name"
                                                placeholder="Enter Name" value="{{ old('inquiry_name') }}" />
                                        </div>
                                        @error('inquiry_name')
                                            <div class="text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="inquiry_email">Email <span class="text-danger">*</span></label>
                                        <div class="quform-input">
                                            <input class="form-control" id="inquiry_email" type="email"
                                                name="inquiry_email" placeholder="Enter Email"
                                                value="{{ old('inquiry_email') }}" />
                                        </div>
                                        @error('inquiry_email')
                                            <div class="text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="inquiry_subject">Subject <span class="text-danger">*</span></label>
                                        <div class="quform-input">
                                            <input class="form-control" id="inquiry_subject" type="text"
                                                name="inquiry_subject" placeholder="Enter Subject"
                                                value="{{ old('inquiry_subject') }}" />
                                        </div>
                                        @error('inquiry_subject')
                                            <div class="text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="inquiry_contact_no">Contact No <span
                                                class="text-danger">*</span></label>
                                        <div class="quform-input">
                                            <input class="form-control" id="inquiry_contact_no" type="text"
                                                name="inquiry_contact_no" placeholder="Enter Contact No"
                                                value="{{ old('inquiry_contact_no') }}" />
                                        </div>
                                        @error('inquiry_contact_no')
                                            <div class="text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="inquiry_message">Message <span class="text-danger">*</span></label>
                                        <div class="quform-input">
                                            <textarea class="form-control" id="inquiry_message" type="text" name="inquiry_message"
                                                placeholder="Enter Message">{{ old('inquiry_message') }}</textarea>
                                        </div>
                                        @error('inquiry_message')
                                            <div class="text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="captcha">CAPTCHA <span class="text-danger">*</span></label>
                                        <div class="captcha-container">
                                            <img src="{{ route('captcha.generate') }}" id="captchaImage">
                                            <button type="button" class="btn btn-link"
                                                onclick="refreshCaptcha()">Refresh</button>
                                        </div>
                                        <div id="captchaTimer" class="text-danger pb-2"></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input id="captcha" type="text" class="form-control" name="captcha" />
                                        @error('captcha')
                                            <div class="text-danger">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="quform-submit-inner">
                                        <button class="btn btn-success" type="submit">
                                            <span>Submit</span>
                                        </button>
                                    </div>
                                    <div class="quform-loading-wrap text-start">
                                        <span class="quform-loading"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3768.2819653214756!2d72.85337317199867!3d19.182883108946672!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b704710053c1%3A0x82883a75f9b10c3a!2sShah%20Arcade%2C%2010%2C%20Western%20Express%20Hwy%2C%20nr.%20PMC%20Bank%2C%20Malad%2C%20Kasam%20Baug%2C%20Malad%20East%2C%20Mumbai%2C%20Maharashtra%20400097!5e0!3m2!1sen!2sin!4v1693823787829!5m2!1sen!2sin"
        width="100%" height="380" style="border:0;" allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"></iframe>
@endsection
@section('custom_js')
    <script>
        let timer;
        let minutes = 10;
        let seconds = 0;

        function updateTimer() {
            const timerElement = document.getElementById('captchaTimer');
            timerElement.textContent =
                `Time Remaining: ${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

            if (minutes === 0 && seconds === 0) {
                clearInterval(timer);
                refreshCaptcha();
            } else {
                if (seconds === 0) {
                    minutes--;
                    seconds = 59;
                } else {
                    seconds--;
                }
            }
        }

        function refreshCaptcha() {
            minutes = 10;
            seconds = 0;
            clearInterval(timer);
            timer = setInterval(updateTimer, 1000);

            document.getElementById('captchaImage').src = "{{ route('captcha.generate') }}?" + new Date().getTime();
            document.getElementById('captcha').value = '';
        }

        document.addEventListener('DOMContentLoaded', function() {
            timer = setInterval(updateTimer, 1000);
        });
    </script>
@endsection
