@extends('home')
@section('content')

   <main class="about-us-main">

    <!-- Documents Content Section -->
    <section class="documents-content">
        
      <div class="container">
        <div class="documents-layout">
          
          <!-- Recent Documents Sidebar -->
          <aside class="recent-documents">
            <div class="sidebar-header">
              <h2 class="sidebar-title">{{ $documents['hero_title'] }}</h2>
              <a href="#all-documents" class="view-all-link">View all</a>
            </div>
            
            <div class="recent-list">
              @if(!empty($latestDocuments))
              @foreach ($latestDocuments as $document)
                
              <article class="recent-item">
                <div class="document-icon">
                  <i class="fas fa-file-pdf"></i>
                </div>
                <div class="document-info">
                  <h3 class="document-title">{{ $document['title'] }}</h3>
                  <time class="document-date" datetime="2021-09-04">{{ \Carbon\Carbon::parse($document['date'])->format('F d, Y') }}</time>
                </div>
              </article>
              @endforeach
                
              @endif

            
            </div>
          </aside>

          <!-- Main Documents List -->
          <main class="documents-list">
            <header class="list-header">
              <h2 class="list-title">{{ $documents['hero_title'] }}</h2>
              <p class="list-description">{{ $documents['hero_subtitle'] }}</p>
            </header>

            <div class="documents-grid">
              @if(!empty($documents['documents']))
                @foreach ($documents['documents'] as $document)
                <article class="document-card">
                  <div class="card-header">
                    <span class="document-number">1</span>
                    <div class="document-type">
                      <i class="fas fa-file-alt"></i>
                      <span>{{ $document['type'] }}</span>
                    </div>
                  </div>
                  <div class="card-content">
                    <h3 class="card-title">{{ $document['title'] }}</h3>
                    <p class="card-subtitle">{{ $document['subtitle'] }}</p>
                    <div class="card-meta">
                      <span class="file-size">{{ $document['file_size'] }}</span>
                      <span class="file-type">{{ $document['file_type'] }}</span>
                    </div>
                  </div>
                  <div class="card-actions">
                    <button class="download-btn primary">
                      <i class="fas fa-download"></i>
                      Download
                    </button>
                    <button class="preview-btn">
                      <i class="fas fa-eye"></i>
                      Preview
                    </button>
                  </div>
                </article>
                  
                @endforeach
              @endif
              

             
             

              

             

             

            </div>

            <!-- Load More Section -->
            <div class="load-more-section">
              <button class="load-more-btn">
                <i class="fas fa-plus-circle"></i>
                Load More Documents
              </button>
            </div>
          </main>

        </div>
      </div>
    </section>
    
  </main>

@endsection