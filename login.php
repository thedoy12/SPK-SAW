<?php
session_start();
include 'config.php';

$login_error = $register_error = $register_success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['login'])) {
        // Proses login
        $username = htmlspecialchars($_POST['username']);
        $password = $_POST['password'];

        $query = $conn->prepare("SELECT username, password, role FROM saw_users WHERE username=?");
        $query->bind_param("s", $username);
        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                header("Location: dashboard-upt.php");
                exit;
            } else {
                $login_error = "Password salah.";
            }
        } else {
            $login_error = "Username tidak ditemukan.";
        }
    } elseif (isset($_POST['register'])) {
        // Proses registrasi
        $username = $conn->real_escape_string($_POST['username']);
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $role = $conn->real_escape_string($_POST['role']);

        if ($role !== "admin" && $role !== "user") {
            $register_error = "Peran tidak valid.";
        } else {
            $query = $conn->prepare("SELECT * FROM saw_users WHERE username=?");
            $query->bind_param("s", $username);
            $query->execute();
            $result = $query->get_result();

            if ($result->num_rows > 0) {
                $register_error = "Username sudah digunakan.";
            } else {
                $query = $conn->prepare("INSERT INTO saw_users (username, password, role) VALUES (?, ?, ?)");
                $query->bind_param("sss", $username, $password, $role);
                if ($query->execute()) {
                    $register_success = "Registrasi berhasil sebagai <b>$role</b>. Silakan <a href='#' onclick='flipCard()'>Login</a>.";
                } else {
                    $register_error = "Terjadi kesalahan. Silakan coba lagi.";
                }
            }
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register</title>
    <style>
        * {
            box-sizing: border-box;
            }

        body, html {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            height: 100%;
            overflow: hidden;
        }
        .background {
            background: url('assets/img/ini_gs.jpg') no-repeat center center/cover;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            width: 400px;
            height: 500px;
            perspective: 1000px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            width: 100%;
            height: 90%;
            position: relative;
            transform-style: preserve-3d;
            transition: transform 0.8s;
        }

        .front, .back {
            width: 100%;
            height: 100%;
            position: absolute;
            backface-visibility: hidden;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
        }

        .back {
            transform: rotateY(180deg);
        }

        .flipped .card {
            transform: rotateY(180deg);
        }

        .btn {
            width: 100%;
            padding: 10px;
            margin-top: 20px;
            background: #007BFF;
            border: none;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn:hover {
            background: #0056b3;
        }

        .link {
            margin-top: 10px;
            font-size: 14px;
        }

        .link a {
            color: #007BFF;
            text-decoration: none;
            cursor: pointer;
        }

        .link a:hover {
            text-decoration: underline;
        }

        .error {
            color: red;
            font-size: 14px;
        }

        .success {
            color: green;
            font-size: 14px;
        }

        .form-group {
    margin-bottom: 15px;
    text-align: left;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-size: 14px;
}

.form-group input[type="text"],
.form-group input[type="password"],
.form-group select {
    width: 100%;
    padding: 10px;
    margin: 5px 0;
    border-radius: 5px;
    border: none;
    outline: none;
}

    </style>
</head>
<body>
    <div class="background">
    <div class="container" id="container">
        <div class="card">
            <!-- Form Login -->
            <div class="front">
                <h2>Login</h2>
                <?php if ($login_error): ?>
                    <div class="error"><?= $login_error; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <input type="hidden" name="login">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn">Login</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function flipCard() {
            document.getElementById("container").classList.toggle("flipped");
        }
    </script>
</div>
</body>
</html>
