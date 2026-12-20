<?php
include 'db.php';
session_start();

$error="";

if($_SERVER['REQUEST_METHOD']==="POST"){

    $email=$_POST['email'];
    $pass=$_POST['password'];

    $sql=$conn->prepare("select name, password from user where email=?");
    $sql->bind_param('s',$email);
    $sql->execute();
    $sql->bind_result($name,$password);
    $userFound=$sql->fetch();
    $sql->close();

    if($userFound && is_string($password) && password_verify($pass,$password)){
        $_SESSION['email']=$email;
        $_SESSION['name']=$name;
        header('Location:Dashboard.php');
        exit;
    }
    else{
        $error="Invalid email or Password";
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <title></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <h2 class="text-center mt-5">Login With Us</h2>

    <div class="container col-md-5 mt-4">

        <form action="" method="POST">

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" required>
            </div>

            <p class="text-danger"><?php echo $error; ?></p>

            <button type="submit" class="btn btn-primary">Login</button>

            <a href="Register.php" class="btn btn-success">Register</a>

        </form>

    </div>

</body>
</html>