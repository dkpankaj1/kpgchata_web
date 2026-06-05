<x-website-layout>
    <div class="ttm-page-title-row">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title-box text-left">
                        <div class="page-title-heading">
                            <h1 class="title">Notice Board</h1>
                        </div><!-- /.page-title-captions -->
                        <div class="breadcrumb-wrapper">
                            <span>
                                <a title="Homepage" href="{{route('index')}}"><i class="ti ti-home"></i>&nbsp;&nbsp;Home</a>
                            </span>
                            <span class="ttm-bread-sep">&nbsp; : : &nbsp;</span>
                            <span>
                                <a title="Events Page" href="{{route('notice-board')}}">Notice Board</a>
                            </span>
                            <span class="ttm-bread-sep">&nbsp; : : &nbsp;</span>
                            <span>{{$notice->title}}</span>
                        </div>
                    </div>
                </div><!-- /.col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </div>

    <div class="site-main">
        <section class="ttm-row blog-section clearfix">
            <div class="container">
                <section class="ttm-row project-single-section clearfix">
                    <div class="container">
                        <!-- row -->
                        <div class="row">
                            <div class="col-12 text-justify">
                                <table border class="table">
                                    <tr>
                                        <td>
                                            <h3 class="title">{{$notice->title}}</h3>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <!-- event body -->
                                            {!!$notice->body !!}
                                            <!-- /event body -->
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            @if(!is_null($notice->getFirstMedia('notice')))
                                            <a href="{{$notice->getFirstMediaUrl('notice')}}" class="btn btn-primary" target="_blank">Download</a>
                                            @endif
                                        </td>
                                    </tr>
                                </table>

                            </div>
                        </div>
                        <!-- row end-->

                    </div>
                </section>

            </div>
        </section>
    </div>

    <br><br><br>
</x-website-layout>