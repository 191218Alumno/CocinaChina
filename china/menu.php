<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}
?>


<?php
require 'db.php';

// Helper: upload image
function handleUpload($file){
    if(!isset($file) || $file['error'] !== UPLOAD_ERR_OK) return null;
    $allowed = ['image/jpeg','image/png','image/webp','image/gif'];
    if(!in_array($file['type'], $allowed)) return null;
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $name = uniqid('dish_', true) . '.' . $ext;
    $dest = __DIR__ . '/uploads/' . $name;
    if(move_uploaded_file($file['tmp_name'], $dest)){
        return $name;
    }
    return null;
}

// Create
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create'){
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $recipe = trim($_POST['recipe'] ?? '');
    $external = trim($_POST['external_link'] ?? '');
    $pop = intval($_POST['popularity'] ?? 0);

    $imageName = handleUpload($_FILES['image'] ?? null);
    $stmt = $mysqli->prepare("INSERT INTO dishes (name,image,recipe,description,popularity,external_link) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param('ssssds', $name, $imageName, $recipe, $description, $pop, $external);
    $stmt->execute();
    $stmt->close();
    header('Location: menu.php');
    exit;
}

// Delete
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['id'])){
    $id = intval($_POST['id']);
    // Optionally delete image file
    $q = $mysqli->prepare("SELECT image FROM dishes WHERE id=?");
    $q->bind_param('i',$id); $q->execute();
    $r = $q->get_result()->fetch_assoc();
    if($r && $r['image']){
        @unlink(__DIR__.'/uploads/'. $r['image']);
    }
    $q->close();
    $stmt = $mysqli->prepare("DELETE FROM dishes WHERE id=?");
    $stmt->bind_param('i',$id); $stmt->execute(); $stmt->close();
    header('Location: menu.php');
    exit;
}

// Start edit: show edit form if ?edit=id
$editing = null;
if(isset($_GET['edit'])){
    $eid = intval($_GET['edit']);
    $q = $mysqli->prepare("SELECT * FROM dishes WHERE id=?");
    $q->bind_param('i',$eid); $q->execute();
    $editing = $q->get_result()->fetch_assoc();
    $q->close();
}

// Update
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update' && isset($_POST['id'])){
    $id = intval($_POST['id']);
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $recipe = trim($_POST['recipe'] ?? '');
    $external = trim($_POST['external_link'] ?? '');
    $pop = intval($_POST['popularity'] ?? 0);

    // handle optional new image
    $imageName = null;
    if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK){
        $imageName = handleUpload($_FILES['image']);
        // delete old file
        $q = $mysqli->prepare("SELECT image FROM dishes WHERE id=?");
        $q->bind_param('i',$id); $q->execute();
        $r = $q->get_result()->fetch_assoc();
        if($r && $r['image']) @unlink(__DIR__.'/uploads/'. $r['image']);
        $q->close();
        $stmt = $mysqli->prepare("UPDATE dishes SET name=?, image=?, recipe=?, description=?, popularity=?, external_link=? WHERE id=?");
        $stmt->bind_param('sssdssi',$name,$imageName,$recipe,$description,$pop,$external,$id);
    } else {
        $stmt = $mysqli->prepare("UPDATE dishes SET name=?, recipe=?, description=?, popularity=?, external_link=? WHERE id=?");
        $stmt->bind_param('sssisi',$name,$recipe,$description,$pop,$external,$id);
    }
    $stmt->execute();
    $stmt->close();
    header('Location: menu.php');
    exit;
}

// Fetch all dishes
$res = $mysqli->query("SELECT * FROM dishes ORDER BY created_at DESC");
$dishes = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Menú - Recetas Dragon</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<header>
  <div class="brand">
    <div class="logo">中</div>
    <div>
      <div style="font-weight:800">Recetas Dragon 🐉​</div>
      <div style="font-size:13px;color:rgba(255,255,255,.85)">Menú</div>
    </div>
  </div>
  <nav>
    <a href="index.php">Inicio</a>
    <a href="menu.php">Edicion platillos</a>
    <a href="menu_publico.php">Recetas</a>
    <a href="comments.php">Comentarios</a>
    <a href="logout.php">Cerrar sesión</a>

  </nav>
