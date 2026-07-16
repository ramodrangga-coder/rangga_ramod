<?php

class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db_name = "db_manajemen_tugas";

    private $dbh;
    private $stmt;
    private $error;

    public function __construct() {
        // Set DSN
        $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->db_name;
        $options = [
            PDO::ATTR_PERSISTENT => true,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ];

        // Buat Instance PDO
        try {
            $this->dbh = new PDO($dsn, $this->user, $this->pass, $options);
        } catch (PDOException $e) {
            $this->error = $e->getMessage();
            die("Koneksi Database Gagal: " . $this->error);
        }
    }

    // Fungsi prepare agar model baru bisa memanggil $this->db->prepare()
    public function prepare($sql) {
        return $this->dbh->prepare($sql);
    }

    // Fungsi query agar model baru bisa memanggil $this->db->query()
    public function query($sql) {
        return $this->dbh->query($sql);
    }
}