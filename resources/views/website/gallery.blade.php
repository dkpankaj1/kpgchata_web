<x-website-layout>
    @section('page-css')
        <style>
            /* ===== Gallery Header ===== */
            .gallery-header {
                background: #fff;
                border-radius: 12px;
                padding: 32px 36px;
                margin-bottom: 24px;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
                border: 1px solid #e8eaed;
            }

            .gallery-header__name {
                font-size: 1.75rem;
                font-weight: 600;
                color: #202124;
                margin: 0 0 8px 0;
            }

            .gallery-header__desc {
                font-size: 0.95rem;
                color: #5f6368;
                line-height: 1.6;
                margin: 0 0 12px 0;
            }

            .gallery-header__meta {
                display: flex;
                align-items: center;
                gap: 16px;
                font-size: 0.85rem;
                color: #80868b;
            }

            .gallery-header__meta .chip {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                background: #f1f3f4;
                padding: 6px 14px;
                border-radius: 20px;
                font-weight: 500;
            }

            .gallery-header__meta .chip i {
                font-size: 0.9rem;
                color: #5f6368;
            }

            /* ===== Google Images Masonry Grid (pure CSS) ===== */
            .masonry-grid {
                column-count: 4;
                column-gap: 8px;
                line-height: 0;
            }

            .masonry-grid .masonry-item {
                break-inside: avoid;
                margin-bottom: 8px;
                border-radius: 10px;
                overflow: hidden;
                position: relative;
                cursor: pointer;
                transition: transform 0.2s ease, box-shadow 0.2s ease;
                background: #e8eaed;
            }

            .masonry-grid .masonry-item:hover {
                transform: translateY(-3px);
                box-shadow: 0 6px 20px rgba(0, 0, 0, 0.22);
                z-index: 2;
            }

            .masonry-grid .masonry-item img {
                width: 100%;
                display: block;
                transition: filter 0.3s ease, transform 0.35s ease;
            }

            .masonry-grid .masonry-item:hover img {
                filter: brightness(0.9);
                transform: scale(1.03);
            }

            /* Hover overlay */
            .masonry-grid .masonry-item .img-overlay {
                position: absolute;
                inset: 0;
                background: rgba(0, 0, 0, 0.05);
                opacity: 0;
                transition: opacity 0.25s ease;
                display: flex;
                align-items: flex-end;
                justify-content: flex-start;
                padding: 14px;
                pointer-events: none;
            }

            .masonry-grid .masonry-item:hover .img-overlay {
                opacity: 1;
            }

            .masonry-grid .masonry-item .img-overlay .zoom-icon {
                background: rgba(255, 255, 255, 0.92);
                color: #202124;
                width: 38px;
                height: 38px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1rem;
                backdrop-filter: blur(6px);
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
            }

            /* ===== Custom Lightbox ===== */
            .custom-lightbox {
                display: none;
                position: fixed;
                inset: 0;
                z-index: 99999;
                background: rgba(15, 15, 15, 0.96);
                backdrop-filter: blur(8px);
                animation: lbFadeIn 0.25s ease;
            }

            .custom-lightbox.active {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            @keyframes lbFadeIn {
                from {
                    opacity: 0;
                }

                to {
                    opacity: 1;
                }
            }

            @keyframes lbZoomIn {
                from {
                    transform: scale(0.92);
                    opacity: 0;
                }

                to {
                    transform: scale(1);
                    opacity: 1;
                }
            }

            .custom-lightbox .lb-content {
                position: relative;
                max-width: 90vw;
                max-height: 88vh;
                display: flex;
                align-items: center;
                justify-content: center;
                animation: lbZoomIn 0.3s ease;
            }

            .custom-lightbox .lb-content img {
                max-width: 100%;
                max-height: 88vh;
                object-fit: contain;
                border-radius: 6px;
                box-shadow: 0 8px 40px rgba(0, 0, 0, 0.5);
            }

            /* Close button */
            .custom-lightbox .lb-close {
                position: fixed;
                top: 18px;
                right: 22px;
                width: 44px;
                height: 44px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.1);
                border: none;
                color: #fff;
                font-size: 1.4rem;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: background 0.2s;
                z-index: 10;
            }

            .custom-lightbox .lb-close:hover {
                background: rgba(255, 255, 255, 0.25);
            }

            /* Nav arrows */
            .custom-lightbox .lb-nav {
                position: fixed;
                top: 50%;
                transform: translateY(-50%);
                width: 48px;
                height: 48px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.12);
                border: none;
                color: #fff;
                font-size: 1.4rem;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: background 0.2s;
                z-index: 10;
            }

            .custom-lightbox .lb-nav:hover {
                background: rgba(255, 255, 255, 0.3);
            }

            .custom-lightbox .lb-prev {
                left: 18px;
            }

            .custom-lightbox .lb-next {
                right: 18px;
            }

            /* Counter */
            .custom-lightbox .lb-counter {
                position: fixed;
                bottom: 24px;
                left: 50%;
                transform: translateX(-50%);
                color: rgba(255, 255, 255, 0.7);
                font-size: 0.9rem;
                font-weight: 500;
                letter-spacing: 0.5px;
                z-index: 10;
                background: rgba(0, 0, 0, 0.4);
                padding: 6px 18px;
                border-radius: 20px;
            }

            /* ===== Empty State ===== */
            .gallery-empty {
                text-align: center;
                padding: 80px 20px;
                background: #fff;
                border-radius: 12px;
                border: 1px solid #e8eaed;
            }

            .gallery-empty__icon {
                width: 80px;
                height: 80px;
                margin: 0 auto 20px;
                background: #f1f3f4;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 2rem;
                color: #9aa0a6;
            }

            .gallery-empty h4 {
                color: #202124;
                font-weight: 600;
                margin-bottom: 6px;
            }

            .gallery-empty p {
                color: #80868b;
                font-size: 0.9rem;
            }

            /* ===== Responsive ===== */
            @media (max-width: 992px) {
                .masonry-grid {
                    column-count: 3;
                }
            }

            @media (max-width: 768px) {
                .gallery-header {
                    padding: 20px 24px;
                }

                .gallery-header__name {
                    font-size: 1.35rem;
                }

                .masonry-grid {
                    column-count: 2;
                    column-gap: 6px;
                }

                .masonry-grid .masonry-item {
                    margin-bottom: 6px;
                    border-radius: 6px;
                }

                .custom-lightbox .lb-nav {
                    width: 40px;
                    height: 40px;
                    font-size: 1.1rem;
                }

                .custom-lightbox .lb-prev {
                    left: 8px;
                }

                .custom-lightbox .lb-next {
                    right: 8px;
                }
            }

            @media (max-width: 480px) {
                .masonry-grid {
                    column-count: 2;
                    column-gap: 4px;
                }

                .masonry-grid .masonry-item {
                    margin-bottom: 4px;
                    border-radius: 4px;
                }
            }
        </style>
    @endsection

    <div class="custom-breadcrumb">
        <div class="container">
            <h1 class="custom-breadcrumb__title">Gallery</h1>
            <div class="custom-breadcrumb__nav" aria-label="breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span class="custom-breadcrumb__sep">/</span>
                <span class="custom-breadcrumb__current">Gallery</span>
            </div>
        </div>
    </div>

    <div class="site-main" style="padding: 50px 0px">
        <section class="element-row element-style clearfix">
            <div class="container">

                <!-- Gallery Header -->
                <div class="gallery-header">
                    <h2 class="gallery-header__name">{{ $gallery->name }}</h2>
                    @if ($gallery->description)
                        <p class="gallery-header__desc">{{ $gallery->description }}</p>
                    @endif
                    <div class="gallery-header__meta">
                        <span class="chip">
                            <i class="fa fa-image"></i>
                            {{ $gallery->images->count() }} {{ Str::plural('photo', $gallery->images->count()) }}
                        </span>
                        @if ($gallery->created_at)
                            <span class="chip">
                                <i class="fa fa-calendar"></i>
                                {{ $gallery->created_at->format('M d, Y') }}
                            </span>
                        @endif
                    </div>
                </div>

                @if ($gallery->images->count())
                    <!-- Masonry Grid -->
                    <div class="masonry-grid" id="galleryGrid">
                        @foreach ($gallery->images as $index => $image)
                            <div class="masonry-item" data-full="{{ asset($image->image) }}"
                                data-index="{{ $index }}">
                                <img alt="Gallery photo" src="{{ asset($image->image) }}" loading="lazy" />
                                <div class="img-overlay">
                                    <span class="zoom-icon"><i class="fa fa-search-plus"></i></span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Custom Lightbox -->
                    <div class="custom-lightbox" id="lightbox">
                        <button class="lb-close" id="lbClose" title="Close">&times;</button>
                        <button class="lb-nav lb-prev" id="lbPrev" title="Previous">&lsaquo;</button>
                        <button class="lb-nav lb-next" id="lbNext" title="Next">&rsaquo;</button>
                        <div class="lb-content" id="lbContent">
                            <img id="lbImage" src="" alt="" />
                        </div>
                        <div class="lb-counter" id="lbCounter"></div>
                    </div>
                @else
                    <div class="gallery-empty">
                        <div class="gallery-empty__icon">
                            <i class="fa fa-picture-o"></i>
                        </div>
                        <h4>No photos yet</h4>
                        <p>This gallery is empty. Check back later for updates.</p>
                    </div>
                @endif

            </div>
        </section>
    </div>

    @section('page-script')
        <script>
            (function() {
                var items = document.querySelectorAll('.masonry-item');
                var lightbox = document.getElementById('lightbox');
                var lbImage = document.getElementById('lbImage');
                var lbCounter = document.getElementById('lbCounter');
                var currentIndex = 0;
                var total = items.length;

                if (!total) return;

                // ---- Open lightbox on click ----
                items.forEach(function(item, i) {
                    item.addEventListener('click', function() {
                        currentIndex = i;
                        showImage(currentIndex);
                        lightbox.classList.add('active');
                        document.body.style.overflow = 'hidden';
                    });
                });

                function showImage(idx) {
                    if (idx < 0) idx = total - 1;
                    if (idx >= total) idx = 0;
                    currentIndex = idx;
                    var src = items[currentIndex].getAttribute('data-full');
                    lbImage.src = src;
                    lbImage.alt = items[currentIndex].querySelector('img').alt;
                    lbCounter.textContent = (currentIndex + 1) + ' / ' + total;
                }

                function closeLightbox() {
                    lightbox.classList.remove('active');
                    document.body.style.overflow = '';
                }

                // ---- Controls ----
                document.getElementById('lbClose').addEventListener('click', closeLightbox);
                document.getElementById('lbPrev').addEventListener('click', function(e) {
                    e.stopPropagation();
                    showImage(currentIndex - 1);
                });
                document.getElementById('lbNext').addEventListener('click', function(e) {
                    e.stopPropagation();
                    showImage(currentIndex + 1);
                });

                // Click outside image to close
                lightbox.addEventListener('click', function(e) {
                    if (e.target === lightbox) closeLightbox();
                });

                // Keyboard navigation
                document.addEventListener('keydown', function(e) {
                    if (!lightbox.classList.contains('active')) return;
                    if (e.key === 'Escape') closeLightbox();
                    if (e.key === 'ArrowLeft') showImage(currentIndex - 1);
                    if (e.key === 'ArrowRight') showImage(currentIndex + 1);
                });

                // Swipe support for touch devices
                var touchStartX = 0;
                var touchEndX = 0;
                lightbox.addEventListener('touchstart', function(e) {
                    touchStartX = e.changedTouches[0].screenX;
                }, {
                    passive: true
                });
                lightbox.addEventListener('touchend', function(e) {
                    touchEndX = e.changedTouches[0].screenX;
                    var diff = touchStartX - touchEndX;
                    if (Math.abs(diff) > 50) {
                        if (diff > 0) showImage(currentIndex + 1);
                        else showImage(currentIndex - 1);
                    }
                }, {
                    passive: true
                });
            })();
        </script>
    @endsection
</x-website-layout>
