<x-app-layout>
    @section('page-title', 'Facts')
    @section('page-slug', 'Edit Fact Data')

    <div class="tile">

        <div class="tile-body">

            <form class="form-horizontal" method="POST" action="{{ route('admin.facts.update', $fact) }}">
                @csrf
                @method('put')
                <!-- title -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Name</label>
                    <div class="col-md-8">
                        <input class="form-control @error('title') is-invalid @enderror" type="text" name="title"
                            placeholder="title" value="{{ old('title', $fact->title) }}">
                        @error('title')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- icon -->
                <div class="form-group row">
                    <label class="control-label col-md-3">icon</label>
                    <div class="col-md-8">
                        <input class="form-control @error('icon') is-invalid @enderror" type="text" name="icon"
                            placeholder="icon" value="{{ old('icon', $fact->icon) }}">
                        <div class=" my-2">
                            <a href="https://fontawesome.com/v4.7.0/icons/" target="_blank">{{ __('Icon List') }}</a>
                        </div>
                        @error('icon')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- count -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Count</label>
                    <div class="col-md-8">
                        <input class="form-control @error('count') is-invalid @enderror" type="number" name="count"
                            placeholder="Count" value="{{ old('count', $fact->count) }}">
                        @error('count')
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
                            <button type="submit" class="btn btn-primary" type="button"><i
                                    class="fa fa-fw fa-lg fa-check-circle"></i>Update</button>
                            &nbsp;&nbsp;&nbsp;<a class="btn btn-secondary" href="{{ route('admin.facts.index') }}"><i
                                    class="fa fa-fw fa-lg fa-times-circle"></i>Cancel</a>
                        </div>
                    </div>
                </div>

            </form>

        </div>

    </div>

</x-app-layout>
