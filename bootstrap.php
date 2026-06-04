<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

$sessionPath = __DIR__ . '/../storage/sessions';
if (!is_dir($sessionPath)) {
    mkdir($sessionPath, 0777, true);
}
session_save_path($sessionPath);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function table_exists(PDO $pdo, string $table): bool
{
    $statement = $pdo->prepare('
        SELECT COUNT(*)
        FROM information_schema.TABLES
        WHERE TABLE_SCHEMA = ?
          AND TABLE_NAME = ?
    ');
    $statement->execute([DB_NAME, $table]);

    return (int) $statement->fetchColumn() > 0;
}

function column_exists(PDO $pdo, string $table, string $column): bool
{
    $statement = $pdo->prepare('
        SELECT COUNT(*)
        FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = ?
          AND TABLE_NAME = ?
          AND COLUMN_NAME = ?
    ');
    $statement->execute([DB_NAME, $table, $column]);

    return (int) $statement->fetchColumn() > 0;
}

function ensure_runtime_schema(): void
{
    static $done = false;

    if ($done) {
        return;
    }

    try {
        $pdo = db();

        if (table_exists($pdo, 'Pharmacies') && !column_exists($pdo, 'Pharmacies', 'Email')) {
            $pdo->exec('ALTER TABLE Pharmacies ADD COLUMN Email VARCHAR(150) NULL');
        }

        if (!table_exists($pdo, 'EmergencyStaff')) {
            $pdo->exec('
                CREATE TABLE EmergencyStaff (
                    EmergencyStaffID INT AUTO_INCREMENT PRIMARY KEY,
                    FullName VARCHAR(150),
                    Email VARCHAR(150) UNIQUE,
                    Phone VARCHAR(50),
                    ServiceName VARCHAR(150)
                )
            ');
        }

        if (!table_exists($pdo, 'Accounts')) {
            $pdo->exec('
                CREATE TABLE Accounts (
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
                )
            ');
        }
    } catch (Throwable $exception) {
        // Leave setup/login pages to surface connection issues more clearly.
    }

    $done = true;
}

ensure_runtime_schema();

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function current_account(): ?array
{
    if (empty($_SESSION['account_id'])) {
        return null;
    }

    static $account = null;
    if ($account !== null) {
        return $account;
    }

    $statement = db()->prepare('SELECT * FROM Accounts WHERE AccountID = ?');
    $statement->execute([$_SESSION['account_id']]);
    $account = $statement->fetch() ?: null;

    return $account;
}

function account_by_role(string $role): ?array
{
    $account = current_account();
    if ($account === null || $account['Role'] !== $role) {
        return null;
    }

    return $account;
}

function logged_in_user(): ?array
{
    $account = account_by_role('user');
    if ($account === null || empty($account['UserID'])) {
        return null;
    }

    static $user = null;
    if ($user !== null) {
        return $user;
    }

    $statement = db()->prepare('SELECT * FROM Users WHERE UserID = ?');
    $statement->execute([$account['UserID']]);
    $user = $statement->fetch() ?: null;

    return $user;
}

function logged_in_admin(): ?array
{
    $account = account_by_role('admin');
    if ($account === null || empty($account['AdminID'])) {
        return null;
    }

    static $admin = null;
    if ($admin !== null) {
        return $admin;
    }

    $statement = db()->prepare('SELECT * FROM Admins WHERE AdminID = ?');
    $statement->execute([$account['AdminID']]);
    $admin = $statement->fetch() ?: null;

    return $admin;
}

function logged_in_doctor(): ?array
{
    $account = account_by_role('doctor');
    if ($account === null || empty($account['DoctorID'])) {
        return null;
    }

    static $doctor = null;
    if ($doctor !== null) {
        return $doctor;
    }

    $statement = db()->prepare('SELECT * FROM Doctors WHERE DoctorID = ?');
    $statement->execute([$account['DoctorID']]);
    $doctor = $statement->fetch() ?: null;

    return $doctor;
}

function logged_in_pharmacy(): ?array
{
    $account = account_by_role('pharmacy');
    if ($account === null || empty($account['PharmacyID'])) {
        return null;
    }

    static $pharmacy = null;
    if ($pharmacy !== null) {
        return $pharmacy;
    }

    $statement = db()->prepare('SELECT * FROM Pharmacies WHERE PharmacyID = ?');
    $statement->execute([$account['PharmacyID']]);
    $pharmacy = $statement->fetch() ?: null;

    return $pharmacy;
}

function logged_in_emergency_staff(): ?array
{
    $account = account_by_role('emergency');
    if ($account === null || empty($account['EmergencyStaffID'])) {
        return null;
    }

    static $staff = null;
    if ($staff !== null) {
        return $staff;
    }

    $statement = db()->prepare('SELECT * FROM EmergencyStaff WHERE EmergencyStaffID = ?');
    $statement->execute([$account['EmergencyStaffID']]);
    $staff = $statement->fetch() ?: null;

    return $staff;
}

function require_user_login(): array
{
    $user = logged_in_user();
    if ($user === null) {
        set_flash('error', 'Please log in to continue.');
        redirect('login.php');
    }

    return $user;
}

function require_admin_login(): array
{
    $admin = logged_in_admin();
    if ($admin === null) {
        set_flash('error', 'Please log in as admin to continue.');
        redirect('login.php');
    }

    return $admin;
}

function require_doctor_login(): array
{
    $doctor = logged_in_doctor();
    if ($doctor === null) {
        set_flash('error', 'Please log in as doctor to continue.');
        redirect('login.php');
    }

    return $doctor;
}

function require_pharmacy_login(): array
{
    $pharmacy = logged_in_pharmacy();
    if ($pharmacy === null) {
        set_flash('error', 'Please log in as pharmacy to continue.');
        redirect('login.php');
    }

    return $pharmacy;
}

function require_emergency_staff_login(): array
{
    $staff = logged_in_emergency_staff();
    if ($staff === null) {
        set_flash('error', 'Please log in as emergency staff to continue.');
        redirect('login.php');
    }

    return $staff;
}

function logout_all(): void
{
    unset($_SESSION['account_id']);
}

function login_account(array $account): void
{
    logout_all();
    $_SESSION['account_id'] = $account['AccountID'];
}

function account_redirect_path(string $role): string
{
    return match ($role) {
        'admin' => 'admin.php',
        'doctor' => 'doctor.php',
        'pharmacy' => 'pharmacy.php',
        'emergency' => 'emergency_staff.php',
        default => 'dashboard.php',
    };
}

function find_account_by_email(string $email): ?array
{
    $statement = db()->prepare('SELECT * FROM Accounts WHERE Email = ? LIMIT 1');
    $statement->execute([$email]);
    $account = $statement->fetch();

    return $account ?: null;
}

function create_account(array $data): int
{
    $statement = db()->prepare('
        INSERT INTO Accounts (Email, PasswordHash, Role, UserID, AdminID, DoctorID, PharmacyID, EmergencyStaffID)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ');
    $statement->execute([
        $data['email'],
        $data['password_hash'],
        $data['role'],
        $data['user_id'] ?? null,
        $data['admin_id'] ?? null,
        $data['doctor_id'] ?? null,
        $data['pharmacy_id'] ?? null,
        $data['emergency_staff_id'] ?? null,
    ]);

    return (int) db()->lastInsertId();
}

function update_account_link(string $role, int $linkedId, string $email, ?string $password = null): void
{
    $column = match ($role) {
        'user' => 'UserID',
        'admin' => 'AdminID',
        'doctor' => 'DoctorID',
        'pharmacy' => 'PharmacyID',
        'emergency' => 'EmergencyStaffID',
        default => throw new InvalidArgumentException('Unsupported role'),
    };

    $statement = db()->prepare("SELECT * FROM Accounts WHERE {$column} = ? AND Role = ? LIMIT 1");
    $statement->execute([$linkedId, $role]);
    $account = $statement->fetch();

    if ($account) {
        if ($password !== null && $password !== '') {
            $update = db()->prepare('UPDATE Accounts SET Email = ?, PasswordHash = ? WHERE AccountID = ?');
            $update->execute([$email, password_hash($password, PASSWORD_DEFAULT), $account['AccountID']]);
        } else {
            $update = db()->prepare('UPDATE Accounts SET Email = ? WHERE AccountID = ?');
            $update->execute([$email, $account['AccountID']]);
        }
        return;
    }

    $passwordToUse = $password !== null && $password !== '' ? $password : 'password123';
    create_account([
        'email' => $email,
        'password_hash' => password_hash($passwordToUse, PASSWORD_DEFAULT),
        'role' => $role,
        strtolower(str_replace('ID', '_id', $column)) => $linkedId,
    ]);
}

function user_counts(int $userId): array
{
    $pdo = db();

    $counts = [];
    $counts['medications'] = (int) $pdo->query("SELECT COUNT(*) FROM Medications WHERE UserID = {$userId}")->fetchColumn();
    $counts['appointments'] = (int) $pdo->query("SELECT COUNT(*) FROM Appointments WHERE UserID = {$userId}")->fetchColumn();
    $counts['prescriptions'] = (int) $pdo->query("SELECT COUNT(*) FROM Prescriptions WHERE UserID = {$userId}")->fetchColumn();
    $counts['emergencies'] = (int) $pdo->query("SELECT COUNT(*) FROM Emergencies WHERE UserID = {$userId}")->fetchColumn();

    return $counts;
}
