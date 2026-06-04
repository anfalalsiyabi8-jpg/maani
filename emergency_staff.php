<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$staff = require_emergency_staff_login();
$pdo = db();

$alerts = $pdo->query('
    SELECT e.*, u.FullName AS UserName, u.Phone
    FROM Emergencies e
    JOIN Users u ON u.UserID = e.UserID
    ORDER BY e.CreatedAt DESC
')->fetchAll();

render_app_start(
    'SilverCare Emergency Workspace',
    'emergency_staff',
    'Emergency',
    'Emergency response workflow',
    'Monitor emergency alerts and identify the affected user quickly.',
    'emergency',
    $staff
);
?>
<section class="page-section">
    <div class="content-card">
        <div class="section-heading"><div><p class="eyebrow">Alert queue</p><h3>Emergency alerts</h3></div></div>
        <div class="timeline-list">
            <?php if (!$alerts): ?><article class="timeline-card"><p class="small-note">No emergency alerts recorded.</p></article><?php endif; ?>
            <?php foreach ($alerts as $row): ?>
                <article class="timeline-card">
                    <h4><?= e($row['UserName']) ?></h4>
                    <p class="small-note"><?= e($row['Phone']) ?> | <?= e((string) $row['CreatedAt']) ?></p>
                    <p><?= e($row['Location']) ?></p>
                    <span class="status-pill pending"><?= e($row['Status']) ?></span>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php render_app_end(); ?>
