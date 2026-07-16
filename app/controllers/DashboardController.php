<?php

class DashboardController extends Controller {
    private $userModel;
    private $taskModel;
    private $systemModel;

    public function __construct() {
        // Pastikan pengguna sudah login sebelum mengakses dashboard
        if (!isset($_SESSION['user'])) {
            header('Location: http://localhost/manajemen_tugas/auth/login');
            exit;
        }
        
        $this->userModel = $this->model('User');
        $this->taskModel = $this->model('Task');
        $this->systemModel = $this->model('SystemModel');
    }

    // ==========================================
    // 1. ROUTE UTAMA: DASHBOARD INDEX (3-ROLE)
    // ==========================================
    public function index() {
        $user = $_SESSION['user'];
        $data = [
            'user' => $user,
            'flash' => isset($_SESSION['flash']) ? $_SESSION['flash'] : null
        ];

        // Membagi data dashboard berdasarkan Role
        if ($user['role'] === 'admin') {
            // DATA UNTUK ADMIN
            $data['users'] = $this->userModel->getAllUsers();
            $data['classes'] = $this->systemModel->getAllClasses();
            $data['categories'] = $this->systemModel->getAllCategories();
            $data['tasks'] = $this->taskModel->getAllTasks();
            $data['report'] = $this->systemModel->getGlobalReport();
            
            $this->view('dashboard/admin_index', $data);

        } elseif ($user['role'] === 'dosen') {
            // DATA UNTUK DOSEN
            $data['tasks'] = $this->taskModel->getTasksByLecturer($user['id']);
            $data['classes'] = $this->systemModel->getAllClasses();
            $data['categories'] = $this->systemModel->getAllCategories();
            $data['report'] = $this->systemModel->getGlobalReport();
            
            $this->view('dashboard/dosen_index', $data);

        } else {
            // DATA UNTUK MAHASISWA (USER)
            $userClass = $this->userModel->getUserClass($user['id']);
            
            if ($userClass) {
                $data['class'] = $userClass;
                $data['tasks'] = $this->taskModel->getTasksByClass($userClass['id'], $user['id']);
                $data['announcements'] = $this->systemModel->getAnnouncementsByClass($userClass['id']);
            } else {
                $data['class'] = null;
                $data['tasks'] = [];
                $data['announcements'] = [];
            }
            
            $data['notifications'] = $this->systemModel->getNotificationsByUser($user['id']);
            
            // Tandai semua notifikasi telah dibaca saat membuka dashboard
            $this->systemModel->markNotificationsAsRead($user['id']);

            $this->view('dashboard/student_index', $data);
        }
    }

    // ==========================================
    // 2. FITUR DOSEN: KELOLA TUGAS & PENILAIAN
    // ==========================================

    // Dosen membuat tugas baru
    public function create() {
        if ($_SESSION['user']['role'] !== 'dosen') {
            header('Location: http://localhost/manajemen_tugas/dashboard');
            exit;
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title']);
            $description = trim($_POST['description']);
            $category_id = $_POST['category_id'];
            $class_id = $_POST['class_id'];
            $deadline = $_POST['deadline'];
            $fileName = null;

            if (empty($title) || empty($category_id) || empty($class_id) || empty($deadline)) {
                $error = "Semua bidang bertanda bintang (*) wajib diisi!";
            } else {
                // Proses upload file materi/soal (Optional)
                if (isset($_FILES['file_path']) && $_FILES['file_path']['error'] === UPLOAD_ERR_OK) {
                    $fileTmpPath = $_FILES['file_path']['tmp_name'];
                    $originalName = $_FILES['file_path']['name'];
                    $fileSize = $_FILES['file_path']['size'];
                    $fileExtension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

                    $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf', 'zip', 'docx'];
                    if (!in_array($fileExtension, $allowedExtensions)) {
                        $error = "Format berkas soal tidak didukung! (Hanya JPG, PNG, PDF, ZIP, DOCX).";
                    } elseif ($fileSize > 5 * 1024 * 1024) { // Max 5MB untuk soal
                        $error = "Ukuran berkas soal maksimal adalah 5MB!";
                    } else {
                        $fileName = 'SOAL_' . md5(time() . $originalName) . '.' . $fileExtension;
                        move_uploaded_file($fileTmpPath, './uploads/' . $fileName);
                    }
                }

                if (empty($error)) {
                    try {
                        $this->taskModel->create([
                            'title' => $title,
                            'description' => $description,
                            'category_id' => $category_id,
                            'class_id' => $class_id,
                            'lecturer_id' => $_SESSION['user']['id'],
                            'file_path' => $fileName,
                            'deadline' => $deadline
                        ]);

                        // Kirim notifikasi otomatis ke semua mahasiswa di kelas tersebut
                        $db = new Database(); // <-- Sudah diperbaiki dari Database::getInstance()
                        $stmt = $db->prepare("SELECT user_id FROM user_classes WHERE class_id = :class_id");
                        $stmt->execute(['class_id' => $class_id]);
                        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        foreach ($students as $student) {
                            $this->systemModel->createNotification(
                                $student['user_id'], 
                                "Tugas Baru diterbitkan: \"" . $title . "\". Segera periksa berkas dan kerjakan!"
                            );
                        }

                        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Tugas baru berhasil diterbitkan dan mahasiswa telah dinotifikasi!'];
                        header('Location: http://localhost/manajemen_tugas/dashboard');
                        exit;
                    } catch (Exception $e) {
                        $error = $e->getMessage();
                    }
                }
            }
        }

        $data = [
            'classes' => $this->systemModel->getAllClasses(),
            'categories' => $this->systemModel->getAllCategories(),
            'error' => $error
        ];
        $this->view('dashboard/create', $data);
    }

