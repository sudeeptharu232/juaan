@extends('home')
@section('content')

<div id="successPage" class="min-h-screen bg-white hidden">
  <div class="success-page">
    <svg class="success-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
    </svg>
    <h1 class="success-title">Welcome to the Family!</h1>
    <p class="success-message">
      Thank you for joining the APU Alumni Nepal Chapter. We'll be in touch soon with updates and upcoming events.
    </p>
    <a href="index.html" class="success-button">Return to Homepage</a>
  </div>
</div>

<!-- Main Join Page -->
<div id="joinPage">
  <!-- Join Hero Section -->
  <section class="join-hero">
    <div class="container">
      <h1>{{ $join['hero_title']??'' }}</h1>
      <p>{{ $join['hero_subtitle'] ?? ''}}</p>
    </div>
  </section>

  <!-- Main Content -->
  <main class="join-content">
    <div class="join-grid">
      <!-- Benefits Section -->
      <div class="benefits-section">
        <h2>Why Join Us?</h2>
        <div class="benefits-list">
          @if(!empty($join['benefits']))
          @foreach ($join['benefits'] as $benefit)
          <div class="benefit-item">
            <div class="benefit-icon">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <div class="benefit-content">
              <h3>{{ $benefit['title'] ?? ''}}</h3>
              <p>{{ $benefit['description']??''}}</p>
            </div>
          </div>
          @endforeach
          @endif

        </div>
      </div>

      <!-- Form Section -->
      <div class="form-section">
        {{-- <form id="joinForm" onsubmit="handleFormSubmit(event)"> --}}
                    <livewire:join-us />
         
      </div>
    </div>
  </main>
</div>
@endsection