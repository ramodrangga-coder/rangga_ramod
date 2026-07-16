<?php require 'app/views/templates/header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold text-dark mb-1">Beranda Mahasiswa</h2>
        <?php if ($data['class']): ?>
            <p class="text-muted">Kelas Terdaftar: <strong class="text-primary"><?= htmlspecialchars($data['class']['class_name']); ?></strong></p>
        <?php else: ?>
            <p class="text-danger fw-bold"><i class="bi bi-exclamation-triangle-fill me-1"></i> Hubungi Administrator untuk didaftarkan ke dalam salah satu kelas akademik agar dapat mengakses tugas kuliah!</p>
        <?php endif; ?>
    </div>
</div>

<?php if ($data['class']): ?>
<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white fw-bold">
                <i class="bi bi-megaphone-fill me-2"></i>Pengumuman Kelas Terkini
            </div>
            <div class="card-body p-0" style="max-height: 250px; overflow-y: auto;">
                <?php if (count($data['announcements']) === 0): ?>
                    <p class="text-center text-muted p-3 mb-0">Belum ada pengumuman kelas.</p>
                <?php endif; ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($data['announcements'] as $ann): ?>
                        <div class="list-group-item p-3">
                            <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars($ann['title']); ?></h6>
                            <p class="small text-muted mb-1"><?= nl2br(htmlspecialchars($ann['content'])); ?></p>
                            <small class="text-primary d-block">Dikirim oleh: <?= htmlspecialchars($ann['lecturer_name']); ?> | <?= date('d M, H:i', strtotime($ann['created_at'])); ?> WIB</small>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-secondary text-white fw-bold">
                <i class="bi bi-bell-fill me-2"></i>Notifikasi Pribadi
            </div>
            <div class="card-body p-0" style="max-height: 250px; overflow-y: auto;">
                <?php if (count($data['notifications']) === 0): ?>
                    <p class="text-center text-muted p-3 mb-0">Tidak ada riwayat notifikasi.</p>
                <?php endif; ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($data['notifications'] as $notif): ?>
                        <div class="list-group-item p-3 <?= !$notif['is_read'] ? 'bg-light' : ''; ?>">
                            <div class="d-flex align-items-start gap-2">
                                <i class="bi bi-info-circle-fill text-primary mt-1"></i>
                                <div>
                                    <p class="small mb-1 text-dark"><?= htmlspecialchars($notif['message']); ?></p>
                                    <small class="text-muted d-block"><?= date('d M Y, H:i', strtotime($notif['created_at'])); ?> WIB</small>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">
                <i class="bi bi-journal-text me-2"></i>Daftar Tugas Kuliah Anda
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="ps-3">Informasi Tugas</th>
                                <th>File Soal</th>
                                <th>Jawaban Anda</th>
                                <th>Nilai & Feedback</th>
                                <th class="text-center">Aksi Pengumpulan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($data['tasks']) === 0): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-emoji-smile fs-1 d-block mb-2"></i> Tidak ada tugas kuliah aktif di kelas ini.
                                    </td>
                                </tr>
                            <?php endif; ?>
                            <?php foreach ($data['tasks'] as $t): ?>
                                <?php
                                    // Hitung batas waktu (deadline) tugas
                                    $currentTime = new DateTime();
                                    $deadlineTime = new DateTime($t['deadline']);
                                    $isExpired = $currentTime > $deadlineTime;
                                ?>
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($t['title']); ?></div>
                                        <small class="text-muted d-block mb-1 text-truncate" style="max-width: 180px;">
                                            <?= htmlspecialchars($t['description'] ?: 'Tidak ada deskripsi.'); ?>
                                        </small>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($t['category_name']); ?></span>
                                        <div class="small mt-1 <?= $isExpired ? 'text-danger' : 'text-success'; ?> fw-bold">
                                            <i class="bi bi-clock-fill me-1"></i>Batas: <?= date('d M, H:i', strtotime($t['deadline'])); ?> WIB
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($t['file_path']): ?>
                                            <a href="http://localhost/manajemen_tugas/dashboard/view_file/<?= $t['file_path']; ?>" class="btn btn-outline-primary btn-sm rounded-pill py-1">
                                                <i class="bi bi-eye-fill me-1"></i>Buka Soal
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted small">Tidak ada berkas</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($t['submittal_file']): ?>
                                            <div class="d-flex flex-column gap-1">
                                                <a href="http://localhost/manajemen_tugas/dashboard/view_file/<?= $t['submittal_file']; ?>" class="btn btn-outline-success btn-sm rounded-pill py-1">
                                                    <i class="bi bi-eye-fill me-1"></i>Buka Jawaban
                                                </a>
                                                <?php if (!$isExpired): ?>
                                                    <a href="http://localhost/manajemen_tugas/dashboard/delete_answer/<?= $t['id']; ?>" class="btn btn-outline-danger btn-sm rounded-pill py-0" style="font-size: 0.75rem;" onclick="return confirm('Apakah Anda yakin ingin menghapus berkas jawaban Anda?')">
                                                        <i class="bi bi-trash3 me-1"></i>Hapus Jawaban
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-danger small fw-bold"><i class="bi bi-x-circle-fill"></i> Belum Dikumpul</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($t['grade'] !== null): ?>
                                            <span class="badge bg-success fs-6 px-3 py-1">Nilai: <?= $t['grade']; ?></span>
                                            <?php if ($t['feedback']): ?>
                                                <small class="d-block text-muted mt-1 italic" style="font-size: 0.8rem;">
                                                    <i class="bi bi-chat-quote-fill me-1"></i>"<?= htmlspecialchars($t['feedback']); ?>"
                                                </small>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted small"><i class="bi bi-hourglass-split"></i> Belum Dinilai</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($isExpired): ?>
                                            <button class="btn btn-secondary btn-sm" disabled>
                                                <i class="bi bi-lock-fill me-1"></i>Deadline Berakhir
                                            </button>
                                        <?php else: ?>
                                            <a href="http://localhost/manajemen_tugas/dashboard/submit/<?= $t['id']; ?>" class="btn btn-success btn-sm fw-bold">
                                                <i class="bi bi-cloud-arrow-up-fill me-1"></i><?= $t['submittal_file'] ? 'Re-upload' : 'Kumpul'; ?>
                                            </a>
                                        <?php endif; ?>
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
<?php endif; ?>

<?php require 'app/views/templates/footer.php'; ?>