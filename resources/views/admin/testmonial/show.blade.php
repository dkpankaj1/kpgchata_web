<x-app-layout>
    @section('page-title','Testmonial')
    @section('page-slug','Show Testmonial')

    <!-- data -->
    <div>
        <div class="tile">
            <h3 class="tile-title">Show Testmonia</h3>

            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>avatar</th>
                        <th>Name</th>
                        <th>MSG</th>
                        <th>Rating</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{$testmonial->id}}</td>
                        <td> <img src="{{$testmonial->getFirstMediaUrl('avatar','avatar')}}" class="img-thumbnail rounded-circle" height="75" width="75" alt="{{$testmonial->getFirstMedia('avatar')['name']}}">
                        <td>{{$testmonial->name}}</td>
                        <td>{!! $testmonial->msg !!}</td>
                        <td>{{$testmonial->rating}}</td>
                    </tr>
                </tbody>
            </table>

            <!-- button -->
            <div class="tile-footer">
                <div class="row">
                    <div class="col-md-8 col-md-offset-3">
                        <a class="btn btn-secondary" href="{{route('admin.testmonial.index')}}"><i class="fa fa-fw fa-lg fa-times-circle"></i>Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>