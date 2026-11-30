
<?php

session_start();

require_once "../config/database.php";

// Jika sudah login
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
$oldEmail = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $oldEmail = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($oldEmail === "" || $password === "") {

        $error = "Email dan password wajib diisi.";

    } elseif (!filter_var($oldEmail, FILTER_VALIDATE_EMAIL)) {

        $error = "Format email tidak valid.";

    } else {

        // Mencari akun pengguna
        $stmt = $pdo->prepare(
            "SELECT * FROM users WHERE email = :email LIMIT 1"
        );

        $stmt->execute([
            ':email' => $oldEmail
        ]);

        $user = $stmt->fetch();

        // Memeriksa password
        if ($user && password_verify($password, $user['password'])) {

            // Mencegah session fixation
            session_regenerate_id(true);

            // Membuat session pengguna
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];

            // Login berhasil
            header("Location: dashboard.php");
            exit;

        } else {

            $error = "Email atau password salah.";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | BLOOMÉ FLORIST</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body class="auth-body">

    <div class="auth-container">

        <div class="auth-image login-image">

            <a href="index.php" class="auth-logo">
                BLOOMÉ<span>.</span>
            </a>

            <div class="auth-image-content">

                <span>EVERY FLOWER TELLS A STORY</span>

                <h1>
                    Welcome<br>
                    Back to Bloomé.
                </h1>

                <p>
                    Sign in and explore our beautiful
                    floral collections.
                </p>

            </div>

        </div>


        <div class="auth-form-wrapper">

            <div class="auth-form">

                <a href="index.php" class="back-home">
                    ← Back to Home
                </a>

                <div class="auth-heading">

                    <span>WELCOME BACK</span>

                    <h2>Login Account</h2>

                    <p>
                        Enter your account details to continue.
                    </p>

                </div>


                <?php if (isset($_GET['registered'])): ?>

                    <div class="alert alert-success">
                        Registrasi berhasil! Silakan login.
                    </div>

                <?php endif; ?>


                <?php if ($error): ?>

                    <div class="alert alert-danger">
                        <?= htmlspecialchars($error) ?>
                    </div>

                <?php endif; ?>


                <form method="POST" id="loginForm">

                    <div class="mb-3">

                        <label for="email" class="form-label">
                            Email Address
                        </label>

                        <input
                            type="email"
                            class="form-control auth-input"
                            id="email"
                            name="email"
                            placeholder="Enter your email"
                            value="<?= htmlspecialchars($oldEmail) ?>"
                            required
                        >

                    </div>


                    <div class="mb-4">

                        <label for="password" class="form-label">
                            Password
                        </label>

                        <input
                            type="password"
                            class="form-control auth-input"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                        >

                    </div>


                    <button type="submit"
                            class="btn btn-bloom w-100 auth-submit">

                        Login Now

                    </button>

                </form>


                <p class="auth-switch">

                    Don't have an account?

                    <a href="register.php">Create Account</a>

                </p>

            </div>

        </div>

    </div>


    <script src="../assets/js/script.js"></script>

</body>

</html>
