<?php
// index.php
require 'db.php';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Recetas Chinas - Inicio</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    /* Banner mejorado */
    .banner {
      width: 100%;
      background: linear-gradient(90deg, var(--red-deep), var(--red-dark));
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 24px 0;
      margin-bottom: 20px;
    }

    .banner a {
      display: inline-block;
      text-align: center;
    }

    .banner img {
      width: 140px;
      height: auto;
      border-radius: 50%;
      box-shadow: 0 6px 20px rgba(0,0,0,0.25);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border: 3px solid var(--gold);
      background: white;
      padding: 6px;
    }

    .banner img:hover {
      transform: scale(1.07);
      box-shadow: 0 10px 30px rgba(0,0,0,0.35);
    }
  </style>
</head>
<body>

<header>
  <div class="brand">
    <div class="logo">中</div>
    <div>
      <div style="font-weight:800">Recetas Dragon 🐉​</div>
      <div style="font-size:13px;color:rgba(255,255,255,.85)">Auténtica cocina china</div>
    </div>
  </div>
  <nav>
    <a href="index.php">Inicio</a>
    <a href="menu.php">Edición platillos</a>
    <a href="menu_publico.php">Recetas</a>
    <a href="comments.php">Comentarios</a>
    <a href="register.php">Crear cuenta</a>
    <a href="login.php">Iniciar sesión</a>
  </nav>
</header>

<!-- Banner separado del header -->
<div class="banner">
  <a href="https://www.chinahighlights.com/food/" target="_blank">
    <img src="img/chef.png" alt="Chef preparando comida china" class="banner-img">
  </a>
</div>

<div class="container">
  <div class="hero">
    <div>
      <h1>Bienvenido a Casa Dragon</h1>
      <p>Sabores tradicionales con estilo moderno. Explora nuestras recetas y deja tu opinión.</p>
    </div>
    <div style="text-align:right">
      <a class="btn" href="menu_publico.php">Ver recetas completas</a>
    </div>
  </div>

  <h2 style="margin-top:20px">Top 3 platillos más populares</h2>
  <div class="grid">

    <?php
    $stmt = $mysqli->prepare("SELECT id, name, image, description, external_link FROM dishes ORDER BY popularity DESC, created_at DESC LIMIT 3");
    $stmt->execute();
    $res = $stmt->get_result();
    while($row = $res->fetch_assoc()):
      $img = $row['image'] ? htmlspecialchars($row['image']) : 'placeholder.jpg';
      $link = $row['external_link'] ? htmlspecialchars($row['external_link']) : '#';
    ?>
    <div class="card">
      <a href="<?= $link ?>" target="_blank" rel="noopener">
        <img src="uploads/<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
      </a>
      <h3><?= htmlspecialchars($row['name']) ?></h3>
      <p class="small"><?= htmlspecialchars(substr($row['description'],0,120)) ?>...</p>
    </div>
    <?php endwhile; $stmt->close(); ?>
  </div>

  <div class="footer">© <?= date('Y') ?> Recetas Dragon — Comida china tradicional</div>
</div>

</body>
</html>
