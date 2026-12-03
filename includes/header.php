<!doctype html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BookManager</title>

    <!-- Fuente -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.1/index.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <!-- OverlayScrollbars -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet"
          href="/bookmanager/assets/adminlte/css/adminlte.min.css">

    <!-- Estilos propios -->
    <link rel="stylesheet"
          href="/bookmanager/assets/style.css">

</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- Barra superior -->
    <nav class="app-header navbar navbar-expand bg-body">

        <div class="container-fluid">

            <ul class="navbar-nav">

                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                        <i class="bi bi-list"></i>
                    </a>
                </li>

                <li class="nav-item d-none d-md-block">
                    <a href="/bookmanager/index.php" class="nav-link">
                        Inicio
                    </a>
                </li>

            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link">
                        Sistema de Gestión de Librería
                    </span>
                </li>
            </ul>

        </div>

    </nav>

    <!-- Menú lateral -->
    <aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

        <div class="sidebar-brand">

            <a href="/bookmanager/index.php" class="brand-link">

                <i class="bi bi-book-half me-2"></i>

                <span class="brand-text fw-light">
                    BookManager
                </span>

            </a>

        </div>

        <div class="sidebar-wrapper">

            <nav class="mt-2">

                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    role="navigation"
                    aria-label="Menú principal"
                    data-accordion="false">

                    <li class="nav-item">

                        <a href="/bookmanager/index.php" class="nav-link">

                            <i class="nav-icon bi bi-speedometer2"></i>

                            <p>Panel principal</p>

                        </a>

                    </li>

                    <li class="nav-header">GESTIÓN DE LIBRERÍA</li>

                    <li class="nav-item">

                        <a href="/bookmanager/views/tiendas/index.php" class="nav-link">

                            <i class="nav-icon bi bi-shop"></i>

                            <p>Tiendas</p>

                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="/bookmanager/views/titulos/index.php" class="nav-link">

                            <i class="nav-icon bi bi-book"></i>

                            <p>Títulos</p>

                        </a>

                    </li>

                </ul>

            </nav>

        </div>

    </aside>

    <!-- Contenido principal -->
    <main class="app-main">

        <div class="app-content">

            <div class="container-fluid p-4">
