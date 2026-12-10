<form action="/forgot_password.php" method="post" class="login-card login-card-plain">
    <div class="register-field">
        <label class="auth-field-label" for="forgot-email">Email address</label>
        <input
            type="email"
            id="forgot-email"
            name="login_var"
            autocomplete="email"
            class="form-control clean-input"
            required
        >
    </div>

    <div class="register-field">
        <button type="submit" class="btn btn-modern w-100">
            Send Link
        </button>
    </div>
</form>
