<?php 
include_once 'navbar.php';

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    echo '<h1 style="text-align: center; margin-top: 50px;">
            🚫 403: Access Denied
          </h1>';
    exit;
}

require_once 'dbcon.php';

$qry = "SELECT * FROM contactus_data";
$result = $conn->query($qry);

if ($result && $result->num_rows > 0) {
?>
<style>
    .table-transparent th,
    .table-transparent td {
        background-color: transparent !important;
        color: white !important;
    }
</style>

<div class="page-transition">
    <div class="container my-5">
        <div class="row">
            <h1 class="fw-bold mb-4 text-center"><i class="bi bi-question-circle"></i> Queries From Users</h1>
            <div class="col-md-8 mb-4 mx-auto">
                <div class="card shadow-lg bg-transparent border-0 mt-3">
                    <div class="card-body">
                        <table class="table table-hover table-bordered table-transparent">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Problem</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($data = $result->fetch_assoc()) { ?>
                                <tr>
                                    <td><?php echo $data['id']; ?></td>
                                    <td><?php echo $data['name']; ?></td>
                                    <td><?php echo $data['email']; ?></td>
                                    <td><?php echo $data['message']; ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
} else {
    echo "<h1>No queries found</h1>";
}
?>

<?php include_once 'footer.php'; ?>