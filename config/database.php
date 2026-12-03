<?php

class Database
{
    private $host = "sql212.infinityfree.com";
    private $db_name = "if0_43605990_dblibreria";
    private $username = "if0_43605990";
    private $password = "FZSCtBiB6MG";

    public function conectar()
    {
        try {
            $conexion = new PDO(
                "mysql:host=" . $this->host .
                ";dbname=" . $this->db_name .
                ";charset=utf8mb4",
                $this->username,
                $this->password
            );

            $conexion->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $conexion->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

            $conexion->setAttribute(
                PDO::ATTR_EMULATE_PREPARES,
                false
            );

            return $conexion;

        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
}
