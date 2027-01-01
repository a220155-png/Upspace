<?php
ob_start();
?>

<div class="card shadow-sm border-0">
    <div class="card-body text-center p-5">

        <i class="bi bi-shield-lock-fill text-danger"
           style="font-size: 4rem;"></i>

        <h2 class="mt-3">Access Denied</h2>

        <p class="text-muted">
            <?= htmlspecialchars($error) ?>
        </p>

        <a href="<?= BASE_URL ?>" class="btn btn-primary">
            <i class="bi bi-house-fill me-2"></i>
            Back to Home
        </a>

    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>