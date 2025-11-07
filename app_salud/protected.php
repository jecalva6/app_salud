<?php
// protected.php
session_start();

// si no hay sesión → fuera
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?error=1');
    exit;
}


$nombre  = $_SESSION['nombre'] ?? 'Usuario';
$ocupacion = $_SESSION['ocupacion'] ?? '';
$fecha_nac = $_SESSION['fecha_nacimiento'] ?? '';
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Área protegida - App Salud</title>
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
        nav a:hover{ color:var(--verde-osc); }

        .card{
            padding:14px 14px 16px 14px;
            border-radius:10px;
            background:#fff;
            border:1px solid #f4f4f4;
            box-shadow:0 12px 28px rgba(0,0,0,.15);
            margin-bottom:18px;
        }
        .title-3d{
            font-size:22px;
            margin-top:0;
            color:#1e4f36;
            text-shadow: 1px 1px 0 #fff,
                         2px 2px 0 rgba(0,0,0,.3),
                         3px 3px 6px rgba(0,0,0,.15);
            letter-spacing: .06em;
        }
        .muted{color:#666;font-size:13px}
        .salud-frases{
            margin-top:14px;
            background:#f7fff9;
            border:1px solid rgba(47,122,88,.1);
            border-radius:8px;
            padding:10px 12px;
        }
        .salud-frases h3{
            margin-top:0;
            font-size:15px;
            color:#2f7a58;
        }
        .salud-frases ul{
            margin:6px 0 0 16px;
            padding:0;
        }
        .help-block{
            margin-top:12px;
            background:#eef9ff;
            border:1px solid rgba(0,0,0,.02);
            border-radius:8px;
            padding:10px;
        }
        .help-block .help-links a{
            display:inline-block;
            margin-right:10px;
            color:#0366d6;
            text-decoration:underline;
            font-size:13px;
        }
        .help-imgs{
            margin-top:6px;
            display:flex;
            gap:6px;
            flex-wrap:wrap;
        }
        .help-imgs img{
            max-width:120px;
            border-radius:6px;
        }
        .testimony-box{
            margin-top:14px;
            background:#f4fff7;
            border:1px solid rgba(0,0,0,.03);
            border-radius:8px;
            padding:10px 12px;
        }
        .testimony-box textarea{
            width:100%;
            min-height:70px;
            resize:vertical;
            padding:6px;
            border:1px solid #ccc;
            border-radius:6px;
        }
        .testimony-list{
            margin-top:10px;
            display:grid;
            gap:8px;
        }
        .testimony-item{
            background:#fff;
            border:1px solid rgba(0,0,0,.03);
            border-radius:6px;
            padding:6px 8px;
            font-size:13px;
            box-shadow:0 2px 6px rgba(0,0,0,.05);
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
        footer{margin-top:18px;color:#666;font-size:13px}
    </style>
</head>
<body>
<header>
    <h1>App Salud</h1>
    <nav>
        <a href="protected.php">Área protegida</a>
        <a href="logout.php">Cerrar sesión</a>
    </nav>
</header>

<main>
    <section class="card">
        <h2 class="title-3d">JUNTOS AVANZAMOS</h2>
        <p><strong>Bienvenido, <?= htmlspecialchars($nombre) ?> 🟢</strong></p>

        <?php if ($ocupacion): ?>
            <p class="muted">Ocupación: <strong><?= htmlspecialchars($ocupacion) ?></strong></p>
        <?php endif; ?>

        <?php if ($fecha_nac): ?>
            <p class="muted">Fecha de nacimiento: <strong><?= htmlspecialchars($fecha_nac) ?></strong></p>
        <?php endif; ?>

        <div class="salud-frases">
            <h3>Frases saludables para ti</h3>
            <ul>
                <li>Tu salud es tu inversión más importante.</li>
                <li>Pequeñas acciones diarias crean bienestar.</li>
                <li>Respira profundo, tu cuerpo también necesita pausas.</li>
                <li>Muévete, hidrátate y agradece tu día.</li>
                <li>Tu bienestar también es emocional.</li>
            </ul>
        </div>

        <div class="help-block">
            <h3>Ayuda para todos</h3>
            <p class="muted">Vamos mejorando la respiración, meditación y nutrición.</p>
            <div class="help-links">
                <a href="https://youtu.be/EGO5m_DBzF8?si=uQyfH5PrY6ft5fpL" target="_blank">Link de respiración</a>
                <a href="https://www.digitalsamba.com/es/blog/the-top-10-apps-for-virtual-mental-health-support" target="_blank">Link de apoyo emocional</a>
                <a href="https://www.youtube.com/watch?v=b_sJYx3nQt0" target="_blank">Link de ejercicio</a>
            </div>
            <div class="help-imgs">
                <img src="https://images.pexels.com/photos/6648535/pexels-photo-6648535.jpeg" alt="ayuda 1">
                <img src="https://images.pexels.com/photos/8560223/pexels-photo-8560223.jpeg" alt="ayuda 2">
                <img src="https://images.pexels.com/photos/19254701/pexels-photo-19254701.jpeg?_gl=1*1kwtnlc*_ga*MzUyODcwNjUxLjE3NjI0NzYyMzU.*_ga_8JE65Q40S6*czE3NjI0NzYyMzUkbzEkZzAkdDE3NjI0NzYyMzUkajYwJGwwJGgw" alt="ayuda 3">
            </div>
        </div>

        <div class="testimony-box">
            <h3>Comparte tu testimonio 💬</h3>
            <p class="muted">Escribe cómo te ha ayudado App Salud o tus mejores tips de ayuda.</p>
            <textarea placeholder="Escribe aquí tu testimonio..."></textarea>
            <button type="button">Guardar testimonio</button>
            <div class="testimony-list">
                <div class="testimony-item">"Entrar cada día me recuerda tomar agua 💧"</div>
                <div class="testimony-item">"Las frases me animan cuando estoy cansada."</div>
            </div>
        </div>
    </section>
</main>

<footer>
    Área protegida demostrativa. No usar en producción para datos sensibles.
</footer>
</body>
</html>
