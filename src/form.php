<?php
// form.php
require_once 'config.php';
$pdo = getPDO();

$errors = [];
$editing = false;
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = ?");
    $stmt->execute([$id]);
    $cliente = $stmt->fetch();
    if (!$cliente) {
        flash_set('error', 'Cliente no encontrado.');
        header('Location: index.php');
        exit;
    }
    $editing = true;
} else {
    $cliente = [
        'nombre' => '',
        'apellidos' => '',
        'email' => '',
        'telefono' => '',
        'direccion' => '',
        'fecha_nacimiento' => ''
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   $nombre = trim($_POST['nombre'] ?? '');

    $apellidos = trim($_POST['apellidos'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $fecha_nacimiento = trim($_POST['fecha_nacimiento'] ?? '');
    $id_post = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($nombre === '') $errors[] = 'El nombre es obligatorio.';
    if ($apellidos === '') $errors[] = 'Los apellidos son obligatorios.';
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email inválido.';
    if ($telefono !== '' && strlen($telefono) < 6) $errors[] = 'Teléfono demasiado corto.';

    if ($email !== '') {
        $sql = "SELECT id FROM clientes WHERE email = ?" . ($id_post ? " AND id <> ?" : "");
        $params = $id_post ? [$email, $id_post] : [$email];
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        if ($stmt->fetch()) $errors[] = 'El email ya está en uso por otro cliente.';
    }
    if ($telefono !== '') {
        $sql = "SELECT id FROM clientes WHERE telefono = ?" . ($id_post ? " AND id <> ?" : "");
        $params = $id_post ? [$telefono, $id_post] : [$telefono];
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        if ($stmt->fetch()) $errors[] = 'El teléfono ya está en uso por otro cliente.';
    }

    if (empty($errors)) {
        if ($id_post) {
            $stmt = $pdo->prepare("UPDATE clientes SET nombre = ?, apellidos = ?, email = ?, telefono = ?, direccion = ?, fecha_nacimiento = ? WHERE id = ?");
            $stmt->execute([$nombre, $apellidos, $email ?: null, $telefono ?: null, $direccion ?: null, $fecha_nacimiento ?: null, $id_post]);
            flash_set('success', 'Cliente actualizado correctamente.');
        } else {
            $stmt = $pdo->prepare("INSERT INTO clientes (nombre, apellidos, email, telefono, direccion, fecha_nacimiento) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nombre, $apellidos, $email ?: null, $telefono ?: null, $direccion ?: null, $fecha_nacimiento ?: null]);
            flash_set('success', 'Cliente creado correctamente.');
        }
        header('Location: index.php');
        exit;
    } else {
        $cliente = compact('nombre','apellidos','email','telefono','direccion','fecha_nacimiento');
        $editing = (bool)$id_post;
        $id = $id_post ?: null;
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title><?= $editing ? 'Editar cliente' : 'Nuevo cliente' ?> — Peluquería</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>body{padding:20px}</style>
</head>
<body>
<div class="container">
  <h1 class="mb-3"><?= $editing ? 'Editar cliente' : 'Nuevo cliente' ?></h1>
  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
      <ul class="mb-0">
        <?php foreach ($errors as $e): ?>
          <li><?= esc($e) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
  <form method="post" action="form.php<?= $editing ? '?id='. (int)$id : '' ?>" novalidate>
    <input type="hidden" name="id" value="<?= $editing ? (int)$id : '' ?>">
    <div class="mb-3">
      <label class="form-label">Nombre *</label>
      <input name="nombre" required class="form-control" value="<?= esc($cliente['nombre'] ?? '') ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Apellidos *</label>
      <input name="apellidos" required class="form-control" value="<?= esc($cliente['apellidos'] ?? '') ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input name="email" type="email" class="form-control" value="<?= esc($cliente['email'] ?? '') ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Teléfono</label>
      <input name="telefono" class="form-control" value="<?= esc($cliente['telefono'] ?? '') ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Dirección</label>
      <input name="direccion" class="form-control" value="<?= esc($cliente['direccion'] ?? '') ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Fecha de nacimiento</label>
      <input name="fecha_nacimiento" type="date" class="form-control" value="<?= esc($cliente['fecha_nacimiento'] ?? '') ?>">
    </div>
    <div class="d-flex gap-2">
      <button class="btn btn-primary" type="submit"><?= $editing ? 'Guardar cambios' : 'Crear cliente' ?></button>
      <a class="btn btn-secondary" href="index.php">Volver al listado</a>
    </div>
  </form>
</div>
</body>
</html>