<x-app-layout>
    @section('page-title', 'Gallery')
    @section('page-slug', 'Edit Gallery')

    <div class="row">
        <div class="col-md-8">
            <div class="tile">
                <div class="tile-title-w-btn">
                    <h3 class="title"><i class="fa fa-edit"></i> Edit: {{ $gallery->name }}</h3>
                </div>

                <div class="tile-body">
                    <form method="POST" action="{{ route('admin.gallery.update', $gallery) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="name">Gallery Name <span class="text-danger">*</span></label>
                            <input class="form-control @error('name') is-invalid @enderror" type="text"
                                id="name" name="name" placeholder="Enter gallery name"
                                value="{{ old('name', $gallery->name) }}" autofocus>
                            @error('name')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                            <small class="form-text text-muted">
                                Slug: <code
                                    id="slug-preview">{{ old('name') ? Str::slug(old('name')) : $gallery->slug }}</code>
                            </small>
                        </div>

                        <div class="form-group">
                            <label for="description">Description <span class="text-danger">*</span></label>
                            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                                rows="5" placeholder="Describe this gallery...">{{ old('description', $gallery->description) }}</textarea>
                            @error('description')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="tile-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-check-circle"></i> Update Gallery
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
                    <h3 class="title"><i class="fa fa-bar-chart"></i> Stats</h3>
                </div>
                <div class="tile-body">
                    <div class="widget-small">
                        <i class="icon fa fa-image fa-3x text-info"></i>
                        <div class="info">
                            <h4>{{ $gallery->images->count() }}</h4>
                            <p><b>Images</b></p>
                        </div>
                    </div>
                    <hr>
                    <p class="text-muted small">
                        Created: {{ $gallery->created_at->format('M d, Y') }}<br>
                        Last updated: {{ $gallery->updated_at->diffForHumans() }}
                    </p>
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
                document.getElementById('slug-preview').textContent = slug || '{{ $gallery->slug }}';
            });
        </script>
    @endsection

</x-app-layout>
