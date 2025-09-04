@php
    $contactRec = \App\Models\Contact::first();
@endphp
<footer class="pt-3 pt-sm-8 pt-lg-10">
    <div class="container">
        <div class="row">
            <img src="{{ asset('frontend/assets/img/logos/logo_big.png') }}" class="mb-4 w-md-50 w-lg-65 w-xl-55"
                alt="footer-logo">
        </div>
        <div class="row pb-4 pb-sm-8 pb-lg-10">
            <div class="col-sm-6 col-lg-4 mb-4 mb-sm-5 mb-lg-0" style="text-align: justify;">
                <h3 class="h5 font-weight-500 mb-3 mb-lg-4 text-white normal">About Us</h3>
                <h5 class="h6 font-weight-300 line-height-normal text-white-90 w-md-85 mb-4">
                    Vitaledge Academy Of Clinical Studies conducts Medical Education meetings and camps that helps
                    towards continuous upgradation of skills and knowledge among the practicing doctors and healthcare
                    professionals.
                </h5>
            </div>

            <div class="col-sm-6 col-lg-2 mb-4 mb-sm-5 mb-lg-0">
                <h3 class="h5 font-weight-500 mb-3 mb-lg-4 text-white normal">Services</h3>
                <ul class="footer-list02">
                    <li><a href="javascript:void(0)" class="text-white-60 hover-white">Faculty Facilitation</a></li>
                    <li><a href="javascript:void(0)" class="text-white-60 hover-white">Live Meetings</a></li>
                    <li><a href="javascript:void(0)" class="text-white-60 hover-white">Medical</a></li>
                    <li><a href="javascript:void(0)" class="text-white-60 hover-white">Workshops</a></li>
                    <li><a href="javascript:void(0)" class="text-white-60 hover-white">Surgery Workshops</a></li>
                    <li><a href="javascript:void(0)" class="text-white-60 hover-white">CME Meetings</a></li>
                </ul>
            </div>

            <div class="col-sm-6 col-lg-3 mb-4 mb-sm-0">
                <div class="ps-0 ps-lg-5">
                    <h3 class="h5 font-weight-500 mb-3 mb-lg-4 text-white normal">Page Links</h3>
                    <ul class="footer-list02">
                        <li><a href="{{ route('home') }}" class="text-white-60 hover-white">Home</a></li>
                        <li><a href="{{ route('aboutUs') }}" class="text-white-60 hover-white">About Us</a></li>
                        <li><a href="{{ route('liveCmes') }}" class="text-white-60 hover-white">Live CMEs</a></li>
                        <li><a href="{{ route('sevices') }}" class="text-white-60 hover-white">Services</a></li>
                        <li><a href="{{ route('photos') }}" class="text-white-60 hover-white">Gallery</a></li>
                        <li><a href="{{ route('contactUs') }}" class="text-white-60 hover-white">Contact</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <h3 class="h5 font-weight-500 mb-3 mb-lg-4 text-white normal">Get in Touch</h3>
                <div class="mb-0">
                    <ul class="footer-list ps-0">
                        <li class="text-white-60 hover-white">
                            <div class="d-flex mb-1">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-map-marker-alt mt-1"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    {{ $contactRec->address }}
                                </div>
                            </div>
                        </li>
                        <li class="text-white-60 hover-white">
                            <div class="d-flex mb-1">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-mobile-alt mt-1"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    {{ $contactRec->mobile_no }}
                                </div>
                            </div>
                        </li>
                        <li class="text-white-60 hover-white">
                            <div class="d-flex mb-1">
                                <div class="flex-shrink-0">
                                    <i class="far fa-envelope mt-1"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    {{ $contactRec->email_id }}
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center border-top py-4 border-color-light-white">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <p class="text-white-90 mb-0">Copyright © {{ date('Y') }}, Vitaledge Academy of Clinical
                        Studies All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>
</footer>
