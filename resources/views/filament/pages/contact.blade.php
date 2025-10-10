@extends('home')

@section('content')

  <main class="about-us-main">
        <!-- Contact Section -->
        <section class = "contact-section">
            <header class="section-header">
                <h2 class="section-title">{{ $contact['hero_title'] ?? ''}}</h2>
                <div class="section-divider"></div>
            </header>
            <div class = "container">
                <!-- Contact Cards Row -->
                <div class="contact-cards">
                        <!-- Phone Card -->
                        <div class="contact-card">
                            <div class="contact-card-content">
                                <h3 class="contact-card-title"><i class="fas fa-phone"></i>Phone</h3>
                                @if (!empty($contact['phones']))
                                    @foreach ($contact['phones'] as $number)
                                        <p>{{ $number['number'] }}</p>
                                    @endforeach
                                @endif
                                <p class="contact-card-text">+977-1-4256209</p>
                                <a href="tel:+97714123456" class="card-link">Call Now</a>
                            </div>
                        </div>

                        <!-- Email Card -->
                        <div class="contact-card">
                            <div class="contact-card-content">
                                <h3 class="contact-card-title"><i class="fas fa-envelope"></i>Email</h3>
                                @if (!empty($contact['emails']))
                                    @foreach ($contact['emails'] as $number)
                                        <p>{{ $number['email'] }}</p>
                                    @endforeach
                                @endif
                                <a href="mailto:info@juaan.org.np" class="card-link">Send Email</a>
                            </div>
                        </div>

                        <!-- Address Card -->
                        <div class="contact-card">
                            <div class="contact-card-content">
                                <h3 class="card-title"><i class="fas fa-map-marker-alt"></i>Address</h3>
                                <p class="card-text">{{$contact['address']}}
                                </p>
                                <!-- <p class="card-text">C/o Ava International Pvt. Ltd.</p>
                                <p class="card-text">Maitighar, Kathmandu, Nepal</p>  -->
                                <a href="#map" class="card-link">View on Map</a>
                            </div>
                        </div>
                </div>

                <div class="visual-row">
                    <!-- Quick Contact -->
                    <div class="quick-contact">
                        <div class="form-container">
                            <h3 class="form-title">Quick Message</h3>
                            <p class="form-description">Send us a quick message and we'll get back to you soon.</p>
                            
                    <livewire:contact-us />
                           
                        </div>
                    </div>
                    
                    <!-- Google Map -->
                    <div class="map-container" id="map">
                        <div class="map-header">
                            <h3 class="map-title">Find Us Here</h3>
                            <p class="map-description">Our office location in Kathmandu, Nepal</p>
                        </div>
                        <div class="map-wrapper">
                          {!! $contact['map_text'] !!}
                            <div class="map-overlay">
                                <button class="map-button" onclick="openInGoogleMaps()">
                                    <i class="fas fa-external-link-alt"></i>
                                    Open in Google Maps
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Visual Content Row -->
            
        </section>

    </main>
@endsection