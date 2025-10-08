@extends('home')
@section('content')

 <main class="main-content">
        <div class="login-container">
            <div class="login-form-wrapper">
                <form class="login-form" id="loginForm" novalidate>
                    <h2 class="form-title">LOGIN</h2>
                    
                    <!-- Email Field -->
                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-input" 
                            required
                            autocomplete="email"
                        >
                        <div class="error-message" id="emailError"></div>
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
                                autocomplete="current-password"
                            >
                            <button type="button" class="password-toggle" id="passwordToggle">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="error-message" id="passwordError"></div>
                    </div>

                    <!-- Remember Me -->
                    <div class="form-group checkbox-group">
                        <label class="checkbox-label">
                            <input type="checkbox" id="rememberMe" name="rememberMe" class="checkbox-input">
                            <span class="checkbox-custom"></span>
                            Remember Me
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="login-btn" id="loginBtn">
                        <span class="btn-text">Login</span>
                        <div class="btn-loader" id="btnLoader">
                            <i class="fas fa-spinner fa-spin"></i>
                        </div>
                    </button>

                    <!-- Sign Up Link -->
                    <div class="signup-link">
                        Don't have an account? <a href="member-registration.php" id="signUpLink">Sign Up Now</a>
                    </div>
                </form>
            </div>
        </div>
    </main>

@endsection