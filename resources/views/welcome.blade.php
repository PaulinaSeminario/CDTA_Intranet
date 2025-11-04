<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Intranet CDTA</title>

    <!-- Fuentes -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600&family=Roboto&display=swap" rel="stylesheet">

    @vite('resources/css/app.css')

    <style>
        /* 🎞️ Animación de desplazamiento */
        @keyframes slideMovement {
            from { background-position: 0 0; }
            to { background-position: -2000px 0; }
        }

        /* 🎞️ Animación de desvanecimiento */
        @keyframes fadeAnimation {
            0% { opacity: 1; }
            30% { opacity: 1; }
            40% { opacity: 0; }
            90% { opacity: 0; }
            100% { opacity: 1; }
        }

        .slider-bg {
            position: absolute;
            inset: 0;
            overflow: hidden;
        }

        .slide {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-repeat: repeat-x;
            background-position: 0 0;
            opacity: 0;
            animation: slideMovement 60s linear infinite, fadeAnimation 24s infinite;
        }

        .slide:nth-child(1) {
            background-image: url('/images/bg1.jpg');
            animation-delay: 0s, 0s;
        }

        .slide:nth-child(2) {
            background-image: url('/images/bg2.jpg');
            animation-delay: 0s, 8s;
        }

        .slide:nth-child(3) {
            background-image: url('/images/bg3.jpg');
            animation-delay: 0s, 16s;
        }

        /* 🔵 Filtro azul institucional */
        .blue-overlay {
            background-color: rgba(34, 60, 106, 0.75);
            position: absolute;
            inset: 0;
            z-index: 1;
        }

        /* 🟦 Logo institucional */
        .logo-container {
            position: absolute;
            top: 20px;
            left: 30px;
            z-index: 20;
        }

        .logo-container img {
            height: 45px;
            width: auto;
            filter: drop-shadow(1px 1px 3px rgba(0,0,0,0.3));
        }
    </style>
</head>
<body class="relative flex items-center justify-center min-h-screen overflow-hidden">

    <!-- Fondo con desplazamiento + fade -->
    <div class="slider-bg">
        <div class="slide"></div>
        <div class="slide"></div>
        <div class="slide"></div>
    </div>

    <!-- Filtro azul -->
    <div class="blue-overlay"></div>

    <!-- 🟦 Logo institucional -->
    <div class="logo-container">
        <img src="/images/logo_cdta.png" alt="Logo CDTA">
    </div>

    <!-- Login -->
    <div class="relative z-10 bg-white/90 shadow-lg rounded-2xl w-full max-w-md p-8 border-t-8 border-[#223c6a] backdrop-blur-sm">
        <h1 class="text-3xl font-bold text-center mb-6" style="color:#223c6a; font-family: 'Poppins', sans-serif;">
            Intranet CDTA
        </h1>

        @if ($errors->has('login_error'))
    <div class="text-red-600 text-center mb-4">
        {{ $errors->first('login_error') }}
    </div>
@endif


        <!-- Formulario de inicio de sesión -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="username" class="block text-sm font-semibold text-gray-700 mb-1" style="font-family: 'Roboto', sans-serif;">
                    Usuario
                </label>
                <input type="text" id="username" name="username"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e69b0a]"
                    placeholder="nombre.apellido" required autofocus>
                @error('username')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-1" style="font-family: 'Roboto', sans-serif;">
                    Contraseña
                </label>
                <input type="password" id="password" name="password"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#e69b0a]"
                    placeholder="********" required>
                @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="w-full py-2 bg-[#223c6a] text-white font-semibold rounded-lg hover:bg-[#1a2f53] transition duration-300"
                style="font-family: 'Poppins', sans-serif;">
                Iniciar Sesión
            </button>

            <div class="text-center mt-4">
                <a href="#" class="text-sm text-[#e69b0a] hover:underline" style="font-family: 'Roboto', sans-serif;">
                    ¿Olvidaste tu contraseña?
                </a>
            </div>
        </form>
    </div>

</body>
</html>



