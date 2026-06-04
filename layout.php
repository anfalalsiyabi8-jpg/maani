<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

function render_head(string $title): void
{
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= e($title) ?></title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <?php
}

function page_visual_config(string $page, string $role): array
{
    $defaults = [
        'image' => 'images/hero_bg.jpg',
        'tag' => 'SilverCare',
        'note' => 'Stay on top of your care records with a calm, organized workspace.',
    ];

    $pages = [
        'dashboard' => ['image' => 'images/hero_1.jpg', 'tag' => 'Daily overview', 'note' => 'See the essentials first, then move into medications, visits, and support.'],
        'medications' => ['image' => 'images/product_01.png', 'tag' => 'Medication plan', 'note' => 'Keep medicines, dosage, and schedule details easy to review.'],
        'appointments' => ['image' => 'images/bg_1.jpg', 'tag' => 'Visit planning', 'note' => 'Book visits and track their current status without hunting through records.'],
        'prescriptions' => ['image' => 'images/product_02.png', 'tag' => 'Prescription coordination', 'note' => 'Connect the right medication, doctor, and pharmacy in one place.'],
        'messages' => ['image' => 'images/bg_2.jpg', 'tag' => 'Care communication', 'note' => 'Keep communication clear and easy to follow across recent messages.'],
        'emergency' => ['image' => 'images/hero_bg_2.jpg', 'tag' => 'Emergency support', 'note' => 'Create alerts quickly and keep the latest response state visible.'],
        'profile' => ['image' => 'images/hero_bg.jpg', 'tag' => 'Personal details', 'note' => 'Keep account and contact information ready for care coordination.'],
        'admin' => ['image' => 'images/hero_bg_2.jpg', 'tag' => 'Administration', 'note' => 'Review records and keep the SilverCare system in sync.'],
        'reports' => ['image' => 'images/DiabetesM-Home.jpg', 'tag' => 'Reporting', 'note' => 'Track operational activity and summary records across the system.'],
        'doctor' => ['image' => 'images/hero_1.jpg', 'tag' => 'Doctor workspace', 'note' => 'Review linked appointments and prescriptions for your account.'],
        'pharmacy' => ['image' => 'images/products_1.png', 'tag' => 'Pharmacy workspace', 'note' => 'Focus on prescriptions assigned to the pharmacy account.'],
        'emergency_staff' => ['image' => 'images/hero_bg_2.jpg', 'tag' => 'Response workspace', 'note' => 'Monitor active emergency records and respond quickly.'],
    ];

    return $pages[$page] ?? $defaults;
}

function user_nav_items(): array
{
    return [
        'dashboard' => ['Overview', 'dashboard.php'],
        'medications' => ['Medications', 'medications.php'],
        'appointments' => ['Appointments', 'appointments.php'],
        'prescriptions' => ['Prescriptions', 'prescriptions.php'],
        'messages' => ['Messages', 'messages.php'],
        'emergency' => ['Emergency', 'emergency.php'],
        'profile' => ['Profile', 'profile.php'],
    ];
}

function admin_nav_items(): array
{
    return [
        'admin' => ['Admin Overview', 'admin.php'],
        'reports' => ['Reports', 'reports.php'],
    ];
}

function doctor_nav_items(): array
{
    return [
        'doctor' => ['Doctor Overview', 'doctor.php'],
    ];
}

function pharmacy_nav_items(): array
{
    return [
        'pharmacy' => ['Pharmacy Overview', 'pharmacy.php'],
    ];
}

function emergency_nav_items(): array
{
    return [
        'emergency_staff' => ['Emergency Overview', 'emergency_staff.php'],
    ];
}

