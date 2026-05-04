<?php
include "config.php";

$error = "";
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=:email");
    $stmt->execute([':email'=>$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user'] = $email;
        $_SESSION['user_id'] = $user['id'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Грешен имейл или парола!";
    }
}
?>
<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <title>Вход</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 100vh; display: flex; align-items: center; }
        .card { border: none; border-radius: 1rem; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card shadow-lg p-4">
                <h2 class="text-center mb-4 fw-bold">Вход</h2>
                
                <?php if($error): ?>
                    <div class="alert alert-danger p-2 small text-center"><?= $error ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Имейл</label>
                        <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Парола</label>
                        <input type="password" name="password" class="password" class="form-control" style="width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ced4da;" required>
                    </div>
                    <div class="d-grid mt-4">
                        <button name="login" class="btn btn-primary btn-lg">Влез</button>
                    </div>
                </form>
                <div class="text-center mt-3">
                    <p class="small">Нямате профил? <a href="register.php">Регистрирайте се</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>