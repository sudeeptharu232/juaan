<form class="space-y-6" wire:submit.prevent="saveContact">

          <div class="form-group">
            <label for="name" class="form-label">Full Name *</label>
            <input type="text" id="name" name="name" class="form-input" wire:model="name" required>
          </div>

          <div class="form-group">
            <label for="email" class="form-label">Email Address *</label>
            <input type="email" id="email" name="email" class="form-input" wire:model="email" required>
          </div>

          <div class="form-group">
            <label for="phone" class="form-label">Phone Number</label>
            <input type="tel" id="phone" name="phone" class="form-input" wire:model="phone">
          </div>

          <div class="form-group">
            <label for="subject" class="form-label">Subject *</label>
            <select id="subject" name="subject" wire:model="subject" class="form-select" required>
              <option value="">Select a subject</option>
              <option value="general">General Inquiry</option>
              <option value="membership">Membership</option>
              <option value="events">Events</option>
              <option value="partnership">Partnership</option>
              <option value="support">Technical Support</option>
              <option value="other">Other</option>
            </select>
          </div>

          <div class="form-group">
            <label for="message" class="form-label">Message *</label>
            <textarea id="message" name="message" wire:model="message" class="form-textarea"
              placeholder="Please provide details about your inquiry..." required></textarea>
          </div>

          <button type="submit" class="form-button">Send Message</button>
          @if(session()->has('message'))
          <div class="text-center" style="color: green">
            {{ session()->get('message') }}
          </div>
          @endif
        </form>