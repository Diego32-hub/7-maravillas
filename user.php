<?php
// Incluimos la clase de conexión
require_once 'conexion.php';

class User {
    private $db;
    private $table_name = "usuarios";

    public function __construct() {
        $dbConnection = new DBConnection();
        $this->db = $dbConnection->getConnection();
    }

    /**
     * Busca un usuario por su nombre de usuario y verifica la contraseña.
     * @param string $username El valor del campo 'usuario'
     * @param string $password La contraseña sin hashear proporcionada por el usuario
     * @return object|false Retorna el objeto del usuario si la contraseña es correcta, de lo contrario, false.
     */
    public function login($username, $password) {
        // 1. Prepara la consulta usando Prepared Statements para evitar inyecciones SQL
        $query = "SELECT id_usu, usuario, password FROM " . $this->table_name . " WHERE usuario = :username LIMIT 0,1";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        $user = $stmt->fetch();

        // 2. Verifica si se encontró un usuario
        if ($user) {
            // 3. Verifica la contraseña. 
            // ¡IMPORTANTE!: En un sistema real, la contraseña debe estar hasheada
            // y se usaría password_verify($password, $user->password)
            
            // SIMULACIÓN DE VERIFICACIÓN (Reemplaza por password_verify en un sistema real)
            if ($password == $user->password) {
                return $user; // Contraseña correcta
            }
        }

        return false; // Usuario no encontrado o contraseña incorrecta
    }
    
    /**
     * Registra un nuevo usuario en la base de datos.
     * @param string $username El nombre de usuario
     * @param string $password La contraseña (DEBE SER HASHED)
     * @return bool True si el registro fue exitoso, false si falló (ej. usuario ya existe).
     */
    public function register($username, $password) {
        // En un sistema real, aquí se usaría:
        // $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        
        // SIMULACIÓN (No seguro, solo para estructura)
        $hashed_password = $password; 
        
        try {
            $query = "INSERT INTO " . $this->table_name . " (usuario, password) VALUES (:username, :password)";
            $stmt = $this->db->prepare($query);
            
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':password', $hashed_password);
            
            return $stmt->execute();
        } catch (\PDOException $e) {
            // Captura error, probablemente por duplicidad de usuario
            return false;
        }
    }
}
?>