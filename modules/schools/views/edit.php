<?php
$pageTitle = 'Edit School';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit School - One School Gateway</title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>
<?php require __DIR__ . '/../header.php'; ?>

<main style="padding: 40px 20px; max-width: 1100px; margin: 0 auto;">
    <h1 style="margin-bottom: 24px;">Edit School</h1>
    <form method="POST" action="/schools/<?= $school['id'] ?>">
        <div class="field" style="margin-bottom: 18px;">
            <label for="name" style="display: block; font-size: 13px; font-weight: 600; color: var(--slate-700); margin-bottom: 6px;">Name <span style="color: var(--red-500);">*</span></label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($school['name'] ?? '') ?>" required style="width: 100%; padding: 11px 14px; border: 1.5px solid var(--slate-200); border-radius: var(--radius-sm); font-size: 14px;">
            <div class="auth-error" style="display: none;">Invalid name</div>
        </div>

        <div class="field" style="margin-bottom: 18px;">
            <label for="address" style="display: block; font-size: 13px; font-weight: 600; color: var(--slate-700); margin-bottom: 6px;">Address</label>
            <input type="text" id="address" name="address" value="<?= htmlspecialchars($school['address'] ?? '') ?>" style="width: 100%; padding: 11px 14px; border: 1.5px solid var(--slate-200); border-radius: var(--radius-sm); font-size: 14px;">
        </div>

        <div class="field" style="margin-bottom: 18px;">
            <label for="phone" style="display: block; font-size: 13px; font-weight: 600; color: var(--slate-700); margin-bottom: 6px;">Phone</label>
            <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($school['phone'] ?? '') ?>" style="width: 100%; padding: 11px 14px; border: 1.5px solid var(--slate-200); border-radius: var(--radius-sm); font-size: 14px;">
        </div>

        <div class="field" style="margin-bottom: 18px;">
            <label for="email" style="display: block; font-size: 13px; font-weight: 600; color: var(--slate-700); margin-bottom: 6px;">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($school['email'] ?? '') ?>" style="width: 100%; padding: 11px 14px; border: 1.5px solid var(--slate-200); border-radius: var(--radius-sm); font-size: 14px;">
        </div>

        <div style="margin-bottom: 24px;">
            <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">Update School</button>
            <a href="/schools" class="btn btn-sm btn-outline" style="width: 45%;">Cancel</a>
        </div>
    </form>
</main>

<?php require __DIR__ . '/../footer.php'; ?>
</body>
</html>