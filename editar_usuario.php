<?php
session_start();
include("db.php");

if ($_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$sql = "SELECT * FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    $update = "UPDATE usuarios SET nome=?, email=?, role=? WHERE id=?";
    $stmt = $conn->prepare($update);
    $stmt->bind_param("sssi", $nome, $email, $role, $id);
    $stmt->execute();
    header("Location: listar_usuarios.php");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Editar Usuário</title></head>
<body>
<form method="POST">
  <label>Nome</label><input type="text" name="nome" value="<?= $user['nome'] ?>"><br>
  <label>Email</label><input type="email" name="email" value="<?= $user['email'] ?>"><br>
  <label>Role</label>
  <select name="role">
    <option value="candidato" <?= $user['role']=='candidato'?'selected':'' ?>>Candidato</option>
    <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
  </select><br>
  <button type="submit">Salvar</button>
</form>
</body>
</html>

