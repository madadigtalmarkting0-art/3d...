<?php
require_once "config.php";
requireAdmin();

$stmt = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC, id DESC");
$projects = $stmt->fetchAll();

$counts = ['previous'=>0, 'graduation'=>0, 'products'=>0];
foreach ($projects as $p) {
    $counts[$p['category']]++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | Fabify3D</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="dashboard-page">

<header class="dashboard-header">
    <div class="brand">
        <div class="brand-mark">F3</div>
        <div>
            <strong>Fabify3D</strong>
            <span>Owner Dashboard</span>
        </div>
    </div>
    <div class="dashboard-actions">
        <a href="index.php">View Website</a>
        <a class="logout" href="logout.php">Logout</a>
    </div>
</header>

<main class="dashboard">
    <div class="dashboard-title">
        <div>
            <span class="eyebrow">CONTROL PANEL</span>
            <h1>Gallery Management</h1>
            <p>Add, edit, or remove projects. Only the owner account can access this area.</p>
        </div>
        <a href="add_project.php" class="add-btn">+ Add New Project</a>
    </div>

    <div class="stats-row">
        <div class="dash-stat"><span>Previous</span><strong><?= $counts['previous'] ?></strong></div>
        <div class="dash-stat"><span>Graduation</span><strong><?= $counts['graduation'] ?></strong></div>
        <div class="dash-stat"><span>3D Products</span><strong><?= $counts['products'] ?></strong></div>
        <div class="dash-stat"><span>Total</span><strong><?= count($projects) ?></strong></div>
    </div>

    <div class="table-card">
        <div class="table-head">
            <h2>All Projects</h2>
            <span><?= count($projects) ?> items</span>
        </div>

        <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Project</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Added</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($projects as $project): ?>
                <tr>
                    <td>
                        <img class="table-image" src="uploads/<?= htmlspecialchars($project['image']) ?>" alt="">
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($project['title']) ?></strong>
                    </td>
                    <td>
                        <span class="category-pill <?= htmlspecialchars($project['category']) ?>">
                            <?= htmlspecialchars(ucwords(str_replace('_',' ', $project['category']))) ?>
                        </span>
                    </td>
                    <td>$<?= number_format((float)$project['price'], 2) ?></td>
                    <td><?= htmlspecialchars(date('M d, Y', strtotime($project['created_at']))) ?></td>
                    <td class="actions">
                        <a href="edit_project.php?id=<?= (int)$project['id'] ?>">Edit</a>
                        <a class="delete" href="delete_project.php?id=<?= (int)$project['id'] ?>"
                           onclick="return confirm('Delete this project permanently?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>
</main>
</body>
</html>
