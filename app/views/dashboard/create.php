<?php require 'app/views/templates/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-file-earmark-plus-fill me-2"></i>Buat Tugas Kuliah Baru</h5>
                <a href="http://localhost/manajemen_tugas/dashboard" class="btn btn-sm btn-outline-light">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($data['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $data['error']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="http://localhost/manajemen_tugas/dashboard/create" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul Tugas <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required placeholder="Contoh: Tugas Mandiri 1 - CRUD PHP">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Pilih Mata Kuliah <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">-- Pilih Mata Kuliah --</option>
                                <?php foreach ($data['categories'] as $cat): ?>
                                    <option value="<?= $cat['id']; ?>"><?= htmlspecialchars($cat['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Target Kelas <span class="text-danger">*</span></label>
                            <select name="class_id" class="form-select" required>
                                <option value="">-- Pilih Kelas --</option>
                                <?php foreach ($data['classes'] as $cls): ?>
                                    <option value="<?= $cls['id']; ?>"><?= htmlspecialchars($cls['class_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Batas Waktu Pengumpulan (Deadline) <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="deadline" class="form-control" required>
                        <small class="text-muted">Gunakan zona waktu server lokal (WIB).</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Deskripsi / Petunjuk Tugas</label>
                        <textarea name="description" rows="4" class="form-control" placeholder="Tuliskan petunjuk pengerjaan tugas di sini..."></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Unggah Berkas Soal / Materi pendukung</label>
                        <input type="file" name="file_path" class="form-control">
                        <small class="text-muted">Format yang didukung: JPG, PNG, PDF, ZIP, DOCX (Maksimal 5MB).</small>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex justify-content-end gap-2">
                        <button type="reset" class="btn btn-light px-4">Reset</button>
                        <button type="submit" class="btn btn-success px-4 fw-bold">Terbitkan Tugas</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require 'app/views/templates/footer.php'; ?>