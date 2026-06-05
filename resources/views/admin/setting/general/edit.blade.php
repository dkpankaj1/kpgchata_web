<x-app-layout>
    @section('page-title','Notice Board')
    @section('page-slug','Edit Notice')

    <div class="tile">
        <div class="tile-body">

            <form class="form-horizontal" method="POST" action="{{route('admin.general-setting.update',$setting)}}" enctype="multipart/form-data">
                @csrf
                @method('put')
                <!-- title -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Name</label>
                    <div class="col-md-8">
                        <input class="form-control @error('name') is-invalid @enderror @error('slug') is-invalid @enderror " type="text" name="name" placeholder="Enter Name" value="{{old('name',$setting->name)}}">
                        @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                        @error('slug')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- description -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Description</label>
                    <div class="col-md-8">
                        <textarea name="body" class="form-control" cols="30" rows="10">{{old('body',$setting->body)}}</textarea>
                        @error('body')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- pdf -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Media</label>
                    <div class="col-md-8">
                        <input class="form-control" type="file" name="media">
                        @if(!is_null($setting->getFirstMedia('generalsetting')))
                        <div class="mt-2">
                            <a href="{{route('admin.media.download',$setting->getFirstMedia('generalsetting'))}}" target="_blank">{{$setting->getFirstMedia('generalsetting')['name']}}</a>
                        </div>
                        @endif
                        @error('media')
                        <span class="invalid-feedback d-block" role="alert">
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
                            &nbsp;&nbsp;&nbsp;<a class="btn btn-secondary" href="{{route('admin.general-setting.index')}}"><i class="fa fa-fw fa-lg fa-times-circle"></i>Cancel</a>
                        </div>
                    </div>
                </div>

            </form>

        </div>

    </div>
    @section('page-script')
    <script src="https://cdn.tiny.cloud/1/k67g9rdzjrf5un0814ci2f1c79u45yofucwc0lj3n58eh58s/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
       tinymce.init({
        selector: 'textarea',
        plugins: 'code link lists table',
        toolbar: 'undo redo | bold italic | link table | bullist numlist | code',
        menubar: false,
        min_height: 300
    });
    </script>
    @endsection

</x-app-layout>