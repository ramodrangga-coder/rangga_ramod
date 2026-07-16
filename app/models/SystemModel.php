<?php

class SystemModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // === KELOLA KELAS (ADMIN) ===
    public function getAllClasses() {
        $stmt = $this->db->query("SELECT * FROM classes ORDER BY class_name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createClass($className) {
        $stmt = $this->db->prepare("INSERT INTO classes (class_name) VALUES (:class_name)");
        return $stmt->execute(['class_name' => $className]);
    }

    public function deleteClass($id) {
        $stmt = $this->db->prepare("DELETE FROM classes WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // === KELOLA MATA KULIAH / KATEGORI (ADMIN) ===
    public function getAllCategories() {
        $stmt = $this->db->query("SELECT * FROM categories ORDER BY name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createCategory($name) {
        $stmt = $this->db->prepare("INSERT INTO categories (name) VALUES (:name)");
        return $stmt->execute(['name' => $name]);
    }

    public function deleteCategory($id) {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // === FITUR PENGUMUMAN (DOSEN) ===
    public function createAnnouncement($title, $content, $lecturerId, $classId) {
        $stmt = $this->db->prepare("
            INSERT INTO announcements (title, content, lecturer_id, class_id) 
            VALUES (:title, :content, :lecturer_id, :class_id)
        ");
        return $stmt->execute([
            'title' => $title,
            'content' => $content,
            'lecturer_id' => $lecturerId,
            'class_id' => $classId
        ]);
    }

    // Mengambil pengumuman untuk kelas mahasiswa tertentu
    public function getAnnouncementsByClass($classId) {
        $stmt = $this->db->prepare("
            SELECT a.*, u.username as lecturer_name 
            FROM announcements a
            JOIN users u ON a.lecturer_id = u.id
            WHERE a.class_id = :class_id
            ORDER BY a.created_at DESC
        ");
        $stmt->execute(['class_id' => $classId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // === FITUR NOTIFIKASI (UNTUK MAHASISWA) ===
    public function createNotification($userId, $message) {
        $stmt = $this->db->prepare("INSERT INTO notifications (user_id, message) VALUES (:user_id, :message)");
        return $stmt->execute(['user_id' => $userId, 'message' => $message]);
    }

    public function getNotificationsByUser($userId) {
        $stmt = $this->db->prepare("SELECT * FROM notifications WHERE user_id = :user_id ORDER BY created_at DESC LIMIT 15");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function markNotificationsAsRead($userId) {
        $stmt = $this->db->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = :user_id");
        return $stmt->execute(['user_id' => $userId]);
    }

    // === SISTEM LAPORAN GLOBAL (ADMIN & DOSEN) ===
    public function getGlobalReport() {
        $stmt = $this->db->query("
            SELECT 
                (SELECT COUNT(*) FROM users WHERE role = 'user') as total_mahasiswa,
                (SELECT COUNT(*) FROM users WHERE role = 'dosen') as total_dosen,
                (SELECT COUNT(*) FROM tasks) as total_tugas,
                (SELECT COUNT(*) FROM submissions) as total_pengumpulan,
                (SELECT ROUND(AVG(grade), 1) FROM submissions WHERE grade IS NOT NULL) as rata_rata_nilai
        ");
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}