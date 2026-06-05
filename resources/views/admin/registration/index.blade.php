<x-app-layout>
    @section('page-title','Admission')
    @section('page-slug','Registration')

    <!-- data -->
    <div>
        <div class="tile">
            <!-- <h3 class="tile-title">Condensed Table</h3> -->

            <table class="table table-sm">
                <thead>
                    <tr>

                        <th>Class</th>
                        <th>Full Name</th>
                        <th>Father Name</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Registration At</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($datas as $data)
                    <tr>
                        <td>{{$data->classname}}</td>
                        <td>{{$data->firstname.' '.$data->lastname}}</td>
                        <td>{{$data->fathername}}</td>
                        <td>{{$data->phone}}</td>
                        <td>{{$data->address}}</td>
                        <td>{{$data->created_at->diffForHumans()}}</td>
                        <td>
                            @if(isset( $data->payment->status))
                            {!! $data->payment->status == "captured" ? '<span class="badge badge-success">Paid</span>' : '<span class="badge badge-danger">Faill</span>' !!}
                            @endif
                        </td>
                        <td>
                            @if(is_null($data->isVerify))
                            <form action="{{ route('admin.registration.update',$data->id) }}" method="post" class="d-inline">
                                @csrf
                                @method('put')
                                <input type="checkbox" />
                                <input type="submit" value="update" class="btn btn-sm btn-info" onClick="this.form.submit(); this.disabled=true; this.value='update'; ">
                            </form>
                            @else
                            <span class="badge badge-success">verified</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

</x-app-layout>