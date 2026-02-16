<!DOCTYPE html>
<html lang="en">
<?php
include("head.php")
?>
<body>
   
    <?php

    include('header2.php')
    ?>
        <!-- Right Forms Panel -->
        <div class="forms-panel">
            <div class="forms-container">
                <!-- Form Toggle -->
                <div class="form-toggle">
                    <div class="toggle-bg" id="toggleBg"></div>
                    <div class="toggle-btn active" id="loginToggle">Log In</div>
                    <div class="toggle-btn" id="signupToggle">Sign Up</div>
                </div>
                
                <!-- Login Form -->
                <form class="form active" id="loginForm">
                    <h2 class="form-title">Welcome Back</h2>
                    <p class="form-subtitle">Sign in to your Cherishx account to manage your bookings and special celebrations.</p>
                    
                    <div class="form-group">
                        <label class="form-label" for="loginEmail">Email Address</label>
                        <div class="input-with-icon">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" id="loginEmail" class="form-input" placeholder="Enter your email" required>
                        </div>
                        <div class="error-message" id="loginEmailError">Please enter a valid email address</div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="loginPassword">Password</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" id="loginPassword" class="form-input" placeholder="Enter your password" required>
                            <i class="fas fa-eye password-toggle" id="toggleLoginPassword"></i>
                        </div>
                        <div class="error-message" id="loginPasswordError">Password must be at least 6 characters</div>
                    </div>
                    
                    <div class="remember-forgot">
                        <div class="checkbox-container">
                            <input type="checkbox" id="rememberMe">
                            <label for="rememberMe">Remember me</label>
                        </div>
                        <a href="#" class="forgot-link">Forgot Password?</a>
                    </div>
                    
                    <button type="submit" class="submit-btn">Log In</button>
                    
                    <div class="divider">
                        <span>Or continue with</span>
                    </div>
                    
                    <div class="social-login">
                        <button type="button" class="social-btn google">
                            <i class="fab fa-google"></i> Google
                        </button>
                        <button type="button" class="social-btn facebook">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </button>
                    </div>
                    
                    <div class="form-footer">
                        Don't have an account? <a href="#" id="switchToSignup">Sign up here</a>
                    </div>
                </form>
                
                <!-- Signup Form -->
                <form class="form" id="signupForm">
                    <h2 class="form-title">Create Account</h2>
                    <p class="form-subtitle">Join Cherishx today to start planning your perfect celebrations.</p>
                    
                    <div class="form-group">
                        <label class="form-label" for="signupName">Full Name</label>
                        <div class="input-with-icon">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" id="signupName" class="form-input" placeholder="Enter your full name" required>
                        </div>
                        <div class="error-message" id="signupNameError">Please enter your full name</div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="signupEmail">Email Address</label>
                        <div class="input-with-icon">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" id="signupEmail" class="form-input" placeholder="Enter your email" required>
                        </div>
                        <div class="error-message" id="signupEmailError">Please enter a valid email address</div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="signupPhone">Phone Number</label>
                        <div class="input-with-icon">
                            <i class="fas fa-phone input-icon"></i>
                            <input type="tel" id="signupPhone" class="form-input" placeholder="Enter your phone number" required>
                        </div>
                        <div class="error-message" id="signupPhoneError">Please enter a valid phone number</div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="signupPassword">Password</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" id="signupPassword" class="form-input" placeholder="Create a password" required>
                            <i class="fas fa-eye password-toggle" id="toggleSignupPassword"></i>
                        </div>
                        <div class="error-message" id="signupPasswordError">Password must be at least 8 characters with uppercase, lowercase and number</div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="confirmPassword">Confirm Password</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" id="confirmPassword" class="form-input" placeholder="Confirm your password" required>
                        </div>
                        <div class="error-message" id="confirmPasswordError">Passwords do not match</div>
                    </div>
                    
                    <div class="form-group">
                        <div class="checkbox-container">
                            <input type="checkbox" id="termsAgree" required>
                            <label for="termsAgree">I agree to the <a href="#" class="forgot-link">Terms of Service</a> and <a href="#" class="forgot-link">Privacy Policy</a></label>
                        </div>
                        <div class="error-message" id="termsError">You must agree to the terms and conditions</div>
                    </div>
                    
                    <button type="submit" class="submit-btn">Create Account</button>
                    
                    <div class="divider">
                        <span>Or sign up with</span>
                    </div>
                    
                    <div class="social-login">
                        <button type="button" class="social-btn google">
                            <i class="fab fa-google"></i> Google
                        </button>
                        <button type="button" class="social-btn facebook">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </button>
                    </div>
                    
                    <div class="form-footer">
                        Already have an account? <a href="#" id="switchToLogin">Log in here</a>
                    </div>
                </form>
            </div>
        </div>
   

    <script>
        // DOM Elements
        const loginToggle = document.getElementById('loginToggle');
        const signupToggle = document.getElementById('signupToggle');
        const toggleBg = document.getElementById('toggleBg');
        const loginForm = document.getElementById('loginForm');
        const signupForm = document.getElementById('signupForm');
        const switchToSignup = document.getElementById('switchToSignup');
        const switchToLogin = document.getElementById('switchToLogin');
        
        // Toggle between forms
        function showLoginForm() {
            loginToggle.classList.add('active');
            signupToggle.classList.remove('active');
            toggleBg.classList.remove('signup');
            loginForm.classList.add('active');
            signupForm.classList.remove('active');
        }
        
        function showSignupForm() {
            signupToggle.classList.add('active');
            loginToggle.classList.remove('active');
            toggleBg.classList.add('signup');
            signupForm.classList.add('active');
            loginForm.classList.remove('active');
        }
        
        // Event Listeners for toggles
        loginToggle.addEventListener('click', showLoginForm);
        signupToggle.addEventListener('click', showSignupForm);
        switchToSignup.addEventListener('click', function(e) {
            e.preventDefault();
            showSignupForm();
        });
        switchToLogin.addEventListener('click', function(e) {
            e.preventDefault();
            showLoginForm();
        });
        
        // Password visibility toggle
        const toggleLoginPassword = document.getElementById('toggleLoginPassword');
        const loginPassword = document.getElementById('loginPassword');
        const toggleSignupPassword = document.getElementById('toggleSignupPassword');
        const signupPassword = document.getElementById('signupPassword');
        
        toggleLoginPassword.addEventListener('click', function() {
            const type = loginPassword.getAttribute('type') === 'password' ? 'text' : 'password';
            loginPassword.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
        
        toggleSignupPassword.addEventListener('click', function() {
            const type = signupPassword.getAttribute('type') === 'password' ? 'text' : 'password';
            signupPassword.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
        
        // Validation functions
        function validateEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
        
        function validatePassword(password) {
            // At least 8 characters, 1 uppercase, 1 lowercase, 1 number
            const re = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d@$!%*?&]{8,}$/;
            return re.test(password);
        }
        
        function validatePhone(phone) {
            // Simple phone validation (10 digits)
            const re = /^\d{10}$/;
            return re.test(phone.replace(/\D/g, ''));
        }
        
        // Show error message
        function showError(inputId, errorId, message) {
            const input = document.getElementById(inputId);
            const error = document.getElementById(errorId);
            
            input.classList.add('error');
            input.classList.remove('success');
            error.textContent = message;
            error.style.display = 'block';
        }
        
        // Show success state
        function showSuccess(inputId, errorId) {
            const input = document.getElementById(inputId);
            const error = document.getElementById(errorId);
            
            input.classList.remove('error');
            input.classList.add('success');
            error.style.display = 'none';
        }
        
        // Clear validation state
        function clearValidation(inputId, errorId) {
            const input = document.getElementById(inputId);
            const error = document.getElementById(errorId);
            
            input.classList.remove('error');
            input.classList.remove('success');
            error.style.display = 'none';
        }
        
        // Login form validation and submission
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            let isValid = true;
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            
            // Validate email
            if (!validateEmail(email)) {
                showError('loginEmail', 'loginEmailError', 'Please enter a valid email address');
                isValid = false;
            } else {
                showSuccess('loginEmail', 'loginEmailError');
            }
            
            // Validate password
            if (password.length < 6) {
                showError('loginPassword', 'loginPasswordError', 'Password must be at least 6 characters');
                isValid = false;
            } else {
                showSuccess('loginPassword', 'loginPasswordError');
            }
            
            // If valid, simulate login
            if (isValid) {
                // In a real app, you would send data to server here
                alert('Login successful! Welcome back to Cherishx.');
                // Redirect to dashboard or home page
                // window.location.href = 'dashboard.html';
            }
        });
        
        // Signup form validation and submission
        signupForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            let isValid = true;
            const name = document.getElementById('signupName').value;
            const email = document.getElementById('signupEmail').value;
            const phone = document.getElementById('signupPhone').value;
            const password = document.getElementById('signupPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const termsAgree = document.getElementById('termsAgree').checked;
            
            // Validate name
            if (name.trim().length < 2) {
                showError('signupName', 'signupNameError', 'Please enter your full name');
                isValid = false;
            } else {
                showSuccess('signupName', 'signupNameError');
            }
            
            // Validate email
            if (!validateEmail(email)) {
                showError('signupEmail', 'signupEmailError', 'Please enter a valid email address');
                isValid = false;
            } else {
                showSuccess('signupEmail', 'signupEmailError');
            }
            
            // Validate phone
            if (!validatePhone(phone)) {
                showError('signupPhone', 'signupPhoneError', 'Please enter a valid 10-digit phone number');
                isValid = false;
            } else {
                showSuccess('signupPhone', 'signupPhoneError');
            }
            
            // Validate password
            if (!validatePassword(password)) {
                showError('signupPassword', 'signupPasswordError', 'Password must be at least 8 characters with uppercase, lowercase and number');
                isValid = false;
            } else {
                showSuccess('signupPassword', 'signupPasswordError');
            }
            
            // Validate confirm password
            if (password !== confirmPassword) {
                showError('confirmPassword', 'confirmPasswordError', 'Passwords do not match');
                isValid = false;
            } else if (confirmPassword.length === 0) {
                showError('confirmPassword', 'confirmPasswordError', 'Please confirm your password');
                isValid = false;
            } else {
                showSuccess('confirmPassword', 'confirmPasswordError');
            }
            
            // Validate terms agreement
            if (!termsAgree) {
                document.getElementById('termsError').style.display = 'block';
                isValid = false;
            } else {
                document.getElementById('termsError').style.display = 'none';
            }
            
            // If valid, simulate signup
            if (isValid) {
                // In a real app, you would send data to server here
                alert('Account created successfully! Welcome to Cherishx.');
                // Redirect to dashboard or home page
                // window.location.href = 'dashboard.html';
            }
        });
        
        // Real-time validation for signup form
        document.getElementById('signupName').addEventListener('input', function() {
            if (this.value.trim().length >= 2) {
                showSuccess('signupName', 'signupNameError');
            } else {
                clearValidation('signupName', 'signupNameError');
            }
        });
        
        document.getElementById('signupEmail').addEventListener('input', function() {
            if (validateEmail(this.value)) {
                showSuccess('signupEmail', 'signupEmailError');
            } else {
                clearValidation('signupEmail', 'signupEmailError');
            }
        });
        
        document.getElementById('signupPhone').addEventListener('input', function() {
            if (validatePhone(this.value)) {
                showSuccess('signupPhone', 'signupPhoneError');
            } else {
                clearValidation('signupPhone', 'signupPhoneError');
            }
        });
        
        document.getElementById('signupPassword').addEventListener('input', function() {
            if (validatePassword(this.value)) {
                showSuccess('signupPassword', 'signupPasswordError');
            } else {
                clearValidation('signupPassword', 'signupPasswordError');
            }
        });
        
        document.getElementById('confirmPassword').addEventListener('input', function() {
            const password = document.getElementById('signupPassword').value;
            if (this.value === password && password.length > 0) {
                showSuccess('confirmPassword', 'confirmPasswordError');
            } else {
                clearValidation('confirmPassword', 'confirmPasswordError');
            }
        });
        
        // Social login buttons
        document.querySelectorAll('.social-btn').forEach(button => {
            button.addEventListener('click', function() {
                const provider = this.classList.contains('google') ? 'Google' : 'Facebook';
                alert(`Connecting with ${provider}...\n\nIn a real application, this would redirect to ${provider} authentication.`);
            });
        });
        
        // Forgot password link
        document.querySelector('.forgot-link').addEventListener('click', function(e) {
            e.preventDefault();
            const email = prompt('Please enter your email address to reset your password:');
            if (email && validateEmail(email)) {
                alert(`Password reset instructions have been sent to ${email}`);
            } else if (email) {
                alert('Please enter a valid email address');
            }
        });
    </script>
</body>
</html>