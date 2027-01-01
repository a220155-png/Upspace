<!-- sidebar.php -->
<div id="mySidebar" class="col-auto bg-dark text-white offcanvas-lg offcanvas-start">
    <div class="p-4">
        <a href="#" class="navbar-brand text-decoration-none text-white">
            <div class="row">
                <h5 class="mb-1">UpSpace</h5>
            </div>
        </a>

        <hr>

        <ul class="mynav nav nav-pills flex-column">
            <li class="nav-item mb-3 mt-2">
                <a href="<?= BASE_URL ?>" class="text-decoration-none text-white">
                    <i class="bi bi-house-fill me-2"></i>
                    Home
                </a>
            </li>
            <li class="nav-item mb-3">
                <a href="invoice.php" class="text-decoration-none text-white">
                    <i class="bi bi-bar-chart-line-fill me-2"></i>
                    Dashboard
                </a>
            </li>
            <li class="nav-item mb-3">
                <a href="<?= BASE_URL ?>productcontroller" class="text-decoration-none text-white">
                    <i class="bi bi-bag-fill me-2"></i>
                    Products
                </a>
            </li>
            <li class="nav-item mb-3">
                <a href="<?= BASE_URL ?>customercontroller" class="text-decoration-none text-white">
                    <i class="bi bi-person-fill me-2"></i>
                    Customers
                </a>
            </li>
            <li class="nav-item mb-3">
                <a href="<?= BASE_URL ?>staffcontroller" class="text-decoration-none text-white">
                    <i class="bi bi-person-badge-fill me-2"></i>
                    Staffs
                </a>
            </li>
            <li class="nav-item mb-3">
                <a href="<?= BASE_URL ?>ordercontroller" class="text-decoration-none text-white">
                    <i class="bi bi-card-text me-2"></i>
                    Orders
                </a>
            </li>
            <!-- Add more menus -->
        </ul>

        <hr>

        <div class="dropdown">
            <a href="#" class="text-decoration-none text-white dropdown-toggle d-inline-block align-middle"
                data-bs-toggle="dropdown">

                <div class="rounded-circle bg-secondary text-center d-inline-block align-middle"
                    style="width: 50px; height: 50px; line-height: 50px;">
                    <i class="bi bi-person-fill text-white fs-4"></i>
                </div>

                <div class="mb-3">
                    <h6 class="mb-1">
                        <?= htmlspecialchars($_SESSION['staff_name']) ?>
                    </h6>

                    <small>
                        <?= htmlspecialchars($_SESSION['staff_email']) ?>
                    </small>
                </div>

            </a>
            <form action="<?= BASE_URL ?>authcontroller/logout" method="POST">

                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <button type="submit" class="btn btn-danger w-100">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Logout
                </button>
            </form>
        </div>

    </div>
</div>