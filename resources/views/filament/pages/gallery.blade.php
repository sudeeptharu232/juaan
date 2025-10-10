@extends('home')
@section('content')
  <main class="gallery-main">
    
    <!-- Gallery Content Section -->
    <section class="gallery-content">
      <div class="container">
        <!-- Section Header -->
        <header class="section-header">
          <!-- <span class="section-label">GALLERY</span> -->
          <h2 class="section-title">{{ $galleries['title'] ?? ''}}</h2>
          <div class="section-divider"></div>
        </header>

        <!-- Image Grid -->
        <div class="gallery-grid">
            @if(!empty($images ))
            @foreach ($images as $image)
                
            <div class="gallery-item">
                {{-- <img src="{{ ("storage/".$image['image']) }}" alt="{{ $image['alt'] }}" class="hero-image"> --}}
                 <img class="hero-image"
                            src="{{ !empty($image['image']) ? asset('storage/' . $image['image']) : asset('frontend/assets/images/juaan-logo.jpg') }}"
                            alt="JUAAN Members Group Photo"
                            onerror="this.src='{{ asset('frontend/assets/images/juaan-logo.jpg') }}';">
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
@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    let offset = 8; // first 8 images already loaded
    const loadMoreBtn = document.querySelector(".load-more-btn");
    const galleryGrid = document.querySelector(".gallery-grid");

    loadMoreBtn.addEventListener("click", function() {
        loadMoreBtn.disabled = true;
        loadMoreBtn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Loading...`;

        fetch(`/gallery/load-more?offset=${offset}`)
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                if (data.images && data.images.length > 0) {
                    data.images.forEach(image => {
                        const card = `
                        <div class="gallery-item">
                            <img src="/storage/${image.image}" alt="${image.alt}" class="hero-image">
                            <div class="gallery-overlay">
                                <i class="fas fa-search-plus"></i>
                            </div>
                        </div>`;
                        galleryGrid.insertAdjacentHTML('beforeend', card);
                    });

                    offset += data.images.length;
                    loadMoreBtn.disabled = false;
                    loadMoreBtn.innerHTML = `<i class="fas fa-images"></i> Load More Images`;
                } else {
                    loadMoreBtn.textContent = "No more images";
                    loadMoreBtn.disabled = true;
                }
            })
            .catch(err => {
                console.error(err);
                loadMoreBtn.disabled = false;
                loadMoreBtn.innerHTML = `<i class="fas fa-images"></i> Load More Images`;
            });
    });
});
</script>
@endsection

@endsection