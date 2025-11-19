<?php

// MODELO DE USUARIO CON PDO
// El modelo de usuarios realiza todos los accesos a la base de datos para trabajar con la tabla usuarios.

class Usuario
{
    private $db;

    // Constructor. Habilita la conexión con la base de datos.
    public function __construct()
    {
        $dsn = "mysql:host=mariadb;dbname=pruebas;charset=utf8mb4";
        $usuario = "user";
        $clave = "1234";

        try {
            $this->db = new PDO($dsn, $usuario, $clave);
        } catch (PDOException $e) {
            die("Error en la conexión: " . $e->getMessage());
        }
    }

    // Obtiene todos los usuarios
    public function getAll()
    {
        $sql = "SELECT * FROM usuarios
                ORDER BY usuarios.id";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // Obtiene un usuario por su ID
    public function get($id)
    {
        $sql = "SELECT * FROM usuarios WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([":id" => $id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // Devuelve el último id asignado en la tabla usuarios
    public function getMaxId()
    {
        $sql = "SELECT MAX(id) AS ultimoIdUsuario FROM usuarios";
        $stmt = $this->db->query($sql);
        return $stmt->fetch(PDO::FETCH_OBJ)->ultimoIdUsuario;
    }

    // Inserta un usuario
    public function insert($nombre, $email, $password)
    {
        $sql = "INSERT INTO usuarios (nombre, email, password)
                VALUES (:nombre, :email, :password)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ":nombre"    => $nombre,
            ":email"     => $email,
            ":password"  => $password
        ]);
        return $stmt->rowCount();
    }


    // Actualiza un usuario
    public function update($id, $nombre, $email, $password)
    {
        $sql = "UPDATE usuarios SET
                    nombre = :nombre,
                    email = :email,
                    password = :password
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ":nombre"    => $nombre,
            ":email"     => $email,
            ":password"  => $password,
            ":id"        => $id
        ]);
        return $stmt->rowCount();
    }


    // Elimina un usuario
    public function delete($id)
    {
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([":id" => $id]);
        return $stmt->rowCount();
    }

    // Busca un texto en la tabla
    public function search($textoBusqueda)
    {
        $sql = "SELECT * FROM usuarios
                WHERE usuarios.nombre LIKE :texto
                   OR usuarios.email LIKE :texto
                ORDER BY usuarios.nombre";
        $stmt = $this->db->prepare($sql);
        $param = "%" . $textoBusqueda . "%";
        $stmt->execute([":texto" => $param]);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}