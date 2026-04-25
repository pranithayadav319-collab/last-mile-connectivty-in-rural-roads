<?php
require_once '../config.php';
$page_title = 'Login';
include '../header.php';
include '../navbar.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Simple validation (replace with database check in production)
    if ($email === 'admin@example.com' && $password === 'password123') {
        $_SESSION['user_id'] = 1;
        $_SESSION['username'] = 'Admin User';
        $_SESSION['email'] = $email;
        
        redirect('index.php');
        exit();
    } else {
        $error = 'Invalid email or password.';
    }
}
?>

<main class="page-content">
    <div class="container auth-container">
        <div class="auth-box">
            <h1>Login to Your Account</h1>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" id="loginForm">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-options">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember"> Remember Me
                    </label>
                    <a href="forgot-password.php">Forgot Password?</a>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
            
            <div class="auth-footer">
                <p>Don't have an account? <a href="register.php">Register here</a></p>
            </div>
        </div>
    </div>
</main>

<?php include '../footer.php'; ?>