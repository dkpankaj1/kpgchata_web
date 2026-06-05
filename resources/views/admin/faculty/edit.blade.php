<x-app-layout>
    @section('page-title','Faculty')
    @section('page-slug','Edit Faculty')

    <div class="tile">
        <div class="tile-body">

            <form class="form-horizontal" method="POST" action="{{route('admin.faculty.update',$faculty)}}" enctype="multipart/form-data">
                @csrf
                @method('put')

                <!-- Desk name -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Name</label>
                    <div class="col-md-8">
                        <input class="form-control @error('name') is-invalid @enderror" type="text" name="name" placeholder="Enter Full Name" value="{{old('name',$faculty->name)}}">
                        @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>


                <!-- designation -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Designation</label>
                    <div class="col-md-8">
                        <input class="form-control @error('designation') is-invalid @enderror" type="text" name="designation" placeholder="Designation" value="{{old('designation',$faculty->designation)}}">
                        @error('designation')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- phone -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Phone</label>
                    <div class="col-md-8">
                        <input class="form-control @error('phone') is-invalid @enderror" type="text" name="phone" placeholder="Phone Number" value="{{old('phone',$faculty->phone)}}">
                        @error('phone')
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
                        <input class="form-control @error('email') is-invalid @enderror" type="text" name="email" placeholder="Email" value="{{old('email',$faculty->email)}}">
                        @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- Experience -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Experience</label>
                    <div class="col-md-8">
                        <input class="form-control @error('experience') is-invalid @enderror" type="number" name="experience" placeholder="Experience In Year" value="{{old('experience',$faculty->experience)}}">
                        @error('experience')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- Since -->
                <div class="form-group row">
                    <label class="control-label col-md-3">since</label>
                    <div class="col-md-8">
                        <input class="form-control @error('since') is-invalid @enderror" type="number" name="since" placeholder="Since" value="{{old('since',$faculty->since)}}">
                        @error('since')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>


                <!-- bio -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Bio</label>
                    <div class="col-md-8">
                        <textarea name="bio" class="form-control" cols="30" rows="10">{{old('bio',$faculty->bio)}}</textarea>
                        @error('bio')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- profile -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Profile Image</label>
                    <div class="col-md-8">
                        @if(!is_null($faculty->getFirstMedia('profile')))
                        <img id="output" src="{{$faculty->getFirstMediaUrl('profile','profile')}}" alt="profile" width="100" height="100" class="img-fluid" onclick="document.getElementById('profile').click()" />
                        @endif
                        <input class="d-none" id="profile" type="file" onchange="loadFile(event)" name="profile" accept="image/png, image/gif, image/jpeg">
                        @error('profile')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <script>
                    var loadFile = function(event) {
                        var output = document.getElementById('output');
                        output.src = URL.createObjectURL(event.target.files[0]);
                        output.onload = function() {
                            URL.revokeObjectURL(output.src) // free memory
                        }
                    };
                </script>



                <!-- button -->
                <div class="tile-footer">
                    <div class="row">
                        <div class="col-md-8 col-md-offset-3">
                            <button type="submit" class="btn btn-primary" type="button"><i class="fa fa-fw fa-lg fa-check-circle"></i>Update</button>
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