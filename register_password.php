<?php 
include_once 'navbar.php';
include_once 'check.php';

if($_SERVER['REQUEST_METHOD'] == "POST"){
    require_once "dbcon.php";

    $password = $_POST['password'];
    $confirm_password = $_POST['c_pass'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $qry = "UPDATE seller_data SET password=? WHERE id=?";
    $stmt = $conn->prepare($qry);
    $stmt->bind_param("si", $hashed_password,$_SESSION['seller_id']);

    if ($stmt->execute()) {
        header("Location: dashboard.php");
        exit;
    } else {
        echo "ERROR: " . $conn->error;
    }
    $conn->close();
}
?>

    <div class="container d-flex flex-column">
        <div class="row">
            <div class="col-md-6 mx-auto">
                <h1 class="text-center mb-5 mt-5">Set Password</h1>
                <div class="card shadow p-4 mx-auto" style="width: 450px;">
                    <form action="" method="post" id="passwordForm" onsubmit="validate(event)">
                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="bi bi-key-fill"></i> New Password</label>
                            <input type="password" class="form-control border-secondary" id="pass" name="password">
                            <label class="error" id="passwordError" style="color: red;"></label>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="bi bi-check-circle-fill"></i> Confirm Password</label>
                            <input type="password" class="form-control border-secondary" id="c_pass" name="c_pass">
                            <label class="error" id="c_passError" style="color: red;"></label>
                        </div>

                        <div class="mb-3">
                            <button type="submit" class="btn align-center btn-primary w-100 fw-bold"><i class="bi bi-check-circle-fill me-2"></i> Confirm Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<script src="./password_validator.js"></script>

<?php include_once 'footer.php'; ?>