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
        <title>Admin Login</title>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    </head>
    <body>
    <div class="container">
        <h2 class="mt-5">Admin Login</h2>
        <?php if (isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>
        <form method="post">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>
    </body>
    </html>
