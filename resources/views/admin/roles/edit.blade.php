<x-app-layout>
   @section('page-title','Roles')
   @section('page-slug','Create Roles')

   <div class="tile">
      <div class="tile-body">

         <form class="form-horizontal" method="POST" action="{{route('admin.roles.update',$role)}}">
            @csrf
            @method('put')

            <!-- Name -->
            <div class="form-group row">
               <label class="control-label col-md-3">Name</label>
               <div class="col-md-8">
                  <input class="form-control @error('name') is-invalid @enderror " type="text" name="name" placeholder="Enter role name" value="{{old('name', $role->name)}}">
                  @error('name')
                  <span class="invalid-feedback" role="alert">
                     <strong>{{ $message }}</strong>
                  </span>
                  @enderror
               </div>
            </div>

            <!-- Permission -->
            <div class="form-group row">
               <label class="control-label col-md-3">Permission</label>
               <div class="col-md-8">
                  <div class="form-group">
                     @foreach($permissions as $permission)
                     <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="{{$permission->id}}" {{in_array($permission->id,$hasPermission) ? "checked" :"" }} name="permissions[]">
                        <label class="form-check-label" for="inlineCheckbox1">{{$permission->name}}</label>
                     </div>
                     @endforeach
                  </div>
                  @error('permissions')
                  <span class="invalid-feedback" role="alert">
                     <strong>{{ $message }}</strong>
                  </span>
                  @enderror
               </div>
            </div>

            <!-- button -->
            <div class="tile-footer">
               <div class="row">
                  <div class="col-md-8 col-md-offset-3">
                     <button type="submit" class="btn btn-primary" type="button"><i class="fa fa-fw fa-lg fa-check-circle"></i>Update</button>
                     &nbsp;&nbsp;&nbsp;<a class="btn btn-secondary" href="{{route('admin.roles.index')}}"><i class="fa fa-fw fa-lg fa-times-circle"></i>Cancel</a>
                  </div>
               </div>
            </div>

         </form>

      </div>

   </div>



</x-app-layout>