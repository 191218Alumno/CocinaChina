<?php
session_start();
include("db.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = $_POST["usuario"];
    $password = $_POST["password"];

    $stmt = $mysqli->prepare("SELECT * FROM usuarios WHERE nombre_usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $fila = $resultado->fetch_assoc();
        if (password_verify($password, $fila["password"])) {
            $_SESSION["usuario"] = $fila["nombre_usuario"];
            header("Location: menu.php");
            exit;
        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        $error = "El usuario no existe.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión - Recetas Dragón</title>
    <style>
        :root{
            --red-deep: #9b111e;
            --red-dark: #7a0f18;
            --gold: #d9a441;
            --bg: #fff8f7;
        }

        body {
            margin: 0;
            font-family: "Inter", system-ui, Arial, sans-serif;
            background: linear-gradient(180deg, var(--bg) 0%, #fff 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        header {
            background: linear-gradient(90deg, var(--red-deep), var(--red-dark));
            color: white;
            width: 100%;
            padding: 18px 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,.15);
        }

        .logo {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--red-dark);
            box-shadow: 0 4px 12px rgba(0,0,0,.15);
        }

        .title {
            font-size: 22px;
            font-weight: 700;
        }

        form {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            width: 320px;
            margin-top: 30px;
        }

        h2 {
            text-align: center;
            color: var(--red-deep);
        }

        input {
            display: block;
            margin-bottom: 10px;
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        button {
            background-color: var(--red-deep);
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.2s ease;
        }

        button:hover {
            background-color: var(--red-dark);
        }

        .btn-secondary {
            background-color: white;
            color: var(--red-deep);
            border: 1px solid var(--red-deep);
            margin-top: 6px;
        }

        .btn-secondary:hover {
            background-color: #fce6e6;
        }

        a {
            display: block;
            margin-top: 12px;
            text-align: center;
            color: var(--red-deep);
            text-decoration: none;
            font-size: 14px;
        }

        a:hover {
            text-decoration: underline;
        }

        .error {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>
<header>
    <div class="logo">龍</div>
    <div class="title">Recetas Dragón 🐉</div>
</header>

<form method="POST">
    <h2>Iniciar sesión</h2>
    <input type="text" name="usuario" placeholder="Usuario" required>
    <input type="password" name="password" placeholder="Contraseña" required>

    <button type="submit">Entrar</button>
    <button type="button" class="btn-secondary" onclick="window.location.href='index.php'">Volver al inicio</button>

    <a href="register.php">¿No tienes cuenta? Regístrate</a>

    <?php if (isset($error)): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>
</form>
</body>
</html>
