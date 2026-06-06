<x-app-layout>
    @section('page-title', 'Administration')
    @section('page-slug', 'Edit Principal Section')

    <div class="row">
        <div class="col-md-8">
            <div class="tile">
                <div class="tile-title-w-btn">
                    <h3 class="title"><i class="fa fa-edit"></i> Edit Principal Section</h3>
                </div>

                <div class="tile-body">
                    <form method="POST" action="{{ route('admin.administration.principal.edit') }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="name">Name <span class="text-danger">*</span></label>
                            <input class="form-control @error('name') is-invalid @enderror" type="text"
                                id="name" name="name" placeholder="Enter name"
                                value="{{ old('name', $data->name) }}" autofocus>
                            @error('name')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="designation">Designation</label>
                            <input class="form-control @error('designation') is-invalid @enderror" type="text"
                                id="designation" name="designation" placeholder="Enter designation"
                                value="{{ old('designation', $data->designation) }}">
                            @error('designation')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="bio">Bio</label>
                            <textarea name="bio" id="bio" class="form-control @error('bio') is-invalid @enderror" rows="8"
                                placeholder="Write bio...">{{ old('bio', $data->bio) }}</textarea>
                            @error('bio')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                            <small class="form-text text-muted">HTML tags are supported.</small>
                        </div>

                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea name="message" id="message" class="form-control @error('message') is-invalid @enderror" rows="8"
                                placeholder="Write message...">{{ old('message', $data->message) }}</textarea>
                            @error('message')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                            <small class="form-text text-muted">HTML tags are supported.</small>
                        </div>

                        <div class="form-group">
                            <label for="avatar">Avatar</label>
                            @if ($data->avatar)
                                <div class="mb-2">
                                    <img src="{{ asset($data->avatar) }}" class="img-thumbnail" height="100"
                                        width="100" alt="Avatar">
                                </div>
                            @endif
                            <div class="custom-file">
                                <input type="file" name="avatar" id="avatar"
                                    class="custom-file-input @error('avatar') is-invalid @enderror"
                                    accept="image/png, image/gif, image/jpeg">
                                <label class="custom-file-label" for="avatar">Choose file...</label>
                            </div>
                            @error('avatar')
                                <span class="invalid-feedback d-block"><strong>{{ $message }}</strong></span>
                            @enderror
                            <small class="form-text text-muted">Accepted: JPG, PNG, GIF (Max: 2MB). Leave empty to keep
                                current.</small>
                        </div>

                        <div class="tile-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-check-circle"></i> Update
                            </button>
                            <a class="btn btn-secondary" href="{{ route('admin.dashboard') }}">
                                <i class="fa fa-times-circle"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="tile">
                <div class="tile-title-w-btn">
                    <h3 class="title"><i class="fa fa-info-circle"></i> Info</h3>
                </div>
                <div class="tile-body">
                    <p>Manage the <strong>Principal</strong> section details here.</p>
                    <ul class="list-unstyled">
                        <li><strong>Name:</strong> {{ $data->name ?? 'Not set' }}</li>
                        <li><strong>Designation:</strong> {{ $data->designation ?? 'Not set' }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
