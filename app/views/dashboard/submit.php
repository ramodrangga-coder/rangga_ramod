<?php 
// Pastikan variabel $submission aman dari undefined variable
$submission = $data['submission'] ?? null;
$task = $data['task'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kumpul Tugas - <?= htmlspecialchars($task['title']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Unggah Jawaban Tugas</h5>
                </div>
                <div class="card-body">
                    <h4><?= htmlspecialchars($task['title']); ?></h4>
                    <p class="text-muted">Deadline: <?= date('d M Y, H:i', strtotime($task['deadline'])); ?></p>
                    <hr>

                    <?php if (!empty($data['error'])): ?>
                        <div class="alert alert-danger"><?= $data['error']; ?></div>
                    <?php endif; ?>

                    <?php if ($submission && isset($submission['submittal_file']) && $submission['submittal_file']): ?>
                        <div class="alert alert-success">
                            <strong>Status:</strong> Anda sudah mengumpulkan jawaban! <br>
                            <span class="small">Berkas: <?= htmlspecialchars($submission['submittal_file']); ?></span>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <strong>Status:</strong> Belum ada jawaban yang dikumpulkan.
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="submittal" class="form-label">Pilih Berkas Jawaban (PDF, ZIP, JPG, PNG - Maks 2MB)</label>
                            <input class="form-control" type="file" id="submittal" name="submittal" required>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="http://localhost/manajemen_tugas/dashboard" class="btn btn-secondary">Kembali ke Dashboard</a>
                            <button type="submit" class="btn btn-primary">Unggah Jawaban</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>