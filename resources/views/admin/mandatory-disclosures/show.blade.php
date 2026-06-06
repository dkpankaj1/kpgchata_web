<x-app-layout>
    @section('page-title', 'Mandatory Disclosures')
    @section('page-slug', 'View Disclosure')

    <div>
        <div class="tile">
            <table class="table table-sm table-bordered">
                <tbody>
                    <tr>
                        <th width="150">#</th>
                        <td>{{ $disclosure->id }}</td>
                    </tr>
                    <tr>
                        <th>Name</th>
                        <td>{{ $disclosure->name }}</td>
                    </tr>
                    <tr>
                        <th>Title</th>
                        <td>{{ $disclosure->title }}</td>
                    </tr>
                    <tr>
                        <th>Description</th>
                        <td>{!! $disclosure->description !!}</td>
                    </tr>
                    <tr>
                        <th>Document</th>
                        <td>
                            @if ($disclosure->document)
                                <a href="{{ asset('uploads/' . $disclosure->document) }}" target="_blank">
                                    <i class="fa fa-file-pdf-o"></i> {{ basename($disclosure->document) }}
                                </a>
                            @else
                                <span class="text-muted">No document attached</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if ($disclosure->is_publish)
                                <span class="badge badge-success">Published</span>
                            @else
                                <span class="badge badge-secondary">Draft</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Created At</th>
                        <td>{{ $disclosure->created_at->format('d M, Y h:i A') }}</td>
                    </tr>
                    <tr>
                        <th>Updated At</th>
                        <td>{{ $disclosure->updated_at->format('d M, Y h:i A') }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="tile-footer">
                <div class="row">
                    <div class="col-md-8 col-md-offset-3">
                        <a class="btn btn-secondary" href="{{ route('admin.mandatory-disclosures.index') }}">
                            <i class="fa fa-fw fa-lg fa-times-circle"></i> Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
