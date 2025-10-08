@extends('home')
@section('content')
  <main class="gallery-main">
    
    <!-- Gallery Content Section -->
    <section class="gallery-content">
      <div class="container">
        <!-- Section Header -->
        <header class="section-header">
          <!-- <span class="section-label">GALLERY</span> -->
          <h2 class="section-title">{{ $galleries['title'] }}</h2>
          <div class="section-divider"></div>
        </header>

        <!-- Image Grid -->
        <div class="gallery-grid">
            @if(!empty($galleries['images'] ))
            @foreach ($galleries['images'] as $image)
                
            <div class="gallery-item">
                <img src="{{ ("storage/".$image['image']) }}" alt="{{ $image['alt'] }}" class="hero-image">
                <div class="gallery-overlay">
                    <i class="fas fa-search-plus"></i>
                </div>
            </div>
            @endforeach
                
            @endif
                
            </div>

        <!-- Load More Button -->
        <div class="load-more-section">
          <button class="load-more-btn">
            <i class="fas fa-images"></i>
            Load More Images
          </button>
        </div>
      </div>
    </section>
    
  </main>

@endsection