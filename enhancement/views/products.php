<?php
$isAdmin = ($_SESSION['staff_role'] ?? '') === 'Admin';
ob_start();
?>

<?php if ($isAdmin): ?>

    <div class="card shadow border-0 border-start border-5 border-primary mb-4">
        <div class="card-body">
            <h2 class="mb-1">Products</h2>
            <p class="text-muted mb-0">Manage and track all your products</p>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <div class="row g-0 align-items-center mb-3">
                <div class="col">
                    <h5 class="mb-0">
                        <i class="bi bi-pencil-square text-primary me-2"></i>
    <?php echo isset($aproduct) ? 'Edit Product' : 'Product Form'; ?>
                    </h5>
                    <small class="text-muted">Fill in the details of a product</small>
                </div>
                <div class="col-auto">
                    <span class="badge bg-primary">* Required fields</span>
                </div>
            </div>

            <hr>

            <form action="<?= BASE_URL ?>productcontroller/<?= isset($aproduct) ? 'update' : 'save' ?>" method="post"
                enctype="multipart/form-data" class="needs-validation" novalidate>
    <?php if (isset($aproduct)): ?>
        <input type="hidden" name="original_product_num"
            value="<?php echo htmlspecialchars($aproduct['fld_product_num']); ?>">
    <?php endif; ?>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="pid" class="form-label">Product ID <span class="text-danger"
                            aria-hidden="true">*</span></label>
                        <input name="product_num" id="pid" type="text" class="form-control" placeholder="Enter Product ID"
                            value="<?php echo isset($aproduct) ? htmlspecialchars($aproduct['fld_product_num']) : ''; ?>"
                            required>
                        <div class="invalid-feedback">
                            Please enter the Product ID.
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="name" class="form-label">Product Name <span class="text-danger"
                            aria-hidden="true">*</span></label>
                        <input name="product_name" id="name" type="text" class="form-control"
                            placeholder="Enter Product Name"
                            value="<?php echo isset($aproduct) ? htmlspecialchars($aproduct['fld_product_name']) : ''; ?>"
                            required>
                        <div class="invalid-feedback">
                            Please enter the product name.
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="price" class="form-label">Product Price <span class="text-danger"
                            aria-hidden="true">*</span></label>
                        <input name="product_price" id="price" type="number" class="form-control" placeholder="Enter Price"
                            value="<?php echo isset($aproduct) ? htmlspecialchars($aproduct['fld_product_price']) : ''; ?>"
                            required min="0" step="0.01">
                        <div class="invalid-feedback">
                            Please enter a valid price(0 or more).
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="brand" class="form-label">Brand <span class="text-danger"
                            aria-hidden="true">*</span></label>
    <?php
    $brands = ['Elevo', 'LiftLogic', 'VoltRise', 'AeroDesk'];
    $selectedBrand = $aproduct['fld_product_brand'] ?? '';
    ?>
                        <select name="product_brand" id="brand" class="form-select" required>
                            <option value="">Select Brand</option>
    <?php foreach ($brands as $brand): ?>
        <option value="<?= htmlspecialchars($brand) ?>"
        <?= $selectedBrand === $brand ? 'selected' : '' ?>>
        <?= htmlspecialchars($brand) ?>
        </option>
    <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">
                            Please select a Brand.
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label for="product_condition" class="form-label">Condition <span class="text-danger"
                            aria-hidden="true">*</span></label>
    <?php
    $conditions = ['New', 'Used'];
    $currentCondition = $aproduct['fld_product_condition'] ?? '';
    ?>
                        <select name="product_condition" id="product_condition" class="form-select" required>
                            <option value="">Select Condition</option>
    <?php foreach ($conditions as $c): ?>
        <option value="<?= $c ?>" <?= ($c == $currentCondition) ? 'selected' : '' ?>><?= $c ?></option>
    <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">
                            Please select a condition.
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label for="year" class="form-label">Manufacturing Year <span class="text-danger"
                            aria-hidden="true">*</span></label>
    <?php
    $currentYear = $aproduct['fld_product_year'] ?? '';
    ?>
                        <select name="product_year" id="year" class="form-select" required>
                            <option value="">Select Year</option>
    <?php foreach (range(2020, 2026) as $y): ?>
        <option value="<?= $y ?>" <?= ($y == $currentYear) ? 'selected' : '' ?>><?= $y ?></option>
    <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">
                            Please select a year between 2020 and 2026.
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label for="quantity" class="form-label">Quantity <span class="text-danger"
                            aria-hidden="true">*</span></label>
                        <input name="product_quantity" id="quantity" type="number" class="form-control"
                            placeholder="Enter Quantity"
                            value="<?php echo isset($aproduct) ? htmlspecialchars($aproduct['fld_product_quantity']) : ''; ?>"
                            required min="0">
                        <div class="invalid-feedback">
                            Please enter a quantity (0 or more).
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="product_image" class="form-label">
                            Product Image
                        </label>

                        <input name="product_image" id="product_image" type="file" class="form-control"
                            accept=".jpg,.jpeg,.png,.webp">

                        <?php if (!empty($aproduct['fld_product_image'])): ?>
                            <small class="text-muted">
                                Current image:
                                <?= htmlspecialchars($aproduct['fld_product_image']) ?>
                            </small>
                        <?php endif; ?>
                    </div>
                </div>

                <hr class="mt-4 mb-3">

                <div>
                    <button type="submit" name="<?= isset($aproduct) ? 'update' : 'create' ?>" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i><?= isset($aproduct) ? 'Update' : 'Create' ?>
                    </button>
                    <button type="reset" class="btn btn-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
                    </button>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Product List
                </h5>
                <small class="text-muted">View and manage all products in the inventory</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-success">Total: <?= count($products) ?> items</span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table id="productTable" class="table table-striped table-hover" style="width:100%">
                <thead class="table-dark">
                    <tr>
                        <th style="width:12%" class="text-start">Product ID</th>
                        <th style="width:52%" class="text-start">Name</th>
                        <th style="width:12%" class="text-start">Price</th>
                        <th style="width:12%" class="text-start">Brand</th>
                        <th style="width:14%" class="text-start">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($product['fld_product_num']); ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">

                                        <?php if (!empty($product['fld_product_image'])): ?>

                                            <img src="<?= BASE_URL ?>images/<?= rawurlencode(trim($product['fld_product_image'])) ?>"
                                                alt="Product image" class="rounded border"
                                                style="width:60px; height:60px; object-fit:contain;">

                                        <?php endif; ?>

                                            <span><?= htmlspecialchars($product['fld_product_name']) ?></span>

                                    </div>
                                </td>
                                <td class="text-start">$<?php echo number_format((float) $product['fld_product_price'], 2); ?></td>
                                <td class="text-start"><?php echo htmlspecialchars($product['fld_product_brand']); ?></td>
                                <td class="text-start text--nowrap">
                                    <?php if ($isAdmin): ?>
                                        <a href="<?= BASE_URL; ?>productcontroller/edit/<?php echo htmlspecialchars($product['fld_product_num']); ?>" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    <?php endif; ?>
                                        <a href="#" class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#imageModal" data-image="<?= htmlspecialchars(trim($product['fld_product_image'] ?? '')) ?>" data-product="<?= htmlspecialchars($product['fld_product_num']) ?> - <?= htmlspecialchars($product['fld_product_name']) ?>">
                                            <i class="bi bi-image"></i>
                                        </a>
                                    <?php if ($isAdmin): ?>
                                        <a href="<?= BASE_URL ?>productcontroller/delete/<?= $product['fld_product_num'] ?>"
                                            class="btn btn-sm btn-danger text-white"
                                            onclick="return confirm('Are you sure to delete?');">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="imageModalLabel">Product Image</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img id="modalImage" src="" alt="Product image" class="img-fluid rounded"
                            style="max-height: 70vh;">
                        <p id="modalNoImage" class="text-muted d-none mt-3">No image available for this product.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const imageModal = document.getElementById('imageModal');
                if (!imageModal) return;

                imageModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget; // the button that opened the modal
                    const imageFile = button.getAttribute('data-image');
                    const productLabel = button.getAttribute('data-product');

                    const modalImage = document.getElementById('modalImage');
                    const modalNoImage = document.getElementById('modalNoImage');
                    const modalTitle = document.getElementById('imageModalLabel');

                    modalTitle.textContent = productLabel || 'Product Image';

                    if (imageFile && imageFile.trim() !== '') {
                        modalImage.src = '<?= BASE_URL ?>images/' + imageFile;
                        modalImage.classList.remove('d-none');
                        modalNoImage.classList.add('d-none');
                    } else {
                        modalImage.src = '';
                        modalImage.classList.add('d-none');
                        modalNoImage.classList.remove('d-none');
                    }
                });
            });
        </script>

        <?php if (!empty($flash)): ?>
            <div class="toast-container position-fixed bottom-0 end-0 p-3">
                <div id="productToast"
                    class="toast align-items-center text-bg-<?= htmlspecialchars($flash['context']) ?> border-0"
                    role="alert" aria-live="assertive" aria-atomic="true">
                    <div class="d-flex">
                        <div class="toast-body">
                            <i class="bi bi-check-circle-fill me-2"></i>
            <?= htmlspecialchars($flash['message']) ?>
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                            aria-label="Close"></button>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const toastEl = document.getElementById('productToast');
                if (toastEl) {
                    const toast = new bootstrap.Toast(toastEl, {
                        autohide: true,
                        delay: 4000
                    });
                    toast.show();
                }
            });
        </script>
    </div>
</div>



<?php
$content = ob_get_clean();       // take the captured HTML and store it in $content
require_once 'layout.php';      // the layout prints $content inside the full page
?>