@extends('frontend.layouts.app')
@section('content')
    <section class="page-title-section bg-img cover-background left-overlay-dark" data-overlay-dark="8"
        data-background="{{ asset('frontend/assets/img/bg/page-title.jpg') }}">
        <div class="container lg-container">
            <div class="row">
                <div class="col-md-12">
                    <h1>CMEs Reports</h1>
                </div>
                <div class="col-md-12">
                    <ul class="ps-0">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="javascript:void(0)">CMEs Reports</a></li>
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
    <section>
        <div class="container">
            <div class="row mt-n5">
                <div class="col-md-9 mx-auto mb-6 mb-lg-8 mt-5">
                    <h2 class="mb-0">CME Reports in {{ $liveCmesRec->cme_category }}</h2>
                </div>
                <div class="col-md-3 mx-auto mb-6 mb-lg-8 mt-5 text-end">
                    <a class="btn btn-primary btn-sm" href="{{ route('liveCmes') }}">Back To Listing</a>
                </div>
            </div>
            <div class="row mt-n5">
                @foreach ($reportCmesData as $key => $item)
                    <div class="col-md-6 col-lg-3 mt-5 wow fadeInUp" data-wow-delay=".2s">
                        <div class="blog-grid">
                            <div class="blog-grid-img position-relative">
                                <img alt="img" src="{{ asset('frontend/assets/img/blog/blog-01.svg') }}">
                            </div>
                            <div class="blog-grid-text p-4">
                                <h3 class="h5 mb-3"><a href="#!">{{ $item->cme_name }}</a></h3>
                                <div class="row">
                                    <div class="text-start">
                                        <p class="display-30">{{ $item->cme_venue }}</p>
                                    </div>
                                    <div class="text-start mb-2">
                                        <i class="fas fa-calendar-alt"></i> {{ date('d-m-Y', strtotime($item->cme_date)) }}
                                    </div>
                                </div>
                                <div class="meta meta-style2">
                                    <div class="d-flex justify-content-between">
                                        @if($item->report_file)
                                        <a href="{{ asset('storage/report_files/' . $item->report_file) }}" target="_blank"
                                            class="btn btn-success btn-sm"><i class="fas fa-file"></i> Report
                                        </a>
                                        @else
                                        <button type="button" class="btn btn-success btn-sm"><i class="fas fa-file"></i> Report</button>
                                        @endif
                                        @if($item->agenda_file)
                                        <a href="{{ asset('storage/agenda_files/' . $item->agenda_file) }}" target="_blank"
                                            class="btn btn-primary btn-sm"><i class="fas fa-file"></i> Agenda
                                        </a>
                                        @else
                                        <button type="button" class="btn btn-primary btn-sm"><i class="fas fa-file"></i> Agenda</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                @if (!count($reportCmesData))
                    <div class="alert-info alert-dismissible text-center">
                        <strong>Message!</strong> There are no Live CME report at the moment.
                    </div>
                @endif
            </div>
    </section>
@endsection
