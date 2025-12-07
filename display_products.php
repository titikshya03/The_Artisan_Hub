<?php
include_once 'navbar.php';
require_once 'dbcon.php';

$qry = "SELECT * FROM products";
$result = $conn->query($qry);
?>

<style>
    body {
        background: linear-gradient(to bottom, #03174d, #1f315b, #2b5999);
        color: #fff;
    }

    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-8px) scale(1.03);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }

    .search-bar {
        max-width: 400px;
        margin: 20px auto;
    }
    .card-img-top {
        width: 100%;
        height: 175px;
        object-fit: cover;
        border-top-left-radius: 0.5rem;
        border-top-right-radius: 0.5rem;
    }
</style>

<div class="container my-5">
    <h1 class="text-center mb-4 text-warning">Our Products</h1>

    <div class="search-bar">
        <form action="search_customer.php" method="post" class="d-flex mx-auto w-50" role="search">
            <div class="input-group">
                <input name="search_key" class="form-control border-0 shadow-sm rounded-start-pill px-3" type="search" placeholder="🔍 Search products..." aria-label="Search">
                <button class="btn btn-warning rounded-end-pill px-4 fw-bold" type="submit">Search</button>
            </div>
        </form>
    </div>

    <div class="row" id="productGrid">
        <?php 
        if ($result && $result->num_rows > 0) {
            while ($product = $result->fetch_assoc()) { ?>
                <div class="col-sm-6 col-md-2 mb-4 product-card">
                    <div class="card text-dark">
                        <img src="<?php echo $product['image']; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>">
                        <div class="card-body">
                            <h4 class="card-title fw-bold"><?php echo $product['name']; ?></h4>
                            <p><b>Category: </b><?php echo $product['category']; ?></p>
                            <h5 class="fw-bold text-success">₹<?php echo $product['price']; ?></h5>
                            <button class="btn btn-primary addCartBtn mt-2">Add to Cart</button>
                            <a href="product_details_customer.php?id=<?php echo $product['id']; ?>" class="btn btn-secondary mt-2">View Details</a>
                        </div>
                    </div>
                </div>
            <?php 
            }
        } else { ?>
            <p class="text-center">No products found.</p>
        <?php } ?>
    </div>
</div>

<script>
    $(document).ready(function () {
        $(".addCartBtn").click(function(){
        $(this).text("Added").removeClass("btn-primary").addClass("btn-success");
        setTimeout(() => {
            $(this).text("Add to Cart").removeClass("btn-success").addClass("btn-primary");
        }, 2000);
        });
    });
</script>

<?php include_once 'footer.php'; ?>