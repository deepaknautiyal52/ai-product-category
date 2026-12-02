<?php

require_once __DIR__ . '/bootstrap.php';

use App\Services\AdminAuth;

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';

    if (AdminAuth::attempt($password)) {
        header('Location: admin.php');
        exit;
    }

    $error = 'Incorrect password.';
}

if (AdminAuth::isLoggedIn()) {
    header('Location: admin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    * { box-sizing: border-box; }
    body {
        margin: 0;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Inter', sans-serif;
        background: radial-gradient(1000px 500px at 10% -10%, rgba(109,91,246,.14), transparent), #f3f4fb;
        padding: 20px;
    }
    form {
        background: #fff;
        border: 1px solid #e7e8f2;
        border-radius: 18px;
        box-shadow: 0 20px 50px rgba(23,20,60,.12);
        padding: 32px;
        width: 100%;
        max-width: 340px;
    }
    h1 { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 20px; margin: 0 0 6px; }
    p.sub { margin: 0 0 22px; color: #686c80; font-size: 13.5px; }
    label { display: block; font-size: 12px; font-weight: 700; color: #9497a8; text-transform: uppercase; letter-spacing: .05em; margin-bottom: 8px; }
    input {
        width: 100%;
        padding: 12px 14px;
        border-radius: 10px;
        border: 1.5px solid #d9dbee;
        font-size: 14.5px;
        font-family: inherit;
        outline: none;
        margin-bottom: 16px;
    }
    input:focus { border-color: #6d5bf6; box-shadow: 0 0 0 4px rgba(109,91,246,.14); }
    button {
        width: 100%;
        border: none;
        background: linear-gradient(135deg, #7c6bff, #ff6b8b);
        color: #fff;
        font-weight: 700;
        font-size: 14.5px;
        padding: 13px;
        border-radius: 10px;
        cursor: pointer;
    }
    .error { background: #fff3f3; border: 1px solid #ffd3d6; color: #ab2430; padding: 10px 14px; border-radius: 10px; font-size: 13px; margin-bottom: 16px; }
</style>
</head>
<body>
    <form method="post">
        <h1>Admin Chat Login</h1>
        <p class="sub">Sign in to reply to customer conversations.</p>
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" autofocus required>
        <button type="submit">Sign In</button>
    </form>
</body>
</html>
