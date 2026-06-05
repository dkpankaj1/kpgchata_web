<x-app-layout>
    @section('page-title','Contect Us')
    @section('page-slug','Query')

    <!-- data -->
    <div>
        <div class="tile">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>phone</th>
                        <th>Subject</th>
                        <th>Time</th>
                        
                        <th>Action</th>
                      
                    </tr>
                </thead>
                <tbody>
                    @foreach($querys as $query)
                    <tr>
                        <td>{{$query->id}}</td>
                        <td>{{$query->name}}</td>
                        <td>{{$query->phone}}</td>
                        <td>{{$query->subject}}</td>
                        <td>{{$query->created_at->diffForHumans()}}</td>

                        <td>                          
                            <a href="{{route('admin.query.show',$query)}}" class="btn btn-sm btn-success"><i class="fa fa-eye" aria-hidden="true"></i></a>                        
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <!-- button -->
            <div class="tile-footer">
                <div class="row">
                    <div class="col-md-8 col-md-offset-3">
                        {{ $querys->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>