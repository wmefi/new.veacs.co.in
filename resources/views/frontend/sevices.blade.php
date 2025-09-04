@extends('frontend.layouts.app')
@section('content')
    <section class="page-title-section bg-img cover-background left-overlay-dark" data-overlay-dark="8"
        data-background="{{ asset('frontend/assets/img/bg/page-title.jpg') }}">
        <div class="container lg-container">

            <div class="row">
                <div class="col-md-12">
                    <h1>Sevices</h1>
                </div>
                <div class="col-md-12">
                    <ul class="ps-0">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="javascript:void(0)">Sevices</a></li>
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
                <h2 class="mb-0">VEACS Services</h2>
            </div>
            <div class="row mt-n4">
                <div class="col-md-6 col-lg-4 mt-4">
                    <div class="card card-style05 pt-2-8 pb-2-4 px-1-6 wow fadeInUp" data-wow-delay=".2s">
                        <i class="fas fa-clone"></i>
                        <h3 class="h5 mb-3">Faculty facilitation </h3>
                        <p class="mb-0 w-90 w-md-75 w-lg-100 mx-auto">Inviting national and international faculty for ISP programs from renowned Institutions and societies.</p>

                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mt-4">
                    <div class="card card-style05 pt-2-8 pb-2-4 px-1-6 wow fadeInUp" data-wow-delay=".4s">
                        <i class="fab fa-delicious"></i>
                        <h3 class="h5 mb-3">Live Meetings</h3>
                        <p class="mb-0 w-90 w-md-75 w-lg-100 mx-auto">Helping in planning and executing live educational programs in collaboration with national and international associations / reputed medical societies and eminent medical institutions</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mt-4">
                    <div class="card card-style05 pt-2-8 pb-2-4 px-1-6 wow fadeInUp" data-wow-delay=".6s">
                        <i class="fas fa-chart-pie"></i>
                        <h3 class="h5 mb-3">Medical</h3>
                        <p class="mb-0 w-90 w-md-75 w-lg-100 mx-auto">Medical Camps and Patient education.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mt-4">
                    <div class="card card-style05 pt-2-8 pb-2-4 px-1-6 wow fadeInUp" data-wow-delay=".8s">
                        <i class="fas fa-cog"></i>
                        <h3 class="h5 mb-3">Workshops</h3>
                        <p class="mb-0 w-90 w-md-75 w-lg-100 mx-auto">Hands-on Workshops</p>

                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mt-4">
                    <div class="card card-style05 pt-2-8 pb-2-4 px-1-6 wow fadeInUp" data-wow-delay="1s">
                        <i class="fas fa-shield-alt"></i>
                        <h3 class="h5 mb-3">Surgery Workshops</h3>
                        <p class="mb-0 w-90 w-md-75 w-lg-100 mx-auto">Live surgery workshops.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mt-4">
                    <div class="card card-style05 pt-2-8 pb-2-4 px-1-6 wow fadeInUp" data-wow-delay="1.2s">
                        <i class="far fa-life-ring"></i>
                        <h3 class="h5 mb-3">CME Meetings</h3>
                        <p class="mb-0 w-90 w-md-75 w-lg-100 mx-auto">Association CME Meetings Collaborative CMEs.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
