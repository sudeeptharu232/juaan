@extends('home')
@section('content')
<main id="primary" class="site-main">
    <section class="banner">
        <li class="slides__item">
            <img src="{{ asset('storage/'.($eventsData['banner_image']??'fallback.png')) }}"
                onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';" alt="cigp"
                class="leader-image" />
            <div class="slides__item--content">
                <div class="uk-container">

                    <h1 class="slides-title">{{ $eventsData['banner_title'] ?? ''}}</h1>
                </div>
            </div>
        </li>
    </section>
    <!-- Event Block -->
    <section class="event__section event__page uk-section">
        <div class="uk-container">
            <div class="main-title-wrap uk-text-center">
                <h2 class="main-title uk-text-uppercase">{{ $eventsData['heading'] ?? ''}}</h2>
            </div>
            <div class="uk-grid uk-grid-medium" data-uk-grid>
                @if(!empty($eventsData['events']))
                @foreach ($eventsData['events'] as $event)

                <div class="uk-width-1-3@m">
                    <div class="big__event__listing">
                        <div class="project-card">
                            <a href="event/{{ $event['slug'] }}">
                                <img src="{{ asset('storage/'.$event['image']) }}"
                                    onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';"
                                    alt="cigp" class="leader-image" />
                            </a>
                            <div class="project-description">
                                <h3 class="project-title">
                                    <a href="event/{{ $event['slug'] }}">
                                        {{ $event['title'] }}
                                    </a>
                                </h3>
                                <p>
                                    {!! \Illuminate\Support\Str::limit($event['description'] ?? '', 100, '...') !!}
                                </p>
                                <a href="event/{{ $event['slug'] }}" class="anchor-text"> Learn More </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach

                @endif
            </div>

            {{-- Custom Styled Pagination --}}
            @if($pagination['total_pages'] > 1)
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

                        @for($i = $start; $i <= $end; $i++)
                            <li class="pagination-item">
                                @if($i == $pagination['current_page'])
                                    <span class="pagination-link pagination-current">{{ $i }}</span>
                                @else
                                    <a href="{{ request()->fullUrlWithQuery(['page' => $i]) }}" class="pagination-link">{{ $i }}</a>
                                @endif
                            </li>
                        @endfor

                        @if($end < $pagination['total_pages'])
                            @if($end < $pagination['total_pages'] - 1)
                                <li class="pagination-item">
                                    <span class="pagination-ellipsis">...</span>
                                </li>
                            @endif
                            <li class="pagination-item">
                                <a href="{{ request()->fullUrlWithQuery(['page' => $pagination['total_pages']]) }}" class="pagination-link">{{ $pagination['total_pages'] }}</a>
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
                        of {{ $pagination['total'] }} events
                    </p>
                </div>
            </div>
            @endif
        </div>
    <!-- Event Block -->


    <!-- partners block -->
</main>

@endsection