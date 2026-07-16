<?php require 'app/views/templates/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Ubah Tugas</h4>
            </div>
            <div class="card-body p-4">
                <?php if(!empty($data['error'])): ?>
                    <div class="alert alert-danger"><?= $data['error']; ?></div>
                <?php endif; ?>
                <form action="http://localhost/manajemen_tugas/dashboard/edit/<?= $data['task']['id']; ?>" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul Tugas</label>
                        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($data['task']['title']); ?>" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kategori</label>
                            <select name="category_id" class="form-select" required>
                                <?php foreach ($data['categories'] as $cat): ?>
                                    <option value="<?= $cat['id']; ?>" <?= $cat['id'] == $data['task']['category_id'] ? 'selected' : ''; ?>>
                                        <?= $cat['name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tugaskan Kepada (User)</label>
                            <select name="user_id" class="form-select" required>
                                <?php foreach ($data['users'] as $u): ?>
                                    <option value="<?= $u['id']; ?>" <?= $u['id'] == $data['task']['user_id'] ? 'selected' : ''; ?>>
                                        <?= $u['username']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($data['task']['description']); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Ubah Lampiran Berkas (Opsional)</label>
                        <input type="file" name="attachment" class="form-control">
                        <?php if ($data['task']['file_path']): ?>
                            <span class="text-muted d-block mt-1">Berkas saat ini: <?= $data['task']['file_path']; ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Status</label>
                        <select name="status" class="form-select">
                            <option value="Pending" <?= $data['task']['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="Selesai" <?= $data['task']['status'] === 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                        </select>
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