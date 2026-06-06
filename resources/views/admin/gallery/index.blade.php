<x-app-layout>
    @section('page-title', 'Gallery')
    @section('page-slug', 'Manage Galleries')

    <div>
        <div class="tile">
            <div class="tile-title-w-btn">
                <h3 class="title"><i class="fa fa-image"></i> All Galleries</h3>
                <div class="btn-group">
                    @can('gallery_create')
                        <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary">
                            <i class="fa fa-plus"></i> New Gallery
                        </a>
                    @endcan
                    @can('gallery_images_create')
                        <a href="{{ route('admin.gallery-images.create') }}" class="btn btn-success">
                            <i class="fa fa-upload"></i> Upload Image
                        </a>
                    @endcan
                </div>
            </div>

            <div class="tile-body">
                @if ($galleryes->count())
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered">
                            <thead class="thead-light">
                                <tr>
                                    <th width="60">#</th>
                                    <th>Name</th>
                                    <th>Slug</th>
                                    <th>Images</th>
                                    <th width="100">Total</th>
                                    @canany(['gallery_access', 'gallery_edit', 'gallery_delete'])
                                        <th class="text-center" width="160">Actions</th>
                                    @endcanany
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($galleryes as $gallery)
                                    <tr>
                                        <td>{{ $gallery->id }}</td>
                                        <td>
                                            <strong>{{ $gallery->name }}</strong>
                                            @if ($gallery->description)
                                                <br><small
                                                    class="text-muted">{{ Str::limit($gallery->description, 60) }}</small>
                                            @endif
                                        </td>
                                        <td><code>{{ $gallery->slug }}</code></td>
                                        <td>
                                            @foreach ($gallery->images->take(4) as $image)
                                                <img src="{{ asset($image->image) }}" class="img-thumbnail mr-1"
                                                    style="width:40px;height:40px;object-fit:cover;" alt="">
                                            @endforeach
                                            @if ($gallery->images->count() > 4)
                                                <span
                                                    class="badge badge-secondary align-top">+{{ $gallery->images->count() - 4 }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge badge-info">{{ $gallery->images->count() }} images</span>
                                        </td>
                                        @canany(['gallery_access', 'gallery_edit', 'gallery_delete'])
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm">
                                                    @can('gallery_access')
                                                        <a href="{{ route('admin.gallery.show', $gallery) }}"
                                                            class="btn btn-success" title="View">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                    @endcan
                                                    @can('gallery_edit')
                                                        <a href="{{ route('admin.gallery.edit', $gallery) }}"
                                                            class="btn btn-info" title="Edit">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                    @endcan
                                                    @can('gallery_delete')
                                                        <button type="button" class="btn btn-danger" title="Delete"
                                                            onclick="confirmDelete('{{ route('admin.gallery.destroy', $gallery) }}', '{{ $gallery->name }}')">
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
                        <i class="fa fa-images fa-4x text-muted mb-3"></i>
                        <h4>No Galleries Yet</h4>
                        <p class="text-muted">Create your first gallery to start organizing images.</p>
                        @can('gallery_create')
                            <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary">
                                <i class="fa fa-plus"></i> Create Gallery
                            </a>
                        @endcan
                    </div>
                @endif
            </div>
        </div>
    </div>

    @section('page-script')
        <script>
            function confirmDelete(url, name) {
                if (confirm('Are you sure you want to delete "' + name +
                    '"?\nAll images in this gallery will also be deleted.')) {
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
