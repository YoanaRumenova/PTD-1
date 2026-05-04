<?php
include "config.php";

if(!isset($_SESSION['user'])){
    die("❌ Трябва да сте влезли, за да качвате новина.");
}

$message = "";

if(isset($_POST['post'])){
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $author = $_SESSION['user'];

    $imagePath = null;

    // 📷 Обработка на снимка
    if(isset($_FILES['image']) && $_FILES['image']['error'] === 0){
        $allowed = ['jpg','jpeg','png','gif'];

        $fileName = $_FILES['image']['name'];
        $fileTmp = $_FILES['image']['tmp_name'];

        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if(in_array($ext, $allowed)){
            $newName = uniqid() . "." . $ext;
            $destination = "uploads/" . $newName;

            if(move_uploaded_file($fileTmp, $destination)){
                $imagePath = $destination;
            } else {
                $message = "❌ Грешка при качване на снимката.";
            }
        } else {
            $message = "❌ Невалиден формат (само jpg, png, gif).";
        }
    }

    // Запис в базата
    if(empty($message)){
        $stmt = $conn->prepare("
            INSERT INTO posts (title, content, author, image)
            VALUES (:title, :content, :author, :image)
        ");

        $stmt->execute([
            ':title' => $title,
            ':content' => $content,
            ':author' => $author,
            ':image' => $imagePath
        ]);

        $message = "✅ Новината е публикувана!";
    }
}
?>

<!DOCTYPE html>
<html lang="bg">
<head>
<meta charset="UTF-8">
<title>Качи новина</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow p-4">
        <h2 class="mb-4">📤 Качи новина</h2>

        <?php if($message): ?>
            <div class="alert alert-info"><?= $message ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label">Заглавие</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Текст</label>
                <textarea name="content" class="form-control" rows="5" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Снимка</label>
                <input type="file" name="image" class="form-control">
            </div>

            <button name="post" class="btn btn-primary">Публикувай</button>
            <a href="index.php" class="btn btn-secondary">Назад</a>

        </form>
    </div>

</div>

</body>
</html>