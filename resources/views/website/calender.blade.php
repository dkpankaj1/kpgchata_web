<x-website-layout>
    <div class="ttm-page-title-row">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title-box text-left">
                        <div class="page-title-heading">
                            <h1 class="title">Academy Calender</h1>
                        </div><!-- /.page-title-captions -->
                        <div class="breadcrumb-wrapper">
                            <span>
                                <a title="Homepage" href="{{route('index')}}"><i class="ti ti-home"></i>&nbsp;&nbsp;Home</a>
                            </span>
                            <span class="ttm-bread-sep">&nbsp; : : &nbsp;</span>
                            <span>Academy Calende</span>
                        </div>
                    </div>
                </div><!-- /.col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </div>

    <!--site-main start-->
    <div class="site-main">
        <section class="ttm-row blog-section clearfix">
            <div class="container">
    
                <section class="ttm-row project-single-section clearfix">
                    <div class="container">
                        <!-- row -->
                        <div class="row">
                            <div class="col-12 text-justify">
                                <iframe src="{{$calender->getFirstMediaUrl('generalsetting')}}" width="800" height="600"></iframe>
                                <hr>
                                @if(!is_null($calender->getFirstMedia('generalsetting')))
                                <a href="{{$calender->getFirstMediaUrl('generalsetting')}}" class="btn btn-primary" target="_blank">Download</a>
                                @endif
                            </div>
                        </div>
                        <!-- row end-->

                    </div>
                </section>

            </div>
        </section>
    </div>

    <!--site-main end-->

    <br><br><br>
</x-website-layout>