<x-website-layout>

    @section('page-css')
        <link rel="stylesheet" type="text/css" href="{{ asset('assets/website/css/custom-breadcrumb.css') }}" />
    @endsection

    <div class="custom-breadcrumb">
        <div class="container">
            <h1 class="custom-breadcrumb__title">Notice Board</h1>
            <div class="custom-breadcrumb__nav" aria-label="breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span class="custom-breadcrumb__sep">/</span>
                <span class="custom-breadcrumb__current">Notice Board</span>
            </div>
        </div>
    </div>


    <div class="site-main" style="padding: 50px 0px">
        <section class="element-row element-style clearfix">
            <div class="container mb-4">
                <div class="notice-intro-text">
                    <p>
                        Stay updated with the latest college announcements, circulars, and important academic
                        updates. Please check this section regularly for new notices.
                    </p>
                </div>

                <div class="notice-panel">
                    <div class="table-responsive">
                        <table class="table notice-table mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Title</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($notices as $notice)
                                    <tr>
                                        <td>
                                            <span
                                                class="notice-date-pill">{{ $notice->created_at->format('d M, Y') }}</span>
                                        </td>
                                        <td class="notice-title-cell">{{ $notice->title }}</td>
                                        <td>
                                            <div class="notice-actions">
                                                <a class="btn btn-sm notice-btn notice-btn-read"
                                                    href="{{ route('notice-board.show', $notice) }}">Read</a>
                                                @if ($notice->document)
                                                    <a href="{{ asset('uploads/' . $notice->document) }}"
                                                        class="btn btn-sm notice-btn notice-btn-download"
                                                        target="_blank" rel="noopener noreferrer">
                                                        <i class="fa fa-download"></i> Download
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="notice-empty">No notices found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-website-layout>
