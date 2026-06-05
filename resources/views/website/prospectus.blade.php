<x-website-layout>
    <div class="ttm-page-title-row">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title-box text-left">
                        <div class="page-title-heading">
                            <h1 class="title">Prospectus</h1>
                        </div><!-- /.page-title-captions -->
                        <div class="breadcrumb-wrapper">
                            <span>
                                <a title="Homepage" href="{{route('index')}}"><i class="ti ti-home"></i>&nbsp;&nbsp;Home</a>
                            </span>
                            <span class="ttm-bread-sep">&nbsp; : : &nbsp;</span>
                            <span>{{__('Prospectus')}}</span>
                        </div>
                    </div>
                </div><!-- /.col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </div>

    <!--site-main start-->
    <div class="site-main">
        <section class="element-row element-style clearfix">

            <div class="container mt-3">
                <table class="table" border>
                    <thead class="bg-dark text-center text-light">
                        <tr>
                            <th>Title</th>
                            <th>Description</th>
                            <th>Downloads</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($prospectuses as $prospectus)
                        <tr>

                            <td>{{$prospectus->title}}</td>
                            <td>{!! $prospectus->description !!}</td>
                            <td>
                                @if(!is_null($prospectus->getFirstMedia('pdf')))
                                <a href="{{$prospectus->getFirstMediaUrl('pdf')}}" class="btn btn-sm btn-info" target="_blank">Download</a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>
        </section>

    </div>
    <!--site-main end-->

    <br><br><br>
</x-website-layout>