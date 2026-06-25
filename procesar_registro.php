<?php
// Iniciamos la sesión por si queremos loguear al usuario automáticamente más adelante
session_start();

// Importamos la conexión segura a la base de datos
require_once 'config/db.php';

// Validamos que los datos vengan estrictamente por el método POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Limpiamos los espacios en blanco que el usuario meta por error
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $password = $_POST['password'];

    // Validación básica en el backend (por si se saltan los requeridos del HTML)
    if (empty($nombre) || empty($correo) || empty($password)) {
        header('Location: registro.php?error=campos_vacios');
        exit;
    }

    try {
        // 1. Verificar si el correo ya existe en la base de datos (Regla UNIQUE)
        $sql_check = "SELECT id FROM usuarios WHERE correo = :correo LIMIT 1";
        $stmt_check = $pdo->prepare($sql_check);
        $stmt_check->execute([':correo' => $correo]);
        
        if ($stmt_check->fetch()) {
            // Si encuentra un registro, lo regresamos al formulario con alerta
            header('Location: registro.php?error=correo_existe');
            exit;
        }

        // 2. Encriptar la contraseña de forma segura (BCRYPT)
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // 3. Insertar el nuevo usuario en la base de datos con rol de 'cliente'
        $sql_insert = "INSERT INTO usuarios (nombre, correo, password, rol) VALUES (:nombre, :correo, :password, 'cliente')";
        $stmt_insert = $pdo->prepare($sql_insert);
        
        $stmt_insert->execute([
            ':nombre'   => $nombre,
            ':correo'   => $correo,
            ':password' => $password_hash
        ]);

        // Si todo sale chido, lo mandamos al login con un mensaje de éxito
        header('Location: login.php?registro=exito');
        exit;

    } catch (PDOException $e) {
        // Si hay un fallo de base de datos o de PDO, lo cachamos aquí y regresamos error genérico
        header('Location: registro.php?error=db_error');
        exit;
    }

} else {
    // Si alguien intenta entrar escribiendo la URL directa en el navegador, lo botamos al registro
    header('Location: registro.php');
    exit;
}