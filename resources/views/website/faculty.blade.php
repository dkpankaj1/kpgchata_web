<x-website-layout>
    <div class="ttm-page-title-row">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title-box text-left">
                        <div class="page-title-heading">
                            <h1 class="title">Faculty</h1>
                        </div><!-- /.page-title-captions -->
                        <div class="breadcrumb-wrapper">
                            <span>
                                <a title="Homepage" href="{{route('index')}}"><i class="ti ti-home"></i>&nbsp;&nbsp;Home</a>
                            </span>
                            <span class="ttm-bread-sep">&nbsp; : : &nbsp;</span>
                            <span>{{__('faculty')}}</span>
                        </div>
                    </div>
                </div><!-- /.col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </div>

    <!--site-main start-->
    <div class="site-main">

        <!-- services-slide-section -->
        <section class="ttm-row grid-section clearfix">
            <div class="container">

                <!-- row -->
                <div class="row">

                    @foreach($facultys as $faculty)
                    <div class="col-md-6 col-lg-4 col-sm-6">
                        <!-- featured-imagebox-team -->
                        <div class="featured-imagebox featured-imagebox-team style1 mb-30">
                            <div class="featured-thumbnail"><!-- featured-thumbnail -->
                                <img class="img-fluid" src="{{$faculty->getFirstMediaUrl('profile','profile')}}" alt="image">
                                <div class="ttm-social-links-wrapper">
                                    <ul class="social-icons list-inline"><!-- social-icons -->
                                        <li class="social-facebook"><a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                                        <li class="social-twitter"><a href=""><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                                        <li class="social-linkedin"><a href="#"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
                                        <li class="social-googleplus"><a href="#"><i class="fa fa-google-plus" aria-hidden="true"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="featured-content box-shadow">
                                <div class="featured-title"><!-- featured-title -->
                                    <h5><a href="{{route('faculty.show',$faculty)}}">{{$faculty->name}}</a></h5>
                                </div>
                                <p class="category">{{$faculty->designation}}</p><!-- category -->
                            </div>
                        </div><!-- featured-imagebox-team end-->
                    </div>
                    @endforeach
                </div>
                <!-- row end-->
            </div>
        </section>
        <!-- services-slide-section end -->

    </div>
    <!--site-main end-->

    <br><br><br>
</x-website-layout>