@extends('home')

@section('content')
<main id="primary" class="site-main">
    <section class="banner">
        <li class="slides__item">
            <img src="{{ asset('storage/'.($publicationsData['banner_image'] ?? 'fallback.png')) }}"
                onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';" alt="cigp"
                class="leader-image" />
            <div class="slides__item--content">
                <div class="uk-container">

                    <h1 class="slides-title">{{ $publicationsData['banner_title'] ?? '' }}</h1>
                </div>
            </div>
        </li>
    </section>
    <!-- Project Block -->
    <section class="uk-section section-projects">
        <div class="uk-container">
            <div class="main-title-wrap">
                <div class="uk-flex uk-flex-middle">
                    <div>
                        <h2 class="main-title">{{ $publicationsData['heading'] ?? ''}}</h2>
                    </div>
                </div>
            </div>
            <div class="uk-grid uk-grid-medium" data-uk-grid>
                @if(!empty($publicationsData['publications']))
                @foreach ($publicationsData['publications'] as $publication)

                <div class="uk-width-1-3@m">
                    <div class="project-card">
                        <a href="publication/{{ $publication['slugs'] }}">
                            <span class="slug">{{ $publication['slugs'] ?? ''}}</span>
                            <img src="{{ asset('storage/'.$publication['image']) }}"
                                onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';" alt="cigp"
                                class="leader-image" />
                        </a>
                        <div class="project-description">
                            <h3 class="project-title">
                                <a href="publication/{{ $publication['slugs'] }}">
                                    {{$publication['title'] ?? ''}}
                                </a>
                            </h3>
                            <p>
                                                                    {!! \Illuminate\Support\Str::limit($publication['description'] ?? '', 100, '...') !!}
                            </p>
                            <a href="publication/{{ $publication['slugs'] }}" class="anchor-text"> Learn More </a>
                        </div>
                    </div>
                </div>
                @endforeach
                @endif
            </div>

            {{-- Custom Styled Pagination --}}
            @if(isset($pagination) && $pagination['total_pages'] > 1)
            <div class="pagination-wrapper uk-margin-large-top uk-text-center">
                <nav class="custom-pagination">
                    <ul class="pagination-list">
                        {{-- Previous Button --}}
                        @if($pagination['has_prev'])
                        <li class="pagination-item">
                            <a href="{{ request()->fullUrlWithQuery(['page' => $pagination['prev_page']]) }}"
                                class="pagination-link pagination-prev">
                                <span uk-icon="icon: chevron-left; ratio: 0.8"></span>
                                Previous
                            </a>
                        </li>
                        @endif

                        {{-- Page Numbers --}}
                        @php
                        $start = max(1, $pagination['current_page'] - 2);
                        $end = min($pagination['total_pages'], $pagination['current_page'] + 2);
                        @endphp

                        @if($start > 1)
                        <li class="pagination-item">
                            <a href="{{ request()->fullUrlWithQuery(['page' => 1]) }}" class="pagination-link">1</a>
                        </li>
                        @if($start > 2)
                        <li class="pagination-item">
                            <span class="pagination-ellipsis">...</span>
                        </li>
                        @endif
                        @endif

                        @for($i = $start; $i <= $end; $i++) <li class="pagination-item">
                            @if($i == $pagination['current_page'])
                            <span class="pagination-link pagination-current">{{ $i }}</span>
                            @else
                            <a href="{{ request()->fullUrlWithQuery(['page' => $i]) }}" class="pagination-link">{{ $i
                                }}</a>
                            @endif
                            </li>
                            @endfor

                            @if($end < $pagination['total_pages']) @if($end < $pagination['total_pages'] - 1) <li
                                class="pagination-item">
                                <span class="pagination-ellipsis">...</span>
                                </li>
                                @endif
                                <li class="pagination-item">
                                    <a href="{{ request()->fullUrlWithQuery(['page' => $pagination['total_pages']]) }}"
                                        class="pagination-link">{{ $pagination['total_pages'] }}</a>
                                </li>
                                @endif

                                {{-- Next Button --}}
                                @if($pagination['has_next'])
                                <li class="pagination-item">
                                    <a href="{{ request()->fullUrlWithQuery(['page' => $pagination['next_page']]) }}"
                                        class="pagination-link pagination-next">
                                        Next
                                        <span uk-icon="icon: chevron-right; ratio: 0.8"></span>
                                    </a>
                                </li>
                                @endif
                    </ul>
                </nav>

                {{-- Pagination Info --}}
                <div class="pagination-info uk-margin-top">
                    <p class="uk-text-muted uk-text-small">
                        Showing {{ (($pagination['current_page'] - 1) * $pagination['per_page']) + 1 }}
                        to {{ min($pagination['current_page'] * $pagination['per_page'], $pagination['total']) }}
                        of {{ $pagination['total'] }} publications
                    </p>
                </div>
            </div>
            @endif
        </div>
    </section>
    <!-- Project Block -->




    <!-- partners block -->
</main>

@endsection