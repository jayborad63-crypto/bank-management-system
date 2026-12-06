<?php
require_once 'security_utils.php';

class AuthForms {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    public function renderLoginForm($error = '') {
        $csrfToken = SecurityUtils::generateCsrfToken();
        ?>
        <div class="auth-container">
            <div class="auth-box">
                <h2>Login to Your Account</h2>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <form id="loginForm" class="auth-form" method="POST" action="login.php">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                    
                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" required 
                               class="form-control" 
                               placeholder="Enter your email address"
                               autocomplete="email">
                    </div>
                    
                    <div class="form-group">
                        <div class="d-flex justify-content-between">
                            <label for="password">Password <span class="required">*</span></label>
                            <a href="forgot-password.php" class="forgot-password">Forgot Password?</a>
                        </div>
                        <div class="password-input">
                            <input type="password" id="password" name="password" required 
                                   class="form-control" 
                                   placeholder="Enter your password"
                                   autocomplete="current-password">
                            <button type="button" class="toggle-password" data-target="password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-group form-check">
                        <input type="checkbox" class="form-check-input" id="remember_me" name="remember_me">
                        <label class="form-check-label" for="remember_me">Remember me</label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Login</button>
                    
                    <div class="text-center mt-3">
                        <p>Don't have an account? <a href="register.php">Sign up</a></p>
                    </div>
                </form>
            </div>
        </div>
        
        <style>
            .auth-container {
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 70vh;
                padding: 20px;
            }
            .auth-box {
                background: #fff;
                border-radius: 10px;
                box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
                padding: 30px;
                width: 100%;
                max-width: 400px;
            }
            .auth-box h2 {
                text-align: center;
                margin-bottom: 25px;
                color: #333;
            }
            .form-group {
                margin-bottom: 20px;
            }
            .form-control {
                width: 100%;
                padding: 12px 15px;
                border: 1px solid #ddd;
                border-radius: 5px;
                font-size: 16px;
                transition: border-color 0.3s;
            }
            .form-control:focus {
                border-color: #fd7e14;
                box-shadow: 0 0 0 0.2rem rgba(253, 126, 20, 0.25);
            }
            .password-input {
                position: relative;
            }
            .toggle-password {
                position: absolute;
                right: 10px;
                top: 50%;
                transform: translateY(-50%);
                background: none;
                border: none;
                color: #666;
                cursor: pointer;
            }
            .btn-primary {
                background-color: #fd7e14;
                border: none;
                padding: 12px;
                font-size: 16px;
                font-weight: 600;
                border-radius: 5px;
                cursor: pointer;
                transition: background-color 0.3s;
            }
            .btn-primary:hover {
                background-color: #e86a0b;
            }
            .forgot-password {
                font-size: 14px;
                color: #666;
            }
            .required {
                color: #dc3545;
            }
        </style>
        
