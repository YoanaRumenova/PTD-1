<?php
include "config.php";

// Проверка дали е подадено ID
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

// Ако новината не съществува
if (!$post) {
    die("Новината не е намерена.");
}
?>

<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($post['title']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .post-container { max-width: 800px; margin: 50px auto; background: white; padding: 30px; border-radius: 15px; shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .post-image { width: 100%; height: 400px; object-fit: cover; border-radius: 10px; margin-bottom: 25px; }
        .post-content { line-height: 1.8; font-size: 1.1rem; white-space: pre-wrap; }
    </style>
</head>
<body>

<div class="container">
    <div class="post-container shadow-sm">
        <a href="index.php" class="btn btn-outline-secondary btn-sm mb-4">← Назад към новините</a>
        
        <h1 class="fw-bold mb-3"><?= htmlspecialchars($post['title']) ?></h1>
        
        <div class="text-muted mb-4 small">
            👤 Автор: <?= htmlspecialchars($post['author']) ?> | 📅 Дата: <?= date('d.m.Y H:i', strtotime($post['created_at'])) ?>
        </div>

        <?php if(!empty($post['image'])): ?>
            <img src="<?= htmlspecialchars($post['image']) ?>" class="post-image shadow-sm">
        <?php endif; ?>

        <div class="post-content text-dark">
            <?= htmlspecialchars($post['content']) ?>
        </div>
    </div>
</div>

</body>
</html>