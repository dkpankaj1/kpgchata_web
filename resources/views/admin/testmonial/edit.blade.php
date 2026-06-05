<x-app-layout>
    @section('page-title','Testmonial')
    @section('page-slug','Edit Testmonial')

    <div class="tile">
        <div class="tile-body">

            <form class="form-horizontal" method="POST" action="{{route('admin.testmonial.update',$testmonial)}}" enctype="multipart/form-data">
                @csrf
                @method('put')
                <!-- name -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Name</label>
                    <div class="col-md-8">
                        <input class="form-control @error('name') is-invalid @enderror " type="text" name="name" placeholder="Name" value="{{old('name',$testmonial->name)}}">
                        @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- msg  -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Messege</label>
                    <div class="col-md-8">
                        <textarea name="msg" class="form-control" cols="30" rows="10">{{old('msg',$testmonial->msg)}}</textarea>
                        @error('msg')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- Rating  -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Rating</label>
                    <div class="col-md-8">
                      <select name="rating" class="form-control @error('rating') is-invalid @enderror">
                        <option value="">-- select --</option>
                        <option value="1" {{old('rating',$testmonial->rating) == 1 ? "selected" : ""}}>One</option>
                        <option value="2" {{old('rating',$testmonial->rating) == 2 ? "selected" : ""}}>Two</option>
                        <option value="3" {{old('rating',$testmonial->rating) == 3 ? "selected" : ""}}>Three</option>
                        <option value="4" {{old('rating',$testmonial->rating) == 4 ? "selected" : ""}}>Four</option>
                        <option value="5" {{old('rating',$testmonial->rating) == 5 ? "selected" : ""}}>Five</option>
                      </select>
                        @error('msg')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- avatar -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Avatar</label>
                    <div class="col-md-8">
                        <input class="form-control @error('avatar') is-invalid @enderror" type="file" name="avatar" accept="image/png, image/gif, image/jpeg">
                        <div class="mt-2">
                            <a href="{{route('admin.media.download',$testmonial->getFirstMedia('avatar'))}}" target="_blank"> <i class="fa fa-eye" aria-hidden="true"></i> {{$testmonial->getFirstMedia('avatar')['name']}}</a>
                        </div>
                        @error('avatar')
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
                            &nbsp;&nbsp;&nbsp;<a class="btn btn-secondary" href="{{route('admin.testmonial.index')}}"><i class="fa fa-fw fa-lg fa-times-circle"></i>Cancel</a>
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
            plugins: 'anchor autolink charmap codesample emoticons link lists searchreplace table visualblocks wordcount',
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
        });
    </script>
    @endsection

</x-app-layout>