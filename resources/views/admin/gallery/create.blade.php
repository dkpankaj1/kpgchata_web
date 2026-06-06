<x-app-layout>
    @section('page-title', 'Gallery')
    @section('page-slug', 'Create Gallery')

    <div class="row">
        <div class="col-md-8">
            <div class="tile">
                <div class="tile-title-w-btn">
                    <h3 class="title"><i class="fa fa-plus-circle"></i> New Gallery</h3>
                </div>

                <div class="tile-body">
                    <form method="POST" action="{{ route('admin.gallery.store') }}">
                        @csrf

                        <div class="form-group">
                            <label for="name">Gallery Name <span class="text-danger">*</span></label>
                            <input class="form-control @error('name') is-invalid @enderror" type="text"
                                id="name" name="name" placeholder="Enter gallery name"
                                value="{{ old('name') }}" autofocus>
                            @error('name')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                            <small class="form-text text-muted">
                                Slug will be auto-generated: <code
                                    id="slug-preview">{{ old('name') ? Str::slug(old('name')) : 'gallery-name' }}</code>
                            </small>
                        </div>

                        <div class="form-group">
                            <label for="description">Description <span class="text-danger">*</span></label>
                            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                                rows="5" placeholder="Describe this gallery...">{{ old('description') }}</textarea>
                            @error('description')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="tile-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-check-circle"></i> Create Gallery
                            </button>
                            <a class="btn btn-secondary" href="{{ route('admin.gallery.index') }}">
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
                    <p class="text-muted">Create a gallery to organize your images. You can upload images to this
                        gallery after creating it.</p>
                    <ul class="list-unstyled">
                        <li><i class="fa fa-check text-success"></i> Name is required</li>
                        <li><i class="fa fa-check text-success"></i> Slug auto-generated</li>
                        <li><i class="fa fa-check text-success"></i> Description required</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @section('page-script')
        <script>
            document.getElementById('name').addEventListener('input', function() {
                let slug = this.value.toLowerCase()
                    .replace(/[^\w\s-]/g, '')
                    .replace(/[\s_]+/g, '-')
                    .replace(/^-+|-+$/g, '');
                document.getElementById('slug-preview').textContent = slug || 'gallery-name';
            });
        </script>
    @endsection

</x-app-layout>
