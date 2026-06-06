<x-app-layout>
    @section('page-title', 'Gallery Images')
    @section('page-slug', 'Edit Image')

    <div class="row">
        <div class="col-md-7">
            <div class="tile">
                <div class="tile-title-w-btn">
                    <h3 class="title"><i class="fa fa-edit"></i> Edit Image #{{ $gallery_image->id }}</h3>
                </div>

                <div class="tile-body">
                    <form method="POST" action="{{ route('admin.gallery-images.update', $gallery_image) }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="gallery_id">Select Gallery <span class="text-danger">*</span></label>
                            <select name="gallery_id" id="gallery_id"
                                class="form-control @error('gallery_id') is-invalid @enderror">
                                <option value="">-- Choose a gallery --</option>
                                @foreach ($galleries as $gallery)
                                    <option value="{{ $gallery->id }}"
                                        {{ old('gallery_id', $gallery_image->gallery_id) == $gallery->id ? 'selected' : '' }}>
                                        {{ $gallery->name }} ({{ $gallery->images->count() }} images)
                                    </option>
                                @endforeach
                            </select>
                            @error('gallery_id')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Current Image</label>
                            <div class="mb-2">
                                <a href="{{ asset($gallery_image->image) }}" target="_blank">
                                    <img src="{{ asset($gallery_image->image) }}" class="img-thumbnail"
                                        style="max-height:200px;" alt="Current Image">
                                </a>
                            </div>
                            <small class="text-muted">{{ basename($gallery_image->image) }}</small>
                        </div>

                        <div class="form-group">
                            <label for="images">Replace Image <small class="text-muted">(optional)</small></label>
                            <div class="custom-file">
                                <input type="file" name="images" id="images"
                                    class="custom-file-input @error('images') is-invalid @enderror"
                                    accept="image/png, image/jpeg, image/gif">
                                <label class="custom-file-label" for="images">Choose new file...</label>
                            </div>
                            @error('images')
                                <span class="invalid-feedback d-block"><strong>{{ $message }}</strong></span>
                            @enderror
                            <small class="form-text text-muted">
                                Leave empty to keep current image. Accepted: JPEG, PNG, GIF (Max: 2MB)
                            </small>

                            <div id="image-preview" class="mt-3 text-center" style="display:none;">
                                <img id="preview-img" src="" class="img-thumbnail"
                                    style="max-height:200px;object-fit:contain;">
                            </div>
                        </div>

                        <div class="tile-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-check-circle"></i> Update Image
                            </button>
                            <a class="btn btn-secondary"
                                href="{{ route('admin.gallery.show', $gallery_image->gallery_id) }}">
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
                    <h3 class="title"><i class="fa fa-bar-chart"></i> Details</h3>
                </div>
                <div class="tile-body">
                    <table class="table table-sm">
                        <tr>
                            <th>Image ID</th>
                            <td>#{{ $gallery_image->id }}</td>
                        </tr>
                        <tr>
                            <th>Gallery</th>
                            <td>
                                <a href="{{ route('admin.gallery.show', $gallery_image->gallery) }}">
                                    {{ $gallery_image->gallery->name }}
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <th>Uploaded</th>
                            <td>{{ $gallery_image->created_at->format('M d, Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Last Updated</th>
                            <td>{{ $gallery_image->updated_at->diffForHumans() }}</td>
                        </tr>
                    </table>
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
                const label = document.querySelector('.custom-file-label');

                if (file) {
                    label.textContent = file.name;
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        img.src = e.target.result;
                        preview.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                } else {
                    label.textContent = 'Choose new file...';
                    preview.style.display = 'none';
                }
            });
        </script>
    @endsection

</x-app-layout>
