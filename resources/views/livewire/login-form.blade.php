 <form class="login-form" id="loginForm" wire:submit.prevent="login" >
                    @csrf
                    <h2 class="form-title">LOGIN</h2>
                     @if ($errorMessage)
            <div class="alert alert-danger" style="color: #b30000; margin-bottom: 10px;">
                {{ $errorMessage }}
            </div>
        @endif
                    <!-- Email Field -->
                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-input" 
                            required
                            wire:model.lazy="email"
                            autocomplete="email"
                        >
                        @error('email')
                <span class="error-message" style="color:red;">{{ $message }}</span>
            @enderror
                    </div>

                    <!-- Password Field -->
                    <div class="form-group">
                        <div class="password-header">
                            <label for="password" class="form-label">Password</label>
                            <a href="#" class="forgot-password" id="forgotPassword">Forgot Password?</a>
                        </div>
                        <div class="password-input-wrapper">
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                class="form-input" 
                                required
                                                wire:model.lazy="password"

                                class="form-input @error('password') is-invalid @enderror"
                                autocomplete="current-password"
                            >
                          <button type="button" id="passwordToggle" class="password-toggle"
                    style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer;">
                    <i id="toggleIcon" class="fas fa-eye"></i>
                </button>
                        </div>
                        <div class="error-message" id="passwordError"></div>
                    </div>

                    <!-- Remember Me -->
                    {{-- <div class="form-group checkbox-group">
                        <label class="checkbox-label">
                            <input type="checkbox" id="rememberMe" name="rememberMe" class="checkbox-input">
                            <span class="checkbox-custom"></span>
                            Remember Me
                        </label>
                    </div> --}}

                    <!-- Submit Button -->
                    {{-- <button type="submit" class="login-btn" id="loginBtn">
                        <span class="btn-text">Login</span>
                        <div class="btn-loader" id="btnLoader">
                            <i class="fas fa-spinner fa-spin"></i>
                        </div>
                    </button> --}}
                      <button type="submit" class="login-btn" wire:loading.attr="disabled">
            <span  class="btn-text" wire:loading.remove>Login</span>
            <span wire:loading>Loading...</span>
        </button>

                    <!-- Sign Up Link -->
                    <div class="signup-link">
                        Don't have an account? <a href="{{ asset('member-registration') }}" id="signUpLink">Sign Up Now</a>
                    </div>
                </form>
                @push('login')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const passwordField = document.getElementById('password');
        const toggleButton = document.getElementById('passwordToggle');
        const toggleIcon = document.getElementById('toggleIcon');

        if (toggleButton && passwordField) {
            toggleButton.addEventListener('click', () => {
                const isPassword = passwordField.getAttribute('type') === 'password';
                passwordField.setAttribute('type', isPassword ? 'text' : 'password');
                toggleIcon.classList.toggle('fa-eye');
                toggleIcon.classList.toggle('fa-eye-slash');
            });
        }
    });
</script>
@endpush