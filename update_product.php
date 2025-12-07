<?php
include_once 'navbar.php';
include_once 'check.php';
require_once "dbcon.php";

if (!isset($_GET['id'])) {
    header('location:login.php');
    exit;
}
$id = $_GET['id'];
$qry = "SELECT * FROM products WHERE id=?";
$stmt = $conn->prepare($qry);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows <= 0) {
    header("location:products.php");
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
                    <h1 class="text-center mb-5 mt-5">Update Product Details</h1>
                    <div class="card shadow p-4 mx-auto" style="width: 450px;">
                        <form action="" method="post" class="addForm" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fa-solid fa-user"></i> Name:</label>
                                <input type="text" name="name" id="name" class="form-control border-secondary" value="<?php echo $data['name'] ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fa-solid fa-align-left"></i> Description:</label>
                                <textarea name="description" id="description" class="form-control border-secondary" rows="4" required><?php echo $data['description'] ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fa-solid fa-layer-group"></i> Category:</label>
                                <select name="category" id="category" class="form-select border-secondary" required>
                                    <option value="" disabled selected>Select</option>
                                    <option value="Wood" <?php $data['category'] === 'Wood' ? print "selected" : print "" ?>>Wood</option>
                                    <option value="Metal" <?php $data['category'] === 'Metal' ? print "selected" : print "" ?>>Metal</option>
                                    <option value="Bamboo" <?php $data['category'] === 'Bamboo' ? print "selected" : print "" ?>>Bamboo</option>
                                    <option value="Pottery" <?php $data['category'] === 'Pottery' ? print "selected" : print "" ?>>Pottery</option>
                                    <option value="Glass" <?php $data['category'] === 'Glass' ? print "selected" : print "" ?>>Glass</option>
                                    <option value="Ceramic" <?php $data['category'] === 'Ceramic' ? print "selected" : print "" ?>>Ceramic</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fa-solid fa-indian-rupee-sign"></i> Unit Price:</label>
                                <label class="form-label fw-bold"> Price:</label>
                                <input type="number" name="price" id="price" class="form-control border-secondary" step="0.01" value="<?php echo $data['price'] ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="bi bi-box-seam"></i> Quantity:</label>
                                <input type="number" name="quantity" id="quantity" class="form-control border-secondary" value="<?php echo $data['quantity'] ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold"><i class="fa-solid fa-circle-info"></i> Status</label>
                                <select name="status" id="status" class="form-select border-secondary mb-3" required>
                                    <option value="Stock In" <?php $data['status'] === 'Stock In' ? print "selected" : print "" ?>>Stock In</option>
                                    <option value="Stock Out" <?php $data['status'] === 'Stock Out' ? print "selected" : print "" ?>>Stock Out</option>
                                </select>

                                <input type="hidden" name="old_image" value="<?php echo $data['image']; ?>">

                                <div class="mb-4">
                                    <label class="form-label fw-bold"><i class="bi bi-image"></i> Uploaded Product Image:</label>
                                    <?php if(!empty($data['image'])): ?>
                                        <img id="productPreview" src="<?php echo $data['image']; ?>"  
                                            alt="Product" class="img-fluid mb-2" style="max-height:100px;">
                                    <?php else: ?>
                                        <img id="productPreview" src=""  
                                            alt="Product" class="img-fluid mb-2" style="max-height:100px; display:none;">
                                    <?php endif; ?>

                                    <div class="input-group">
                                        <input type="text" class="form-control border-secondary"  
                                            id="fileNameDisplay"  
                                            value="<?php echo !empty($data['image']) ? basename($data['image']) : 'No file chosen'; ?>"  
                                            readonly>

                                        <input type="file" class="form-control border-secondary"  
                                            id="product_pic" name="image"  
                                            style="display:none;" accept="image/*">

                                        <button class="btn btn-outline-secondary" type="button"  
                                                onclick="document.getElementById('product_pic').click();"><i class="bi bi-folder"></i> Browse
                                        </button>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end my-3">
                                    <a href="products.php" class="btn btn-primary btn-lg me-3"><i class="fa-solid fa-arrow-left"></i> Back</a>
                                    <button type="submit" class="btn btn-warning fw-bold"><i class="bi bi-pencil-square me-2"></i> Update Product</button>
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
    document.getElementById('product_pic').addEventListener('change', function() {
        const fileInput = this;
        const fileName = fileInput.files.length ? fileInput.files[0].name : "No file chosen";
        document.getElementById('fileNameDisplay').value = fileName;
        if (fileInput.files && fileInput.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('productPreview');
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
    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $status = $_POST['status'];

    $imagePath = $_POST['old_image'];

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

    $qry = "UPDATE products SET name=?, description=?, category=?, price=?, quantity=?, status=?, image=? WHERE id=?";
    $stmt = $conn->prepare($qry);
    $stmt->bind_param("sssdissi", $name, $description, $category, $price, $quantity, $status, $imagePath, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Product Updated Successfully!'); window.location.href='products.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error: " . $conn->error . "');</script>";
    }

    $conn->close();
}

include_once 'footer.php';
?>