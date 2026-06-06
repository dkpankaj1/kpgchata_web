<x-website-layout>
    <div class="custom-breadcrumb">
        <div class="container">
            <h1 class="custom-breadcrumb__title">Mandatory Disclosures</h1>
            <div class="custom-breadcrumb__nav" aria-label="breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span class="custom-breadcrumb__sep">/</span>
                <span class="custom-breadcrumb__current">Mandatory Disclosures</span>
            </div>
        </div>
    </div>

    <div class="site-main" style="padding: 50px 0px">
        <section class="element-row element-style clearfix">
            <div class="container mb-4">
                <div class="notice-intro-text">
                    <p>
                        View all mandatory disclosures, policies, and regulatory documents as required by the
                        institution.
                        Please check this section for the latest compliance documents.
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
                                @forelse($disclosures as $disclosure)
                                    <tr>
                                        <td>
                                            <span
                                                class="notice-date-pill">{{ $disclosure->created_at->format('d M, Y') }}</span>
                                        </td>
                                        <td class="notice-title-cell">{{ $disclosure->title }}</td>
                                        <td>
                                            <div class="notice-actions">
                                                <a class="btn btn-sm notice-btn notice-btn-read"
                                                    href="{{ route('mandatory-disclosures.show', $disclosure) }}">Read</a>
                                                @if ($disclosure->document)
                                                    <a href="{{ asset('uploads/' . $disclosure->document) }}"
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
                                        <td colspan="3" class="notice-empty">No mandatory disclosures found.</td>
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
