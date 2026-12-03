<?php

require_once __DIR__ . '/../config/database.php';

class Titulo
{
    private $conn;
    private $tabla = "titulos";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->conectar();
    }

    // Obtiene todos los títulos // 
    public function obtenerTodos()
    {
        $sql = "SELECT t.*, p.nombre_pub
                FROM " . $this->tabla . " t
                LEFT JOIN publicadores p
                ON t.id_pub = p.id_pub
                ORDER BY t.id_titulo";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Obtiene un título por su ID //
    public function obtenerUna($id)
    {
        $sql = "SELECT * FROM " . $this->tabla . " WHERE id_titulo = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(':id', $id);

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obtiene todos los publicadores //
    public function obtenerPublicadores()
    {
        $sql = "SELECT * FROM publicadores ORDER BY nombre_pub";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Crea un título //
    public function crear($datos)
    {
        $sql = "INSERT INTO " . $this->tabla . "
                (id_titulo, titulo, tipo, id_pub, precio,
                avance, total_ventas, notas, fecha_pub, contrato)
                VALUES
                (:id, :titulo, :tipo, :id_pub, :precio,
                :avance, :ventas, :notas, :fecha, :contrato)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $datos['id_titulo'],
            ':titulo' => $datos['titulo'],
            ':tipo' => $datos['tipo'],
            ':id_pub' => $datos['id_pub'],
            ':precio' => $datos['precio'],
            ':avance' => $datos['avance'],
            ':ventas' => $datos['total_ventas'],
            ':notas' => $datos['notas'],
            ':fecha' => $datos['fecha_pub'],
            ':contrato' => $datos['contrato']
        ]);
    }

    // Actualiza un título //
    public function actualizar($id, $datos)
    {
        $sql = "UPDATE " . $this->tabla . " SET
                titulo = :titulo,
                tipo = :tipo,
                id_pub = :id_pub,
                precio = :precio,
                avance = :avance,
                total_ventas = :ventas,
                notas = :notas,
                fecha_pub = :fecha,
                contrato = :contrato
                WHERE id_titulo = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':titulo' => $datos['titulo'],
            ':tipo' => $datos['tipo'],
            ':id_pub' => $datos['id_pub'],
            ':precio' => $datos['precio'],
            ':avance' => $datos['avance'],
            ':ventas' => $datos['total_ventas'],
            ':notas' => $datos['notas'],
            ':fecha' => $datos['fecha_pub'],
            ':contrato' => $datos['contrato']
        ]);
    }

    // Elimina un título // 
    public function eliminar($id)
    {
        $sql = "DELETE FROM " . $this->tabla . "
                WHERE id_titulo = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }
}
