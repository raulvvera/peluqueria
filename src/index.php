<?php
// index.php
require_once 'config.php';

$pdo = getPDO();

// Borrado (por POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM clientes WHERE id = ?");
        $stmt->execute([$id]);
        flash_set('success', 'Cliente eliminado correctamente.');
        header('Location: index.php');
        exit;
    } else {
        flash_set('error', 'ID inválido para borrado.');
        header('Location: index.php');
        exit;
    }
}

// Parámetros de búsqueda y orden
$q = trim($_GET['q'] ?? '');

$sort = $_GET['sort'] ?? 'id';

$allowedSort = ['id', 'nombre', 'apellidos', 'email', 'telefono', 'created_at'];
if (!in_array($sort, $allowedSort, true)) {
    $sort = 'id';
}

$dir = ($_GET['dir'] ?? '') === 'asc' ? 'ASC' : 'DESC';


// Construir consulta
$params = [];
$where = '';
if ($q !== '') {
    $where = "WHERE nombre LIKE :n OR apellidos LIKE :a OR email LIKE :e OR telefono LIKE :t";
    $params = [
        ':n' => "%$q%",
        ':a' => "%$q%",
        ':e' => "%$q%",
        ':t' => "%$q%"
    ];
}

$sql = "SELECT * FROM clientes $where ORDER BY $sort $dir";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$clientes = $stmt->fetchAll();

$success = flash_get('success');
$error = flash_get('error');
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Peluquería — Clientes</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>body{padding:20px}</style>
</head>
<body>
<div class="container">
  <h1 class="mb-3">Clientes — Peluquería</h1>

  <?php if ($success): ?>
    <div class="alert alert-success"><?= esc($success) ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-danger"><?= esc($error) ?></div>
  <?php endif; ?>

  <div class="d-flex justify-content-between mb-3">
    <form class="d-flex" method="get" action="index.php" role="search">
      <input name="q" value="<?= esc($q) ?>" class="form-control me-2" placeholder="Buscar por nombre, email o teléfono">
      <select name="sort" class="form-select me-2" style="width:160px">
        <option value="created_at" <?= $sort==='created_at'? 'selected':'' ?>>Fecha alta</option>
        <option value="nombre" <?= $sort==='nombre'? 'selected':'' ?>>Nombre</option>
        <option value="apellidos" <?= $sort==='apellidos'? 'selected':'' ?>>Apellidos</option>
        <option value="email" <?= $sort==='email'? 'selected':'' ?>>Email</option>
        <option value="telefono" <?= $sort==='telefono'? 'selected':'' ?>>Teléfono</option>
      </select>
      <select name="dir" class="form-select me-2" style="width:120px">
        <option value="desc" <?= $dir==='DESC'? 'selected':'' ?>>Desc</option>
        <option value="asc" <?= $dir==='ASC'? 'selected':'' ?>>Asc</option>
      </select>
      <button class="btn btn-primary" type="submit">Aplicar</button>
    </form>

    <div>
      <a class="btn btn-success" href="form.php">+ Nuevo cliente</a>
    </div>
  </div>

  <?php if (count($clientes) === 0): ?>
    <div class="alert alert-info">No hay clientes que mostrar.</div>
  <?php else: ?>
    <table class="table table-striped table-hover">
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Apellidos</th>
          <th>Email</th>
          <th>Teléfono</th>
          <th>Alta</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($clientes as $c): ?>
          <tr>
            <td><?= esc($c['nombre']) ?></td>
            <td><?= esc($c['apellidos']) ?></td>
            <td><?= esc($c['email']) ?></td>
            <td><?= esc($c['telefono']) ?></td>
            <td><?= esc($c['created_at']) ?></td>
            <td>
              <a class="btn btn-sm btn-primary" href="form.php?id=<?= (int)$c['id'] ?>">Editar</a>

              <form method="post" action="index.php" style="display:inline" onsubmit="return confirm('¿Confirmas borrar este cliente?');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                <button class="btn btn-sm btn-danger" type="submit">Borrar</button>
              </form>

            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>
</body>
</html>
