<x-app-layout>
    @section('page-title','Error')
    @section('page-slug','Opps!!')

    <div class="page-error tile">
        <h1><i class="fa fa-exclamation-circle"></i> Something Went Wrong!!</h1>
        <p>{{$error}}</p>
        <p><a class="btn btn-primary" href="javascript:window.history.back();">Go Back</a></p>
    </div>
</x-app-layout>