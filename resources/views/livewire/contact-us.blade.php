 <form class="contact-form" wire:submit.prevent="saveContact">
                    <div class="input-group">
                        <label for="name"><i class="fas fa-user"></i> Your Name</label>
                        <input class="input-contact" type="text" id="name"  wire:model="name" name="name" required />
                    </div>
                    <div class="input-group">
                        <label for="email"><i class="fas fa-envelope"></i> Your Email</label>
                        <input class="input-contact" type="email" id="email"  wire:model="email" name="email" required />
                    </div>
                    <div class="input-group">
                        <label for="message"><i class="fas fa-comment-dots"></i> Your Message</label>
                        <textarea id="message" name="message" rows="5"  wire:model="message" required></textarea>
                    </div>
                    <button type="submit">Send Message</button>
          @if(session()->has('message'))
          <div class="text-center" style="color: green">
            {{ session()->get('message') }}
          </div>
          @endif
        </form>