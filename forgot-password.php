<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('success', 'Password recovery is not automated yet. Please contact the admin to reset your account.');
    redirect('login.php');
}

render_head('SilverCare Password Reset');
?>
<body>
    <div class="auth-shell">
        <section class="auth-panel">
            <div class="auth-card">
                <div class="brand">
                    <span class="brand-mark">SC</span>
                    <div>
                        <h1>SilverCare</h1>
                        <p>Password recovery</p>
                    </div>
                </div>
                <div>
                    <p class="eyebrow">Reset access</p>
                    <h2>Recover your account</h2>
                    <p class="helper-text">This page is wired into the app flow, but actual email reset logic is not part of the current database schema.</p>
                </div>
                <form class="auth-form" method="post">
                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" required>
                    </div>
                    <div class="field">
                        <label for="phone">Phone</label>
                        <input id="phone" name="phone" type="text">
                    </div>
                    <div class="button-row">
                        <button class="primary-btn" type="submit">Send request</button>
                        <a class="secondary-btn" href="login.php">Back to login</a>
                    </div>
                </form>
            </div>
        </section>
        <section class="auth-visual">
            <article class="auth-visual-card">
                <div class="auth-visual-copy">
                    <p class="eyebrow">Account support</p>
                    <h3>Access continuity matters when medication reminders and emergency contacts are involved.</h3>
                </div>
            </article>
        </section>
    </div>
</body>
</html>
