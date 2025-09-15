@extends('home')

@section('content')

 <main id="primary" class="site-main">
    <div class="contact-container">
        <div class="contact-box">
            <div class="info-section">
                <h2>Get in Touch</h2>
                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Address:</span>
                    {{ $contact['address'] ?? '' }}
                </div>
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <span>Email:</span>
                    <ul style="">
                   @if(!empty($contact['emails']))
                        @foreach ($contact['emails'] as $email)
                            <li>
                                    {{ $email['email'] ??'' }}
                            </li>
                        @endforeach

                   @endif
                    </ul>
                </div>
                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <span>Phone:</span>
                    <ul>
                     @if(!empty($contact['phones']))
                        @foreach ($contact['phones'] as $email)
                            <li>
                                    {{ $email['number'] }}
                            </li>
                        @endforeach

                   @endif
                   </ul>
                </div>
                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <span>Location:</span>
                    <div style="position:relative; padding-bottom:56.25%; height:0; overflow:hidden;">

                   {!! $settings['map'] ?? '' !!}
                    </div>
                </div>
            </div>
            <div class="divider-border"></div>
            <div class="form-section">
                <h2>Contact Us</h2>
                    <livewire:contact-us />
                
            </div>
        </div>
    </div>


  </main>
@endsection