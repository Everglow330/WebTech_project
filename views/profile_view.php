<div class="container profile-page">
    <h2>Account Settings</h2>
    
    <?php if (isset($_GET['status'])): ?>
        <?php if ($_GET['status'] == 'updated'): ?>
            <p class="success-msg">Profile updated successfully!</p>
        <?php elseif ($_GET['status'] == 'pass_success'): ?>
            <p class="success-msg">Password changed successfully!</p>
        <?php elseif ($_GET['status'] == 'pass_error'): ?>
            <p class="error">Current password is incorrect.</p>
        <?php endif; ?>
    <?php endif; ?>

    <div class="profile-layout">
        <form action="index.php?action=do_update_profile" method="POST" enctype="multipart/form-data" class="form-box" id="profileForm">
            <h3>Personal Information</h3>
            
            <div class="avatar-upload">
                <img src="<?= htmlspecialchars($user['profile_picture'] ?? 'assets/default.png') ?>" class="profile-img" alt="Profile Picture">
                <input type="file" name="profile_pic">
            </div>

            <div class="input-group">
                <label>Full Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>

            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>

            <div class="input-group">
                <label>Phone Number</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>">
            </div>

            <div class="input-group">
                <label>Shipping Address</label>
                <textarea name="address"><?= htmlspecialchars($user['address']) ?></textarea>
            </div>

            <button type="submit" class="btn">Save Changes</button>
        </form>

        <form action="index.php?action=do_change_password" method="POST" class="form-box">
            <h3>Security</h3>
            <p class="form-help">To change your password, provide your current one first.</p>
            
            <input type="password" name="current_password" placeholder="Current Password" required>
            <input type="password" name="new_password" placeholder="New Password (8+ chars)" required minlength="8">
            
            <button type="submit" class="btn danger">Update Password</button>
        </form>
    </div>
</div>