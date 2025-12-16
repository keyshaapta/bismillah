<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Todolist</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h3>LOGIN</h3>

        <form action="P_log.php" method="POST">
            <label for="">Username</label><br>
            <input type="text" name="username" required><br>

            <label for="">Password</label><br>
            <input type="password" name="password" required><br>

            <button type="submit">Login</button><br>

            <p>Belum ada akun? <a href="register.php">Register</a></p>
        </form>
    </div>
</body>
</html>