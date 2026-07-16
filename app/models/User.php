<?php

class User {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // Mendapatkan user berdasarkan username untuk login
    public function getByUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->execute(['username' => $username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
   
    // Fungsi alias untuk mendukung AuthController lama
public function getUserByUsername($username) {
    return $this->getByUsername($username);
}

    // Mendapatkan user berdasarkan ID
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Mendapatkan kelas dari mahasiswa (user) tertentu
    public function getUserClass($userId) {
        $stmt = $this->db->prepare("
            SELECT c.* FROM classes c
            JOIN user_classes uc ON c.id = uc.class_id
            WHERE uc.user_id = :user_id
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update profil user
    public function updateProfile($id, $username, $password = null) {
        if ($password) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->db->prepare("UPDATE users SET username = :username, password = :password WHERE id = :id");
            return $stmt->execute(['username' => $username, 'password' => $hashedPassword, 'id' => $id]);
        } else {
            $stmt = $this->db->prepare("UPDATE users SET username = :username WHERE id = :id");
            return $stmt->execute(['username' => $username, 'id' => $id]);
        }
    }

    // === FITUR KHUSUS ADMIN: KELOLA PENGGUNA ===
    public function getAllUsers() {
        $stmt = $this->db->query("SELECT * FROM users ORDER BY role ASC, username ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createUser($username, $password, $role) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO users (username, password, role) VALUES (:username, :password, :role)");
        return $stmt->execute([
            'username' => $username,
            'password' => $hashedPassword,
            'role' => $role
        ]);
    }

    public function deleteUser($id) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // Menghubungkan mahasiswa ke kelas tertentu
    public function assignToClass($userId, $classId) {
        // Hapus relasi lama jika ada (1 mahasiswa hanya boleh memiliki 1 kelas dalam skema ini)
        $stmtDelete = $this->db->prepare("DELETE FROM user_classes WHERE user_id = :user_id");
        $stmtDelete->execute(['user_id' => $userId]);

        $stmtInsert = $this->db->prepare("INSERT INTO user_classes (user_id, class_id) VALUES (:user_id, :class_id)");
        return $stmtInsert->execute(['user_id' => $userId, 'class_id' => $classId]);
    }
}