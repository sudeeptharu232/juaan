@extends('home')
@section('content')

<main id="primary" class="site-main">
  <section class="banner">
    <li class="slides__item">
      <img src="{{ asset('storage/'.($newsData['banner_image'] ?? 'fallback.png')) }}"
        onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';" alt="cigp" class="leader-image" />
      <div class="slides__item--content">
        <div class="uk-container">

          <h1 class="slides-title">{{ $newsData['banner_title'] ?? '' }}</h1>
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
                    <h2 class="main-title">{{ $newsData['banner_title'] ?? ''}}</h2>
                </div>
            </div>
        </div>
        <div class="uk-grid uk-grid-medium" data-uk-grid>
            @if(!empty($newsData['articles']))
            @foreach ($newsData['articles'] as $publication)

            <div class="uk-width-1-3@m">
                <div class="project-card">
                    <a href="#">
                        {{-- <span class="slug">{{ $publication['slug'] ?? ''}}</span> --}}
                        <img src="{{ asset('storage/'.$publication['image']) }}"
                            onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';" alt="cigp"
                            class="leader-image" />
                    </a>
                    <div class="project-description">
                        <h3 class="project-title">
                            <a href="#">
                                {{$publication['title'] ?? ''}}
                            </a>
                        </h3>
                        <p>
                            {{$publication['excerpt'] ?? ''}}
                        </p>
                        <a href="#" class="anchor-text"> Learn More </a>
                    </div>
                </div>
            </div>
            @endforeach
            @endif
        </div>

        {{-- Custom Styled Pagination for News --}}
        @if(isset($pagination) && $pagination['total_pages'] > 1)
        <div class="news-pagination-wrapper uk-margin-large-top uk-text-center">
            <nav class="news-pagination">
                <ul class="news-pagination-list">
                    {{-- Previous Button --}}
                    @if($pagination['has_prev'])
                        <li class="news-pagination-item">
                            <a href="{{ request()->fullUrlWithQuery(['page' => $pagination['prev_page']]) }}" 
                               class="news-pagination-link news-pagination-prev">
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
                        <li class="news-pagination-item">
                            <a href="{{ request()->fullUrlWithQuery(['page' => 1]) }}" class="news-pagination-link">1</a>
                        </li>
                        @if($start > 2)
                            <li class="news-pagination-item">
                                <span class="news-pagination-ellipsis">...</span>
                            </li>
                        @endif
                    @endif

                    @for($i = $start; $i <= $end; $i++)
                        <li class="news-pagination-item">
                            @if($i == $pagination['current_page'])
                                <span class="news-pagination-link news-pagination-current">{{ $i }}</span>
                            @else
                                <a href="{{ request()->fullUrlWithQuery(['page' => $i]) }}" class="news-pagination-link">{{ $i }}</a>
                            @endif
                        </li>
                    @endfor

                    @if($end < $pagination['total_pages'])
                        @if($end < $pagination['total_pages'] - 1)
                            <li class="news-pagination-item">
                                <span class="news-pagination-ellipsis">...</span>
                            </li>
                        @endif
                        <li class="news-pagination-item">
                            <a href="{{ request()->fullUrlWithQuery(['page' => $pagination['total_pages']]) }}" class="news-pagination-link">{{ $pagination['total_pages'] }}</a>
                        </li>
                    @endif

                    {{-- Next Button --}}
                    @if($pagination['has_next'])
                        <li class="news-pagination-item">
                            <a href="{{ request()->fullUrlWithQuery(['page' => $pagination['next_page']]) }}" 
                               class="news-pagination-link news-pagination-next">
                                Next
                                <span uk-icon="icon: chevron-right; ratio: 0.8"></span>
                            </a>
                        </li>
                    @endif
                </ul>
            </nav>

            {{-- Pagination Info --}}
            <div class="news-pagination-info uk-margin-top">
                <p class="uk-text-muted uk-text-small">
                    Showing {{ (($pagination['current_page'] - 1) * $pagination['per_page']) + 1 }} 
                    to {{ min($pagination['current_page'] * $pagination['per_page'], $pagination['total']) }} 
                    of {{ $pagination['total'] }} articles
                </p>
            </div>
        </div>
        @endif
    </div>
  </section>
  <!-- Project Block -->




  <!-- partners block -->
