@extends('home')
@section('content')

 <section class="alumni-hero">
      <div class="container">
        <h1>{{ $alumni['hero_title'] ?? ''}}</h1>
        <p>{{ $alumni['hero_title'] ?? ''}}</p>
      </div>
    </section>

    <main class="alumni-content">
      <div class="alumni-grid">
        @if(!empty($alumni['alumni']))
        @foreach ($alumni['alumni'] as $alumnies)
          <article class="alumni-card">
          <img 
            src="{{ asset('storage/'.$alumnies['image']) }}" 
                onerror="this.onerror=null; this.src='{{ asset('storage/fallback.png') }}';"
            
            alt="{{ $alumnies['name'] ?? ''}}"
            class="alumni-image"
          />
          <div class="alumni-body">
            <span class="alumni-badge entrepreneur">{{ $alumnies['badge']  ?? ''}}</span>
            <h2 class="alumni-name">{{ $alumnies['name'] ?? ''}}</h2>
            <p class="alumni-title">{{ $alumnies['title'] ?? ''}}</p>
            <p class="alumni-story">
              {!! $alumnies['story']  ?? ''!!}
            </p>
            <div class="alumni-achievements">
              <h4>Key Achievements</h4>
             {!! $alumnies['achievements']  ?? ''!!}
            </div>
            <div class="alumni-meta">
              <span class="alumni-graduation">{{ $alumnies['graduation'] ?? '' }}</span>
              <a href="{{ $alumnies['connect_link'] ?? '' }}" class="connect-link">Connect</a>
            </div>
          </div>
        </article>
        @endforeach
        @endif
        
      </div>

      <section class="nomination-section">
        <h3>{{ $alumni['nomination_heading'] ?? ''}}</h3>
        <p>{{ $alumni['nomination_text'] ?? ''}}</p>
        <a href="{{ $alumni['nomination_link'] ?? ''}}" class="nomination-button" onclick="handleNomination()">Submit Nomination</a>
      </section>
    </main>
@endsection