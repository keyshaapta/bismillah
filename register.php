<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Todolist</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h3>REGISTER</h3>

        <form action="P_reg.php" method="post">
            <label for="">Username</label><br>
            <input type="text" name="username" required><br>

            <label for="">Password</label><br>
            <input type="password" name="password" required><br>

            <label for="">Name</label><br>
            <input type="text" name="name" required><br>

            <label for="">Email</label><br>
            <input type="email" name="email" required><br>

            <label for="">Birth Date</label><br>
            <input type="date" name="birth_date" required><br>

            <button type="submit">Register</button><br>

            <p>Sudah ada akun? <a href="login.php">Login</a></p>
        </form>
    </div>
</body>
</html>