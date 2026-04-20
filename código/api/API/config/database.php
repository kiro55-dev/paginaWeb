<?php
class Database {
    private $host = "https://clubtaekwondoroquetas.endinahosting.com/";  // Cambiar si es distinto
    private $user = "ire912@inlumine.ual.es";
    private $pass = "PaginaWeb55@";
    private $db_name = "mydb";
    private $conn;

    public function connect() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db_name);
        if ($this->conn->connect_error) {
            die(json_encode(["error" => "Error al conectar a la base de datos"]));
        }
        $this->conn->set_charset("utf8mb4");
        return $this->conn;
    }
}
