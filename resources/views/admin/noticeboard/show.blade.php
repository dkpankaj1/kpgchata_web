<x-app-layout>
    @section('page-title', 'Notice Board')
    @section('page-slug', 'View Notice')

    <div>
        <div class="tile">
            <table class="table table-sm table-bordered">
                <tbody>
                    <tr>
                        <th width="150">#</th>
                        <td>{{ $notice->id }}</td>
                    </tr>
                    <tr>
                        <th>Title</th>
                        <td>{{ $notice->title }}</td>
                    </tr>
                    <tr>
                        <th>Slug</th>
                        <td>{{ $notice->slug }}</td>
                    </tr>
                    <tr>
                        <th>Description</th>
                        <td>{!! $notice->body !!}</td>
                    </tr>
                    <tr>
                        <th>Document</th>
                        <td>
                            @if ($notice->document)
                                <a href="{{ asset('uploads/' . $notice->document) }}" target="_blank">
                                    <i class="fa fa-file-pdf-o"></i> {{ basename($notice->document) }}
                                </a>
                            @else
                                <span class="text-muted">No document attached</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if ($notice->is_publish)
                                <span class="badge badge-success">Published</span>
                            @else
                                <span class="badge badge-secondary">Draft</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Created At</th>
                        <td>{{ $notice->created_at->format('d M, Y h:i A') }}</td>
                    </tr>
                    <tr>
                        <th>Updated At</th>
                        <td>{{ $notice->updated_at->format('d M, Y h:i A') }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="tile-footer">
                <div class="row">
                    <div class="col-md-8 col-md-offset-3">
                        <a class="btn btn-secondary" href="{{ route('admin.notice.index') }}">
                            <i class="fa fa-fw fa-lg fa-times-circle"></i> Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
