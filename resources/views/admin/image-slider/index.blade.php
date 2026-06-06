<x-app-layout>
    @section('page-title', 'Image Slider')
    @section('page-slug', 'Manage Image Slider')
    @section('page-style')
        <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    @endsection

    <!-- data -->
    <div>
        <div class="tile">
            <!-- <h3 class="tile-title">Condensed Table</h3> -->
            <div class=" mb-3">
                @can('image_slider_create')
                    <a href="{{ route('admin.image-slider.create') }}" class="btn btn-primary">
                        <i class="fas fa fa-plus"> New Upload</i>
                    </a>
                @endcan
            </div>

            <table class="table table-sm">
                <thead>
                    <tr>
                        <th></th>
                        <th>#</th>
                        <th>images</th>
                        <th>Create At</th>
                        <th>Publish</th>
                        @canany(['image_slider_access', 'image_slider_edit', 'image_slider_delete'])
                            <th>Action</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody id="sortable">
                    @foreach ($imageSliders as $imageSlider)
                        <tr id="{{ $imageSlider->id }}">
                            <td>
                                <i class="fa fa-arrows" style="cursor: pointer;" aria-hidden="true"></i>
                            </td>
                            <td>{{ $imageSlider->id }}</td>
                            <td>
                                <img src="{{ asset($imageSlider->image) }}" class="img-thumbnail" alt=""
                                    style="height: 150px;">
                            </td>
                            <td>{{ $imageSlider->created_at->diffForHumans() }}</td>
                            <td>
                                @if ($imageSlider->is_publish)
                                    <span class="badge badge-success">Published</span>
                                @else
                                    <span class="badge badge-secondary">Draft</span>
                                @endif
                            </td>

                            @canany(['image_slider_access', 'image_slider_edit', 'image_slider_delete'])
                                <td>
                                    @can('image_slider_access')
                                        <a href="{{ route('admin.image-slider.show', $imageSlider) }}"
                                            class="btn btn-sm btn-success"><i class="fa fa-eye" aria-hidden="true"></i></a>
                                    @endcan
                                    @can('image_slider_edit')
                                        <a href="{{ route('admin.image-slider.edit', $imageSlider) }}"
                                            class="btn btn-sm btn-info"><i class="fa fa-pencil-square-o"
                                                aria-hidden="true"></i></a>
                                    @endcan
                                    @can('image_slider_delete')
                                        <form action="{{ route('admin.image-slider.destroy', $imageSlider) }}" method="POST"
                                            onsubmit="return confirm('Are You Sure');" style="display: inline-block;">
                                            <input type="hidden" name="_method" value="DELETE">
                                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fa fa-trash-o" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            @endcanany

                        </tr>
                    @endforeach
                </tbody>
            </table>
            <!-- button -->
            <div class="tile-footer">
                <div class="row">
                    <div class="col-md-8 col-md-offset-3">
                        {{ $imageSliders->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('page-script')
        <!-- Latest Sortable -->
        <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
        <script>
            $(function() {
                $("#sortable").sortable({
                    axis: 'y',
                    update: function(event, ui) {
                        var data = $("#sortable").sortable('toArray')
                        console.log(data);
                        $.ajax({
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            data: {
                                "order": data
                            },
                            type: 'POST',
                            url: '{{ route('admin.image-slider.update-order') }}',
                            success: function(e) {
                                $.notify({
                                    title: "Success : ",
                                    message: "Update Successfull!!",
                                    icon: 'fa fa-check'
                                }, {
                                    type: "success",
                                    placement: {
                                        from: "top",
                                        align: "right"
                                    },
                                });
                            },
                            error: function(e) {
                                $.notify({
                                    title: "Error : ",
                                    message: "Somthing went wrong!!",
                                    icon: 'fa fa-times'
                                }, {
                                    type: "danger",
                                    placement: {
                                        from: "top",
                                        align: "right"
                                    },
                                });
                            }
                        });
                    }
                });
            });
        </script>
    @endsection

</x-app-layout>
