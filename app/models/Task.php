<?php

class Task {
    private $db;

   public function __construct() {
        $this->db = new Database();
    }

    // Dosen membuat tugas baru untuk kelas tertentu
    public function create($data) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO tasks (title, description, category_id, class_id, lecturer_id, file_path, deadline) 
                VALUES (:title, :description, :category_id, :class_id, :lecturer_id, :file_path, :deadline)
            ");
            return $stmt->execute([
                'title' => $data['title'],
                'description' => $data['description'],
                'category_id' => $data['category_id'],
                'class_id' => $data['class_id'],
                'lecturer_id' => $data['lecturer_id'],
                'file_path' => $data['file_path'],
                'deadline' => $data['deadline']
            ]);
        } catch (PDOException $e) {
            throw new Exception("Gagal membuat tugas baru: " . $e->getMessage());
        }
    }

    // Mendapatkan detail satu tugas berdasarkan ID
    public function getById($id) {
        $stmt = $this->db->prepare("
            SELECT t.*, c.name as category_name, cl.class_name, u.username as lecturer_name 
            FROM tasks t
            JOIN categories c ON t.category_id = c.id
            JOIN classes cl ON t.class_id = cl.id
            JOIN users u ON t.lecturer_id = u.id
            WHERE t.id = :id
        ");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Mendapatkan tugas berdasarkan kelas (untuk tampilan Mahasiswa)
    public function getTasksByClass($classId, $userId) {
        // Melakukan LEFT JOIN ke submissions untuk tahu apakah mahasiswa ini sudah mengumpulkan atau belum
        $stmt = $this->db->prepare("
            SELECT t.*, c.name as category_name, u.username as lecturer_name,
                   s.submittal_file, s.submitted_at, s.grade, s.feedback
            FROM tasks t
            JOIN categories c ON t.category_id = c.id
            JOIN users u ON t.lecturer_id = u.id
            LEFT JOIN submissions s ON t.id = s.task_id AND s.user_id = :user_id
            WHERE t.class_id = :class_id
            ORDER BY t.deadline ASC
        ");
        $stmt->execute(['class_id' => $classId, 'user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mendapatkan semua tugas yang dibuat oleh dosen tertentu
    public function getTasksByLecturer($lecturerId) {
        $stmt = $this->db->prepare("
            SELECT t.*, c.name as category_name, cl.class_name 
            FROM tasks t
            JOIN categories c ON t.category_id = c.id
            JOIN classes cl ON t.class_id = cl.id
            WHERE t.lecturer_id = :lecturer_id
            ORDER BY t.id DESC
        ");
        $stmt->execute(['lecturer_id' => $lecturerId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mendapatkan seluruh tugas yang ada di sistem (untuk Admin)
    public function getAllTasks() {
        $stmt = $this->db->query("
            SELECT t.*, c.name as category_name, cl.class_name, u.username as lecturer_name
            FROM tasks t
            JOIN categories c ON t.category_id = c.id
            JOIN classes cl ON t.class_id = cl.id
            JOIN users u ON t.lecturer_id = u.id
            ORDER BY t.id DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Dosen mengedit detail tugas
    public function update($id, $data) {
        try {
            $stmt = $this->db->prepare("
                UPDATE tasks 
                SET title = :title, description = :description, category_id = :category_id, 
                    class_id = :class_id, file_path = :file_path, deadline = :deadline 
                WHERE id = :id
            ");
            return $stmt->execute([
                'title' => $data['title'],
                'description' => $data['description'],
                'category_id' => $data['category_id'],
                'class_id' => $data['class_id'],
                'file_path' => $data['file_path'],
                'deadline' => $data['deadline'],
                'id' => $id
            ]);
        } catch (PDOException $e) {
            throw new Exception("Gagal memperbarui tugas: " . $e->getMessage());
        }
    }

    // Dosen atau Admin menghapus tugas
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM tasks WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // === SISTEM SUBMISSIONS (PENGUMPULAN TUGAS) ===

    // Mahasiswa mengumpulkan jawaban (atau Re-upload)
    public function submitAnswer($taskId, $userId, $fileName) {
        try {
            // Cek apakah mahasiswa tersebut sudah mengumpulkan sebelumnya
            $stmtCheck = $this->db->prepare("SELECT id FROM submissions WHERE task_id = :task_id AND user_id = :user_id");
            $stmtCheck->execute(['task_id' => $taskId, 'user_id' => $userId]);
            $exists = $stmtCheck->fetch();

            if ($exists) {
                // Re-upload: Update file jawaban yang sudah ada
                $stmt = $this->db->prepare("
                    UPDATE submissions 
                    SET submittal_file = :submittal_file, submitted_at = CURRENT_TIMESTAMP() 
                    WHERE task_id = :task_id AND user_id = :user_id
                ");
            } else {
                // Kumpul Baru: Insert data baru
                $stmt = $this->db->prepare("
                    INSERT INTO submissions (task_id, user_id, submittal_file) 
                    VALUES (:task_id, :user_id, :submittal_file)
                ");
            }

            return $stmt->execute([
                'task_id' => $taskId,
                'user_id' => $userId,
                'submittal_file' => $fileName
            ]);
        } catch (PDOException $e) {
            throw new Exception("Gagal menyimpan jawaban: " . $e->getMessage());
        }
    }

    // Mengambil data jawaban mahasiswa untuk tugas tertentu
    public function getSubmission($taskId, $userId) {
        $stmt = $this->db->prepare("SELECT * FROM submissions WHERE task_id = :task_id AND user_id = :user_id");
        $stmt->execute(['task_id' => $taskId, 'user_id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Dosen melihat semua daftar jawaban mahasiswa pada tugas tertentu
    public function getSubmissionsByTask($taskId) {
        $stmt = $this->db->prepare("
            SELECT s.*, u.username as student_name 
            FROM submissions s
            JOIN users u ON s.user_id = u.id
            WHERE s.task_id = :task_id
            ORDER BY s.submitted_at DESC
        ");
        $stmt->execute(['task_id' => $taskId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mahasiswa menghapus file jawabannya sendiri (sebelum deadline)
    public function deleteAnswer($taskId, $userId) {
        $stmt = $this->db->prepare("DELETE FROM submissions WHERE task_id = :task_id AND user_id = :user_id");
        return $stmt->execute(['task_id' => $taskId, 'user_id' => $userId]);
    }

    // Dosen memberikan Nilai dan Feedback
    public function gradeSubmission($submissionId, $grade, $feedback) {
        $stmt = $this->db->prepare("
            UPDATE submissions 
            SET grade = :grade, feedback = :feedback 
            WHERE id = :id
        ");
        return $stmt->execute([
            'grade' => $grade,
            'feedback' => $feedback,
            'id' => $submissionId
        ]);
    }

    // Mengambil detail submission berdasarkan ID submission itu sendiri
    public function getSubmissionById($id) {
        $stmt = $this->db->prepare("SELECT * FROM submissions WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}