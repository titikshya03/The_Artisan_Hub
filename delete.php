<?php
if(!isset($_GET['id'])){
    header('location: login.php');
}

require_once "dbcon.php";

$id = $_GET['id'];
$qry = "DELETE FROM products WHERE id=?";
$stmt = $conn->prepare($qry);
$stmt->bind_param("i", $id);
$stmt->execute();

if($conn->affected_rows > 0){
?>
    <script>
        alert("Product is Deleted");
        window.location = "products.php";
    </script>
<?php
} else {
?>
    <script>
        alert("Product is Not Deleted");
        window.location = "products.php";
    </script>
<?php
}

?>