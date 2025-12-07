<?php 
include_once "navbar.php";
include_once "check.php";

$msg = "";

if($_SERVER['REQUEST_METHOD'] == "POST"){
    require_once "dbcon.php";
    $id = $_SESSION['seller_id'];
    $old_pass = $_POST['old_pass'];
    $new_pass = $_POST['new_pass'];
    $cpass = $_POST['cpass'];

    $qry = "SELECT password FROM seller_data WHERE id = ?";
    $stmt = $conn->prepare($qry);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){
        $data = $result->fetch_assoc();
    }

    if(empty($old_pass) || empty($new_pass) || empty($cpass)){
        $msg = "Filling every field is compulsory";
    } else if(!password_verify($old_pass, $data['password'])){
        $msg = "You have entered Wrong Password";
    } else if($new_pass != $cpass){
        $msg = "Password does not match";
    } else {
        $hashed_new_pass = password_hash($new_pass, PASSWORD_DEFAULT);
        $q = "UPDATE seller_data SET password = ? WHERE id = ?";
        $stmt = $conn->prepare($q);
        $stmt->bind_param("si", $hashed_new_pass, $id);
        if($stmt->execute()){
            echo "<script> alert('Password Reset Successfully!');window.location.href = 'dashboard.php'; </script>";
            exit;
        } else {
            $msg = "UNEXPECTED ERROR: Password Update Not Done!";
        }
    }
}
?>

<h1 class="display-5 fw-bold text-center my-5">Change Password</h1>
<div class="container">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-body p-4">
                    <form action="" method="post" id="UpasswordForm" onsubmit="validate(event)">
                        <p class="text-center text-danger fw-bold mb-4"><?php echo $msg; ?></p>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Enter Old Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
                                <input class="form-control" type="password" id="old_pass" name="old_pass">
                            </div>
                            <label class="error" id="oldPasswordError" style="color: red;"></label>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Enter New Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
                                <input class="form-control" type="password" id="new_pass" name="new_pass">
                            </div>
                            <label class="error" id="newPasswordError" style="color: red;"></label>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Confirm New Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-shield-check"></i></span>
                                <input class="form-control" type="password" id="cpass" name="cpass">
                            </div>
                            <label class="error" id="cpassError" style="color: red;"></label>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="dashboard.php" class="btn btn-md btn-primary fw-bold px-4"><i class="fa-solid fa-circle-left"></i> Back</a>
                            <button type="submit" class="btn btn-warning fw-bold px-4 py-2 shadow-sm"><i class="bi bi-lock-fill"></i> Update Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function validate(event) {
    event.preventDefault();

    let form = document.getElementById("UpasswordForm");
    let oldPass = document.getElementById("old_pass").value;
    let newPass = document.getElementById("new_pass").value;
    let cpass = document.getElementById("cpass").value;

    let oldPassError = document.getElementById("oldPasswordError");
    let newPasswordError = document.getElementById("newPasswordError");
    let cpassError = document.getElementById("cpassError");

    let error = false;

    oldPassError.innerHTML = "";
    newPasswordError.innerHTML = "";
    cpassError.innerHTML = "";

    if (oldPass === "") {
        oldPassError.innerHTML = "Please enter your old password.";
        error = true;
    }

    let errorMsg = "";
    if (newPass === "") {
        errorMsg += "Please enter your new password.<br>";
    } else {
        if (!/[a-z]/.test(newPass)) errorMsg += "Password should have 1 lowercase character<br>";
        if (!/[A-Z]/.test(newPass)) errorMsg += "Password should have 1 uppercase character<br>";
        if (!/[0-9]/.test(newPass)) errorMsg += "Password should have 1 number<br>";
        if (!/[!@#$%^&*(),.?\":{}|<>]/.test(newPass)) errorMsg += "Password should have 1 special character<br>";
        if (newPass.length < 8 || newPass.length > 15) errorMsg += "Password length should be between 8 - 15<br>";
    }
    if (errorMsg !== "") {
        newPasswordError.innerHTML = errorMsg;
        error = true;
    }

    if (cpass === "") {
        cpassError.innerHTML = "Please confirm your new password.";
        error = true;
    } else if (newPass !== cpass) {
        cpassError.innerHTML = "New password and confirm password do not match.";
        error = true;
    }

    if (!error) {
        form.submit();
    }
}
</script>

<?php include_once "footer.php"; ?>