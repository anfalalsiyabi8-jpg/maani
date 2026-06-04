<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$user = require_user_login();
$pdo = db();

if (isset($_GET['resolve'])) {
    $statement = $pdo->prepare('UPDATE Emergencies SET Status = ? WHERE EmergencyID = ? AND UserID = ?');
    $statement->execute(['resolved', (int) $_GET['resolve'], (int) $user['UserID']]);
    set_flash('success', 'Emergency status updated.');
    redirect('emergency.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $location = trim($_POST['location'] ?? '');
    $status = trim($_POST['status'] ?? 'pending');

    if ($location === '') {
        set_flash('error', 'Location is required for an emergency alert.');
        redirect('emergency.php');
    }

    $statement = $pdo->prepare('INSERT INTO Emergencies (UserID, Location, Status) VALUES (?, ?, ?)');
    $statement->execute([(int) $user['UserID'], $location, $status]);
    set_flash('success', 'Emergency alert recorded.');
    redirect('emergency.php');
}

$statement = $pdo->prepare('SELECT * FROM Emergencies WHERE UserID = ? ORDER BY CreatedAt DESC');
$statement->execute([(int) $user['UserID']]);
$emergencies = $statement->fetchAll();

render_app_start(
    'SilverCare Emergency',
    'emergency',
    'Emergency',
    'SOS alert and response tracking',
    'Designed around the emergency table with user, location, status, and creation time.',
    'user',
    $user
);
?>
<section class="page-section split-grid">
    <div class="content-card">
        <div class="section-heading"><div><p class="eyebrow">Alert history</p><h3>Emergency records</h3></div></div>
        <div class="timeline-list">
            <?php if (!$emergencies): ?>
                <article class="timeline-card"><p class="small-note">No emergency alerts recorded.</p></article>
            <?php endif; ?>
            <?php foreach ($emergencies as $emergency): ?>
                <article class="timeline-card">
                    <h4><?= e($emergency['Location']) ?></h4>
                    <p><?= e((string) $emergency['CreatedAt']) ?></p>
                    <div class="button-row">
                        <span class="status-pill pending"><?= e($emergency['Status']) ?></span>
                        <?php if ($emergency['Status'] !== 'resolved'): ?>
                            <a class="secondary-btn" href="emergency.php?resolve=<?= e((string) $emergency['EmergencyID']) ?>">Mark resolved</a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="emergency-panel">
        <p class="emergency-state">Status: Emergency contact readiness is active</p>
        <h4>Create a new SOS alert</h4>
        <form class="settings-form" method="post">
            <div class="field"><label for="location">Location</label><input id="location" name="location" type="text" required></div>
            <div class="field">
                <label for="status">Initial status</label>
                <select id="status" name="status">
                    <option value="pending">pending</option>
                    <option value="sent">sent</option>
                    <option value="awaiting response">awaiting response</option>
                </select>
            </div>
            <div class="button-row"><button class="danger-btn" type="submit">Record SOS alert</button></div>
        </form>
    </div>
</section>
<?php render_app_end(); ?>
