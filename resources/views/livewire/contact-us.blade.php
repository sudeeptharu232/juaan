<form class="contact-form" id="contactForm" wire:submit.prevent="saveContact">
    <div class="form-row">
        <div class="form-group">
            <label for="name" class="form-label">Name</label>
            <input type="text" id="name" name="name" wire:model="name" class="form-input" required>
        </div>
        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" wire:model="email" class="form-input" required>
        </div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label for="phone" class="form-label">Phone Number</label>
            <input type="text" id="phone" name="phone" wire:model="phone" class="form-input" required>
        </div>
        <div class="form-group">
            <label for="subject" class="form-label">Subject</label>
            <input type="text" id="subject" name="subject" wire:model="subject" class="form-input" required>
        </div>
    </div>

    <div class="form-group">
        <label for="message" class="form-label">Message</label>
        <textarea id="message" name="message" wire:model="message" class="form-textarea" rows="5" required></textarea>
    </div>
    <button type="submit" class="submit-btn">
        <i class="fas fa-paper-plane"></i>
        Send Message
    </button>
    @if(session()->has('message'))
    <div class="text-center" style="color: green">
        {{ session()->get('message') }}
    </div>
    @endif
</form>