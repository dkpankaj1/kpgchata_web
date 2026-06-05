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
                                <a title="Homepage" href="index.html"><i class="ti ti-home"></i>&nbsp;&nbsp;Home</a>
                            </span>
                            <span class="ttm-bread-sep">&nbsp; : : &nbsp;</span>
                            <span> Event</span>
                        </div>
                    </div>
                </div><!-- /.col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </div>
    <div class="site-main">
        <section class="ttm-row blog-section clearfix">
            <div class="container">

                <!-- row -->
                <div class="row">
                    <!-- blog-slide -->
                    @if($events)
                    @foreach($events as $event)
                    <div class="col-md-4">
                        <div class="featured-imagebox featured-imagebox-blog">
                            <div class="featured-thumbnail">
                                <!-- featured-thumbnail -->
                                <img class="img-fluid" src="{{$event->getFirstMediaUrl('banner','card')}}" alt="">
                                <div class="ttm-blog-overlay-iconbox">
                                    <a href="{{route('events.show',$event)}}"><i class="ti ti-plus"></i></a>
                                </div>
                                <div class="ttm-box-view-overlay"></div>
                            </div>
                            <div class="featured-content">
                                <!-- featured-content -->
                                <div class="featured-title">
                                    <!-- featured-title -->
                                    <h5><a href="{{route('events.show',$event)}}">{{ Illuminate\Support\Str::limit($event->title,40)}}</a></h5>
                                </div>
                                <div class="post-meta">
                                    <!-- post-meta -->
                                    <span class="ttm-meta-line"><i class="fa fa-calendar"></i>{{$event->event_date}}</span>
                                    <span class="ttm-meta-line"><i class="fa fa-map-marker"></i>{{$event->event_place}}</span>

                                </div>
                                <div class="featured-desc">
                                    <!-- featured-description -->
                                    <p>{{ Illuminate\Support\Str::limit($event->summary,60)}}</p>
                                </div>
                                <a class="ttm-btn ttm-btn-size-sm ttm-btn-color-skincolor btn-inline ttm-icon-btn-right mt-20" href="{{route('events.show',$event)}}">Read More <i class="ti ti-angle-double-right"></i></a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @else
                    No Event Found..
                    @endif

                </div><!-- row end -->
            </div>
        </section>
    </div>

    <br><br><br>
</x-website-layout>