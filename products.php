<?php 
include_once 'navbar.php';
include_once 'check.php';
require_once 'dbcon.php';

$qry = "SELECT * FROM products WHERE seller_id=".$_SESSION['seller_id'];
$stmt = $conn->prepare($qry);
$stmt->execute();
$result = $stmt->get_result();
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

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

<div class="page-transition">
  <div class="container my-5">
    <div class="row">
      <div class="col-md-10 mx-auto">
        <div class="card shadow-lg border-0 rounded-3">
          <div class="card-header text-white text-center"
               style="background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);">
            <h2 class="mb-0">🛍️ My Store</h2>
          </div>
          <div class="card-body bg-light">
            <div class="table-responsive">
              <table class="table table-bordered table-striped align-middle">
                <thead class="table-secondary text-center">
                  <tr>
                    <th scope="col">Product Name</th>
                    <th colspan="3">Quick Tools</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while($data=$result->fetch_assoc()){ ?>
                  <tr class="text-center">
                    <td class="fw-bold text-dark"><?php echo $data['name'];?></td>
                    <td>
                      <a href="details.php?id=<?php echo $data['id'];?>" class="btn btn-md btn-outline-primary">
                        <i class="bi bi-eye"></i> Details
                      </a>
                    </td>
                    <td>
                      <a href="update_product.php?id=<?php echo $data['id'];?>" class="btn btn-md btn-outline-success">
                        <i class="bi bi-pencil-square"></i> Update
                      </a>
                    </td>
                    <td>
                      <a href="delete.php?id=<?php echo $data['id'];?>" class="btn btn-md btn-outline-danger" onclick="return confirm('Are you sure you want to delete this Product?')"><i class="bi bi-trash"></i> Delete</a>
                    </td>
                  </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
        <div class="col-12 text-center">
            <a href="dashboard.php" class="btn btn-warning btn-lg me-3 mt-5">Back</a>
        </div>
      </div>
  </div>
</div>

<script src="./asset/jQuery/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function(){
  $(".page-transition").addClass("show");

  $("a").on("click", function(e){
    let link = this.href;
    if($(this).hasClass("btn-outline-danger") || $(this).hasClass("btn-danger")) return;
    if (link && !link.startsWith("#") && !link.startsWith("javascript:")) {
      e.preventDefault();
      $(".page-transition").removeClass("show").addClass("exit");
      setTimeout(function(){ window.location = link; },700);
    }
  });
});
</script>

<?php include_once 'footer.php'; ?>