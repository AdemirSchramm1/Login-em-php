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
    if (isset($_POST["submit"])) {
        $email = $_POST["email"];
        $password = $_POST["password"];

        $errors = array();

         require_once "database.php";
         $sql = "SELECT * FROM users WHERE email = '$email'";
         $result = mysqli_query($conn , $sql);
        $user = mysqli_fetch_assoc($result);
         if($user){
            if( password_verify($password, $user["password"])){
             echo "<div class='alert alert-success'>You make your login</div>";
             header("location: index.php");
            }else{
                echo "<div class='alert alert-danger'>Your password doesn't match</div>";
            }
           }else{
            echo "<div class='alert alert-danger'>Your credentials doesn't match</div>";
         }
    }
    ?>
    <div class="container">
        <h1>Make your login</h1>
        <form action="login.php" method="POST">
            <div class="form-group">
                <input type="email" class="form-control" name="email" placeholder="Email">
            </div>
            <div class="form-group">
                <input type="password" class="form-control" name="password" placeholder="Password">
            </div>

            <div class="form-btn">
                <input type="submit" class="btn btn-primary" value="submit" name="submit">
            </div>
        </form>
        <div class="sendtologin">
            <p>Don't have any account?</p>
            <a href="registration.php">Registration</a>
        </div>
    </div>

</body>

</html>