        <script>
            // Toggle password visibility
            document.addEventListener('DOMContentLoaded', function() {
                const toggleButtons = document.querySelectorAll('.toggle-password');
                toggleButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const targetId = this.getAttribute('data-target');
                        const input = document.getElementById(targetId);
                        const icon = this.querySelector('i');
                        
                        if (input.type === 'password') {
                            input.type = 'text';
                            icon.classList.remove('fa-eye');
                            icon.classList.add('fa-eye-slash');
                        } else {
                            input.type = 'password';
                            icon.classList.remove('fa-eye-slash');
                            icon.classList.add('fa-eye');
                        }
                    });
                });
                
                // Handle form submission with AJAX
                const loginForm = document.getElementById('loginForm');
                if (loginForm) {
                    loginForm.addEventListener('submit', function(e) {
                        e.preventDefault();
                        
                        const formData = new FormData(this);
                        const submitBtn = this.querySelector('button[type="submit"]');
                        const originalBtnText = submitBtn.innerHTML;
                        
                        // Show loading state
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging in...';
                        
                        fetch('login.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                window.location.href = data.redirect || 'index.php';
                            } else {
                                // Show error message
                                const errorDiv = document.createElement('div');
                                errorDiv.className = 'alert alert-danger';
                                errorDiv.textContent = data.message || 'Login failed. Please try again.';
                                
                                // Remove any existing error messages
                                const existingError = loginForm.querySelector('.alert');
                                if (existingError) {
                                    existingError.remove();
                                }
                                
                                loginForm.insertBefore(errorDiv, loginForm.firstChild);
                                
                                // Scroll to error
                                errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('An error occurred. Please try again.');
                        })
                        .finally(() => {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalBtnText;
                        });
                    });
                }
            });
        </script>
        <?php
    }
    
    public function renderRegistrationForm($errors = []) {
        $csrfToken = SecurityUtils::generateCsrfToken();
        ?>
        <div class="auth-container">
            <div class="auth-box">
                <h2>Create an Account</h2>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <form id="registerForm" class="auth-form" method="POST" action="register.php">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="first_name">First Name</label>
                                <input type="text" id="first_name" name="first_name" 
                                       class="form-control" 
                                       placeholder="Enter your first name"
                                       value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="last_name">Last Name</label>
                                <input type="text" id="last_name" name="last_name" 
                                       class="form-control" 
                                       placeholder="Enter your last name"
                                       value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="username">Username <span class="required">*</span></label>
                        <input type="text" id="username" name="username" required
                               class="form-control" 
                               placeholder="Choose a username"
                               value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" required
                               class="form-control" 
                               placeholder="Enter your email address"
                               autocomplete="email"
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" 
                               class="form-control" 
                               placeholder="Enter your phone number"
                               value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password <span class="required">*</span></label>
                        <div class="password-input">
                            <input type="password" id="password" name="password" required
                                   class="form-control" 
                                   placeholder="Create a password"
                                   autocomplete="new-password">
                            <button type="button" class="toggle-password" data-target="password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <small class="form-text text-muted">Password must be at least 8 characters long</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password <span class="required">*</span></label>
                        <div class="password-input">
                            <input type="password" id="confirm_password" name="confirm_password" required
                                   class="form-control" 
                                   placeholder="Confirm your password"
                                   autocomplete="new-password">
                            <button type="button" class="toggle-password" data-target="confirm_password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-group form-check">
                        <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
                        <label class="form-check-label" for="terms">
                            I agree to the <a href="terms.php" target="_blank">Terms of Service</a> and 
                            <a href="privacy.php" target="_blank">Privacy Policy</a> <span class="required">*</span>
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Create Account</button>
                    
                    <div class="text-center mt-3">
                        <p>Already have an account? <a href="login.php">Sign in</a></p>
                    </div>
                </form>
            </div>
        </div>
        
        <script>
            // Toggle password visibility
            document.addEventListener('DOMContentLoaded', function() {
                const toggleButtons = document.querySelectorAll('.toggle-password');
                toggleButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const targetId = this.getAttribute('data-target');
                        const input = document.getElementById(targetId);
                        const icon = this.querySelector('i');
                        
                        if (input.type === 'password') {
                            input.type = 'text';
                            icon.classList.remove('fa-eye');
                            icon.classList.add('fa-eye-slash');
                        } else {
                            input.type = 'password';
                            icon.classList.remove('fa-eye-slash');
                            icon.classList.add('fa-eye');
                        }
                    });
                });
                
                // Password strength indicator
                const passwordInput = document.getElementById('password');
                if (passwordInput) {
                    passwordInput.addEventListener('input', function() {
                        const password = this.value;
                        const strengthMeter = document.getElementById('password-strength');
                        
                        if (!strengthMeter) return;
                        
                        // Reset classes
                        strengthMeter.className = 'password-strength';
                        
                        if (password.length === 0) {
                            strengthMeter.style.display = 'none';
                            return;
                        }
                        
                        strengthMeter.style.display = 'block';
                        
                        // Check password strength
                        let strength = 0;
                        
                        // Length check
                        if (password.length >= 8) strength += 1;
                        
                        // Contains lowercase
                        if (/[a-z]/.test(password)) strength += 1;
                        
                        // Contains uppercase
                        if (/[A-Z]/.test(password)) strength += 1;
                        
                        // Contains number
                        if (/[0-9]/.test(password)) strength += 1;
                        
                        // Contains special char
                        if (/[^A-Za-z0-9]/.test(password)) strength += 1;
                        
                        // Update UI
                        strengthMeter.className = `password-strength strength-${strength}`;
                        
                        let strengthText = '';
                        switch(strength) {
                            case 0:
                            case 1:
                                strengthText = 'Very Weak';
                                break;
                            case 2:
                                strengthText = 'Weak';
                                break;
                            case 3:
                                strengthText = 'Moderate';
                                break;
                            case 4:
                                strengthText = 'Strong';
                                break;
                            case 5:
                                strengthText = 'Very Strong';
                                break;
                        }
                        
                        strengthMeter.textContent = `Password Strength: ${strengthText}`;
                    });
                }
                
                // Form validation
                const registerForm = document.getElementById('registerForm');
                if (registerForm) {
                    registerForm.addEventListener('submit', function(e) {
                        const password = document.getElementById('password').value;
                        const confirmPassword = document.getElementById('confirm_password').value;
                        
                        if (password !== confirmPassword) {
                            e.preventDefault();
                            alert('Passwords do not match!');
                            return false;
                        }
                        
                        if (password.length < 8) {
                            e.preventDefault();
                            alert('Password must be at least 8 characters long');
                            return false;
                        }
                        
                        // Show loading state
                        const submitBtn = this.querySelector('button[type="submit"]');
                        const originalBtnText = submitBtn.innerHTML;
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Account...';
                        
                        // Submit form via AJAX
                        const formData = new FormData(this);
                        
                        fetch('register.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                window.location.href = data.redirect || 'login.php?registered=1';
                            } else {
                                // Show error message
                                const errorDiv = document.createElement('div');
                                errorDiv.className = 'alert alert-danger';
                                
                                if (data.errors && data.errors.length > 0) {
                                    const ul = document.createElement('ul');
                                    ul.className = 'mb-0';
                                    
                                    data.errors.forEach(error => {
                                        const li = document.createElement('li');
                                        li.textContent = error;
                                        ul.appendChild(li);
                                    });
                                    
                                    errorDiv.appendChild(ul);
                                } else {
                                    errorDiv.textContent = data.message || 'Registration failed. Please try again.';
                                }
                                
                                // Remove any existing error messages
                                const existingError = registerForm.querySelector('.alert');
                                if (existingError) {
                                    existingError.remove();
                                }
                                
                                registerForm.insertBefore(errorDiv, registerForm.firstChild);
                                
                                // Scroll to error
                                errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('An error occurred. Please try again.');
                        })
                        .finally(() => {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalBtnText;
                        });
                        
                        return false;
                    });
                }
            });
        </script>
        <?php
    }
}
?>
