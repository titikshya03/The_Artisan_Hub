<?php
    include_once "navbar.php";

    if($_SERVER['REQUEST_METHOD'] == "POST"){
        require_once "dbcon.php";
    
        $password = $_POST['password'];
        $c_pass = $_POST['c_pass'];

        if ($password !== $c_pass) {
            echo "<h6 class='text-center text-danger'>Passwords do not match!</h6>";
        } else {

            $hashed = password_hash($password,PASSWORD_DEFAULT);
            $id = $_SESSION['reset_user_id'];

            $qry = "UPDATE seller_data SET password=? WHERE id=?";
            $stmt = $conn->prepare($qry);
            $stmt->bind_param("si", $hashed, $id);
        
            if($stmt->execute()){
                unset($_SESSION['reset_user_id']);
                unset($_SESSION['reset_email']);

                echo "<script> alert('Password Reset Successfully!');window.location.href = 'login.php'; </script>";
                exit;
            } else {
                echo "ERROR: " . $conn->error;
            }

            $conn->close();
        }
    }
?>

<h1 class="display-5 fw-bold text-center my-5">Password Reset</h1>
<div class="container">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-body p-4">
                    <form action="" method="post" id="passwordForm" onsubmit="validate(event)">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Enter New Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
                                <input class="form-control" type="password" id="password" name="password">
                            </div>
                            <label class="error" id="passwordError" style="color: red;"></label>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Confirm New Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-shield-check"></i></span>
                                <input class="form-control" type="password" id="cpass" name="c_pass">
                            </div>
                            <label class="error" id="c_passError" style="color: red;"></label>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="login.php" class="btn btn-md btn-primary fw-bold px-4"><i class="bi bi-arrow-left-circle-fill me-2"></i> Back</a>
                            <button type="submit" class="btn btn-warning fw-bold"><i class="bi bi-lock-fill me-1"></i> Update Password</button>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="./password_validator.js"></script>

<?php include_once "footer.php"; ?>