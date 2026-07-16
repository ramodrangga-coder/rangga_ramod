<?php require 'app/views/templates/header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h2 class="fw-bold text-dark mb-1">Beranda Dosen</h2>
            <p class="text-muted mb-0">Selamat datang, <strong class="text-primary"><?= htmlspecialchars($data['user']['username']); ?></strong>. Buat tugas baru dan periksa jawaban mahasiswa.</p>
        </div>
        <a href="http://localhost/manajemen_tugas/dashboard/create" class="btn btn-success shadow-sm fw-bold">
            <i class="bi bi-plus-circle-fill me-2"></i>Buat Tugas Kuliah Baru
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">
                <i class="bi bi-megaphone-fill me-2"></i>Kirim Pengumuman Kelas
            </div>
            <div class="card-body">
                <form action="http://localhost/manajemen_tugas/dashboard/create_announcement" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Target Kelas</label>
                        <select name="class_id" class="form-select" required>
                            <option value="">-- Pilih Kelas Target --</option>
                            <?php foreach ($data['classes'] as $cls): ?>
                                <option value="<?= $cls['id']; ?>"><?= htmlspecialchars($cls['class_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Judul Pengumuman</label>
                        <input type="text" name="title" class="form-control" required placeholder="Contoh: Info Kuliah Pengganti">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Isi Pesan Pengumuman</label>
                        <textarea name="content" rows="4" class="form-control" required placeholder="Tuliskan isi pesan secara jelas..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-warning w-100 fw-bold text-dark">Kirim Pengumuman</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-secondary text-white fw-bold">
                <i class="bi bi-journal-bookmark-fill me-2"></i>Daftar Tugas yang Anda Ampu
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Tugas & Kelas</th>
                                <th>Mata Kuliah</th>
                                <th>Deadline</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($data['tasks']) === 0): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="bi bi-clipboard-x fs-1 d-block mb-2"></i> Anda belum menerbitkan tugas kuliah.
                                    </td>
                                </tr>
                            <?php endif; ?>
                            <?php foreach ($data['tasks'] as $t): ?>
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($t['title']); ?></div>
                                        <span class="badge bg-primary mt-1"><?= htmlspecialchars($t['class_name']); ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($t['category_name']); ?></td>
                                    <td><span class="text-danger fw-bold"><i class="bi bi-clock-fill me-1"></i><?= date('d M Y, H:i', strtotime($t['deadline'])); ?> WIB</span></td>
                                    <td class="text-center">
                                        <a href="http://localhost/manajemen_tugas/dashboard/submissions/<?= $t['id']; ?>" class="btn btn-success btn-sm me-1" title="Periksa Pengumpulan Mahasiswa">
                                            <i class="bi bi-people-fill me-1"></i>Periksa
                                        </a>
                                        <a href="http://localhost/manajemen_tugas/dashboard/edit/<?= $t['id']; ?>" class="btn btn-outline-primary btn-sm me-1" title="Ubah Soal/Batas Waktu">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <a href="http://localhost/manajemen_tugas/dashboard/delete/<?= $t['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus tugas ini? Seluruh berkas jawaban mahasiswa yang terkumpul akan terhapus secara permanen.')" title="Hapus Tugas">
                                            <i class="bi bi-trash3-fill"></i>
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