</header>

<div class="container">
  <h2>Gestionar platillos</h2>

  <!-- Formulario crear o editar -->
  <div class="card" style="margin-bottom:18px">
    <?php if($editing): ?>
      <h3>Editar platillo</h3>
      <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?= (int)$editing['id'] ?>">
        <div class="form-row">
          <input name="name" type="text" placeholder="Nombre" required value="<?= htmlspecialchars($editing['name']) ?>">
          <input name="external_link" type="text" placeholder="Enlace externo (opcional)" value="<?= htmlspecialchars($editing['external_link']) ?>">
          <input name="popularity" type="text" placeholder="Popularidad (número)" value="<?= (int)$editing['popularity'] ?>">
        </div>
        <div style="margin-top:8px">
          <input name="image" type="file" accept="image/*">
          <?php if($editing['image']): ?>
            <div style="margin-top:8px"><img src="uploads/<?= htmlspecialchars($editing['image']) ?>" style="width:120px;height:80px;object-fit:cover;border-radius:6px"></div>
          <?php endif; ?>
        </div>
        <div style="margin-top:8px">
          <textarea name="description" placeholder="Descripción"><?= htmlspecialchars($editing['description']) ?></textarea>
        </div>
        <div style="margin-top:8px">
          <textarea name="recipe" placeholder="Receta"><?= htmlspecialchars($editing['recipe']) ?></textarea>
        </div>
        <div style="margin-top:8px">
          <button class="btn" type="submit">Guardar cambios</button>
          <a class="btn secondary" href="menu.php">Cancelar</a>
        </div>
      </form>
    <?php else: ?>
      <h3>Agregar nuevo platillo</h3>
      <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="action" value="create">
        <div class="form-row">
          <input name="name" type="text" placeholder="Nombre del platillo" required>
          <input name="external_link" type="text" placeholder="Enlace externo (al darle click en inicio)">
          <input name="popularity" type="text" placeholder="Popularidad (número)">
        </div>
        <div style="margin-top:8px">
          <input name="image" type="file" accept="image/*" required>
        </div>
        <div style="margin-top:8px">
          <textarea name="description" placeholder="Descripción"></textarea>
        </div>
        <div style="margin-top:8px">
          <textarea name="recipe" placeholder="Receta (ingredientes y pasos)"></textarea>
        </div>
        <div style="margin-top:8px">
          <button class="btn" type="submit">Agregar platillo</button>
        </div>
      </form>
    <?php endif; ?>
  </div>

  <!-- Lista de platillos -->
  <div class="card">
    <h3>Lista de platillos</h3>
    <table class="table">
      <thead><tr><th>Imagen</th><th>Nombre</th><th>Popularidad</th><th>Acciones</th></tr></thead>
      <tbody>
        <?php foreach($dishes as $d): ?>
        <tr>
          <td style="width:150px">
            <?php if($d['image']): ?>
              <img src="uploads/<?= htmlspecialchars($d['image']) ?>" style="width:120px;height:70px;object-fit:cover;border-radius:6px">
            <?php else: ?>
              <div class="small">Sin imagen</div>
            <?php endif; ?>
          </td>
          <td>
            <strong><?= htmlspecialchars($d['name']) ?></strong>
            <div class="small"><?= htmlspecialchars(substr($d['description'],0,120)) ?></div>
          </td>
          <td><?= (int)$d['popularity'] ?></td>
          <td>
            <a class="btn secondary" href="menu.php?edit=<?= (int)$d['id'] ?>">Editar</a>
            <form style="display:inline-block" method="post" onsubmit="return confirm('Seguro que deseas eliminar este platillo?');">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
              <button class="btn" type="submit">Eliminar</button>
            </form>
            <a class="btn" style="background:#444;margin-left:6px" href="view_dish.php?id=<?= (int)$d['id'] ?>">Ver</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="footer">Sugerencia: usa imágenes altas calidad y ajusta la popularidad para controlar el "top 3".</div>
</div>
</body>
</html>
