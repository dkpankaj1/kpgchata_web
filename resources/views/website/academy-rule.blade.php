<x-website-layout>
    <div class="ttm-page-title-row">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title-box text-left">
                        <div class="page-title-heading">
                            <h1 class="title">Academy Rules</h1>
                        </div><!-- /.page-title-captions -->
                        <div class="breadcrumb-wrapper">
                            <span>
                                <a title="Homepage" href="index.html"><i class="ti ti-home"></i>&nbsp;&nbsp;Home</a>
                            </span>
                            <span class="ttm-bread-sep">&nbsp; : : &nbsp;</span>
                            <span> Academy Rules</span>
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
                    <div class="col-12">
                        {!! $academy_rule->_value !!}
                    </div>
                </div><!-- row end -->
            </div>
        </section>
    </div>

    <br><br><br>
</x-website-layout>