<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php
        if(isset($_POST["submit"])){
            $email = $_POST["email"];
            $password = $_POST["password"];
            
        }
    ?>
    <div class="container">
        <h1>Make your login</h1>
        <form action="login.php" method="post">
            <div class="form-gorup">
                <input type="email" class="form-control" name="email" placeholder="Email">
            </div>
            <div class="form-gorup">
                <input type="password" class="form-control" name="password" placeholder="Password">
            </div>
            
            <div class="form-gorup">
                <input type="submit" class="form-control" name="submit" placeholder="Login">
            </div>
        </form>

    </div>

</body>

</html>