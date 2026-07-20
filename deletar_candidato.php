<?php
include("db.php");

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM candidatos WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: painel_admin.php?sucesso=1");
            exit();
        } else {
            error_log("Erro ao excluir candidato ID $id: " . $stmt->error);
            echo "<div class='alert alert-danger text-center'>⚠️ Não foi possível excluir o candidato. Tente novamente mais tarde.</div>";
        }
        $stmt->close();
    } else {
        error_log("Erro na preparação da query: " . $conn->error);
        echo "<div class='alert alert-danger text-center'>⚠️ Erro interno no banco de dados.</div>";
    }
} else {
    header("Location: painel_admin.php");
    exit();
}
?>

