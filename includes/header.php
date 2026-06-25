<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuvila - Suavizante Ecológico</title>
    
    <link rel="icon" type="image/jpeg" href="assets/css/img/nuvila.jpeg">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    
    <script>
        // Personalizamos los colores de Tailwind para que coincidan con la marca Nuvila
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
<body class="bg-nuvilaCrema font-sans text-gray-800 antialiased">

<nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-nuvilaHueso">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">
            
            <div class="flex-shrink-0 flex items-center gap-3">
                <img src="assets/css/img/ellogo.png" alt="Logo Nuvila" class="h-9 w-auto object-contain">
                <span class="font-serif text-2xl font-bold tracking-wider text-nuvilaVerde">NUVILA</span>
            </div>
            
            <div class="hidden md:flex space-x-6 font-medium text-sm tracking-wide">
                <a href="#inicio" class="text-nuvilaVerdeOscuro hover:text-nuvilaVerde transition">Inicio</a>
                <a href="#nosotros" class="text-gray-500 hover:text-nuvilaVerde transition">¿Quiénes Somos?</a>
                <a href="#beneficios" class="text-gray-500 hover:text-nuvilaVerde transition">Beneficios</a>
                <a href="#valores" class="text-gray-500 hover:text-nuvilaVerde transition">Valores</a>
                <a href="#proceso" class="text-gray-500 hover:text-nuvilaVerde transition">Proceso</a>
                <a href="#porter" class="text-gray-500 hover:text-nuvilaVerde transition">Mercado</a>
            </div>
            
            <div>
                <a href="login.php" class="bg-nuvilaVerde hover:bg-nuvilaVerdeOscuro text-white px-5 py-2.5 rounded-full text-sm font-semibold tracking-wide transition shadow-sm">
                    Iniciar Sesión
                </a>
            </div>
        </div>
    </div>
</nav>