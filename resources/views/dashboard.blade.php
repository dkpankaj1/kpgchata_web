<x-app-layout>
   @section('page-title','Dashboard')
   @section('page-slug','Welcome To Dashboard.')

   <div class="row">
      @can('user_access')
      <div class="col-md-6 col-lg-3">
         <div class="widget-small primary coloured-icon"><i class="icon fa fa-users fa-3x"></i>
            <div class="info">
               <h4>Users</h4>
               <p><b>{{App\Models\User::count()}}</b></p>
            </div>
         </div>
      </div>
      @endcan

      @can('notice_board_access')
      <div class="col-md-6 col-lg-3">
         <div class="widget-small info coloured-icon"><i class="icon fa fa-info-circle fa-3x"></i>
            <div class="info">
               <h4>Notice Board</h4>
               <p><b>{{App\Models\NoticeBoard::count()}}</b></p>
            </div>
         </div>
      </div>
      @endcan


      @can('user_access')
      <div class="col-md-6 col-lg-3">
         <div class="widget-small warning coloured-icon"><i class="icon fa fa-files-o fa-3x"></i>
            <div class="info">
               <h4>Event</h4>
               <p><b>{{App\Models\Event::count()}}</b></p>
            </div>
         </div>
      </div>
      @endcan


      @can('user_access')
      <div class="col-md-6 col-lg-3">
         <div class="widget-small danger coloured-icon"><i class="icon fa fa-star fa-3x"></i>
            <div class="info">
               <h4>Stars</h4>
               <p><b>500</b></p>
            </div>
         </div>
      </div>
      @endcan

   </div>


</x-app-layout>