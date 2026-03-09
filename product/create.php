<?php include "../config/db.php"; ?>
<?php
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    mysqli_query($conn, "INSERT INTO crud(name, price, description)
                         VALUES('$name','$price','$description')");
    header("Location: index.php");
}
?>
<?php include "../partials/header.php"; ?>
<?php include "../partials/navbar.php"; ?>

<div class="container">
    <h3 class="text-center">Add New Drink</h3>
    <div class="card shadow-sm bg-white rounded p-4">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Price ($)</label>
                <input type="number" step="0.01" name="price" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>
            <button type="submit" name="submit" class="btn btn-primary w-100">Save</button>
        </form>
    </div>
</div>

<?php include "../partials/footer.php"; ?>