@extends('home')
@section('content')

  <main class="main-content">
       <section class="registration-section">
        <div class="registration-form-wrapper">
            <!-- Registration Form -->
            <div class="registration-container">
                <div class="registration-header">
                    <h2 class="registration-title">{{ $registration['title'] ?? '' }}</h2>
                    <div class="registration-note">
                       
                        {!! $registration['note'] ?? '' !!}
                    </div>
                </div>

                    <livewire:registration-form />

                
            </div>
        </div>
    </section>
    </main>

@endsection