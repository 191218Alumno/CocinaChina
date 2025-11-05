
<?php
require 'db.php';

// Create
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create'){
    $email = trim($_POST['email'] ?? '');
    $comment = trim($_POST['comment'] ?? '');
    if($email && $comment){
        $stmt = $mysqli->prepare("INSERT INTO comments (email, comment) VALUES (?, ?)");
        $stmt->bind_param('ss', $email, $comment);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: comments.php');
    exit;
}

// Delete
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete'){
    $id = intval($_POST['id']);
    $stmt = $mysqli->prepare("DELETE FROM comments WHERE id=?");
    $stmt->bind_param('i',$id);
    $stmt->execute();
    $stmt->close();
    header('Location: comments.php');
    exit;
}

// Update - simple editing inline
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update'){
    $id = intval($_POST['id']);
    $email = trim($_POST['email'] ?? '');
    $comment = trim($_POST['comment'] ?? '');
    $stmt = $mysqli->prepare("UPDATE comments SET email=?, comment=? WHERE id=?");
    $stmt->bind_param('ssi',$email,$comment,$id);
    $stmt->execute();
    $stmt->close();
    header('Location: comments.php');
    exit;
}

// Fetch comments
$res = $mysqli->query("SELECT * FROM comments ORDER BY created_at DESC");
$comments = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Comentarios - Recetas Dragon</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<header>
  <div class="brand">
    <div class="logo">中</div>
    <div>
      <div style="font-weight:800">Recetas Dragon 🐉​</div>
      <div style="font-size:13px;color:rgba(255,255,255,.85)">Comentarios</div>
    </div>
  </div>
  <nav>
    <a href="index.php">Inicio</a>
    <a href="menu.php">Edicion platillos</a>
    <a href="menu_publico.php">Recetas</a>
    <a href="comments.php">Comentarios</a>

  </nav>
</header>

<div class="container">
  <h2>Deja tu comentario</h2>
  <div class="card">
    <form method="post">
      <input type="hidden" name="action" value="create">
      <div class="form-row">
        <input type="email" name="email" placeholder="tu@email.com" required>
      </div>
      <div style="margin-top:8px">
        <textarea name="comment" placeholder="Tu comentario..." required></textarea>
      </div>
      <div style="margin-top:8px">
        <button class="btn" type="submit">Enviar comentario</button>
      </div>
    </form>
  </div>

  <h3 style="margin-top:18px">Comentarios</h3>
  <div class="card">
    <?php foreach($comments as $c): ?>
      <div style="margin-bottom:12px;padding-bottom:12px;border-bottom:1px solid #f4f4f4">
        <div style="display:flex;justify-content:space-between;align-items:center">
          <div>
            <strong><?= htmlspecialchars($c['email']) ?></strong>
            <div class="small"><?= htmlspecialchars(date('d M Y H:i', strtotime($c['created_at']))) ?></div>
          </div>
          <div>
            <!-- Edit inline by toggling a small JS modal would be nicer; for simplicity open editing below -->
            <button onclick="document.getElementById('edit-<?= $c['id'] ?>').style.display='block';" class="btn secondary">Editar</button>
            <form style="display:inline-block" method="post" onsubmit="return confirm('Eliminar comentario?');">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= $c['id'] ?>">
              <button class="btn">Eliminar</button>
            </form>
          </div>
        </div>
        <p style="margin-top:8px"><?= nl2br(htmlspecialchars($c['comment'])) ?></p>

        <!-- Edit form hidden -->
        <div id="edit-<?= $c['id'] ?>" style="display:none;margin-top:12px">
          <form method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?= $c['id'] ?>">
            <div class="form-row">
              <input name="email" type="email" value="<?= htmlspecialchars($c['email']) ?>" required>
            </div>
            <div style="margin-top:8px">
              <textarea name="comment" required><?= htmlspecialchars($c['comment']) ?></textarea>
            </div>
            <div style="margin-top:8px">
              <button class="btn" type="submit">Guardar</button>
              <button type="button" class="btn secondary" onclick="document.getElementById('edit-<?= $c['id'] ?>').style.display='none';">Cancelar</button>
            </div>
          </form>
        </div>

      </div>
    <?php endforeach; ?>
    <?php if(empty($comments)): ?><div class="small">Aún no hay comentarios.</div><?php endif; ?>
  </div>

  <div class="footer">Gracias por dejar tu opinión — ayuda mucho a mejorar.</div>
</div>

<script>
  // nada complejo, solo cerrar editores si clic fuera (pequeño extra)
  document.addEventListener('click', function(e){
    // noop for now
  });
</script>
</body>
</html>
