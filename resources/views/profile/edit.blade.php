<x-app-layout>
    @section('page-title','Profile')
    @section('page-slug','Manage Profile')

    <div class="row">
        <div class="col-12">
            @include('profile.partials.update-profile-information-form')
        </div>
        <div class="col-12">
            @include('profile.partials.update-password-form')
        </div>
        <div class="col-12">
            @include('profile.partials.delete-user-form')
        </div>
    </div>

    @section('page-script')

    <!-- show Password update notification -->
    @if (session('status') === 'password-updated')
    <script>
        $.notify({
            title: "Success : ",
            message: "Password Update Successfull.",
            icon: 'fa fa-check'
        }, {
            type: "success",
            placement: {
                from: "top",
                align: "right"
            },
        });
    </script>
    @endif

    <!-- show Profile update notification -->
    @if (session('status') === 'profile-updated')
    <script>
        $.notify({
            title: "Success : ",
            message: "Profile Update Successfull.",
            icon: 'fa fa-check'
        }, {
            type: "success",
            placement: {
                from: "top",
                align: "right"
            },
        });
    </script>
    @endif

    <!-- show Delete account notification -->
    @if($errors->userDeletion->get('password'))
    @foreach ($errors->userDeletion->get('password') as $errormsg)
    <script>
        $.notify({
            title: "Error : ",
            message: "{{ $errormsg }}",
            icon: 'fa fa-times'
        }, {
            type: "danger",
            placement: {
                from: "top",
                align: "right"
            },
        });
    </script>
    @endforeach
    @endif

    @endsection


</x-app-layout>