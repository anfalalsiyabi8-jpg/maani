<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if (logged_in_admin() !== null) {
    redirect('admin.php');
}

if (logged_in_doctor() !== null) {
    redirect('doctor.php');
}

if (logged_in_pharmacy() !== null) {
    redirect('pharmacy.php');
}

if (logged_in_emergency_staff() !== null) {
    redirect('emergency_staff.php');
}

if (logged_in_user() !== null) {
    redirect('dashboard.php');
}

redirect('login.php');
