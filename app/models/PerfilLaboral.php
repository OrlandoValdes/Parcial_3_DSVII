<?php

require_once __DIR__ . '/../config/Database.php';

class PerfilLaboral
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAll()
    {
        $sql = "SELECT pl.*,
                       c.nombre,
                       c.apellido,
                       o.nombre AS ocupacion,
                       tp.nombre AS tipo_planilla
                FROM perfiles_laborales pl
                INNER JOIN colaboradores c
                    ON pl.colaborador_id = c.id
                INNER JOIN ocupaciones o
                    ON pl.ocupacion_id = o.id
                INNER JOIN tipos_planilla tp
                    ON pl.tipo_planilla_id = tp.id
                ORDER BY pl.id DESC";

        return $this->db->query($sql)
                        ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert($data)
    {
        $sql = "INSERT INTO perfiles_laborales
                (
                    colaborador_id,
                    ocupacion_id,
                    tipo_planilla_id,
                    salario,
                    fecha_inicio,
                    fecha_fin,
                    cargo_activo,
                    empleado_activo,
                    motivo_baja,
                    firma_hash
                )
                VALUES
                (?,?,?,?,?,?,?,?,?,?)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            $data['colaborador_id'],
            $data['ocupacion_id'],
            $data['tipo_planilla_id'],
            $data['salario'],
            $data['fecha_inicio'],
            $data['fecha_fin'],
            $data['cargo_activo'],
            $data['empleado_activo'],
            $data['motivo_baja'],
            $data['firma_hash']
        ]);
    }

    public function desactivarCargosAnteriores($colaboradorId)
    {
        $stmt = $this->db->prepare(
            "UPDATE perfiles_laborales
             SET cargo_activo = 0
             WHERE colaborador_id = ?"
        );

        return $stmt->execute([$colaboradorId]);
    }

    public function darDeBaja($id, $motivo)
    {
        $stmt = $this->db->prepare(
            "UPDATE perfiles_laborales
             SET empleado_activo = 0,
                 cargo_activo = 0,
                 fecha_fin = CURDATE(),
                 motivo_baja = ?
             WHERE id = ?"
        );

        return $stmt->execute([
            $motivo,
            $id
        ]);
    }

    public function reporteGeneral()
    {
        $sql = "SELECT
                    pl.*,
                    c.nombre,
                    c.apellido,
                    o.nombre AS ocupacion,
                    tp.nombre AS tipo_planilla
                FROM perfiles_laborales pl
                INNER JOIN colaboradores c
                    ON pl.colaborador_id = c.id
                INNER JOIN ocupaciones o
                    ON pl.ocupacion_id = o.id
                INNER JOIN tipos_planilla tp
                    ON pl.tipo_planilla_id = tp.id";

        return $this->db->query($sql)
                        ->fetchAll(PDO::FETCH_ASSOC);
    }
}