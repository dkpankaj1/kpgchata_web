<x-app-layout>
    @section('page-title', 'Testimonial')
    @section('page-slug', 'Show Testimonial')

    <!-- data -->
    <div>
        <div class="tile">
            <h3 class="tile-title">Show Testimonial</h3>

            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>avatar</th>
                        <th>Name</th>
                        <th>MSG</th>
                        <th>Rating</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $testimonial->id }}</td>
                        <td> <img src="{{ asset($testimonial->avatar) }}" class="img-thumbnail rounded-circle"
                                height="75" width="75" alt="{{ $testimonial->name }}">
                        <td>{{ $testimonial->name }}</td>
                        <td>{!! $testimonial->msg !!}</td>
                        <td>{{ $testimonial->rating }}</td>
                    </tr>
                </tbody>
            </table>

            <!-- button -->
            <div class="tile-footer">
                <div class="row">
                    <div class="col-md-8 col-md-offset-3">
                        <a class="btn btn-secondary" href="{{ route('admin.testimonial.index') }}"><i
                                class="fa fa-fw fa-lg fa-times-circle"></i>Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
