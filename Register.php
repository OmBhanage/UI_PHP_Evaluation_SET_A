<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD']==="POST") {
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=password_hash($_POST['password'],PASSWORD_DEFAULT);
    $phone=$_POST['phone'];
    $date_of_birth=$_POST['dob'];
    $address=$_POST['address'];
    $city=$_POST['city'];
    $accounttype=$_POST['account_type'];
    $preferredcontact=$_POST['preferred_contact'];

    $sql=$conn->prepare("insert into user (name, email, password, phone,dob,address,city,account_type,preferred_contact) values (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $sql->bind_param('sssssssss', $name, $email, $password, $phone, $date_of_birth, $address, $city, $accounttype, $preferredcontact);

    if ($sql->execute()) {
        header('Location:Login.php');
        exit;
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

    <style>
        body {
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            animation: gradient 10s ease infinite;
        }

        @keyframes gradient {
            0% {background-position: 0% 50%;}
            50% {background-position: 100% 50%;}
            100% {background-position: 0% 50%;}
        }
    </style>
</head>

<body>

    <h2 class="text-center mt-5 text-white">Register With Us</h2>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-6 mx-auto bg-white p-4 rounded">

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>

                     <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" class="form-control" name="phone" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" class="form-control" name="dob" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" class="form-control" name="address" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">City</label>
                        <input type="text" class="form-control" name="city" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Account Type</label>
                        <input type="text" class="form-control" name="account_type" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">preferred Contact</label>
                        <input type="text" class="form-control" name="preferred_contact" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Register</button>

                    <a href="Login.php" class="btn btn-success">Login</a>

                </form>

            </div>
        </div>
    </div>

</body>
</html>