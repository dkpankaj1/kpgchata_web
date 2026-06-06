<x-app-layout>
    @section('page-title', 'Event Manager')
    @section('page-slug', 'Show Event')

    <div class="row">
        <div class="col-md-8">
            <div class="tile">
                <div class="tile-body">
                    @if ($event->image)
                        <img src="{{ asset($event->image) }}" class="img-fluid mb-4 w-100" alt="{{ $event->title }}"
                            style="max-height:400px; object-fit:cover;">
                    @endif

                    <h3 class="tile-title">{{ $event->title }}</h3>

                    <div class="mb-3">
                        <span class="mr-3"><i class="fa fa-map-marker text-danger"></i>
                            {{ $event->event_place }}</span>
                        <span class="mr-3"><i class="fa fa-calendar text-info"></i> {{ $event->event_date }}</span>
                        <span>
                            @if ($event->is_publish)
                                <span class="badge badge-success">Published</span>
                            @else
                                <span class="badge badge-secondary">Draft</span>
                            @endif
                        </span>
                    </div>

                    @if ($event->summary)
                        <div class="mb-4">
                            <h5>Summary</h5>
                            <p class="text-muted">{{ $event->summary }}</p>
                        </div>
                    @endif

                    @if ($event->body)
                        <div class="mb-4">
                            <h5>Description</h5>
                            <div class="border p-3 bg-light">
                                {!! $event->body !!}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="tile">
                <h5 class="tile-title">Event Info</h5>
                <div class="tile-body">
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <strong>ID:</strong> #{{ $event->id }}
                        </li>
                        <li class="mb-2">
                            <strong>Slug:</strong> {{ $event->slug }}
                        </li>
                        <li class="mb-2">
                            <strong>Created:</strong> {{ $event->created_at->format('d M Y, h:i A') }}
                            <br><small class="text-muted">({{ $event->created_at->diffForHumans() }})</small>
                        </li>
                        <li class="mb-2">
                            <strong>Updated:</strong> {{ $event->updated_at->format('d M Y, h:i A') }}
                            <br><small class="text-muted">({{ $event->updated_at->diffForHumans() }})</small>
                        </li>
                    </ul>
                </div>
                <div class="tile-footer">
                    @can('event_edit')
                        <a href="{{ route('admin.event.edit', $event) }}" class="btn btn-info">
                            <i class="fa fa-pencil-square-o"></i> Edit
                        </a>
                    @endcan
                    <a class="btn btn-secondary" href="{{ route('admin.event.index') }}">
                        <i class="fa fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
