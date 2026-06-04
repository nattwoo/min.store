<?php
session_start();
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = trim($_POST['correo']);
    $pass = $_POST['password'];

    $regexPassword = '/^[A-Z](?=.*[a-z])(?=.*\d)(?=.*[$@$!%*?&#])[A-Za-z\d$@$!%*?&#]{7,}$/';

    if (!preg_match($regexPassword, $pass)) {
        $error = "La estructura de la clave es inválida. Recuerda que debe iniciar con Mayúscula, incluir minúsculas, números, un símbolo y medir al menos 8 caracteres.";
    } else {
        if (file_exists("usuarios.json")) {
            $usuarios = json_decode(file_get_contents("usuarios.json"), true);
            foreach ($usuarios as $u) {
                if ($u['correo'] === $correo && $u['password'] === $pass) {
                    $_SESSION['usuario'] = $u['nombre'];
                    $_SESSION['rol'] = $u['rol'];
                    header("Location: dashboard.php");
                    exit();
                }
            }
            $error = "Acceso denegado. Las credenciales no coinciden con nuestros registros.";
        } else {
            $error = "Error: El archivo de almacenamiento JSON no fue localizado.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>min.store — auth</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f4f5f6; /* Fondo gris claro/arena muy estético */
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .login-card {
            background: #ffffff;
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.03);
            border: 1px solid #e5e7eb;
            width: 100%;
            max-width: 350px;
        }
        h2 { 
            color: #1f2937; 
            margin-top: 0; 
            text-align: center; 
            font-size: 24px; 
            font-weight: 700; 
            letter-spacing: -1px;
        }
        .dot { color: #8ba3b4; } /* Azul pastel discreto */
        label { 
            display: block; 
            color: #6b7280; 
            font-size: 11px; 
            font-weight: 600; 
            margin-bottom: 8px; 
            text-transform: uppercase; 
            letter-spacing: 0.8px; 
        }
        input { 
            width: 92%; 
            padding: 12px 14px; 
            background: #f9fafb; 
            border: 1px solid #e5e7eb; 
            border-radius: 10px; 
            color: #1f2937; 
            font-size: 14px; 
            margin-bottom: 25px; 
            transition: all 0.2s ease; 
        }
        input:focus { 
            border-color: #8ba3b4; 
            background: #ffffff;
            outline: none; 
        }
        button { 
            width: 100%; 
            padding: 14px; 
            background: #334155; /* Azul pizarra oscuro, muy sobrio */
            color: #ffffff; 
            border: none; 
            border-radius: 10px; 
            font-size: 14px; 
            font-weight: 600; 
            cursor: pointer; 
            transition: background 0.2s; 
        }
        button:hover { background: #1e293b; }
        .error-msg { 
            background: #fff1f2; 
            color: #9f1239; 
            padding: 12px 15px; 
            border-radius: 10px; 
            border: 1px solid #ffe4e6; 
            font-size: 12.5px; 
            margin-bottom: 25px; 
            line-height: 1.4; 
        }
    </style>
</head>
<body>

<div class="login-card">
    <h2>min<span class="dot">.</span>store</h2>
    <p style="color: #9ca3af; font-size: 12px; text-align: center; margin:-18px 0 35px 0; font-weight: 500;">hardware & tech components</p>
    
    <?php if (!empty($error)): ?>
        <div class="error-msg">⚠️ <?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Account</label>
        <input type="email" name="correo" placeholder="name@minstore.com" required>

        <label>Passcode</label>
        <input type="password" name="password" placeholder="••••••••" required>

        <button type="submit">Sign In</button>
    </form>
</div>

</body>
</html>