</main>
<style>
.news-pagination-wrapper {
    margin: 50px 0 30px;
    padding: 30px 0;
    border-top: 1px solid #e9ecef;
}

.news-pagination {
    display: inline-block;
}

.news-pagination-list {
    display: flex;
    align-items: center;
    justify-content: center;
    list-style: none;
    margin: 0;
    padding: 0;
    gap: 10px;
}

.news-pagination-item {
    margin: 0;
}

.news-pagination-link {
    display: inline-flex;
    align-items: center;
    padding: 12px 16px;
    margin: 0 2px;
    background: #ffffff;
    border: 2px solid #dee2e6;
    border-radius: 8px;
    color: #495057;
    text-decoration: none;
    font-weight: 500;
    font-size: 15px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    min-width: 48px;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.news-pagination-link::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    transition: left 0.5s;
}

.news-pagination-link:hover::before {
    left: 100%;
}

.news-pagination-link:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
    color: white;
    text-decoration: none;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

.news-pagination-link.news-pagination-current {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
    color: white;
    cursor: default;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
    transform: translateY(-1px);
}

.news-pagination-prev,
.news-pagination-next {
    padding: 12px 24px;
    font-weight: 600;
    gap: 10px;
    border-radius: 25px;
}

.news-pagination-prev:hover,
.news-pagination-next:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(118, 75, 162, 0.3);
}

.news-pagination-ellipsis {
    padding: 12px 10px;
    color: #6c757d;
    font-weight: 500;
    font-size: 16px;
}

.news-pagination-info {
    color: #6c757d;
    font-size: 14px;
    margin-top: 20px;
    padding: 15px 20px;
    background: #f8f9fa;
    border-radius: 20px;
    display: inline-block;
    border: 1px solid #e9ecef;
}

/* Enhanced Responsive Design */
@media (max-width: 768px) {
    .news-pagination-list {
        gap: 6px;
        flex-wrap: wrap;
    }
    
    .news-pagination-link {
        padding: 10px 14px;
        font-size: 14px;
        min-width: 42px;
    }
    
    .news-pagination-prev,
    .news-pagination-next {
        padding: 10px 20px;
        order: -1;
        width: 100%;
        justify-content: center;
        margin-bottom: 10px;
    }
    
    .news-pagination-prev span,
    .news-pagination-next span {
        display: inline;
    }
    
    .news-pagination-info {
        font-size: 13px;
        padding: 12px 16px;
    }
}

@media (max-width: 480px) {
    .news-pagination-wrapper {
        margin: 30px 0 20px;
        padding: 20px 0;
    }
    
    .news-pagination-link {
        padding: 8px 12px;
        font-size: 13px;
        min-width: 38px;
    }
    
    .news-pagination-prev,
    .news-pagination-next {
        padding: 8px 16px;
        font-size: 13px;
    }
}

/* Dark theme support */
@media (prefers-color-scheme: dark) {
    .news-pagination-wrapper {
        border-top-color: #495057;
    }
    
    .news-pagination-link {
        background: #343a40;
        border-color: #495057;
        color: #f8f9fa;
    }
    
    .news-pagination-link:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: #667eea;
    }
    
    .news-pagination-info {
        background: #343a40;
        border-color: #495057;
        color: #adb5bd;
    }
}

/* Loading animation for pagination links */
.news-pagination-link {
    position: relative;
}

.news-pagination-link:active {
    transform: translateY(0);
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.2);
}

/* Smooth page transitions */
.news-pagination-link:focus {
    outline: 2px solid #667eea;
    outline-offset: 2px;
}
</style>
@endsection