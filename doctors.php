<?php
require_once __DIR__ . '/config/database.php';

$pageTitle = 'Doctors';

$search     = trim($_GET['q']    ?? '');
$filterSpec = trim($_GET['spec'] ?? '');

$conditions = [];
$params     = [];

if ($search !== '') {
    $conditions[] = "(d.name LIKE :q1 OR d.phone LIKE :q2 OR d.email LIKE :q3)";
    $params[':q1'] = "%$search%";
    $params[':q2'] = "%$search%";
    $params[':q3'] = "%$search%";
}
if ($filterSpec !== '') {
    $conditions[] = "d.specialization = :spec";
    $params[':spec'] = $filterSpec;
}

$where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
$stmt  = $pdo->prepare("SELECT * FROM doctors d $where ORDER BY d.name ASC");
$stmt->execute($params);
$rows  = $stmt->fetchAll();

$specializations = $pdo->query("SELECT DISTINCT specialization FROM doctors ORDER BY specialization ASC")->fetchAll();

include __DIR__ . '/public/partials/header.php';
?>

<section class="page-hero compact-hero">
    <div class="container">
        <div class="page-hero-content">
            <span class="badge">Doctors</span>
            <h1>Meet the specialist doctors of Green Life General Hospital</h1>
            <p>
                Our experienced consultants serve cardiology, medicine, surgery,
                pediatrics, gynecology, dermatology, and many other departments.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">

        <div class="doctor-top-panel">
            <div>
                <span class="badge">Departments</span>
                <h2>Specialist Departments</h2>
            </div>

            <ul class="dept-list">
                <?php foreach ($specializations as $s): ?>
                    <li><?= e($s['specialization']) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="doctor-search-wrap">
            <form method="GET" action="" style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;width:100%">
                <div class="search-bar" style="flex:1;min-width:220px">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                    <input type="text" name="q" placeholder="Search doctor name, phone, email…" value="<?= e($search) ?>">
                </div>
                <select name="spec" class="form-control" style="width:auto;min-width:180px;padding:8px 14px">
                    <option value="">All Specializations</option>
                    <?php foreach ($specializations as $s): ?>
                        <option value="<?= e($s['specialization']) ?>" <?= ($filterSpec === $s['specialization']) ? 'selected' : '' ?>>
                            <?= e($s['specialization']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if ($search !== '' || $filterSpec !== ''): ?>
                    <a href="doctors.php" class="btn btn-secondary">Clear</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="cards-3 doctor-cards">
            <?php if (empty($rows)): ?>
                <p class="muted" style="grid-column:1/-1;text-align:center;padding:32px 0">No doctors matched your search.</p>
            <?php endif; ?>
            <?php foreach ($rows as $r): ?>
                <div class="info-card doctor-card">
                    <h3><?= e($r['name']) ?></h3>
                    <p><strong><?= e($r['specialization']) ?></strong></p>
                    <p>Phone: <?= e($r['phone']) ?></p>
                    <p>Email: <?= e($r['email']) ?></p>
                    <p>Schedule: <?= e($r['schedule']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>

<?php include __DIR__ . '/public/partials/footer.php'; ?>
