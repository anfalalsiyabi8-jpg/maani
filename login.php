<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

if (logged_in_user() !== null) {
    redirect('dashboard.php');
}

if (logged_in_admin() !== null) {
    redirect('admin.php');
}

if (logged_in_doctor() !== null) {
    redirect('doctor.php');
}

if (logged_in_pharmacy() !== null) {
    redirect('pharmacy.php');
}

if (logged_in_emergency_staff() !== null) {
    redirect('emergency_staff.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';

    if ($email === '' || $password === '') {
        set_flash('error', 'Please enter both email and password.');
        redirect('login.php');
    }

    $account = find_account_by_email($email);
    if ($account && $account['Role'] === $role && password_verify($password, $account['PasswordHash'])) {
        login_account($account);
        redirect(account_redirect_path($account['Role']));
    }

    set_flash('error', 'Invalid login credentials.');
    redirect('login.php');
}

render_head('SilverCare Login');
?>
<body>
    <div class="auth-shell">
        <section class="auth-panel">
            <div class="auth-card">
                <div class="brand">
                    <span class="brand-mark">SC</span>
                    <div>
                        <h1>SilverCare</h1>
                        <p>Elderly care support system</p>
                    </div>
                </div>
                <?php render_flash(); ?>
                <div>
                    <p class="eyebrow">Welcome back</p>
                    <h2>Log in to your care dashboard</h2>
                    <p class="helper-text">Run <a href="setup.php">setup.php</a> first if the database has not been created yet.</p>
                </div>
                <form class="auth-form" method="post">
                    <div class="field">
                        <label for="role">Login as</label>
                        <select id="role" name="role">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                            <option value="doctor">Doctor</option>
                            <option value="pharmacy">Pharmacy</option>
                            <option value="emergency">Emergency</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" placeholder="name@example.com" required>
                    </div>
                    <div class="field">
                        <label for="password">Password</label>
                        <input id="password" name="password" type="password" placeholder="Enter password" required>
                    </div>
                    <div class="link-row">
                        <a class="helper-text" href="register.php">Create account</a>
                        <a class="helper-text" href="forgot-password.php">Forgot password?</a>
                    </div>
                    <div class="button-row">
                        <button class="primary-btn" type="submit">Log in</button>
                        <a class="secondary-btn" href="setup.php">Setup database</a>
                    </div>
                </form>
            </div>
        </section>
        <section class="auth-visual">
            <article class="auth-visual-card">
                <img class="hero-image" src="images/hero_bg.jpg" alt="Healthcare support illustration">
                <div class="auth-visual-copy">
                    <p class="eyebrow">Daily care in one place</p>
                    <h3>Support medication schedules, doctor visits, prescriptions, and SOS alerts.</h3>
                    <p class="muted">Default seeded roles after setup all use password123.</p>
                </div>
            </article>
        </section>
    </div>
</body>
</html>
