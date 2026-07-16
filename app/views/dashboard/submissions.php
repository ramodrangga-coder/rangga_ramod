<?php require 'app/views/templates/header.php'; ?>

<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="http://localhost/manajemen_tugas/dashboard" class="btn btn-sm btn-outline-secondary mb-2">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard
                </a>
                <h3 class="fw-bold text-dark mb-1">Daftar Pengumpulan Tugas</h3>
                <p class="text-muted mb-0">Tugas: <strong class="text-primary"><?= htmlspecialchars($data['task']['title']); ?></strong> | Kelas: <span class="badge bg-secondary"><?= htmlspecialchars($data['task']['class_name']); ?></span></p>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">
                <i class="bi bi-people-fill me-2"></i>Berkas Jawaban Mahasiswa yang Terkumpul
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Nama Mahasiswa</th>
                                <th>Waktu Pengumpulan</th>
                                <th class="text-center">Berkas Jawaban</th>
                                <th class="text-center">Nilai</th>
                                <th>Feedback / Umpan Balik</th>
                                <th class="text-center pe-4">Aksi Penilaian</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($data['submissions']) === 0): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="bi bi-folder-x fs-1 d-block mb-2"></i> Belum ada mahasiswa kelas ini yang mengumpulkan jawaban.
                                    </td>
                                </tr>
                            <?php endif; ?>
                            <?php foreach ($data['submissions'] as $index => $sub): ?>
                                <tr>
                                    <td class="ps-4 fw-bold"><?= $index + 1; ?></td>
                                    <td><strong class="text-primary"><?= htmlspecialchars($sub['student_name']); ?></strong></td>
                                    <td>
                                        <span class="small text-muted">
                                            <i class="bi bi-clock-history me-1"></i><?= date('d M Y, H:i', strtotime($sub['submitted_at'])); ?> WIB
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="http://localhost/manajemen_tugas/dashboard/view_file/<?= $sub['submittal_file']; ?>" class="btn btn-outline-success btn-sm rounded-pill">
                                            <i class="bi bi-eye-fill me-1"></i>Buka Jawaban
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($sub['grade'] !== null): ?>
                                            <span class="badge bg-success fs-6 px-3 py-1"><?= $sub['grade']; ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark px-3 py-1"><i class="bi bi-exclamation-circle-fill me-1"></i>Belum Dinilai</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <small class="text-muted d-block text-truncate" style="max-width: 250px;">
                                            <?= htmlspecialchars($sub['feedback'] ?: 'Tidak ada umpan balik.'); ?>
                                        </small>
                                    </td>
                                    <td class="text-center pe-4">
                                        <a href="http://localhost/manajemen_tugas/dashboard/grade/<?= $sub['id']; ?>" class="btn btn-primary btn-sm fw-bold">
                                            <i class="bi bi-check2-square me-1"></i><?= $sub['grade'] !== null ? 'Koreksi Nilai' : 'Beri Nilai'; ?>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require 'app/views/templates/footer.php'; ?>