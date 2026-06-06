<x-app-layout>
    @section('page-title', 'Mandatory Disclosures')
    @section('page-slug', 'Manage Mandatory Disclosures')

    <div>
        <div class="tile">
            <div class="mb-3">
                <a href="{{ route('admin.mandatory-disclosures.create') }}" class="btn btn-primary">
                    <i class="fas fa fa-plus"></i> Create New
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Title</th>
                            <th>Created At</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($disclosures as $disclosure)
                            <tr>
                                <td>{{ $disclosure->id }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($disclosure->name, 50) }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($disclosure->title, 50) }}</td>
                                <td>{{ $disclosure->created_at->format('d M, Y') }}</td>
                                <td>
                                    @if ($disclosure->is_publish)
                                        <span class="badge badge-success">Published</span>
                                    @else
                                        <span class="badge badge-secondary">Draft</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.mandatory-disclosures.show', $disclosure) }}"
                                        class="btn btn-sm btn-success" title="View">
                                        View
                                    </a>
                                    <a href="{{ route('admin.mandatory-disclosures.edit', $disclosure) }}"
                                        class="btn btn-sm btn-info" title="Edit">
                                        Edit
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger btn-delete" title="Delete"
                                        data-id="{{ $disclosure->id }}" data-title="{{ $disclosure->title }}"
                                        data-url="{{ route('admin.mandatory-disclosures.destroy', $disclosure) }}">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No disclosures found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="tile-footer">
                <div class="row">
                    <div class="col-md-8 col-md-offset-3">
                        {{ $disclosures->links() }}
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
