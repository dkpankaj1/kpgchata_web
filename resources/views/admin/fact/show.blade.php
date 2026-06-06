<x-app-layout>
    @section('page-title', 'Facts')
    @section('page-slug', 'Show Fact Data')

    <!-- data -->
    <div>
        <div class="tile">

            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Icon</th>
                        <th>Count</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $fact->id }}</td>
                        <td>{{ $fact->title }}</td>
                        <td>{!! $fact->icon !!}</td>
                        <td>{{ $fact->count }}</td>
                    </tr>
                </tbody>
            </table>
            <!-- button -->
            <div class="tile-footer">
                <div class="row">
                    <div class="col-md-8 col-md-offset-3">
                        &nbsp;&nbsp;&nbsp;<a class="btn btn-secondary" href="{{ route('admin.facts.index') }}"><i
                                class="fa fa-fw fa-lg fa-times-circle"></i>Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
