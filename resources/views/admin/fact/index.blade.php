<x-app-layout>
    @section('page-title', 'Facts')
    @section('page-slug', 'Manage Fact Data')

    <!-- data -->
    <div>
        <div class="tile">
            <!-- <h3 class="tile-title">Condensed Table</h3> -->
            <div class=" mb-3">
                @can('fact_create')
                    <a href="{{ route('admin.facts.create') }}" class="btn btn-primary">{{ __('Create') }}</a>
                @endcan
            </div>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Icon</th>
                        <th>Count</th>
                        @canany(['fact_access', 'fact_edit', 'fact_delete'])
                            <th>Action</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody>
                    @foreach ($facts as $fact)
                        <tr>
                            <td>{{ $fact->id }}</td>
                            <td>{{ $fact->title }}</td>
                            <td>{!! $fact->icon !!}</td>
                            <td>{{ $fact->count }}</td>


                            <td>

                                <a href="{{ route('admin.facts.show', $fact) }}" class="btn btn-sm btn-success">View</a>


                                <a href="{{ route('admin.facts.edit', $fact) }}" class="btn btn-sm btn-info">Edit</a>

                                <form action="{{ route('admin.facts.destroy', $fact) }}" method="POST"
                                    onsubmit="return confirm('Are You Sure');" style="display: inline-block;">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </form>

                            </td>


                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</x-app-layout>
