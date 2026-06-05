<x-app-layout>
    @section('page-title', 'Site Settings')
    @section('page-slug', 'Edit Settings')

    <div class="tile">
        <div class="tile-body">

            <form method="POST" action="{{ route('admin.setting.update') }}" enctype="multipart/form-data">
                @csrf
                @method('put')

                <!-- Row 1: name + phone -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Site Name <span class="text-danger">*</span></label>
                            <input class="form-control @error('name') is-invalid @enderror" type="text" name="name"
                                placeholder="Enter site name" value="{{ old('name', $setting->site_name) }}">
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Email</label>
                            <input class="form-control @error('email') is-invalid @enderror" type="email"
                                name="email" placeholder="Enter email address"
                                value="{{ old('email', $setting->email) }}">
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Phone</label>
                            <input class="form-control @error('phone') is-invalid @enderror" type="text"
                                name="phone" placeholder="Enter phone number"
                                value="{{ old('phone', $setting->phone) }}">
                            @error('phone')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Row 3: logo + favicon -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Logo</label>
                            <div class="border border-1 d-flex justify-content-center py-2 mb-1">
                                <img src="{{ $setting->logo_url }}" alt="" style="height: 50px;">
                            </div>
                            <input class="form-control @error('logo') is-invalid @enderror" type="file"
                                name="logo" accept="image/png, image/jpeg">
                            @error('logo')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Favicon</label>
                            <div class="border border-1 d-flex justify-content-center py-2 mb-1">
                                <img src="{{ $setting->favicon_url }}" alt="" style="height: 50px;">
                            </div>
                            <input class="form-control @error('favicon') is-invalid @enderror" type="file"
                                name="favicon" accept="image/png, image/jpeg">
                            @error('favicon')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Row 4: office_hour + working_hours + our_location -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Office Hours</label>
                            <input class="form-control @error('office_hour') is-invalid @enderror" type="text"
                                name="office_hour" placeholder="e.g. 09:00 AM - 05:00 PM"
                                value="{{ old('office_hour', $setting->office_hour) }}">
                            @error('office_hour')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Working Hours</label>
                            <input class="form-control @error('working_hours') is-invalid @enderror" type="text"
                                name="working_hours" placeholder="e.g. 09:00 AM - 05:00 PM"
                                value="{{ old('working_hours', $setting->working_hours) }}">
                            @error('working_hours')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Our Location (Map URL)</label>
                            <input class="form-control @error('our_location') is-invalid @enderror" type="url"
                                name="our_location" placeholder="Enter Google Maps URL"
                                value="{{ old('our_location', $setting->our_location) }}">
                            @error('our_location')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Row 5: meta_title + meta_description + meta_keyword -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Meta Title</label>
                            <input class="form-control @error('meta_title') is-invalid @enderror" type="text"
                                name="meta_title" placeholder="Enter meta title"
                                value="{{ old('meta_title', $setting->meta_title) }}">
                            @error('meta_title')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Meta Description</label>
                            <input class="form-control @error('meta_description') is-invalid @enderror" type="text"
                                name="meta_description" placeholder="Enter meta description"
                                value="{{ old('meta_description', $setting->meta_description) }}">
                            @error('meta_description')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Meta Keywords</label>
                            <input class="form-control @error('meta_keyword') is-invalid @enderror" type="text"
                                name="meta_keyword" placeholder="Enter meta keywords"
                                value="{{ old('meta_keyword', $setting->meta_keyword) }}">
                            @error('meta_keyword')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Row 6: address -->
                <div class="row justify-content-center">
                    <div class="col-12">
                        <div class="form-group">
                            <label>Address</label>
                            <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3"
                                placeholder="Enter address">{{ old('address', $setting->address) }}</textarea>
                            @error('address')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- buttons -->
                <div class="tile-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-fw fa-lg fa-check-circle"></i>Update
                    </button>
                    &nbsp;&nbsp;&nbsp;
                    <a class="btn btn-secondary" href="{{ route('admin.dashboard') }}">
                        <i class="fa fa-fw fa-lg fa-times-circle"></i>Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>
</x-app-layout>