function render_sidebar(string $currentPage, string $role, ?array $identity = null): void
{
    $navItems = match ($role) {
        'admin' => admin_nav_items(),
        'doctor' => doctor_nav_items(),
        'pharmacy' => pharmacy_nav_items(),
        'emergency' => emergency_nav_items(),
        default => user_nav_items(),
    };
    $counts = $role === 'user' && isset($identity['UserID']) ? user_counts((int) $identity['UserID']) : null;
    ?>
    <aside class="sidebar" id="app-sidebar">
        <div class="brand">
            <span class="brand-mark">SC</span>
            <div>
                <h1>SilverCare</h1>
                <p><?= match ($role) {
                    'admin' => 'Admin workspace',
                    'doctor' => 'Doctor workspace',
                    'pharmacy' => 'Pharmacy workspace',
                    'emergency' => 'Emergency workspace',
                    default => 'Elderly care support',
                } ?></p>
            </div>
        </div>

        <?php if ($role === 'user' && $counts !== null): ?>
            <section class="sidebar-summary">
                <p class="sidebar-kicker">Today at a glance</p>
                <div class="sidebar-summary-grid">
                    <article>
                        <strong><?= e((string) $counts['medications']) ?></strong>
                        <span>Medicines</span>
                    </article>
                    <article>
                        <strong><?= e((string) $counts['appointments']) ?></strong>
                        <span>Visits</span>
                    </article>
                    <article>
                        <strong><?= e((string) $counts['prescriptions']) ?></strong>
                        <span>Rx</span>
                    </article>
                    <article>
                        <strong><?= e((string) $counts['emergencies']) ?></strong>
                        <span>Alerts</span>
                    </article>
                </div>
            </section>
        <?php endif; ?>

        <div class="nav-caption">Navigation</div>
        <nav class="nav-list" aria-label="Primary">
            <?php foreach ($navItems as $key => [$label, $path]): ?>
                <a class="nav-item <?= $currentPage === $key ? 'active' : '' ?>" href="<?= e($path) ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
            <a class="nav-item" href="logout.php">Logout</a>
        </nav>

        <section class="sidebar-panel">
            <dl>
                <?php if ($role !== 'user'): ?>
                    <div>
                        <dt>Signed in as</dt>
                        <dd><?= e($identity['FullName'] ?? $identity['Name'] ?? 'Staff') ?></dd>
                    </div>
                    <?php if (!empty($identity['Email'])): ?>
                        <div>
                            <dt>Email</dt>
                            <dd><?= e($identity['Email']) ?></dd>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div>
                        <dt>Signed in as</dt>
                        <dd><?= e($identity['FullName'] ?? 'User') ?></dd>
                    </div>
                    <div>
                        <dt>Email</dt>
                        <dd><?= e($identity['Email'] ?? '') ?></dd>
                    </div>
                <?php endif; ?>
            </dl>
        </section>
    </aside>
    <?php
}

function render_app_start(string $title, string $page, string $eyebrow, string $heading, string $subheading, string $role, ?array $identity = null): void
{
    render_head($title);
    $visual = page_visual_config($page, $role);
    ?>
    <body data-page="<?= e($page) ?>">
    <div class="app-shell">
        <?php render_sidebar($page, $role, $identity); ?>
        <main class="main-content">
            <header class="topbar">
                <div class="topbar-leading">
                    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="app-sidebar" data-nav-toggle>
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                    <div>
                        <p class="eyebrow"><?= e($eyebrow) ?></p>
                        <h2><?= e($heading) ?></h2>
                        <p class="muted"><?= e($subheading) ?></p>
                    </div>
                </div>
                <div class="topbar-meta">
                    <div class="live-box">
                        <span>Live time</span>
                        <strong id="live-time">--:--</strong>
                    </div>
                    <?php if ($identity !== null && $role === 'user'): ?>
                        <div class="profile-chip">
                            <span class="avatar"><?= e(strtoupper(substr($identity['FullName'], 0, 2))) ?></span>
                            <div>
                                <strong>User ID <?= e((string) $identity['UserID']) ?></strong>
                                <span><?= e($identity['Email']) ?></span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </header>
            <section class="page-section">
                <div class="page-hero-card">
                    <div class="page-hero-copy">
                        <span class="hero-tag"><?= e($visual['tag']) ?></span>
                        <h3><?= e($heading) ?></h3>
                        <p><?= e($visual['note']) ?></p>
                        <div class="hero-meta-row">
                            <span class="tag-pill"><?= e(ucfirst($role)) ?> access</span>
                            <span class="tag-pill"><?= e(date('l, d F Y')) ?></span>
                        </div>
                    </div>
                    <div class="page-hero-visual">
                        <img src="<?= e($visual['image']) ?>" alt="<?= e($heading) ?>">
                    </div>
                </div>
            </section>
            <?php render_flash(); ?>
    <?php
}

function render_flash(): void
{
    $flash = get_flash();
    if ($flash === null) {
        return;
    }
    $class = $flash['type'] === 'error' ? 'danger-btn' : 'primary-btn';
    ?>
    <section class="page-section">
        <div class="content-card">
            <span class="<?= e($class) ?>"><?= e($flash['message']) ?></span>
        </div>
    </section>
    <?php
}

function render_app_end(): void
{
    ?>
        </main>
    </div>
    <script src="script.js"></script>
    </body>
    </html>
    <?php
}
