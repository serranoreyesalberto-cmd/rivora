<?php
    require_once __DIR__ . '/../config/Database.php';

    class Usuario {
        private $db;

        public function __construct() {
            $this->db = Database::conectar();
        }

        public function buscarPorEmail($email) {
            $sql = "SELECT * FROM usuarios WHERE email = :email LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':email' => $email]);
            return $stmt->fetch();
        }

        public function obtenerArbitros() {
            $sql = "SELECT id_usuario, nombre, apellidos FROM usuarios WHERE rol = 'ARBITRO' ORDER BY nombre ASC";
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll();
        }
    

    public function crear($nombre, $apellidos, $email, $password, $telefono, $rol = 'DELEGADO') {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (nombre, apellidos, email, password, telefono, rol) VALUES (:nombre, :apellidos, :email, :password, :telefono, :rol)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre' => $nombre,
            ':apellidos' => $apellidos,
            ':email' => $email,
            ':password' => $hashedPassword,
            ':telefono' => $telefono,
            ':rol' => $rol
        ]);
    }

    }