<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$admin = require_admin_login();
$pdo = db();

function admin_find(PDO $pdo, string $table, string $primaryKey, int $id): ?array
{
    $statement = $pdo->prepare("SELECT * FROM {$table} WHERE {$primaryKey} = ? LIMIT 1");
    $statement->execute([$id]);
    $row = $statement->fetch();

    return $row ?: null;
}

function selected_value(?array $record, string $key): string
{
    return $record[$key] ?? '';
}

if (isset($_GET['delete_entity'], $_GET['delete_id'])) {
    $deleteEntity = (string) $_GET['delete_entity'];
    $deleteId = (int) $_GET['delete_id'];

    $deleteMap = [
        'users' => ['Users', 'UserID'],
        'doctors' => ['Doctors', 'DoctorID'],
        'admins' => ['Admins', 'AdminID'],
        'pharmacies' => ['Pharmacies', 'PharmacyID'],
        'emergency_staff' => ['EmergencyStaff', 'EmergencyStaffID'],
        'medications' => ['Medications', 'MedicationID'],
        'appointments' => ['Appointments', 'AppointmentID'],
        'prescriptions' => ['Prescriptions', 'PrescriptionID'],
        'messages' => ['Messages', 'MessageID'],
        'emergencies' => ['Emergencies', 'EmergencyID'],
        'reports' => ['Reports', 'ReportID'],
    ];

    if (isset($deleteMap[$deleteEntity])) {
        [$table, $primaryKey] = $deleteMap[$deleteEntity];

        if ($deleteEntity === 'admins' && $deleteId === (int) $admin['AdminID']) {
            set_flash('error', 'You cannot delete the admin account you are using right now.');
            redirect('admin.php#admins');
        }

        $statement = $pdo->prepare("DELETE FROM {$table} WHERE {$primaryKey} = ?");
        $statement->execute([$deleteId]);
        set_flash('success', ucfirst($deleteEntity) . ' record deleted.');
        redirect('admin.php#' . $deleteEntity);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $entity = $_POST['entity'] ?? '';
    $editId = (int) ($_POST['edit_id'] ?? 0);

    switch ($entity) {
        case 'user':
            $fullName = trim($_POST['full_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($fullName === '' || $email === '') {
                set_flash('error', 'User full name and email are required.');
                redirect('admin.php#users');
            }

            if ($editId > 0) {
                if ($password !== '') {
                    $statement = $pdo->prepare('UPDATE Users SET FullName = ?, Email = ?, Phone = ?, Address = ?, PasswordHash = ? WHERE UserID = ?');
                    $statement->execute([$fullName, $email, $phone, $address, password_hash($password, PASSWORD_DEFAULT), $editId]);
                } else {
                    $statement = $pdo->prepare('UPDATE Users SET FullName = ?, Email = ?, Phone = ?, Address = ? WHERE UserID = ?');
                    $statement->execute([$fullName, $email, $phone, $address, $editId]);
                }
                update_account_link('user', $editId, $email, $password);
                set_flash('success', 'User updated.');
            } else {
                if ($password === '') {
                    set_flash('error', 'Password is required for a new user.');
                    redirect('admin.php#users');
                }
                $statement = $pdo->prepare('INSERT INTO Users (FullName, Email, PasswordHash, Phone, Address) VALUES (?, ?, ?, ?, ?)');
                $statement->execute([$fullName, $email, password_hash($password, PASSWORD_DEFAULT), $phone, $address]);
                update_account_link('user', (int) $pdo->lastInsertId(), $email, $password);
                set_flash('success', 'User created.');
            }
            redirect('admin.php#users');

        case 'doctor':
            $fullName = trim($_POST['full_name'] ?? '');
            $specialty = trim($_POST['specialty'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($fullName === '' || $email === '') {
                set_flash('error', 'Doctor name and email are required.');
                redirect('admin.php#doctors');
            }

            if ($editId > 0) {
                $statement = $pdo->prepare('UPDATE Doctors SET FullName = ?, Specialty = ?, Phone = ?, Email = ? WHERE DoctorID = ?');
                $statement->execute([$fullName, $specialty, $phone, $email, $editId]);
                if ($email !== '') {
                    update_account_link('doctor', $editId, $email, $password);
                }
                set_flash('success', 'Doctor updated.');
            } else {
                $statement = $pdo->prepare('INSERT INTO Doctors (FullName, Specialty, Phone, Email) VALUES (?, ?, ?, ?)');
                $statement->execute([$fullName, $specialty, $phone, $email]);
                if ($email !== '') {
                    update_account_link('doctor', (int) $pdo->lastInsertId(), $email, $password);
                }
                set_flash('success', 'Doctor created.');
            }
            redirect('admin.php#doctors');

        case 'admin_user':
            $fullName = trim($_POST['full_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($fullName === '' || $email === '') {
                set_flash('error', 'Admin full name and email are required.');
                redirect('admin.php#admins');
            }

            if ($editId > 0) {
                if ($password !== '') {
                    $statement = $pdo->prepare('UPDATE Admins SET FullName = ?, Email = ?, PasswordHash = ? WHERE AdminID = ?');
                    $statement->execute([$fullName, $email, password_hash($password, PASSWORD_DEFAULT), $editId]);
                } else {
                    $statement = $pdo->prepare('UPDATE Admins SET FullName = ?, Email = ? WHERE AdminID = ?');
                    $statement->execute([$fullName, $email, $editId]);
                }
                update_account_link('admin', $editId, $email, $password);
                set_flash('success', 'Admin updated.');
            } else {
                if ($password === '') {
                    set_flash('error', 'Password is required for a new admin.');
                    redirect('admin.php#admins');
                }
                $statement = $pdo->prepare('INSERT INTO Admins (FullName, Email, PasswordHash) VALUES (?, ?, ?)');
                $statement->execute([$fullName, $email, password_hash($password, PASSWORD_DEFAULT)]);
                update_account_link('admin', (int) $pdo->lastInsertId(), $email, $password);
                set_flash('success', 'Admin created.');
            }
            redirect('admin.php#admins');

        case 'pharmacy':
            $name = trim($_POST['name'] ?? '');
            $location = trim($_POST['location'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($name === '' || $email === '') {
                set_flash('error', 'Pharmacy name and account email are required.');
                redirect('admin.php#pharmacies');
            }

            if ($editId > 0) {
                $statement = $pdo->prepare('UPDATE Pharmacies SET Name = ?, Location = ?, Phone = ?, Email = ? WHERE PharmacyID = ?');
                $statement->execute([$name, $location, $phone, $email, $editId]);
                update_account_link('pharmacy', $editId, $email, $password);
                set_flash('success', 'Pharmacy updated.');
            } else {
                $statement = $pdo->prepare('INSERT INTO Pharmacies (Name, Location, Phone, Email) VALUES (?, ?, ?, ?)');
                $statement->execute([$name, $location, $phone, $email]);
                update_account_link('pharmacy', (int) $pdo->lastInsertId(), $email, $password);
                set_flash('success', 'Pharmacy created.');
            }
            redirect('admin.php#pharmacies');

        case 'emergency_staff_user':
            $fullName = trim($_POST['full_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $serviceName = trim($_POST['service_name'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($fullName === '' || $email === '') {
                set_flash('error', 'Emergency staff full name and email are required.');
                redirect('admin.php#emergency_staff');
            }

            if ($editId > 0) {
                $statement = $pdo->prepare('UPDATE EmergencyStaff SET FullName = ?, Email = ?, Phone = ?, ServiceName = ? WHERE EmergencyStaffID = ?');
                $statement->execute([$fullName, $email, $phone, $serviceName, $editId]);
                update_account_link('emergency', $editId, $email, $password);
                set_flash('success', 'Emergency staff updated.');
            } else {
                $statement = $pdo->prepare('INSERT INTO EmergencyStaff (FullName, Email, Phone, ServiceName) VALUES (?, ?, ?, ?)');
                $statement->execute([$fullName, $email, $phone, $serviceName]);
                update_account_link('emergency', (int) $pdo->lastInsertId(), $email, $password);
                set_flash('success', 'Emergency staff created.');
            }
            redirect('admin.php#emergency_staff');

        case 'medication':
            $userId = (int) ($_POST['user_id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $dosage = trim($_POST['dosage'] ?? '');
            $scheduleTime = trim($_POST['schedule_time'] ?? '');
            $notes = trim($_POST['notes'] ?? '');

            if ($userId <= 0 || $name === '' || $scheduleTime === '') {
                set_flash('error', 'Medication must have a user, name, and schedule time.');
                redirect('admin.php#medications');
            }

            if ($editId > 0) {
                $statement = $pdo->prepare('UPDATE Medications SET UserID = ?, Name = ?, Dosage = ?, ScheduleTime = ?, Notes = ? WHERE MedicationID = ?');
                $statement->execute([$userId, $name, $dosage, $scheduleTime, $notes, $editId]);
                set_flash('success', 'Medication updated.');
            } else {
                $statement = $pdo->prepare('INSERT INTO Medications (UserID, Name, Dosage, ScheduleTime, Notes) VALUES (?, ?, ?, ?, ?)');
                $statement->execute([$userId, $name, $dosage, $scheduleTime, $notes]);
                set_flash('success', 'Medication created.');
            }
            redirect('admin.php#medications');

        case 'appointment':
            $userId = (int) ($_POST['user_id'] ?? 0);
            $doctorId = (int) ($_POST['doctor_id'] ?? 0);
            $appointmentDate = trim($_POST['appointment_date'] ?? '');
            $status = trim($_POST['status'] ?? '');
            $notes = trim($_POST['notes'] ?? '');

            if ($userId <= 0 || $appointmentDate === '' || $status === '') {
                set_flash('error', 'Appointment must have a user, date, and status.');
                redirect('admin.php#appointments');
            }

            $doctorValue = $doctorId > 0 ? $doctorId : null;
            if ($editId > 0) {
                $statement = $pdo->prepare('UPDATE Appointments SET UserID = ?, DoctorID = ?, AppointmentDate = ?, Status = ?, Notes = ? WHERE AppointmentID = ?');
                $statement->execute([$userId, $doctorValue, $appointmentDate, $status, $notes, $editId]);
                set_flash('success', 'Appointment updated.');
            } else {
                $statement = $pdo->prepare('INSERT INTO Appointments (UserID, DoctorID, AppointmentDate, Status, Notes) VALUES (?, ?, ?, ?, ?)');
                $statement->execute([$userId, $doctorValue, $appointmentDate, $status, $notes]);
                set_flash('success', 'Appointment created.');
            }
            redirect('admin.php#appointments');

        case 'prescription':
            $userId = (int) ($_POST['user_id'] ?? 0);
            $doctorId = (int) ($_POST['doctor_id'] ?? 0);
            $pharmacyId = (int) ($_POST['pharmacy_id'] ?? 0);
            $details = trim($_POST['medication_details'] ?? '');

            if ($userId <= 0 || $doctorId <= 0 || $pharmacyId <= 0 || $details === '') {
                set_flash('error', 'Prescription must have user, doctor, pharmacy, and details.');
                redirect('admin.php#prescriptions');
            }

            if ($editId > 0) {
                $statement = $pdo->prepare('UPDATE Prescriptions SET UserID = ?, DoctorID = ?, PharmacyID = ?, MedicationDetails = ? WHERE PrescriptionID = ?');
                $statement->execute([$userId, $doctorId, $pharmacyId, $details, $editId]);
                set_flash('success', 'Prescription updated.');
            } else {
                $statement = $pdo->prepare('INSERT INTO Prescriptions (UserID, DoctorID, PharmacyID, MedicationDetails) VALUES (?, ?, ?, ?)');
                $statement->execute([$userId, $doctorId, $pharmacyId, $details]);
                set_flash('success', 'Prescription created.');
            }
            redirect('admin.php#prescriptions');

        case 'message':
            $senderId = (int) ($_POST['sender_id'] ?? 0);
            $receiverId = (int) ($_POST['receiver_id'] ?? 0);
            $messageText = trim($_POST['message_text'] ?? '');

            if ($senderId <= 0 || $receiverId <= 0 || $messageText === '') {
                set_flash('error', 'Message must have sender, receiver, and text.');
                redirect('admin.php#messages');
            }

            if ($editId > 0) {
                $statement = $pdo->prepare('UPDATE Messages SET SenderID = ?, ReceiverID = ?, MessageText = ? WHERE MessageID = ?');
                $statement->execute([$senderId, $receiverId, $messageText, $editId]);
                set_flash('success', 'Message updated.');
            } else {
                $statement = $pdo->prepare('INSERT INTO Messages (SenderID, ReceiverID, MessageText) VALUES (?, ?, ?)');
                $statement->execute([$senderId, $receiverId, $messageText]);
                set_flash('success', 'Message created.');
            }
            redirect('admin.php#messages');

        case 'emergency':
            $userId = (int) ($_POST['user_id'] ?? 0);
            $location = trim($_POST['location'] ?? '');
            $status = trim($_POST['status'] ?? '');

            if ($userId <= 0 || $location === '' || $status === '') {
                set_flash('error', 'Emergency must have user, location, and status.');
                redirect('admin.php#emergencies');
            }

            if ($editId > 0) {
                $statement = $pdo->prepare('UPDATE Emergencies SET UserID = ?, Location = ?, Status = ? WHERE EmergencyID = ?');
                $statement->execute([$userId, $location, $status, $editId]);
                set_flash('success', 'Emergency record updated.');
            } else {
                $statement = $pdo->prepare('INSERT INTO Emergencies (UserID, Location, Status) VALUES (?, ?, ?)');
                $statement->execute([$userId, $location, $status]);
                set_flash('success', 'Emergency record created.');
            }
            redirect('admin.php#emergencies');

        case 'report':
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');

            if ($title === '' || $description === '') {
                set_flash('error', 'Report title and description are required.');
                redirect('admin.php#reports');
            }

            if ($editId > 0) {
                $statement = $pdo->prepare('UPDATE Reports SET Title = ?, Description = ?, AdminID = ? WHERE ReportID = ?');
                $statement->execute([$title, $description, (int) $admin['AdminID'], $editId]);
                set_flash('success', 'Report updated.');
            } else {
                $statement = $pdo->prepare('INSERT INTO Reports (AdminID, Title, Description) VALUES (?, ?, ?)');
                $statement->execute([(int) $admin['AdminID'], $title, $description]);
                set_flash('success', 'Report created.');
            }
            redirect('admin.php#reports');
    }
}

$editUsers = isset($_GET['edit_user']) ? admin_find($pdo, 'Users', 'UserID', (int) $_GET['edit_user']) : null;
$editDoctors = isset($_GET['edit_doctor']) ? admin_find($pdo, 'Doctors', 'DoctorID', (int) $_GET['edit_doctor']) : null;
$editAdmins = isset($_GET['edit_admin']) ? admin_find($pdo, 'Admins', 'AdminID', (int) $_GET['edit_admin']) : null;
$editPharmacies = isset($_GET['edit_pharmacy']) ? admin_find($pdo, 'Pharmacies', 'PharmacyID', (int) $_GET['edit_pharmacy']) : null;
$editEmergencyStaff = isset($_GET['edit_emergency_staff']) ? admin_find($pdo, 'EmergencyStaff', 'EmergencyStaffID', (int) $_GET['edit_emergency_staff']) : null;
$editMedications = isset($_GET['edit_medication']) ? admin_find($pdo, 'Medications', 'MedicationID', (int) $_GET['edit_medication']) : null;
$editAppointments = isset($_GET['edit_appointment']) ? admin_find($pdo, 'Appointments', 'AppointmentID', (int) $_GET['edit_appointment']) : null;
$editPrescriptions = isset($_GET['edit_prescription']) ? admin_find($pdo, 'Prescriptions', 'PrescriptionID', (int) $_GET['edit_prescription']) : null;
$editMessages = isset($_GET['edit_message']) ? admin_find($pdo, 'Messages', 'MessageID', (int) $_GET['edit_message']) : null;
$editEmergencies = isset($_GET['edit_emergency']) ? admin_find($pdo, 'Emergencies', 'EmergencyID', (int) $_GET['edit_emergency']) : null;
$editReports = isset($_GET['edit_report']) ? admin_find($pdo, 'Reports', 'ReportID', (int) $_GET['edit_report']) : null;

$users = $pdo->query('SELECT UserID, FullName, Email, Phone, Address, CreatedAt FROM Users ORDER BY CreatedAt DESC')->fetchAll();
$doctors = $pdo->query('SELECT DoctorID, FullName, Specialty, Phone, Email FROM Doctors ORDER BY FullName ASC')->fetchAll();
$admins = $pdo->query('SELECT AdminID, FullName, Email FROM Admins ORDER BY FullName ASC')->fetchAll();
$pharmacies = $pdo->query('SELECT PharmacyID, Name, Location, Phone, Email FROM Pharmacies ORDER BY Name ASC')->fetchAll();
$emergencyStaffRows = $pdo->query('SELECT EmergencyStaffID, FullName, Email, Phone, ServiceName FROM EmergencyStaff ORDER BY FullName ASC')->fetchAll();
$medications = $pdo->query('
    SELECT m.*, u.FullName AS UserName
    FROM Medications m
    JOIN Users u ON u.UserID = m.UserID
    ORDER BY m.ScheduleTime DESC
')->fetchAll();
$appointments = $pdo->query('
    SELECT a.*, u.FullName AS UserName, d.FullName AS DoctorName
    FROM Appointments a
    JOIN Users u ON u.UserID = a.UserID
    LEFT JOIN Doctors d ON d.DoctorID = a.DoctorID
    ORDER BY a.AppointmentDate DESC
')->fetchAll();
$prescriptions = $pdo->query('
    SELECT p.*, u.FullName AS UserName, d.FullName AS DoctorName, ph.Name AS PharmacyName
    FROM Prescriptions p
    JOIN Users u ON u.UserID = p.UserID
    JOIN Doctors d ON d.DoctorID = p.DoctorID
    JOIN Pharmacies ph ON ph.PharmacyID = p.PharmacyID
    ORDER BY p.CreatedAt DESC
')->fetchAll();
$messages = $pdo->query('
    SELECT m.*, sender.FullName AS SenderName, receiver.FullName AS ReceiverName
    FROM Messages m
    JOIN Users sender ON sender.UserID = m.SenderID
    JOIN Users receiver ON receiver.UserID = m.ReceiverID
    ORDER BY m.SentAt DESC
')->fetchAll();
$emergencies = $pdo->query('
    SELECT e.*, u.FullName AS UserName
    FROM Emergencies e
    JOIN Users u ON u.UserID = e.UserID
    ORDER BY e.CreatedAt DESC
')->fetchAll();
$reports = $pdo->query('
    SELECT r.*, a.FullName AS AdminName
    FROM Reports r
    LEFT JOIN Admins a ON a.AdminID = r.AdminID
    ORDER BY r.CreatedAt DESC
')->fetchAll();

$counts = [
    'users' => count($users),
    'doctors' => count($doctors),
    'admins' => count($admins),
    'pharmacies' => count($pharmacies),
    'emergency_staff' => count($emergencyStaffRows),
    'medications' => count($medications),
    'appointments' => count($appointments),
    'prescriptions' => count($prescriptions),
    'messages' => count($messages),
    'emergencies' => count($emergencies),
    'reports' => count($reports),
];

render_app_start(
    'SilverCare Admin Dashboard',
    'admin',
    'Admin',
    'Manage every SilverCare module',
    'Create, edit, and delete data across users, staff, appointments, medications, prescriptions, messages, emergencies, and reports.',
    'admin',
    $admin
);
?>
<section class="page-section">
    <div class="stats-grid">
        <article class="metric-card"><p>Users</p><strong><?= e((string) $counts['users']) ?></strong><span class="small-note">Registered accounts</span></article>
        <article class="metric-card"><p>Doctors</p><strong><?= e((string) $counts['doctors']) ?></strong><span class="small-note">Medical staff</span></article>
        <article class="metric-card"><p>Appointments</p><strong><?= e((string) $counts['appointments']) ?></strong><span class="small-note">Visit records</span></article>
        <article class="metric-card"><p>Emergencies</p><strong><?= e((string) $counts['emergencies']) ?></strong><span class="small-note">SOS records</span></article>
    </div>
</section>

<section class="page-section" id="users">
    <div class="split-grid">
        <div class="content-card">
            <div class="section-heading"><div><p class="eyebrow">Users</p><h3><?= $editUsers ? 'Edit user' : 'Create user' ?></h3></div></div>
            <form class="settings-form" method="post">
                <input type="hidden" name="entity" value="user">
                <input type="hidden" name="edit_id" value="<?= e((string) ($editUsers['UserID'] ?? 0)) ?>">
                <div class="field-grid">
                    <div class="field"><label for="user_full_name">Full name</label><input id="user_full_name" name="full_name" type="text" value="<?= e(selected_value($editUsers, 'FullName')) ?>" required></div>
                    <div class="field"><label for="user_phone">Phone</label><input id="user_phone" name="phone" type="text" value="<?= e(selected_value($editUsers, 'Phone')) ?>"></div>
                </div>
                <div class="field"><label for="user_email">Email</label><input id="user_email" name="email" type="email" value="<?= e(selected_value($editUsers, 'Email')) ?>" required></div>
                <div class="field"><label for="user_address">Address</label><textarea id="user_address" name="address"><?= e(selected_value($editUsers, 'Address')) ?></textarea></div>
                <div class="field"><label for="user_password">Password <?= $editUsers ? '(leave blank to keep current)' : '' ?></label><input id="user_password" name="password" type="password"></div>
                <div class="button-row">
                    <button class="primary-btn" type="submit"><?= $editUsers ? 'Update user' : 'Create user' ?></button>
                    <?php if ($editUsers): ?><a class="secondary-btn" href="admin.php#users">Cancel</a><?php endif; ?>
                </div>
            </form>
        </div>
        <div class="content-card">
            <div class="section-heading"><div><p class="eyebrow">Current users</p><h3>User records</h3></div></div>
            <div class="timeline-list">
                <?php foreach ($users as $row): ?>
                    <article class="timeline-card">
                        <h4><?= e($row['FullName']) ?></h4>
                        <p class="small-note"><?= e($row['Email']) ?> | <?= e($row['Phone']) ?></p>
                        <p><?= e($row['Address']) ?></p>
                        <div class="button-row">
                            <a class="secondary-btn" href="admin.php?edit_user=<?= e((string) $row['UserID']) ?>#users">Edit</a>
                            <a class="danger-btn" href="admin.php?delete_entity=users&delete_id=<?= e((string) $row['UserID']) ?>" onclick="return confirm('Delete this user and related records?');">Delete</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="page-section" id="doctors">
    <div class="split-grid">
        <div class="content-card">
            <div class="section-heading"><div><p class="eyebrow">Doctors</p><h3><?= $editDoctors ? 'Edit doctor' : 'Create doctor' ?></h3></div></div>
            <form class="settings-form" method="post">
                <input type="hidden" name="entity" value="doctor">
                <input type="hidden" name="edit_id" value="<?= e((string) ($editDoctors['DoctorID'] ?? 0)) ?>">
                <div class="field"><label for="doctor_full_name">Full name</label><input id="doctor_full_name" name="full_name" type="text" value="<?= e(selected_value($editDoctors, 'FullName')) ?>" required></div>
                <div class="field"><label for="doctor_specialty">Specialty</label><input id="doctor_specialty" name="specialty" type="text" value="<?= e(selected_value($editDoctors, 'Specialty')) ?>"></div>
                <div class="field-grid">
                    <div class="field"><label for="doctor_phone">Phone</label><input id="doctor_phone" name="phone" type="text" value="<?= e(selected_value($editDoctors, 'Phone')) ?>"></div>
                    <div class="field"><label for="doctor_email">Email</label><input id="doctor_email" name="email" type="email" value="<?= e(selected_value($editDoctors, 'Email')) ?>"></div>
                </div>
                <div class="field"><label for="doctor_password">Password <?= $editDoctors ? '(leave blank to keep current)' : '(defaults to password123 if blank)' ?></label><input id="doctor_password" name="password" type="password"></div>
                <div class="button-row">
                    <button class="primary-btn" type="submit"><?= $editDoctors ? 'Update doctor' : 'Create doctor' ?></button>
                    <?php if ($editDoctors): ?><a class="secondary-btn" href="admin.php#doctors">Cancel</a><?php endif; ?>
                </div>
            </form>
        </div>
        <div class="content-card">
            <div class="section-heading"><div><p class="eyebrow">Current doctors</p><h3>Doctor records</h3></div></div>
            <div class="timeline-list">
                <?php foreach ($doctors as $row): ?>
                    <article class="timeline-card">
                        <h4><?= e($row['FullName']) ?></h4>
                        <p class="small-note"><?= e($row['Specialty']) ?></p>
                        <p><?= e($row['Email']) ?> | <?= e($row['Phone']) ?></p>
                        <div class="button-row">
                            <a class="secondary-btn" href="admin.php?edit_doctor=<?= e((string) $row['DoctorID']) ?>#doctors">Edit</a>
                            <a class="danger-btn" href="admin.php?delete_entity=doctors&delete_id=<?= e((string) $row['DoctorID']) ?>" onclick="return confirm('Delete this doctor?');">Delete</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="page-section" id="admins">
    <div class="split-grid">
        <div class="content-card">
            <div class="section-heading"><div><p class="eyebrow">Admins</p><h3><?= $editAdmins ? 'Edit admin' : 'Create admin' ?></h3></div></div>
            <form class="settings-form" method="post">
                <input type="hidden" name="entity" value="admin_user">
                <input type="hidden" name="edit_id" value="<?= e((string) ($editAdmins['AdminID'] ?? 0)) ?>">
                <div class="field"><label for="admin_full_name">Full name</label><input id="admin_full_name" name="full_name" type="text" value="<?= e(selected_value($editAdmins, 'FullName')) ?>" required></div>
                <div class="field"><label for="admin_email">Email</label><input id="admin_email" name="email" type="email" value="<?= e(selected_value($editAdmins, 'Email')) ?>" required></div>
                <div class="field"><label for="admin_password">Password <?= $editAdmins ? '(leave blank to keep current)' : '' ?></label><input id="admin_password" name="password" type="password"></div>
                <div class="button-row">
                    <button class="primary-btn" type="submit"><?= $editAdmins ? 'Update admin' : 'Create admin' ?></button>
                    <?php if ($editAdmins): ?><a class="secondary-btn" href="admin.php#admins">Cancel</a><?php endif; ?>
                </div>
            </form>
        </div>
        <div class="content-card">
            <div class="section-heading"><div><p class="eyebrow">Current admins</p><h3>Admin records</h3></div></div>
            <div class="timeline-list">
                <?php foreach ($admins as $row): ?>
                    <article class="timeline-card">
                        <h4><?= e($row['FullName']) ?></h4>
                        <p class="small-note"><?= e($row['Email']) ?></p>
                        <div class="button-row">
                            <a class="secondary-btn" href="admin.php?edit_admin=<?= e((string) $row['AdminID']) ?>#admins">Edit</a>
                            <a class="danger-btn" href="admin.php?delete_entity=admins&delete_id=<?= e((string) $row['AdminID']) ?>" onclick="return confirm('Delete this admin?');">Delete</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
 </section>

<section class="page-section" id="pharmacies">
    <div class="split-grid">
        <div class="content-card">
            <div class="section-heading"><div><p class="eyebrow">Pharmacies</p><h3><?= $editPharmacies ? 'Edit pharmacy' : 'Create pharmacy' ?></h3></div></div>
            <form class="settings-form" method="post">
                <input type="hidden" name="entity" value="pharmacy">
                <input type="hidden" name="edit_id" value="<?= e((string) ($editPharmacies['PharmacyID'] ?? 0)) ?>">
                <div class="field"><label for="pharmacy_name">Name</label><input id="pharmacy_name" name="name" type="text" value="<?= e(selected_value($editPharmacies, 'Name')) ?>" required></div>
                <div class="field"><label for="pharmacy_location">Location</label><textarea id="pharmacy_location" name="location"><?= e(selected_value($editPharmacies, 'Location')) ?></textarea></div>
                <div class="field"><label for="pharmacy_phone">Phone</label><input id="pharmacy_phone" name="phone" type="text" value="<?= e(selected_value($editPharmacies, 'Phone')) ?>"></div>
                <div class="field"><label for="pharmacy_email">Account email</label><input id="pharmacy_email" name="email" type="email" value="<?= e(selected_value($editPharmacies, 'Email')) ?>" required></div>
                <div class="field"><label for="pharmacy_password">Password <?= $editPharmacies ? '(leave blank to keep current)' : '(defaults to password123 if blank)' ?></label><input id="pharmacy_password" name="password" type="password"></div>
                <div class="button-row">
                    <button class="primary-btn" type="submit"><?= $editPharmacies ? 'Update pharmacy' : 'Create pharmacy' ?></button>
                    <?php if ($editPharmacies): ?><a class="secondary-btn" href="admin.php#pharmacies">Cancel</a><?php endif; ?>
                </div>
            </form>
        </div>
        <div class="content-card">
            <div class="section-heading"><div><p class="eyebrow">Current pharmacies</p><h3>Pharmacy records</h3></div></div>
            <div class="timeline-list">
                <?php foreach ($pharmacies as $row): ?>
                    <article class="timeline-card">
                        <h4><?= e($row['Name']) ?></h4>
                        <p class="small-note"><?= e($row['Phone']) ?> | <?= e($row['Email']) ?></p>
                        <p><?= e($row['Location']) ?></p>
                        <div class="button-row">
                            <a class="secondary-btn" href="admin.php?edit_pharmacy=<?= e((string) $row['PharmacyID']) ?>#pharmacies">Edit</a>
                            <a class="danger-btn" href="admin.php?delete_entity=pharmacies&delete_id=<?= e((string) $row['PharmacyID']) ?>" onclick="return confirm('Delete this pharmacy?');">Delete</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="page-section" id="emergency_staff">
    <div class="split-grid">
        <div class="content-card">
            <div class="section-heading"><div><p class="eyebrow">Emergency staff</p><h3><?= $editEmergencyStaff ? 'Edit emergency staff' : 'Create emergency staff' ?></h3></div></div>
            <form class="settings-form" method="post">
                <input type="hidden" name="entity" value="emergency_staff_user">
                <input type="hidden" name="edit_id" value="<?= e((string) ($editEmergencyStaff['EmergencyStaffID'] ?? 0)) ?>">
                <div class="field"><label for="staff_full_name">Full name</label><input id="staff_full_name" name="full_name" type="text" value="<?= e(selected_value($editEmergencyStaff, 'FullName')) ?>" required></div>
                <div class="field"><label for="staff_email">Email</label><input id="staff_email" name="email" type="email" value="<?= e(selected_value($editEmergencyStaff, 'Email')) ?>" required></div>
                <div class="field-grid">
                    <div class="field"><label for="staff_phone">Phone</label><input id="staff_phone" name="phone" type="text" value="<?= e(selected_value($editEmergencyStaff, 'Phone')) ?>"></div>
                    <div class="field"><label for="staff_service_name">Service name</label><input id="staff_service_name" name="service_name" type="text" value="<?= e(selected_value($editEmergencyStaff, 'ServiceName')) ?>"></div>
                </div>
                <div class="field"><label for="staff_password">Password <?= $editEmergencyStaff ? '(leave blank to keep current)' : '(defaults to password123 if blank)' ?></label><input id="staff_password" name="password" type="password"></div>
                <div class="button-row">
                    <button class="primary-btn" type="submit"><?= $editEmergencyStaff ? 'Update emergency staff' : 'Create emergency staff' ?></button>
                    <?php if ($editEmergencyStaff): ?><a class="secondary-btn" href="admin.php#emergency_staff">Cancel</a><?php endif; ?>
                </div>
            </form>
        </div>
        <div class="content-card">
            <div class="section-heading"><div><p class="eyebrow">Current emergency staff</p><h3>Emergency staff records</h3></div></div>
            <div class="timeline-list">
                <?php foreach ($emergencyStaffRows as $row): ?>
                    <article class="timeline-card">
                        <h4><?= e($row['FullName']) ?></h4>
                        <p class="small-note"><?= e($row['Email']) ?> | <?= e($row['Phone']) ?></p>
                        <p><?= e($row['ServiceName']) ?></p>
                        <div class="button-row">
                            <a class="secondary-btn" href="admin.php?edit_emergency_staff=<?= e((string) $row['EmergencyStaffID']) ?>#emergency_staff">Edit</a>
                            <a class="danger-btn" href="admin.php?delete_entity=emergency_staff&delete_id=<?= e((string) $row['EmergencyStaffID']) ?>" onclick="return confirm('Delete this emergency staff record?');">Delete</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="page-section" id="medications">
    <div class="split-grid">
        <div class="content-card">
            <div class="section-heading"><div><p class="eyebrow">Medications</p><h3><?= $editMedications ? 'Edit medication' : 'Create medication' ?></h3></div></div>
            <form class="settings-form" method="post">
                <input type="hidden" name="entity" value="medication">
                <input type="hidden" name="edit_id" value="<?= e((string) ($editMedications['MedicationID'] ?? 0)) ?>">
                <div class="field">
                    <label for="med_user_id">User</label>
                    <select id="med_user_id" name="user_id" required>
                        <option value="">Select user</option>
                        <?php foreach ($users as $row): ?>
                            <option value="<?= e((string) $row['UserID']) ?>" <?= (string) ($editMedications['UserID'] ?? '') === (string) $row['UserID'] ? 'selected' : '' ?>><?= e($row['FullName']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field-grid">
                    <div class="field"><label for="med_name">Medication</label><input id="med_name" name="name" type="text" value="<?= e(selected_value($editMedications, 'Name')) ?>" required></div>
                    <div class="field"><label for="med_dosage">Dosage</label><input id="med_dosage" name="dosage" type="text" value="<?= e(selected_value($editMedications, 'Dosage')) ?>"></div>
                </div>
                <div class="field"><label for="med_schedule_time">Schedule time</label><input id="med_schedule_time" name="schedule_time" type="datetime-local" value="<?= e(isset($editMedications['ScheduleTime']) ? str_replace(' ', 'T', substr((string) $editMedications['ScheduleTime'], 0, 16)) : '') ?>" required></div>
                <div class="field"><label for="med_notes">Notes</label><textarea id="med_notes" name="notes"><?= e(selected_value($editMedications, 'Notes')) ?></textarea></div>
                <div class="button-row">
                    <button class="primary-btn" type="submit"><?= $editMedications ? 'Update medication' : 'Create medication' ?></button>
                    <?php if ($editMedications): ?><a class="secondary-btn" href="admin.php#medications">Cancel</a><?php endif; ?>
                </div>
            </form>
        </div>
        <div class="content-card">
            <div class="section-heading"><div><p class="eyebrow">Medication records</p><h3>All medications</h3></div></div>
            <div class="timeline-list">
                <?php foreach ($medications as $row): ?>
                    <article class="timeline-card">
                        <h4><?= e($row['UserName']) ?> - <?= e($row['Name']) ?></h4>
                        <p class="small-note"><?= e((string) $row['ScheduleTime']) ?> | <?= e($row['Dosage']) ?></p>
                        <p><?= e($row['Notes']) ?></p>
                        <div class="button-row">
                            <a class="secondary-btn" href="admin.php?edit_medication=<?= e((string) $row['MedicationID']) ?>#medications">Edit</a>
                            <a class="danger-btn" href="admin.php?delete_entity=medications&delete_id=<?= e((string) $row['MedicationID']) ?>" onclick="return confirm('Delete this medication?');">Delete</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="page-section" id="appointments">
    <div class="split-grid">
        <div class="content-card">
            <div class="section-heading"><div><p class="eyebrow">Appointments</p><h3><?= $editAppointments ? 'Edit appointment' : 'Create appointment' ?></h3></div></div>
            <form class="settings-form" method="post">
                <input type="hidden" name="entity" value="appointment">
                <input type="hidden" name="edit_id" value="<?= e((string) ($editAppointments['AppointmentID'] ?? 0)) ?>">
                <div class="field"><label for="appt_user_id">User</label>
                    <select id="appt_user_id" name="user_id" required>
                        <option value="">Select user</option>
                        <?php foreach ($users as $row): ?>
                            <option value="<?= e((string) $row['UserID']) ?>" <?= (string) ($editAppointments['UserID'] ?? '') === (string) $row['UserID'] ? 'selected' : '' ?>><?= e($row['FullName']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field"><label for="appt_doctor_id">Doctor</label>
                    <select id="appt_doctor_id" name="doctor_id">
                        <option value="">Unassigned</option>
                        <?php foreach ($doctors as $row): ?>
                            <option value="<?= e((string) $row['DoctorID']) ?>" <?= (string) ($editAppointments['DoctorID'] ?? '') === (string) $row['DoctorID'] ? 'selected' : '' ?>><?= e($row['FullName']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field-grid">
                    <div class="field"><label for="appt_date">Appointment date</label><input id="appt_date" name="appointment_date" type="datetime-local" value="<?= e(isset($editAppointments['AppointmentDate']) ? str_replace(' ', 'T', substr((string) $editAppointments['AppointmentDate'], 0, 16)) : '') ?>" required></div>
                    <div class="field"><label for="appt_status">Status</label><input id="appt_status" name="status" type="text" value="<?= e(selected_value($editAppointments, 'Status')) ?>" required></div>
                </div>
                <div class="field"><label for="appt_notes">Notes</label><textarea id="appt_notes" name="notes"><?= e(selected_value($editAppointments, 'Notes')) ?></textarea></div>
                <div class="button-row">
                    <button class="primary-btn" type="submit"><?= $editAppointments ? 'Update appointment' : 'Create appointment' ?></button>
                    <?php if ($editAppointments): ?><a class="secondary-btn" href="admin.php#appointments">Cancel</a><?php endif; ?>
                </div>
            </form>
        </div>
        <div class="content-card">
            <div class="section-heading"><div><p class="eyebrow">Appointment records</p><h3>All appointments</h3></div></div>
            <div class="timeline-list">
                <?php foreach ($appointments as $row): ?>
                    <article class="timeline-card">
                        <h4><?= e($row['UserName']) ?> with <?= e($row['DoctorName'] ?? 'No doctor') ?></h4>
                        <p class="small-note"><?= e((string) $row['AppointmentDate']) ?></p>
                        <p><?= e($row['Notes']) ?></p>
                        <div class="button-row">
                            <span class="status-pill <?= e(strtolower((string) $row['Status'])) ?>"><?= e($row['Status']) ?></span>
                            <a class="secondary-btn" href="admin.php?edit_appointment=<?= e((string) $row['AppointmentID']) ?>#appointments">Edit</a>
                            <a class="danger-btn" href="admin.php?delete_entity=appointments&delete_id=<?= e((string) $row['AppointmentID']) ?>" onclick="return confirm('Delete this appointment?');">Delete</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="page-section" id="prescriptions">
    <div class="split-grid">
        <div class="content-card">
            <div class="section-heading"><div><p class="eyebrow">Prescriptions</p><h3><?= $editPrescriptions ? 'Edit prescription' : 'Create prescription' ?></h3></div></div>
            <form class="settings-form" method="post">
                <input type="hidden" name="entity" value="prescription">
                <input type="hidden" name="edit_id" value="<?= e((string) ($editPrescriptions['PrescriptionID'] ?? 0)) ?>">
                <div class="field"><label for="pre_user_id">User</label>
                    <select id="pre_user_id" name="user_id" required>
                        <option value="">Select user</option>
                        <?php foreach ($users as $row): ?>
                            <option value="<?= e((string) $row['UserID']) ?>" <?= (string) ($editPrescriptions['UserID'] ?? '') === (string) $row['UserID'] ? 'selected' : '' ?>><?= e($row['FullName']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field-grid">
                    <div class="field"><label for="pre_doctor_id">Doctor</label>
                        <select id="pre_doctor_id" name="doctor_id" required>
                            <option value="">Select doctor</option>
                            <?php foreach ($doctors as $row): ?>
                                <option value="<?= e((string) $row['DoctorID']) ?>" <?= (string) ($editPrescriptions['DoctorID'] ?? '') === (string) $row['DoctorID'] ? 'selected' : '' ?>><?= e($row['FullName']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field"><label for="pre_pharmacy_id">Pharmacy</label>
                        <select id="pre_pharmacy_id" name="pharmacy_id" required>
                            <option value="">Select pharmacy</option>
                            <?php foreach ($pharmacies as $row): ?>
                                <option value="<?= e((string) $row['PharmacyID']) ?>" <?= (string) ($editPrescriptions['PharmacyID'] ?? '') === (string) $row['PharmacyID'] ? 'selected' : '' ?>><?= e($row['Name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="field"><label for="pre_details">Medication details</label><textarea id="pre_details" name="medication_details" required><?= e(selected_value($editPrescriptions, 'MedicationDetails')) ?></textarea></div>
                <div class="button-row">
                    <button class="primary-btn" type="submit"><?= $editPrescriptions ? 'Update prescription' : 'Create prescription' ?></button>
                    <?php if ($editPrescriptions): ?><a class="secondary-btn" href="admin.php#prescriptions">Cancel</a><?php endif; ?>
                </div>
            </form>
        </div>
        <div class="content-card">
            <div class="section-heading"><div><p class="eyebrow">Prescription records</p><h3>All prescriptions</h3></div></div>
            <div class="timeline-list">
                <?php foreach ($prescriptions as $row): ?>
                    <article class="timeline-card">
                        <h4><?= e($row['UserName']) ?> - <?= e($row['DoctorName']) ?></h4>
                        <p class="small-note"><?= e($row['PharmacyName']) ?> | <?= e((string) $row['CreatedAt']) ?></p>
                        <p><?= e($row['MedicationDetails']) ?></p>
                        <div class="button-row">
                            <a class="secondary-btn" href="admin.php?edit_prescription=<?= e((string) $row['PrescriptionID']) ?>#prescriptions">Edit</a>
                            <a class="danger-btn" href="admin.php?delete_entity=prescriptions&delete_id=<?= e((string) $row['PrescriptionID']) ?>" onclick="return confirm('Delete this prescription?');">Delete</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="page-section" id="messages">
    <div class="split-grid">
        <div class="content-card">
            <div class="section-heading"><div><p class="eyebrow">Messages</p><h3><?= $editMessages ? 'Edit message' : 'Create message' ?></h3></div></div>
            <form class="settings-form" method="post">
                <input type="hidden" name="entity" value="message">
                <input type="hidden" name="edit_id" value="<?= e((string) ($editMessages['MessageID'] ?? 0)) ?>">
                <div class="field-grid">
                    <div class="field"><label for="msg_sender_id">Sender</label>
                        <select id="msg_sender_id" name="sender_id" required>
                            <option value="">Select sender</option>
                            <?php foreach ($users as $row): ?>
                                <option value="<?= e((string) $row['UserID']) ?>" <?= (string) ($editMessages['SenderID'] ?? '') === (string) $row['UserID'] ? 'selected' : '' ?>><?= e($row['FullName']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field"><label for="msg_receiver_id">Receiver</label>
                        <select id="msg_receiver_id" name="receiver_id" required>
                            <option value="">Select receiver</option>
                            <?php foreach ($users as $row): ?>
                                <option value="<?= e((string) $row['UserID']) ?>" <?= (string) ($editMessages['ReceiverID'] ?? '') === (string) $row['UserID'] ? 'selected' : '' ?>><?= e($row['FullName']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="field"><label for="msg_text">Message text</label><textarea id="msg_text" name="message_text" required><?= e(selected_value($editMessages, 'MessageText')) ?></textarea></div>
                <div class="button-row">
                    <button class="primary-btn" type="submit"><?= $editMessages ? 'Update message' : 'Create message' ?></button>
                    <?php if ($editMessages): ?><a class="secondary-btn" href="admin.php#messages">Cancel</a><?php endif; ?>
                </div>
            </form>
        </div>
        <div class="content-card">
            <div class="section-heading"><div><p class="eyebrow">Message records</p><h3>All messages</h3></div></div>
            <div class="timeline-list">
                <?php foreach ($messages as $row): ?>
                    <article class="timeline-card">
                        <h4><?= e($row['SenderName']) ?> -> <?= e($row['ReceiverName']) ?></h4>
                        <p class="small-note"><?= e((string) $row['SentAt']) ?></p>
                        <p><?= e($row['MessageText']) ?></p>
                        <div class="button-row">
                            <a class="secondary-btn" href="admin.php?edit_message=<?= e((string) $row['MessageID']) ?>#messages">Edit</a>
                            <a class="danger-btn" href="admin.php?delete_entity=messages&delete_id=<?= e((string) $row['MessageID']) ?>" onclick="return confirm('Delete this message?');">Delete</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="page-section" id="emergencies">
    <div class="split-grid">
        <div class="content-card">
            <div class="section-heading"><div><p class="eyebrow">Emergencies</p><h3><?= $editEmergencies ? 'Edit emergency' : 'Create emergency' ?></h3></div></div>
            <form class="settings-form" method="post">
                <input type="hidden" name="entity" value="emergency">
                <input type="hidden" name="edit_id" value="<?= e((string) ($editEmergencies['EmergencyID'] ?? 0)) ?>">
                <div class="field"><label for="em_user_id">User</label>
                    <select id="em_user_id" name="user_id" required>
                        <option value="">Select user</option>
                        <?php foreach ($users as $row): ?>
                            <option value="<?= e((string) $row['UserID']) ?>" <?= (string) ($editEmergencies['UserID'] ?? '') === (string) $row['UserID'] ? 'selected' : '' ?>><?= e($row['FullName']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field"><label for="em_location">Location</label><input id="em_location" name="location" type="text" value="<?= e(selected_value($editEmergencies, 'Location')) ?>" required></div>
                <div class="field"><label for="em_status">Status</label><input id="em_status" name="status" type="text" value="<?= e(selected_value($editEmergencies, 'Status')) ?>" required></div>
                <div class="button-row">
                    <button class="primary-btn" type="submit"><?= $editEmergencies ? 'Update emergency' : 'Create emergency' ?></button>
                    <?php if ($editEmergencies): ?><a class="secondary-btn" href="admin.php#emergencies">Cancel</a><?php endif; ?>
                </div>
            </form>
        </div>
        <div class="content-card">
            <div class="section-heading"><div><p class="eyebrow">Emergency records</p><h3>All emergency alerts</h3></div></div>
            <div class="timeline-list">
                <?php foreach ($emergencies as $row): ?>
                    <article class="timeline-card">
                        <h4><?= e($row['UserName']) ?></h4>
                        <p class="small-note"><?= e($row['Location']) ?> | <?= e((string) $row['CreatedAt']) ?></p>
                        <div class="button-row">
                            <span class="status-pill pending"><?= e($row['Status']) ?></span>
                            <a class="secondary-btn" href="admin.php?edit_emergency=<?= e((string) $row['EmergencyID']) ?>#emergencies">Edit</a>
                            <a class="danger-btn" href="admin.php?delete_entity=emergencies&delete_id=<?= e((string) $row['EmergencyID']) ?>" onclick="return confirm('Delete this emergency record?');">Delete</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="page-section" id="reports">
    <div class="split-grid">
        <div class="content-card">
            <div class="section-heading"><div><p class="eyebrow">Reports</p><h3><?= $editReports ? 'Edit report' : 'Create report' ?></h3></div></div>
            <form class="settings-form" method="post">
                <input type="hidden" name="entity" value="report">
                <input type="hidden" name="edit_id" value="<?= e((string) ($editReports['ReportID'] ?? 0)) ?>">
                <div class="field"><label for="report_title">Title</label><input id="report_title" name="title" type="text" value="<?= e(selected_value($editReports, 'Title')) ?>" required></div>
                <div class="field"><label for="report_description">Description</label><textarea id="report_description" name="description" required><?= e(selected_value($editReports, 'Description')) ?></textarea></div>
                <div class="button-row">
                    <button class="primary-btn" type="submit"><?= $editReports ? 'Update report' : 'Create report' ?></button>
                    <?php if ($editReports): ?><a class="secondary-btn" href="admin.php#reports">Cancel</a><?php endif; ?>
                </div>
            </form>
        </div>
        <div class="content-card">
            <div class="section-heading"><div><p class="eyebrow">Report records</p><h3>All reports</h3></div></div>
            <div class="timeline-list">
                <?php foreach ($reports as $row): ?>
                    <article class="timeline-card">
                        <h4><?= e($row['Title']) ?></h4>
                        <p class="small-note"><?= e($row['AdminName'] ?? 'Admin') ?> | <?= e((string) $row['CreatedAt']) ?></p>
                        <p><?= e($row['Description']) ?></p>
                        <div class="button-row">
                            <a class="secondary-btn" href="admin.php?edit_report=<?= e((string) $row['ReportID']) ?>#reports">Edit</a>
                            <a class="danger-btn" href="admin.php?delete_entity=reports&delete_id=<?= e((string) $row['ReportID']) ?>" onclick="return confirm('Delete this report?');">Delete</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php render_app_end(); ?>
