<div class="container">
    <div class="form-box">
        <h2>Login</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        
        <form action="index.php?action=do_login" method="POST">
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Password" required>
            
            <div class="checkbox-group">
                <input type="checkbox" name="remember_me" id="remember">
                <label for="remember">Remember Me</label>
            </div>
            
            <button type="submit" class="btn">Login</button>
        </form>
        <p>Need an account? <a href="index.php?action=register">Register</a></p>
    </div>
</div>