    // Dosen mengedit tugas
    public function edit($id) {
        $task = $this->taskModel->getById($id);
        
        // Proteksi: Hanya pembuat tugas (dosen ybs) atau admin yang bisa mengedit
        if ($_SESSION['user']['role'] !== 'admin' && ($_SESSION['user']['role'] !== 'dosen' || $task['lecturer_id'] != $_SESSION['user']['id'])) {
            header('Location: http://localhost/manajemen_tugas/dashboard');
            exit;
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title']);
            $description = trim($_POST['description']);
            $category_id = $_POST['category_id'];
            $class_id = $_POST['class_id'];
            $deadline = $_POST['deadline'];
            $fileName = $task['file_path']; // Default gunakan file lama

            if (empty($title) || empty($category_id) || empty($class_id) || empty($deadline)) {
                $error = "Semua bidang bertanda bintang (*) wajib diisi!";
            } else {
                if (isset($_FILES['file_path']) && $_FILES['file_path']['error'] === UPLOAD_ERR_OK) {
                    $fileTmpPath = $_FILES['file_path']['tmp_name'];
                    $originalName = $_FILES['file_path']['name'];
                    $fileSize = $_FILES['file_path']['size'];
                    $fileExtension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

                    $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf', 'zip', 'docx'];
                    if (!in_array($fileExtension, $allowedExtensions)) {
                        $error = "Format berkas tidak didukung!";
                    } elseif ($fileSize > 5 * 1024 * 1024) {
                        $error = "Ukuran berkas maksimal 5MB!";
                    } else {
                        // Hapus berkas soal lama jika ada
                        if ($task['file_path'] && file_exists('./uploads/' . $task['file_path'])) {
                            unlink('./uploads/' . $task['file_path']);
                        }
                        $fileName = 'SOAL_' . md5(time() . $originalName) . '.' . $fileExtension;
                        move_uploaded_file($fileTmpPath, './uploads/' . $fileName);
                    }
                }

                if (empty($error)) {
                    try {
                        $this->taskModel->update($id, [
                            'title' => $title,
                            'description' => $description,
                            'category_id' => $category_id,
                            'class_id' => $class_id,
                            'file_path' => $fileName,
                            'deadline' => $deadline
                        ]);

                        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Detail tugas berhasil diperbarui!'];
                        header('Location: http://localhost/manajemen_tugas/dashboard');
                        exit;
                    } catch (Exception $e) {
                        $error = $e->getMessage();
                    }
                }
            }
        }

        $data = [
            'task' => $task,
            'classes' => $this->systemModel->getAllClasses(),
            'categories' => $this->systemModel->getAllCategories(),
            'error' => $error
        ];
        $this->view('dashboard/edit', $data);
    }

