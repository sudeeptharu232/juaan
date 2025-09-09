@extends('home')
@section('content')

 <section class="news-hero">
      <div class="container">
        <h1>{{ $news['hero_title'] ?? ''}}</h1>
        <p>{{ $news['hero_subtitle'] ?? ''}}</p>
      </div>
    </section>

    <main class="news-content">
      <div class="news-grid">
        @if(!empty($news['articles']))
        @foreach ($news['articles'] as $article)
           <article class="news-card">
          <img 
            src="{{ asset('/storage/'.$article['image']) }}" 
                onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';"

            alt="APU Nepal Annual Gathering 2024"
            class="news-image"
          />
          <div class="news-body">
            <span class="news-category">{{ $article['category'] ?? ''}}</span>
            <h2 class="news-title">{{ $article['title'] ?? ''}}</h2>
            <p class="news-excerpt">
              {!! $article['excerpt'] ?? ''!!}
            </p>
            <div class="news-meta">
              @php
                $date = \Carbon\Carbon::parse($article['date']);

            @endphp
              <span class="news-date">{{ $date->format('F j, Y') }}</span>
              <a href="{{ $article['read_more_link'] ?? '' }}" class="read-more">Read More</a>
            </div>
          </div>
        </article>
        @endforeach
        @endif
       

        {{-- <article class="news-card">
          <img 
            src="https://images.unsplash.com/photo-1559136555-9303baea8ebd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
            alt="Scholarship Program Launch"
            class="news-image"
          />
          <div class="news-body">
            <span class="news-category announcement">Announcement</span>
            <h2 class="news-title">New Scholarship Program for Nepali Students</h2>
            <p class="news-excerpt">
              We're excited to announce the launch of our scholarship program supporting 
              deserving Nepali students to pursue their dreams at APU. Applications now open!
            </p>
            <div class="news-meta">
              <span class="news-date">February 28, 2024</span>
              <a href="#" class="read-more">Read More</a>
            </div>
          </div>
        </article> --}}

       
      </div>

      <section class="newsletter-signup">
        <h3>{{ $news['newsletter_heading'] ?? ''}}</h3>
        <p>{{ $news['newsletter_text'] ?? ''}}</p>
        <livewire:subscriber />

       
      </section>
    </main>
@endsection