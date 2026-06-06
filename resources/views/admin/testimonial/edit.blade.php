<x-app-layout>
    @section('page-title', 'Testimonial')
    @section('page-slug', 'Edit Testimonial')

    <div class="tile">
        <div class="tile-body">

            <form class="form-horizontal" method="POST" action="{{ route('admin.testimonial.update', $testimonial) }}"
                enctype="multipart/form-data">
                @csrf
                @method('put')
                <!-- name -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Name</label>
                    <div class="col-md-8">
                        <input class="form-control @error('name') is-invalid @enderror " type="text" name="name"
                            placeholder="Name" value="{{ old('name', $testimonial->name) }}">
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
                        <textarea name="msg" class="form-control" cols="30" rows="10">{{ old('msg', $testimonial->msg) }}</textarea>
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
                            <option value="1" {{ old('rating', $testimonial->rating) == 1 ? 'selected' : '' }}>One
                            </option>
                            <option value="2" {{ old('rating', $testimonial->rating) == 2 ? 'selected' : '' }}>Two
                            </option>
                            <option value="3" {{ old('rating', $testimonial->rating) == 3 ? 'selected' : '' }}>Three
                            </option>
                            <option value="4" {{ old('rating', $testimonial->rating) == 4 ? 'selected' : '' }}>Four
                            </option>
                            <option value="5" {{ old('rating', $testimonial->rating) == 5 ? 'selected' : '' }}>Five
                            </option>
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
                        <input class="form-control @error('avatar') is-invalid @enderror" type="file" name="avatar"
                            accept="image/png, image/gif, image/jpeg">
                        <div class="mt-2">
                            @if ($testimonial->avatar)
                                <a href="{{ asset($testimonial->avatar) }}" target="_blank"> <i class="fa fa-eye"
                                        aria-hidden="true"></i> View Avatar</a>
                            @endif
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
                            <button type="submit" class="btn btn-primary" type="button"><i
                                    class="fa fa-fw fa-lg fa-check-circle"></i>Update</button>
                            &nbsp;&nbsp;&nbsp;<a class="btn btn-secondary"
                                href="{{ route('admin.testimonial.index') }}"><i
                                    class="fa fa-fw fa-lg fa-times-circle"></i>Cancel</a>
                        </div>
                    </div>
                </div>

            </form>

        </div>

    </div>


</x-app-layout>
