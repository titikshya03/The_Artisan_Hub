<?php
include_once 'navbar.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once "dbcon.php";

    $name = $_SESSION['name'];
    $gender = $_SESSION['gender'];
    $dob = $_SESSION['dob'];
    $social = $_SESSION['social'];
    $email = $_SESSION['email'];
    $phone = $_SESSION['phone'];
    $address = $_SESSION['address'];
    $profile = $_SESSION['profile'];

    $qry = "INSERT INTO seller_data(name, gender, dob, profile, social, email, phone, address) VALUES(?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($qry);
    $stmt->bind_param("ssssssss", $name, $gender, $dob, $profile, $social, $email, $phone, $address);

    if ($stmt->execute()) {
        $_SESSION['seller_id'] = $stmt->insert_id;
        header("Location: register_password.php");
        exit;
    } else {
        echo "ERROR: " . $conn->error;
    }

    $conn->close();

}

?>
<div class="content">
    <div class="container d-flex flex-column">
        <div class="row">
            <div class="col-md-6 mx-auto py-5">
                <h1 class="text-center mb-5 mt-5">Verify Details</h1>
                <div class="card shadow p-4 mx-auto" style="width: 450px;">
                    <form action="verify_login.php" method="post">
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold"><i class="bi bi-person-fill me-2"></i> Name:</label>
                            <input type="text" class="form-control border-secondary" id="name" name="name" value="<?php echo $_SESSION['name']; ?>" readonly>
                        </div>

                        <div class="mb-4">
                            <label class="form-check-label fw-bold">Gender: </label>
                            <input class="form-check-input border-secondary mx-2 me-3" type="radio" name="gender" value="Male" <?php if($_SESSION['gender']=="Male") echo "checked"; ?> disabled><i class="bi bi-gender-male"></i> Male
                            <input class="form-check-input border-secondary mx-2 me-3" type="radio" name="gender" value="Female" <?php if($_SESSION['gender']=="Female") echo "checked"; ?> disabled><i class="bi bi-gender-female"></i> Female
                            <input class="form-check-input border-secondary mx-2 me-3" type="radio" name="gender" value="Others" <?php if($_SESSION['gender']=="Others") echo "checked"; ?> disabled><i class="bi bi-gender-ambiguous"></i> Others
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold"><i class="bi bi-calendar-date-fill me-2"></i> Date Of Birth:</label>
                            <input type="date" class="form-control border-secondary" id="dob" name="dob" value="<?php echo $_SESSION['dob']; ?>" readonly>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold"><i class="bi bi-image"></i> Uploaded Profile Image:</label>
                            <?php if(!empty($_SESSION['profile'])): ?>
                                <img id="profilePreview" src="<?php echo $_SESSION['profile']; ?>"  
                                    alt="Profile" class="img-fluid mb-2" style="max-height:100px;">
                            <?php else: ?>
                                <img id="profilePreview" src=""  
                                    alt="Profile" class="img-fluid mb-2" style="max-height:100px; display:none;">
                            <?php endif; ?>

                            <div class="input-group">
                                <input type="text" class="form-control border-secondary" id="fileNameDisplay" value="<?php echo !empty($_SESSION['profile']) ? basename($_SESSION['profile']) : 'No file chosen'; ?>" readonly>

                                <input type="file" class="form-control border-secondary" id="profile_pic" name="profile" style="display:none;" accept="image/*" readonly>

                                <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('profile_pic').click();">Browse</button>
                            </div>
                        </div>

                        <script>
                        document.getElementById('profile_pic').addEventListener('change', function() {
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
                        </script>

                        <div class="mb-4">
                            <label class="form-label fw-bold"><i class="bi bi-globe"></i> Social Media Handle:</label>
                            <input type="text" class="form-control border-secondary" id="social" name="social" value="<?php echo $_SESSION['social']; ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="bi bi-envelope-fill me-2"></i> Email</label>
                            <input type="email" class="form-control border-secondary" id="email" name="email" value="<?php echo $_SESSION['email']; ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="bi bi-telephone-fill me-2"></i> Phone Number</label>
                            <input type="tel" class="form-control border-secondary" id="phone" name="phone" value="<?php echo $_SESSION['phone']; ?>" readonly>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold"><i class="bi bi-geo-alt-fill me-2"></i> Address:</label>
                            <textarea class="form-control border-secondary" id="address" name="address" rows="5" cols="15" readonly><?php echo $_SESSION['address']; ?></textarea>
                        </div>

                        <div class="d-flex justify-content-end mb-4">
                            <a href="./registerC.php" class="btn btn-primary me-3 btn-lg"><i class="bi bi-arrow-left-circle-fill me-2"></i> Back</a>
                            <button type="submit" class="btn btn-success fw-bold px-4 py-2 shadow-sm"><i class="bi bi-person-plus-fill"></i> Register</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once 'footer.php'; ?>