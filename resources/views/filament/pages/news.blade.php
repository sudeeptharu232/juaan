@extends('home')
@section('content')

<main id="primary" class="site-main">
  <section class="banner">
    <li class="slides__item">
      <img src="{{ asset('storage/'.($news['banner_image'] ?? 'fallback.png')) }}"
        onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';" alt="cigp" class="leader-image" />
      <div class="slides__item--content">
        <div class="uk-container">

          <h1 class="slides-title">{{ $news['banner_title'] ?? '' }}</h1>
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
            <h2 class="main-title">{{ $news['banner_title'] ?? ''}}</h2>
          </div>
        </div>
      </div>
      <div class="uk-grid uk-grid-medium" data-uk-grid>
        @if(!empty($news['articles']))
        @foreach ($news['articles'] as $publication)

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

    </div>
  </section>
  <!-- Project Block -->




  <!-- partners block -->
</main>
@endsection