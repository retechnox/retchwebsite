<?php
ob_start();
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = trim((string)($_POST['password'] ?? ''));
    $authenticated = false;

    $getEnvVar = static function (string $key): string {
        $val = getenv($key);
        if ($val === false || $val === '') {
            $val = $_ENV[$key] ?? ($_SERVER[$key] ?? '');
        }
        return trim((string)$val);
    };

    // 1. Check Render environment variables (ADMIN_USERNAME / ADMIN_PASSWORD)
    $envUser = $getEnvVar('ADMIN_USERNAME');
    $envPass = $getEnvVar('ADMIN_PASSWORD');
    if ($envUser !== '' && $envPass !== '') {
        if (hash_equals($envUser, $username) && hash_equals($envPass, $password)) {
            $authenticated = true;
        }
    }

    // 2. Fallback to existing MySQL admins table if not authenticated via env vars
    if (!$authenticated) {
        try {
            $pdo = include 'db.php';
            $hashedPassword = md5($password);
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = :username AND password = :password");
            $stmt->bindParam(':username', $username, PDO::PARAM_STR);
            $stmt->bindParam(':password', $hashedPassword, PDO::PARAM_STR);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $authenticated = true;
            }
        } catch (PDOException $e) {
            if ($envUser === false || $envUser === '') {
                die("Error: " . $e->getMessage());
            }
        }
    }

    if ($authenticated) {
        session_regenerate_id(true);
        $_SESSION['loggedin'] = true;
        header("Location: admin.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
ob_end_flush();
?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Retechnox Admin Login</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
        <style>
            body {
                font-family: 'Poppins', sans-serif;
                background-color: #070d18;
                background-image:
                    radial-gradient(circle at 18% 18%, rgba(56, 189, 248, 0.16) 0%, transparent 40%),
                    radial-gradient(circle at 82% 82%, rgba(14, 165, 233, 0.14) 0%, transparent 42%);
                color: #ffffff;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }
            .login-card {
                width: 100%;
                max-width: 410px;
                background: #0d1f38;
                border: 1px solid rgba(56, 189, 248, 0.28);
                border-radius: 18px;
                padding: 32px 28px;
                box-shadow: 0 20px 45px rgba(0, 0, 0, 0.45);
            }
            .form-control {
                background-color: #071222;
                border: 1px solid rgba(56, 189, 248, 0.3);
                color: #ffffff;
                padding: 10px 14px;
            }
            .form-control:focus {
                background-color: #09172b;
                border-color: #38bdf8;
                color: #ffffff;
                box-shadow: 0 0 0 0.2rem rgba(56, 189, 248, 0.2);
            }
            .btn-login {
                background: linear-gradient(135deg, #0ea5e9, #132f51);
                border: 1px solid #38bdf8;
                color: #ffffff;
                font-weight: 600;
                padding: 10px 16px;
            }
            .btn-login:hover {
                background: linear-gradient(135deg, #38bdf8, #0284c7);
                color: #050a14;
            }
        </style>
    </head>
    <body>
    <div class="login-card">
        <div class="text-center mb-4">
            <img src="../img/rtx-white.png?v=2" alt="Retechnox Logo" style="height:36px;width:auto;" class="mb-2">
            <h4 class="fw-bold mb-1">Retechnox Admin</h4>
            <p class="small text-info mb-0">Sign in to manage events, logos &amp; programs</p>
        </div>
        <?php if (isset($error)) { echo "<div class='alert alert-danger py-2 small'>" . htmlspecialchars($error) . "</div>"; } ?>
        <form method="post">
            <div class="mb-3">
                <label for="username" class="form-label small">Username</label>
                <input type="text" name="username" id="username" class="form-control" required autofocus>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label small">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-login w-100">Login to Dashboard</button>
        </form>
    </div>
    </body>
    </html>
