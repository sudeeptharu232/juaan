<form class="single-page-form" wire:submit.prevent="submit">

    <!-- Membership Type Selection -->
    <div class="membership-type-section">
        <div class="membership-options">
            <label class="membership-option">
                <input type="radio" wire:model="membershipType" value="general" required>
                <span class="radio-custom"></span>
                <span class="option-text">General Member</span>
            </label>
            <label class="membership-option">
                <input type="radio" wire:model="membershipType" value="life" required>
                <span class="radio-custom"></span>
                <span class="option-text">Life Member</span>
            </label>
            <label class="membership-option">
                <input type="radio" wire:model="membersmembershipTypehip_type" value="associate" required>
                <span class="radio-custom"></span>
                <span class="option-text">Associate Member</span>
            </label>
        </div>
        @error('membershipType')
            <span class="text-red-600 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <!-- Privacy Notice -->
    <div class="privacy-notice">
        <p>Please select "Private", if you don't like to disclose any information below at the website.</p>
    </div>

    <!-- Form Fields Grid -->
    <div class="form-fields-grid">

        <!-- Fullname -->
        <div class="field-group">
            <label class="field-label">Fullname</label>
            <div class="field-with-privacy">
                <input type="text" wire:model="fullname" class="form-field" placeholder="Full Name" required>
                <label class="privacy-checkbox">
                    <input type="checkbox" wire:model="fullname_private">
                    <span class="checkbox-custom"></span>
                    <span class="privacy-text">Private</span>
                </label>
            </div>
            @error('fullname') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Date of Birth -->
        <div class="field-group">
            <label class="field-label">Date of birth</label>
            <div class="field-with-privacy">
                <input type="date" wire:model="dateOfBirth" class="form-field" required>
                <label class="privacy-checkbox">
                    <input type="checkbox" wire:model="dateOfBirth_private">
                    <span class="checkbox-custom"></span>
                    <span class="privacy-text">Private</span>
                </label>
            </div>
            @error('dateOfBirth') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Graduated From -->
        <div class="field-group">
            <label class="field-label">Graduated from</label>
            <div class="field-with-privacy">
                <input type="text" wire:model="graduatedFrom" class="form-field" placeholder="Institute graduated from" required>
                <label class="privacy-checkbox">
                    <input type="checkbox" wire:model="graduatedFrom_private">
                    <span class="checkbox-custom"></span>
                    <span class="privacy-text">Private</span>
                </label>
            </div>
            @error('graduatedFrom') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Duration of Study -->
        <div class="field-group">
            <label class="field-label">Duration of Study</label>
            <div class="field-with-privacy">
                <input type="text" wire:model="durationOfStudy" class="form-field" placeholder="No. of years" required>
                <label class="privacy-checkbox">
                    <input type="checkbox" wire:model="durationOfStudy_private">
                    <span class="checkbox-custom"></span>
                    <span class="privacy-text">Private</span>
                </label>
            </div>
            @error('durationOfStudy') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Field of Study -->
        <div class="field-group">
            <label class="field-label">Field of Study</label>
            <div class="field-with-privacy">
                <input type="text" wire:model="fieldOfStudy" class="form-field" placeholder="Field of Study" required>
                <label class="privacy-checkbox">
                    <input type="checkbox" wire:model="fieldOfStudy_private">
                    <span class="checkbox-custom"></span>
                    <span class="privacy-text">Private</span>
                </label>
            </div>
            @error('fieldOfStudy') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Degree Obtained -->
        <div class="field-group">
            <label class="field-label">Degree obtained</label>
            <div class="field-with-privacy">
                <input type="text" wire:model="degreeObtained" class="form-field" placeholder="Degree obtained" required>
                <label class="privacy-checkbox">
                    <input type="checkbox" wire:model="degreeObtained_private">
                    <span class="checkbox-custom"></span>
                    <span class="privacy-text">Private</span>
                </label>
            </div>
            @error('degreeObtained') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Scholarship -->
        <div class="field-group">
            <label class="field-label">Types of scholarship</label>
            <div class="field-with-privacy">
                <select wire:model="scholarship" class="form-field" required>
                    <option value="">Select scholarship type</option>
                    <option value="mext">MEXT Scholarship</option>
                    <option value="jasso">JASSO Scholarship</option>
                    <option value="university">University Scholarship</option>
                    <option value="private">Private Scholarship</option>
                    <option value="self-funded">Self-funded</option>
                    <option value="other">Other</option>
                </select>
                <label class="privacy-checkbox">
                    <input type="checkbox" wire:model="scholarship_private">
                    <span class="checkbox-custom"></span>
                    <span class="privacy-text">Private</span>
                </label>
            </div>
            @error('scholarship') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Address -->
        <div class="field-group">
            <label class="field-label">Address</label>
            <div class="field-with-privacy">
                <input type="text" wire:model="address" class="form-field" placeholder="Current Address" required>
                <label class="privacy-checkbox">
                    <input type="checkbox" wire:model="address_private">
                    <span class="checkbox-custom"></span>
                    <span class="privacy-text">Private</span>
                </label>
            </div>
            @error('address') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Email -->
        <div class="field-group">
            <label class="field-label">Email Address</label>
            <div class="field-with-privacy">
                <input type="email" wire:model="email" class="form-field" placeholder="Email Address" required>
                <label class="privacy-checkbox">
                    <input type="checkbox" wire:model="email_private">
                    <span class="checkbox-custom"></span>
                    <span class="privacy-text">Private</span>
                </label>
            </div>
            @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Phone -->
        <div class="field-group">
            <label class="field-label">Phone Number</label>
            <div class="field-with-privacy">
                <input type="tel" wire:model="phone" class="form-field" placeholder="Phone Number" required>
                <label class="privacy-checkbox">
                    <input type="checkbox" wire:model="phone_private">
                    <span class="checkbox-custom"></span>
                    <span class="privacy-text">Private</span>
                </label>
            </div>
            @error('phone') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Occupation -->
        <div class="field-group">
            <label class="field-label">Current Occupation</label>
            <div class="field-with-privacy">
                <input type="text" wire:model="occupation" class="form-field" placeholder="Current Occupation">
                <label class="privacy-checkbox">
                    <input type="checkbox" wire:model="occupation_private">
                    <span class="checkbox-custom"></span>
                    <span class="privacy-text">Private</span>
                </label>
            </div>
            @error('occupation') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Organization -->
        <div class="field-group">
            <label class="field-label">Organization</label>
            <div class="field-with-privacy">
                <input type="text" wire:model="organization" class="form-field" placeholder="Current Organization">
                <label class="privacy-checkbox">
                    <input type="checkbox" wire:model="organization_private">
                    <span class="checkbox-custom"></span>
                    <span class="privacy-text">Private</span>
                </label>
            </div>
            @error('organization') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Profile Image -->
        <div class="field-group">
            <label class="field-label">Profile Image</label>
            <div class="field-with-privacy">
                <input type="file" wire:model="image" class="form-field">
                <label class="privacy-checkbox">
                    <input type="checkbox" wire:model="image_private">
                    <span class="checkbox-custom"></span>
                    <span class="privacy-text">Private</span>
                </label>
            </div>
            @error('image') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Documents -->
        <div class="field-group">
            <label class="field-label">Upload Documents</label>
            <div class="field-with-privacy">
                <input type="file" wire:model="document" class="form-field">
                <label class="privacy-checkbox">
                    <input type="checkbox" wire:model="document_private">
                    <span class="checkbox-custom"></span>
                    <span class="privacy-text">Private</span>
                </label>
            </div>
            @error('document') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>
    </div>

    <!-- Terms -->
    <div class="terms-section">
        <label class="terms-checkbox">
            <input type="checkbox" wire:model="agreeTerms" required>
            <span class="checkbox-custom"></span>
            <span class="terms-text">I agree to the
                <a href="#" target="_blank">Terms and Conditions</a> and
                <a href="#" target="_blank">Privacy Policy</a>
            </span>
        </label>
        @error('agreeTerms') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
    </div>

    <!-- Submit -->
    <div class="submit-section">
        <button type="submit" class="submit-btn" wire:loading.attr="disabled">
            <i class="fas fa-paper-plane"></i>
            Submit Registration
        </button>
    </div>

    <!-- Success Message -->
    @if(session()->has('success'))
        <div class="text-center text-green-600 mt-2" style="color: green">
            {{ session()->get('success') }}
        </div>
    @endif

</form>
