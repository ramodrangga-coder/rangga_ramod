<?php require 'app/views/templates/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-4 mt-5">
        <div class="card shadow-lg p-3">
            <div class="card-body">
                <h3 class="text-center fw-bold mb-4">Daftar Akun Baru</h3>
                
                <?php if(!empty($data['error'])): ?>
                    <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= $data['error']; ?></div>
                <?php endif; ?>

                <?php if(!empty($data['success'])): ?>
                    <div class="alert alert-success"><i class="bi bi-check-circle-fill me-2"></i><?= $data['success']; ?></div>
                <?php endif; ?>
                
                <form action="http://localhost/manajemen_tugas/auth/register" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username Baru</label>
                        <input type="text" name="username" class="form-control" placeholder="Buat username unik" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 py-2"><i class="bi bi-person-plus-fill me-2"></i>Daftar</button>
                </form>
                
                <hr class="my-4">
                <p class="text-center mb-0">Sudah punya akun? <a href="http://localhost/manajemen_tugas/auth/login" class="fw-bold">Login di sini</a></p>
            </div>
        </div>
    </div>
</div>
<?php require 'app/views/templates/footer.php'; ?>