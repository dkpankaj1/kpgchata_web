<x-app-layout>
    @section('page-title', 'Event Manager')
    @section('page-slug', 'Manage Events Board')

    <!-- data -->
    <div>
        <div class="tile">
            <!-- <h3 class="tile-title">Condensed Table</h3> -->
            <div class=" mb-3">
                @can('event_create')
                    <a href="{{ route('admin.event.create') }}" class="btn btn-primary">
                        <i class="fas fa fa-plus"></i> Create
                    </a>
                @endcan
            </div>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Place</th>
                        <th>Date</th>
                        <th>Create</th>
                        <th>Publish</th>
                        @canany(['event_access', 'event_edit', 'event_delete'])
                            <th>Action</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody>
                    @foreach ($events as $event)
                        <tr>
                            <td>{{ $event->id }}</td>
                            <td>{{ Illuminate\Support\Str::limit($event->title, 40) }}</td>
                            <td>{{ Illuminate\Support\Str::limit($event->event_place, 20) }}</td>
                            <td>{{ $event->event_date }}</td>
                            <td>{{ $event->created_at->diffForHumans() }}</td>
                            <td>
                                @if ($event->is_publish)
                                    <span class="badge badge-success">Published</span>
                                @else
                                    <span class="badge badge-secondary">Draft</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.event.show', $event) }}" class="btn btn-sm btn-success">View</a>
                                <a href="{{ route('admin.event.edit', $event) }}" class="btn btn-sm btn-info">Edit</a>
                                <button type="button" class="btn btn-sm btn-danger" data-toggle="modal"
                                    data-target="#deleteModal" data-id="{{ $event->id }}"
                                    data-action="{{ route('admin.event.destroy', $event) }}">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <!-- button -->
            <div class="tile-footer">
                <div class="row">
                    <div class="col-md-8 col-md-offset-3">
                        {{ $events->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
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
                    Are you sure you want to delete this event? This action cannot be undone.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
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
            $('#deleteModal').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var action = button.data('action');
                var modal = $(this);
                modal.find('#deleteForm').attr('action', action);
            });
        </script>
    @endsection

</x-app-layout>
