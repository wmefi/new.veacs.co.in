@extends('admin.layouts.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Edit CMEs Report</h5>
                        <a href="{{ route('reportCmesList') }}">
                            <button class="btn btn-sm btn-primary" type="button">
                                <i class="menu-icon tf-icons ti ti-list"></i>
                                <span>Manage CMEs Report</span>
                            </button>
                        </a>
                    </div>
                    <div class="card-body">
                        <form class="custom-validation" method="POST"
                            action="{{ route('addUpdateReportCmes', $reportCmesData->token) }}"
                            enctype="multipart/form-data">
                            @method('PUT')
                            @csrf
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="mb-6">
                                        <label class="form-label">CME Category<font color="red"> *</font></label>
                                        <select class="form-select" name="lcid">
                                            <option selected value="">Select CME Category</option>
                                            @foreach ($liveCMEsData as $row)
                                                <option value="{{ $row->id }}"
                                                    {{ old('lcid', $reportCmesData->lcid) == $row->id ? 'selected' : '' }}>
                                                    {{ $row->cme_category }}</option>
                                            @endforeach
                                        </select>
                                        @error('lcid')
                                            <span class="messages">
                                                <p class="text-danger error">{{ $message }}</p>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-6">
                                        <label class="form-label" for="cme_name">CME Name<font color="red"> *</font>
                                        </label>
                                        <input type="text" name="cme_name"
                                            value="{{ old('cme_name', $reportCmesData->cme_name) }}" class="form-control"
                                            id="cme_name" placeholder="CME Name" />
                                        @error('cme_name')
                                            <span class="messages">
                                                <p class="text-danger error">{{ $message }}</p>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-6">
                                        <label class="form-label" for="cme_venue">CME Venue<font color="red"> *</font>
                                        </label>
                                        <input type="text" name="cme_venue"
                                            value="{{ old('cme_venue', $reportCmesData->cme_venue) }}" class="form-control"
                                            id="cme_venue" placeholder="CME Venue" />
                                        @error('cme_venue')
                                            <span class="messages">
                                                <p class="text-danger error">{{ $message }}</p>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="mb-6">
                                        <label class="form-label" for="cme_date">CME Date<font color="red"> *</font>
                                        </label>
                                        <input type="date" name="cme_date"
                                            value="{{ old('cme_date', $reportCmesData->cme_date) }}" class="form-control"
                                            id="cme_date" />
                                        @error('cme_date')
                                            <span class="messages">
                                                <p class="text-danger error">{{ $message }}</p>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-6">
                                        <label class="form-label" for="agenda_file">Agenda File<font color="red"> *
                                            </font>
                                        </label>
                                        <div class="input-group">
                                            <input type="file" class="form-control" id="agenda_file" name="agenda_file">
                                            @if($reportCmesData->agenda_exist)
                                                <a href="{{ route('openReportCmeFile', ['folder' => 'agenda_files', 'token' => $reportCmesData->token]) }}" target="_blank" class="btn btn-primary waves-effect">View</a>
                                            @endif
                                        </div>
                                        @error('agenda_file')
                                            <span class="messages">
                                                <p class="text-danger error">{{ $message }}</p>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-6">
                                        <label class="form-label" for="report_file">Report File<font color="red"> *
                                            </font>
                                        </label>
                                        <div class="input-group">
                                            <input type="file" class="form-control" id="report_file" name="report_file">
                                            @if($reportCmesData->report_exist)
                                                <a href="{{ route('openReportCmeFile', ['folder' => 'report_files', 'token' => $reportCmesData->token]) }}" target="_blank" class="btn btn-primary waves-effect">View</a>
                                            @endif
                                        </div>
                                        @error('report_file')
                                            <span class="messages">
                                                <p class="text-danger error">{{ $message }}</p>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="mb-6">
                                        <label class="form-label mb-3 d-flex">Status&nbsp;<font color="red">*</font>
                                        </label>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" name="status" value="active" id="active"
                                                {{ old('status', $reportCmesData->status) == 'active' ? 'checked' : '' }}
                                                class="form-check-input" checked>
                                            <label class="form-check-label" for="active">Active</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" name="status" id="inctive"
                                                {{ old('status', $reportCmesData->status) == 'inactive' ? 'checked' : '' }}
                                                value="inactive" class="form-check-input">
                                            <label class="form-check-label" for="inctive">Inactive</label>
                                        </div>
                                        @error('status')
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
                                    <a href="{{ route('reportCmesList') }}" class="btn btn-danger waves-effect">
                                        Cancel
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
