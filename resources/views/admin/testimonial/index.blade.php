<x-app-layout>
    @section('page-title', 'Testimonial')
    @section('page-slug', 'manage Testimonial')

    <!-- data -->
    <div>
        <div class="tile">
            <!-- <h3 class="tile-title">Condensed Table</h3> -->
            <div class=" mb-3">
                @can('testimonial_create')
                    <a href="{{ route('admin.testimonial.create') }}" class="btn btn-primary">{{ __('Create') }}</a>
                @endcan
            </div>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>avatar</th>
                        <th>Name</th>
                        <th>Rating</th>
                        @canany(['testimonial_access', 'testimonial_edit', 'testimonial_delete'])
                            <th>Action</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody>
                    @foreach ($testimonials as $testimonial)
                        <tr>
                            <td>{{ $testimonial->id }}</td>
                            <td> <img src="{{ asset($testimonial->avatar) }}" class="img-thumbnail rounded-circle"
                                    height="75" width="75" alt="{{ $testimonial->name }}">
                            <td>{{ $testimonial->name }}</td>
                            <td>{{ $testimonial->rating }}</td>

                            @canany(['testimonial_access', 'testimonial_edit', 'testimonial_delete'])
                                <td>
                                    @can('testimonial_access')
                                        <a href="{{ route('admin.testimonial.show', $testimonial) }}"
                                            class="btn btn-sm btn-success"><i class="fa fa-eye" aria-hidden="true"></i></a>
                                    @endcan
                                    @can('testimonial_edit')
                                        <a href="{{ route('admin.testimonial.edit', $testimonial) }}"
                                            class="btn btn-sm btn-info"><i class="fa fa-pencil-square-o"
                                                aria-hidden="true"></i></a>
                                    @endcan
                                    @can('testimonial_delete')
                                        <form action="{{ route('admin.testimonial.destroy', $testimonial) }}" method="POST"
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
        </div>
    </div>

</x-app-layout>
