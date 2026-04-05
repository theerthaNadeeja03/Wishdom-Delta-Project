<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>wisdom</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body class="login">
    <!-- navBar -->
    <?php
    include("navbar.php")
    ?>
    <div  >
        <form class="mt-5 ms-5 me-5 px-5" >
            <h1>Welcome Back!</h1><br><br>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Email </label>
                <input type="email" class="form-control" id="exampleInputEmail1" placeholder="Username or Email ID" aria-describedby="emailHelp">
            </div><br>
            <div class="mb-3">
                <label for="exampleInputPassword1" class="form-label">Password</label>
                <input type="password" class="form-control" placeholder="Enter Password" id="exampleInputPassword1">
            </div><br>
            <button type="submit" class="btn btn-custom" style="background-color: #289DB9;">Login<i class="bi bi-arrow-right"><i class="bi bi-arrow-right"></i></i></button><br><br>
            <p>Don’t have an account?<a href="signup.php">Sign up</a></p>
        </form>
    </div>
    <?php
    include("footer.php")
    ?>
</body>


</html>