    // Dosen/Admin menghapus tugas
    public function delete($id) {
        $task = $this->taskModel->getById($id);
        if ($_SESSION['user']['role'] !== 'admin' && ($_SESSION['user']['role'] !== 'dosen' || $task['lecturer_id'] != $_SESSION['user']['id'])) {
            header('Location: http://localhost/manajemen_tugas/dashboard');
            exit;
        }

        // Hapus file soal fisik di server
        if ($task['file_path'] && file_exists('./uploads/' . $task['file_path'])) {
            unlink('./uploads/' . $task['file_path']);
        }

        // Cari seluruh submission terkait tugas ini untuk menghapus berkas jawaban mahasiswa di server
        $submissions = $this->taskModel->getSubmissionsByTask($id);
        foreach ($submissions as $sub) {
            if ($sub['submittal_file'] && file_exists('./uploads/' . $sub['submittal_file'])) {
                unlink('./uploads/' . $sub['submittal_file']);
            }
        }

        $this->taskModel->delete($id);
        $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Tugas kuliah beserta seluruh berkas pengumpulan mahasiswa berhasil dihapus!'];
        header('Location: http://localhost/manajemen_tugas/dashboard');
        exit;
    }

    // Dosen melihat daftar jawaban mahasiswa (submissions)
    public function submissions($taskId) {
        if ($_SESSION['user']['role'] !== 'dosen') {
            header('Location: http://localhost/manajemen_tugas/dashboard');
            exit;
        }

        $task = $this->taskModel->getById($taskId);
        $submissions = $this->taskModel->getSubmissionsByTask($taskId);

        $this->view('dashboard/submissions', [
            'task' => $task,
            'submissions' => $submissions
        ]);
    }

    // Dosen menginput Nilai & Feedback Umpan Balik
    public function grade($submissionId) {
        if ($_SESSION['user']['role'] !== 'dosen') {
            header('Location: http://localhost/manajemen_tugas/dashboard');
            exit;
        }

        $submission = $this->taskModel->getSubmissionById($submissionId);
        $task = $this->taskModel->getById($submission['task_id']);

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $grade = intval($_POST['grade']);
            $feedback = trim($_POST['feedback']);

            if ($grade < 0 || $grade > 100) {
                $error = "Nilai harus berada di rentang angka 0 hingga 100!";
            } else {
                $this->taskModel->gradeSubmission($submissionId, $grade, $feedback);

                // Kirim notifikasi ke mahasiswa bersangkutan bahwa tugasnya sudah dinilai
                $this->systemModel->createNotification(
                    $submission['user_id'],
                    "Tugas \"" . $task['title'] . "\" Anda telah dinilai oleh Dosen dengan skor: " . $grade . "."
                );

                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Penilaian berkas jawaban mahasiswa berhasil disimpan!'];
                header('Location: http://localhost/manajemen_tugas/dashboard/submissions/' . $task['id']);
                exit;
            }
        }

