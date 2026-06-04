<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$user = require_user_login();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($fullName === '' || $email === '') {
        set_flash('error', 'Full name and email are required.');
        redirect('profile.php');
    }

    $statement = $pdo->prepare('
        UPDATE Users
        SET FullName = ?, Email = ?, Phone = ?, Address = ?
        WHERE UserID = ?
    ');
    $statement->execute([$fullName, $email, $phone, $address, (int) $user['UserID']]);
    set_flash('success', 'Profile updated.');
    redirect('profile.php');
}

$statement = $pdo->prepare('SELECT * FROM Users WHERE UserID = ?');
$statement->execute([(int) $user['UserID']]);
$user = $statement->fetch() ?: $user;
$counts = user_counts((int) $user['UserID']);

render_app_start(
    'SilverCare Profile',
    'profile',
    'Profile',
    'User profile and account settings',
    'This page supports the register, login, and update profile flows from the report diagrams.',
    'user',
    $user
);
?>
<section class="page-section split-grid">
    <div class="content-card">
        <div class="section-heading"><div><p class="eyebrow">Profile details</p><h3>Edit account information</h3></div></div>
        <form class="settings-form" method="post">
            <div class="field-grid">
                <div class="field"><label for="full_name">Full name</label><input id="full_name" name="full_name" type="text" value="<?= e($user['FullName']) ?>" required></div>
                <div class="field"><label for="phone">Phone</label><input id="phone" name="phone" type="text" value="<?= e($user['Phone']) ?>"></div>
            </div>
            <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="<?= e($user['Email']) ?>" required></div>
            <div class="field"><label for="address">Address</label><textarea id="address" name="address"><?= e($user['Address']) ?></textarea></div>
            <div class="button-row"><button type="submit" class="primary-btn">Save changes</button></div>
        </form>
    </div>
    <div class="content-card">
        <div class="section-heading"><div><p class="eyebrow">Account summary</p><h3>Stored user record</h3></div></div>
        <div class="triple-grid">
            <article class="metric-card mini-stat"><span>User ID</span><strong><?= e((string) $user['UserID']) ?></strong></article>
            <article class="metric-card mini-stat"><span>Medications</span><strong><?= e((string) $counts['medications']) ?></strong></article>
            <article class="metric-card mini-stat"><span>Appointments</span><strong><?= e((string) $counts['appointments']) ?></strong></article>
        </div>
    </div>
</section>
<?php render_app_end(); ?>
