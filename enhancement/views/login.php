<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Staff Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer>
    </script>
</head>

<body class="bg-body-tertiary">

    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-5 col-lg-4">

                <div class="card shadow border-0">
                    <div class="card-body p-4">

                        <h3 class="text-center mb-2">Staff Login</h3>

                        <p class="text-muted text-center mb-4">
                            Sign in to access the system
                        </p>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($error) ?>
                            </div>
                        <?php endif; ?>

                        <form action="<?= BASE_URL ?>authcontroller/login" method="POST">

                            <div class="mb-3">
                                <label for="staff_num" class="form-label">
                                    Staff ID
                                </label>

                                <input type="text" name="staff_num" id="staff_num" class="form-control"
                                    placeholder="Enter Staff ID" autocomplete="username" required>
                            </div>

                            <div class="mb-3">
                                <label for="staff_password" class="form-label">
                                    Password
                                </label>

                                <input type="password" name="staff_password" id="staff_password" class="form-control"
                                    placeholder="Enter Password" autocomplete="current-password" required>
                            </div>

                            <!-- Cloudflare Turnstile will be added here -->
                            <div class="mb-3">
                                <div class="cf-turnstile" data-sitekey="0x4AAAAAAHJrs5Vzp2qc04gz" data-size="flexible"
                                    data-theme="light">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Login
                            </button>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>