<?php
$pageTitle = 'Schools';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schools — One School Gateway</title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>
<?php require __DIR__ . '/../header.php'; ?>

<main style="padding: 40px 20px; max-width: 1100px; margin: 0 auto;">
    <h1 style="margin-bottom: 24px;">Schools</h1>
    <table class="data-table">
        <thead>
            <tr><th>ID</th><th>Name</th><th>Address</th><th>Phone</th><th>Email</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach ($schools as $school): ?>
            <tr>
                <td><?= htmlspecialchars($school['id']) ?></td>
                <td><?= htmlspecialchars($school['name']) ?></td>
                <td><?= htmlspecialchars($school['address'] ?? '-') ?></td>
                <td><?= htmlspecialchars($school['phone'] ?? '-') ?></td>
                <td><?= htmlspecialchars($school['email'] ?? '-') ?></td>
                <td>
                    <a href="/schools/edit/<?= $school['id'] ?>" class="btn btn-sm btn-outline">Edit</a>
                    <button class="btn btn-sm btn-danger" onclick="if(confirm('Delete this school?')) fetch('/schools/delete/<?= $school['id'] ?>')">Delete</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>
<?php require __DIR__ . '/../footer.php'; ?>
