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
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .custom-navbar {
      background-color: lightblue !important;
    }
  </style>
</head>

<body>
  <!-- Navbar Start -->
  <nav class="navbar navbar-expand-lg bg-body-tertiary custom-navbar">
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
            <a class="nav-link" href="register.php">Register</a>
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
    <div class="container col-12 col-md-6 center-form">
      <h2 class="text-center mb-4">Please Login Here</h2>
      <form action="login.php" method="post">
        <?php
        if (isset($_POST["submit"])) {
          $email = $_POST["email"];
          $password = $_POST["password"];
          require_once "coneect-databaase.php";

          $sql = "SELECT * FROM users WHERE email = '$email'";
          $result = mysqli_query($conn, $sql);
          $user = mysqli_fetch_array($result, MYSQLI_ASSOC);

          if ($user) {
            if (password_verify($password, $user["password"])) {
              session_start();
              $_SESSION["user"] = "yes";
              header("Location: welcome.php");
              die();
            } else {
              echo "<div class='alert alert-danger'>Wrong Password</div>";
            }
          } else {
            echo "<div class='alert alert-danger'>Wrong Email</div>";
          }
        }

        ?>

        <div class="form-group col-12 col-md-6 mb-3 w-100">
          <label for="inputEmail4">Email</label>
          <input type="email" name="email" class="form-control" id="inputEmail4" placeholder="Email">
        </div>



        <div class="form-group col-12 col-md-6 mb-3 w-100">
          <label for="inputPassword4">Password</label>
          <input type="password" name="password" class="form-control" id="inputPassword4" placeholder="Password">
        </div>




        <button type="submit" name="submit" class="btn btn-primary w-100">Sign in</button>
        <p>Not register yet? <a href="register.php">Register Here</a></p>
      </form>
    </div>
  </div>
  <!-- Form Section End -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>