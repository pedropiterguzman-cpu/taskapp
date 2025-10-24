<h2>Reset Your Password</h2>
<form action="<?= site_url('password/processReset/' . $token) ?>" method="post">
    <label>New Password</label>
    <input type="password" name="password" required>
    
    <label>Confirm Password</label>
    <input type="password" name="password_confirmation" required>
    
    <button type="submit" class="btn btn-success">Update Password</button>
</form>
