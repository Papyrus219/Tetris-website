<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tetris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1 id="title">Tetris</h1>
        <hr>
    </header>
    <main>
        TEST
        <div class="container">
            <div class="row">Test</div>
        </div>

        <form action="index.php" method="post">
            <label class="label" id="username_label">Username: </label>
            <input type="text" name="username" required> <br>
            <label class="label" id="username_label">Password: </label>
            <input type="text" name="password" required> <br>

            <input type="submit" value="Register">
        </form>

        <?php 
            include user_manger.php;

            $username = $_POST["username"];
            $password = $_POST["password"];

            $register = new User_manager();
            $register->Register($username,$password);
        ?>
    </main>
    <footer>
        
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>
</html>