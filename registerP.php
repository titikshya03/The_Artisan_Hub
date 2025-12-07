<?php
include_once "navbar.php";
if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $social = $_POST['social'];
    $profile_pic = $_FILES['profile']['name'] ?? null;

    $_SESSION['name'] = $name;
    $_SESSION['gender'] = $gender;
    $_SESSION['dob'] = $dob;
    if(isset($_FILES['profile']) && $_FILES['profile']['error'] == 0){
    $targetDir = "./uploads/"; 
    $fileName = time() . "_" . basename($_FILES["profile"]["name"]);
    $targetFile = $targetDir . $fileName;

        if(move_uploaded_file($_FILES["profile"]["tmp_name"], $targetFile)){
        $_SESSION['profile'] = $targetFile;
        }
    }

    $_SESSION['social'] = $social;

    header("Location: registerC.php");
    exit;
}
 
?>

<div class="content">
    <div class="container d-flex flex-column">
        <div class="row">
            <div class="col-md-6 mx-auto">
                <h1 class="text-center mb-5 mt-5">Personal Details</h1>
                <div class="card shadow p-4 justify-content-center mx-auto" style="width: 450px;">
                    <form action="registerP.php" method="post" id="registerPForm" onsubmit="return validate(event)" enctype="multipart/form-data">
                        <div class="mb-4">
                            <label class="form-label fw-bold"><i class="bi bi-person-fill me-2"></i> Name:</label>
                            <input type="text" class="form-control border-secondary" id="name" name="name" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-check-label fw-bold">Gender: </label>
                            <input class="form-check-input border-secondary mx-2 me-3" type="radio" name="gender" value="Male" required><i class="bi bi-gender-male"></i> Male
                            <input class="form-check-input border-secondary mx-2 me-3" type="radio" name="gender" value="Female" required><i class="bi bi-gender-female"></i> Female
                            <input class="form-check-input border-secondary mx-2 me-3" type="radio" name="gender" value="Others" required><i class="bi bi-gender-ambiguous"></i> Others
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold"><i class="bi bi-calendar-date-fill me-2"></i> Date Of Birth:</label>
                            <input type="date" class="form-control border-secondary" id="dob" name="dob" required>
                            <label class="error" id="dobError" style="color: red;"></label>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold"><i class="bi bi-cloud-upload-fill me-2"></i> Upload Profile Image:</label>
                            <input type="file" class="form-control border-secondary" id="profile_pic" name="profile">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold"><i class="bi bi-globe"></i> Social Media Handle:</label>
                            <input type="text" class="form-control border-secondary" id="social_media" name="social">
                        </div>

                        <div class="d-flex justify-content-end mb-4">
                            <a href="./login.php" class="btn btn-primary btn-lg me-3"><i class="bi bi-arrow-left-circle-fill me-2"></i> Back</a>
                            <input type="submit" value="Next" class="btn btn-success btn-lg">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="./registerP_validator.js"></script>

<?php include_once 'footer.php'; ?>