@extends('home')

@section('content')


      <main class="about-us-main">
    <!-- Hero Section -->
      <!-- <span class="section-header"></span>
      <header class="section-header">
              <h2 class="section-title">About JUAAN</h2>
              <div class="section-divider"></div>
          </header> -->
    
    <!-- Content Section -->
    <section class="content-section">
      
      <div class="container">
          
        <article class="about-content">
          
          <header class="content-header">
            <h2 class="about-section-title">{{ $about['banner_title'] ?? '' }}</h2>
          </header>
          
          <div class="content-body">
            <p class="content-paragraph">
             
                {!! $about['about_content'] ?? '' !!}
            </p>
            
          
          </div>
        </article>
      </div>
    </section>
  </main>
@endsection