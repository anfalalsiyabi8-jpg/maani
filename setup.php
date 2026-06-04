<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

try {
    $server = server_pdo();
    $server->exec('CREATE DATABASE IF NOT EXISTS ' . DB_NAME . ' CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo = db();

    $queries = [
        'CREATE TABLE IF NOT EXISTS Users (
        UserID INT AUTO_INCREMENT PRIMARY KEY,
        FullName VARCHAR(150),
        Email VARCHAR(150) UNIQUE,
        PasswordHash VARCHAR(255),
        Phone VARCHAR(50),
        Address TEXT,
        CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )',
    'CREATE TABLE IF NOT EXISTS Doctors (
        DoctorID INT AUTO_INCREMENT PRIMARY KEY,
        FullName VARCHAR(150),
        Specialty VARCHAR(100),
        Phone VARCHAR(50),
        Email VARCHAR(150)
    )',
    'CREATE TABLE IF NOT EXISTS Admins (
        AdminID INT AUTO_INCREMENT PRIMARY KEY,
        FullName VARCHAR(150),
        Email VARCHAR(150) UNIQUE,
        PasswordHash VARCHAR(255)
    )',
    'CREATE TABLE IF NOT EXISTS Pharmacies (
        PharmacyID INT AUTO_INCREMENT PRIMARY KEY,
        Name VARCHAR(150),
        Location TEXT,
        Phone VARCHAR(50),
        Email VARCHAR(150)
    )',
    'CREATE TABLE IF NOT EXISTS EmergencyStaff (
        EmergencyStaffID INT AUTO_INCREMENT PRIMARY KEY,
        FullName VARCHAR(150),
        Email VARCHAR(150) UNIQUE,
        Phone VARCHAR(50),
        ServiceName VARCHAR(150)
    )',
    'CREATE TABLE IF NOT EXISTS Medications (
        MedicationID INT AUTO_INCREMENT PRIMARY KEY,
        UserID INT,
        Name VARCHAR(150),
        Dosage VARCHAR(100),
        ScheduleTime DATETIME,
        Notes TEXT,
        FOREIGN KEY (UserID) REFERENCES Users(UserID) ON DELETE CASCADE
    )',
    'CREATE TABLE IF NOT EXISTS Appointments (
        AppointmentID INT AUTO_INCREMENT PRIMARY KEY,
        UserID INT,
        DoctorID INT NULL,
        AppointmentDate DATETIME,
        Status VARCHAR(50),
        Notes TEXT,
        FOREIGN KEY (UserID) REFERENCES Users(UserID) ON DELETE CASCADE,
        FOREIGN KEY (DoctorID) REFERENCES Doctors(DoctorID) ON DELETE SET NULL
    )',
    'CREATE TABLE IF NOT EXISTS Prescriptions (
        PrescriptionID INT AUTO_INCREMENT PRIMARY KEY,
        UserID INT,
        DoctorID INT,
        PharmacyID INT,
        MedicationDetails TEXT,
        CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (UserID) REFERENCES Users(UserID),
        FOREIGN KEY (DoctorID) REFERENCES Doctors(DoctorID),
        FOREIGN KEY (PharmacyID) REFERENCES Pharmacies(PharmacyID)
    )',
    'CREATE TABLE IF NOT EXISTS Messages (
        MessageID INT AUTO_INCREMENT PRIMARY KEY,
        SenderID INT,
        ReceiverID INT,
        MessageText TEXT,
        SentAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (SenderID) REFERENCES Users(UserID),
        FOREIGN KEY (ReceiverID) REFERENCES Users(UserID)
    )',
    'CREATE TABLE IF NOT EXISTS Emergencies (
        EmergencyID INT AUTO_INCREMENT PRIMARY KEY,
        UserID INT,
        Location TEXT,
        Status VARCHAR(50),
        CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (UserID) REFERENCES Users(UserID) ON DELETE CASCADE
    )',
    'CREATE TABLE IF NOT EXISTS Reports (
        ReportID INT AUTO_INCREMENT PRIMARY KEY,
        AdminID INT,
        Title VARCHAR(200),
        Description TEXT,
        CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (AdminID) REFERENCES Admins(AdminID)
    )',
    'CREATE TABLE IF NOT EXISTS Accounts (
        AccountID INT AUTO_INCREMENT PRIMARY KEY,
        Email VARCHAR(150) UNIQUE,
        PasswordHash VARCHAR(255),
        Role VARCHAR(50),
        UserID INT NULL,
        AdminID INT NULL,
        DoctorID INT NULL,
        PharmacyID INT NULL,
        EmergencyStaffID INT NULL,
        CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (UserID) REFERENCES Users(UserID) ON DELETE CASCADE,
        FOREIGN KEY (AdminID) REFERENCES Admins(AdminID) ON DELETE CASCADE,
        FOREIGN KEY (DoctorID) REFERENCES Doctors(DoctorID) ON DELETE CASCADE,
        FOREIGN KEY (PharmacyID) REFERENCES Pharmacies(PharmacyID) ON DELETE CASCADE,
        FOREIGN KEY (EmergencyStaffID) REFERENCES EmergencyStaff(EmergencyStaffID) ON DELETE CASCADE
    )',
    ];

    foreach ($queries as $query) {
        $pdo->exec($query);
    }

    if ((int) $pdo->query('SELECT COUNT(*) FROM Doctors')->fetchColumn() === 0) {
        $pdo->exec("
        INSERT INTO Doctors (FullName, Specialty, Phone, Email) VALUES
        ('Dr. Sarah Ahmed', 'Cardiology', '+96890001001', 'sarah.ahmed@silvercare.local'),
        ('Dr. Imran Patel', 'General Medicine', '+96890001002', 'imran.patel@silvercare.local'),
        ('Dr. Laila Noor', 'Neurology', '+96890001003', 'laila.noor@silvercare.local')
    ");
    }

    if ((int) $pdo->query('SELECT COUNT(*) FROM Pharmacies')->fetchColumn() === 0) {
        $pdo->exec("
        INSERT INTO Pharmacies (Name, Location, Phone, Email) VALUES
        ('Silver Line Pharmacy', 'Muscat', '+96890002001', 'pharmacy@silvercare.local'),
        ('CarePlus Pharmacy', 'Seeb', '+96890002002', 'careplus@silvercare.local')
    ");
    }

    if ((int) $pdo->query('SELECT COUNT(*) FROM EmergencyStaff')->fetchColumn() === 0) {
        $pdo->exec("
        INSERT INTO EmergencyStaff (FullName, Email, Phone, ServiceName) VALUES
        ('Rapid Response Team', 'emergency@silvercare.local', '+96890003001', 'Muscat Emergency Service')
    ");
    }

    if ((int) $pdo->query('SELECT COUNT(*) FROM Admins')->fetchColumn() === 0) {
        $statement = $pdo->prepare('INSERT INTO Admins (FullName, Email, PasswordHash) VALUES (?, ?, ?)');
        $statement->execute([
            'System Admin',
            'admin@silvercare.local',
            password_hash('password123', PASSWORD_DEFAULT),
        ]);
    }

    if ((int) $pdo->query('SELECT COUNT(*) FROM Accounts')->fetchColumn() === 0) {
        $adminId = (int) $pdo->query("SELECT AdminID FROM Admins WHERE Email = 'admin@silvercare.local' LIMIT 1")->fetchColumn();
        $doctorId = (int) $pdo->query("SELECT DoctorID FROM Doctors WHERE Email = 'sarah.ahmed@silvercare.local' LIMIT 1")->fetchColumn();
        $pharmacyId = (int) $pdo->query("SELECT PharmacyID FROM Pharmacies WHERE Email = 'pharmacy@silvercare.local' LIMIT 1")->fetchColumn();
        $emergencyStaffId = (int) $pdo->query("SELECT EmergencyStaffID FROM EmergencyStaff WHERE Email = 'emergency@silvercare.local' LIMIT 1")->fetchColumn();

        $statement = $pdo->prepare('
            INSERT INTO Accounts (Email, PasswordHash, Role, UserID, AdminID, DoctorID, PharmacyID, EmergencyStaffID)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ');

        $statement->execute(['admin@silvercare.local', password_hash('password123', PASSWORD_DEFAULT), 'admin', null, $adminId, null, null, null]);
        $statement->execute(['doctor@silvercare.local', password_hash('password123', PASSWORD_DEFAULT), 'doctor', null, null, $doctorId, null, null]);
        $statement->execute(['pharmacy@silvercare.local', password_hash('password123', PASSWORD_DEFAULT), 'pharmacy', null, null, null, $pharmacyId, null]);
        $statement->execute(['emergency@silvercare.local', password_hash('password123', PASSWORD_DEFAULT), 'emergency', null, null, null, null, $emergencyStaffId]);
    }

    set_flash('success', 'SilverCare database is ready. Default logins: admin@silvercare.local, doctor@silvercare.local, pharmacy@silvercare.local, emergency@silvercare.local. Password: password123');
    redirect('login.php');
} catch (Throwable $exception) {
    render_head('SilverCare Setup');
    ?>
    <body>
        <div class="auth-shell">
            <section class="auth-panel">
                <div class="auth-card">
                    <div class="brand">
                        <span class="brand-mark">SC</span>
                        <div>
                            <h1>SilverCare</h1>
                            <p>Setup error</p>
                        </div>
                    </div>
                    <div>
                        <p class="eyebrow">Database connection failed</p>
                        <h2>Start MySQL and try setup again</h2>
                        <p class="helper-text">Host: <?= e(DB_HOST) ?> | Port: <?= e(DB_PORT) ?> | Database: <?= e(DB_NAME) ?></p>
                        <p class="helper-text"><?= e($exception->getMessage()) ?></p>
                    </div>
                    <div class="button-row">
                        <a class="primary-btn" href="setup.php">Retry setup</a>
                        <a class="secondary-btn" href="login.php">Back to login</a>
                    </div>
                </div>
            </section>
            <section class="auth-visual">
                <article class="auth-visual-card">
                    <div class="auth-visual-copy">
                        <p class="eyebrow">Before continuing</p>
                        <h3>Make sure Apache and MySQL are both running in XAMPP, then reload setup.</h3>
                    </div>
                </article>
            </section>
        </div>
    </body>
    </html>
    <?php
}
