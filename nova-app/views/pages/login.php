<main class="auth-container">
    <!-- Left Side - Purple Background -->
    <div class="auth-image">
        <div class="welcome-text-Log">
            <h1>WELCOME AGAIN</h1>
            <p>To Explore wide Range of clothing.</p>
        </div>
    </div>

    <!-- Right Side - Login Form -->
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

        <div class="auth-form" id="loginForm">
            <div class="auth-header">
                <h1>Log In</h1>
                <p>Welcome back! Please enter your details.</p>
            </div>
                <form method="post" action="/nova-app/public/login" class="form">
                    <div class="form-group">
                        <label>Email</label>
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
                            placeholder="Enter your password"
                            class="form-input" 
                        />
                        <a href="#" class="btn-link" style="display: block; text-align: right; margin-top: 0.5rem;">
                            Forgot your password?
                        </a>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        Log in
                    </button>
                </form>
                <div class="auth-switch">
                    <p>Don't have an account? <a href="/nova-app/public/register" class="btn-link">Sign up</a></p>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function showRegisterForm() {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    
    loginForm.classList.add('slide-left');
    registerForm.classList.remove('slide-right');
}

function showLoginForm() {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    
    loginForm.classList.remove('slide-left');
    registerForm.classList.add('slide-right');
}
</script>