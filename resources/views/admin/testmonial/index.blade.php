<x-app-layout>
@section('page-title','Testmonial')
    @section('page-slug','manage Testmonial')

    <!-- data -->
    <div>
        <div class="tile">
            <!-- <h3 class="tile-title">Condensed Table</h3> -->
            <div class=" mb-3">
                @can('testmonial_create')
                <a href="{{route('admin.testmonial.create')}}" class="btn btn-primary">{{__('Create')}}</a>
                @endcan
            </div>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>avatar</th>
                        <th>Name</th>
                        <th>Rating</th>
                        @canany(['testmonial_access','testmonial_edit','testmonial_delete'])
                        <th>Action</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody>
                    @foreach($testmonials as $testmonial)
                    <tr>
                        <td>{{$testmonial->id}}</td>
                        <td> <img src="{{$testmonial->getFirstMediaUrl('avatar','avatar')}}" class="img-thumbnail rounded-circle" height="75" width="75" alt="{{$testmonial->getFirstMedia('avatar')['name']}}">
                        <td>{{$testmonial->name}}</td>
                        <td>{{$testmonial->rating}}</td>

                        @canany(['testmonial_access','testmonial_edit','testmonial_delete'])
                        <td>
                            @can('testmonial_access')
                            <a href="{{route('admin.testmonial.show',$testmonial)}}" class="btn btn-sm btn-success"><i class="fa fa-eye" aria-hidden="true"></i></a>
                            @endcan
                            @can('testmonial_edit')
                            <a href="{{route('admin.testmonial.edit',$testmonial)}}" class="btn btn-sm btn-info"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                            @endcan
                            @can('testmonial_delete')
                            <form action="{{route('admin.testmonial.destroy',$testmonial)}}" method="POST" onsubmit="return confirm('Are You Sure');" style="display: inline-block;">
                                <input type="hidden" name="_method" value="DELETE">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fa fa-trash-o" aria-hidden="true"></i>
                                </button>
                            </form>
                            @endcan
                        </td>
                        @endcanany


                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</x-app-layout>