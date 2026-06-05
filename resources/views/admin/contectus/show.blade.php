<x-app-layout>
@section('page-title','Contect Us')
    @section('page-slug','Query')

    <!-- data -->
    <div>
        <div class="tile">
            <table class="table table-sm">
               <tbody>
                    <tr>
                        <td><strong>Name</strong></td>
                        <td>{{$query->name}}</td>
                    </tr>
                    <tr>
                        <td><strong>Email</strong></td>
                        <td>{{$query->email}}</td>
                    </tr>
                    <tr>
                        <td><strong>Subject</strong></td>
                        <td>{{$query->subject}}</td>
                    </tr>
                    <tr>
                        <td><strong>Message</strong></td>
                        <td>{{$query->msg}}</td>
                    </tr>
                    <tr>
                        <td><strong>Ip</strong></td>
                        <td>{{$query->ip}}</td>
                    </tr>
                    <tr>
                        <td><strong>Time</strong></td>
                        <td>{{$query->created_at->diffForHumans()}}</td>
                    </tr>
               </tbody>
            </table>
            <!-- button -->
            <!-- button -->
            <div class="tile-footer">
                <div class="row">
                    <div class="col-md-8 col-md-offset-3">
                        &nbsp;&nbsp;&nbsp;<a class="btn btn-secondary" href="{{route('admin.query')}}"><i class="fa fa-fw fa-lg fa-times-circle"></i>Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>