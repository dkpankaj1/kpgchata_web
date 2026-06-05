<x-website-layout>

    <div class="site-main">
        <section class="element-row element-style clearfix">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title clearfix">
                            <h2 class="title">Notice Board</h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container mt-3">
                <table class="table" border>
                    <thead class="bg-dark text-center text-light">
                        <tr>
                            <th>Date</th>
                            <th>Title</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @if($notices)
                        @foreach($notices as $notice)
                        <tr>
                            <td>{{$notice->created_at->diffForHumans()}}</td>
                            <td>{{$notice->title}}</td>
                            <td>
                                <a class="btn btn-sm btn-primary" href="{{route('notice-board.show',$notice)}}">Read</a>
                                @if(!is_null($notice->getFirstMedia('notice')))
                                <a href="{{$notice->getFirstMediaUrl('notice')}}" class="btn btn-sm btn-info" target="_blank">Download</a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan=3>
                                No Notice Found..
                            </td>
                        </tr>
                        @endif
                    </tbody>

                </table>

            </div>
        </section>

    </div>

    <br><br><br>
</x-website-layout>