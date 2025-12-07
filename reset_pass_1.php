<?php
    include_once "navbar.php";
    
    $msg = "";
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        require_once "dbcon.php";
    
        $email = $_POST['email'];
        $dob   = $_POST['dob'];
    
        $qry = "SELECT id FROM seller_data WHERE email = ? AND dob = ?";
        $stmt = $conn->prepare($qry);
        $stmt->bind_param("ss", $email, $dob);
        $stmt->execute();
        $result = $stmt->get_result();
    
        if($result->num_rows == 1){
            $data = $result->fetch_assoc();
            $_SESSION['reset_user_id'] = $data['id'];
            $_SESSION['reset_email'] = $email;
            
            echo "<script> alert('Credentials validated successfully!');window.location.href = 'reset_pass_2.php'; </script>";
            exit;
        } else {
            $msg = "Email and Date of Birth do not match our records!";
        }
    }
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

<h1 class="display-5 fw-bold text-center my-5">Credential Validation</h1>
<div class="container">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-body p-4">
                    <form action="" method="post">
                        <p class="text-center text-danger fw-bold"><?php echo $msg; ?></p>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                                <input class="form-control" type="email" id="email" name="email">
                                <label class="error" id="emailError" style="color: red;"></label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Enter Date of Birth</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-calendar-event-fill"></i></span>
                                <input class="form-control" type="date" id="dob" name="dob" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="login.php" class="btn btn-md btn-primary fw-bold px-4"><i class="bi bi-arrow-left-circle-fill me-2"></i> Back</a>
                            <button type="submit" class="btn btn-md btn-warning fw-bold px-4"><i class="bi bi-check-circle-fill me-2"></i> Verify</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once "footer.php"; ?>