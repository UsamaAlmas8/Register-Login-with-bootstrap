<?php
session_start();
if (isset($_SESSION["user"])) {
   header("Location: welcome.php");
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .custom-navbar {
            background-color: lightblue !important;
        }
    </style>
</head>

<body>
    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg custom-navbar">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo03"
                aria-controls="navbarTogglerDemo03" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a class="navbar-brand" href="#">Login System</a>
            <div class="collapse navbar-collapse" id="navbarTogglerDemo03">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link disabled" aria-disabled="true">Contact Us</a>
                    </li>
                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>
    <!-- Navbar End -->

    <!-- Form Section Start -->
    <div class="container-fluid d-flex justify-content-center align-items-center py-5">
        <div class="container col-12 col-md-6">
            <h2 class="text-center mb-4">Please Register Here</h2>
            <form action="register.php" method="post">
                <?php
                include 'coneect-databaase.php';    

                if (isset($_POST["submit"])) {
                    $first_name = $_POST["first_name"];
                    $last_name = $_POST["last_name"];
                    $email = $_POST["email"];
                    $password = $_POST["password"];
                    $password_confirmation = $_POST["conpassword"];
                    $passwordHash = password_hash($password, PASSWORD_DEFAULT);


                    $insert = "INSERT INTO users (firstname, lastname, email, password) 
                      VALUES ('$first_name', '$last_name', '$email', '$passwordHash')";

                    $errors = array();

                    if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($password_confirmation)) {
                        array_push($errors, "All fields are required");
                    }
                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        array_push($errors, "Email is not valid");
                    }
                    if (strlen($password) < 8) {
                        array_push($errors, "Password must be at least 8 characters long");
                    }
                    if ($password !== $password_confirmation) { 
                        array_push($errors, "Password does not match");
                    }
                    $sql = "SELECT * FROM users WHERE email = '$email'";
                    $result = mysqli_query($conn, $sql);
                    $rowCount = mysqli_num_rows($result);
                    if ($rowCount > 0) {
                        array_push($errors, "Email already exists!");
                    }


                    if (count($errors) > 0) {
                        foreach ($errors as $error) {
                            echo "<div class='alert alert-danger'>$error</div>";
                        }
                    } else {
                        if ($conn->query($insert)) { 
                            echo "<div class='alert alert-success'>Registration successfully</div>";

                        }
                    }

                }
                ?>

                <div class="row">
                    <div class="form-group col-12 col-md-6 mb-3">
                        <label for="firstName">First Name</label>
                        <input type="text" name="first_name" class="form-control" id="firstName"
                            placeholder="First Name" required>
                    </div>
                    <div class="form-group col-12 col-md-6 mb-3">
                        <label for="lastName">Last Name</label>
                        <input type="text" name="last_name" class="form-control" id="lastName" placeholder="Last Name"
                            required>
                    </div>
                </div>
                <div class="form-group col-12 col-md-6 mb-3">
                    <label for="email">Email</label>
                    <input type="email" name="email" class="form-control" id="email" placeholder="Email" required>
                </div>
                <div class="row">
                    <div class="form-group col-12 col-md-6 mb-3">
                        <label for="password">Password</label>
                        <input type="password" name="password" class="form-control" id="password" placeholder="Password"
                            required>
                    </div>
                    <div class="form-group col-12 col-md-6 mb-3">
                        <label for="confirmPassword">Confirm Password</label>
                        <input type="password" name="conpassword" class="form-control" id="confirmPassword"
                            placeholder="Confirm Password" required>
                    </div>
                </div>


                <button type="submit" name="submit" class="btn btn-primary w-100">Register</button>
            </form>
                    <p>Already register <a href="login.php">Login Here</a></p>
        </div>
    </div>
    <!-- Form Section End -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>