<?php
// view_dish.php
require 'db.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $mysqli->prepare("SELECT * FROM dishes WHERE id=?");
$stmt->bind_param('i',$id); $stmt->execute();
$d = $stmt->get_result()->fetch_assoc();
$stmt->close();
if(!$d) { header('Location: index.php'); exit; }

// aumentar popularidad (simple)
$u = $mysqli->prepare("UPDATE dishes SET popularity = popularity + 1 WHERE id=?");
$u->bind_param('i',$id); $u->execute(); $u->close();
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title><?= htmlspecialchars($d['name']) ?></title><link rel="stylesheet" href="styles.css"></head>
<body>
<header>
  <div class="brand"><div class="logo">中</div><div><div style="font-weight:800">Casa Dragon</div></div></div>
  <nav><a href="index.php">Inicio</a> <a href="menu.php">Menú</a> <a href="comments.php">Comentarios</a></nav>
</header>
<div class="container">
  <div class="card">
    <h2><?= htmlspecialchars($d['name']) ?></h2>
    <?php if($d['image']): ?><img src="uploads/<?= htmlspecialchars($d['image']) ?>" style="width:100%;max-height:420px;object-fit:cover;border-radius:8px"><?php endif; ?>
    <h4>Descripción</h4>
    <p><?= nl2br(htmlspecialchars($d['description'])) ?></p>
    <h4>Receta</h4>
    <pre style="white-space:pre-wrap;background:#faf4f0;padding:12px;border-radius:8px"><?= htmlspecialchars($d['recipe']) ?></pre>
    <?php if($d['external_link']): ?><p><a class="btn" href="<?= htmlspecialchars($d['external_link']) ?>" target="_blank">Ir al enlace</a></p><?php endif; ?>
  </div>
</div>
</body>
</html>
