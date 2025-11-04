<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio | Intranet CDTA</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600&family=Roboto&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f9fafb;
            min-height: 100vh;
        }
        header {
            background-color: #223c6a;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .logo img {
            height: 35px;
        }
        .logout-btn {
            background-color: #e69b0a;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: background 0.3s;
        }
        .logout-btn:hover {
            background-color: #d38a00;
        }
        .content {
            padding: 2rem;
            text-align: center;
        }
    </style>
</head>
<body>

    <header>
        <div class="logo">
           
            <h1 class="text-xl font-semibold">Intranet CDTA</h1>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Cerrar sesión</button>
        </form>
    </header>

    <div class="content">
        <h2 class="text-2xl font-semibold text-[#223c6a] mb-4">¡Bienvenido/a {{ Auth::user()->username }}!</h2>
        <p class="text-gray-700 mb-8">Has iniciado sesión correctamente en la intranet del CDTA.</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 max-w-4xl mx-auto">
            <div class="p-6 bg-white rounded-xl shadow hover:shadow-lg transition">
                <h3 class="font-semibold text-lg text-[#223c6a] mb-2">Noticias Internas</h3>
                <p class="text-sm text-gray-600">Consulta las últimas novedades del CDTA.</p>
            </div>

            <div class="p-6 bg-white rounded-xl shadow hover:shadow-lg transition">
                <h3 class="font-semibold text-lg text-[#223c6a] mb-2">Directorio</h3>
                <p class="text-sm text-gray-600">Encuentra contactos y dependencias del personal.</p>
            </div>

            <div class="p-6 bg-white rounded-xl shadow hover:shadow-lg transition">
                <h3 class="font-semibold text-lg text-[#223c6a] mb-2">Reportes</h3>
                <p class="text-sm text-gray-600">Visualiza estadísticas y reportes institucionales.</p>
            </div>
        </div>
    </div>

</body>
</html>
