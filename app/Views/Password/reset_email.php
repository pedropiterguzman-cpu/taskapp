<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Restablecer contraseña</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f4f8;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 30px;
        }
        .header {
            text-align: center;
            color: #0d6efd; /* azul TaskApp */
            font-size: 24px;
            font-weight: bold;
        }
        .content {
            margin-top: 20px;
            font-size: 16px;
            color: #333333;
        }
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 20px;
            background-color: #0d6efd;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #777777;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">TaskApp</div>
        <div class="content">
            <p>Hola,</p>
            <p>Has solicitado restablecer tu contraseña. Haz clic en el botón para continuar:</p>
            <a class="btn" href="<?= base_url("password/reset/{$token}") ?>">Restablecer contraseña</a>
            <p>Si no solicitaste este cambio, ignora este correo.</p>
        </div>
        <div class="footer">
            &copy; <?= date('Y') ?> TaskApp. Todos los derechos reservados.
        </div>
    </div>
</body>
</html>
