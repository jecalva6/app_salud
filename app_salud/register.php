<?php
session_start();
require 'config/db.php';

$mensaje = '';
$tipo_msg = 'error';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identificacion   = trim($_POST['identificacion'] ?? '');
    $nombre           = trim($_POST['nombre'] ?? '');
    $correo           = trim($_POST['correo'] ?? '');
    $password         = $_POST['password'] ?? '';
    $password2        = $_POST['password2'] ?? '';
    $celular          = trim($_POST['celular'] ?? '');
    $ciudad           = trim($_POST['ciudad'] ?? '');
    $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? null;
    $ocupacion        = trim($_POST['ocupacion'] ?? '');
    $robot            = $_POST['robot'] ?? '';

    // validaciones
    if ($identificacion === '' || $nombre === '' || $correo === '' || $password === '' || $password2 === '') {
        $mensaje = "Completa todos los campos obligatorios.";
    } elseif (empty($robot)) {
        $mensaje = "Por favor marca la casilla 'No soy robot'.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "Correo inválido.";
    } elseif ($password !== $password2) {
        $mensaje = "Las contraseñas no coinciden.";
    } else {
        // fuerza mínima: 8, letras y números
        $tiene_letra = preg_match('/[a-zA-Z]/', $password);
        $tiene_num   = preg_match('/\d/', $password);
        if (strlen($password) < 8 || !$tiene_letra || !$tiene_num) {
            $mensaje = "Contraseña débil. Mínimo 8 caracteres y debe incluir letras y números.";
        } else {
            
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = ?");
            $stmt->execute([$correo]);
            if ($stmt->fetch()) {
                $mensaje = "Ya existe un usuario con ese correo.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO usuarios (identificacion, nombre, correo, password, celular, ciudad, fecha_nacimiento, ocupacion)
                        VALUES (?,?,?,?,?,?,?,?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $identificacion,
                    $nombre,
                    $correo,
                    $hash,
                    $celular !== '' ? $celular : null,
                    $ciudad  !== '' ? $ciudad  : null,
                    $fecha_nacimiento ?: null,
                    $ocupacion !== '' ? $ocupacion : null
                ]);
                
                header('Location: index.php?registro=ok');
                exit;
            }
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Registro - App Salud</title>
    <style>
        :root{
            font-family:system-ui,-apple-system,Segoe UI,Roboto,"Helvetica Neue",Arial;
            line-height:1.4;
            --amarillo: #fff2bf;
            --verde: #2f7a58;
            --verde-osc: #215740;
            --azul-link: #0366d6;
            --gris: #666;
        }
        body{
            max-width:900px;
            margin:32px auto;
            padding:20px;
            border:1px solid #eee;
            border-radius:16px;
            background: radial-gradient(circle at top, #fff2bf 0%, #ffffff 60%, #e5fff1 100%);
            color:#111;
        }
        header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
        }
        h1{
            font-size:30px;
            margin:0;
            font-weight:700;
            color:#1e4f36;
            text-shadow:0 2px 4px rgba(0,0,0,.12);
        }
        nav a{
            margin-left:12px;
            text-decoration:none;
            color:var(--verde);
            font-weight:600;
        }
        nav a:hover{
            color:var(--verde-osc);
        }
        .hero{
            display:flex;
            gap:16px;
            align-items:center;
            margin-bottom:18px;
            background: rgba(255,255,255,.6);
            border-radius:14px;
            padding:14px 16px;
        }
        .hero-text{ flex:1; }
        .hero-title{
            font-size:18px;
            font-weight:700;
            margin-bottom:4px;
            color:#174330;
        }
        .hero p{
            margin:0;
            color:#444;
            font-size:14px;
        }
        .hero-img{
            width:140px;
            min-width:140px;
            border-radius:12px;
            overflow:hidden;
            border:2px solid rgba(255,255,255,.6);
            box-shadow:0 8px 20px rgba(0,0,0,.25);
        }
        .hero-img img{
            width:100%;
            display:block;
            object-fit:cover;
        }
        form{
            max-width:420px;
            background:#fff;
            padding:16px;
            border-radius:10px;
            border:1px solid #e6e6e6;
        }
        label{display:block;font-weight:600;margin-top:10px}
        input{
            width:100%;
            padding:8px;
            margin-top:6px;
            border:1px solid #ccc;
            border-radius:4px;
            background:#fff;
        }
        input:focus{
            outline:2px solid rgba(59,125,90,.2);
            border-color: var(--verde);
        }
        button{
            margin-top:12px;
            padding:8px 12px;
            border-radius:6px;
            border:0;
            background:linear-gradient(135deg, #2f7a58, #42aa76);
            color:#fff;
            cursor:pointer;
            font-weight:600;
            box-shadow:0 4px 10px rgba(0,0,0,.12);
        }
        button:hover{background:linear-gradient(135deg,#276147,#3f996a)}
        .muted{color:#666;font-size:13px}
        .msg{margin-top:10px;padding:8px;border-radius:6px}
        .error{background:#ffe6e6;color:#900;border:1px solid #f5c2c2}
        .success{background:#e6ffef;color:#064;border:1px solid #bfeccc}
        .card{
            padding:14px 14px 16px 14px;
            border-radius:10px;
            background:#fff;
            border:1px solid #f4f4f4;
            box-shadow:0 12px 28px rgba(0,0,0,.25);
            margin-bottom:18px;
        }
        footer{margin-top:18px;color:#666;font-size:13px}
        .robot-check{
            display:flex;
            align-items:center;
            gap:6px;
            margin-top:10px;
            font-weight:500;
            background:#f9f9f9;
            border:1px solid #eee;
            padding:6px 8px;
            border-radius:6px;
        }
        .robot-check input{
            width:auto;
            margin-top:0;
        }
        a{ text-decoration:none; }
    </style>
</head>
<body>
<header>
    <h1>App Salud</h1>
    <nav>
        <a href="index.php">Iniciar sesión</a>
        <a href="register.php">Registrarse</a>
        <a href="protected.php">Área Protegida</a>
    </nav>
</header>

<div class="hero">
    <div class="hero-text">
        <div class="hero-title">Regístrate para acceder 💚</div>
        <p>Completa tus datos y podrás entrar al área protegida.</p>
    </div>
    <div class="hero-img">
        <img src="https://media.licdn.com/dms/image/v2/D5612AQHt9KkqsaCA-w/article-cover_image-shrink_720_1280/article-cover_image-shrink_720_1280/0/1721175655654?e=2147483647&v=beta&t=s1XZIS9QhqHbdEA6uuRJg4_jb7M1Xe7AoOPz81nGhQk"
             alt="Salud y bienestar">
    </div>
</div>

<main>
    <?php if ($mensaje): ?>
        <div class="msg <?= $tipo_msg === 'success' ? 'success' : 'error' ?>">
            <?= htmlspecialchars($mensaje) ?>
        </div>
    <?php endif; ?>

    <section class="card">
        <h2>Registro</h2>
        <form method="post" action="register.php">
            <label>Identificación *</label>
            <input type="text" name="identificacion" required>

            <label>Nombre completo *</label>
            <input type="text" name="nombre" required>

            <label>Correo electrónico *</label>
            <input type="email" name="correo" required>

            <label>Contraseña *</label>
            <input type="password" name="password" required>

            <label>Confirmar contraseña *</label>
            <input type="password" name="password2" required>

            <label>Celular</label>
            <input type="text" name="celular">

            <label>Ciudad</label>
            <input type="text" name="ciudad">

            <label>Fecha de nacimiento</label>
            <input type="date" name="fecha_nacimiento">

            <label>Ocupación</label>
            <input type="text" name="ocupacion">

            <label class="robot-check">
                <input type="checkbox" name="robot" value="1">
                No soy robot
            </label>

            <button type="submit">Crear cuenta</button>
        </form>
        <p class="muted">¿Ya tienes cuenta? <a href="index.php">Inicia sesión</a></p>
    </section>
</main>

<footer>
    Demo: autenticación básica en servidor con PHP y MySQL.
</footer>
</body>
</html>
