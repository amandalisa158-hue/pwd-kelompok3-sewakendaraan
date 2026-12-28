<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin Sewa Kendaraan</title>
</head>
<body>
    <h2>Login Admin</h2>
    <form action="proses_login.php" method="post">
        <label>Username</label> <br>
        <input type="text" name="username" maxlength="50" required>
        <br><br>

        <label>Password</label> <br>
        <input type="password" name="password" maxlength="100" required>
        <br><br>

        <button type="submit" name="login">Login</button>
    </form>
</body>
</html> 