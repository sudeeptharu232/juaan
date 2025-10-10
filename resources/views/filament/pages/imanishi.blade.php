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
              <h2 class="sidebar-title">{{ $documents['hero_title'] ?? ''}}</h2>
              {{-- <a href="#all-documents" class="view-all-link">View all</a> --}}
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
              <h2 class="list-title">{{ $documents['hero_title'] ?? ''}}</h2>
              <p class="list-description">{{ $documents['hero_subtitle'] ?? ''}}</p>
            </header>

            <div class="documents-grid">
              @if(!empty($imanishiList))
                @foreach ($imanishiList as $document)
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
                    <a href="{{ asset('storage/'.$document['file']) }}" class="download-btn primary" download>
                  <i class="fas fa-download"></i>
                  Download
                </a>
                <!-- Preview Button -->
                <button class="preview-btn" onclick="openPreview('{{ asset('storage/'.$document['file']) }}')">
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
     <!-- Preview Modal -->
  <div id="previewModal" class="preview-modal" style="display:none;">
    <div class="preview-content">
      <span class="close-btn" onclick="closePreview()">&times;</span>
      <iframe id="previewFrame" src="" frameborder="0" width="100%" height="600px"></iframe>
    </div>
  </div>

  <style>
    .preview-modal {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.7);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 1000;
    }

    .preview-content {
      background: white;
      width: 80%;
      max-width: 900px;
      border-radius: 10px;
      overflow: hidden;
      position: relative;
    }

    .close-btn {
      position: absolute;
      top: 10px;
      right: 15px;
      font-size: 28px;
      cursor: pointer;
    }
  </style>
  </main>
@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    let offset = 3; // first 3 documents already loaded
    const loadMoreBtn = document.querySelector(".load-more-btn");
    const documentsGrid = document.querySelector(".documents-grid");

    loadMoreBtn.addEventListener("click", function() {
        loadMoreBtn.disabled = true;
        loadMoreBtn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Loading...`;

        fetch(`/imanishi/load-more?offset=${offset}`)
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                if (data.documents && data.documents.length > 0) {
                    data.documents.forEach(doc => {
                        const card = `
                        <article class="document-card">
                            <div class="card-header">
                                <span class="document-number">${offset + 1}</span>
                                <div class="document-type">
                                    <i class="fas fa-file-alt"></i>
                                    <span>${doc.file_type}</span>
                                </div>
                            </div>
                            <div class="card-content">
                                <h3 class="card-title">${doc.title}</h3>
                                <p class="card-subtitle">${doc.subtitle}</p>
                                <div class="card-meta">
                                    <span class="file-size">${doc.file_size}</span>
                                    <span class="file-type">${doc.file_type}</span>
                                </div>
                            </div>
                            <div class="card-actions">
                                <a href="/storage/${doc.file}" class="download-btn primary" download>
                                    <i class="fas fa-download"></i> Download
                                </a>
                                <button class="preview-btn" onclick="openPreview('/storage/${doc.file}')">
                                    <i class="fas fa-eye"></i> Preview
                                </button>
                            </div>
                        </article>`;
                        documentsGrid.insertAdjacentHTML('beforeend', card);
                        offset++;
                    });

                    loadMoreBtn.disabled = false;
                    loadMoreBtn.innerHTML = `<i class="fas fa-plus-circle"></i> Load More Documents`;
                } else {
                    loadMoreBtn.textContent = "No more documents";
                    loadMoreBtn.disabled = true;
                }
            })
            .catch(err => {
                console.error(err);
                loadMoreBtn.disabled = false;
                loadMoreBtn.innerHTML = `<i class="fas fa-plus-circle"></i> Load More Documents`;
            });
    });
});

function openPreview(fileUrl) {
    const modal = document.getElementById('previewModal');
    const frame = document.getElementById('previewFrame');
    frame.src = fileUrl;
    modal.style.display = 'flex';
  }

  function closePreview() {
    const modal = document.getElementById('previewModal');
    const frame = document.getElementById('previewFrame');
    frame.src = '';
    modal.style.display = 'none';
  }

  // Optional: Close modal on background click
  window.onclick = function(event) {
    const modal = document.getElementById('previewModal');
    if (event.target === modal) {
      closePreview();
    }
  }
</script>
@endsection

@endsection