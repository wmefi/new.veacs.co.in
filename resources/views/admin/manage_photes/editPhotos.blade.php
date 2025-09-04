@extends('admin.layouts.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Edit Photo</h5>
                        <a href="{{ route('photosList') }}">
                            <button class="btn btn-sm btn-primary" type="button">
                                <i class="menu-icon tf-icons ti ti-photo"></i>
                                <span>Manage Photos</span>
                            </button>
                        </a>
                    </div>
                    <div class="card-body">
                        <form class="custom-validation" method="POST"
                            action="{{ route('addUpdatePhotos', $photosData->token) }}" enctype="multipart/form-data">
                            @method('PUT')
                            @csrf
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-6">
                                        <label class="form-label" for="photo_name">Photo Name<font color="red"> *
                                            </font></label>
                                        <input type="text" name="photo_name"
                                            value="{{ old('photo_name', $photosData->photo_name) }}" class="form-control"
                                            id="photo_name" placeholder="Photo Name" />
                                        @error('photo_name')
                                            <span class="messages">
                                                <p class="text-danger error">{{ $message }}</p>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="mb-6">
                                        <label class="form-label">Image</label>
                                        <input type="file" name="image"
                                            value="{{ old('image', $photosData->image) }}" class="form-control"
                                            id="image" />
                                        @error('image')
                                            <span class="messages">
                                                <p class="text-danger error">{{ $message }}</p>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-6">
                                        <label class="form-label mb-3 d-flex">Visibility&nbsp;<font color="red">*</font>
                                        </label>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" name="visibility" value="yes" id="yes"
                                                {{ old('visibility', $photosData->visibility) == 'yes' ? 'checked' : '' }}
                                                class="form-check-input" checked>
                                            <label class="form-check-label" for="yes">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" name="visibility"
                                                {{ old('visibility', $photosData->visibility) == 'no' ? 'checked' : '' }}
                                                id="no" value="no" class="form-check-input">
                                            <label class="form-check-label" for="no">No</label>
                                        </div>
                                        @error('visibility')
                                            <span class="messages">
                                                <p class="text-danger error">{{ $message }}</p>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    @if (!empty($photosData->image))
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/photos/' . $photosData->image) }}"
                                                alt="{{ $altText ?? 'Photo' }}" width="80" height="80"
                                                style="object-fit: cover; border-radius: 8px;">
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="mb-0">
                                <div>
                                    <button type="submit" class="btn btn-primary waves-effect waves-light me-1">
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
