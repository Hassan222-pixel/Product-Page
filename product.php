<?php
session_start();

$images = [
    "https://picsum.photos/300?random=1",
    "https://picsum.photos/300?random=2",
    "https://picsum.photos/300?random=3",
    "https://picsum.photos/300?random=4",
    "https://picsum.photos/300?random=5"
];

// Initialize products array
if(!isset($_SESSION['products'])) $_SESSION['products'] = [];

// Handle Add Product
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["action"])) {
    if ($_POST["action"] === "add") {
        $_SESSION['products'][] = [
            "id" => uniqid(),
            "name" => htmlspecialchars($_POST["productName"]),
            "price" => htmlspecialchars($_POST["price"]),
            "desc" => htmlspecialchars($_POST["desc"]),
            "img" => $images[array_rand($images)]
        ];
        header("Location: product.php"); 
        exit;
    }

    // Handle Edit
    if ($_POST["action"] === "edit" && isset($_POST["id"])) {
        foreach ($_SESSION['products'] as &$p) {
            if ($p['id'] === $_POST['id']) {
                $p['name'] = htmlspecialchars($_POST["productName"]);
                $p['price'] = htmlspecialchars($_POST["price"]);
                $p['desc']  = htmlspecialchars($_POST["desc"]);
            }
        }
        unset($p);
        header("Location: product.php");
        exit;
    }

    // Handle Delete
    if ($_POST["action"] === "delete" && isset($_POST["id"])) {
        $_SESSION['products'] = array_values(array_filter($_SESSION['products'], fn($p) => $p['id'] !== $_POST['id']));
        header("Location: product.php");
        exit;
    }
}

$products = $_SESSION['products'];
?>

<!DOCTYPE html>
<html lang="en">
<?php include("head.php"); ?>
<body class="sb-nav-fixed">
    <?php include("header.php"); ?>

    <div id="layoutSidenav">
        <?php include("sideBar.php"); ?>

        <div id="layoutSidenav_content">
            <main class="container-fluid px-4 mt-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Product List</h2>
                    <!-- Button to open Add Modal -->
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                        Add Product
                    </button>
                </div>

                <div class="row g-4">
                    <?php if ($products): ?>
                        <?php foreach ($products as $product): ?>
                            <div class="col-lg-4 col-md-6 col-12">
                                <div class="card h-100 shadow position-relative">
                                    <div class="position-absolute top-0 end-0 p-2">
                                        <!-- Edit Button -->
                                        <button class="btn btn-sm btn-outline-primary me-1" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editModal"
                                            data-id="<?= $product['id']; ?>"
                                            data-name="<?= htmlspecialchars($product['name']); ?>"
                                            data-price="<?= $product['price']; ?>"
                                            data-desc="<?= htmlspecialchars($product['desc']); ?>">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <!-- Delete Button -->
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= $product['id']; ?>">
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>

                                    <img src="<?= $product['img']; ?>" class="card-img-top" alt="Product Image">
                                    <div class="card-body">
                                        <h5 class="card-title"><?= htmlspecialchars($product['name']); ?></h5>
                                        <p class="card-text"><?= htmlspecialchars($product['desc']); ?></p>
                                        <p class="fw-bold">$<?= $product['price']; ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No product submitted yet.</p>
                    <?php endif; ?>
                </div>
            </main>

            <?php include("footer.php"); ?>
        </div>
    </div>

    <?php include("script.php"); ?>

    <!-- Add Product Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST">
                    <input type="hidden" name="action" value="add">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Product</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" class="form-control mb-3" name="productName" placeholder="Product Name" required>
                        <input type="number" class="form-control mb-3" name="price" placeholder="Price" required>
                        <textarea class="form-control mb-3" name="desc" placeholder="Description"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Add Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal (unchanged) -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" id="edit-id">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Product</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" class="form-control mb-3" name="productName" id="edit-name" required>
                        <input type="number" class="form-control mb-3" name="price" id="edit-price" required>
                        <textarea class="form-control mb-3" name="desc" id="edit-desc"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Update Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    // Edit Modal JS
    const editModal = document.getElementById('editModal')
    editModal.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget
        document.getElementById('edit-id').value = button.getAttribute('data-id')
        document.getElementById('edit-name').value = button.getAttribute('data-name')
        document.getElementById('edit-price').value = button.getAttribute('data-price')
        document.getElementById('edit-desc').value = button.getAttribute('data-desc')
    })
    </script>
</body>
</html>
