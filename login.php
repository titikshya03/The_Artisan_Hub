<?php 
include_once 'navbar.php'; 
$msg = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
  require_once "dbcon.php";

  $email = $_POST['email'];
  $password = $_POST['password'];

  if ($email === "admin1@gmail.com") {
    if ($password === "Admin@123") {
        $_SESSION['is_admin'] = true;
        $_SESSION['email'] = $email;
        echo "<script>
                alert('Admin login successful! Redirecting to Admin Dashboard...');
                window.location.href = 'admin_dashboard.php';
              </script>";
        exit;
    } else {
        $msg = "Invalid admin password!";
    }
  } else {
    $qry = "SELECT * FROM seller_data WHERE email=?";
    $stmt = $conn->prepare($qry);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $data = $result->fetch_assoc();

        if (password_verify($password, $data['password'])) {
            $_SESSION['seller_id'] = $data['id'];
            $_SESSION['name'] = $data['name'];
            $_SESSION['email'] = $data['email'];

            echo "<script>
                    alert('Login successful! Welcome, ".$data['name']."');
                    window.location.href = 'dashboard.php';
                  </script>";
            exit;
        } else {
            $msg = "Invalid password!";
        }
    } else {
        $msg = "No account found with that email!";
    }
  }

  $conn->close();
}
?>
<link rel="stylesheet" href="./asset/css/style_login.css">
<div class="content mb-5">
  <div class="row h-100">
    <div class="col-md-6 img-col">
      <img src="./asset/images/artisan_loginPage.jpg" alt="Login Image" class="img-fluid d-none d-md-block">
    </div>
    <div class="col-12 col-md-6 p-0 mt-5">
      <h1 class="text-center mb-4 fs-1">Login</h1>
      <div class="form-card mt-5">
        <div class="text-center text-danger fw-bold fs-6"><?php echo $msg; ?></div>

        <form action="" method="post" id="Loginform" onsubmit="validate(event)">
          <div class="mb-4">
            <label for="email" class="form-label fw-bold mt-2" style="color: black"><i class="fa-solid fa-envelope"></i> Email address</label>
            <input type="text" class="form-control mt-3" id="email" name="email" placeholder="Enter email">
            <label class="error" id="nameError" style="color: red;"></label>
          </div>
          <div class="mb-4">
            <label for="password" class="form-label fw-bold mt-3" style="color: black"><i class="fa-solid fa-lock"></i> Password</label>
            <input type="password" class="form-control mt-3" id="password" name="password" placeholder="Enter password">
            <label class="error" id="passwordError" style="color: red;"></label>
          </div>
          <div class="d-grid mb-4">
            <button type="submit" class="btn btn-primary mt-5"><i class="fa-solid fa-right-to-bracket"></i> Login</button>
          </div>
          <div class="text-center mb-5 mt-5">
            <a href="reset_pass_1.php" class="text-decoration-none"><i class="fa-solid fa-question-circle"></i> Forgot Password?</a>
          </div>
          <div class="text-center mb-4">
            <span style="color: black">New user? </span>
            <a href="./registerP.php" class="fw-bold text-decoration-none"> <i class="fa-solid fa-user-plus ms-2 me-1"></i> REGISTER NOW</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="./login_validator.js"></script>

<?php include_once 'footer.php'; ?>