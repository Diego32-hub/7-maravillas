<?php

class DBConnection {
    private $host = 'localhost';  // Típicamente 'localhost' si usas XAMPP/WAMP
    private $dbname = 'inicio_sesion'; // Nombre de tu base de datos
    private $user = 'root';        // Usuario por defecto en entornos locales
    private $pass = '';            // Contraseña por defecto en XAMPP (vacía)
    private $conn;

    // Constructor: Intenta conectar a la base de datos
    public function __construct() {
        $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
        $options = [
            // Activar excepciones en caso de error
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            // Deshabilitar prepared statements emulados (mejor rendimiento y seguridad)
            PDO::ATTR_EMULATE_PREPARES   => false,
            // Establecer el modo de fetch por defecto a objetos
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ 
        ];

        try {
            $this->conn = new PDO($dsn, $this->user, $this->pass, $options);
        } catch (\PDOException $e) {
            // Si la conexión falla, muestra un error y detiene la ejecución
            die("Error de conexión a la base de datos: " . $e->getMessage());
        }
    }

    // Método para obtener el objeto de conexión PDO
    public function getConnection() {
        return $this->conn;
    }
}

// Ejemplo de uso (Descomentar para probar la conexión):
/*
$db = new DBConnection();
if ($db->getConnection()) {
    echo "¡Conexión a la base de datos 'inicio_sesion' exitosa!";
}
*/
?>