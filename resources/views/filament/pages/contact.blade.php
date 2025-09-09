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
                    1234 Main St, City Name, Country
                </div>
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <span>Email:</span>
                    contact@example.com
                </div>
                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <span>Phone:</span>
                    +123 456 7890
                </div>
            </div>
            <div class="divider-border"></div>
            <div class="form-section">
                <h2>Contact Us</h2>
                <form class="contact-form">
                    <div class="input-group">
                        <label for="name"><i class="fas fa-user"></i> Your Name</label>
                        <input class="input-contact" type="text" id="name" name="name" required />
                    </div>
                    <div class="input-group">
                        <label for="email"><i class="fas fa-envelope"></i> Your Email</label>
                        <input class="input-contact" type="email" id="email" name="email" required />
                    </div>
                    <div class="input-group">
                        <label for="message"><i class="fas fa-comment-dots"></i> Your Message</label>
                        <textarea id="message" name="message" rows="5" required></textarea>
                    </div>
                    <button type="submit">Send Message</button>
                </form>
            </div>
        </div>
    </div>


  </main>
@endsection