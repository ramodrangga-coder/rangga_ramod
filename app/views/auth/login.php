<?php require 'app/views/templates/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-4 mt-5">
        <div class="card shadow-lg p-3">
            <div class="card-body">
                <h3 class="text-center fw-bold mb-4">Sistem Login</h3>
                
                <?php if(!empty($data['error'])): ?>
                    <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= $data['error']; ?></div>
                <?php endif; ?>
                
                <form action="http://localhost/manajemen_tugas/auth/login" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2"><i class="bi bi-box-arrow-in-right me-2"></i>Login</button>
                </form>
                
                <hr class="my-4">
                <p class="text-center mb-0">Belum punya akun? <a href="http://localhost/manajemen_tugas/auth/register" class="fw-bold">Daftar Sekarang</a></p>
            </div>
        </div>
    </div>
</div>
<?php require 'app/views/templates/footer.php'; ?>