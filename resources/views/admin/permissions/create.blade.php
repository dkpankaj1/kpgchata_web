<x-app-layout>
   @section('page-title','Permission')
   @section('page-slug','Create Permission')

   <div class="tile">
      <div class="tile-body">

         <form class="form-horizontal" method="POST" action="{{route('admin.permission.store')}}">
            @csrf

            <!-- Name -->
            <div class="form-group row">
               <label class="control-label col-md-3">Name</label>
               <div class="col-md-8">
                  <input class="form-control @error('name') is-invalid @enderror " type="text" name="name" placeholder="Enter permission name">
                  @error('name')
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
                     <button type="submit" class="btn btn-primary" type="button"><i class="fa fa-fw fa-lg fa-check-circle"></i>Create</button>
                     &nbsp;&nbsp;&nbsp;<a class="btn btn-secondary" href="{{route('admin.permission.index')}}"><i class="fa fa-fw fa-lg fa-times-circle"></i>Cancel</a>
                  </div>
               </div>
            </div>

         </form>

      </div>

   </div>

   @section('page-script')
   <script type="text/javascript" src="{{asset('js/plugins/select2.min.js')}}"></script>
   <script>
      $('#PermissionSelect').select2();
   </script>
   @endsection

</x-app-layout>