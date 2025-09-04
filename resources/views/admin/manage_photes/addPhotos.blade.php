@extends('admin.layouts.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Add Photos</h5>
                        <a href="{{ route('photosList') }}">
                            <button class="btn btn-sm btn-primary" type="button">
                                <i class="menu-icon tf-icons ti ti-photo"></i>
                                <span>Manage Photos</span>
                            </button>
                        </a>
                    </div>
                    <div class="card-body">
                        <form class="custom-validation" method="POST" action="{{ route('addUpdatePhotos') }}"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                @for ($i = 1; $i <= 5; $i++)
                                    <div class="col-lg-6">
                                        <div class="mb-6">
                                            <label class="form-label" for="photo_name_{{ $i }}">Photo Name
                                                {{ $i }}
                                                @if ($i == 1)
                                                    <font color="red"> *</font>
                                                @endif
                                            </label>
                                            <input type="text" name="photo_name_{{ $i }}"
                                                value="{{ old('photo_name_' . $i) }}" class="form-control"
                                                id="photo_name_{{ $i }}"
                                                placeholder="Photo Name {{ $i }}" />
                                            @error('photo_name_' . $i)
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="mb-6">
                                            <label class="form-label" for="image_{{ $i }}">Image
                                                {{ $i }}
                                                @if ($i == 1)
                                                    <font color="red"> *</font>
                                                @endif
                                            </label>
                                            <input class="form-control" type="file" name="image_{{ $i }}"
                                                id="image_{{ $i }}" />
                                            @error('image_' . $i)
                                                <span class="messages">
                                                    <p class="text-danger error">{{ $message }}</p>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                @endfor
                                <div class="mb-6">
                                    <label class="form-label mb-3 d-flex">Visibility&nbsp;<font color="red">*</font>
                                    </label>
                                    <div class="form-check form-check-inline">
                                        <input type="radio" name="visibility" value="yes" id="yes"
                                            {{ old('visibility') == 'yes' ? 'checked' : '' }} class="form-check-input"
                                            checked>
                                        <label class="form-check-label" for="yes">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input type="radio" name="visibility" id="no"
                                            {{ old('visibility') == 'no' ? 'checked' : '' }} value="no"
                                            class="form-check-input">
                                        <label class="form-check-label" for="no">No</label>
                                    </div>
                                    @error('visibility')
                                        <span class="messages">
                                            <p class="text-danger error">{{ $message }}</p>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-0">
                                <div>
                                    <button type="submit" class="btn btn-primary waves-effect ">
                                        Submit
                                    </button>
                                    <a href="{{ route('photosList') }}" class="btn btn-danger waves-effect"> Cancel </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
