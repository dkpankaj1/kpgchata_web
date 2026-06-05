<x-website-layout>
    @section('page-css')
        <link rel="stylesheet" type="text/css" href="{{ asset('assets/website/css/custom-breadcrumb.css') }}" />
    @endsection

    <div class="custom-breadcrumb">
        <div class="container">
            <h1 class="custom-breadcrumb__title">Notice Details</h1>
            <div class="custom-breadcrumb__nav" aria-label="breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span class="custom-breadcrumb__sep">/</span>
                <a href="{{ route('notice-board') }}">Notice Board</a>
                <span class="custom-breadcrumb__sep">/</span>
                <span class="custom-breadcrumb__current">Notice Details</span>
            </div>
        </div>
    </div>

    <div class="site-main" style="padding: 50px 0px">
        <section class="element-row element-style clearfix">
            <div class="container mb-4">
                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="notice-panel notice-detail-panel">
                            <div class="notice-detail-meta">
                                <span class="notice-date-pill">{{ $notice->created_at->format('d M, Y') }}</span>
                            </div>
                            <h2 class="notice-detail-title">{{ $notice->title }}</h2>

                            <div class="notice-detail-body text-justify">
                                {!! $notice->body !!}
                            </div>

                            @if ($notice->document)
                                <div class="notice-detail-actions">
                                    <a href="{{ asset('uploads/' . $notice->document) }}"
                                        class="btn notice-btn notice-btn-download" target="_blank"
                                        rel="noopener noreferrer">
                                        <i class="fa fa-download"></i> Download Attachment
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-4 mb-4">
                        <div class="notice-panel recent-notice-panel">
                            <h3 class="recent-notice-title">Recent Notices</h3>
                            <ul class="recent-notice-list">
                                @forelse ($recentNotices as $recentNotice)
                                    <li>
                                        <a href="{{ route('notice-board.show', $recentNotice) }}">
                                            {{ Illuminate\Support\Str::limit($recentNotice->title, 65) }}
                                        </a>
                                        <span>{{ $recentNotice->created_at->diffForHumans() }}</span>
                                    </li>
                                @empty
                                    <li class="recent-notice-empty">No recent notices found.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-website-layout>
