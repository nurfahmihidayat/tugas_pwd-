<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Nur fahmi dengan NIM 250102055 -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="form.css?v=2">
</head>
<body>
       <header class="navbar">
        <h1>Masuk sebagai Admin</h1>
        <nav>
            <ul class="menu">
                <li><a href="#hubungi">Hubungi</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <div class="wadah-logo">
            <img src="pnc.png" alt="Logo PNC" class="logo">
        </div>
    <form action="proses_login.php" method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" maxlength="50" required autofocus>
        <br>
        <br>
        <label>Password:</label><br>
        <input type="text" name="password" maxlength="100" required autofocus>
        <br>
        <br>
        <button type="submit" name="login"> LOGIN </button>
    </form>
    </main>
</body>
</html>