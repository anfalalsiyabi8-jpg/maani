<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$doctor = require_doctor_login();
$pdo = db();

$appointments = $pdo->prepare('
    SELECT a.*, u.FullName AS UserName
    FROM Appointments a
    JOIN Users u ON u.UserID = a.UserID
    WHERE a.DoctorID = ?
    ORDER BY a.AppointmentDate DESC
');
$appointments->execute([(int) $doctor['DoctorID']]);
$appointmentRows = $appointments->fetchAll();

$prescriptions = $pdo->prepare('
    SELECT p.*, u.FullName AS UserName, ph.Name AS PharmacyName
    FROM Prescriptions p
    JOIN Users u ON u.UserID = p.UserID
    JOIN Pharmacies ph ON ph.PharmacyID = p.PharmacyID
    WHERE p.DoctorID = ?
    ORDER BY p.CreatedAt DESC
');
$prescriptions->execute([(int) $doctor['DoctorID']]);
$prescriptionRows = $prescriptions->fetchAll();

render_app_start(
    'SilverCare Doctor Workspace',
    'doctor',
    'Doctor',
    'Doctor workflow',
    'Review appointments and prescriptions linked to your account.',
    'doctor',
    $doctor
);
?>
<section class="page-section split-grid">
    <div class="content-card">
        <div class="section-heading"><div><p class="eyebrow">Appointments</p><h3>Your patient visits</h3></div></div>
        <div class="timeline-list">
            <?php if (!$appointmentRows): ?><article class="timeline-card"><p class="small-note">No appointments assigned.</p></article><?php endif; ?>
            <?php foreach ($appointmentRows as $row): ?>
                <article class="timeline-card">
                    <h4><?= e($row['UserName']) ?></h4>
                    <p class="small-note"><?= e((string) $row['AppointmentDate']) ?></p>
                    <p><?= e($row['Notes']) ?></p>
                    <span class="status-pill <?= e(strtolower((string) $row['Status'])) ?>"><?= e($row['Status']) ?></span>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="content-card">
        <div class="section-heading"><div><p class="eyebrow">Prescriptions</p><h3>Your prescription records</h3></div></div>
        <div class="timeline-list">
            <?php if (!$prescriptionRows): ?><article class="timeline-card"><p class="small-note">No prescriptions assigned.</p></article><?php endif; ?>
            <?php foreach ($prescriptionRows as $row): ?>
                <article class="timeline-card">
                    <h4><?= e($row['UserName']) ?></h4>
                    <p class="small-note"><?= e($row['PharmacyName']) ?> | <?= e((string) $row['CreatedAt']) ?></p>
                    <p><?= e($row['MedicationDetails']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php render_app_end(); ?>
