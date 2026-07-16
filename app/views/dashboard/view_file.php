<?php require 'app/views/templates/header.php'; ?>
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow mb-4">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center py-3">
                <h5 class="card-title mb-0">
                    <i class="bi bi-eye-fill me-2"></i>Pratinjau Berkas Tugas
                </h5>
                <a href="http://localhost/manajemen_tugas/dashboard" class="btn btn-light btn-sm fw-bold">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
                </a>
            </div>
            <div class="card-body p-0 text-center bg-secondary" style="min-height: 600px;">
                <?php 
                    $filePath = 'http://localhost/manajemen_tugas/uploads/' . $data['file'];
                    $extension = strtolower(pathinfo($data['file'], PATHINFO_EXTENSION));
                ?>

                <?php if (in_array($extension, ['jpg', 'jpeg', 'png'])): ?>
                    <div class="p-4">
                        <img src="<?= $filePath; ?>" alt="Preview Gambar" class="img-fluid rounded shadow-sm" style="max-height: 700px;">
                    </div>
                <?php elseif ($extension === 'pdf'): ?>
                    <iframe src="<?= $filePath; ?>" width="100%" height="700px" style="border: none;"></iframe>
                <?php else: ?>
                    <div class="p-5 text-white">
                        <i class="bi bi-file-earmark-zip-fill fs-1"></i>
                        <p class="mt-3">Format file tidak mendukung pratinjau langsung.</p>
                        <a href="<?= $filePath; ?>" download class="btn btn-primary">
                            <i class="bi bi-download me-1"></i> Unduh File Secara Langsung
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require 'app/views/templates/footer.php'; ?>