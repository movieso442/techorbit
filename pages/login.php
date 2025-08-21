
    <?php include '../components/navbar.php';
    include '../components/header.php'?>
    <div class="container">
        <div class="intro-panel">
            <div class="intro-content">
                <div class="logo-container">
                    <img src="https://via.placeholder.com/80x80.png" alt="Company Logo" class="logo">
                </div>
                <h2>Company Name</h2>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Optio, rerum.</p>
                <a href="#" class="btn-get-started">Get Started</a>
            </div>
            <div class="copyright">
                <p>&copy; 2045 Company</p>
            </div>
        </div>

        <div class="form-panel">
            <div class="form-wrapper">
                <div id="login-form" class="form-container active">
                    <h1 class="form-title">Log in</h1>
                    <p class="form-instruction">Welcome back! Please enter your details.</p>
                    <form action="#" method="post">
                        <div class="form-group">
                            <label for="email-login">Email</label>
                            <input type="email" id="email-login" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="password-login">Password</label>
                            <input type="password" id="password-login" name="password" required>
                        </div>
                        <div class="form-options">
                            <div class="remember-me">
                                <input type="checkbox" id="remember-me" name="remember-me">
                                <label for="remember-me">Remember me</label>
                            </div>
                            <a href="#" class="forgot-password">Forgot Password?</a>
                        </div>
                        <button type="submit" class="btn-submit">Login</button>
                    </form>
                    <div class="toggle-link">
                        <span>Don't have an account? <a href="register.php" id="show-register">Register</a></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
   <?php include '../components/footer.php'?>

   