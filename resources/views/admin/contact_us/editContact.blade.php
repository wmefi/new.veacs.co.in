@extends('admin.layouts.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Edit Contact Us</h5>
                        <a href="{{ route('contactList') }}">
                            <button class="btn btn-sm btn-primary" type="button">
                                <i class="menu-icon tf-icons ti ti-phone"></i>
                                <span>Contact Us</span>
                            </button>
                        </a>
                    </div>
                    <div class="card-body">
                        <form class="custom-validation" method="POST"
                            action="{{ route('addUpdateContactUs', $contactData->token) }}">
                            @method('PUT')
                            @csrf
                            <div class="mb-6">
                                <label class="form-label" for="email_id">Email id<font color="red"> *</font></label>
                                <input type="email" name="email_id" value="{{ old('email_id', $contactData->email_id) }}"
                                    class="form-control" id="email_id" placeholder="Email id" />
                                @error('email_id')
                                    <span class="messages">
                                        <p class="text-danger error">{{ $message }}</p>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-6">
                                <label class="form-label" for="mobile_no">Mobile No<font color="red"> *</font></label>
                                <input type="text" name="mobile_no"
                                    value="{{ old('mobile_no', $contactData->mobile_no) }}" class="form-control"
                                    id="mobile_no" placeholder="Mobile No " />
                                @error('mobile_no')
                                    <span class="messages">
                                        <p class="text-danger error">{{ $message }}</p>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-6">
                                <label class="form-label" for="google_map_link">Google Map Link<font color="red"> *
                                    </font></label>
                                <textarea rows="4" type="text" name="google_map_link" id="google_map_link" class="form-control" placeholder="Google Map Link">{{ old('google_map_link', $contactData->google_map_link) }}</textarea>
                                @error('google_map_link')
                                    <span class="messages">
                                        <p class="text-danger error">{{ $message }}</p>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-6">
                                <label class="form-label" for="address">Address<font color="red"> *</font></label>
                                <textarea rows="3" type="text" name="address" value="{{ old('address', $contactData->address) }}"
                                    class="form-control" id="address" placeholder="Address">{{ old('address', $contactData->address) }}</textarea>
                                @error('address')
                                    <span class="messages">
                                        <p class="text-danger error">{{ $message }}</p>
                                    </span>
                                @enderror
                            </div>
                            <div class="mb-0">
                                <div>
                                    <button type="submit" class="btn btn-primary waves-effect waves-light me-1">
                                        Submit
                                    </button>
                                    <a href="{{ route('contactList') }}" class="btn btn-danger waves-effect"> Cancel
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
