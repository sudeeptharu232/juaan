<div>
     <form wire:submit.prevent="submit">

            <div class="form-group">
              <label class="form-label" for="name">Full Name *</label>
              <input type="text" id="name" name="name" required class="form-input" wire:model="name" />
            </div>

            <div class="form-grid">
              <div class="form-group">
                <label class="form-label" for="graduationYear">Graduation Year *</label>
                <input type="number" id="graduationYear" name="graduationYear" required min="2000" max="2030"
                  wire:model="graduationYear" class="form-input" />
              </div>

              <div class="form-group">
                <label class="form-label" for="major">Major *</label>
                <input type="text" id="major" name="major" wire:model="major" required class="form-input" />
              </div>
            </div>

            <div class="form-group">
              <label class="form-label" for="email">Email Address *</label>
              <input type="email" id="email" name="email" wire:model="email" required class="form-input" />
            </div>

            <div class="form-group">
              <label class="form-label" for="linkedin">LinkedIn Profile (Optional)</label>
              <input type="url" id="linkedin" name="linkedin" wire:model="linkedin" class="form-input"
                placeholder="https://linkedin.com/in/yourprofile" />
            </div>

            <div class="form-group">
              <label class="form-label" for="currentLocation">Current Location *</label>
              <input type="text" id="currentLocation" name="currentLocation" wire:model="currentLocation" required
                class="form-input" placeholder="City, Country" />
            </div>

            <div class="form-group">
              <label class="form-label">Areas of Interest (Select all that apply)</label>
              <div class="interests-grid">
                @php
                $options = [
                'Networking Events',
                'Mentoring New Students',
                'Cultural Programs',
                'Professional Development',
                'Community Service',
                'Event Organization'
                ];
                @endphp
                @foreach($options as $option)
                <div class="checkbox-item">
                  <input type="checkbox" id="{{ Str::slug($option) }}" value="{{ $option }}" wire:model="interests"
                    class="checkbox-input">
                  <label for="{{ Str::slug($option) }}" class="checkbox-label">{{ $option }}</label>
                </div>
                @endforeach
                {{-- <div class="checkbox-item">
                  <input type="checkbox" id="networking" name="interests" value="Networking Events"
                    class="checkbox-input">
                  <label for="networking" class="checkbox-label">Networking Events</label>
                </div>
                <div class="checkbox-item">
                  <input type="checkbox" id="mentoring" name="interests" value="Mentoring New Students"
                    class="checkbox-input">
                  <label for="mentoring" class="checkbox-label">Mentoring New Students</label>
                </div>
                <div class="checkbox-item">
                  <input type="checkbox" id="cultural" name="interests" value="Cultural Programs"
                    class="checkbox-input">
                  <label for="cultural" class="checkbox-label">Cultural Programs</label>
                </div>
                <div class="checkbox-item">
                  <input type="checkbox" id="professional" name="interests" value="Professional Development"
                    class="checkbox-input">
                  <label for="professional" class="checkbox-label">Professional Development</label>
                </div>
                <div class="checkbox-item">
                  <input type="checkbox" id="community" name="interests" value="Community Service"
                    class="checkbox-input">
                  <label for="community" class="checkbox-label">Community Service</label>
                </div>
                <div class="checkbox-item">
                  <input type="checkbox" id="organization" name="interests" value="Event Organization"
                    class="checkbox-input">
                  <label for="organization" class="checkbox-label">Event Organization</label>
                </div> --}}
              </div>
            </div>

            <button type="submit" class="submit-button">
              Join Our Community
            </button>
            @if(session()->has('success'))
          <div class="text-center" style="color: green">
            {{ session()->get('success') }}
          </div>
          @endif
          </form>
</div>
