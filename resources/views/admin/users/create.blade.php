<x-app-layout>
    @section('page-title','Users')
    @section('page-slug','Create Users')

    <div class="tile">
        <div class="tile-body">

            <form class="form-horizontal" method="POST" action="{{route('admin.user.store')}}">
                @csrf

                <!-- Name -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Name</label>
                    <div class="col-md-8">
                        <input class="form-control @error('name') is-invalid @enderror " type="text" name="name" placeholder="Enter name" value="{{old('name')}}">
                        @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- Email -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Email</label>
                    <div class="col-md-8">
                        <input class="form-control @error('email') is-invalid @enderror " type="email" name="email" placeholder="Enter email address" value="{{old('email')}}">
                        @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- Password -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Password</label>
                    <div class="col-md-8">
                        <input class="form-control @error('password') is-invalid @enderror " type="password" name="password" placeholder="Enter password">
                        @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>

                </div>

                <!-- Role -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Role</label>
                    <div class="col-md-8">
                        <div class="form-group">
                            <select name="role" class="form-control @error('role') is-invalid @enderror">
                                <option value="">-- Select --</option>
                                @foreach($roles as $role)
                                <option value="{{$role->id}}" {{old('role') == $role->id ?"selected" :"" }}>{{$role->name}}</option>
                                @endforeach
                            </select>


                            @error('role')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror

                        </div>
                    </div>
                </div>

                <!-- button -->
                <div class="tile-footer">
                    <div class="row">
                        <div class="col-md-8 col-md-offset-3">
                            <button type="submit" class="btn btn-primary" type="button"><i class="fa fa-fw fa-lg fa-check-circle"></i>Create</button>
                            &nbsp;&nbsp;&nbsp;<a class="btn btn-secondary" href="{{route('admin.user.index')}}"><i class="fa fa-fw fa-lg fa-times-circle"></i>Cancel</a>
                        </div>
                    </div>
                </div>

            </form>

        </div>

    </div>

</x-app-layout>