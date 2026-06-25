<?php 
include 'Config/db.php'; // Carga tu conexión que declara el objeto $pdo
include 'includes/header.php'; 

$mensaje_status = "";

// Lógica segura con PDO para procesar el formulario cuando se envía
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Limpiamos los espacios en blanco
    $correo = !empty($_POST['correo']) ? trim($_POST['correo']) : NULL;
    $titulo = trim($_POST['titulo']);
    $descripcion = trim($_POST['descripcion']);

    if (!empty($titulo) && !empty($descripcion)) {
        try {
            // Preparamos la consulta usando la variable $pdo de tu db.php
            $sql_insert = "INSERT INTO sugerencias (correo, titulo, descripcion) VALUES (:correo, :titulo, :descripcion)";
            $stmt = $pdo->prepare($sql_insert);
            
            // Ejecutamos pasando los parámetros de forma segura
            $stmt->execute([
                ':correo'      => $correo,
                ':titulo'      => $titulo,
                ':descripcion' => $descripcion
            ]);

            $mensaje_status = "<p class='bg-green-100 text-green-800 p-4 rounded-xl text-center text-base font-bold shadow-sm border border-green-200'>¡Sugerencia guardada con éxito en la base de datos!</p>";
        } catch (PDOException $e) {
            // Si algo truena en la BD, lo cachamos aquí para que no rompa la pantalla
            $mensaje_status = "<p class='bg-red-100 text-red-800 p-4 rounded-xl text-center text-base font-bold shadow-sm border border-red-200'>Error al guardar en la base de datos.</p>";
        }
    }
}
?>

<section class="py-16 max-w-3xl mx-auto px-4 sm:px-6">
    <?php echo $mensaje_status; ?>

    <div class="bg-white rounded-3xl shadow-xl border border-nuvilaHueso overflow-hidden mt-4">
        
        <div class="bg-gradient-to-r from-nuvilaVerdeOscuro to-nuvilaVerde p-10 text-white">
            <h2 class="font-serif text-3xl md:text-4xl font-bold tracking-tight">Buzón de Sugerencias</h2>
            <p class="text-base text-nuvilaCrema/90 mt-2 font-medium">Tu opinión nos ayuda a mejorar. Cuéntanos qué podemos hacer mejor.</p>
        </div>

        <form action="buzon.php" method="POST" class="p-8 space-y-6 text-base">
            <div class="grid md:grid-cols-2 gap-6">
                <div class="space-y-1.5">
                    <label class="font-bold text-nuvilaVerdeOscuro tracking-wide block">Correo Electrónico</label>
                    <input type="email" name="correo" placeholder="Tu correo (opcional)" 
                           class="w-full p-3.5 rounded-xl border border-gray-300 bg-nuvilaCrema/20 text-gray-800 font-medium placeholder-gray-400 focus:outline-none focus:border-nuvilaVerde focus:ring-1 focus:ring-nuvilaVerde text-base transition">
                </div>
                <div class="space-y-1.5">
                    <label class="font-bold text-nuvilaVerdeOscuro tracking-wide block">Asunto / Título</label>
                    <input type="text" name="titulo" required placeholder="Título de tu sugerencia" 
                           class="w-full p-3.5 rounded-xl border border-gray-300 bg-nuvilaCrema/20 text-gray-800 font-medium placeholder-gray-400 focus:outline-none focus:border-nuvilaVerde focus:ring-1 focus:ring-nuvilaVerde text-base transition">
                </div>
            </div>
            <div class="space-y-1.5">
                <label class="font-bold text-nuvilaVerdeOscuro tracking-wide block">Descripción de la Sugerencia</label>
                <textarea name="descripcion" required rows="6" placeholder="Escribe detalladamente tu comentario aquí..." 
                          class="w-full p-3.5 rounded-xl border border-gray-300 bg-nuvilaCrema/20 text-gray-800 font-medium placeholder-gray-400 focus:outline-none focus:border-nuvilaVerde focus:ring-1 focus:ring-nuvilaVerde text-base transition"></textarea>
            </div>

            <div class="flex flex-col sm:flex-row justify-between items-center pt-3 gap-4 border-t border-gray-100">
                <span class="text-gray-700 text-sm font-medium">Puedes dejar tu correo si deseas seguimiento.</span>
                <div class="flex gap-3 w-full sm:w-auto">
                    <button type="reset" 
                            class="w-1/2 sm:w-auto px-6 py-3 rounded-xl border-2 border-gray-300 text-gray-700 bg-white hover:bg-gray-50 font-bold text-base transition-colors duration-200">
                        Limpiar
                    </button>
                    <button type="submit" 
                            class="w-1/2 sm:w-auto px-6 py-3 rounded-xl bg-nuvilaVerde hover:bg-nuvilaVerdeOscuro text-white font-bold text-base transition-all duration-200 shadow-md hover:shadow-lg">
                        Enviar Sugerencia
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>