<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<?php include("../head.php"); ?>
<body class="sb-nav-fixed">
    <?php include("../header.php"); ?>

    <div id="layoutSidenav">
        <?php include("../sideBar.php"); ?>


        <div id="layoutSidenav_content">
            <main class="container-fluid px-4 mt-4">
                <h2 class="mb-4">Add New Product</h2>
                <form method="POST" action="../product.php">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" class="form-control" name="productName" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" class="form-control" name="price" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="desc" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Save Product</button>
                    <a href="../product.php" class="btn btn-secondary">Back</a>
                </form>
            </main>

            <?php include("../footer.php"); ?>
        </div>
    </div>

    <?php include("../script.php"); ?>
</body>
</html>
