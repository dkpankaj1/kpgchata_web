<x-app-layout>
    @section('page-title','Homepage Section')
    @section('page-slug','Homepage Element')

    <!-- data -->
    <div>
        <div class="tile">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>element</th>
                        <th>Enable</th>
                        <th>Update</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($homepages as $homepage)
                    <form action="{{route('admin.homepage.update',$homepage)}}" method="post">
                        @csrf
                        @method('put')
                        <tr>
                            <td>{{$homepage->id}}</td>
                            <td>
                                {{$homepage->label}}
                            </td>
                            <td>
                                <!-- Default checked -->
                                <select class="browser-default custom-select" name="enable">
                                    <option {{$homepage->enable ==1 ?"selected" : ""}} value="1">Enable</option>
                                    <option {{$homepage->enable ==1 ?"" : "selected"}} value="0">Disable</option>
                                </select>
                            </td>
                            <td>
                                <button class="btn btn-primary" >Update</button>
                            </td>
                        </tr>
                    </form>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @section('page-script')
    <script>
        $(document).ready(function() {
            $(".custom-control-input").change(function(e) {
                console.log(e.target.attributes('data-id'));
            });
        });
    </script>
    @endsection
</x-app-layout>