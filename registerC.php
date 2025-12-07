<?php
include_once 'navbar.php';
if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $_SESSION['phone'] = $phone;
    $_SESSION['email'] = $email;
    $_SESSION['address'] = $address;

    header("location: verify_login.php");
    exit;
}
?>

<div class="content">
  <div class="container d-flex flex-column">
    <div class="row">
      <div class="col-md-6 mx-auto">
        <h1 class="text-center mb-5 mt-5">Contact Details</h1>
        <div class="card shadow p-4 mx-auto" style="width: 450px;">
          <form action="registerC.php" method="post" id="registerCForm" onsubmit="return validate(event)">
            
            <div class="mb-3">
              <label class="form-label fw-bold"><i class="bi bi-envelope-fill me-2"></i> Email</label>
              <input type="email" class="form-control border-secondary" id="email" name="email" required>
              <label class="error" id="emailError" style="color: red;"></label>
            </div>

            <div class="mb-3">
              <label class="form-label fw-bold"><i class="bi bi-telephone-fill me-2"></i> Phone Number</label>
              <input type="tel" class="form-control border-secondary" id="phone" name="phone" required>
              <label class="error" id="phoneError" style="color: red;"></label>
            </div>

            <div class="mb-4">
              <label class="form-label fw-bold"><i class="bi bi-geo-alt-fill me-2"></i> Address:</label>
              <textarea class="form-control border-secondary" id="address" name="address" rows="5" cols="15" required></textarea>
            </div>

            <div class="d-flex justify-content-end mb-4">
              <a href="./registerP.php" class="btn btn-primary me-3 btn-lg"><i class="bi bi-arrow-left-circle-fill me-2"></i> Back</a>
               <button type="submit" class="btn btn-lg btn-success"> Next <i class="bi bi-arrow-right-circle-fill ms-2"></i></button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="./registerC_validator.js"></script>


<?php include_once 'footer.php'; ?>