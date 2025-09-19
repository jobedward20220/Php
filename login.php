<?php
session_start();

$users = [
    'robin@gmail.com' => ['id' => 1, 'name' => 'Robin Hood', 'password' => 'robin123']
];

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!$email || !$password) {
        $error = "Both email and password are required!";
    } elseif (!isset($users[$email]) || $users[$email]['password'] !== $password) {
        $error = "Incorrect email or password!";
    } else {
        $_SESSION['user'] = $users[$email];
        header("Location: profile.php?user=" . $users[$email]['id']);
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <div class="card mt-5 shadow-sm p-4" style="max-width: 400px; margin:auto;">
        <h2 class="text-center mb-4">Login</h2>
        <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST">
            <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
            <button class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</div>
</body>
</html>
