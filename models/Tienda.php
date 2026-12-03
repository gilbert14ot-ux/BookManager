<?php

require_once __DIR__ . '/../config/database.php';

class Tienda
{
    private $conn;
    private $tabla = "tiendas";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->conectar();
    }

    // Obtiene todas las tiendas //
    public function obtenerTodas()
    {
        $sql = "SELECT * FROM " . $this->tabla . " ORDER BY id_tienda";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Obtiene una tienda por su ID //
    public function obtenerUna($id)
    {
        $sql = "SELECT * FROM " . $this->tabla .
               " WHERE id_tienda = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch();
    }

    // Crea una tienda //
    public function crear($datos)
    {
        $sql = "INSERT INTO " . $this->tabla . "
                (id_tienda, nombre_tienda, direcc_tienda,
                ciudad, estado, pais, cod_postal, terminos)
                VALUES
                (:id, :nombre, :direccion, :ciudad,
                :estado, :pais, :postal, :terminos)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $datos['id_tienda'],
            ':nombre' => $datos['nombre_tienda'],
            ':direccion' => $datos['direcc_tienda'],
            ':ciudad' => $datos['ciudad'],
            ':estado' => $datos['estado'],
            ':pais' => $datos['pais'],
            ':postal' => $datos['cod_postal'],
            ':terminos' => $datos['terminos']
        ]);
    }

    // Actualiza una tienda //
    public function actualizar($id, $datos)
    {
        $sql = "UPDATE " . $this->tabla . " SET
                nombre_tienda = :nombre,
                direcc_tienda = :direccion,
                ciudad = :ciudad,
                estado = :estado,
                pais = :pais,
                cod_postal = :postal,
                terminos = :terminos
                WHERE id_tienda = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':nombre' => $datos['nombre_tienda'],
            ':direccion' => $datos['direcc_tienda'],
            ':ciudad' => $datos['ciudad'],
            ':estado' => $datos['estado'],
            ':pais' => $datos['pais'],
            ':postal' => $datos['cod_postal'],
            ':terminos' => $datos['terminos']
        ]);
    }

    // Elimina una tienda // 
    public function eliminar($id)
    {
        $sql = "DELETE FROM " . $this->tabla .
               " WHERE id_tienda = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }
}
