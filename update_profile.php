<?php
include_once 'navbar.php';
include_once 'check.php';
require_once "dbcon.php";

if (!isset($_SESSION['seller_id'])) {
    header('location:login.php');
    exit;
}
$id = $_SESSION['seller_id'];
$qry = "SELECT * FROM seller_data WHERE id=?";
$stmt = $conn->prepare($qry);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows <= 0) {
    header("location:dashboard.php");
    exit;
}
$data = $result->fetch_assoc();
?>

<style>
    .page-transition {
        transform: scale(0.8);
        opacity: 0;
        transition: all 0.6s ease;
    }

    .page-transition.show {
        transform: scale(1);
        opacity: 1;
    }

    .page-transition.exit {
        transform: scale(0.8);
        opacity: 0;
    }
</style>

<div class="page-transition">
    <div class="content">
        <div class="container d-flex flex-column">
            <div class="row">
                <div class="col-md-6 mx-auto py-5">
                    <h1 class="text-center mb-5 mt-5">Update Profile Details</h1>
                    <div class="card shadow p-4 mx-auto" style="width: 450px;">
                        <form action="" method="post" class="updateForm" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="bi bi-person-fill me-2"></i> Name:</label>
                                <input type="text" name="name" id="name" class="form-control border-secondary" value="<?php echo $data['name'] ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Gender:</label>
                                <input type="radio" name="gender" value="Male" <?php echo $data['gender'] === 'Male' ? 'checked' : ''; ?> class="ms-2 me-2"><i class="bi bi-gender-male"></i> Male
                                <input type="radio" name="gender" value="Female" <?php echo $data['gender'] === 'Female' ? 'checked' : ''; ?> class="ms-2 me-2"><i class="bi bi-gender-female "></i> Female
                                <input type="radio" name="gender" value="Others" <?php echo $data['gender'] === 'Others' ? 'checked' : ''; ?> class="ms-2 me-2"><i class="bi bi-gender-ambiguous"></i> Others
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="bi bi-calendar-date-fill me-2"></i> DOB:</label>
                                <input type="date" name="dob" id="dob" class="form-control border-secondary" value="<?php echo $data['dob'] ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Social Media:</label>
                                <input type="text" name="social" id="social" class="form-control border-secondary" value="<?php echo $data['social'] ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="bi bi-envelope-fill me-2"></i> Email:</label>
                                <input type="email" name="email" id="email" class="form-control border-secondary" value="<?php echo $data['email'] ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="bi bi-telephone-fill me-2"></i> Mobile:</label>
                                <input type="tel" name="phone" id="phone" class="form-control border-secondary" value="<?php echo $data['phone'] ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="bi bi-geo-alt-fill me-2"></i> Address:</label>
                                <textarea class="form-control border-secondary mb-2" rows="5" cols="20" name="address" required><?php echo $data['address'] ?></textarea>
                            </div>
                            
                                <input type="hidden" name="profile" value="<?php echo $data['profile']; ?>">

                                <div class="mb-4">
                                    <label class="form-label fw-bold"><i class="bi bi-person-circle"></i> Uploaded Profile Image:</label>
                                    <?php if(!empty($data['profile'])): ?>
                                        <img id="profilePreview" src="<?php echo $data['profile']; ?>"  
                                            alt="Profile" class="img-fluid mb-2" style="max-height:100px;">
                                    <?php else: ?>
                                        <img id="profilePreview" src=""  
                                            alt="Profile" class="img-fluid mb-2" style="max-height:100px; display:none;">
                                    <?php endif; ?>

                                    <div class="input-group">
                                        <input type="text" class="form-control border-secondary"  
                                            id="fileNameDisplay"  
                                            value="<?php echo !empty($data['profile']) ? basename($data['profile']) : 'No file chosen'; ?>"  
                                            readonly>

                                        <input type="file" class="form-control border-secondary"  
                                            id="profile" name="new_profile"  
                                            style="display:none;" accept="image/*">

                                        <button class="btn btn-outline-secondary" type="button"  
                                                onclick="document.getElementById('profile').click();"><i class="bi bi-folder"></i> Browse
                                        </button>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between my-3">
                                    <a href="delete_profile.php?id=<?php echo $data['id'];?>" class="btn btn-lg btn-danger" onclick="return confirm('Are you sure you want to delete your Profile Permanently?')"><i class="bi bi-trash"></i>Delete My Profile</a>
                                    <div>
                                        <a href="dashboard.php" class="btn btn-primary btn-lg me-3"><i class="bi bi-arrow-left-circle-fill me-2"></i> Back</a>
                                        <button type="submit" class="btn btn-success fw-bold"><i class="bi bi-pencil-square me-2"></i> Update Profile</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="./asset/jQuery/jquery-3.7.1.min.js"></script>

<script>
    document.getElementById('profile').addEventListener('change', function() {
        const fileInput = this;
        const fileName = fileInput.files.length ? fileInput.files[0].name : "No file chosen";
        document.getElementById('fileNameDisplay').value = fileName;
        if (fileInput.files && fileInput.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('profilePreview');
                preview.src = e.target.result;
                preview.style.display = "block";
            }
            reader.readAsDataURL(fileInput.files[0]);
        }
    });

    $(document).ready(function(){
        $(".page-transition").addClass("show");
        $("a").on("click", function(e){
            var link = this.href;
            if (link && !link.startsWith("#") && !link.startsWith("javascript:")) {
            e.preventDefault();
            $(".page-transition").removeClass("show").addClass("exit");
            setTimeout(function(){ window.location = link; }, 600);
            }
        });
    });
</script>

<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $id       = $_POST['id'];
    $name     = $_POST['name'];
    $gender   = $_POST['gender'];
    $dob      = $_POST['dob'];
    $social   = $_POST['social'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $address  = $_POST['address'];

    $profile= $_SESSION['profile'];

    if (isset($_FILES['new_profile']) && $_FILES['new_profile']['error'] == 0) {
        $targetDir = "./uploads/user_image/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES["new_profile"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["new_profile"]["tmp_name"], $targetFile)) {
            $profile = $targetFile;
        }
    }

    $qry = "UPDATE seller_data SET name=?, gender=?, dob=?, profile=?, social=?, email=?, phone=?, address=? WHERE id=?";
    $stmt = $conn->prepare($qry);
    $stmt->bind_param("ssssssssi", $name, $gender, $dob, $profile, $social, $email, $phone, $address, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Profile Updated Successfully!'); window.location.href='dashboard.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }

    $conn->close();
}

include_once 'footer.php';
?>