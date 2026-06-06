<x-app-layout>
    @section('page-title', 'Image Slider')
    @section('page-slug', 'Show Image Slider')
    <!-- data -->
    <div>
        <div class="tile">
            <!-- <h3 class="tile-title">Condensed Table</h3> -->

            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>images</th>
                        <th>Caption</th>
                        <th>Create At</th>
                        <th>Publish</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $imageSlider->id }}</td>
                        <td>
                            <img src="{{ asset($imageSlider->image) }}" class="img-thumbnail" alt="">
                        </td>
                        <td>{!! $imageSlider->caption !!}</td>
                        <td>{{ $imageSlider->created_at->diffForHumans() }}</td>
                        <td>
                            @if ($imageSlider->is_publish)
                                <span class="badge badge-success">Published</span>
                            @else
                                <span class="badge badge-secondary">Draft</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
            <!-- button -->
            <div class="tile-footer">
                <div class="row">
                    <div class="col-md-8 col-md-offset-3">
                        &nbsp;&nbsp;&nbsp;<a class="btn btn-secondary" href="{{ route('admin.image-slider.index') }}"><i
                                class="fa fa-fw fa-lg fa-times-circle"></i>Cancel</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

</x-app-layout>