        $this->view('dashboard/grade', [
            'submission' => $submission,
            'task' => $task,
            'error' => $error
        ]);
    }

    // Dosen membuat pengumuman baru untuk kelas tertentu
    public function create_announcement() {
        if ($_SESSION['user']['role'] !== 'dosen') {
            header('Location: http://localhost/manajemen_tugas/dashboard');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title']);
            $content = trim($_POST['content']);
            $class_id = $_POST['class_id'];

            if (!empty($title) && !empty($content) && !empty($class_id)) {
                $this->systemModel->createAnnouncement($title, $content, $_SESSION['user']['id'], $class_id);

                // Kirim notifikasi otomatis ke semua mahasiswa di kelas tersebut
                $db = new Database(); // <-- Sudah diperbaiki dari Database::getInstance()
                $stmt = $db->prepare("SELECT user_id FROM user_classes WHERE class_id = :class_id");
                $stmt->execute(['class_id' => $class_id]);
                $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($students as $student) {
                    $this->systemModel->createNotification(
                        $student['user_id'], 
                        "Pengumuman Baru di kelas Anda: \"" . $title . "\"."
                    );
                }

                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Pengumuman kelas berhasil diterbitkan!'];
            }
        }
        header('Location: http://localhost/manajemen_tugas/dashboard');
        exit;
    }


    // ==========================================
    // 3. FITUR MAHASISWA (USER): SUBMIT & MANAJEMEN JAWABAN
    // ==========================================

    // Mahasiswa Mengumpulkan Tugas
    public function submit($taskId) {
        if ($_SESSION['user']['role'] !== 'user') {
            header('Location: http://localhost/manajemen_tugas/dashboard');
            exit;
        }

        $task = $this->taskModel->getById($taskId);
        
        // Pengecekan Batas Waktu (Deadline)
        $current_time = new DateTime();
        $deadline_time = new DateTime($task['deadline']);
        
        if ($current_time > $deadline_time) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Gagal mengumpulkan! Batas waktu pengumpulan (deadline) tugas telah berakhir.'];
            header('Location: http://localhost/manajemen_tugas/dashboard');
            exit;
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_FILES['submittal']) && $_FILES['submittal']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['submittal']['tmp_name'];
                $originalName = $_FILES['submittal']['name'];
                $fileSize = $_FILES['submittal']['size'];
                $fileExtension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

                $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf', 'zip'];
                if (!in_array($fileExtension, $allowedExtensions)) {
                    $error = "Format berkas salah! Hanya diizinkan Gambar (JPG/PNG), PDF, atau berkas arsip ZIP.";
                } elseif ($fileSize > 2 * 1024 * 1024) {
                    $error = "Ukuran berkas jawaban maksimal adalah 2MB!";
                } else {
                    $newFileName = 'JAWABAN_' . md5(time() . $originalName) . '.' . $fileExtension;
                    if (move_uploaded_file($fileTmpPath, './uploads/' . $newFileName)) {
                        try {
                            // Hapus berkas fisik jawaban lama jika melakukan Re-upload
                            $oldSubmission = $this->taskModel->getSubmission($taskId, $_SESSION['user']['id']);
                            if ($oldSubmission && file_exists('./uploads/' . $oldSubmission['submittal_file'])) {
                                unlink('./uploads/' . $oldSubmission['submittal_file']);
                            }

                            $this->taskModel->submitAnswer($taskId, $_SESSION['user']['id'], $newFileName);
                            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Berkas jawaban tugas berhasil diunggah!'];
                            header('Location: http://localhost/manajemen_tugas/dashboard');
                            exit;
                        } catch (Exception $e) {
                            $error = $e->getMessage();
                        }
                    } else {
                        $error = "Gagal memindahkan file berkas jawaban ke server.";
                    }
                }
            } else {
                $error = "Harap pilih berkas jawaban yang ingin diunggah!";
            }
        }

        $this->view('dashboard/submit', [
            'task' => $task,
            'error' => $error
        ]);
    }

    // Mahasiswa Menghapus Jawaban (Sebelum Deadline)
    public function delete_answer($taskId) {
        if ($_SESSION['user']['role'] !== 'user') {
            header('Location: http://localhost/manajemen_tugas/dashboard');
            exit;
        }

        $task = $this->taskModel->getById($taskId);
        
        // Proteksi Batas Waktu (Deadline)
        $current_time = new DateTime();
        $deadline_time = new DateTime($task['deadline']);
        
        if ($current_time > $deadline_time) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Tidak dapat menghapus! Pengumpulan sudah dikunci karena melewati batas waktu (deadline).'];
            header('Location: http://localhost/manajemen_tugas/dashboard');
            exit;
        }

        $submission = $this->taskModel->getSubmission($taskId, $_SESSION['user']['id']);

        if ($submission) {
            // Hapus file fisik
            $filePath = './uploads/' . $submission['submittal_file'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            // Hapus dari database
            $this->taskModel->deleteAnswer($taskId, $_SESSION['user']['id']);
            $_SESSION['flash'] = ['type' => 'warning', 'message' => 'Berkas jawaban berhasil dihapus. Harap unggah berkas baru sebelum deadline!'];
        }

        header('Location: http://localhost/manajemen_tugas/dashboard');
        exit;
    }


    // ==========================================
    // 4. FITUR ADMIN: KELOLA PENGGUNA, KELAS, & MATKUL
    // ==========================================

    // Admin membuat pengguna baru
    public function add_user() {
        if ($_SESSION['user']['role'] !== 'admin') {
            header('Location: http://localhost/manajemen_tugas/dashboard');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $password = $_POST['password'];
            $role = $_POST['role'];
            $class_id = isset($_POST['class_id']) ? $_POST['class_id'] : null;

            if (!empty($username) && !empty($password) && !empty($role)) {
                try {
                    $this->userModel->createUser($username, $password, $role);
                    
                    // Jika rolenya mahasiswa (user) dan diatur kelasnya, langsung pasangkan
                    if ($role === 'user' && !empty($class_id)) {
                        $newUser = $this->userModel->getByUsername($username);
                        $this->userModel->assignToClass($newUser['id'], $class_id);
                    }

                    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Pengguna baru berhasil ditambahkan!'];
                } catch (Exception $e) {
                    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Gagal membuat user baru! Username mungkin sudah terdaftar.'];
                }
            }
        }
        header('Location: http://localhost/manajemen_tugas/dashboard');
        exit;
    }

    // Admin menghapus pengguna
    public function delete_user($id) {
        if ($_SESSION['user']['role'] !== 'admin') {
            header('Location: http://localhost/manajemen_tugas/dashboard');
            exit;
        }

        // Hindari menghapus akun sendiri
        if ($id == $_SESSION['user']['id']) {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Aksi ditolak! Anda tidak diperbolehkan menghapus akun Anda sendiri yang sedang aktif.'];
            header('Location: http://localhost/manajemen_tugas/dashboard');
            exit;
        }

        $this->userModel->deleteUser($id);
        $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Pengguna berhasil dihapus dari sistem!'];
        header('Location: http://localhost/manajemen_tugas/dashboard');
        exit;
    }

    // Admin menambahkan kelas baru
    public function add_class() {
        if ($_SESSION['user']['role'] !== 'admin') {
            header('Location: http://localhost/manajemen_tugas/dashboard');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $className = trim($_POST['class_name']);
            if (!empty($className)) {
                try {
                    $this->systemModel->createClass($className);
                    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Kelas akademik baru berhasil ditambahkan!'];
                } catch (Exception $e) {
                    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Gagal menambah kelas! Nama kelas mungkin sudah ada.'];
                }
            }
        }
        header('Location: http://localhost/manajemen_tugas/dashboard');
        exit;
    }

    // Admin menghapus kelas
    public function delete_class($id) {
        if ($_SESSION['user']['role'] !== 'admin') {
            header('Location: http://localhost/manajemen_tugas/dashboard');
            exit;
        }

        $this->systemModel->deleteClass($id);
        $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Kelas akademik berhasil dihapus dari sistem!'];
        header('Location: http://localhost/manajemen_tugas/dashboard');
        exit;
    }

    // Admin menambahkan mata kuliah / kategori baru
    public function add_category() {
        if ($_SESSION['user']['role'] !== 'admin') {
            header('Location: http://localhost/manajemen_tugas/dashboard');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name']);
            if (!empty($name)) {
                try {
                    $this->systemModel->createCategory($name);
                    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Mata kuliah baru berhasil didaftarkan!'];
                } catch (Exception $e) {
                    $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Gagal menambah mata kuliah! Nama mata kuliah mungkin sudah ada.'];
                }
            }
        }
        header('Location: http://localhost/manajemen_tugas/dashboard');
        exit;
    }

    // Admin menghapus mata kuliah
    public function delete_category($id) {
        if ($_SESSION['user']['role'] !== 'admin') {
            header('Location: http://localhost/manajemen_tugas/dashboard');
            exit;
        }

        $this->systemModel->deleteCategory($id);
        $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Mata kuliah berhasil dihapus dari sistem!'];
        header('Location: http://localhost/manajemen_tugas/dashboard');
        exit;
    }


    // ==========================================
    // 5. FITUR GLOBAL: PREVIEW & PROFIL
    // ==========================================

    // Pratinjau File terintegrasi
    public function view_file($fileName) {
        $this->view('dashboard/view_file', ['file' => $fileName]);
    }

    // Ubah data Profil Akun
    public function profile() {
        $user = $this->userModel->getById($_SESSION['user']['id']);
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $password = $_POST['password'];

            if (empty($username)) {
                $error = "Username tidak boleh kosong!";
            } else {
                try {
                    $this->userModel->updateProfile($user['id'], $username, $password ?: null);
                    $_SESSION['user']['username'] = $username; // Update nama di session aktif
                    
                    $_SESSION['flash'] = ['type' => 'success', 'message' => 'Profil akun Anda berhasil diperbarui!'];
                    header('Location: http://localhost/manajemen_tugas/dashboard');
                    exit;
                } catch (Exception $e) {
                    $error = "Gagal memperbarui profil! Username mungkin sudah digunakan orang lain.";
                }
            }
        }

        $this->view('dashboard/profile', ['user' => $user, 'error' => $error]);
    }
}