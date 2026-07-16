<?php require 'app/views/templates/header.php'; ?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold text-dark mb-1">Beranda Administrator</h2>
        <p class="text-muted">Panel kontrol utama untuk memantau aktivitas akademik, mengelola pengguna, kelas, dan mata kuliah.</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-2.4 col-sm-6 mb-3 flex-fill">
        <div class="card bg-primary text-white shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase small fw-bold text-white-50">Mahasiswa</h6>
                    <h3 class="mb-0 fw-bold"><?= $data['report']['total_mahasiswa']; ?></h3>
                </div>
                <i class="bi bi-people-fill fs-2 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-2.4 col-sm-6 mb-3 flex-fill">
        <div class="card bg-info text-white shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase small fw-bold text-white-50">Dosen</h6>
                    <h3 class="mb-0 fw-bold"><?= $data['report']['total_dosen']; ?></h3>
                </div>
                <i class="bi bi-person-badge-fill fs-2 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-2.4 col-sm-6 mb-3 flex-fill">
        <div class="card bg-warning text-dark shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase small fw-bold text-dark-50">Total Tugas</h6>
                    <h3 class="mb-0 fw-bold"><?= $data['report']['total_tugas']; ?></h3>
                </div>
                <i class="bi bi-journal-text fs-2 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-2.4 col-sm-6 mb-3 flex-fill">
        <div class="card bg-success text-white shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase small fw-bold text-white-50">Jawaban Masuk</h6>
                    <h3 class="mb-0 fw-bold"><?= $data['report']['total_pengumpulan']; ?></h3>
                </div>
                <i class="bi bi-cloud-check-fill fs-2 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-2.4 col-sm-6 mb-3 flex-fill">
        <div class="card bg-danger text-white shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase small fw-bold text-white-50">Rata-Rata Nilai</h6>
                    <h3 class="mb-0 fw-bold"><?= $data['report']['rata_rata_nilai'] ?: '0'; ?></h3>
                </div>
                <i class="bi bi-award-fill fs-2 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white fw-bold">
                <i class="bi bi-person-plus-fill me-2"></i>Tambah Pengguna Baru
            </div>
            <div class="card-body">
                <form action="http://localhost/manajemen_tugas/dashboard/add_user" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Username</label>
                        <input type="text" name="username" class="form-control" required placeholder="Contoh: mhs_budi">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="Password default">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Hak Akses (Role)</label>
                        <select name="role" id="user-role-select" class="form-select" required>
                            <option value="user">Mahasiswa (User)</option>
                            <option value="dosen">Dosen</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    <div class="mb-3" id="class-select-container">
                        <label class="form-label small fw-bold">Pilih Kelas Mahasiswa</label>
                        <select name="class_id" class="form-select">
                            <option value="">-- Tanpa Kelas --</option>
                            <?php foreach ($data['classes'] as $cls): ?>
                                <option value="<?= $cls['id']; ?>"><?= htmlspecialchars($cls['class_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Simpan Pengguna</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-dark text-white fw-bold">
                <i class="bi bi-grid-fill me-2"></i>Kelola Kelas & Matkul
            </div>
            <div class="card-body">
                <form action="http://localhost/manajemen_tugas/dashboard/add_class" method="POST" class="mb-4">
                    <label class="form-label small fw-bold">Tambah Kelas Akademik</label>
                    <div class="input-group">
                        <input type="text" name="class_name" class="form-control" placeholder="Contoh: IF-4A" required>
                        <button class="btn btn-success" type="submit"><i class="bi bi-plus-lg"></i></button>
                    </div>
                </form>
                
                <form action="http://localhost/manajemen_tugas/dashboard/add_category" method="POST">
                    <label class="form-label small fw-bold">Tambah Mata Kuliah</label>
                    <div class="input-group">
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Kecerdasan Buatan" required>
                        <button class="btn btn-success" type="submit"><i class="bi bi-plus-lg"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-secondary text-white fw-bold">
                <i class="bi bi-people-fill me-2"></i>Daftar Seluruh Pengguna Sistem
            </div>
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height: 350px;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th class="ps-3">Username</th>
                                <th>Hak Akses</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['users'] as $u): ?>
                                <tr>
                                    <td class="ps-3 fw-bold text-dark"><?= htmlspecialchars($u['username']); ?></td>
                                    <td>
                                        <span class="badge py-2 px-3 <?php
                                            if($u['role'] === 'admin') echo 'bg-dark';
                                            elseif($u['role'] === 'dosen') echo 'bg-info text-white';
                                            else echo 'bg-primary';
                                        ?>">
                                            <?= strtoupper($u['role']); ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($u['id'] != $_SESSION['user']['id']): ?>
                                            <a href="http://localhost/manajemen_tugas/dashboard/delete_user/<?= $u['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">
                                                <i class="bi bi-trash-fill"></i>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted small">Sedang Aktif</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-secondary text-white fw-bold">Daftar Kelas</div>
                    <div class="card-body p-0" style="max-height: 250px; overflow-y: auto;">
                        <ul class="list-group list-group-flush">
                            <?php foreach ($data['classes'] as $cls): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?= htmlspecialchars($cls['class_name']); ?>
                                    <a href="http://localhost/manajemen_tugas/dashboard/delete_class/<?= $cls['id']; ?>" class="text-danger" onclick="return confirm('Hapus kelas ini?')">
                                        <i class="bi bi-x-circle-fill"></i>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-secondary text-white fw-bold">Daftar Mata Kuliah</div>
                    <div class="card-body p-0" style="max-height: 250px; overflow-y: auto;">
                        <ul class="list-group list-group-flush">
                            <?php foreach ($data['categories'] as $cat): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?= htmlspecialchars($cat['name']); ?>
                                    <a href="http://localhost/manajemen_tugas/dashboard/delete_category/<?= $cat['id']; ?>" class="text-danger" onclick="return confirm('Hapus mata kuliah ini?')">
                                        <i class="bi bi-x-circle-fill"></i>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white fw-bold">
                <i class="bi bi-file-earmark-text-fill me-2"></i>Semua Tugas yang Terdaftar dalam Sistem
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Judul Tugas</th>
                                <th>Kelas Target</th>
                                <th>Mata Kuliah</th>
                                <th>Dosen Pembuat</th>
                                <th>Batas Waktu (Deadline)</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($data['tasks']) === 0): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Belum ada tugas kuliah yang dibuat di sistem.</td>
                                </tr>
                            <?php endif; ?>
                            <?php foreach ($data['tasks'] as $t): ?>
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-bold"><?= htmlspecialchars($t['title']); ?></div>
                                    </td>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($t['class_name']); ?></span></td>
                                    <td><?= htmlspecialchars($t['category_name']); ?></td>
                                    <td><strong class="text-primary"><?= htmlspecialchars($t['lecturer_name']); ?></strong></td>
                                    <td><span class="text-danger fw-bold"><i class="bi bi-calendar-event me-1"></i><?= date('d M Y, H:i', strtotime($t['deadline'])); ?> WIB</span></td>
                                    <td class="text-center">
                                        <a href="http://localhost/manajemen_tugas/dashboard/edit/<?= $t['id']; ?>" class="btn btn-outline-primary btn-sm me-1" title="Ubah">
                                            <i class="bi bi-pencil-fill"></i>
                                        </a>
                                        <a href="http://localhost/manajemen_tugas/dashboard/delete/<?= $t['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus tugas ini? Seluruh berkas pengumpulan mahasiswa akan terhapus.')">
                                            <i class="bi bi-trash-fill"></i>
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

<script>
    // Sembunyikan input kelas jika hak akses yang dipilih selain 'Mahasiswa (User)'
    document.getElementById('user-role-select').addEventListener('change', function() {
        var classContainer = document.getElementById('class-select-container');
        if (this.value === 'user') {
            classContainer.style.display = 'block';
        } else {
            classContainer.style.display = 'none';
        }
    });
</script>

<?php require 'app/views/templates/footer.php'; ?>