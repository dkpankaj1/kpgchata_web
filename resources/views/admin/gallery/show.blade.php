<x-app-layout>
    @section('page-title', 'Gallery')
    @section('page-slug', $gallery->name)

    <div>
        <div class="tile">
            <div class="tile-title-w-btn">
                <h3 class="title">
                    <i class="fa fa-folder-open"></i> {{ $gallery->name }}
                    <small class="text-muted ml-2">{{ $gallery->images->count() }} images</small>
                </h3>
                <div class="btn-group">
                    @can('gallery_images_create')
                        <a href="{{ route('admin.gallery-images.create') }}" class="btn btn-success btn-sm">
                            <i class="fa fa-upload"></i> Add Image
                        </a>
                    @endcan
                    <a href="{{ route('admin.gallery.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fa fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>

            @if ($gallery->description)
                <div class="px-3 pb-2">
                    <p class="text-muted">{{ $gallery->description }}</p>
                </div>
            @endif

            <div class="tile-body">
                @if ($gallery->images->count())
                    <div class="row">
                        @foreach ($gallery->images as $image)
                            <div class="col-md-3 col-sm-4 col-6 mb-3">
                                <div class="card">
                                    <img src="{{ asset($image->image) }}" class="card-img-top"
                                        style="height:180px;object-fit:cover;" alt="Gallery Image">
                                    <div class="card-body p-2 text-center">
                                        <small class="text-muted">#{{ $image->id }}</small>
                                        <div class="btn-group btn-group-sm mt-1 d-flex justify-content-center">
                                            <a href="{{ asset($image->image) }}" target="_blank"
                                                class="btn btn-sm btn-outline-primary" title="View Full">
                                                <i class="fa fa-search-plus"></i>
                                            </a>
                                            @can('gallery_images_edit')
                                                <a href="{{ route('admin.gallery-images.edit', $image) }}"
                                                    class="btn btn-sm btn-outline-info" title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                            @endcan
                                            @can('gallery_images_delete')
                                                <button type="button" class="btn btn-sm btn-outline-danger" title="Delete"
                                                    onclick="confirmDeleteImage('{{ route('admin.gallery-images.destroy', $image) }}')">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            @endcan
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fa fa-picture-o fa-4x text-muted mb-3"></i>
                        <h4>No Images</h4>
                        <p class="text-muted">This gallery is empty. Upload your first image.</p>
                        @can('gallery_images_create')
                            <a href="{{ route('admin.gallery-images.create') }}" class="btn btn-success">
                                <i class="fa fa-upload"></i> Upload Image
                            </a>
                        @endcan
                    </div>
                @endif
            </div>
        </div>
    </div>

    @section('page-script')
        <script>
            function confirmDeleteImage(url) {
                if (confirm('Are you sure you want to delete this image?')) {
                    let form = document.createElement('form');
                    form.method = 'POST';
                    form.action = url;
                    form.innerHTML = '<input type="hidden" name="_method" value="DELETE">' +
                        '<input type="hidden" name="_token" value="{{ csrf_token() }}">';
                    document.body.appendChild(form);
                    form.submit();
                }
            }
        </script>
    @endsection

</x-app-layout>
