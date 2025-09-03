<main class="auth-container">
    <!-- Left Side - Purple Background -->
    <div class="auth-image">
        <div class="welcome-text-reg">
            <h1>CREATE ACCOUNT</h1>
            <p id=>Join our community and start exploring amazing features.</p>
        </div>
    </div>

    <!-- Right Side - Registration Form -->
    <div class="auth-content-reg">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></span>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></span>
            </div>
        <?php endif; ?>

        <div class="auth-form-reg" id="registerForm">
            <div class="auth-header">
                <h1>Create Account</h1>
                <p>Sign up to get started with Nova</p>
            </div>
            <form method="post" action="/nova-app/public/register" class="form">
                <div class="form-group">
                    <label>Full Name</label>
                    <input 
                        type="text" 
                        name="name" 
                        required 
                        placeholder="Enter your full name"
                        class="form-input" 
                    />
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input 
                        type="email" 
                        name="email" 
                        required 
                        placeholder="Enter your email"
                        class="form-input" 
                    />
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input 
                        type="password" 
                        name="password" 
                        required 
                        placeholder="Choose a password"
                        class="form-input" 
                    />
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input 
                        type="password" 
                        name="confirm_password" 
                        required 
                        placeholder="Confirm your password"
                        class="form-input" 
                    />
                </div>
                <button type="submit" class="btn btn-primary">
                    Create Account
                </button>
            </form>
            <div class="auth-switch">
                <p>Already have an account? <a href="/nova-app/public/login" class="btn-link">Sign in</a></p>
            </div>
        </div>
    </div>
</main>
