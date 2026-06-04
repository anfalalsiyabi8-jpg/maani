<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$user = require_user_login();
$counts = user_counts((int) $user['UserID']);

$appointmentStatement = db()->prepare('
    SELECT a.AppointmentDate, a.Status, d.FullName AS DoctorName, d.Specialty
    FROM Appointments a
    LEFT JOIN Doctors d ON d.DoctorID = a.DoctorID
    WHERE a.UserID = ?
    ORDER BY a.AppointmentDate ASC
    LIMIT 3
');
$appointmentStatement->execute([$user['UserID']]);
$appointments = $appointmentStatement->fetchAll();

$emergencyStatement = db()->prepare('
    SELECT Location, Status, CreatedAt
    FROM Emergencies
    WHERE UserID = ?
    ORDER BY CreatedAt DESC
    LIMIT 3
');
$emergencyStatement->execute([$user['UserID']]);
$emergencies = $emergencyStatement->fetchAll();

render_app_start(
    'SilverCare Dashboard',
    'dashboard',
    'Care dashboard',
    'Welcome back, ' . ($user['FullName'] ?: 'User'),
    'Track the main care tasks from one calm, organized dashboard.',
    'user',
    $user
);
?>

<section class="page-section">
    <div class="stats-grid">
        <article class="metric-card"><p>Active medications</p><strong><?= e((string) $counts['medications']) ?></strong><span class="small-note">Records in your medication plan</span></article>
        <article class="metric-card"><p>Appointments</p><strong><?= e((string) $counts['appointments']) ?></strong><span class="small-note">Scheduled doctor visits</span></article>
        <article class="metric-card"><p>Prescriptions</p><strong><?= e((string) $counts['prescriptions']) ?></strong><span class="small-note">Linked doctor and pharmacy records</span></article>
        <article class="metric-card"><p>Emergency alerts</p><strong><?= e((string) $counts['emergencies']) ?></strong><span class="small-note">SOS records for your account</span></article>
    </div>
</section>

<section class="page-section hero-panel">
    <div class="hero-layout">
        <div class="hero-copy">
            <p class="eyebrow">Daily support</p>
            <h3>Keep today simple: medicines, visits, prescriptions, and emergency support all in one place.</h3>
            <p class="muted">Start with the most urgent care task, then move through the rest of your records without losing context.</p>
            <div class="hero-actions">
                <a class="primary-btn" href="medications.php">Open medications</a>
                <a class="secondary-btn" href="appointments.php">Review appointments</a>
                <a class="secondary-btn" href="emergency.php">Emergency help</a>
            </div>
        </div>
        <img class="hero-image" src="images/hero_1.jpg" alt="SilverCare daily care illustration">
    </div>
</section>

<section class="page-section">
    <div class="quick-grid">
        <article class="quick-card">
            <p class="eyebrow">Quick action</p>
            <h4>Add a medication</h4>
            <p class="small-note">Save a new schedule with dosage and reminder time.</p>
            <a class="primary-btn" href="medications.php">Add medication</a>
        </article>
        <article class="quick-card">
            <p class="eyebrow">Quick action</p>
            <h4>Book a visit</h4>
            <p class="small-note">Request your next appointment with an available doctor.</p>
            <a class="primary-btn" href="appointments.php">Book appointment</a>
        </article>
        <article class="quick-card">
            <p class="eyebrow">Quick action</p>
            <h4>Send a message</h4>
            <p class="small-note">Reach another user contact without leaving the care workflow.</p>
            <a class="primary-btn" href="messages.php">Open messages</a>
        </article>
    </div>
</section>

<section class="page-section split-grid">
    <div class="content-card">
        <div class="section-heading"><div><p class="eyebrow">Upcoming visits</p><h3>Appointments</h3></div></div>
        <div class="timeline-list">
            <?php if (!$appointments): ?>
                <article class="timeline-card"><p class="small-note">No appointments yet.</p></article>
            <?php endif; ?>
            <?php foreach ($appointments as $appointment): ?>
                <article class="timeline-card">
                    <h4><?= e($appointment['DoctorName'] ?? 'Unassigned doctor') ?></h4>
                    <p class="small-note"><?= e($appointment['Specialty'] ?? 'No specialty') ?></p>
                    <p><?= e((string) $appointment['AppointmentDate']) ?></p>
                    <span class="status-pill <?= e(strtolower((string) $appointment['Status'])) ?>"><?= e($appointment['Status']) ?></span>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="content-card">
        <div class="section-heading"><div><p class="eyebrow">Emergency history</p><h3>Recent alerts</h3></div></div>
        <div class="timeline-list">
            <?php if (!$emergencies): ?>
                <article class="timeline-card"><p class="small-note">No emergency alerts have been created.</p></article>
            <?php endif; ?>
            <?php foreach ($emergencies as $emergency): ?>
                <article class="timeline-card">
                    <h4><?= e($emergency['Location']) ?></h4>
                    <p><?= e((string) $emergency['CreatedAt']) ?></p>
                    <span class="status-pill pending"><?= e($emergency['Status']) ?></span>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php render_app_end(); ?>
