<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Intranet CDTA | Inicio</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&family=Roboto&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <style>
        /* --- ESTILOS GENERALES --- */
        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            background-color: #f3f4f6;
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: 270px;
            height: 100vh;
            background-color: #223c6a;
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            padding: 1.5rem 0.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            transition: width 0.3s ease;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 1000;
            box-sizing: border-box; 
        }

        /* Items del menú */
        .menu-item {
            padding: 0.8rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
            font-size: 0.9rem;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            display: flex;
            align-items: center;
            justify-content: flex-start;
            color: white;
            text-decoration: none;
            position: relative;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .menu-item i.left-icon {
            min-width: 25px; 
            font-size: 18px;
            text-align: center;
            margin-right: 10px;
            flex-shrink: 0;
        }

        .menu-item span {
            flex: 1;
            line-height: 1.2;
            white-space: normal;
        }

        .arrow {
            margin-left: auto;
            font-size: 0.8rem;
            transition: transform 0.3s ease;
            flex-shrink: 0;
        }

        .dropdown.open > .arrow {
            transform: rotate(180deg);
        }

        /* Submenús */
        .submenu {
            display: none;
            flex-direction: column;
            background: rgba(0, 0, 0, 0.15);
            border-radius: 4px;
            margin-bottom: 5px;
        }

        .submenu .menu-item {
            padding-left: 2.5rem;
            font-size: 0.85rem;
            border-bottom: none;
        }
        
        .submenu a.menu-link {
            padding: 10px 10px 10px 2.5rem;
            display: block;
            color: #ddd;
            text-decoration: none;
            font-size: 0.85rem;
            transition: 0.2s;
        }
        .submenu a.menu-link:hover {
            color: white;
            background: rgba(255,255,255,0.05);
        }

        /* Submenús Anidados */
        .nested-submenu {
            display: none;
            flex-direction: column;
            background: rgba(0, 0, 0, 0.1);
        }

        .nested-submenu a.menu-link {
            padding-left: 3.5rem !important;
            color: #ccc;
            font-size: 0.8rem;
        }

        .nested-submenu a.menu-link:hover {
            color: white;
            text-decoration: underline;
        }
        
        /* Sidebar Colapsado */
        .sidebar.collapsed {
            width: 70px;
            padding: 1rem 0.5rem;
        }

        .sidebar.collapsed .menu-item span,
        .sidebar.collapsed .arrow,
        .sidebar.collapsed .profile,
        .sidebar.collapsed .logo-cdta, 
        .sidebar.collapsed .submenu,
        .sidebar.collapsed .nested-submenu {
            display: none !important;
        }

        .sidebar.collapsed .menu-item {
            justify-content: center;
            padding: 1rem 0;
        }

        .sidebar.collapsed .menu-item i.left-icon {
            margin-right: 0;
            font-size: 22px;
        }

        /* --- CONTENEDOR PRINCIPAL --- */
        .contenedor-derecho {
            margin-left: 270px;
            transition: margin-left 0.3s ease;
            width: calc(100% - 270px);
        }

        .sidebar.collapsed ~ .contenedor-derecho {
            margin-left: 70px;
            width: calc(100% - 70px);
        }

        /* --- HEADER --- */
        .header-container {
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            padding: 0 30px; 
            background: #fff; 
            border-bottom: 1px solid #ddd;
            height: 70px;
            box-sizing: border-box;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .header-icon {
            font-size: 20px;
            color: #555;
            cursor: pointer;
            transition: color 0.2s;
            position: relative;
        }
        .header-icon:hover { color: #223c6a; }

        .notification-dot {
            position: absolute; top: -2px; right: -2px; width: 8px; height: 8px;
            background-color: red; border-radius: 50%; border: 2px solid white;
        }
        #hamburger { font-size: 24px; cursor: pointer; color: #223c6a; padding: 5px; }

        /* --- MAIN CONTENT ESTILOS NUEVOS --- */
        .main-content { padding: 2rem; }

        /* BANNER HERO */
        .hero-banner {
            /* Imagen de fondo (Placeholder de tecnología) */
            background-image: linear-gradient(rgba(34, 60, 106, 0.8), rgba(34, 60, 106, 0.6)), url('https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 200px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .hero-banner h1 {
            font-size: 2.5rem;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            letter-spacing: 1px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
            margin: 0;
        }

        /* TARJETAS DE ESTADÍSTICAS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }

        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
            border-left: 5px solid transparent;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .stat-card.published { border-left-color: #10b981; } /* Verde */
        .stat-card.drafts { border-left-color: #f59e0b; } /* Naranja */

        .stat-icon-bg {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-right: 20px;
        }

        .stat-card.published .stat-icon-bg { background-color: #d1fae5; color: #10b981; }
        .stat-card.drafts .stat-icon-bg { background-color: #fef3c7; color: #f59e0b; }

        .stat-info h3 { margin: 0; color: #6b7280; font-size: 0.9rem; font-weight: 500; text-transform: uppercase;}
        .stat-info .number { margin: 5px 0 0 0; color: #111827; font-size: 1.8rem; font-weight: 700; }

    </style>
</head>
<body>

<aside class="sidebar">
    <div class="logo-cdta" style="text-align:center; margin-bottom:1rem;">
        <img src="/mnt/data/UdeC_blanco_horizontal (1).png" alt="Logo CDTA" style="width:140px; height:auto; object-fit:contain;" onerror="this.style.display='none'" />
    </div>
    <div class="profile" style="margin-top:0; text-align: center; margin-bottom: 1rem;">
        <h3 style="margin-top:0.5rem; margin-bottom: 0;">Paulina Seminario</h3>
        <p style="font-size: 0.85rem; opacity: 0.8; margin:0;">Bienvenida</p>
    </div>

    <a href="#" class="menu-item">
        <i class="fa-solid fa-house left-icon"></i><span>Inicio</span>
    </a>

    <div class="menu-item dropdown">
    <i class="fa-solid fa-newspaper left-icon"></i><span>Noticias</span><i class="fa-solid fa-chevron-down arrow"></i>
</div>

<div class="submenu">
    <a href="{{ route('noticias.nueva') }}" class="menu-link">- Nueva Noticia</a>
    <a href="{{ route('noticias.editar') }}" class="menu-link">- Editar Noticias</a>
    <a href="{{ route('noticias.ver') }}" class="menu-link">- Ver Noticias</a>
</div>

    <div class="menu-item dropdown">
        <i class="fa-solid fa-briefcase left-icon"></i><span>Proyectos</span><i class="fa-solid fa-chevron-down arrow"></i>
    </div>
    <div class="submenu">
        <div class="menu-item dropdown"><span>Proyectos en Ejecución</span><i class="fa-solid fa-chevron-down arrow"></i></div>
        <div class="submenu nested-submenu">
            <a class="menu-link">- Nuevo Proyecto</a>
            <a class="menu-link">- Editar Proyectos</a>
            <a class="menu-link">- Ver Proyectos</a>
        </div>
        <div class="menu-item dropdown"><span>Proyectos Realizados</span><i class="fa-solid fa-chevron-down arrow"></i></div>
        <div class="submenu nested-submenu">
            <a class="menu-link">- Nuevo Proyecto</a>
            <a class="menu-link">- Editar Proyectos</a>
            <a class="menu-link">- Ver Proyectos</a>
        </div>
    </div>

    <div class="menu-item dropdown">
        <i class="fa-solid fa-book left-icon"></i><span>Publicaciones</span><i class="fa-solid fa-chevron-down arrow"></i>
    </div>
    <div class="submenu">
        <div class="menu-item dropdown"><span>Líneas de Investigación</span><i class="fa-solid fa-chevron-down arrow"></i></div>
        <div class="submenu nested-submenu">
            <a class="menu-link">- Nueva Línea</a>
            <a class="menu-link">- Editar Líneas</a>
            <a class="menu-link">- Ver Líneas</a>
        </div>
        <div class="menu-item dropdown"><span>Publicaciones Científicas</span><i class="fa-solid fa-chevron-down arrow"></i></div>
        <div class="submenu nested-submenu">
            <a class="menu-link">- Nueva Publicación</a>
            <a class="menu-link">- Editar Publicaciones</a>
            <a class="menu-link">- Ver Publicaciones</a>
        </div>
    </div>
</aside>

<div class="contenedor-derecho">
    <div class="header-container">
        <div class="logo-section">
            <img src="/mnt/data/UdeC_blanco_horizontal (1).png" alt="Logo" style="height:45px; object-fit:contain; filter: invert(1);">
        </div>
        <div class="header-right">
            <div class="header-icon" title="Notificaciones"><i class="fa-solid fa-bell"></i><span class="notification-dot"></span></div>
            <div class="header-icon" title="Mi Perfil"><i class="fa-solid fa-user-circle"></i></div>
            <div class="header-icon logout" title="Cerrar Sesión">
                <i class="fa-solid fa-right-from-bracket"></i>
            </div>
            <div style="width: 1px; height: 25px; background: #ddd;"></div>
            <div id="hamburger" title="Menú"><i class="fa-solid fa-bars"></i></div>
        </div>
    </div>

    <main class="main-content">
        
        <div class="hero-banner">
            <h1>Editores CDTA</h1>
        </div>

        <div class="stats-grid">
            
            <div class="stat-card published">
                <div class="stat-icon-bg">
                    <i class="fa-solid fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>Entradas Publicadas</h3>
                    <p class="number">24</p> </div>
            </div>

            <div class="stat-card drafts">
                <div class="stat-icon-bg">
                    <i class="fa-solid fa-pen-ruler"></i>
                </div>
                <div class="stat-info">
                    <h3>Borradores Pendientes</h3>
                    <p class="number">7</p> </div>
            </div>

        </div>

    </main>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const hamburger = document.getElementById("hamburger");
        const sidebar = document.querySelector(".sidebar");

        if (hamburger && sidebar) {
            hamburger.addEventListener("click", function () {
                sidebar.classList.toggle("collapsed");
                if (sidebar.classList.contains("collapsed")) {
                    document.querySelectorAll('.submenu, .nested-submenu').forEach(sub => sub.style.display = 'none');
                    document.querySelectorAll('.dropdown').forEach(drop => drop.classList.remove('open'));
                }
            });
        }

        document.querySelectorAll(".dropdown").forEach(item => {
            item.addEventListener("click", (e) => {
                e.stopPropagation(); 
                if (sidebar.classList.contains("collapsed")) {
                    sidebar.classList.remove("collapsed");
                    setTimeout(() => { toggleMenu(item); }, 100);
                } else {
                    toggleMenu(item);
                }
            });
        });

        function toggleMenu(item) {
            item.classList.toggle("open");
            let submenu = item.nextElementSibling;
            if (submenu) submenu.style.display = submenu.style.display === "flex" ? "none" : "flex";
        }
    });
</script>
</body>
</html>