<x-app-layout>
    @section('page-title', 'Gallery Images')
    @section('page-slug', 'View Image')

    <div class="row">
        <div class="col-md-8">
            <div class="tile">
                <div class="tile-title-w-btn">
                    <h3 class="title"><i class="fa fa-eye"></i> Image #{{ $gallery_image->id }}</h3>
                    <div class="btn-group">
                        @can('gallery_images_edit')
                            <a href="{{ route('admin.gallery-images.edit', $gallery_image) }}" class="btn btn-info btn-sm">
                                <i class="fa fa-edit"></i> Edit
                            </a>
                        @endcan
                        <a href="{{ route('admin.gallery.show', $gallery_image->gallery_id) }}"
                            class="btn btn-secondary btn-sm">
                            <i class="fa fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>

                <div class="tile-body text-center">
                    <a href="{{ asset($gallery_image->image) }}" target="_blank">
                        <img src="{{ asset($gallery_image->image) }}" class="img-fluid" style="max-height:500px;"
                            alt="Gallery Image">
                    </a>

                    <div class="mt-3">
                        <a href="{{ asset($gallery_image->image) }}" class="btn btn-outline-primary" target="_blank"
                            download>
                            <i class="fa fa-download"></i> Download Image
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="tile">
                <div class="tile-title-w-btn">
                    <h3 class="title"><i class="fa fa-info-circle"></i> Details</h3>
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
                                    <i class="fa fa-folder"></i> {{ $gallery_image->gallery->name }}
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <th>File</th>
                            <td><small>{{ basename($gallery_image->image) }}</small></td>
                        </tr>
                        <tr>
                            <th>Uploaded</th>
                            <td>{{ $gallery_image->created_at->format('M d, Y') }}<br>
                                <small class="text-muted">{{ $gallery_image->created_at->diffForHumans() }}</small>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="tile">
                <div class="tile-body text-center">
                    @can('gallery_images_delete')
                        <button type="button" class="btn btn-danger btn-block"
                            onclick="confirmDelete('{{ route('admin.gallery-images.destroy', $gallery_image) }}')">
                            <i class="fa fa-trash"></i> Delete This Image
                        </button>
                    @endcan
                </div>
            </div>
        </div>
    </div>

    @section('page-script')
        <script>
            function confirmDelete(url) {
                if (confirm('Are you sure you want to delete this image?\nThis action cannot be undone.')) {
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
