<?php
include "config.php";

$message = "";
$type = "";

if(isset($_POST['register'])){
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (email,password) VALUES (:email,:password)");
    try {
        $stmt->execute([':email'=>$email, ':password'=>$password]);
        $message = "✅ Регистрацията е успешна! <a href='login.php'>Влезте оттук</a>";
        $type = "success";
    } catch (PDOException $e) {
        $message = "❌ Грешка: Този имейл вече е зает!";
        $type = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #2af598 0%, #009efd 100%); height: 100vh; display: flex; align-items: center; }
        .card { border: none; border-radius: 1rem; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card shadow-lg p-4">
                <h2 class="text-center mb-4 fw-bold">Регистрация</h2>
                
                <?php if($message): ?>
                    <div class="alert alert-<?= $type ?> small text-center"><?= $message ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Имейл</label>
                        <input type="email" name="email" class="form-control" placeholder="example@mail.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Парола</label>
                        <input type="password" name="password" class="form-control" placeholder="Минимум 6 символа" required>
                    </div>
                    <div class="d-grid mt-4">
                        <button name="register" class="btn btn-success btn-lg">Създай профил</button>
                    </div>
                </form>
                <div class="text-center mt-3">
                    <p class="small">Вече имате профил? <a href="login.php">Влезте</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>