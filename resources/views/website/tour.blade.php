<x-website-layout>
    <div class="ttm-page-title-row">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title-box text-left">
                        <div class="page-title-heading">
                            <h1 class="title">Academy Tour</h1>
                        </div><!-- /.page-title-captions -->
                        <div class="breadcrumb-wrapper">
                            <span>
                                <a title="Homepage" href="{{route('index')}}"><i class="ti ti-home"></i>&nbsp;&nbsp;Home</a>
                            </span>
                            <span class="ttm-bread-sep">&nbsp; : : &nbsp;</span>
                            <span>Academy Tour</span>
                        </div>
                    </div>
                </div><!-- /.col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </div>

    <!--site-main start-->
    <div class="site-main">
        <section class="blog-section clearfix">
            <div class="container">
                <div class="container">
                
                    <section class="ttm-row project-single-section clearfix">
                        <div class="container">
                            <!-- row -->
                            <div class="row">
                                <div class="col-12 text-justify">
                                    <div class="embed-responsive embed-responsive-16by9">
                                        <iframe width="560" height="315" 
                                            src="{{ strip_tags($tour->body) }}" 
                                            frameborder="0" allowfullscreen>
                                        </iframe>
                                    </div>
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