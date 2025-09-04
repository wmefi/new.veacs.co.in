@extends('admin.layouts.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Edit Live CMEs</h5>
                        <a href="{{ route('liveCmesList') }}">
                            <button class="btn btn-sm btn-primary" type="button">
                                <i class="menu-icon tf-icons ti ti-list"></i>
                                <span>Manage Live CMEs</span>
                            </button>
                        </a>
                    </div>

                    <div class="card-body">
                        <form class="custom-validation" method="POST"
                            action="{{ route('addUpdateLiveCmes', $liveCmesData->token) }}" enctype="multipart/form-data">
                            @method('PUT')
                            @csrf
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-6">
                                        <label class="form-label" for="cme_category">CME Category<font color="red"> *
                                            </font>
                                        </label>
                                        <input type="text" name="cme_category"
                                            value="{{ old('cme_category', $liveCmesData->cme_category) }}"
                                            class="form-control" id="cme_category" placeholder="Event Category" />
                                        @error('cme_category')
                                            <span class="messages">
                                                <p class="text-danger error">{{ $message }}</p>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-6">
                                        <label class="form-label" for="cme_description">CME Description<font color="red">
                                                * </font></label>
                                        <input type="text" name="cme_description"
                                            value="{{ old('cme_description', $liveCmesData->cme_description) }}"
                                            class="form-control" id="cme_description" placeholder="CME Description" />
                                        @error('cme_description')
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
                                        <label class="form-label">CME Image<font color="red"> *</font></label>
                                        <input type="file" name="event_image" class="form-control" id="event_image"
                                            placeholder="Event Image" />
                                        @error('event_image')
                                            <span class="messages">
                                                <p class="text-danger error">{{ $message }}</p>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    @if (!empty($liveCmesData->cme_image))
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/cme_images/' . $liveCmesData->cme_image) }}"
                                                alt="{{ $altText ?? 'CME Image' }}" width="80" height="80"
                                                style="object-fit: cover; border-radius: 8px;">
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-6">
                                    <label class="form-label mb-3 d-flex">Visibility&nbsp;<font color="red">*</font>
                                    </label>
                                    <div class="form-check form-check-inline">
                                        <input type="radio" name="visibility" value="yes" id="yes"
                                            {{ old('visibility', $liveCmesData->visibility) == 'yes' ? 'checked' : '' }}
                                            class="form-check-input" checked>
                                        <label class="form-check-label" for="yes">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input type="radio" name="visibility"
                                            {{ old('visibility', $liveCmesData->visibility) == 'no' ? 'checked' : '' }}
                                            value="no" id="no" class="form-check-input">
                                        <label class="form-check-label" for="no">No</label>
                                        @error('visibility')
                                            <span class="messages">
                                                <p class="text-danger error">{{ $message }}</p>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="mb-0">
                                <div>
                                    <button type="submit" class="btn btn-primary waves-effect waves-light me-1">
                                        Submit
                                    </button>
                                    <a href="{{ route('liveCmesList') }}" class="btn btn-danger waves-effect"> Cancel
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection


