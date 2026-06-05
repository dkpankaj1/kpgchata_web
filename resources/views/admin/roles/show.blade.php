<x-app-layout>
   @section('page-title','Roles')
   @section('page-slug','Show Role')

   <!-- data -->
   <div>
      <div class="tile">

         <table class="table table-sm">
            <thead>
               <tr>
                  <th>Role</th>
                  <th>Permission</th>
                  <th>Users</th>
               </tr>
            </thead>
            <tbody>
               <tr>
                  <td>{{$role->name}}</td>
                  <td>
                     @if($role->id == 1)
                     <span class="badge badge-success"> {{__('All')}}</span>
                     @else
                     @foreach($role->getPermissionNames() as $permission)
                     <span class="badge badge-info">{{$permission}}</span>
                     @endforeach
                     @endif

                  </td>
                  <td>{{ App\Models\User::role($role->name)->count()}}</td>
               </tr>
            </tbody>
         </table>
         <div class="tile-footer">
            <div class="row">
               <div class="col-md-8 col-md-offset-3">
                  <a class="btn btn-secondary" href="{{route('admin.roles.index')}}"><i class="fa fa-fw fa-lg fa-times-circle"></i>Back</a>
               </div>
            </div>
         </div>
      </div>
   </div>

</x-app-layout>