<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$user = require_user_login();
$pdo = db();

if (isset($_GET['delete'])) {
    $delete = $pdo->prepare('DELETE FROM Medications WHERE MedicationID = ? AND UserID = ?');
    $delete->execute([(int) $_GET['delete'], (int) $user['UserID']]);
    set_flash('success', 'Medication removed.');
    redirect('medications.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $dosage = trim($_POST['dosage'] ?? '');
    $date = $_POST['schedule_date'] ?? '';
    $time = $_POST['schedule_time'] ?? '';
    $notes = trim($_POST['notes'] ?? '');

    if ($name === '' || $date === '' || $time === '') {
        set_flash('error', 'Medication name, date, and time are required.');
        redirect('medications.php');
    }

    $scheduleTime = $date . ' ' . $time . ':00';
    $statement = $pdo->prepare('
        INSERT INTO Medications (UserID, Name, Dosage, ScheduleTime, Notes)
        VALUES (?, ?, ?, ?, ?)
    ');
    $statement->execute([(int) $user['UserID'], $name, $dosage, $scheduleTime, $notes]);
    set_flash('success', 'Medication schedule saved.');
    redirect('medications.php');
}

$statement = $pdo->prepare('SELECT * FROM Medications WHERE UserID = ? ORDER BY ScheduleTime ASC');
$statement->execute([(int) $user['UserID']]);
$medications = $statement->fetchAll();

render_app_start(
    'SilverCare Medications',
    'medications',
    'Medications',
    'Medication schedules and adherence',
    'Built around the medication table with dosage, schedule time, and notes.',
    'user',
    $user
);
?>
<section class="page-section split-grid">
    <div class="content-card">
        <div class="section-heading"><div><p class="eyebrow">Medication list</p><h3>Saved reminders</h3></div></div>
        <div class="item-stack">
            <?php if (!$medications): ?>
                <article class="list-card"><p class="small-note">No medications added yet.</p></article>
            <?php endif; ?>
            <?php foreach ($medications as $medication): ?>
                <article class="list-card item-row">
                    <div>
                        <div class="med-time"><?= e((string) $medication['ScheduleTime']) ?></div>
                        <h4><?= e($medication['Name']) ?> - <?= e($medication['Dosage']) ?></h4>
                        <p class="small-note"><?= e($medication['Notes']) ?></p>
                    </div>
                    <div class="button-row">
                        <a class="secondary-btn" href="medications.php?delete=<?= e((string) $medication['MedicationID']) ?>" onclick="return confirm('Delete this medication?');">Delete</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="content-card">
        <div class="section-heading"><div><p class="eyebrow">Add medication</p><h3>Schedule a new reminder</h3></div></div>
        <form class="settings-form" method="post">
            <div class="field"><label for="name">Medication name</label><input id="name" name="name" type="text" required></div>
            <div class="field"><label for="dosage">Dosage</label><input id="dosage" name="dosage" type="text"></div>
            <div class="field-grid">
                <div class="field"><label for="schedule_date">Date</label><input id="schedule_date" name="schedule_date" type="date" required></div>
                <div class="field"><label for="schedule_time">Time</label><input id="schedule_time" name="schedule_time" type="time" required></div>
            </div>
            <div class="field"><label for="notes">Notes</label><textarea id="notes" name="notes"></textarea></div>
            <div class="button-row"><button class="primary-btn" type="submit">Save schedule</button></div>
        </form>
    </div>
</section>
<?php render_app_end(); ?>
