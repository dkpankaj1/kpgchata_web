<x-website-layout>
    @section('page-css')
        <link rel="stylesheet" type="text/css" href="{{ asset('assets/website/css/custom-breadcrumb.css') }}" />
        <style>
            .pdf-viewer-container {
                background: #f5f5f5;
                border: 1px solid #ddd;
                border-radius: 6px;
                overflow: hidden;
                margin: 20px 0;
            }

            .pdf-toolbar {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 12px;
                padding: 10px 16px;
                background: #323639;
                color: #fff;
                font-size: 14px;
            }

            .pdf-toolbar button {
                background: #fff;
                border: none;
                color: #323639;
                padding: 6px 14px;
                border-radius: 4px;
                cursor: pointer;
                font-weight: 600;
                font-size: 13px;
                transition: background 0.2s;
            }

            .pdf-toolbar button:hover {
                background: #e0e0e0;
            }

            .pdf-toolbar button:disabled {
                opacity: 0.4;
                cursor: not-allowed;
            }

            .pdf-toolbar .page-info {
                min-width: 80px;
                text-align: center;
            }

            .pdf-canvas-wrapper {
                display: flex;
                justify-content: center;
                padding: 5px;
                overflow: auto;
            }

            .pdf-canvas-wrapper canvas {
                max-width: 100%;
                height: auto !important;
                box-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
            }

            .pdf-loading {
                text-align: center;
                padding: 60px 20px;
                color: #888;
                font-size: 15px;
            }

            .pdf-loading .spinner {
                display: inline-block;
                width: 36px;
                height: 36px;
                border: 3px solid #ddd;
                border-top-color: #1e2637;
                border-radius: 50%;
                animation: pdf-spin 0.8s linear infinite;
                margin-bottom: 10px;
            }

            @keyframes pdf-spin {
                to {
                    transform: rotate(360deg);
                }
            }
        </style>
    @endsection

    <div class="custom-breadcrumb">
        <div class="container">
            <h1 class="custom-breadcrumb__title">{{ $disclosure->name }}</h1>
            <div class="custom-breadcrumb__nav" aria-label="breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span class="custom-breadcrumb__sep">/</span>
                <a href="{{ route('mandatory-disclosures') }}">Mandatory Disclosures</a>
                <span class="custom-breadcrumb__sep">/</span>
                <span class="custom-breadcrumb__current">{{ $disclosure->name }}</span>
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
                                <span class="notice-date-pill">{{ $disclosure->created_at->format('d M, Y') }}</span>
                            </div>
                            <h2 class="notice-detail-title">{{ $disclosure->title }}</h2>

                            <div class="notice-detail-body text-justify">
                                {!! $disclosure->description !!}
                            </div>

                            @if ($disclosure->document)
                                @php
                                    $docUrl = asset('uploads/' . $disclosure->document);
                                    $isPdf = \Illuminate\Support\Str::endsWith(
                                        strtolower($disclosure->document),
                                        '.pdf',
                                    );
                                @endphp

                                @if ($isPdf)
                                    <div class="pdf-viewer-container" id="pdfViewerContainer">
                                        <div class="pdf-toolbar">
                                            <button id="pdfPrev" disabled>&laquo; Prev</button>
                                            <span class="page-info">
                                                Page <span id="pdfCurrentPage">0</span> / <span
                                                    id="pdfTotalPages">0</span>
                                            </span>
                                            <button id="pdfNext" disabled>Next &raquo;</button>
                                        </div>
                                        <div class="pdf-canvas-wrapper" id="pdfCanvasWrapper">
                                            <div class="pdf-loading" id="pdfLoading">
                                                <div class="spinner"></div>
                                                <p>Loading PDF document...</p>
                                            </div>
                                            <canvas id="pdfCanvas" style="display:none;"></canvas>
                                        </div>
                                    </div>
                                @endif

                                <div class="notice-detail-actions">
                                    <a href="{{ $docUrl }}" class="btn notice-btn notice-btn-download"
                                        target="_blank" rel="noopener noreferrer">
                                        <i class="fa fa-download"></i> Download Attachment
                                    </a>
                                </div>

                            @endif
                        </div>
                    </div>

                    <div class="col-lg-4 mb-4">
                        <div class="notice-panel recent-notice-panel">
                            <h3 class="recent-notice-title">Other Disclosures</h3>
                            <ul class="recent-notice-list">
                                @forelse ($recentDisclosures as $recentDisclosure)
                                    <li>
                                        <a href="{{ route('mandatory-disclosures.show', $recentDisclosure) }}">
                                            {{ Illuminate\Support\Str::limit($recentDisclosure->title, 65) }}
                                        </a>
                                        <span>{{ $recentDisclosure->created_at->diffForHumans() }}</span>
                                    </li>
                                @empty
                                    <li class="recent-notice-empty">No other disclosures found.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @if ($disclosure->document && \Illuminate\Support\Str::endsWith(strtolower($disclosure->document), '.pdf'))
        @section('page-script')
            <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
            <script>
                (function() {
                    const url = '{{ $docUrl }}';
                    let pdfDoc = null;
                    let currentPage = 1;
                    let totalPages = 0;
                    const scale = 1.5;

                    const canvas = document.getElementById('pdfCanvas');
                    const ctx = canvas.getContext('2d');
                    const loadingEl = document.getElementById('pdfLoading');
                    const prevBtn = document.getElementById('pdfPrev');
                    const nextBtn = document.getElementById('pdfNext');
                    const currentPageEl = document.getElementById('pdfCurrentPage');
                    const totalPagesEl = document.getElementById('pdfTotalPages');

                    pdfjsLib.GlobalWorkerOptions.workerSrc =
                        'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

                    function renderPage(num) {
                        pdfDoc.getPage(num).then(function(page) {
                            const viewport = page.getViewport({
                                scale: scale
                            });
                            canvas.height = viewport.height;
                            canvas.width = viewport.width;

                            page.render({
                                canvasContext: ctx,
                                viewport: viewport
                            }).promise.then(function() {
                                loadingEl.style.display = 'none';
                                canvas.style.display = 'block';
                            });
                        });

                        currentPageEl.textContent = num;
                        prevBtn.disabled = (num <= 1);
                        nextBtn.disabled = (num >= totalPages);
                    }

                    pdfjsLib.getDocument(url).promise.then(function(pdf) {
                        pdfDoc = pdf;
                        totalPages = pdf.numPages;
                        totalPagesEl.textContent = totalPages;
                        renderPage(currentPage);
                    }).catch(function(err) {
                        loadingEl.innerHTML = '<p style="color:#c00;">Failed to load PDF.</p>';
                        console.error('PDF.js error:', err);
                    });

                    prevBtn.addEventListener('click', function() {
                        if (currentPage <= 1) return;
                        currentPage--;
                        renderPage(currentPage);
                    });

                    nextBtn.addEventListener('click', function() {
                        if (currentPage >= totalPages) return;
                        currentPage++;
                        renderPage(currentPage);
                    });
                })();
            </script>
        @endsection
    @endif
</x-website-layout>
