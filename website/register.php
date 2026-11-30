
<?php

session_start();

require_once "../config/database.php";

// Jika sudah login, arahkan ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";
$oldName = "";
$oldEmail = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $oldName = trim($_POST['name'] ?? '');
    $oldEmail = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // Validasi data
    if ($oldName === "" || $oldEmail === "" ||
        $password === "" || $confirmPassword === "") {

        $error = "Semua kolom wajib diisi.";

    } elseif (strlen($oldName) > 100) {

        $error = "Nama maksimal 100 karakter.";

    } elseif (!filter_var($oldEmail, FILTER_VALIDATE_EMAIL)) {

        $error = "Format email tidak valid.";

    } elseif (strlen($password) < 8) {

        $error = "Password minimal 8 karakter.";

    } elseif ($password !== $confirmPassword) {

        $error = "Konfirmasi password tidak sesuai.";

    } else {

        // Cek email yang sudah terdaftar
        $check = $pdo->prepare(
            "SELECT id FROM users WHERE email = :email"
        );

        $check->execute([
            ':email' => $oldEmail
        ]);

        if ($check->fetch()) {

            $error = "Email sudah terdaftar. Gunakan email lain.";

        } else {

            // Hash password
            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Simpan pengguna
            $insert = $pdo->prepare(
                "INSERT INTO users (name, email, password)
                 VALUES (:name, :email, :password)"
            );

            $insert->execute([
                ':name' => $oldName,
                ':email' => $oldEmail,
                ':password' => $hashedPassword
            ]);

            // Redirect ke login
            header("Location: login.php?registered=success");
            exit;

        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | BLOOMÉ FLORIST</title>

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

        <div class="auth-image register-image">

            <a href="index.php" class="auth-logo">
                BLOOMÉ<span>.</span>
            </a>

            <div class="auth-image-content">

                <span>JOIN OUR COMMUNITY</span>

                <h1>
                    Let Your<br>
                    Moments Bloom.
                </h1>

                <p>
                    Create an account and discover beautiful
                    floral arrangements for every occasion.
                </p>

            </div>

        </div>


        <div class="auth-form-wrapper">

            <div class="auth-form">

                <a href="index.php" class="back-home">
                    ← Back to Home
                </a>

                <div class="auth-heading">

                    <span>WELCOME TO BLOOMÉ</span>

                    <h2>Create Account</h2>

                    <p>
                        Fill in your information to get started.
                    </p>

                </div>


                <?php if ($error): ?>

                    <div class="alert alert-danger">
                        <?= htmlspecialchars($error) ?>
                    </div>

                <?php endif; ?>


                <form method="POST" id="registerForm">

                    <div class="mb-3">

                        <label for="name" class="form-label">
                            Full Name
                        </label>

                        <input
                            type="text"
                            class="form-control auth-input"
                            id="name"
                            name="name"
                            placeholder="Enter your full name"
                            value="<?= htmlspecialchars($oldName) ?>"
                            maxlength="100"
                            required
                        >

                    </div>


                    <div class="mb-3">

                        <label for="email" class="form-label">
                            Email Address
                        </label>

                        <input
                            type="email"
                            class="form-control auth-input"
                            id="email"
                            name="email"
                            placeholder="example@email.com"
                            value="<?= htmlspecialchars($oldEmail) ?>"
                            required
                        >

                    </div>


                    <div class="mb-3">

                        <label for="password" class="form-label">
                            Password
                        </label>

                        <input
                            type="password"
                            class="form-control auth-input"
                            id="password"
                            name="password"
                            placeholder="Minimum 8 characters"
                            minlength="8"
                            required
                        >

                    </div>


                    <div class="mb-4">

                        <label for="confirm_password" class="form-label">
                            Confirm Password
                        </label>

                        <input
                            type="password"
                            class="form-control auth-input"
                            id="confirm_password"
                            name="confirm_password"
                            placeholder="Repeat your password"
                            minlength="8"
                            required
                        >

                    </div>


                    <button type="submit"
                            class="btn btn-bloom w-100 auth-submit">

                        Create Account

                    </button>

                </form>


                <p class="auth-switch">

                    Already have an account?

                    <a href="login.php">Login here</a>

                </p>

            </div>

        </div>

    </div>


    <script src="../assets/js/script.js"></script>

</body>

</html>
