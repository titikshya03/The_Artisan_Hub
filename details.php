<?php 
include_once 'navbar.php';
include_once 'check.php';
require_once 'dbcon.php';

if (!isset($_GET['id'])) {
    header('location:products.php');
}
$id = $_GET['id'];

$qry = "SELECT * FROM products WHERE id = ?";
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
    .product-image{
        margin-top: 50px;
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
</style>

<div class="container my-5">
    <div class="row">
        <div class="col-md-6 d-flex justify-content-center align-items-center">
            <?php if ($data["image"] == null): ?>
                <p class="text-muted">No image available</p>
            <?php else: ?>
                <img src="<?php echo $data['image'] ?>" 
                     class="img-fluid rounded shadow-lg border product-image" 
                     style="max-height:400px;">
            <?php endif; ?>
        </div>
        
        <div class="col-md-6 d-flex justify-content-center">
            <div class="card shadow-lg bg-transparent border-0">
                <div class="card-body">
                    <h3 class="text-center mb-3 text-light">Product Details</h3>
                    <table class="table table-hover table-bordered align-middle table-transparent">
                        <tbody>
                            <tr>
                                <th>ID</th>
                                <td><?php echo $id; ?></td>
                            </tr>
                            <tr>
                                <th>Name</th>
                                <td><?php echo $data['name']; ?></td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td><?php echo $data['description']; ?></td>
                            </tr>
                            <tr>
                                <th>Category</th>
                                <td><?php echo $data['category']; ?></td>
                            </tr>
                            <tr>
                                <th>Price</th>
                                <td><h4>₹ <?php echo $data['price']; ?></h4></td>
                            </tr>
                            <tr>
                                <th>Quantity</th>
                                <td><?php echo $data['quantity']; ?></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <?php if ($data['status'] == 'Stock In'): ?>
                                        <span class="badge bg-success">In Stock</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Out of Stock</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Product Added On</th>
                                <td><?php echo date("F j, Y, g:i a", strtotime($data['created_at'])); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer text-center">
                    <a href="products.php" class="btn btn-warning btn-lg">Back</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
} else {
    echo "<h1>404: Invalid Product ID</h1>";
}
?>

<script src="./asset/jQuery/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function(){

    $("body").css("display", "none");
    $("body").fadeIn(1800);

    $("a").on("click", function(e){
        var link = this.href;
        if (link) {
            e.preventDefault();
            $("body").fadeOut(1000, function(){
                window.location = link;
            });
        }
    });

    $(document).ready(function(){
        $(".product-image").hover(
            function() {
                $(this).css({
                    "transform": "scale(1.3)",
                    "transition": "transform 0.3s ease"
                });
            },
            function() {
                $(this).css({
                    "transform": "scale(1)",
                    "transition": "transform 0.3s ease"
                });
            }
        );
    });
});
</script>

<?php include_once 'footer.php'; ?>