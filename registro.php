<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuvila - Crear Cuenta</title>
    
    <link rel="icon" type="image/jpeg" href="assets/css/img/nuvila.jpeg">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        nuvilaVerde: '#5B7053',
                        nuvilaVerdeOscuro: '#3D4A37',
                        nuvilaCrema: '#F4F2EB',
                        nuvilaHueso: '#EAE6DC',
                    },
                    fontFamily: {
                        serif: ['Playfair Display', 'serif'],
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-nuvilaCrema font-sans antialiased min-h-screen flex items-center justify-center p-4">

    <div class="bg-white p-8 rounded-3xl border border-nuvilaHueso shadow-xl max-w-md w-full space-y-6 relative overflow-hidden">
        
        <a href="login.php" class="absolute top-4 left-4 text-gray-400 hover:text-nuvilaVerde transition text-sm flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i> Iniciar Sesión
        </a>

        <div class="text-center pt-4">
            <div class="flex justify-center items-center gap-2 mb-2">
                <img src="assets/css/img/ellogo.png" alt="Logo Nuvila" class="h-10 w-auto object-contain">
                <span class="font-serif text-2xl font-bold tracking-wider text-nuvilaVerde">NUVILA</span>
            </div>
            <p class="text-xs text-gray-500">Únete a nuestra comunidad y consume de forma responsable</p>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <?php if ($_GET['error'] == 'correo_existe'): ?>
                <div class="bg-amber-50 border border-amber-200 text-amber-700 px-4 py-3 rounded-xl text-xs flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                    <span>Este correo ya está registrado. Intenta iniciar sesión.</span>
                </div>
            <?php elseif ($_GET['error'] == 'campos_vacios'): ?>
                <div class="bg-amber-50 border border-amber-200 text-amber-700 px-4 py-3 rounded-xl text-xs flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-sm"></i>
                    <span>Por favor, rellena todos los campos del formulario.</span>
                </div>
            <?php else: ?>
                <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-xs flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation text-sm"></i>
                    <span>Hubo un error al crear tu cuenta. Inténtalo de nuevo.</span>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <form action="procesar_registro.php" method="POST" class="space-y-4">
            
            <div class="space-y-1.5">
                <label for="nombre" class="text-xs font-semibold text-nuvilaVerdeOscuro tracking-wide block">Nombre Completo</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400 pointer-events-none text-sm">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <input type="text" id="nombre" name="nombre" required 
                           class="w-full bg-nuvilaCrema/40 border border-nuvilaHueso rounded-xl py-3 pl-10 pr-4 text-xs focus:outline-none focus:border-nuvilaVerde focus:ring-1 focus:ring-nuvilaVerde transition" 
                           placeholder="Tu nombre y apellido">
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="correo" class="text-xs font-semibold text-nuvilaVerdeOscuro tracking-wide block">Correo Electrónico</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400 pointer-events-none text-sm">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input type="email" id="correo" name="correo" required 
                           class="w-full bg-nuvilaCrema/40 border border-nuvilaHueso rounded-xl py-3 pl-10 pr-4 text-xs focus:outline-none focus:border-nuvilaVerde focus:ring-1 focus:ring-nuvilaVerde transition" 
                           placeholder="ejemplo@nuvila.com">
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="password" class="text-xs font-semibold text-nuvilaVerdeOscuro tracking-wide block">Contraseña</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-gray-400 pointer-events-none text-sm">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" id="password" name="password" required 
                           class="w-full bg-nuvilaCrema/40 border border-nuvilaHueso rounded-xl py-3 pl-10 pr-4 text-xs focus:outline-none focus:border-nuvilaVerde focus:ring-1 focus:ring-nuvilaVerde transition" 
                           placeholder="Mínimo 6 caracteres">
                </div>
            </div>

            <p class="text-[10px] text-gray-400 leading-normal pt-1">
                Al registrarte, aceptas nuestras prácticas de manufactura limpia y el tratamiento ético y sustentable de tus datos personales.
            </p>

            <button type="submit" 
                    class="w-full bg-nuvilaVerde hover:bg-nuvilaVerdeOscuro text-white font-semibold py-3 px-4 rounded-xl text-xs tracking-wide shadow-sm transition flex items-center justify-center gap-2 mt-2">
                <i class="fa-solid fa-user-plus"></i> Crear mi Cuenta
            </button>
        </form>

        <div class="border-t border-nuvilaHueso/60 pt-4 text-center text-xs">
            <span class="text-gray-500">¿Ya tienes una cuenta?</span>
            <a href="login.php" class="text-nuvilaVerde font-semibold hover:underline ml-1">Inicia sesión</a>
        </div>

    </div>

</body>
</html>