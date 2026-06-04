<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$pharmacy = require_pharmacy_login();
$pdo = db();

$prescriptions = $pdo->prepare('
    SELECT p.*, u.FullName AS UserName, d.FullName AS DoctorName
    FROM Prescriptions p
    JOIN Users u ON u.UserID = p.UserID
    JOIN Doctors d ON d.DoctorID = p.DoctorID
    WHERE p.PharmacyID = ?
    ORDER BY p.CreatedAt DESC
');
$prescriptions->execute([(int) $pharmacy['PharmacyID']]);
$prescriptionRows = $prescriptions->fetchAll();

render_app_start(
    'SilverCare Pharmacy Workspace',
    'pharmacy',
    'Pharmacy',
    'Pharmacy workflow',
    'View prescription requests routed to your pharmacy account.',
    'pharmacy',
    $pharmacy
);
?>
<section class="page-section">
    <div class="content-card">
        <div class="section-heading"><div><p class="eyebrow">Prescription queue</p><h3>Assigned prescriptions</h3></div></div>
        <div class="timeline-list">
            <?php if (!$prescriptionRows): ?><article class="timeline-card"><p class="small-note">No prescriptions assigned.</p></article><?php endif; ?>
            <?php foreach ($prescriptionRows as $row): ?>
                <article class="timeline-card">
                    <h4><?= e($row['UserName']) ?></h4>
                    <p class="small-note">Doctor: <?= e($row['DoctorName']) ?> | <?= e((string) $row['CreatedAt']) ?></p>
                    <p><?= e($row['MedicationDetails']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php render_app_end(); ?>
