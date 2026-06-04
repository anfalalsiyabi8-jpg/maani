<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$user = require_user_login();
$pdo = db();

if (isset($_GET['delete'])) {
    $delete = $pdo->prepare('DELETE FROM Appointments WHERE AppointmentID = ? AND UserID = ?');
    $delete->execute([(int) $_GET['delete'], (int) $user['UserID']]);
    set_flash('success', 'Appointment removed.');
    redirect('appointments.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $doctorId = (int) ($_POST['doctor_id'] ?? 0);
    $date = $_POST['appointment_date'] ?? '';
    $time = $_POST['appointment_time'] ?? '';
    $notes = trim($_POST['notes'] ?? '');

    if ($doctorId <= 0 || $date === '' || $time === '') {
        set_flash('error', 'Doctor, date, and time are required.');
        redirect('appointments.php');
    }

    $appointmentDate = $date . ' ' . $time . ':00';
    $statement = $pdo->prepare('
        INSERT INTO Appointments (UserID, DoctorID, AppointmentDate, Status, Notes)
        VALUES (?, ?, ?, ?, ?)
    ');
    $statement->execute([(int) $user['UserID'], $doctorId, $appointmentDate, 'pending', $notes]);
    set_flash('success', 'Appointment request created.');
    redirect('appointments.php');
}

$doctors = $pdo->query('SELECT DoctorID, FullName, Specialty FROM Doctors ORDER BY FullName ASC')->fetchAll();
$statement = $pdo->prepare('
    SELECT a.*, d.FullName AS DoctorName, d.Specialty
    FROM Appointments a
    LEFT JOIN Doctors d ON d.DoctorID = a.DoctorID
    WHERE a.UserID = ?
    ORDER BY a.AppointmentDate ASC
');
$statement->execute([(int) $user['UserID']]);
$appointments = $statement->fetchAll();

render_app_start(
    'SilverCare Appointments',
    'appointments',
    'Appointments',
    'Manage doctor visits',
    'User, doctor, date, status, and notes map directly to the appointment schema.',
    'user',
    $user
);
?>
<section class="page-section split-grid">
    <div class="content-card">
        <div class="section-heading"><div><p class="eyebrow">Upcoming visits</p><h3>Appointment timeline</h3></div></div>
        <div class="timeline-list">
            <?php if (!$appointments): ?>
                <article class="timeline-card"><p class="small-note">No appointments yet.</p></article>
            <?php endif; ?>
            <?php foreach ($appointments as $appointment): ?>
                <article class="timeline-card">
                    <h4><?= e($appointment['DoctorName'] ?? 'Unknown doctor') ?></h4>
                    <p class="small-note"><?= e($appointment['Specialty'] ?? '') ?></p>
                    <p><?= e((string) $appointment['AppointmentDate']) ?></p>
                    <p><?= e($appointment['Notes']) ?></p>
                    <div class="button-row">
                        <span class="status-pill <?= e(strtolower((string) $appointment['Status'])) ?>"><?= e($appointment['Status']) ?></span>
                        <a class="secondary-btn" href="appointments.php?delete=<?= e((string) $appointment['AppointmentID']) ?>" onclick="return confirm('Delete this appointment?');">Delete</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="content-card">
        <div class="section-heading"><div><p class="eyebrow">Book visit</p><h3>Create an appointment request</h3></div></div>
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
            <div class="field-grid">
                <div class="field"><label for="appointment_date">Date</label><input id="appointment_date" name="appointment_date" type="date" required></div>
                <div class="field"><label for="appointment_time">Time</label><input id="appointment_time" name="appointment_time" type="time" required></div>
            </div>
            <div class="field"><label for="notes">Notes</label><textarea id="notes" name="notes"></textarea></div>
            <div class="button-row"><button class="primary-btn" type="submit">Request appointment</button></div>
        </form>
    </div>
</section>
<?php render_app_end(); ?>
