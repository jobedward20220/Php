<?php
session_start();

if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <div class="container">
        <div class="profile-card shadow-sm">
            <div class="text-center mb-4">
                <img src="https://th.bing.com/th/id/R.a70420ebd23e2f76a61e422d27a4e421?rik=cM67nvw4gBJOcg&riu=http%3a%2f%2flh5.ggpht.com%2f-cUEu7o_9r3M%2fUOw_60VpzUI%2fAAAAAAAAlps%2f4O9wwR6xRkM%2fimage%2525255B3%2525255D.png%3fimgmax%3d800&ehk=wxSQMdnsAerehF8syMcpa2Q6c%2b2BZ2p1%2f7i4O3VabFc%3d&risl=&pid=ImgRaw&r=0" class="rounded-circle mb-3" alt="Avatar" width="120" height="120">
                <h3><?= htmlspecialchars($user['name'] ?? 'No Name') ?></h3>
            </div>
            <ul class="list-group list-group-flush mb-3">
                <li class="list-group-item text-center">
                    <p>Kung hindi ikaw, sino? Kung hindi ngayon, kailan?</p>
                </li>
            </ul>
            <div class="text-center">
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </div>
</body>

</html>