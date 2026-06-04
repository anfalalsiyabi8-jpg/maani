<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($fullName === '' || $email === '' || $password === '') {
        set_flash('error', 'Full name, email, and password are required.');
        redirect('register.php');
    }

    if ($password !== $confirmPassword) {
        set_flash('error', 'Passwords do not match.');
        redirect('register.php');
    }

    if (find_account_by_email($email) !== null) {
        set_flash('error', 'That email is already registered.');
        redirect('register.php');
    }

    $statement = db()->prepare('
        INSERT INTO Users (FullName, Email, PasswordHash, Phone, Address)
        VALUES (?, ?, ?, ?, ?)
    ');
    $statement->execute([
        $fullName,
        $email,
        password_hash($password, PASSWORD_DEFAULT),
        $phone,
        $address,
    ]);

    $userId = (int) db()->lastInsertId();
    create_account([
        'email' => $email,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'role' => 'user',
        'user_id' => $userId,
    ]);

    set_flash('success', 'Account created successfully. Please log in.');
    redirect('login.php');
}

render_head('SilverCare Register');
?>
<body>
    <div class="auth-shell">
        <section class="auth-panel">
            <div class="auth-card">
                <div class="brand">
                    <span class="brand-mark">SC</span>
                    <div>
                        <h1>SilverCare</h1>
                        <p>New user registration</p>
                    </div>
                </div>
                <?php render_flash(); ?>
                <div>
                    <p class="eyebrow">Create account</p>
                    <h2>Register a user profile</h2>
                    <p class="helper-text">Matches your `Users` table with real insert operations.</p>
                </div>
                <form class="auth-form" method="post">
                    <div class="field-grid">
                        <div class="field">
                            <label for="full_name">Full name</label>
                            <input id="full_name" name="full_name" type="text" required>
                        </div>
                        <div class="field">
                            <label for="phone">Phone</label>
                            <input id="phone" name="phone" type="text">
                        </div>
                    </div>
                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" required>
                    </div>
                    <div class="field">
                        <label for="address">Address</label>
                        <textarea id="address" name="address"></textarea>
                    </div>
                    <div class="field-grid">
                        <div class="field">
                            <label for="password">Password</label>
                            <input id="password" name="password" type="password" required>
                        </div>
                        <div class="field">
                            <label for="confirm_password">Confirm password</label>
                            <input id="confirm_password" name="confirm_password" type="password" required>
                        </div>
                    </div>
                    <div class="button-row">
                        <button class="primary-btn" type="submit">Create account</button>
                        <a class="secondary-btn" href="login.php">Back to login</a>
                    </div>
                </form>
            </div>
        </section>
        <section class="auth-visual">
            <article class="auth-visual-card">
                <img class="hero-image" src="images/bg_2.jpg" alt="SilverCare care network illustration">
                <div class="auth-visual-copy">
                    <p class="eyebrow">Connected care</p>
                    <h3>User, doctor, admin, pharmacy, and emergency services all connect through the same system.</h3>
                </div>
            </article>
        </section>
    </div>
</body>
</html>
