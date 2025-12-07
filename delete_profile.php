<?php
if(!isset($_GET['id'])){
    header('location: index.php');
}

require_once "dbcon.php";

$id = $_GET['id'];
$qry = "DELETE FROM seller_data WHERE id=?";
$stmt = $conn->prepare($qry);
$stmt->bind_param("i", $id);
$stmt->execute();

if($conn->affected_rows > 0){
?>
    <script>
        alert("Profile is Deleted");
        window.location = "index.php";
    </script>
<?php
} else {
?>
    <script>
        alert("Profile is Not Deleted");
        window.location = "index.php";
    </script>
<?php
}

?>