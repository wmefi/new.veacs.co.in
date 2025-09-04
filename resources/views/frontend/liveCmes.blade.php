@extends('frontend.layouts.app')
@section('content')
    <section class="page-title-section bg-img cover-background left-overlay-dark" data-overlay-dark="8"
        data-background="{{ asset('frontend/assets/img/bg/page-title.jpg') }}">
        <div class="container lg-container">

            <div class="row">
                <div class="col-md-12">
                    <h1>Live CMEs</h1>
                </div>
                <div class="col-md-12">
                    <ul class="ps-0">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="javascript:void(0)">Live CMEs</a></li>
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
            <div class="w-md-85 w-lg-65 w-xl-50 text-center mx-auto mb-6 mb-lg-8">
                <h2 class="mb-0">Live CMEs</h2>
            </div>
            <div class="row">
                @foreach ($liveCmesRecs as $row)
                    <div class="col-md-6 col-lg-3 mt-5">
                        <div class="card card-style03 h-100">
                            <div class="card-body">
                                <span class="mb-2-6 d-block">
                                    <img src="{{ asset('storage/cme_images/' . $row->cme_image) }}" alt="..."
                                        class="w-50">
                                </span>
                                <h3 class="h5 mb-3">{{ $row->cme_category }}</h3>
                                <p class="display-30">{{ $row->cme_description }}</p>
                                <a href="{{ route('reportCmes', $row->token) }}" class="display-30">Report CMEs
                                    <i class="ti-arrow-right align-middle ms-2"></i></a>
                            </div>
                        </div>
                    </div>
                @endforeach
                @if (!count($liveCmesRecs))
                    <div class="alert-info alert-dismissible text-center">
                        <strong>Message!</strong> There are no ongoing Live CME sessions at the moment.
                    </div>
                @endif
            </div>
        </div>
    </section>
    <section>
        <div class="container lg-container">
            <div class="row align-items-center mb-5">
                <div class="col-lg-6 col-md-12 mb-4 mb-lg-0 text-center wow fadeInLeft" data-wow-delay=".1s">
                    <img src="{{ asset('frontend/assets/img/content/about5-01.png') }}" alt="...">
                </div>
                <div class="col-lg-6 col-md-12 wow fadeInRight" data-wow-delay=".1s">

                    <div class="ps-0 ps-lg-5">
                        <h2 class="font-weight-700 mb-4 line-height-normal"><span class="font-weight-300">Get tips & tricks
                                on quickly </span> query and receive credit interface</h2>
                        <p class="mb-2-3 small-title w-85">Our passion to work hard and deliver excellent results. It could
                            solve your customers and develop innovation.</p>
                        <ul class="list-style7">
                            <li><i class="fas fa-check"></i>Exclusive design</li>
                            <li><i class="fas fa-check"></i>We Provide Awesome Services</li>
                            <li><i class="fas fa-check"></i>Your business deserves best design</li>
                        </ul>
                    </div>

                </div>
            </div>
            <div class="row align-items-center mb-5">

                <div class="col-lg-6 col-md-12 wow fadeInLeft order-2 order-lg-1" data-wow-delay=".1s">

                    <div class="pe-0 pe-lg-5">

                        <h2 class="font-weight-700 mb-4 line-height-normal"><span class="font-weight-300">Powerful services
                                for</span> your great and valuable customers</h2>

                        <p class="mb-2-3 small-title w-85">Our passion to work hard and deliver excellent results. It could
                            solve your customers and develop innovation.</p>
                        <ul class="list-style7">
                            <li><i class="fas fa-check"></i>Simple and smart HTML code</li>
                            <li><i class="fas fa-check"></i>Solve your problem with excellent results</li>
                            <li><i class="fas fa-check"></i>Your trusted partner for working together for you</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 text-center mb-4 mb-lg-0 order-1 order-lg-2 wow fadeInRight"
                    data-wow-delay=".1s">
                    <img src="{{ asset('frontend/assets/img/content/about5-02.png') }}" alt="...">
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12 mb-4 mb-lg-0 wow fadeInLeft text-center" data-wow-delay=".1s">
                    <img src="{{ asset('frontend/assets/img/content/about4-01.png') }}" alt="...">
                </div>
                <div class="col-lg-6 col-md-12 wow fadeInRight" data-wow-delay=".1s">

                    <div class="ps-0 ps-lg-5">
                        <h2 class="font-weight-700 mb-4 line-height-normal"><span class="font-weight-300"> Send targeted
                                messages </span> to the right people of your agency</h2>

                        <p class="mb-2-3 small-title w-85">Our passion to work hard and deliver excellent results. It could
                            solve your customers and develop innovation.</p>
                        <ul class="list-style7">
                            <li><i class="fas fa-check"></i>Quick & easy process</li>
                            <li><i class="fas fa-check"></i>Your business deserves best</li>
                            <li><i class="fas fa-check"></i>The elements from one design to another</li>
                        </ul>

                    </div>

                </div>
            </div>
        </div>
    </section>
@endsection
