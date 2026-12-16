<?php ob_start(); ?>
<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Product Details</h2>
        <a href="<?= BASE_URL ?>productcontroller/index">Back to Products</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="row g-4">
            <div class="col-lg-6">
                <?php if (!empty($product['fld_product_image'])): ?>
                    <img class="img-fluid rounded border" src="<?= BASE_URL ?>images/<?= htmlspecialchars($product['fld_product_image']) ?>" alt="<?= htmlspecialchars($product['fld_product_name']) ?>">
                <?php else: ?>
                    <p class="text-muted">No image available for this product.</p>
                <?php endif; ?>
            </div>
            <div class="col-lg-6">
                <h3 class="h4 mb-3"><?= htmlspecialchars($product['fld_product_name']) ?></h3>
                <dl class="row">
                    <dt class="col-5">Product ID</dt>
                    <dd class="col-7"><?= htmlspecialchars($product['fld_product_num']) ?></dd>
                    <dt class="col-5">Price</dt>
                    <dd class="col-7">$<?= number_format((float)$product['fld_product_price'], 2) ?></dd>
                    <dt class="col-5">Brand</dt>
                    <dd class="col-7"><?= htmlspecialchars($product['fld_product_brand']) ?></dd>
                    <dt class="col-5">Type</dt>
                    <dd class="col-7"><?= htmlspecialchars($product['fld_product_condition']) ?></dd>
                    <dt class="col-5">Design Style</dt>
                    <dd class="col-7"><?= htmlspecialchars($product['fld_product_year']) ?></dd>
                    <dt class="col-5">Quantity</dt>
                    <dd class="col-7"><?= (int)$product['fld_product_quantity'] ?></dd>
                </dl>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
