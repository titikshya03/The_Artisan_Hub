<?php 
include_once 'navbar.php';
include_once "check.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    require_once "dbcon.php";

    $search_key = $_POST['search_key'];
    $search_key = "%" . $search_key . "%";
    $qry = "SELECT * FROM products WHERE name LIKE ? OR description LIKE ? OR category LIKE ?";
    $stmt = $conn->prepare($qry);
    $stmt->bind_param("sss", $search_key, $search_key, $search_key);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 0) {
        echo "<h1>No Such Product Available</h1>";
    } else {
?>
        <div class="container my-3">
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <h1 class="text-center mb-2">Available Products</h1>
                    <table class="table table-striped">
                        <tr>
                            <th>Name</th>
                            <th>Unit Price</th>
                            <th>Quantity</th>
                            <th>Action</th>
                        </tr>
                        <?php
                        while ($data = $result->fetch_assoc()) {
                        ?>
                            <tr>
                                <td><?php echo $data['name'] ?></td>
                                <td><?php echo $data['price'] ?></td>
                                <td><?php echo $data['quantity'] ?></td>
                                <td>
                                    <a class="btn btn-md btn-outline-warning fw-bold" href="details.php?id=<?php echo $data['id'] ?>"><i class="bi bi-three-dots"></i> View More</a>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>

                        <tr>
                            <td colspan="4" class="text-center">
                                <a class="btn btn-md btn-outline-primary fw-bold" href="dashboard.php"><i class="bi bi-arrow-left-circle-fill me-2"></i> Back</a>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

<?php
    }
}
include_once "footer.php";
?>