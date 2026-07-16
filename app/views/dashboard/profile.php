<?php require 'app/views/templates/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="card-title mb-0"><i class="bi bi-person-gear me-2"></i>Pengaturan Profil</h5>
            </div>
            <div class="card-body p-4">
                <?php if(!empty($data['error'])): ?>
                    <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= $data['error']; ?></div>
                <?php endif; ?>

                <?php if(!empty($data['success'])): ?>
                    <div class="alert alert-success"><i class="bi bi-check-circle-fill me-2"></i><?= $data['success']; ?></div>
                <?php endif; ?>

                <form action="http://localhost/manajemen_tugas/dashboard/profile" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Username</label>
                        <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($_SESSION['user']['username']); ?>" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Ubah Password Baru (Kosongkan jika tidak ingin diubah)</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password baru jika ingin ganti">
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <a href="http://localhost/manajemen_tugas/dashboard" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require 'app/views/templates/footer.php'; ?>