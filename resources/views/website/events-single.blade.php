<x-website-layout>
    <div class="ttm-page-title-row">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title-box text-left">
                        <div class="page-title-heading">
                            <h1 class="title">Event</h1>
                        </div><!-- /.page-title-captions -->
                        <div class="breadcrumb-wrapper">
                            <span>
                                <a title="Homepage" href="{{route('index')}}"><i class="ti ti-home"></i>&nbsp;&nbsp;Home</a>
                            </span>
                            <span class="ttm-bread-sep">&nbsp; : : &nbsp;</span>
                            <span>
                                <a title="Events Page" href="{{route('events')}}">Events</a>
                            </span>
                            <span class="ttm-bread-sep">&nbsp; : : &nbsp;</span>
                            <span>{{$event->title}}</span>
                        </div>
                    </div>
                </div><!-- /.col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </div>

    <div class="site-main">
        <section class="ttm-row blog-section clearfix">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <!-- section title -->
                        <div class="section-title text-center with-desc clearfix">
                            <div class="title-header">
                                <h5>Our Events</h5>
                                <h2 class="title">{{$event->title}}</h2>
                            </div>
                        </div><!-- section title end -->
                    </div>
                </div>
                <!-- row -->
                <section class="ttm-row project-single-section clearfix">
                    <div class="container">
                        <!-- row -->
                        <div class="row mb-3">
                            <div class="col-lg-6 col-xl-8">
                                <!-- ttm_single_image-wrapper -->
                                <div class="ttm_single_image-wrapper mb-35">
                                    <img class="img-fluid border rounded" src="{{$event->getFirstMediaUrl('banner','card')}}" title="single-img-twenty" alt="single-img-twenty">
                                </div><!-- ttm_single_image-wrapper end -->
                            </div>
                            <div class="col-lg-6 col-xl-4">
                                <div class="ttm-pf-single-detail-box mb-35">
                                    <div class="ttm-pf-single-title">
                                        <h5>Event Info</h5>
                                    </div>
                                    <p class="text-justify">{{$event->summary}}</p>
                                    <ul class="ttm-pf-detailbox-list">
                                        <li><i class="fa fa-calendar"></i><span> Date : </span>{{$event->event_date}}</li>
                                        <li><i class="fa fa-map-marker"></i><span>Location : </span>{{$event->event_place}}</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-12 text-justify">
                                <!-- event body -->
                                {!!$event->body !!}
                                <!-- /event body -->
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