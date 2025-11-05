<?php
require 'db.php';

// Obtener todos los platillos ordenados por fecha
$res = $mysqli->query("SELECT * FROM dishes ORDER BY created_at DESC");
$dishes = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Menú | Casa Dragón</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    .dish-card {
      background: var(--card);
      border-radius: 12px;
      padding: 18px;
      box-shadow: 0 6px 18px rgba(0,0,0,.06);
      margin-bottom: 24px;
      overflow: hidden;
    }
    .dish-card img {
      width: 100%;
      height: 380px;
      object-fit: cover;
      border-radius: 10px;
      transition: transform .3s ease;
      box-shadow: 0 4px 12px rgba(0,0,0,.08);
    }
    .dish-card img:hover {
      transform: scale(1.02);
    }
    .dish-card h2 {
      margin: 14px 0 6px 0;
      color: var(--red-deep);
      font-size: 24px;
    }
    .dish-card p {
      color: var(--muted);
      font-size: 16px;
      line-height: 1.6;
      margin-bottom: 12px;
    }
    .dish-card a {
      background: var(--red-deep);
      color: white;
      text-decoration: none;
      padding: 10px 14px;
      border-radius: 8px;
      font-weight: 600;
      transition: background .3s ease;
      display: inline-block;
    }
    .dish-card a:hover {
      background: var(--red-dark);
    }
    .empty {
      text-align: center;
      color: var(--muted);
      margin-top: 40px;
      font-size: 18px;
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

<div class="container">
  <div class="hero">
    <div>
      <h1>Nuestro Menú</h1>
      <p>Explora los sabores auténticos de la gastronomía china, preparados con pasión.</p>
    </div>
  </div>

  <div class="grid">
    <?php
    $stmt = $mysqli->prepare("SELECT id, name, image, description FROM dishes ORDER BY created_at DESC");
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0):
      while($row = $res->fetch_assoc()):
        $img = $row['image'] ? htmlspecialchars($row['image']) : 'placeholder.jpg';
    ?>
      <div class="card">
        <img src="uploads/<?= $img ?>" alt="<?= htmlspecialchars($row['name']) ?>">
        <h3><?= htmlspecialchars($row['name']) ?></h3>
        <p class="small"><?= htmlspecialchars(substr($row['description'], 0, 100)) ?>...</p>
        <a href="view_dish.php?id=<?= $row['id'] ?>" class="btn">Ver platillo</a>
      </div>
    <?php
      endwhile;
    else:
      echo "<p>No hay platillos disponibles por el momento.</p>";
    endif;
    $stmt->close();
    ?>
  </div>

  <div class="footer">© <?= date('Y') ?> Recetas Dragon — Comida china tradicional</div>
</div>

</body>
</html>
