<?php
include_once 'navbar.php';
include_once 'check.php';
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
                    <h1 class="text-center mb-5 mt-5">Add Product</h1>
                    <div class="card shadow p-4 mx-auto" style="width: 450px;">
                        <form action="add.php" method="post" class="addForm" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fa-solid fa-user"></i> Name:</label>
                                <input type="text" name="name" id="name" class="form-control border-secondary" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fa-solid fa-align-left"></i> Description:</label>
                                <textarea name="description" id="description" class="form-control border-secondary" rows="4" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fa-solid fa-layer-group"></i> Category:</label>
                                <select name="category" id="category" class="form-select border-secondary" required>
                                    <option value="" disabled selected>Select</option>
                                    <option value="Wood">Wood</option>
                                    <option value="Metal">Metal</option>
                                    <option value="Bamboo">Bamboo</option>
                                    <option value="Pottery">Pottery</option>
                                    <option value="Glass">Glass</option>
                                    <option value="Ceramic">Ceramic</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fa-solid fa-indian-rupee-sign"></i> Unit Price:</label>
                                <input type="number" name="price" id="price" class="form-control border-secondary" step="0.01" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="bi bi-box-seam"></i> Quantity:</label>
                                <input type="number" name="quantity" id="quantity" class="form-control border-secondary" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fa-solid fa-circle-info"></i> Status</label>
                                <select name="status" id="status" class="form-select border-secondary mb-3" required>
                                    <option value="Stock In">Stock In</option>
                                    <option value="Stock Out">Stock Out</option>
                                </select>

                                <div class="mb-3">
                                    <label class="form-label fw-bold"><i class="fa-solid fa-upload"></i> Upload Image:</label>
                                    <input type="file" class="form-control border-secondary" id="image" name="image">
                                </div>

                                <div class="d-flex justify-content-end my-3">
                                    <a href="dashboard.php" class="btn btn-primary btn-lg me-3"><i class="fa-solid fa-arrow-left"></i> Back</a>
                                    <button type="submit" class="btn btn-success fw-bold px-4 py-2 shadow-sm"><i class="bi bi-plus-circle-fill"></i> ADD</button>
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
    require_once "dbcon.php";

    $name = $_POST['name'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $status = $_POST['status'];
    $seller_id=$_SESSION['seller_id'];

    $imagePath = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $targetDir = "./uploads/product_image/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $imagePath = $targetFile;
        }
    }
    if ($imagePath === null) {
    $imagePath = "./uploads/product_image/default.png";
    }


    $qry = "INSERT INTO products(seller_id, name, description, category, price, quantity, status, image) VALUES(?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($qry);
    $stmt->bind_param("isssdiss",$seller_id, $name, $description, $category, $price, $quantity, $status, $imagePath);

    $res = $stmt->execute();
    if ($res) {
        echo "<script>alert('Product Added Successfully!'); window.location.href='products.php';</script>";
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }

    $conn->close();
}

include_once 'footer.php';
?>