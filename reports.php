<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

$admin = require_admin_login();
$pdo = db();

if (isset($_GET['delete'])) {
    $statement = $pdo->prepare('DELETE FROM Reports WHERE ReportID = ? AND AdminID = ?');
    $statement->execute([(int) $_GET['delete'], (int) $admin['AdminID']]);
    set_flash('success', 'Report deleted.');
    redirect('reports.php');
}

$statement = $pdo->prepare('
    SELECT r.*, a.FullName AS AdminName
    FROM Reports r
    LEFT JOIN Admins a ON a.AdminID = r.AdminID
    ORDER BY r.CreatedAt DESC
');
$statement->execute();
$reports = $statement->fetchAll();

render_app_start(
    'SilverCare Reports',
    'reports',
    'Reports',
    'Admin-generated system summaries',
    'This page corresponds to the reports table and the admin reporting use cases.',
    'admin',
    $admin
);
?>
<section class="page-section split-grid">
    <div class="content-card">
        <div class="section-heading"><div><p class="eyebrow">Report list</p><h3>Generated summaries</h3></div></div>
        <div class="report-list">
            <?php if (!$reports): ?>
                <article class="timeline-card"><p class="small-note">No reports generated yet.</p></article>
            <?php endif; ?>
            <?php foreach ($reports as $report): ?>
                <article class="timeline-card">
                    <span class="tag-pill"><?= e($report['AdminName'] ?? 'Admin') ?></span>
                    <h4><?= e($report['Title']) ?></h4>
                    <p class="small-note"><?= e($report['Description']) ?></p>
                    <div class="button-row">
                        <span class="small-note"><?= e((string) $report['CreatedAt']) ?></span>
                        <?php if ((int) $report['AdminID'] === (int) $admin['AdminID']): ?>
                            <a class="secondary-btn" href="reports.php?delete=<?= e((string) $report['ReportID']) ?>" onclick="return confirm('Delete this report?');">Delete</a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
    <figure class="diagram-card">
        <img src="images/hero_bg_2.jpg" alt="SilverCare reporting illustration">
        <figcaption>System actors in the report diagrams: user, doctor, admin, pharmacy, and emergency service.</figcaption>
    </figure>
</section>
<?php render_app_end(); ?>
