<?php 
include_once 'navbar.php';
include_once 'check.php';
require_once 'dbcon.php';

$id = $_SESSION['seller_id'];

$qry = "SELECT * FROM seller_data WHERE id = ?";
$stmt = $conn->prepare($qry);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();
?>

<style>
    .table-transparent th,
    .table-transparent td {
        background-color: transparent !important;
        color: white !important;
    }
    .profile-image {
        margin-top: 20px;
    }
    .profile-square {
        width: 220px;
        height: 220px;
        object-fit: cover;
        border-radius: 10px;
        border: 3px solid #e3cb45ff;
    }
    .quick-access-heading {
        color: white;
        text-shadow: 1px 1px 3px #0A1F44;
        letter-spacing: 1px;
        margin-bottom: 15px;
    }
    .page-transition {
    opacity: 0;
    transform: translateY(50px) scale(0.95);
    transition: all 0.6s ease;
    }
    .page-transition.show {
    opacity: 1;
    transform: translateY(0) scale(1);
    }
    .page-transition.exit {
    opacity: 0;
    transform: translateY(-50px) scale(0.95);
    }
    .btn-orange {
        background-color: #e89f31ff;
        color: #131111ff;
        border-radius: 6px;
    }
    .btn-orange:hover {
        background-color: gold;
        color: #131111ff;
    }
</style>

<div class="page-transition">
    <div class="container my-5">
        <div class="row">
            <div class="col-md-4 text-center profile-image">
                <h1 class="fw-bold mb-4">My Profile</h1>
                <?php 
                    if (!empty($data['profile'])) {
                        echo '<img id="profilePreview" src="'.$data['profile'].'" alt="Profile Image" class="img-fluid mb-2 profile-square">';
                    } else {
                        if ($data['gender'] === 'Male') {
                            echo '<img id="profilePreview" src="./uploads/default_profiles/default_male.jpg" alt="Default Male" class="img-fluid mb-2 profile-square">';
                        } else {
                            echo '<img id="profilePreview" src="./uploads/default_profiles/default_female.jpg" alt="Default Female" class="img-fluid mb-2 profile-square">';
                        }
                    }
                ?>
            </div>

            <div class="col-md-8 mb-4">
                <div class="card shadow-lg bg-transparent border-0 mt-3">
                    <div class="card-body">
                        <table class="table table-hover table-bordered align-middle table-transparent">
                            <tbody>
                                <tr><th>ID</th><td><?php echo $id; ?></td></tr>
                                <tr><th>Name</th><td><?php echo $data['name']; ?></td></tr>
                                <tr><th>Gender</th><td><?php echo $data['gender']; ?></td></tr>
                                <tr><th>DOB</th><td><?php echo $data['dob']; ?></td></tr>
                                <tr><th>Social Media</th><td><?php echo $data['social']; ?></td></tr>
                                <tr><th>Email</th><td><?php echo $data['email']; ?></td></tr>
                                <tr><th>Mobile Number</th><td><?php echo $data['phone']; ?></td></tr>
                                <tr><th>Address</th><td><?php echo $data['address']; ?></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-12 text-center">
                <h2 class="fw-bold quick-access-heading"><i class="fa-solid fa-gauge-high"></i> Quick Access</h2>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <button id="btnAdd" class="btn btn-orange btn-lg"><i class="bi bi-plus-circle-fill me-2"></i> Add Product</button>
                    <button id="btnDisplay" class="btn btn-orange btn-lg"><i class="bi bi-shop me-2"></i> My Store</button>
                    <button id="btnChangePwd" class="btn btn-orange btn-lg"><i class="bi bi-key-fill me-2"></i> Change Password</button>
                    <button id="btnUpdateProfile" class="btn btn-orange btn-lg"><i class="bi bi-person-lines-fill me-2"></i> Update Profile</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
} else {
    echo "<h1>404: Invalid User</h1>";
}
?>

<script src="./asset/jQuery/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function(){

    $(".page-transition").addClass("show");
    
    $("#btnAdd").click(function(){
        window.location.href = "add.php";
    });

    $("#btnDisplay").click(function(){
        window.location.href = "products.php";
    });

    $("#btnChangePwd").click(function(){
        window.location.href = "change_password.php";
    });
    
    $("#btnUpdateProfile").click(function(){
        window.location.href = "update_profile.php";
    });

});
</script>

<?php include_once 'footer.php'; ?>