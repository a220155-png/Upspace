<?php
$grandTotal = 0;
foreach ($orderDetails ?? [] as $d) {
    $grandTotal += (float)$d['fld_product_price'] * (int)$d['fld_order_detail_quantity'];
}
ob_start();
?>
 
<!-- First card with the blue accent bar for normal view -->
<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col">
                <h2 class="mb-1">Invoice</h2>
                <p class="text-muted mb-0">Order #<?= htmlspecialchars($order['fld_order_num']) ?></p>
            </div>
            <div class="col-auto">
                <button type="button" class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer me-1"></i>Print</button>
            </div>
        </div>
    </div>
</div>
 
<div class="card shadow-sm">
    <div class="card-body p-4">
        <div class="row mb-4">
            <div class="col-md-6">
                <h4>My Company</h4>
                <p class="text-muted mb-0">Sales Invoice</p>
            </div>
            <div class="col-md-6 text-md-end">
                <strong>Invoice No.: </strong><?= htmlspecialchars($order['fld_order_num']) ?><br>
                <strong>Date: </strong><?= htmlspecialchars($order['fld_order_date']) ?>
            </div>
        </div>
        <hr>
        <div class="row mb-4">
            <div class="col-md-6">
                <strong>Customer</strong><br>
                <?= htmlspecialchars($order['fld_customer_name']) ?><br>
                <?= htmlspecialchars($order['fld_customer_phone']) ?>
            </div>
            <div class="col-md-6 text-md-end">
                <strong>Staff</strong><br>
                <?= htmlspecialchars($order['fld_staff_name']) ?><br>
                <?= htmlspecialchars($order['fld_staff_email']) ?>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($orderDetails)): ?>
                        <?php foreach ($orderDetails as $index => $detail): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($detail['fld_product_name']) ?></td>
                                <td>$<?= number_format($detail['fld_product_price'], 2) ?></td>
                                <td><?= htmlspecialchars($detail['fld_order_detail_quantity']) ?></td>
                                <td class="text-end">$<?= number_format($detail['fld_product_price'] * $detail['fld_order_detail_quantity'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center">No products added to this order</td></tr>
                    <?php endif; ?>
                </tbody>
                <tfoot><tr><th colspan="4" class="text-end">Grand Total</th><th class="text-end">$<?= number_format($grandTotal, 2) ?></th></tr></tfoot>
            </table>
        </div>
        <a href="<?= BASE_URL ?>ordercontroller" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i>Back to Details</a>
    </div>
</div>
 
<style>
@media print {
    /* 1. Hide sidebar, burger header, print button, and back button */
    #mySidebar, 
    #myBurger, 
    button.btn-primary, 
    a.btn-secondary {
        display: none !important;
    }

    /* 2. Remove shadows, standard borders, and blue left border stripe */
    .card {
        border: none !important;
        border-left: none !important;
    }

    /* 3. Force browsers to keep the table header black and text white when printing */
    thead.table-dark, .table-dark {
        background-color: #212529 !important;
        color: #ffffff !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
}
</style>
 
<?php
$content = ob_get_clean();
require_once 'layout.php';
?>