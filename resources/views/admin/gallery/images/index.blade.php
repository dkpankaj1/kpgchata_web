<x-app-layout>
    @section('page-title', 'Gallery Images')
    @section('page-slug', 'All Images')

    <div>
        <div class="tile">
            <div class="tile-title-w-btn">
                <h3 class="title"><i class="fa fa-picture-o"></i> All Gallery Images</h3>
                <div class="btn-group">
                    @can('gallery_images_create')
                        <a href="{{ route('admin.gallery-images.create') }}" class="btn btn-success btn-sm">
                            <i class="fa fa-upload"></i> Upload New
                        </a>
                    @endcan
                    <a href="{{ route('admin.gallery.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fa fa-arrow-left"></i> Galleries
                    </a>
                </div>
            </div>

            <div class="tile-body">
                @if ($images->count())
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead class="thead-light">
                                <tr>
                                    <th width="60">#</th>
                                    <th width="100">Thumbnail</th>
                                    <th>Gallery</th>
                                    <th>Uploaded</th>
                                    @canany(['gallery_images_access', 'gallery_images_edit', 'gallery_images_delete'])
                                        <th class="text-center" width="140">Actions</th>
                                    @endcanany
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($images as $image)
                                    <tr>
                                        <td>{{ $image->id }}</td>
                                        <td>
                                            <a href="{{ asset($image->image) }}" target="_blank">
                                                <img src="{{ asset($image->image) }}" class="img-thumbnail"
                                                    style="width:60px;height:60px;object-fit:cover;" alt="">
                                            </a>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.gallery.show', $image->gallery) }}">
                                                {{ $image->gallery->name }}
                                            </a>
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $image->created_at->diffForHumans() }}</small>
                                        </td>
                                        @canany(['gallery_images_access', 'gallery_images_edit',
                                            'gallery_images_delete'])
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm">
                                                    @can('gallery_images_access')
                                                        <a href="{{ route('admin.gallery-images.show', $image) }}"
                                                            class="btn btn-success" title="View">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                    @endcan
                                                    @can('gallery_images_edit')
                                                        <a href="{{ route('admin.gallery-images.edit', $image) }}"
                                                            class="btn btn-info" title="Edit">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    @endcan
                                                    @can('gallery_images_delete')
                                                        <button type="button" class="btn btn-danger" title="Delete"
                                                            onclick="confirmDeleteImage('{{ route('admin.gallery-images.destroy', $image) }}')">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    @endcan
                                                </div>
                                            </td>
                                        @endcanany
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fa fa-picture-o fa-4x text-muted mb-3"></i>
                        <h4>No Images Uploaded</h4>
                        <p class="text-muted">Upload your first gallery image to get started.</p>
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
