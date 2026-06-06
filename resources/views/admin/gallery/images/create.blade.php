<x-app-layout>
    @section('page-title', 'Gallery Images')
    @section('page-slug', 'Upload Image')

    <div class="row">
        <div class="col-md-7">
            <div class="tile">
                <div class="tile-title-w-btn">
                    <h3 class="title"><i class="fa fa-upload"></i> Upload Gallery Image</h3>
                </div>

                <div class="tile-body">
                    <form method="POST" action="{{ route('admin.gallery-images.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <label for="gallery_id">Select Gallery <span class="text-danger">*</span></label>
                            <select name="gallery_id" id="gallery_id"
                                class="form-control @error('gallery_id') is-invalid @enderror">
                                <option value="">-- Choose a gallery --</option>
                                @foreach ($galleries as $gallery)
                                    <option value="{{ $gallery->id }}"
                                        {{ old('gallery_id') == $gallery->id ? 'selected' : '' }}>
                                        {{ $gallery->name }} ({{ $gallery->images->count() }} images)
                                    </option>
                                @endforeach
                            </select>
                            @error('gallery_id')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="images">Choose Image <span class="text-danger">*</span></label>
                            <div class="custom-file">
                                <input type="file" name="images" id="images"
                                    class="custom-file-input @error('images') is-invalid @enderror"
                                    accept="image/png, image/jpeg, image/gif">
                                <label class="custom-file-label" for="images">Choose file...</label>
                            </div>
                            @error('images')
                                <span class="invalid-feedback d-block"><strong>{{ $message }}</strong></span>
                            @enderror
                            <small class="form-text text-muted">
                                Accepted: JPEG, PNG, GIF (Max: 2MB)
                            </small>

                            <div id="image-preview" class="mt-3 text-center" style="display:none;">
                                <img id="preview-img" src="" class="img-thumbnail"
                                    style="max-height:250px;object-fit:contain;">
                                <p class="text-muted small mt-1" id="preview-name"></p>
                            </div>
                        </div>

                        <div class="tile-footer">
                            <button type="submit" class="btn btn-success">
                                <i class="fa fa-upload"></i> Upload Image
                            </button>
                            <a class="btn btn-secondary" href="{{ route('admin.gallery.index') }}">
                                <i class="fa fa-times-circle"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="tile">
                <div class="tile-title-w-btn">
                    <h3 class="title"><i class="fa fa-info-circle"></i> Guidelines</h3>
                </div>
                <div class="tile-body">
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fa fa-check-circle text-success"></i> Select the target gallery
                            first</li>
                        <li class="mb-2"><i class="fa fa-check-circle text-success"></i> Image formats: JPEG, PNG, GIF
                        </li>
                        <li class="mb-2"><i class="fa fa-check-circle text-success"></i> Maximum file size: 2MB</li>
                        <li class="mb-2"><i class="fa fa-check-circle text-success"></i> Images are automatically
                            resized</li>
                        <li><i class="fa fa-check-circle text-success"></i> One image per upload</li>
                    </ul>

                    <hr>

                    @if ($galleries->isEmpty())
                        <div class="alert alert-warning">
                            <i class="fa fa-exclamation-triangle"></i>
                            No galleries found. Please
                            <a href="{{ route('admin.gallery.create') }}" class="alert-link">create a gallery</a> first.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @section('page-script')
        <script>
            document.getElementById('images').addEventListener('change', function(e) {
                const file = e.target.files[0];
                const preview = document.getElementById('image-preview');
                const img = document.getElementById('preview-img');
                const name = document.getElementById('preview-name');
                const label = document.querySelector('.custom-file-label');

                if (file) {
                    label.textContent = file.name;
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        img.src = e.target.result;
                        preview.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                    name.textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
                } else {
                    label.textContent = 'Choose file...';
                    preview.style.display = 'none';
                }
            });
        </script>
    @endsection

</x-app-layout>
