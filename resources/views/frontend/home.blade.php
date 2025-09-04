@extends('frontend.layouts.app')
@section('content')
    <section class="page-title-section bg-img cover-background left-overlay-dark" data-overlay-dark="1"
        data-background="{{ asset('frontend/assets/img/bg/page-title.jpg') }}">
        <div class="container lg-container">
            <div class="row">
                <div class="col-md-12">
                    <h1>Home</h1>
                </div>
            </div>
        </div>
        <div class="d-inline-block p-3 rounded-circle bg-primary position-absolute z-index-1 top-35 right-20 ani-top-bottom">
        </div>
        <div
            class="d-inline-block p-2 rounded-circle bg-secondary position-absolute z-index-1 top-25 left-10 ani-top-bottom">
        </div>
        <div
            class="d-inline-block bg-white p-3 ani-zoomin rounded-circle position-absolute bottom-5 left-10 opacity1 z-index-1">
        </div>
    </section>
    <section>
        <div class="main-banner-style03 bg-img cover-background primary-overlay" data-scroll-index="1" data-overlay-dark="2" style="background-color: #80d82b">
            <div class="owl-carousel owl-theme" id="testmonials-carousel">
                <div class="testmonial-style01 text-center">
                    <li>
                        <img src="{{ asset('frontend/assets/img/slider/slider-13.jpg') }}" alt="allied" id="wows1_0" />
                    </li>
                </div>
                <div class="testmonial-style01 text-center">
                    <li>
                        <img src="{{ asset('frontend/assets/img/slider/slider-16.jpg') }}" alt="allied" id="wows1_0" />
                    </li>
                </div>
                <div class="testmonial-style01 text-center">
                    <li>
                        <img src="{{ asset('frontend/assets/img/slider/slider-17.jpg') }}" alt="allied" id="wows1_0" />
                    </li>
                </div>
            </div>
            <div class="wave-area d-none d-lg-block">
                <div class="wave"></div>
                <div class="wave"></div>
            </div>
        </div>
    </section>
    <section>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0 hover-style3 text-center text-lg-start">
                    <div class="px-3 px-md-5 px-lg-0">
                        <img src="{{ asset('frontend/assets/img/content/content-10.svg') }}" alt="...">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="ps-lg-5">
                        <h2 class="mb-3">Vitaledge Academy Of Clinical Studies</h2>
                        <p class="display-28 mb-1-8" style="text-align: justify;">
                            “Institutions have a catalytic role to play and can bring a transformational change. We need to think scientifically about public health. Along with medical doctors, we need to develop in parallel the health management faculty so that we build health systems and institutions that can address problems effectively”
                        </p>
                        <p class="mb-1-8" style="text-align: justify;">
                            Public Health is a growing field that aims to prevent disease and promote good health amongst communities. Collective effort is required to address the public health challenges we face today.
                        </p>
                        <h2 class="mb-3">Who Are We</h2>
                        <p class="display-28 mb-1-8" style="text-align: justify;">
                            Vitaledge Academy Of Clinical Studies conducts Medical Education meetings and camps that helps towards continuous upgradation of skills and knowledge among the practicing doctors and healthcare professionals.
                        </p>
                        <p class="mb-1-8" style="text-align: justify;">
                            The objective of the foundation is to serve the medical knowledge needs of practicing doctors and other related healthcare professionals in order to enhance the quality of healthcare service provided to patients in rural and urban area.
                        </p>
                        <p class="mb-1-8" style="text-align: justify;">
                            Presently we are working with prominent senior faculty, Society and Associations in the medical fraternity to create CME activities thus leveraging the evidence based knowledge and skills of the thought leaders drawn from various medical specialties. Our services are supported by sponsorships.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="bg-primary-solid counter-box02" style="background-color: #80d82b;">
        <span class="right-shape d-none d-xl-block">
            <img src="{{ asset('frontend/assets/img/content/object-01.png') }}"></span>
        <span class="left-shape"></span>
        <div class="container position-relative z-index-99">

            <div class="w-95 w-sm-90 w-lg-50 text-center mx-auto mb-5 mb-md-7">
                <span class="d-block mb-2 text-white font-weight-600">We provide best</span>
                <h2 class="text-white">The bright and easiest help to grow your business</h2>
            </div>

            <div class="row mt-n5">
                <div class="col-6 col-md-3 mt-5">
                    <div class="text-center">
                        <h4 class="text-white h1"><span class="countup">15</span>+</h4>
                        <p class="mb-0 text-white">Experience Years</p>
                    </div>
                </div>
                <div class="col-6 col-md-3 mt-5">
                    <div class="text-center">
                        <h4 class="text-white h1"><span class="countup">634</span>+</h4>
                        <p class="mb-0 text-white">Happy clients</p>
                    </div>
                </div>
                <div class="col-6 col-md-3 mt-5">
                    <div class="text-center">
                        <h4 class="text-white h1"><span class="countup">951</span>+</h4>
                        <p class="mb-0 text-white">Finished Projects</p>
                    </div>
                </div>
                <div class="col-6 col-md-3 mt-5">
                    <div class="text-center">
                        <h4 class="text-white h1"><span class="countup">5</span>k</h4>
                        <p class="mb-0 text-white">Skilled Experts</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="bg-grey">
        <div class="container">
            <div class="w-md-75 w-lg-50 text-center mx-md-auto mb-6">
                <h2 class="line-title">Creative Team</h2>
            </div>
            <div class="row mt-n5">
                <div class="col-sm-6 col-lg-3 mt-5">
                    <div class="team-style04">
                        <div class="team-thumb">
                            <img src="{{ asset('frontend/assets/img/team/team-05.jpg') }}" alt="...">
                        </div>
                        <div class="team-details text-center rounded">
                            <div class="py-4 px-1">
                                <h5 class="mb-1 h6">Elmer Chavez</h5>
                                <span class="display-30">Founder</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3 mt-5">
                    <div class="team-style04">
                        <div class="team-thumb">
                            <img src="{{ asset('frontend/assets/img/team/team-06.jpg') }}" alt="...">
                        </div>
                        <div class="team-details text-center rounded">
                            <div class="py-4 px-1">
                                <h5 class="mb-1 h6">Elmira Milani</h5>
                                <span class="display-30">Co-Founder</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3 mt-5">
                    <div class="team-style04">
                        <div class="team-thumb">
                            <img src="{{ asset('frontend/assets/img/team/team-07.jpg') }}" alt="...">
                        </div>
                        <div class="team-details text-center rounded">
                            <div class="py-4 px-1">
                                <h5 class="mb-1 h6">Dorcas Laueri</h5>
                                <span class="display-30">Developer</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3 mt-5">
                    <div class="team-style04">
                        <div class="team-thumb">
                            <img src="{{ asset('frontend/assets/img/team/team-08.jpg') }}" alt="...">
                        </div>
                        <div class="team-details text-center rounded">
                            <div class="py-4 px-1">
                                <h5 class="mb-1 h6">Steven Miloler</h5>
                                <span class="display-30">Designer</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="testmonial-style08">
        <div class="container">
            <div class="w-md-85 w-lg-65 w-xl-50 text-center mx-auto mb-6 mb-lg-8">
                <h2 class="mb-0 text-white">Doctor's Feedback</h2>
            </div>
            <div class="owl-carousel owl-theme">
                <div class="card shadow-sm p-3 mb-3 bg-white border-0">
                    <div class="card-body">
                        <i class="ti-quote-left text-purple display-16 mb-3 d-block"></i>
                        <p class="mb-2-5">
                            Excepteur sint occaecat non proident, sunt in culpa qui officia deserunt
                            anim id est laborum anim.
                        </p>
                        <div class="d-flex align-items-center">
                            <div class="me-3 bg-purple sm-avatar rounded-circle text-center">
                                <img src="{{ asset('frontend/assets/img/avatar/avatar-13.png') }}" alt="..." class="mt-n2 w-auto mx-auto">
                            </div>
                            <div>
                                <h6 class="mb-0">Noah Kirk</h6>
                                <span class="small">Founder</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card shadow-sm p-3 mb-3 bg-white border-0">
                    <div class="card-body">
                        <i class="ti-quote-left text-yellow display-16 mb-3 d-block"></i>
                        <p class="mb-2-5">Excepteur sint occaecat non proident, sunt in culpa qui officia deserunt
                            anim id est laborum anim.</p>
                        <div class="d-flex align-items-center">
                            <div class="me-3 bg-yellow sm-avatar rounded-circle text-center">
                                <img src="{{ asset('frontend/assets/img/avatar/avatar-14.png') }}" alt="..." class="mt-n2 w-auto mx-auto">
                            </div>
                            <div>
                                <h6 class="mb-0">Holly Faucett</h6>
                                <span class="small">Designer</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card shadow-sm p-3 mb-3 bg-white border-0">
                    <div class="card-body">
                        <i class="ti-quote-left text-green display-16 mb-3 d-block"></i>
                        <p class="mb-2-5">Excepteur sint occaecat non proident, sunt in culpa qui officia deserunt
                            anim id est laborum anim.</p>
                        <div class="d-flex align-items-center">
                            <div class="me-3 bg-green sm-avatar rounded-circle text-center">
                                <img src="{{ asset('frontend/assets/img/avatar/avatar-15.png') }}" alt="..." class="mt-n2 w-auto mx-auto">
                            </div>
                            <div>
                                <h6 class="mb-0">Sean Quick</h6>
                                <span class="small">Designer</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card shadow-sm p-3 mb-3 bg-white border-0">
                    <div class="card-body">
                        <i class="ti-quote-left text-orange display-16 mb-3 d-block"></i>
                        <p class="mb-2-5">Excepteur sint occaecat non proident, sunt in culpa qui officia deserunt
                            anim id est laborum anim.</p>
                        <div class="d-flex align-items-center">
                            <div class="me-3 bg-orange sm-avatar rounded-circle text-center">
                                <img src="{{ asset('frontend/assets/img/avatar/avatar-16.png') }}" alt="..." class="mt-n2 w-auto mx-auto">
                            </div>
                            <div>
                                <h6 class="mb-0">Luca Benson</h6>
                                <span class="small">Developer</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card shadow-sm p-3 mb-3 bg-white border-0">
                    <div class="card-body">
                        <i class="ti-quote-left text-blue display-16 mb-3 d-block"></i>
                        <p class="mb-2-5">Excepteur sint occaecat non proident, sunt in culpa qui officia deserunt
                            anim id est laborum anim.</p>
                        <div class="d-flex align-items-center">
                            <div class="me-3 bg-blue sm-avatar rounded-circle text-center">
                                <img src="{{ asset('frontend/assets/img/avatar/avatar-17.png') }}" alt="..." class="mt-n2 w-auto mx-auto">
                            </div>
                            <div>
                                <h6 class="mb-0">David Monla</h6>
                                <span class="small">Developer</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="md pt-0">
        <div class="container">
            <div class="owl-carousel owl-theme clients-style2">
                <div class="item text-center">
                    <img src="{{ asset('frontend/assets/img/partners/client-07.png') }}" alt="...">
                </div>
                <div class="item text-center">
                    <img src="{{ asset('frontend/assets/img/partners/client-08.png') }}" alt="...">
                </div>
                <div class="item text-center">
                    <img src="{{ asset('frontend/assets/img/partners/client-09.png') }}" alt="...">
                </div>
                <div class="item text-center">
                    <img src="{{ asset('frontend/assets/img/partners/client-10.png') }}" alt="...">
                </div>
                <div class="item text-center">
                    <img src="{{ asset('frontend/assets/img/partners/client-11.png') }}" alt="...">
                </div>
                <div class="item text-center">
                    <img src="{{ asset('frontend/assets/img/partners/client-12.png') }}" alt="...">
                </div>
                <div class="item text-center">
                    <img src="{{ asset('frontend/assets/img/partners/client-13.png') }}" alt="...">
                </div>
                <div class="item text-center">
                    <img src="{{ asset('frontend/assets/img/partners/client-14.png') }}" alt="...">
                </div>
            </div>
        </div>
    </section>
@endsection
