<?php
include "config.php";

// 🗑️ Логика за изтриване (само за админ с ID 1)
if(isset($_POST['delete_id']) && isset($_SESSION['user_id']) && $_SESSION['user_id'] == 1){
    $id = (int)$_POST['delete_id'];
    $stmt = $conn->prepare("SELECT image FROM posts WHERE id = ?");
    $stmt->execute([$id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    if($post){
        if(!empty($post['image']) && file_exists($post['image'])){
            unlink($post['image']);
        }
        $stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->execute([$id]);
    }
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Топ Новини | Начало</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    
    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Roboto', sans-serif;
        }
        h1, h2, h3, .navbar-brand {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
        }
        .navbar {
            background: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .welcome-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
            border-radius: 0 0 40px 40px;
            margin-bottom: 40px;
        }
        .news-card {
            border: none;
            border-radius: 15px;
            transition: all 0.3s ease;
            background: #fff;
            overflow: hidden;
        }
        .news-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
        }
        .card-img-top {
            height: 220px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .news-card:hover .card-img-top {
            transform: scale(1.05);
        }
        .card-title a {
            text-decoration: none;
            color: #2d3436;
            transition: color 0.2s;
        }
        .card-title a:hover {
            color: #667eea;
        }
        .badge-category {
            position: absolute;
            top: 15px;
            left: 15px;
            background: rgba(102, 126, 234, 0.9);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.75rem;
            z-index: 10;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container">
        <a class="navbar-brand text-primary" href="index.php">📰 ТОП НОВИНИ</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <?php if(isset($_SESSION['user'])): ?>
                    <li class="nav-item me-3 d-none d-lg-block">
                        <span class="text-muted small">Здравей, <strong><?= htmlspecialchars($_SESSION['user']) ?></strong></span>
                    </li>
                    <li class="nav-item">
                        <a href="upload.php" class="btn btn-success btn-sm rounded-pill px-3 me-2">Качи новина</a>
                    </li>
                    <li class="nav-item">
                        <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">Изход</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a href="login.php" class="btn btn-primary btn-sm rounded-pill px-4 me-2">Вход</a>
                    </li>
                    <li class="nav-item">
                        <a href="register.php" class="btn btn-outline-primary btn-sm rounded-pill px-3">Регистрация</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<?php if(isset($_SESSION['user'])): ?>
    <div class="welcome-section text-center">
        <div class="container">
            <h1 class="display-5 mb-2">Последни новини</h1>
            <p class="lead opacity-75">Вашият източник за най-важните събития</p>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row g-4">
            <?php
            // Взимане на новините
            $stmt = $conn->query("SELECT * FROM posts ORDER BY created_at DESC");
            $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if(count($posts) == 0): ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Все още няма публикувани новини.</p>
                </div>
            <?php endif; ?>

            <?php foreach($posts as $row): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card news-card h-100 shadow-sm position-relative">
                        <span class="badge-category">Актуално</span>
                        
                        <a href="post.php?id=<?= $row['id'] ?>">
                            <?php if(!empty($row['image'])): ?>
                                <img src="<?= htmlspecialchars($row['image']) ?>" class="card-img-top" alt="Новина">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/400x220?text=Няма+снимка" class="card-img-top">
                            <?php endif; ?>
                        </a>

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">
                                <a href="post.php?id=<?= $row['id'] ?>">
                                    <?= htmlspecialchars($row['title']) ?>
                                </a>
                            </h5>

                            <p class="card-text text-secondary mb-4">
                                <?php 
                                    $text = $row['content'];
                                    if (mb_strlen($text, 'UTF-8') > 115) {
                                        echo htmlspecialchars(mb_substr($text, 0, 115, 'UTF-8')) . '...';
                                    } else {
                                        echo htmlspecialchars($text);
                                    }
                                ?>
                            </p>
                            
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <div class="author-info">
                                    <div class="small fw-bold text-dark">👤 <?= htmlspecialchars($row['author']) ?></div>
                                    <div class="text-muted" style="font-size: 0.75rem;">📅 <?= date('d.m.Y', strtotime($row['created_at'])) ?></div>
                                </div>
                                
                                <div class="d-flex align-items-center">
                                    <a href="post.php?id=<?= $row['id'] ?>" class="btn btn-link btn-sm text-primary p-0 me-2 text-decoration-none fw-medium">Още →</a>

                                    <?php if(isset($_SESSION['user_id']) && $_SESSION['user_id'] == 1): ?>
                                        <form method="post" class="m-0">
                                            <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                            <button class="btn btn-outline-danger btn-sm border-0" onclick="return confirm('Наистина ли искате да изтриете тази новина?')">
                                                🗑️
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

<?php else: ?>
    <div class="container py-5 mt-5 text-center">
        <div class="card border-0 shadow p-5 mx-auto" style="max-width: 500px; border-radius: 20px;">
            <div class="mb-4">
                <span style="font-size: 50px;">🔒</span>
            </div>
            <h2 class="fw-bold mb-3">Ограничен достъп</h2>
            <p class="text-muted mb-4">Моля, влезте в профила си или се регистрирайте, за да четете най-новите статии.</p>
            <div class="d-grid gap-2">
                <a href="login.php" class="btn btn-primary btn-lg rounded-pill">Вход</a>
                <a href="register.php" class="btn btn-outline-secondary btn-sm border-0 mt-2">Все още нямате профил? Регистрирайте се</a>
            </div>
        </div>
    </div>
<?php endif; ?>

<footer class="bg-white py-4 mt-auto border-top">
    <div class="container text-center text-muted small">
        &copy; <?= date('Y') ?> <strong>Топ Новини</strong>. Всички права запазени.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>