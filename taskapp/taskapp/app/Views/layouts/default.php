<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <!-- Título dinámico de cada vista usando renderSection('title') -->
    <title><?= $this->renderSection('title') ?></title>

    <style>
        /* Estilos generales de la página */
        body {
            font-family: sans-serif;      /* Fuente principal */
            background: #f6f7f8;          /* Fondo claro */
            padding: 2rem;                /* Espacio alrededor del contenido */
            color: #111827;               /* Color de texto principal */
        }

        /* Header y barra de navegación */
        header {
            display: flex;                /* Barra horizontal */
            justify-content: space-between; /* Separar título y menú */
            align-items: center;          /* Centrar verticalmente */
            background: #ffffff;          /* Fondo blanco */
            padding: 1rem 2rem;           /* Espaciado interno */
            border-radius: 10px;          /* Bordes redondeados */
            box-shadow: 0 2px 6px rgba(0,0,0,0.1); /* Sombra sutil */
            margin-bottom: 1.5rem;       /* Separación del main */
        }

        header h1 {
            margin: 0;
            font-size: 1.25rem;
            color: #2563eb;               /* Azul principal de la app */
        }

        nav a {
            margin-left: 1rem;            /* Separación entre enlaces */
            color: #2563eb;               /* Azul de enlaces */
            text-decoration: none;        /* Sin subrayado */
            font-weight: bold;            /* Negrita */
        }

        nav a.logout {
            color: #dc2626;               /* Rojo para el enlace de logout */
        }

        nav a:hover {
            text-decoration: underline;   /* Subrayado al pasar mouse */
        }

        /* Flash messages: info, success, error */
        .flash-info {
            background: #d1fae5;          /* Verde claro */
            color: #065f46;               /* Verde oscuro */
            padding: 0.75rem;
            border-radius: 6px;
            margin-bottom: 1rem;
        }

        .flash-success {
            background: #dcfce7;          /* Verde pastel */
            color: #166534;               /* Verde más oscuro */
            padding: 0.75rem;
            border-radius: 6px;
            margin-bottom: 1rem;
        }

        .flash-error {
            background: #fee2e2;          /* Rojo claro */
            color: #991b1b;               /* Rojo oscuro */
            padding: 0.75rem;
            border-radius: 6px;
            margin-bottom: 1rem;
        }

        /* Contenedor principal del contenido dinámico */
        main {
            background: #fff;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            max-width: 600px;            /* Ancho máximo */
            margin: 2rem auto;           /* Centrado horizontal y margen vertical */
        }
    </style>
</head>
<body>

<header>
    <h1>TaskApp</h1>
    <nav>
        <a href="<?= site_url('/') ?>">Home</a>

        <?php if (session()->has('user_id')): ?>
            <!-- Si el usuario está logueado -->
            <a href="<?= site_url('tasks') ?>">Tasks</a>
            <!-- Muestra el nombre del usuario desde la sesión -->
            <span><?= esc(session('user_name')) ?></span>
            <!-- Logout destruye la sesión en Login::logout -->
            <a href="<?= site_url('login/logout') ?>" class="logout">Log out</a>
        <?php else: ?>
            <!-- Usuario invitado -->
            <a href="<?= site_url('login') ?>">Log in</a>
            <a href="<?= site_url('signup') ?>">Sign up</a>
        <?php endif; ?>
    </nav>
</header>

<!-- Flash messages dinámicos -->
<?php if ($msg = session()->getFlashdata('info')): ?>
    <div class="flash-info"><?= esc($msg) ?></div>
<?php elseif ($msg = session()->getFlashdata('success')): ?>
    <div class="flash-success"><?= esc($msg) ?></div>
<?php elseif ($msg = session()->getFlashdata('error')): ?>
    <div class="flash-error"><?= esc($msg) ?></div>
<?php endif; ?>

<!-- Contenido específico de cada vista -->
<main>
    <?= $this->renderSection('content') ?>
</main>

</body>
</html>
