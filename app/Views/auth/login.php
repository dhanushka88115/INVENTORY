<?php require dirname(dirname(__FILE__)) . '/inc/header.php'; ?>

<div class="container d-flex justify-content-center align-items-center vh-100 pb-5">
    <div class="col-md-5">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-primary text-white text-center py-4 rounded-top-4">
                <i class="bi bi-box-seam fs-1"></i>
                <h4 class="mb-0 mt-2 fw-bold">IMS Login</h4>
            </div>
            <div class="card-body p-4">
                <form action="<?= URLROOT ?>/auth/login" method="POST">
                    <div class="mb-3">
                        <label class="form-label text-muted fw-bold">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                            <input type="text" name="username" class="form-control <?= (!empty($data['username_err'])) ? 'is-invalid' : ''; ?>" value="<?= $data['username'] ?>">
                            <span class="invalid-feedback"><?= $data['username_err'] ?></span>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted fw-bold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control <?= (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>" value="<?= $data['password'] ?>">
                            <span class="invalid-feedback"><?= $data['password_err'] ?></span>
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary py-2 fw-bold" type="submit">Login to System</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="text-center mt-3 text-muted">
            <small>Default Login: admin / admin123</small>
        </div>
    </div>
</div>

<?php require dirname(dirname(__FILE__)) . '/inc/footer.php'; ?>
