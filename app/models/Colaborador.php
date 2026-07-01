<?php

require_once __DIR__ . '/../config/Database.php';

class Colaborador
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAll()
    {
        $sql = "SELECT c.*,
                       n.nombre AS nacionalidad,
                       r.nombre AS ruta
                FROM colaboradores c
                INNER JOIN nacionalidades n
                    ON c.nacionalidad_id = n.id
                INNER JOIN rutas r
                    ON c.ruta_id = r.id
                ORDER BY c.id DESC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM colaboradores WHERE id=?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insert($data)
    {
        $sql = "INSERT INTO colaboradores
                (
                    identidad,
                    nombre,
                    apellido,
                    edad,
                    tipo_sangre,
                    sexo,
                    nacionalidad_id,
                    ruta_id,
                    correo,
                    celular
                )
                VALUES
                (?,?,?,?,?,?,?,?,?,?)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $data['identidad'],
            $data['nombre'],
            $data['apellido'],
            $data['edad'],
            $data['tipo_sangre'],
            $data['sexo'],
            $data['nacionalidad_id'],
            $data['ruta_id'],
            $data['correo'],
            $data['celular']
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE colaboradores
                SET
                    identidad=?,
                    nombre=?,
                    apellido=?,
                    edad=?,
                    tipo_sangre=?,
                    sexo=?,
                    nacionalidad_id=?,
                    ruta_id=?,
                    correo=?,
                    celular=?
                WHERE id=?";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $data['identidad'],
            $data['nombre'],
            $data['apellido'],
            $data['edad'],
            $data['tipo_sangre'],
            $data['sexo'],
            $data['nacionalidad_id'],
            $data['ruta_id'],
            $data['correo'],
            $data['celular'],
            $id
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare(
            "DELETE FROM colaboradores WHERE id=?"
        );

        return $stmt->execute([$id]);
    }
}