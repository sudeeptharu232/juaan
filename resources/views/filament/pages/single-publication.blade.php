@extends('home')
@section('content')

<main id="primary" class="site-main">
        <section class="project__single section">
            <div class="uk-container uk-container-small">
                <div class="project__title">
                    <span class="projectStatus">{{ $article['title'] }}</span>
                    <h1>
                        {{ $article['title'] }}</h1>
                    <div class="postMeta">
                        <div class="uk-flex uk-flex-between uk-flex-middle">
                            {{-- <div class="proPostDate">
                                <i class="fa-regular fa-calendar"></i>
                                <p>{{ \Carbon\Carbon::parse($article['date'])->format('d F, Y') }}</p>
                            </div> --}}



                        </div>
                    </div>
                </div>
            </div>
            <div class="featured-img uk-margin-top">
                <div class="uk-container">
                   <img src="{{ asset('storage/'.$article['image']) }}"
                            onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';" alt="cigp"
                            class="leader-image" />
                </div>
            </div>


            <div class="uk-section">
                <div class="uk-container uk-container-small">

                    <div class="contentarea">
                        {!! $article['description'] !!}
                    </div>
                </div>
            </div>
        </section>


        <!-- Related NEws -->
        <section class="related__news">
            <div class="uk-container">
                <div class="main-title-wrap">
                    <h2 class="main-title uk-text-uppercase">Related Workshops & Publications</h2>
                </div>

                <div class="uk-grid uk-grid-medium" data-uk-grid>
                    @if($related)
                    @foreach ($related as $relate)
                        
                    <div class="uk-width-1-3@m">
                        <div class="project-card">
                            <a href="{{ route('publication.single', $relate['slugs']) }}">
                                 <img src="{{ asset('storage/'.$relate['image']) }}"
                            onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';" alt="cigp"
                            class="leader-image" />
                            </a>
                            <div class="project-description">
                                <h3 class="project-title">
                                    <a href="{{ route('publication.single', $relate['slugs']) }}">
                                        {{ $relate['title'] }}
                                    </a>
                                </h3>
                                <p>
                                    {!! \Illuminate\Support\Str::limit($relate['description'] ?? '', 100, '...') !!}
                                </p>
                                <a href="{{ route('publication.single', $relate['slugs']) }}" class="anchor-text"> Learn More </a>
                            </div>
                        </div>
                    </div>
                    
                    @endforeach
                        
                    @endif
                    
                </div>
            </div>
        </section>
        <!-- Related NEws -->




        <!-- partners block -->
    </main>
  
@endsection