<div class="container">
    <div class="form-box">
        <h2>Create Account</h2>
        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        
        <form action="index.php?action=do_register" method="POST" id="registrationForm">
            <div class="input-group">
                <input type="text" name="name" placeholder="Full Name" required>
            </div>

            <div class="input-group">
                <input type="email" name="email" placeholder="Email Address" required>
            </div>

            <div class="input-group">
                <input type="password" name="password" placeholder="Password (Min. 8 characters)" required minlength="8">
            </div>

            <div class="input-group">
                <input type="text" name="phone" placeholder="Phone Number" required>
            </div>

            <div class="input-group">
                <textarea name="address" placeholder="Shipping Address" required></textarea>
            </div>
            
            <div class="input-group">
                <label>Register as:</label>
                <select name="role">
                    <option value="customer">Customer</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            
            <button type="submit" class="btn">Register</button>
        </form>
        <p>Already have an account? <a href="index.php?action=login">Login</a></p>
    </div>
</div>