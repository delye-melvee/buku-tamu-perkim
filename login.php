<?php
session_start();
if(isset($_POST['login'])){
    // Ganti username dan password sesukamu
    if($_POST['user'] == 'adminperkim' && $_POST['pass'] == 'nganjuk123'){
        $_SESSION['admin'] = true;
        header("Location: admin.php");
    } else {
        $error = "Username atau Password Salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-secondary">
    <div class="container mt-5">
        <div class="card mx-auto shadow" style="max-width: 400px;">
            <div class="card-body">
                <h4 class="text-center">Login Staf</h4>
                <form method="POST">
                    <div class="mb-3"><input type="text" name="user" class="form-control" placeholder="Username" required></div>
                    <div class="mb-3"><input type="password" name="pass" class="form-control" placeholder="Password" required></div>
                    <button type="submit" name="login" class="btn btn-primary w-100">Masuk</button>
                </form>
                <?php if(isset($error)) echo "<p class='text-danger mt-2'>$error</p>"; ?>
            </div>
        </div>
    </div>
</body>
</html>