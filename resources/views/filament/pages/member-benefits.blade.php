@extends('home')

@section('content')
<main class="benefits-main">

    <!-- Benefits Overview Section -->
    <section class="benefits-overview">
        <div class="container">
            <div class="section-header">
                <span class="section-header"></span>
                <h2 class="section-title">{{ $benefits['section_title'] ?? ''}}</h2>
                <p class="section-description">
                    {{$benefits['section_description'] ?? ''}}
                </p>
                <div class="section-divider"></div>
            </div>

            <!-- Benefits Grid -->
            <div class="benefits-grid">
                <!-- Benefit 1: Daraz -->
                @if(!empty($benefits['benefits']))
                @foreach ($benefits['benefits'] as $benefit)

                <div class="benefit-card">
                    <div class="company-header">
                        <div class="company-logo">
                            <img src="{{ asset('storage/'.$benefit['logo']) }}" alt="Kumo Labs Logo">
                        </div>
                        <div class="company-info">
                            <h3 class="company-name">{{ $benefit['company_name'] ?? '' }}</h3>
                            <p class="company-type">{{ $benefit['company_type'] ?? '' }}</p>
                        </div>
                    </div>
                    <div class="benefit-content">
                        <h4 class="benefit-name">{{ $benefit['benefit_title'] ?? '' }}</h4>
                        <div class="benefit-details">
                            <div class="benefit-item">
                                <i class="fas fa-percentage"></i>
                                <span>{{ $benefit['benefit_details'] ?? '' }}</span>
                            </div>
                        </div>
                        <div class="benefit-code">
                            <span class="code-label">{{ $benefit['code_label'] ?? '' }}</span>
                            <span class="code-value">{{ $benefit['code_value'] ?? '' }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
                @endif
            </div>

                <div class="how-to-use">
                    <h3 class="how-to-title">{{ $benefits['second_title'] ?? ''}}</h3>
                    <div class="steps-grid">
                        @if(!empty($benefits['steps']))
                        @foreach ($benefits['steps'] as $step)
                            
                        <div class="step-item">
                            <div class="step-number">{{ $step['step_number'] }}</div>
                            <h4>{{ $step['title'] }}</h4>
                            <p>{{ $step['description'] }}</p>
                        </div>
                        @endforeach
                            
                        @endif
                     
                    </div>
                </div>


                <!-- Terms and Conditions -->
                <div class="terms-section">
                    <h3 class="terms-title">Terms & Conditions</h3>
                    <div class="terms-content">
                        <ul class="terms-list">
                            @if(!empty($terms))
                            @foreach ($terms as $term)
                                <li>{{ $term['term'] }}</li>
                            @endforeach
                                
                            @endif
                            {{-- <li>Benefits are exclusive to active JUAAN members only</li>
                            <li>Membership verification may be required at the time of purchase</li>
                            <li>Discounts cannot be combined with other promotional offers</li>
                            <li>Benefits are subject to change without prior notice</li>
                            <li>Some restrictions may apply for certain products or services</li>
                            <li>Contact JUAAN office for any queries regarding member benefits</li> --}}
                        </ul>
                    </div>
                </div>
            </div>
    </section>
</main>

@endsection