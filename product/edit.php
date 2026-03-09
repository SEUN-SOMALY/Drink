<?php include "../config/db.php"; ?>

<?php
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM crud WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    mysqli_query($conn, "UPDATE crud 
                         SET name='$name', price='$price', description='$description'
                         WHERE id=$id");
    header("Location: index.php");
}
?>

<?php include "../partials/header.php"; ?>
<?php include "../partials/navbar.php"; ?>

<div class="container mt-4">
    <h3>Edit Data</h3>

    <form method="POST">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" value="<?= $row['name'] ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Price</label>
            <input type="number" step="0.01" name="price" value="<?= $row['price'] ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"><?= $row['description'] ?></textarea>
        </div>

        <button type="submit" name="update" class="btn btn-primary">Update</button>
    </form>
</div>

<?php include "../partials/footer.php"; ?>