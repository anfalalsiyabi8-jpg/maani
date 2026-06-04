<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$user = require_user_login();
$pdo = db();

if (isset($_GET['delete'])) {
    $delete = $pdo->prepare('DELETE FROM Prescriptions WHERE PrescriptionID = ? AND UserID = ?');
    $delete->execute([(int) $_GET['delete'], (int) $user['UserID']]);
    set_flash('success', 'Prescription removed.');
    redirect('prescriptions.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctorId = (int) ($_POST['doctor_id'] ?? 0);
    $pharmacyId = (int) ($_POST['pharmacy_id'] ?? 0);
    $medicationId = (int) ($_POST['medication_id'] ?? 0);

    if ($doctorId <= 0 || $pharmacyId <= 0 || $medicationId <= 0) {
        set_flash('error', 'Doctor, pharmacy, and medication selection are required.');
        redirect('prescriptions.php');
    }

    $medicationLookup = $pdo->prepare('
        SELECT Name, Dosage, ScheduleTime
        FROM Medications
        WHERE MedicationID = ? AND UserID = ?
        LIMIT 1
    ');
    $medicationLookup->execute([$medicationId, (int) $user['UserID']]);
    $medication = $medicationLookup->fetch();

    if (!$medication) {
        set_flash('error', 'Selected medication could not be found.');
        redirect('prescriptions.php');
    }

    $details = trim(sprintf(
        '%s | Dosage: %s',
        (string) $medication['Name'],
        (string) $medication['Dosage']
    ));

    $statement = $pdo->prepare('
        INSERT INTO Prescriptions (UserID, DoctorID, PharmacyID, MedicationDetails)
        VALUES (?, ?, ?, ?)
    ');
    $statement->execute([(int) $user['UserID'], $doctorId, $pharmacyId, $details]);
    set_flash('success', 'Prescription record created.');
    redirect('prescriptions.php');
}

$doctors = $pdo->query('SELECT DoctorID, FullName, Specialty FROM Doctors ORDER BY FullName ASC')->fetchAll();
$pharmacies = $pdo->query('SELECT PharmacyID, Name FROM Pharmacies ORDER BY Name ASC')->fetchAll();
$medicationsStatement = $pdo->prepare('
    SELECT MedicationID, Name, Dosage, ScheduleTime
    FROM Medications
    WHERE UserID = ?
    ORDER BY Name ASC, ScheduleTime ASC
');
$medicationsStatement->execute([(int) $user['UserID']]);
$medications = $medicationsStatement->fetchAll();
$statement = $pdo->prepare('
    SELECT p.*, d.FullName AS DoctorName, ph.Name AS PharmacyName
    FROM Prescriptions p
    LEFT JOIN Doctors d ON d.DoctorID = p.DoctorID
    LEFT JOIN Pharmacies ph ON ph.PharmacyID = p.PharmacyID
    WHERE p.UserID = ?
    ORDER BY p.CreatedAt DESC
');
$statement->execute([(int) $user['UserID']]);
$prescriptions = $statement->fetchAll();

render_app_start(
    'SilverCare Prescriptions',
    'prescriptions',
    'Prescriptions',
    'Doctor and pharmacy coordination',
    'This view reflects the links between user, doctor, pharmacy, and medication details.',
    'user',
    $user
);
?>
<section class="page-section split-grid">
    <div class="content-card">
        <div class="section-heading"><div><p class="eyebrow">Current records</p><h3>Prescription list</h3></div></div>
        <div class="timeline-list">
            <?php if (!$prescriptions): ?>
                <article class="timeline-card"><p class="small-note">No prescriptions yet.</p></article>
            <?php endif; ?>
            <?php foreach ($prescriptions as $prescription): ?>
                <article class="timeline-card">
                    <h4><?= e($prescription['DoctorName'] ?? 'Unknown doctor') ?></h4>
                    <p class="small-note">Pharmacy: <?= e($prescription['PharmacyName'] ?? 'Unknown pharmacy') ?></p>
                    <p><?= e($prescription['MedicationDetails']) ?></p>
                    <div class="button-row">
                        <span class="tag-pill"><?= e((string) $prescription['CreatedAt']) ?></span>
                        <a class="secondary-btn" href="prescriptions.php?delete=<?= e((string) $prescription['PrescriptionID']) ?>" onclick="return confirm('Delete this prescription?');">Delete</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="content-card">
        <div class="section-heading"><div><p class="eyebrow">Add record</p><h3>Create a prescription entry</h3></div></div>
        <form class="settings-form" method="post">
            <div class="field">
                <label for="doctor_id">Doctor</label>
                <select id="doctor_id" name="doctor_id" required>
                    <option value="">Select doctor</option>
                    <?php foreach ($doctors as $doctor): ?>
                        <option value="<?= e((string) $doctor['DoctorID']) ?>"><?= e($doctor['FullName']) ?> - <?= e($doctor['Specialty']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="pharmacy_id">Pharmacy</label>
                <select id="pharmacy_id" name="pharmacy_id" required>
                    <option value="">Select pharmacy</option>
                    <?php foreach ($pharmacies as $pharmacy): ?>
                        <option value="<?= e((string) $pharmacy['PharmacyID']) ?>"><?= e($pharmacy['Name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="medication_id">Medication</label>
                <select id="medication_id" name="medication_id" required>
                    <option value="">Select medication</option>
                    <?php foreach ($medications as $medication): ?>
                        <option value="<?= e((string) $medication['MedicationID']) ?>">
                            <?= e($medication['Name']) ?> - <?= e($medication['Dosage']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (!$medications): ?>
                    <p class="small-note">Add medications first before creating a prescription entry.</p>
                <?php endif; ?>
            </div>
            <div class="button-row"><button class="primary-btn" type="submit">Save prescription</button></div>
        </form>
    </div>
</section>
<?php render_app_end(); ?>
