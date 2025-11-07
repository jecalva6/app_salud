<?php
session_start();
require 'config/db.php';

$mensaje = '';
$tipo_msg = 'error'; 


if (isset($_GET['logout'])) {
    $mensaje = 'Has cerrado sesión correctamente.';
    $tipo_msg = 'success';
}
if (isset($_GET['registro']) && $_GET['registro'] === 'ok') {
    $mensaje = 'Cuenta creada. Ahora puedes iniciar sesión.';
    $tipo_msg = 'success';
}


if (isset($_SESSION['user_id'])) {
    header('Location: protected.php');
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $pass   = $_POST['password'] ?? '';
    $robot  = $_POST['robot'] ?? '';

    if ($correo === '' || $pass === '') {
        $mensaje = "Completa todos los campos obligatorios.";
        $tipo_msg = 'error';
    } elseif (empty($robot)) {
        $mensaje = "Por favor marca la casilla 'No soy robot'.";
        $tipo_msg = 'error';
    } else {
        
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo = ?");
        $stmt->execute([$correo]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            
            $mensaje = 'Usuario no activo. <a href="register.php" style="color:#900;font-weight:600;text-decoration:underline;">Registrarse</a>';
            $tipo_msg = 'error';
        } elseif (!password_verify($pass, $user['password'])) {
            
            $mensaje = "Contraseña incorrecta.";
            $tipo_msg = 'error';
        } else {
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nombre']  = $user['nombre'];
            $_SESSION['ocupacion'] = $user['ocupacion'];
            $_SESSION['fecha_nacimiento'] = $user['fecha_nacimiento'];
            header('Location: protected.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>App Salud - Autenticación</title>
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
        .hidden{display:none}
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

    <div class="hero" id="hero">
        <div class="hero-text">
            <div class="hero-title">Tu bienestar en un solo lugar 💚</div>
            <p>Accede a tu área protegida y recibe mensajes saludables cada vez que entres.</p>
        </div>
        <div class="hero-img">
            <img src="https://media.licdn.com/dms/image/v2/D5612AQHt9KkqsaCA-w/article-cover_image-shrink_720_1280/article-cover_image-shrink_720_1280/0/1721175655654?e=2147483647&v=beta&t=s1XZIS9QhqHbdEA6uuRJg4_jb7M1Xe7AoOPz81nGhQk"
                 alt="Salud y bienestar">
        </div>
    </div>

    <main>
        <?php if ($mensaje): ?>
            <div id="global-msg" class="msg <?= $tipo_msg === 'success' ? 'success' : 'error' ?>">
                <?= $mensaje ?>
            </div>
        <?php else: ?>
            <div id="global-msg" class="msg hidden"></div>
        <?php endif; ?>

        <section id="view-login" class="card">
            <h2>Iniciar sesión</h2>
            <!-- aquí ya no es JS, es PHP -->
            <form method="post" action="index.php" novalidate>
                <label for="login-email">Correo electrónico</label>
                <input id="login-email" name="correo" type="email" required autocomplete="username" />

                <label for="login-password">Contraseña</label>
                <input id="login-password" name="password" type="password" required autocomplete="current-password" />

                <label class="robot-check">
                    <input type="checkbox" name="robot" value="1" />
                    No soy robot
                </label>

                <button type="submit">Entrar</button>
            </form>
            <p class="muted">¿No tienes cuenta? <a href="register.php">Regístrate</a></p>
        </section>
    </main>

    <footer>
        Demo: autenticación básica en servidor con PHP y MySQL.
    </footer>
</body>
</html>
