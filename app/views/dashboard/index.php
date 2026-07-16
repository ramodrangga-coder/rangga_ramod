<?php require 'app/views/templates/header.php'; ?>
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1">Daftar Tugas Kuliah</h2>
                <p class="text-muted mb-0">Kelola dan kumpulkan tugas tepat waktu.</p>
            </div>
            <?php if ($data['user']['role'] === 'admin'): ?>
                <a href="http://localhost/manajemen_tugas/dashboard/create" class="btn btn-success shadow-sm">
                    <i class="bi bi-plus-circle-fill me-2"></i>Tambah Tugas Baru
                </a>
            <?php endif; ?>
        </div>

        <!-- ======================================================= -->
        <!-- PENGATURAN KARTU STATISTIK PEMBEDA BERANDA (ADMIN vs USER) -->
        <!-- ======================================================= -->
        <div class="row mb-4 mt-3">
            <?php if ($data['user']['role'] === 'admin'): ?>
                <!-- TAMPILAN KARTU UNTUK ADMIN (Statistik Keseluruhan Sistem) -->
                <?php
                    $totalTugas = count($data['tasks']);
                    $pending = 0;
                    $selesai = 0;
                    foreach ($data['tasks'] as $t) {
                        if ($t['status'] === 'Selesai') $selesai++;
                        else $pending++;
                    }
                ?>
                <div class="col-md-4 mb-3">
                    <div class="card bg-primary text-white shadow-sm p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase mb-1 small fw-bold">Total Semua Tugas</h6>
                                <h2 class="mb-0 fw-bold"><?= $totalTugas; ?></h2>
                            </div>
                            <i class="bi bi-journal-text fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card bg-warning text-dark shadow-sm p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase mb-1 small fw-bold">Tugas Pending</h6>
                                <h2 class="mb-0 fw-bold"><?= $pending; ?></h2>
                            </div>
                            <i class="bi bi-hourglass-split fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card bg-success text-white shadow-sm p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase mb-1 small fw-bold">Tugas Selesai</h6>
                                <h2 class="mb-0 fw-bold"><?= $selesai; ?></h2>
                            </div>
                            <i class="bi bi-check-circle-fill fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- TAMPILAN KARTU UNTUK USER / MAHASISWA (Statistik Tugas Pribadi) -->
                <?php
                    $tugasSaya = count($data['tasks']);
                    $belumBeres = 0;
                    foreach ($data['tasks'] as $t) {
                        if ($t['status'] !== 'Selesai') $belumBeres++;
                    }
                ?>
                <div class="col-md-6 mb-3">
                    <div class="card bg-info text-white shadow-sm p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase mb-1 small fw-bold">Tugas Ditugaskan ke Saya</h6>
                                <h2 class="mb-0 fw-bold"><?= $tugasSaya; ?></h2>
                            </div>
                            <i class="bi bi-person-workspace fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card bg-danger text-white shadow-sm p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase mb-1 small fw-bold">Tugas Belum Selesai (Harus Dikerjakan)</h6>
                                <h2 class="mb-0 fw-bold"><?= $belumBeres; ?></h2>
                            </div>
                            <i class="bi bi-exclamation-triangle-fill fs-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- ========================================== -->
        <!-- TABEL UTAMA MANAJEMEN TUGAS                -->
        <!-- ========================================== -->
        <div class="card shadow">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Judul Tugas & Deskripsi</th>
                                <th>Mata Kuliah</th>
                                <th>Mahasiswa (PIC)</th>
                                <th>File Soal (Admin)</th>
                                <th>File Jawaban (User)</th>
                                <th>Status</th>
                                <th class="text-center pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($data['tasks']) === 0): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="bi bi-clipboard-x fs-1 d-block mb-2"></i> Belum ada tugas tersedia.
                                    </td>
                                </tr>
                            <?php endif; ?>
                            <?php foreach ($data['tasks'] as $index => $task): ?>
                                <tr>
                                    <td class="ps-4 fw-bold"><?= $index + 1; ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($task['title']); ?></div>
                                        <small class="text-muted d-block text-truncate" style="max-width: 250px;">
                                            <?= htmlspecialchars($task['description'] ?: 'Tidak ada deskripsi.'); ?>
                                        </small>
                                    </td>
                                    <td><span class="badge bg-secondary py-2 px-3"><?= htmlspecialchars($task['category_name']); ?></span></td>
                                    <td><strong class="text-primary"><?= htmlspecialchars($task['username']); ?></strong></td>
                                    
                                    <!-- FILE SOAL DIARAHKAN KE HALAMAN VIEW_FILE INTERNAL -->
                                    <td>
                                        <?php if ($task['file_path']): ?>
                                            <a href="http://localhost/manajemen_tugas/dashboard/view_file/<?= $task['file_path']; ?>" class="btn btn-outline-primary btn-sm rounded-pill">
                                                <i class="bi bi-eye-fill me-1"></i>Buka Soal
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted small"><i class="bi bi-dash-circle"></i> Tidak ada soal</span>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <!-- FILE JAWABAN DIARAHKAN KE HALAMAN VIEW_FILE INTERNAL -->
                                    <td>
                                        <?php if ($task['submittal_file']): ?>
                                            <div class="d-flex flex-column gap-1">
                                                <a href="http://localhost/manajemen_tugas/dashboard/view_file/<?= $task['submittal_file']; ?>" class="btn btn-outline-success btn-sm rounded-pill">
                                                    <i class="bi bi-eye-fill me-1"></i>Buka Jawaban
                                                </a>
                                                
                                                <?php if ($data['user']['role'] === 'user' && $task['status'] !== 'Selesai'): ?>
                                                    <a href="http://localhost/manajemen_tugas/dashboard/delete_answer/<?= $task['id']; ?>" 
                                                       class="btn btn-outline-danger btn-sm rounded-pill py-0" 
                                                       style="font-size: 0.75rem;"
                                                       onclick="return confirm('Apakah Anda yakin ingin menghapus berkas jawaban ini? Anda harus mengunggah ulang jika berkas dihapus.')">
                                                        <i class="bi bi-trash3 me-1"></i>Hapus Jawaban
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-danger small fw-bold"><i class="bi bi-x-circle-fill"></i> Belum Mengumpulkan</span>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <td>
                                        <span class="badge px-3 py-2 <?= $task['status'] === 'Selesai' ? 'bg-success' : 'bg-warning text-dark'; ?>">
                                            <i class="bi <?= $task['status'] === 'Selesai' ? 'bi-check-circle-fill' : 'bi-hourglass-split'; ?> me-1"></i><?= $task['status']; ?>
                                        </span>
                                    </td>
                                    
                                    <!-- ==================================================== -->
                                    <!-- ATURAN AKSES DAN PENGUNCIAN TOMBOL BERDASARKAN STATUS -->
                                    <!-- ==================================================== -->
                                    <td class="text-center pe-4">
                                        <?php if ($data['user']['role'] === 'admin'): ?>
                                            <!-- Fitur CRUD manipulasi data khusus Admin -->
                                            <a href="http://localhost/manajemen_tugas/dashboard/edit/<?= $task['id']; ?>" class="btn btn-primary btn-sm me-1" title="Ubah Status/Soal">
                                                <i class="bi bi-pencil-fill"></i>
                                            </a>
                                            <a href="http://localhost/manajemen_tugas/dashboard/delete/<?= $task['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus tugas ini?')" title="Hapus Tugas">
                                                <i class="bi bi-trash3-fill"></i>
                                            </a>
                                        <?php else: ?>
                                            <!-- Fitur Khusus User Biasa / Mahasiswa -->
                                            <?php if ($task['status'] === 'Selesai'): ?>
                                                <!-- Jika status Selesai, tombol otomatis dikunci/disabled -->
                                                <button class="btn btn-secondary btn-sm" disabled>
                                                    <i class="bi bi-lock-fill me-1"></i>Terkunci (Selesai)
                                                </button>
                                            <?php else: ?>
                                                <!-- Jika status masih Pending, tombol upload tetap terbuka -->
                                                <a href="http://localhost/manajemen_tugas/dashboard/submit/<?= $task['id']; ?>" class="btn btn-success btn-sm">
                                                    <i class="bi bi-cloud-arrow-up-fill me-1"></i><?= $task['submittal_file'] ? 'Re-upload' : 'Kumpul Jawaban'; ?>
                                                </a>
                                            <?php endif; ?>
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
<?php require 'app/views/templates/footer.php'; ?>