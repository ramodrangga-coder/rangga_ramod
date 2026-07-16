<?php require 'app/views/templates/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-award-fill me-2"></i>Form Penilaian Mahasiswa</h5>
                <a href="http://localhost/manajemen_tugas/dashboard/submissions/<?= $data['task']['id']; ?>" class="btn btn-sm btn-outline-light">
                    <i class="bi bi-arrow-left me-1"></i>Batal
                </a>
            </div>
            <div class="card-body p-4">
                <div class="mb-4 bg-light p-3 rounded">
                    <h6 class="fw-bold mb-1">Detail Pengumpulan:</h6>
                    <div class="small">
                        <strong>Tugas:</strong> <?= htmlspecialchars($data['task']['title']); ?><br>
                        <strong>Kelas:</strong> <?= htmlspecialchars($data['task']['class_name']); ?><br>
                        <strong>Nama Mahasiswa:</strong> <span class="text-primary fw-bold"><?= htmlspecialchars($data['submission']['student_name'] ?? 'Mahasiswa'); ?></span>
                    </div>
                </div>

                <?php if (!empty($data['error'])): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $data['error']; ?>
                    </div>
                <?php endif; ?>

                <form action="http://localhost/manajemen_tugas/dashboard/grade/<?= $data['submission']['id']; ?>" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Skor Nilai (0 - 100) <span class="text-danger">*</span></label>
                        <input type="number" name="grade" class="form-control form-control-lg text-center fw-bold" 
                               min="0" max="100" required 
                               placeholder="Input angka..." 
                               value="<?= $data['submission']['grade'] !== null ? $data['submission']['grade'] : ''; ?>" 
                               style="font-size: 1.5rem; letter-spacing: 2px;">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Feedback / Umpan Balik Kualitatif</label>
                        <textarea name="feedback" rows="4" class="form-control" placeholder="Contoh: Jawaban sangat baik, struktur rapi, tingkatkan lagi..."><?= htmlspecialchars($data['submission']['feedback'] ?: ''); ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-success w-100 fw-bold py-2">
                        <i class="bi bi-cloud-check-fill me-2"></i>Simpan & Publikasikan Nilai
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require 'app/views/templates/footer.php'; ?>