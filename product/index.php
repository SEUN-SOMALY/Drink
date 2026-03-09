<?php include "../config/db.php"; ?>
<?php include "../partials/header.php"; ?>
<?php include "../partials/navbar.php"; ?>

<div class="container">
    <h3 class="text-center">CRUD List</h3>

    <table class="table table-striped table-bordered shadow-sm bg-white rounded">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price ($)</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM crud");
            while($row = mysqli_fetch_assoc($result)){
            ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= number_format($row['price'],2) ?></td>
                <td><?= $row['description'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" 
                       onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include "../partials/footer.php"; ?>