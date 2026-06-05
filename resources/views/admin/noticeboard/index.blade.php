<x-app-layout>
    @section('page-title', 'Notice Board')
    @section('page-slug', 'Manage Notice Board')

    <div>
        <div class="tile">
            <div class="mb-3">
                <a href="{{ route('admin.notice.create') }}" class="btn btn-primary">
                    <i class="fas fa fa-plus"></i> Create New
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Created At</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($notices as $notice)
                            <tr>
                                <td>{{ $notice->id }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($notice->title, 50) }}</td>
                                <td>{{ $notice->created_at->format('d M, Y') }}</td>
                                <td>
                                    @if ($notice->is_publish)
                                        <span class="badge badge-success">Published</span>
                                    @else
                                        <span class="badge badge-secondary">Draft</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.notice.show', $notice) }}" class="btn btn-sm btn-success"
                                        title="View">
                                        View
                                    </a>
                                    <a href="{{ route('admin.notice.edit', $notice) }}" class="btn btn-sm btn-info"
                                        title="Edit">
                                        Edit
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger btn-delete" title="Delete"
                                        data-id="{{ $notice->id }}" data-title="{{ $notice->title }}"
                                        data-url="{{ route('admin.notice.destroy', $notice) }}">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No notices found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="tile-footer">
                <div class="row">
                    <div class="col-md-8 col-md-offset-3">
                        {{ $notices->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong id="deleteItemTitle"></strong>?</p>
                    <p class="text-danger mb-0">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @section('page-script')
        <script>
            $(function() {
                var $deleteModal = $('#deleteModal');
                var $deleteForm = $('#deleteForm');
                var $deleteTitle = $('#deleteItemTitle');

                $('.btn-delete').on('click', function() {
                    var title = $(this).data('title');
                    var url = $(this).data('url');

                    $deleteTitle.text(title);
                    $deleteForm.attr('action', url);
                    $deleteModal.modal('show');
                });
            });
        </script>
    @endsection

</x-app-layout>
