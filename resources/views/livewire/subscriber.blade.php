<div>
     <form class="newsletter-form" wire:submit.prevent="submit">
          <input 
            type="email" 
            placeholder="Enter your email address" 
            class="newsletter-input"
            wire:model="email"
            required
          />
          <button type="submit" class="newsletter-button">Subscribe</button>

          
        </form>
                  @error('email') <span class="text-red-600" style="color: red;">{{ $message }}</span> @enderror

         @if(session()->has('message'))
          <div class="text-center" style="color: green">
            {{ session()->get('message') }}
          </div>
          @endif
</div>
