@extends('frontend.layouts.app')
@section('content')
    <section class="page-title-section bg-img cover-background left-overlay-dark" data-overlay-dark="8"
        data-background="{{ asset('frontend/assets/img/bg/page-title.jpg') }}">
        <div class="container lg-container">

            <div class="row">
                <div class="col-md-12">
                    <h1>Gallary</h1>
                </div>
                <div class="col-md-12">
                    <ul class="ps-0">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="javascript:void(0)">Gallary</a></li>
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
                @foreach ($allPhotos as $row)
                    <div class="col-md-6 col-lg-3 card-style03 h-100 mt-5 wow fadeInUp" data-wow-delay=".2s">
                        <div class="blog-grid">
                            <div class="blog-grid-img position-relative">
                                <img alt="img" src="{{ asset('storage/photos/' . $row->image) }}"
                                    style="width: 3000px; height: 250px; object-fit: cover;">
                            </div>
                            <div class="blog-grid-text p-4">
                                <h3 class="h5 mb-3"><a href="javascript:void(0)">{{ $row->photo_name }}</a></h3>
                            </div>
                        </div>
                    </div>
                @endforeach
                @if (!count($allPhotos))
                    <div class="alert-info alert-dismissible text-center mt-5 wow fadeInUp">
                        <strong>Message!</strong> The gallery is currently empty.
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
